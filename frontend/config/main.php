<?php
$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-frontend',
    'name' => 'ACP',
	'homeUrl'=> 'https://alfristoncamping.24livehost.com',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'frontend\controllers',
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-frontend',
            'baseUrl' => '',
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-frontend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the frontend
            'name' => 'advanced-frontend',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        // Hikvision ANPR gate: login for the campsite PC (GateBridge) - Bearer token, no session.
        // Customer logins ('user' above) are not affected.
        'gateUser' => [
            'class'           => \yii\web\User::class,
            'identityClass'   => \common\models\GateDevice::class,
            'enableSession'   => false,
            'enableAutoLogin' => false,
            'loginUrl'        => null,
        ],
        'googleReviews' => [
            'class'         => 'common\components\GoogleReviews',
            'apiKey'        => getenv('GOOGLE_API_KEY'),
            'placeId'       => getenv('GOOGLE_PLACE_ID'),
            'cacheDuration' => 3600,
        ],

        'urlManager' => [ 
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                'sitemap.xml' => 'site/sitemap',
                'blog' => 'blog/index',
                'blog/<slug>' => 'blog/view',

                'whyacp' => 'site/whyacp',
                'facilities' => 'site/facilities',
                'booking' => 'bookings/create',
                'checkout' => 'bookings/afterbooking',
                'testimonials' => 'testimonials/allreview',
                'write-a-review' => 'testimonials/createreview',
                'about-us' => 'site/about',
                'faq' => 'site/faq',
                'gallery' => 'site/gallery',
                'terms-and-conditions' => 'site/termsconditions',
                'contact-us' => 'site/contact-page',

                'request-password-reset' => 'site/request-password-reset', 
                'my-account/changepassword' => 'site/changepassword', 
                'reset-password' => 'site/reset-password',

                'my-account/userinformation' => 'bookings/userinformation',
                'my-account/bookings' => 'bookings/userbookings',
                'my-account/bookings/userorders' => 'bookings/userorders',
                
                'login' => 'site/login',
                'signup' => 'site/signup',
                'logout' => 'site/logout',

                'reviews-refresh' => 'site/refresh',
                'cache-clear' => 'site/clear',
                'book-glamping' => 'site/book-glamping',
                'privacy-policy' => 'site/privacy-policy',

                'glamping-property/<slug>' => 'site/glamping-property',
                'glamping-listing' => 'site/glamping-listing',



                


            ],
        ],
        

    ],
    'params' => $params,
];
