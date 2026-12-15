<?php

use yii\db\Migration;

/**
 * Pre-checkout reminder: one row per booking + return date, so the guest gets the email only once.
 * Run: php yii migrate
 */
class m261130_110000_create_gate_checkout_reminder extends Migration
{
    public function up()
    {
        $opts = $this->db->driverName === 'mysql' ? 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4' : null;
        $this->createTable('{{%gate_checkout_reminder}}', [
            'id'          => $this->primaryKey(),
            'booking_id'  => $this->integer()->notNull(),
            'return_date' => $this->date()->notNull(),   // the return date the reminder was for (a new date after an extension gets a new reminder)
            'sent_at'     => $this->dateTime()->notNull(),
        ], $opts);
        $this->createIndex('ux_gate_checkout_reminder', '{{%gate_checkout_reminder}}', ['booking_id', 'return_date'], true);
    }

    public function down()
    {
        $this->dropTable('{{%gate_checkout_reminder}}');
    }
}
