<?php
return [
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'components' => [
        'cache' => [
            'class' => \yii\caching\FileCache::class,
        ],

        // Hikvision ANPR gate
        'anpr' => [
            'class'          => \common\components\AnprService::class,
            'activeStatuses' => [1],               // booking_status allowed at the gate (1 = Verified)
            'accessFromTime' => '00:00:00',        // entry from visit_date 00:00
            'accessToTime'   => '23:59:59',        // entry until return_date 23:59
            'exitGraceHours' => 12,                // exit ("Booked" policy) until 12 h after return_date 23:59
            'exitPolicy'     => 'Booked',          // Booked = only booked/staff cars leave; Any = every car
            'timeZone'       => 'Europe/London',   // gate uses UK time; rest of the site unchanged
            // accessFromTime, accessToTime, exitGraceHours and exitPolicy are defaults:
            // admin -> Bookings -> Gate Settings overrides them without a code change.
        ],
    ],
];
