<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%testimonials}}`.
 */
class m240527_115015_add_featured_position_column_to_testimonials_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%testimonials}}', 'featured_position', $this->integer()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%testimonials}}', 'featured_position');
    }
}