<?php

use yii\db\Migration;

/**
 * Why a gate was opened by hand: the reason typed in the Open entry gate / Open exit gate / Emergency popup.
 * Shown in the "Gate commands" tab of Gate / ANPR Events. Run: php yii migrate
 */
class m261207_090000_add_reason_to_gate_command extends Migration
{
    public function up()
    {
        $this->addColumn('{{%gate_command}}', 'reason', $this->string(150)->null()->after('result'));
    }

    public function down()
    {
        $this->dropColumn('{{%gate_command}}', 'reason');
    }
}
