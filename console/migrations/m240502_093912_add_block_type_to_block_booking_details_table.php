<?php

use yii\db\Migration;

/**
 * Class m240502_093912_add_block_type_to_block_booking_details_table
 */
class m240502_093912_add_block_type_to_block_booking_details_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('block_booking_details', 'block_type', $this->string());
    }
    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('block_booking_details', 'block_type');
    }
    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240502_093912_add_block_type_to_block_booking_details_table cannot be reverted.\n";

        return false;
    }
    */
}
