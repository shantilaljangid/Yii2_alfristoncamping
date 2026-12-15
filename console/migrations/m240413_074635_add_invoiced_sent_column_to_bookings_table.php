<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%bookings}}`.
 */
class m240413_074635_add_invoiced_sent_column_to_bookings_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%bookings}}', 'invoiced_sent', $this->boolean()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%bookings}}', 'invoiced_sent');
    }
}