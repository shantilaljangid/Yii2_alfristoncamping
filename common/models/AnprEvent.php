<?php

namespace common\models;

use common\components\GateOverstayService;
use yii\db\ActiveRecord;



/**
 * @property int $id
 * @property int $device_id
 * @property string $direction  entry|exit
 * @property string|null $camera  camera name from GateBridge config
 * @property string $plate_read
 * @property int|null $booking_id
 * @property string $decision   opened|denied|manual
 * @property string|null $reason
 * @property int|null $confidence
 * @property string|null $image_path
 * @property string $read_at
 * @property string $created_at
 */
class AnprEvent extends ActiveRecord
{
    const DECISION_OPENED = 'opened';
    const DECISION_DENIED = 'denied';
    const DECISION_MANUAL = 'manual';

    public static function tableName()
    {
        return '{{%anpr_event}}';
    }

    public function rules()
    {
        return [
            [['device_id', 'plate_read', 'decision', 'read_at'], 'required'],
            [['device_id', 'booking_id', 'confidence'], 'integer'],
            [['decision'], 'in', 'range' => [self::DECISION_OPENED, self::DECISION_DENIED, self::DECISION_MANUAL]],
            [['direction'], 'default', 'value' => 'entry'],
            [['direction'], 'in', 'range' => ['entry', 'exit']],
            [['camera'], 'string', 'max' => 32],
            [['plate_read'], 'string', 'max' => 16],
            [['reason', 'image_path'], 'string', 'max' => 255],
            [['read_at'], 'datetime', 'format' => 'php:Y-m-d H:i:s'],
        ];
    }

    public function beforeSave($insert)
    {
        if ($insert) {
            $this->created_at = date('Y-m-d H:i:s');
        }
        return parent::beforeSave($insert);
    }

    /** Close the overstay case as soon as the car leaves. */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        $newDecision = $insert || array_key_exists('decision', $changedAttributes);
        $opened = in_array($this->decision, [self::DECISION_OPENED, self::DECISION_MANUAL], true);

        if ($newDecision && $opened && $this->direction === 'exit') {
            try {
                GateOverstayService::closeLeft();
            } catch (\Throwable $e) {
                // Gate ka kaam kabhi na ruke
                \Yii::warning('Overstay close failed: ' . $e->getMessage(), __METHOD__);
            }
        }
    }

}
