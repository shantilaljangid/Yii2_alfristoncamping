<?php

use yii\db\Migration;

/**
 * Exit camera support: every plate read and every admin "Open gate" command
 * now says which gate it is for (entry / exit).
 */
class m261003_000000_add_gate_direction extends Migration
{
    public function safeUp()
    {
        $this->addColumn('{{%anpr_event}}', 'direction', $this->string(8)->notNull()->defaultValue('entry')->after('device_id'));
        $this->addColumn('{{%anpr_event}}', 'camera', $this->string(32)->null()->after('direction'));
        $this->createIndex('idx_anpr_event_direction', '{{%anpr_event}}', ['direction', 'read_at']);

        $this->addColumn('{{%gate_command}}', 'gate', $this->string(8)->notNull()->defaultValue('entry')->after('command'));
    }

    public function safeDown()
    {
        $this->dropColumn('{{%gate_command}}', 'gate');
        $this->dropIndex('idx_anpr_event_direction', '{{%anpr_event}}');
        $this->dropColumn('{{%anpr_event}}', 'camera');
        $this->dropColumn('{{%anpr_event}}', 'direction');
    }
}
