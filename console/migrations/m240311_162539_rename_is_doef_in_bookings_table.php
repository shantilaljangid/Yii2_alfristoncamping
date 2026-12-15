<?php

use yii\db\Migration;


class m240311_162539_rename_is_doef_in_bookings_table extends Migration
{
    public function up()
    {
        $this->renameColumn('{{%bookings}}', 'is_doef', 'is_d_of_e');
    }

    public function down()
    {
        $this->renameColumn('{{%bookings}}', 'd_of_e', 'is_doef');
    }
}