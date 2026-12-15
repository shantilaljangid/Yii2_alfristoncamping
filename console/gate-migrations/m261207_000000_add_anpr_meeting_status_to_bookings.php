<?php

use yii\db\Migration;

class m261207_000000_add_anpr_meeting_status_to_bookings extends Migration
{
    public function safeUp()
    {
        $this->addColumn(
            '{{%bookings}}',
            'anpr_meeting_status',
            $this->tinyInteger(1)
                ->notNull()
                ->defaultValue(0)
                ->comment('0 = Not Met, 1 = Met')
                ->after('car_reg2')
        );
    }

    public function safeDown()
    {
        $this->dropColumn('{{%bookings}}', 'anpr_meeting_status');
    }
}