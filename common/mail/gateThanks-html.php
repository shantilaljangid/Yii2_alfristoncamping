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
        <title>Thank you</title>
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
                                                        Thank you for staying with <b><?= $h($d['siteName']) ?></b><?php if ($d['visit'] !== ''): ?> from <b><?= $h($d['visit']) ?></b> to <b><?= $h($d['return']) ?></b><?php endif; ?>. We hope you had a wonderful time and wish you a safe journey home.
                                                    </td>
                                                </tr>
                                                <?php if (!empty($d['plate']) || !empty($d['time'])): ?>
                                                <tr>
                                                    <td style="height:18px;">&nbsp;</td>
                                                </tr>
                                                <tr>
                                                    <td style="font-size:17px; line-height:24px; font-weight:bold; color:#093542; padding-bottom:8px;">
                                                        Your departure details
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="background-color:#F7FAFA; padding:14px 18px; border-left:4px solid #093542; border:1px solid #E3ECEC;">
                                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse;">
                                                            <?php if (!empty($d['bookingId'])): ?>
                                                            <tr>
                                                                <td style="font-size:16px; line-height:25px; color:#444444; width:34%;">
                                                                    Booking reference
                                                                </td>
                                                                <td style="font-size:16px; line-height:25px; color:#222222; font-weight:bold;">
                                                                    <?= $h('ACPBK-' . $d['bookingId']) ?>
                                                                </td>
                                                            </tr>
                                                            <?php endif; ?>
                                                            <?php if (!empty($d['plate'])): ?>
                                                            <tr><td style="font-size:16px; line-height:25px; color:#444444; width:34%;">Vehicle</td><td style="font-size:16px; line-height:25px; color:#222222; font-weight:bold;"><?= $h($d['plate']) ?></td></tr>
                                                            <?php endif; ?>
                                                            <?php if (!empty($d['time'])): ?>
                                                            <tr><td style="font-size:16px; line-height:25px; color:#444444;">Gate event time</td><td style="font-size:16px; line-height:25px; color:#222222; font-weight:bold;"><?= $h($d['time']) ?></td></tr>
                                                            <?php endif; ?>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <?php endif; ?>
                                                <?php if ($d['reviewUrl'] !== ''): ?>
                                                <tr>
                                                    <td style="padding-top:18px; font-size:17px; line-height:25px; color:#333333;">
                                                        Enjoyed your stay? <a href="<?= $h($d['reviewUrl']) ?>" target="_blank" style="text-decoration:underline; color:#093542; font-weight:bold;">Leave a short review</a>. Your feedback would mean a lot to us.
                                                    </td>
                                                </tr>
                                                <?php endif; ?>
                                                <?php if ($d['emergencyPhone'] !== ''): ?>
                                                <tr>
                                                    <td style="padding-top:14px; font-size:16px; line-height:24px; color:#333333;">
                                                        Left something behind? Please contact our reception team on <b><?= $h($d['emergencyPhone']) ?></b> and we will do our best to help.
                                                    </td>
                                                </tr>
                                                <?php endif; ?>
                                                <?php if ($siteUrl !== ''): ?>
                                                <tr>
                                                    <td style="padding-top:14px; font-size:16px; line-height:24px; color:#333333;">
                                                        We would love to welcome you back. <a href="<?= $h($siteUrl) ?>" target="_blank" style="text-decoration:underline; color:#093542; font-weight:bold;">Book your next stay</a>.
                                                    </td>
                                                </tr>
                                                <?php endif; ?>
                                                <tr>
                                                    <td style="padding-top:20px; font-size:13px; line-height:20px; color:#777777;">
                                                        This is an automatic thank-you message sent following an exit gate event for a vehicle on your booking.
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

