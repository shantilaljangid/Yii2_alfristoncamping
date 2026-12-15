<?php

namespace common\models;

use common\helpers\PlateHelper;
use yii\data\ActiveDataProvider;

class AnprEventSearch extends AnprEvent
{
    /** Date range of the read time, as campsite dates (Y-m-d). Both days are included. */
    public $date_from;
    public $date_to;
    public $anpr_meeting_status;

    public function rules()
    {
        return [
            [['id', 'booking_id'], 'integer'],
            // confidence is a dropdown (high / medium / low / none), see confidenceOptions()
            [['read_at', 'direction', 'plate_read', 'decision', 'reason', 'camera', 'confidence', 'date_from', 'date_to','anpr_meeting_status'], 'safe'],
        ];
    }

    /** Options for the Confidence filter. Same limits as the colours in the grid: 90+ green, 70-89 amber, <70 red. */
    public static function confidenceOptions(): array
    {
        return [
            'high'   => 'High 90%+',
            'medium' => 'Medium 70-89%',
            'low'    => 'Low <70%',
            'none'   => 'No value',
        ];
    }

    /**
     * @param array $linkParams extra URL params kept in paging/sort links (e.g. ['tab' => 'events'])
     */
    public function search($params, array $linkParams = [])
    {
        $query = AnprEvent::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 15,
                'params' => array_merge(\Yii::$app->request->queryParams, $linkParams),
            ],
            'sort' => [
                'params' => array_merge(\Yii::$app->request->queryParams, $linkParams),
                // newest reads first
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere(['id' => $this->id]);
        $query->andFilterWhere(['booking_id' => $this->booking_id]);

        if ((string)$this->anpr_meeting_status === '1') {
            $query->andWhere(['booking_id' => Bookings::find()->select('id')->where(['anpr_meeting_status' => 1])]);
        } elseif ((string)$this->anpr_meeting_status === '0') {
            $query->andWhere(['booking_id' => Bookings::find()->select('id')
                ->where(['or', ['anpr_meeting_status' => 0], ['anpr_meeting_status' => null]])]);
        }

        $query->andFilterWhere(['direction' => $this->direction]);
        $query->andFilterWhere(['decision' => $this->decision]);

        // date range: whole days, from 00:00:00 of "from" to 23:59:59 of "to" (a wrong date is ignored; from after to is swapped)
        $from = self::cleanDate($this->date_from);
        $to   = self::cleanDate($this->date_to);
        if ($from && $to && $from > $to) {
            [$from, $to] = [$to, $from];
        }
        if ($from) {
            $query->andWhere(['>=', 'read_at', $from . ' 00:00:00']);
        }
        if ($to) {
            $query->andWhere(['<=', 'read_at', $to . ' 23:59:59']);
        }

        // read_at: type a date (2026-10-13) or date and hour (2026-10-13 18)
        $query->andFilterWhere(['like', 'read_at', $this->read_at]);
        // Plates are stored without spaces (AB12CDE) but shown as "AB12 CDE", so search the same way:
        // "ab12 cde", "AB12-CDE" and "AB12CDE" all find the same plate. The box keeps what the user typed.
        $query->andFilterWhere(['like', 'plate_read', PlateHelper::normalise($this->plate_read)]);
        $query->andFilterWhere(['like', 'reason', $this->reason]);
        $query->andFilterWhere(['like', 'camera', $this->camera]);

        switch ($this->confidence) {
            case 'high':
                $query->andWhere(['>=', 'confidence', 90]);
                break;
            case 'medium':
                $query->andWhere(['between', 'confidence', 70, 89]);
                break;
            case 'low':
                $query->andWhere(['<', 'confidence', 70]); // rows without a value are not "low", see 'none'
                break;
            case 'none':
                $query->andWhere(['confidence' => null]);
                break;
            default:
                if (is_numeric($this->confidence)) { // old bookmarked links like ...[confidence]=95
                    $query->andWhere(['confidence' => (int)$this->confidence]);
                }
        }

        return $dataProvider;
    }

    /** "2026-11-02" -> "2026-11-02"; anything else (empty, wrong, impossible date) -> null. */
    public static function cleanDate($value): ?string
    {
        $v = trim((string)$value);
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $v, $m) || !checkdate((int)$m[2], (int)$m[3], (int)$m[1])) {
            return null;
        }
        return $v;
    }
}
