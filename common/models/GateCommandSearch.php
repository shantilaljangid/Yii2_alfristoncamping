<?php

namespace common\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use yii\db\Query;

/**
 * Search for the admin "Gate commands" tab: every Open entry gate / Open exit gate /
 * Emergency ON click, who sent it and whether the barrier opened.
 *
 * Calculated columns:
 *  - source          entry_button | exit_button | emergency
 *                    (emergency = created within 2 seconds of an "Emergency mode ON" log entry)
 *  - display_status  pending | sent | done | failed | expired
 *                    (expired = still pending after 60 seconds; GateBridge never runs it)
 */
class GateCommandSearch extends Model
{
    const SOURCES = [
        'entry_button' => 'Open entry gate',
        'exit_button'  => 'Open exit gate',
        'emergency'    => 'Emergency ON',
    ];

    const STATUSES = [
        'pending' => 'Pending',
        'sent'    => 'Sent',
        'done'    => 'Done',
        'failed'  => 'Failed',
        'expired' => 'Expired',
    ];

    public $id;
    public $created_at;
    public $username;
    public $gate;
    public $source;
    public $display_status;
    public $result;
    public $reason;

    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['created_at', 'username', 'gate', 'source', 'display_status', 'result', 'reason'], 'safe'],
        ];
    }

    public function search($params, array $linkParams = [])
    {
        $cutoff = date('Y-m-d H:i:s', time() - 60);

        $fromEmergency = "EXISTS (SELECT 1 FROM " . AnprEvent::tableName() . " e"
            . " WHERE e.plate_read = 'EMERGENCY' AND e.reason LIKE 'Emergency mode ON%'"
            . " AND ABS(TIMESTAMPDIFF(SECOND, e.read_at, c.created_at)) <= 2)";

        // the reason column is added by a migration; until it is run the tab still opens (reason shows as empty)
        $hasReason = GateCommand::getTableSchema()->getColumn('reason') !== null;

        $inner = (new Query())
            ->select([
                'c.id', 'c.gate', 'c.status', 'c.result', 'c.created_at', 'c.updated_at', 'u.username',
                'reason' => $hasReason ? 'c.reason' : new Expression('NULL'),
                'source' => new Expression(
                    "CASE WHEN $fromEmergency THEN 'emergency'"
                    . " WHEN c.gate = 'exit' THEN 'exit_button' ELSE 'entry_button' END"
                ),
                'display_status' => new Expression(
                    "CASE WHEN c.status = 'pending' AND c.created_at < :cutoff THEN 'expired' ELSE c.status END",
                    [':cutoff' => $cutoff]
                ),
            ])
            ->from(['c' => GateCommand::tableName()])
            ->leftJoin(['u' => User::tableName()], 'u.id = c.requested_by');

        $query = (new Query())->from(['t' => $inner]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'key' => 'id',
            'pagination' => [
                'pageSize' => 15,
                'pageParam' => 'cpage',
                'params' => array_merge(Yii::$app->request->queryParams, $linkParams),
            ],
            'sort' => [
                'sortParam' => 'csort',
                'params' => array_merge(Yii::$app->request->queryParams, $linkParams),
                'attributes' => ['id', 'created_at', 'username', 'gate', 'source', 'display_status', 'reason'],
                // newest commands first
                'defaultOrder' => ['id' => SORT_DESC],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere(['t.id' => $this->id]);
        $query->andFilterWhere(['t.gate' => $this->gate]);
        $query->andFilterWhere(['t.source' => $this->source]);
        $query->andFilterWhere(['t.display_status' => $this->display_status]);

        // created_at: type a date (2026-10-14) or date and hour (2026-10-14 15)
        $query->andFilterWhere(['like', 't.created_at', $this->created_at]);
        $query->andFilterWhere(['like', 't.username', $this->username]);
        $query->andFilterWhere(['like', 't.result', $this->result]);
        $query->andFilterWhere(['like', 't.reason', $this->reason]);

        return $dataProvider;
    }
}
