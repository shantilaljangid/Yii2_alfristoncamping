<?php

use yii\db\Migration;

/**
 * Class m240509_113625_add_firstname_and_lastname_to_user_table
 */
class m240509_113625_add_firstname_and_lastname_to_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%user}}', 'firstname', $this->string()->notNull());
        $this->addColumn('{{%user}}', 'lastname', $this->string()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%user}}', 'firstname');
        $this->dropColumn('{{%user}}', 'lastname');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {
    }

    public function down()
    {
        echo "m240509_113625_add_firstname_and_lastname_to_user_table cannot be reverted.\n";

        return false;
    }
    */
}
?>