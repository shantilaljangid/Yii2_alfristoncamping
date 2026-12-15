<?php

use yii\db\Migration;

/**
 * Gate settings editable from the admin panel:
 *  - gate_setting      current values (entry from/to time, exit grace hours, exit policy)
 *  - gate_setting_log  every change: who, when, old value, new value
 * Empty table = the values in common/config/main.php are used.
 */
class m261006_000000_create_gate_settings extends Migration
{
    public function safeUp()
    {
        $opts = $this->db->driverName === 'mysql'
            ? 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB' : null;

        $this->createTable('{{%gate_setting}}', [
            'id'         => $this->primaryKey(),
            'name'       => $this->string(64)->notNull()->unique(),
            'value'      => $this->string(255)->notNull(),
            'updated_by' => $this->integer()->null(),
            'updated_at' => $this->dateTime()->notNull(),
        ], $opts);

        $this->createTable('{{%gate_setting_log}}', [
            'id'         => $this->primaryKey(),
            'name'       => $this->string(64)->notNull(),
            'old_value'  => $this->string(255)->null(),
            'new_value'  => $this->string(255)->notNull(),
            'changed_by' => $this->integer()->null(),
            'changed_at' => $this->dateTime()->notNull(),
        ], $opts);
        $this->createIndex('idx_gate_setting_log_changed', '{{%gate_setting_log}}', 'changed_at');
    }

    public function safeDown()
    {
        $this->dropTable('{{%gate_setting_log}}');
        $this->dropTable('{{%gate_setting}}');
    }
}
