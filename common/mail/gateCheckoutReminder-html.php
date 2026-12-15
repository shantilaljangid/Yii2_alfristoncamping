<?php

use yii\helpers\Html;

/** @var array $d  see common\components\GateOverstayService::mailCheckout() */

$siteUrl = $d['siteUrl'];
$h = fn($v) => Html::encode((string)$v);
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
    <title>Your stay ends soon</title>
    <style>
        :root { color-scheme: light; supported-color-schemes: light; }
        html, body {
            margin: 0 auto !important;
            padding: 0 !important;
            height: 100% !important;
            width: 100% !important;
        }
        * { -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; }
        div[style*="margin: 16px 0"] { margin: 0 !important; }
        #MessageViewBody, #MessageWebViewDiv { width: 100% !important; }
        table, td { mso-table-lspace: 0pt !important; mso-table-rspace: 0pt !important; }
        table {
            border-spacing: 0 !important;
            table-layout: fixed !important;
            margin: 0 auto !important;
        }
        img { -ms-interpolation-mode: bicubic; }
        a { text-decoration: none; }
        a[x-apple-data-detectors],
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
        .im { color: inherit !important; }
        .a6S { display: none !important; opacity: 0.01 !important; }
        img.g-img + div { display: none !important; }
        @media only screen and (min-device-width: 320px) and (max-device-width: 374px) {
            u ~ div .email-container { min-width: 320px !important; }
        }
        @media only screen and (min-device-width: 375px) and (max-device-width: 413px) {
            u ~ div .email-container { min-width: 375px !important; }
        }
        @media only screen and (min-device-width: 414px) {
            u ~ div .email-container { min-width: 414px !important; }
        }
        @media screen and (max-width: 700px) {
            .stack-column, .stack-column-center {
                display: block !important;
                width: 100% !important;
                max-width: 100% !important;
                direction: ltr !important;
            }
            .email-container p { font-size: 17px !important; }
            .email-container { width: 100% !important; }
            .email-content { padding-left: 18px !important; padding-right: 18px !important; }
        }
    </style>
</head>
<body width="100%"
    style="margin: 0; padding: 0 !important; font-family: 'Calibri', sans-serif; mso-line-height-rule: exactly; background-color: #ffffff;">
    <center style="width: 100%; background-color: #ffffff;">
        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #ffffff;">
            <tbody>
                <tr>
                    <td align="center">
                        <table role="presentation" class="email-container" cellspacing="0" cellpadding="0" border="0"
                            width="700"
                            style="max-width: 700px; width: 100%; margin: auto; background: #FFFFFF;">
                            <tbody>
                                <tr>
                                    <td style="background-color: #F8F3F0;">
                                        <table role="presentation" border="0" width="100%" cellspacing="0" cellpadding="0"
                                            align="left" bgcolor="#F8F3F0" style="border-collapse: collapse;">
                                            <tbody>
                                                <tr>
                                                    <td style="background-color: #F8F3F0; text-align: center; height: 20px;">&nbsp;</td>
                                                </tr>
                                                <tr>
                                                    <td align="center">
                                                        <a href="<?= $siteUrl ?>" target="_blank">
                                                            <img
                                                                style="border:none; display:block; vertical-align:top; max-width:100%; height:auto;"
                                                                border="0" src="<?= $siteUrl . '/img/logo.png' ?>" alt="">
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="background-color: #F8F3F0; text-align: center; height: 20px;">&nbsp;</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="email-content" style="padding: 0 25px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            <tbody>
                                                <tr>
                                                    <td align="center" style="height:20px;">&nbsp;</td>
                                                </tr>
                                                <tr>
                                                    <td style="font-size:20px; font-weight:bold; color:#093542;">Hi <?= $h($d['firstName']) ?>,</td>
                                                </tr>
                                                <tr>
                                                    <td align="center" style="height:20px;">&nbsp;</td>
                                                </tr>
                                                <tr>
                                                    <td align="left" style="font-size:18px; line-height:26px; color:#333333;">
                                                        Your stay with us ends on <b><?= $h($d['endsAt']) ?></b>.
                                                        <?php if (!$d['sameTime']): ?>
                                                            You then have some extra time to pack up, so please be off the site by <b><?= $h($d['leaveBy']) ?></b> at the latest.
                                                        <?php else: ?>
                                                            Please be off the site by then.
                                                        <?php endif; ?>
                                                        <?php if ($d['gateLocked']): ?>
                                                            After that time the exit gate will not open automatically for your vehicle.
                                                        <?php endif; ?>
                                                        <?php if ($d['plates'] !== ''): ?><br><span style="font-size:15px; color:#666666;">Vehicle(s) on your booking: <?= $h($d['plates']) ?></span><?php endif; ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td align="center" style="height:16px;">&nbsp;</td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
                                                            style="background:#FFF7E6; border:1px solid #F0D9A8;">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="padding:14px 18px; font-size:16px; line-height:24px; color:#5a4300;">
                                                                        <b>Would you like to stay longer?</b> Please see reception before then<?php if ($d['phone'] !== ''): ?> (<b><?= $h($d['phone']) ?></b>)<?php endif; ?>
                                                                        and we will update your booking with extra nights, subject to availability. The extra nights are paid on site.
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <?php if ($d['note'] !== ''): ?>
                                                <tr>
                                                    <td align="center" style="height:14px;">&nbsp;</td>
                                                </tr>
                                                <tr>
                                                    <td align="left" style="font-size:16px; line-height:24px; color:#333333;"><?= nl2br($h($d['note'])) ?></td>
                                                </tr>
                                                <?php endif; ?>
                                                <tr>
                                                    <td align="center" style="height:16px;">&nbsp;</td>
                                                </tr>
                                                <tr>
                                                    <td align="left" style="font-size:13px; line-height:20px; color:#777777;">
                                                        Booking reference ACPBK-<?= (int)$d['bookingId'] ?>. This is an automatic reminder. If you have already left, please ignore it.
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
                                    <td class="email-content" style="padding: 0 25px; font-size:18px; line-height:24px; text-align:left; color:#333333;">
                                        Regards,
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="height:5px;">&nbsp;</td>
                                </tr>
                                <tr>
                                    <td class="email-content" style="padding: 0 25px; font-size:18px; line-height:24px; text-align:left;">
                                        <a href="<?= $siteUrl ?>" target="_blank" style="text-decoration:underline; color:#093542;"><?= $siteUrl ?></a>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="height:20px;">&nbsp;</td>
                                </tr>
                                <tr>
                                    <td style="background-color:#093542; border-top:1px solid #093542;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            <tbody>
                                                <tr>
                                                    <td style="width:20px;">&nbsp;</td>
                                                    <td>&nbsp;</td>
                                                    <td style="width:20px;">&nbsp;</td>
                                                </tr>
                                                <tr>
                                                    <td style="width:20px;">&nbsp;</td>
                                                    <td style="padding:0 20px;">
                                                        <table role="presentation"
                                                            style="border-collapse:collapse; font-family:Arial, Helvetica, sans-serif;"
                                                            border="0" cellspacing="0" cellpadding="0" align="center">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="padding:7px;">
                                                                        <a target="_blank" href="https://www.facebook.com/alfristoncampingpark126/">
                                                                            <img style="border:none; display:block; vertical-align:top; max-width:100%; height:auto;"
                                                                                src="<?= $siteUrl . '/img/facebook-icon.png' ?>" alt="Facebook">
                                                                        </a>
                                                                    </td>
                                                                    <td style="padding:7px;">
                                                                        <a target="_blank" href="https://twitter.com/hoad_kevin/">
                                                                            <img style="border:none; display:block; vertical-align:top; max-width:100%; height:auto;"
                                                                                src="<?= $siteUrl . '/img/twitter.png' ?>" alt="Twitter">
                                                                        </a>
                                                                    </td>
                                                                    <td style="padding:7px;">
                                                                        <a target="_blank" href="https://www.youtube.com/watch?v=m4QDG9Zb7sQ">
                                                                            <img style="border:none; display:block; vertical-align:top; max-width:100%; height:auto;"
                                                                                src="<?= $siteUrl . '/img/yout-tube.png' ?>" alt="YouTube">
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                    <td style="width:20px;">&nbsp;</td>
                                                </tr>
                                                <tr>
                                                    <td style="width:20px;">&nbsp;</td>
                                                    <td>&nbsp;</td>
                                                    <td style="width:20px;">&nbsp;</td>
                                                </tr>
                                                <tr>
                                                    <td style="width:20px;">&nbsp;</td>
                                                    <td style="padding:0 20px 25px; font-family:Arial,sans-serif; font-size:16px; line-height:20px; color:#ffffff; text-align:center;">
                                                        &copy; <?= date('Y') ?> <a style="color:#fff; text-decoration:none;" href="<?= $siteUrl ?>"><?= $siteUrl ?></a> All rights reserved.
                                                    </td>
                                                    <td style="width:20px;">&nbsp;</td>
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
    </center>
</body>
</html>
