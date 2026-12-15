<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%testimonials}}`.
 */
class m240524_065929_add_new_column_to_testimonials_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%testimonials}}', 'status', $this->integer()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%testimonials}}', 'status');
    }
}