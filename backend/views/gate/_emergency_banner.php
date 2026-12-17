<?php

use common\models\AnprEvent;
use common\models\GateDevice;
use yii\helpers\Html;

/**
 * Red banner for the gate admin pages (Staff & Emergency Vehicles, Gate Settings, Overstay Alerts).
 * It shows only while emergency mode is on, and links to Gate / ANPR Events where it is switched off.
 * (Gate / ANPR Events has its own banner, with the switch-off button in the Gate PC box.)
 *
 * Use:  <?= $this->render('//gate/_emergency_banner') ?>
 *
 * @var yii\web\View $this
 */

$emDevices = GateDevice::find()->where(['status' => 1, 'emergency_mode' => 1])->all();

if ($emDevices):
    // who switched it on, and why (from the log row, the same way the Gate / ANPR Events page reads it)
    $emWho = [];
    foreach ($emDevices as $emDevice) {
        $ev = AnprEvent::find()->where(['device_id' => $emDevice->id, 'plate_read' => 'EMERGENCY'])
            ->andWhere(['like', 'reason', 'Emergency mode ON by'])->orderBy(['id' => SORT_DESC])->one();
        if ($ev && preg_match('/^Emergency mode ON by (.+?)(?: - (.*))?$/su', (string)$ev->reason, $m)) {
            $emWho[] = ['by' => $m[1], 'reason' => $m[2] ?? ''];
        }
    }

    $this->registerCss('.gate-emerg-banner{display:flex;flex-wrap:wrap;align-items:center;gap:4px 16px;background:#dc3545;color:#fff;border-radius:8px;padding:10px 16px;margin-bottom:12px;font-size:14px}.gate-emerg-banner a{margin-left:auto;color:#fff;font-weight:700;text-decoration:underline;text-underline-offset:3px;white-space:nowrap}.gate-emerg-banner small{display:block}');
    ?>
    <div class="gate-emerg-banner" role="alert">
        <span>
            <i class="bi bi-exclamation-octagon-fill" aria-hidden="true"></i>
            <b>EMERGENCY MODE IS ON</b> - both gates are open for every car.
            <?php foreach ($emWho as $w): ?>
                <small>Switched on by <b><?= Html::encode($w['by']) ?></b><?= $w['reason'] !== '' ? ' - reason: <b>' . Html::encode($w['reason']) . '</b>' : '' ?></small>
            <?php endforeach; ?>
        </span>
        <?= Html::a('Go to Gate / ANPR Events to switch it off', ['gate/index']) ?>
    </div>
<?php endif; ?>
