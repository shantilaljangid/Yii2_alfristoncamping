<?php

use yii\db\Migration;

/**
 * Gate PC offline alert:
 *  - gate_device.offline_alert_at  when the "gate PC offline" email was sent (null = no alert open).
 *    Stops the same alert being sent every 5 minutes; cleared when the PC is back online.
 *  - gate_setting.value and gate_setting_log old/new values become TEXT, so the alert email
 *    setting (gate_setting.name = 'alertEmail') can hold any number of comma-separated addresses.
 */
class m261015_000000_add_gate_offline_alert extends Migration
{
    public function safeUp()
    {
        $this->addColumn('{{%gate_device}}', 'offline_alert_at', $this->dateTime()->null());

        $this->alterColumn('{{%gate_setting}}', 'value', $this->text()->notNull());
        $this->alterColumn('{{%gate_setting_log}}', 'old_value', $this->text()->null());
        $this->alterColumn('{{%gate_setting_log}}', 'new_value', $this->text()->notNull());
    }

    public function safeDown()
    {
        $this->alterColumn('{{%gate_setting_log}}', 'new_value', $this->string(255)->notNull());
        $this->alterColumn('{{%gate_setting_log}}', 'old_value', $this->string(255)->null());
        $this->alterColumn('{{%gate_setting}}', 'value', $this->string(255)->notNull());

        $this->dropColumn('{{%gate_device}}', 'offline_alert_at');
    }
}
