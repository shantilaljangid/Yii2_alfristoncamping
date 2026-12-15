<?php

namespace common\helpers;

use common\models\Bookings;
use Yii;

class GuestWelcomeEmailHelper
{
    public static function sendTestEmail($bookingId, $type)
    {
        // Only entry and exit events are allowed
        if (!in_array($type, ['entry', 'exit'], true)) {
            return false;
        }

        $booking = Bookings::findOne((int) $bookingId);

        if (!$booking || empty($booking->booking_person_email)) {
            Yii::error('ANPR test email: Booking or guest email not found.');
            return false;
        }

        $subject = $type === 'entry'
            ? 'ANPR ENTRY TEST - Alfriston Camping'
            : 'ANPR EXIT TEST - Alfriston Camping';

        $message = $type === 'entry'
            ? 'Entry event received successfully. Welcome Email process is working.'
            : 'Exit event received successfully. Thank You Email process is working.';

        try {
            $sent = Yii::$app->mailer->compose()
                ->setFrom(Yii::$app->params['adminEmail'])
                ->setTo($booking->booking_person_email)
                ->setSubject($subject)
                ->setTextBody(
                    "Hello " . $booking->booking_person_first_name . ",\n\n" .
                    $message . "\n\n" .
                    "Booking Reference: ACPBK-" . $booking->id . "\n" .
                    "Event Type: " . strtoupper($type) . "\n\n" .
                    "Alfriston Camping ANPR Test"
                )
                ->send();

            Yii::info(
                'ANPR ' . $type . ' test email result: ' . ($sent ? 'Sent' : 'Failed'),
                __METHOD__
            );

            return $sent;

        } catch (\Throwable $e) {
            Yii::error(
                'ANPR test email failed: ' . $e->getMessage(),
                __METHOD__
            );

            return false;
        }
    }
}
