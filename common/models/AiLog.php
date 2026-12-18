<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * One question asked in the admin AI assistant (audit log).
 *
 * @property int $id
 * @property int|null $user_id
 * @property string $question
 * @property string $mode          mock|live
 * @property string|null $tools_used
 * @property string $status        ok|error|refused
 * @property string|null $error
 * @property int $answer_chars
 * @property int|null $input_tokens
 * @property int|null $output_tokens
 * @property int|null $duration_ms
 * @property string $created_at
 */
class AiLog extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%ai_log}}';
    }

    public function beforeSave($insert)
    {
        if ($insert && !$this->created_at) {
            $this->created_at = Yii::$app->anpr->now(); // campsite time zone (Europe/London)
        }
        return parent::beforeSave($insert);
    }
}
