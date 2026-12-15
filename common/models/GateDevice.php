<?php

namespace common\models;

use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * A site bridge PC running GateBridge (connected to the Hikvision camera). Authenticates to the API with a Bearer token.
 *
 * @property int $id
 * @property string $name
 * @property string $api_token
 * @property string|null $last_seen_at
 * @property string|null $last_ip
 * @property int $status
 * @property string $created_at
 * @property bool $emergency_mode     on = both gates open for every car
 * @property int|null $emergency_set_by
 * @property string|null $emergency_set_at
 */
class GateDevice extends ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return '{{%gate_device}}';
    }

    public static function create(string $name): self
    {
        $d = new static();
        $d->name = $name;
        $d->api_token = \Yii::$app->security->generateRandomString(48);
        $d->status = 1;
        $d->created_at = date('Y-m-d H:i:s');
        $d->save(false);
        return $d;
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['api_token' => (string)$token, 'status' => 1]);
    }

    public function touchSeen(): void
    {
        $this->updateAttributes([
            'last_seen_at' => date('Y-m-d H:i:s'),
            'last_ip'      => \Yii::$app->request->userIP,
        ]);
    }

    public function isOnline(): bool
    {
        return $this->last_seen_at && strtotime($this->last_seen_at) > time() - 120;
    }

    // IdentityInterface (token-only auth)
    public static function findIdentity($id) { return static::findOne(['id' => $id, 'status' => 1]); }
    public function getId() { return $this->id; }
    public function getAuthKey() { return null; }
    public function validateAuthKey($authKey) { return false; }
}
