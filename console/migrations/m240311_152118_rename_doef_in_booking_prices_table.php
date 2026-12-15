<?php

use yii\db\Migration;


class m240311_152118_rename_doef_in_booking_prices_table extends Migration
{
    public function up()
    {
        $this->renameColumn('{{%booking_prices}}', 'doef', 'd_of_e');
    }

    public function down()
    {
        $this->renameColumn('{{%booking_prices}}', 'd_of_e', 'doef');
    }
}