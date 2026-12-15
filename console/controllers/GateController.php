<?php

namespace console\controllers;

use common\models\GateDevice;
use common\models\GateSetting;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\helpers\Console;

/**
 *  php yii gate/check-offline                 email the Gate Settings alert address when a gate PC is offline (cron every 5 min)
 *  php yii gate/check-offline --minutes=15    offline = no check-in for this many minutes (default 15)
 *  php yii gate/send-mails                    send guest welcome / thank-you emails that are still waiting (cron every 5 min)
 *  php yii gate/check-overstay                cars still on site after the stay ended: alert staff, remind the guest, "stay ends soon" email (cron every 5 min)
 *
 * One email when a gate PC goes offline, one when it is back online. Nothing is repeated in between.
 */
class GateController extends Controller
{
    /** @var int minutes without a check-in before a gate PC counts as offline */
    public $minutes = 15;

    public function options($actionID)
    {
        return array_merge(parent::options($actionID), ['minutes']);
    }

    /** Retry guest emails that were not sent right away (mail server busy). Each is tried up to 3 times within 24 hours. */
    public function actionSendMails($limit = 50)
    {
        [$sent, $failed] = \common\components\GateMail::sendPending((int)$limit);
        $this->stdout("Guest emails: {$sent} sent, {$failed} failed.\n", $failed ? Console::FG_RED : Console::FG_GREEN);
        return ExitCode::OK;
    }

    /** Overstay alerts (Gate Settings > Overstay alerts). Needs params['gateExitEnabled'] (exit camera). */
    public function actionCheckOverstay()
    {
        if (!\common\components\GateOverstayService::featureOn()) {
            $this->stdout("Overstay alerts are off (Gate Settings) - nothing to do.\n");
            return ExitCode::OK;
        }
        $r = \common\components\GateOverstayService::run();
        $this->stdout("Overstay: {$r['open']} open ({$r['new']} new), {$r['closed']} closed, "
            . "{$r['staff_mails']} staff email, {$r['guest_mails']} guest reminders, {$r['pre_mails']} stay-ends-soon emails.\n", $r['open'] ? Console::FG_YELLOW : Console::FG_GREEN);
        return ExitCode::OK;
    }

    public function actionCheckOffline()
    {
        $emails = GateSetting::alertEmails();
        if (!$emails) {
            $this->stdout("No alert email set in Gate Settings - nothing to do.\n");
            return ExitCode::OK;
        }

        $minutes = max(1, (int)$this->minutes);
        $cutoff = date('Y-m-d H:i:s', time() - $minutes * 60);

        foreach (GateDevice::find()->where(['status' => 1])->all() as $device) {
            if (!$device->last_seen_at) {
                // never connected yet (not installed), so there is nothing to alert about
                $this->stdout("{$device->name}: never connected - skipped.\n");
                continue;
            }
            $offline = $device->last_seen_at < $cutoff;

            if ($offline && !$device->offline_alert_at) {
                if ($this->send($emails, $device, true)) {
                    $device->updateAttributes(['offline_alert_at' => date('Y-m-d H:i:s')]);
                    $this->stdout("{$device->name}: offline since {$device->last_seen_at} - alert sent.\n", Console::FG_RED);
                }
            } elseif ($offline) {
                $this->stdout("{$device->name}: still offline (alert already sent at {$device->offline_alert_at}).\n");
            } elseif ($device->offline_alert_at) {
                if ($this->send($emails, $device, false)) {
                    $device->updateAttributes(['offline_alert_at' => null]);
                    $this->stdout("{$device->name}: back online - email sent.\n", Console::FG_GREEN);
                }
            } else {
                $this->stdout("{$device->name}: online (last seen {$device->last_seen_at}).\n");
            }
        }
        return ExitCode::OK;
    }

    private function send(array $emails, GateDevice $device, bool $offline): bool
    {
        $subject = $offline
            ? "Gate PC offline: {$device->name} - barriers will not open automatically"
            : "Gate PC back online: {$device->name}";
        try {
            $sent = Yii::$app->mailer->compose('gateOffline-html', [
                    'device'  => $device,
                    'offline' => $offline,
                    'minutes' => (int)$this->minutes,
                ])
                ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName']])
                ->setTo($emails)
                ->setSubject($subject)
                ->send();
        } catch (\Throwable $e) {
            Yii::error('Gate alert email failed: ' . $e->getMessage(), __METHOD__);
            $sent = false;
        }
        if (!$sent) {
            $this->stderr("{$device->name}: email could not be sent - will try again next run.\n", Console::FG_RED);
        }
        return $sent;
    }
}
