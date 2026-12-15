
<?php

use yii\db\Migration;

class m261209_000000_create_booking_meeting_notes_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%booking_meeting_notes}}', [
            'id' => $this->primaryKey(),
            'booking_id' => $this->integer()->notNull(),
            'note' => $this->text()->notNull(),
            'created_by' => $this->integer()->null(),
            'created_at' => $this->dateTime()->notNull(),
        ]);

        $this->createIndex(
            'idx-booking_meeting_notes-booking_id',
            '{{%booking_meeting_notes}}',
            'booking_id'
        );

        $this->createIndex(
            'idx-booking_meeting_notes-created_at',
            '{{%booking_meeting_notes}}',
            'created_at'
        );
    }

    public function safeDown()
    {
        $this->dropTable('{{%booking_meeting_notes}}');
    }
}
