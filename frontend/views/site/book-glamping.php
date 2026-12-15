<?php

/** @var yii\web\View $this */

$this->title = 'Book Glamping';
$homeUrl = Yii::$app->homeUrl;
?>
<div class="view-banner">
    <img src="<?= $homeUrl ?>/img/book-glamping.jpg" alt="Book Glamping">
    <div class="inner-content">
        <div class="title-wrapper">
            <h1 class="title">Book Glamping</h1>
        </div>
    </div>
</div>
<div class="breadcrumb">
    <div class="container">
        <ul class="breadcrumb">
            <li>
                <a href="<?= Yii::$app->homeUrl ?>"><span>Home</span></a>
                <i class="fa fa-angle-right"></i>
            </li>
            <li><span>Book Glamping</span></li></ul>
    </div>
</div>

<div class="supercontrol-booking-widget supercontrol-booking-glamping">
    <div
        data-calendar-key="2F306EE20140447F1C31F0E259471A926D504FC0A11C602E0935BB8A92DE532D687EFC5D011C8D94793863F11CE657AE43A041109B3E9139">
        Your widget will appear here.
    </div>
</div>

<?php
    use yii\web\View;

    $this->registerJsFile(
        'https://secure.supercontrol.co.uk/components/embed.js',
        [
            'position' => View::POS_END,
        ]
    );
?>