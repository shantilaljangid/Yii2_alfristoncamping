<?php
use yii\helpers\Html;

/** @var array $d  see common\components\GateMail::buildData() */

$siteUrl = $d['siteUrl'];
$h = fn($v) => Html::encode((string)$v);
// one line: Label : value
$line = fn($label, $value) => '<br />' . $h($label) . ' : <b>' . $h($value) . '</b> <br />';
?>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml"
    xmlns:o="urn:schemas-microsoft-com:office:office">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta name="viewport" content="width=device-width">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="x-apple-disable-message-reformatting">
        <meta name="format-detection" content="telephone=no,address=no,email=no,date=no,url=no">
        <meta name="color-scheme" content="light">
        <meta name="supported-color-schemes" content="light">
        <title>Welcome</title>
        <style>
        :root {
        color-scheme: light;
        supported-color-schemes: light;
        }
        html,
        body {
        margin: 0 auto !important;
        padding: 0 !important;
        height: 100% !important;
        width: 100% !important;
        }
        * {
        -ms-text-size-adjust: 100%;
        -webkit-text-size-adjust: 100%;
        }
        div[style*="margin: 16px 0"] {
        margin: 0 !important;
        }
        #MessageViewBody,
        #MessageWebViewDiv {
        width: 100% !important;
        }
        table,
        td {
        mso-table-lspace: 0pt !important;
        mso-table-rspace: 0pt !important;
        }
        table {
        border-spacing: 0 !important;
        table-layout: fixed !important;
        margin: 0 auto !important;
        }
        img {
        -ms-interpolation-mode: bicubic;
        }
        a {
        text-decoration: none;
        }
        a[x-apple-data-detectors],
        /* iOS */
        .unstyle-auto-detected-links a,
        .aBn {
        border-bottom: 0 !important;
        cursor: default !important;
        color: inherit !important;
        text-decoration: none !important;
        font-size: inherit !important;
        font-family: inherit !important;
        font-weight: inherit !important;
        line-height: inherit !important;
        }
        .im {
        color: inherit !important;
        }
        .a6S {
        display: none !important;
        opacity: 0.01 !important;
        }
        img.g-img+div {
        display: none !important;
        }
        @media only screen and (min-device-width: 320px) and (max-device-width: 374px) {
        u~div .email-container {
        min-width: 320px !important;
        }
        }
        @media only screen and (min-device-width: 375px) and (max-device-width: 413px) {
        u~div .email-container {
        min-width: 375px !important;
        }
        }
        @media only screen and (min-device-width: 414px) {
        u~div .email-container {
        min-width: 414px !important;
        }
        }
        </style>
        <style>
        .button-td,
        .button-a {
        transition: all 100ms ease-in;
        }
        .button-td-primary:hover,
        .button-a-primary:hover {
        background: #555555 !important;
        border-color: #555555 !important;
        }
        @media screen and (min-width: 701px) {
        .hide-desktop {
        display: none !important;
        }
        }
        @media screen and (max-width: 700px) {
        .stack-column,
        .stack-column-center {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        direction: ltr !important;
        }
        .stack-column-center {
        text-align: center !important;
        }
        .center-on-narrow {
        text-align: center !important;
        display: block !important;
        margin-left: auto !important;
        margin-right: auto !important;
        float: none !important;
        width: 100% !important;
        }
        table.center-on-narrow {
        display: inline-block !important;
        }
        .hide-mob {
        display: none !important;
        }
        .hide-desktop {
        display: table-row !important;
        }
        .email-container p {
        font-size: 17px !important;
        }
        }
        </style>
    </head>
    <body width="100%"
        style="margin: 0; padding: 0 !important; font-family: &#39;Calibri&#39;, sans-serif; mso-line-height-rule: exactly; background-color: #ffffff;"
        data-new-gr-c-s-check-loaded="14.1112.0" data-gr-ext-installed="">
        <table style="width: 100%; background-color: #ffffff;">
            <tbody>
                <tr>
                    <td align="center">
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                            style="max-width:700px; width:100%; margin:auto; background:#FFFFFF;">
                            <tbody>
                                <tr>
                                    <td style="background-color: #F8F3F0;">
                                        <table class="deviceWidth" border="0" width="100%" cellspacing="0" cellpadding="0"
                                            align="left" bgcolor="#F8F3F0" style="border-collapse: collapse;">
                                            <tbody>
                                                <tr>
                                                    <td style="background-color: #F8F3F0; text-align: center; height: 20px">&nbsp;</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="3" align="center">
                                                        <a href="#" target="_blank">
                                                            <img
                                                            style="border:none; display: block; vertical-align: top; max-width: 100%; "
                                                            border="0" class="deviceWidth center"
                                                        src="<?= $siteUrl. '/img/logo.png' ?>" alt=""></a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="background-color: #F8F3F0; text-align: center; height: 20px">&nbsp;</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    
                                </tr>
                                <tr>
                                    <td>
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            <tbody>
                                                
                                                <tr>
                                                    <td align="center" style="height:20px;">&nbsp;</td>
                                                </tr>
                                                <tr>
                                                    <td style="font-size:20px; font-weight:bold; color:#093542;">Hi <?= $h($d['firstName']) ?>,</td>
                                                </tr>
                                                <tr>
                                                    <td align="center" style="height:12px;">&nbsp;</td>
                                                </tr>
                                                <tr>
                                                    <td style="font-size:18px; line-height:26px; color:#333333;">
                                                        Welcome to <b><?= $h($d['siteName']) ?></b>! The entry gate has just opened<?php if ($d['plate'] !== ''): ?> for your vehicle (<b style="color:#093542;"><?= $h($d['plate']) ?></b>)<?php endif; ?><?php if ($d['time'] !== ''): ?> at <b><?= $h($d['time']) ?></b><?php endif; ?>. We hope you have a wonderful stay.
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="height:18px;">&nbsp;</td>
                                                </tr>
                                                <tr>
                                                    <td style="font-size:17px; line-height:24px; font-weight:bold; color:#093542; padding-bottom:8px;">Your booking details</td>
                                                </tr>
                                                <tr>
                                                    <td style="background-color:#F7FAFA; padding:16px 18px; border-left:4px solid #093542; border:1px solid #E3ECEC;">
                                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse;">
                                                            <!-- <tr>
                                                                <td colspan="2" style="font-size:17px; line-height:24px; font-weight:bold; color:#093542; padding-bottom:10px;">Your booking details</td>
                                                            </tr> -->
                                                            <?php if (!empty($d['bookingId'])): ?>
                                                            <tr>
                                                                <td style="font-size:16px; line-height:25px; color:#444444; width:34%;">Booking reference</td>
                                                                <td style="font-size:16px; line-height:25px; color:#222222; font-weight:bold;">
                                                                    <?= $h('ACPBK-' . $d['bookingId']) ?>
                                                                </td>
                                                            </tr>
                                                            <?php endif; ?>
                                                            <tr>
                                                                <td style="font-size:16px; line-height:25px; color:#444444; width:34%;">Stay dates</td>
                                                                <td style="font-size:16px; line-height:25px; color:#222222; font-weight:bold;"><?= $h($d['visit'] . ' - ' . $d['return']) ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td style="font-size:16px; line-height:25px; color:#444444;">Guests</td>
                                                                <td style="font-size:16px; line-height:25px; color:#222222; font-weight:bold;"><?= $h($d['guests'] . ' guest' . ($d['guests'] == 1 ? '' : 's') . ($d['dogs'] > 0 ? ', ' . $d['dogs'] . ' dog' . ($d['dogs'] == 1 ? '' : 's') : '')) ?></td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <?php if ($d['quietHours'] !== '' || $d['wifiName'] !== '' || $d['wifiPassword'] !== '' || $d['emergencyPhone'] !== ''): ?>
                                                <tr>
                                                    <td style="height:18px;">&nbsp;</td>
                                                </tr>
                                                <tr>
                                                    <td style="font-size:17px; line-height:24px; font-weight:bold; color:#093542; padding-bottom:8px;">Useful information for your stay</td>
                                                </tr>
                                                <tr>
                                                    <td style="background-color:#F7FAFA; padding:14px 18px; border:1px solid #E3ECEC;">
                                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse;">
                                                            <?php if ($d['quietHours'] !== ''): ?>
                                                            <tr><td style="font-size:16px; line-height:25px; color:#444444;">Quiet hours</td><td style="font-size:16px; line-height:25px; color:#222222; font-weight:bold;"><?= $h($d['quietHours']) ?></td></tr>
                                                            <?php endif; ?>
                                                            <?php if ($d['wifiName'] !== ''): ?>
                                                            <tr><td style="font-size:16px; line-height:25px; color:#444444;">WiFi network</td><td style="font-size:16px; line-height:25px; color:#222222; font-weight:bold;"><?= $h($d['wifiName']) ?></td></tr>
                                                            <?php endif; ?>
                                                            <?php if ($d['wifiPassword'] !== ''): ?>
                                                            <tr><td style="font-size:16px; line-height:25px; color:#444444;">WiFi password</td><td style="font-size:16px; line-height:25px; color:#222222; font-weight:bold;"><?= $h($d['wifiPassword']) ?></td></tr>
                                                            <?php endif; ?>
                                                            <?php if ($d['emergencyPhone'] !== ''): ?>
                                                            <tr><td style="font-size:16px; line-height:25px; color:#444444;">Reception / emergency</td><td style="font-size:16px; line-height:25px; color:#222222; font-weight:bold;"><?= $h($d['emergencyPhone']) ?></td></tr>
                                                            <?php endif; ?>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <?php endif; ?>
                                                <?php if ($d['mapUrl'] !== ''): ?>
                                                <tr>
                                                    <td style="font-size:16px; line-height:24px; padding-top:16px; color:#333333;">Find your way around: <a href="<?= $h($d['mapUrl']) ?>" target="_blank" style="text-decoration:underline; color:#093542; font-weight:bold;">View the site map</a></td>
                                                </tr>
                                                <?php endif; ?>
                                                <?php if ($d['extraNote'] !== ''): ?>
                                                <tr>
                                                    <td style="padding-top:16px; font-size:16px; line-height:24px; color:#333333;">
                                                        <b style="color:#093542;">A note from the campsite</b><br /><?= nl2br($h($d['extraNote'])) ?>
                                                    </td>
                                                </tr>
                                                <?php endif; ?>
                                                <?php if ($d['emergencyPhone'] !== '' || $d['emergencyNote'] !== ''): ?>
                                                <tr>
                                                    <td style="padding-top:16px; font-size:16px; line-height:24px; color:#333333;">
                                                        <b style="color:#093542;">In an emergency</b><br />
                                                        Please call <b>999</b> first.<?php if ($d['emergencyPhone'] !== ''): ?> You can then contact reception on <b><?= $h($d['emergencyPhone']) ?></b>.<?php endif; ?>
                                                        <?php if ($d['emergencyNote'] !== ''): ?><br /><?= nl2br($h($d['emergencyNote'])) ?><?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php endif; ?>
                                                <tr>
                                                    <td style="padding-top:20px; font-size:13px; line-height:20px; color:#777777;">
                                                        This is an automatic message to welcome you after the entry gate opened for a vehicle on your booking.
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td align="center" style="height:20px;">&nbsp;</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>

                                        <tr>                                            
                                            <td style="font-size:18px; line-height:24px;">Regards,</td>
                                        </tr>
                                        <tr>
                                            <td align="center" style="height:5px;"></td>
                                        </tr>
                                        <tr>
                                            <td style="font-size:18px; line-height:24px; text-align: justify;">

                                                <a href="<?= $siteUrl ?>" target="_blank" style="text-decoration: underline; color: #093542;"><?= $siteUrl ?></a>
                                                </td>
                                        </tr>

                                        <tr>
                                            <td align="center" style="height:20px;"></td>
                                        </tr>

                                    <tr>
                                        <td style="background-color: #093542; border-top: 1px solid #093542;">
                                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 20px">&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td style="width: 20px">&nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 20px">&nbsp;</td>
                                                        <td style="padding: 0 20px 0px;
                                                            ">
                                                            <table 
                                                                style="border-collapse: collapse; font-family: Arial, Helvetica, sans-serif;"
                                                                border="0" cellspacing="0" cellpadding="0" align="center">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="padding:7px">
                                                                            <a target="_blank" href="https://www.facebook.com/alfristoncampingpark126/"><img style="border:none; display: block; vertical-align: top; max-width: 100%; height: auto;" class="deviceWidth center"
                                                                        src="<?= $siteUrl. '/img/facebook-icon.png' ?>"></a></td>

                                                                        <td style="padding:7px">
                                                                            <a target="_blank" href="https://twitter.com/hoad_kevin/"><img style="border:none; display: block; vertical-align: top; max-width: 100%; height: auto;" class="deviceWidth center"
                                                                        src="<?= $siteUrl. '/img/twitter.png' ?>"></a></td>

                                                                      <!-- <td style="padding:7px">
                                                                            <a target="_blank" href="#"><img style="border:none; display: block; vertical-align: top; max-width: 100%; height: auto;" class="deviceWidth center"
                                                                        src="<?= $siteUrl. '/img/google-plus.png' ?>"></a></td>

                                                                       <td style="padding:7px">
                                                                            <a target="_blank" href="#"><img style="border:none; display: block; vertical-align: top; max-width: 100%; height: auto;" class="deviceWidth center"
                                                                        src="<?= $siteUrl. '/img/instagram.png' ?>"></a></td>

                                                                    <td style="padding:7px">
                                                                            <a target="_blank" href="#"><img style="border:none; display: block; vertical-align: top; max-width: 100%; height: auto;" class="deviceWidth center"
                                                                        src="<?= $siteUrl. '/img/pinter.png' ?>"></a></td>


                                                                     <td style="padding:7px">
                                                                            <a target="_blank" href="#"><img style="border:none; display: block; vertical-align: top; max-width: 100%; height: auto;" class="deviceWidth center"
                                                                        src="<?= $siteUrl. '/img/v-icon.png' ?>"></a></td> -->


                                                                     <td style="padding:7px">
                                                                            <a target="_blank" href="https://www.youtube.com/watch?v=m4QDG9Zb7sQ"><img style="border:none; display: block; vertical-align: top; max-width: 100%; height: auto;" class="deviceWidth center"
                                                                        src="<?= $siteUrl. '/img/yout-tube.png' ?>"></a></td>
                                                                  
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                        <td style="width: 20px">&nbsp;</td>
                                                    </tr>
                                                   
                                                    <tr>
                                                        <td style="width: 20px">&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td style="width: 20px">&nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 20px">&nbsp;</td>
                                                        <td
                                                            style="padding: 0 20px 25px; font-family: Arial,sans-serif; font-size: 16px; line-height: 20px; color: #ffffff; text-align: center;">
                                                            © <?= date('Y') ?> <a style="color:#fff; text-decoration:none;" href="<?= $siteUrl ?>"><?= $siteUrl ?></a> All rights reserved.
                                                            </td>
                                                        <td style="width: 20px">&nbsp;</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
        <grammarly-desktop-integration data-grammarly-shadow-root="true"></grammarly-desktop-integration>
    </body>
</html>

