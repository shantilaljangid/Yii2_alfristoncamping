<?php

use yii\db\Migration;

/**
 * Staff / emergency vehicles and emergency mode:
 *  - gate_vehicle                vehicles that always get in and out (staff, emergency services, suppliers)
 *  - gate_device.emergency_mode  when on, both gates open for every car
 */
class m261005_000000_add_gate_vehicles_and_emergency extends Migration
{
    public function safeUp()
    {
        $opts = $this->db->driverName === 'mysql'
            ? 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB' : null;

        $this->createTable('{{%gate_vehicle}}', [
            'id'         => $this->primaryKey(),
            'plate'      => $this->string(16)->notNull(),          // normalised: AB12XYZ
            'name'       => $this->string(64)->notNull(),          // "John Smith (warden)", "Ambulance"
            'category'   => $this->string(16)->notNull()->defaultValue('staff'), // staff | emergency | supplier | other
            'valid_from' => $this->date()->null(),                 // empty = no start limit
            'valid_to'   => $this->date()->null(),                 // empty = no end limit
            'active'     => $this->boolean()->notNull()->defaultValue(true),
            'notes'      => $this->string(255)->null(),
            'created_by' => $this->integer()->null(),
            'created_at' => $this->dateTime()->notNull(),
            'updated_at' => $this->dateTime()->notNull(),
        ], $opts);
        $this->createIndex('idx_gate_vehicle_plate', '{{%gate_vehicle}}', 'plate');
        $this->createIndex('idx_gate_vehicle_active', '{{%gate_vehicle}}', ['active', 'valid_from', 'valid_to']);

        $this->addColumn('{{%gate_device}}', 'emergency_mode', $this->boolean()->notNull()->defaultValue(false));
        $this->addColumn('{{%gate_device}}', 'emergency_set_by', $this->integer()->null());
        $this->addColumn('{{%gate_device}}', 'emergency_set_at', $this->dateTime()->null());
    }

    public function safeDown()
    {
        $this->dropColumn('{{%gate_device}}', 'emergency_set_at');
        $this->dropColumn('{{%gate_device}}', 'emergency_set_by');
        $this->dropColumn('{{%gate_device}}', 'emergency_mode');
        $this->dropTable('{{%gate_vehicle}}');
    }
}
