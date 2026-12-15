<?php

use yii\db\Migration;

/**
 * Hikvision ANPR barrier:
 *  - bookings.car_reg1 / car_reg2  vehicle registrations entered by the guest
 *  - gate_device                   site PC (GateBridge) + API token
 *  - anpr_event                    every plate read by the camera
 *  - gate_command                  "Open gate" clicks from the admin panel
 */
class m261002_100000_add_car_reg_and_gate_tables extends Migration
{
    public function safeUp()
    {
        $opts = $this->db->driverName === 'mysql'
            ? 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB' : null;

        $this->addColumn('{{%bookings}}', 'car_reg1', $this->string(16)->null()->after('phone'));
        $this->addColumn('{{%bookings}}', 'car_reg2', $this->string(16)->null()->after('car_reg1'));
        $this->createIndex('idx_bookings_gate', '{{%bookings}}', ['booking_status', 'visit_date', 'return_date']);

        $this->createTable('{{%gate_device}}', [
            'id'           => $this->primaryKey(),
            'name'         => $this->string(64)->notNull(),
            'api_token'    => $this->string(64)->notNull()->unique(),
            'last_seen_at' => $this->dateTime(),
            'last_ip'      => $this->string(45),
            'status'       => $this->smallInteger()->notNull()->defaultValue(1),
            'created_at'   => $this->dateTime()->notNull(),
        ], $opts);

        $this->createTable('{{%anpr_event}}', [
            'id'          => $this->primaryKey(),
            'device_id'   => $this->integer()->notNull(),
            'plate_read'  => $this->string(16)->notNull(),
            'booking_id'  => $this->integer(),
            'decision'    => $this->string(16)->notNull(),   // opened | denied | manual
            'reason'      => $this->string(255),
            'confidence'  => $this->smallInteger(),
            'image_path'  => $this->string(255),
            'read_at'     => $this->dateTime()->notNull(),
            'created_at'  => $this->dateTime()->notNull(),
        ], $opts);
        $this->createIndex('idx_anpr_event_read_at', '{{%anpr_event}}', 'read_at');
        $this->createIndex('idx_anpr_event_plate', '{{%anpr_event}}', 'plate_read');

        $this->createTable('{{%gate_command}}', [
            'id'           => $this->primaryKey(),
            'device_id'    => $this->integer()->notNull(),
            'command'      => $this->string(16)->notNull(),  // open
            'requested_by' => $this->integer(),
            'status'       => $this->string(16)->notNull()->defaultValue('pending'), // pending|sent|done|failed
            'result'       => $this->string(255),
            'created_at'   => $this->dateTime()->notNull(),
            'updated_at'   => $this->dateTime()->notNull(),
        ], $opts);
        $this->createIndex('idx_gate_command_pending', '{{%gate_command}}', ['device_id', 'status']);
    }

    public function safeDown()
    {
        $this->dropTable('{{%gate_command}}');
        $this->dropTable('{{%anpr_event}}');
        $this->dropTable('{{%gate_device}}');
        $this->dropIndex('idx_bookings_gate', '{{%bookings}}');
        $this->dropColumn('{{%bookings}}', 'car_reg2');
        $this->dropColumn('{{%bookings}}', 'car_reg1');
    }
}
