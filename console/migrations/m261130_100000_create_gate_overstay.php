<?php

use yii\db\Migration;

/**
 * Overstay alerts: one row per booking whose vehicle is still on site after the stay (+ extra hours) is over.
 * Run: php yii migrate
 */
class m261130_100000_create_gate_overstay extends Migration
{
    public function up()
    {
        $opts = $this->db->driverName === 'mysql' ? 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4' : null;
        $this->createTable('{{%gate_overstay}}', [
            'id'                => $this->primaryKey(),
            'booking_id'        => $this->integer()->notNull(),
            'plate'             => $this->string(16)->null(),
            'entered_at'        => $this->dateTime()->null(),            // last entry read of the car
            'detected_at'       => $this->dateTime()->notNull(),         // first time we saw it overstaying
            'status'            => $this->string(16)->notNull()->defaultValue('open'), // open | left | extended | waived
            'resolved_at'       => $this->dateTime()->null(),
            'staff_alerts'      => $this->smallInteger()->notNull()->defaultValue(0),
            'staff_alert_date'  => $this->date()->null(),
            'guest_reminders'   => $this->smallInteger()->notNull()->defaultValue(0),
            'guest_reminder_date' => $this->date()->null(),
            'note'              => $this->string(255)->null(),
        ], $opts);
        $this->createIndex('ux_gate_overstay_booking', '{{%gate_overstay}}', 'booking_id', true);
        $this->createIndex('ix_gate_overstay_status', '{{%gate_overstay}}', 'status');
    }

    public function down()
    {
        $this->dropTable('{{%gate_overstay}}');
    }
}
