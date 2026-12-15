<?php

use yii\db\Migration;

/**
 * Class m240513_094602_add_last_login_details_to_user_table
 */
class m240513_094602_add_last_login_details_to_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Add last_login_ip column of type string and lastvisit_at column of type timestamp
        $this->addColumn('user', 'last_login_ip', $this->string(45));
        $this->addColumn('user', 'lastvisit_at', $this->timestamp());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Reverting the process. Dropping the columns that we added in safeUp()
        $this->dropColumn('user', 'last_login_ip');
        $this->dropColumn('user', 'lastvisit_at');

        echo "m240513_094602_add_last_login_details_to_user_table reverted.\n";

        return true;
    }
}