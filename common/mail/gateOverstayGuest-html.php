<?php

use yii\helpers\Html;

/** @var array $d see common\components\GateOverstayService::mailGuest() */

$siteUrl = $d['siteUrl'];
$h = fn($v) => Html::encode((string)$v);
$phoneText = $d['phone'] !== '' ? ' (<b>' . $h($d['phone']) . '</b>)' : '';
?>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml"
    xmlns:v="urn:schemas-microsoft-com:vml"
    xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="format-detection" content="telephone=no,address=no,email=no,date=no,url=no">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>Check-out reminder</title>

    <style>
        :root {
            color-scheme: light;
            supported-color-schemes: light;
        }
        html, body {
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
        #MessageViewBody, #MessageWebViewDiv {
            width: 100% !important;
        }
        table, td {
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
        img.g-img + div {
            display: none !important;
        }
        @media only screen and (min-device-width: 320px) and (max-device-width: 374px) {
            u ~ div .email-container {
                min-width: 320px !important;
            }
        }
        @media only screen and (min-device-width: 375px) and (max-device-width: 413px) {
            u ~ div .email-container {
                min-width: 375px !important;
            }
        }
        @media only screen and (min-device-width: 414px) {
            u ~ div .email-container {
                min-width: 414px !important;
            }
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
    style="margin:0; padding:0 !important; font-family:'Calibri',sans-serif; mso-line-height-rule:exactly; background-color:#ffffff;">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
    style="width:100%; background-color:#ffffff;">
    <tbody>
        <tr>
            <td align="center">
                <table class="email-container" role="presentation" cellspacing="0" cellpadding="0"
                    border="0" width="100%"
                    style="max-width:700px; width:100%; margin:auto; background:#FFFFFF;">
                    <tbody>
                        <!-- Header / Logo -->
                        <tr>
                            <td style="background-color:#F8F3F0;">
                                <table class="deviceWidth" border="0" width="100%" cellspacing="0"
                                    cellpadding="0" align="left" bgcolor="#F8F3F0"
                                    style="border-collapse:collapse;">
                                    <tbody>
                                        <tr>
                                            <td style="background-color:#F8F3F0; text-align:center; height:20px;">&nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" align="center">
                                                <a href="<?= $h($siteUrl) ?>" target="_blank">
                                                    <img
                                                        style="border:none; display:block; vertical-align:top; max-width:100%;"
                                                        border="0"
                                                        class="deviceWidth center"
                                                        src="<?= $h($siteUrl . '/img/logo.png') ?>"
                                                        alt="Alfriston Camping Park">
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="background-color:#F8F3F0; text-align:center; height:20px;">&nbsp;</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>

                        <!-- Email Content -->
                        <tr>
                            <td style="padding:0 20px;">
                                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                    <tbody>
                                        <tr>
                                            <td align="center" style="height:20px;">&nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td style="font-size:20px; font-weight:bold; color:#093542;">
                                                Hi <?= $h($d['firstName']) ?>,
                                            </td>
                                        </tr>
                                        <tr>
                                            <td align="center" style="height:20px;">&nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td align="left" style="font-size:18px; line-height:26px; color:#333333;">
                                                Our gate system shows that your vehicle
                                                <b><?= $h($d['plate']) ?></b> is still on site. Your booking ended on
                                                <b><?= $h($d['return']) ?></b> and the latest time to leave was
                                                <b><?= $h($d['checkoutBy']) ?></b>.
                                                <?php if ($d['gateLocked']): ?>
                                                    The exit gate will no longer open automatically for your vehicle,
                                                    so please come to reception and we will let you out.
                                                <?php else: ?>
                                                    Please make your way out as soon as you can.
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td align="center" style="height:16px;">&nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0"
                                                    border="0"
                                                    style="background:#FFF7E6; border:1px solid #F0D9A8;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="padding:14px 18px; font-size:16px; line-height:24px; color:#5a4300;">
                                                                <b>Please visit reception</b><?= $phoneText ?>.
                                                                <?php if ($d['gateLocked']): ?>
                                                                    We will open the gate for you and take payment for the extra time on site.
                                                                <?php else: ?>
                                                                    Please pay for the extra time on site, or leave as soon as you can.
                                                                <?php endif; ?>
                                                                If you would like to stay longer, we can update your booking, subject to availability.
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
                                                <td align="left" style="font-size:16px; line-height:24px; color:#333333;">
                                                    <?= nl2br($h($d['note'])) ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>

                                        <tr>
                                            <td align="center" style="height:16px;">&nbsp;</td>
                                        </tr>
                                        <tr>
                                            <td align="left" style="font-size:13px; line-height:20px; color:#777777;">
                                                Booking reference ACPBK-<?= (int)$d['bookingId'] ?>.
                                                This is an automatic reminder. If you have already left, please ignore it.
                                            </td>
                                        </tr>
                                        <tr>
                                            <td align="center" style="height:20px;">&nbsp;</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>

                        <!-- Regards / Website -->
                        <tr>
                            <td style="padding:0 20px; font-size:18px; line-height:24px;">Regards,</td>
                        </tr>
                        <tr>
                            <td align="center" style="height:5px;">&nbsp;</td>
                        </tr>
                        <tr>
                            <td style="padding:0 20px; font-size:18px; line-height:24px; text-align:justify;">
                                <a href="<?= $h($siteUrl) ?>" target="_blank"
                                    style="text-decoration:underline; color:#093542;">
                                    <?= $h($siteUrl) ?>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td align="center" style="height:20px;">&nbsp;</td>
                        </tr>

                        <!-- Footer -->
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
                                                <table style="border-collapse:collapse; font-family:Arial,Helvetica,sans-serif;"
                                                    border="0" cellspacing="0" cellpadding="0" align="center">
                                                    <tbody>
                                                        <tr>
                                                            <td style="padding:7px;">
                                                                <a target="_blank" href="https://www.facebook.com/alfristoncampingpark126/">
                                                                    <img
                                                                        style="border:none; display:block; vertical-align:top; max-width:100%; height:auto;"
                                                                        src="<?= $h($siteUrl . '/img/facebook-icon.png') ?>"
                                                                        alt="Facebook">
                                                                </a>
                                                            </td>
                                                            <td style="padding:7px;">
                                                                <a target="_blank" href="https://twitter.com/hoad_kevin/">
                                                                    <img
                                                                        style="border:none; display:block; vertical-align:top; max-width:100%; height:auto;"
                                                                        src="<?= $h($siteUrl . '/img/twitter.png') ?>"
                                                                        alt="Twitter">
                                                                </a>
                                                            </td>
                                                            <td style="padding:7px;">
                                                                <a target="_blank" href="https://www.youtube.com/watch?v=m4QDG9Zb7sQ">
                                                                    <img
                                                                        style="border:none; display:block; vertical-align:top; max-width:100%; height:auto;"
                                                                        src="<?= $h($siteUrl . '/img/yout-tube.png') ?>"
                                                                        alt="YouTube">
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
                                                &copy; <?= date('Y') ?>
                                                <a style="color:#fff; text-decoration:none;" href="<?= $h($siteUrl) ?>">
                                                    <?= $h($siteUrl) ?>
                                                </a>
                                                All rights reserved.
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
</body>
</html>
