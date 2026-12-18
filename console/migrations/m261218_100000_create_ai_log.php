<?php

use yii\db\Migration;

/**
 * AI assistant audit log: one row per question asked in the admin AI assistant (Gate modules).
 * It stores the question, which tools ran, the outcome and token counts. It does not store the answer text.
 * Run: php yii migrate
 */
class m261218_100000_create_ai_log extends Migration
{
    public function safeUp()
    {
        $opts = $this->db->driverName === 'mysql'
            ? 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB' : null;

        $this->createTable('{{%ai_log}}', [
            'id'            => $this->primaryKey(),
            'user_id'       => $this->integer()->null(),
            'question'      => $this->string(500)->notNull(),
            'mode'          => $this->string(8)->notNull(),       // mock | live
            'tools_used'    => $this->string(255)->null(),        // comma-separated tool names
            'status'        => $this->string(16)->notNull(),      // ok | error | refused
            'error'         => $this->string(255)->null(),
            'answer_chars'  => $this->integer()->notNull()->defaultValue(0),
            'input_tokens'  => $this->integer()->null(),
            'output_tokens' => $this->integer()->null(),
            'duration_ms'   => $this->integer()->null(),
            'created_at'    => $this->dateTime()->notNull(),
        ], $opts);
        $this->createIndex('idx_ai_log_created', '{{%ai_log}}', 'created_at');
        $this->createIndex('idx_ai_log_user', '{{%ai_log}}', 'user_id');
    }

    public function safeDown()
    {
        $this->dropTable('{{%ai_log}}');
    }
}
