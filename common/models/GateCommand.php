<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $device_id
 * @property string $command  open|close
 * @property string $gate     entry|exit
 * @property int|null $requested_by
 * @property string $status   pending|sent|done|failed
 * @property string|null $result
 * @property string|null $reason  why it was sent (typed in the confirm popup)
 * @property string $created_at
 * @property string $updated_at
 */
class GateCommand extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%gate_command}}';
    }

    public function rules()
    {
        return [
            [['device_id', 'command'], 'required'],
            [['command'], 'in', 'range' => ['open', 'close']],
            [['gate'], 'default', 'value' => 'entry'],
            [['gate'], 'in', 'range' => ['entry', 'exit']],
            [['status'], 'in', 'range' => ['pending', 'sent', 'done', 'failed']],
            [['result'], 'string', 'max' => 255],
            [['reason'], 'string', 'max' => 150],
        ];
    }

    public function beforeSave($insert)
    {
        $now = date('Y-m-d H:i:s');
        if ($insert) {
            $this->created_at = $now;
        }
        $this->updated_at = $now;
        return parent::beforeSave($insert);
    }
}
