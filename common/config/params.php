<?php
return [
    // 'adminEmail' => 'bookings@alfristoncamping.com',
    // 'supportEmail' => 'bookings@alfristoncamping.com',
    // 'senderEmail' => 'bookings@alfristoncamping.com',
    'adminEmail' => 'shantilal.jangid@dotsquares.com',
    'supportEmail' => 'shantilal.jangid@dotsquares.com',
    'senderEmail' => 'shantilal.jangid@dotsquares.com',
    'senderName' => 'Alfriston Camping Common',
    'user.passwordResetTokenExpire' => 3600,
    'user.passwordMinLength' => 8,
	'siteUrl' => 'https://alfristoncamping.24livehost.com', 
    'bookingCountNo' => 100,

    //Staging Site 
    'reCaptcha' => [
        'siteKey'   => '6Lda7iUtAAAAANjq63ZS9eflXTjdxewkorh7yDYK',
        'secretKey' => '6Lda7iUtAAAAACVkdW5TUj5Vkw3SzyuGWFxgoMO2',
    ],

    // ACP Live (Temp)
    // 'reCaptcha' => [
    //     'siteKey'   => '6Ld7oy0tAAAAAIThq6X2XCxFohLPx-8eWB8DsLl0',
    //     'secretKey' => '6Ld7oy0tAAAAADG7JIwsfVbntK3F6xrpVN4xbF3f',
    // ],

    
    'mailchimp' => [
        'apiKey' => $_ENV['MAILCHIMP_API_KEY'] ?? '',
        'server' => $_ENV['MAILCHIMP_SERVER'] ?? 'us10',
        'audienceId' => $_ENV['MAILCHIMP_AUDIENCE_ID'] ?? '',
        'replyTo' => $_ENV['MAILCHIMP_REPLY_TO'] ?? '',
        'fromName' => $_ENV['MAILCHIMP_FROM_NAME'] ?? 'Alfriston Camping Park',
    ],


    // Hikvision ANPR gate
    'anprImagePath'   => '@common/runtime/anpr', // plate photos (not web-accessible)
    'gateDirectIsapi' => false,                  // true = admin "Open entry gate" uses ISAPI directly (server must reach camera)
    'gateExitEnabled' => true,                   // show "Open exit gate" in admin (false if no exit camera)

];
