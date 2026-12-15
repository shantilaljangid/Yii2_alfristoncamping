<?php

use yii\db\Migration;

/**
 * One row per guest email sent because the gate opened for the guest's vehicle:
 * "welcome" (first entry of the booking) and "thanks" (exit on the leaving day).
 * The unique (booking_id, type) key makes sure a guest gets each email only once.
 */
class m261120_100000_create_gate_mail_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%gate_mail}}', [
            'id'         => $this->primaryKey(),
            'booking_id' => $this->integer()->notNull(),
            'type'       => $this->string(12)->notNull(),             // welcome | thanks
            'event_id'   => $this->integer()->null(),                 // the gate read that triggered it
            'plate'      => $this->string(16)->null(),
            'event_time' => $this->dateTime()->null(),                // read_at of that gate read (UK time)
            'to_email'   => $this->string(190)->notNull(),            // the guest's address (test mode sends elsewhere)
            'status'     => $this->string(12)->notNull()->defaultValue('pending'),   // pending | sending | sent | failed
            'attempts'   => $this->smallInteger()->notNull()->defaultValue(0),
            'last_error' => $this->string(255)->null(),
            'created_at' => $this->dateTime()->notNull(),
            'sent_at'    => $this->dateTime()->null(),
        ]);
        $this->createIndex('ux_gate_mail_booking_type', '{{%gate_mail}}', ['booking_id', 'type'], true);
        $this->createIndex('ix_gate_mail_status', '{{%gate_mail}}', ['status', 'created_at']);
    }

    public function safeDown()
    {
        $this->dropTable('{{%gate_mail}}');
    }
}
