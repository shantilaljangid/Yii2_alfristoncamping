<?php

use common\models\GateSetting;
use yii\helpers\Html;

/**
 * Red banner for the gate admin pages (Gate / ANPR Events, Staff & Emergency Vehicles, Gate Settings, Overstay Alerts).
 * It shows only while a guest email test address is saved in Gate Settings: every guest email then goes to that
 * address and real guests get nothing.
 *
 * Use:  <?= $this->render('//gate/_test_mode_banner') ?>
 * On the Gate Settings page itself:  <?= $this->render('//gate/_test_mode_banner', ['onSettingsPage' => true]) ?>
 *
 * @var yii\web\View $this
 * @var bool $onSettingsPage optional, true on the Gate Settings page (no link, shows how to switch it off)
 */

$onSettingsPage = !empty($onSettingsPage);

// the address that is SAVED now (not what is typed in a form), because that is where the emails go
$guestTestTo = trim((string)(GateSetting::all()[GateSetting::GUEST_MAIL_TEST_TO] ?? ''));

if ($guestTestTo !== ''):
    $this->registerCss('.gate-test-banner{display:flex;flex-wrap:wrap;align-items:center;gap:4px 12px;background:#dc3545;color:#fff;border-radius:8px;padding:10px 16px;margin-bottom:12px;font-size:14px}.gate-test-banner a{margin-left:auto;color:#fff;font-weight:700;text-decoration:underline;text-underline-offset:3px;white-space:nowrap}');
    ?>
    <div class="gate-test-banner" role="alert">
        <span>
            <b>Guest email TEST MODE is ON.</b> Every guest email (welcome, thank-you and overstay reminders) goes to
            <b><?= Html::encode($guestTestTo) ?></b> only. Real guests are not getting any emails.
            <?php if ($onSettingsPage): ?>
                To send emails to guests, clear the "Test mode" address in the Guest emails section below and save.
            <?php endif; ?>
        </span>
        <?php if (!$onSettingsPage): ?>
            <?= Html::a('Change in Gate Settings', ['gate-settings/index']) ?>
        <?php endif; ?>
    </div>
<?php endif; ?>
