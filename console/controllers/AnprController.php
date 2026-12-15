<?php

namespace console\controllers;

use common\models\AnprEvent;
use common\models\GateDevice;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\helpers\Console;

/**
 *  php yii anpr/create-device "Main gate"   create the site PC login, prints its API token
 *  php yii anpr/list                        show plates, entry window and exit window
 *  php yii anpr/purge 30                    delete plate reads + photos older than N days (daily cron)
 */
class AnprController extends Controller
{
    public function actionCreateDevice($name)
    {
        $d = GateDevice::create($name);
        $this->stdout("Device #{$d->id} \"{$d->name}\" created.\n", Console::FG_GREEN);
        $this->stdout("API token (GateBridge appsettings.json -> ApiToken):\n{$d->api_token}\n");
        return ExitCode::OK;
    }

    public function actionList()
    {
        $rows = Yii::$app->anpr->authorisedVehicles();
        foreach ($rows as $r) {
            $this->stdout(sprintf("%-10s %-32s entry %s -> %s   exit until %s\n",
                $r['plate'], mb_substr($r['label'], 0, 32), $r['valid_from'], $r['valid_to'], $r['exit_valid_to']));
        }
        $this->stdout(count($rows) . " plate(s).\n");
        return ExitCode::OK;
    }

    public function actionPurge($days = 30)
    {
        $cut = date('Y-m-d H:i:s', strtotime('-' . (int)$days . ' days'));
        $n = 0;
        foreach (AnprEvent::find()->where(['<', 'read_at', $cut])->each(500) as $e) {
            if ($e->image_path && is_file($e->image_path)) {
                @unlink($e->image_path);
            }
            $e->delete();
            $n++;
        }
        $this->stdout("Purged {$n} event(s).\n");
        return ExitCode::OK;
    }
}
