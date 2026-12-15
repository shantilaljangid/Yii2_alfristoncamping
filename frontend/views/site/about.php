<?php

/** @var yii\web\View $this */

$this->title = 'About Us';
$homeUrl = Yii::$app->homeUrl;
?>
<div class="view-banner">
    <img src="<?= $homeUrl ?>/img/slider1.jpg" alt="About Us">
    <div class="inner-content">
        <div class="title-wrapper">
            <h1 class="title">Welcome to Alfriston Camping Park</h1>
            <!-- <p>
                Experience the beauty of the South Downs countryside with spacious pitches,
                stunning views, and a warm family-friendly atmosphere.
            </p> -->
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
            <li><span>About Us</span></li></ul>
    </div>
</div>


<section class="about-story">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6">
                <img src="<?= $homeUrl ?>/img/acp-login.jpg" class="img-fluid rounded shadow" alt="">
            </div>

            <div class="col-lg-6">
                <span class="section-subtitle">About Alfriston Camping Park</span>

                <h2>Escape To The Heart Of The South Downs</h2>

                <p>
                    Set within the stunning South Downs National Park, Alfriston Camping Park
                    offers a unique countryside escape where guests can reconnect with nature,
                    unwind from everyday life, and create lasting memories with family and friends.
                </p>

                <p>
                    For many years, our campsite has welcomed campers from across the UK,
                    providing spacious pitches, beautiful surroundings, and a relaxed atmosphere
                    that captures the true spirit of outdoor living.
                </p>

                <p>
                    Whether you're arriving with a tent, caravan, motorhome, or simply a love
                    for the outdoors, you'll find the perfect setting to enjoy Sussex's most
                    spectacular landscapes.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- <section class="about-banner-image">
    <img src="<?= $homeUrl ?>/img/slider1.jpg" alt="">
</section> -->

<section class="why-us">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-subtitle">Why Stay With Us</span>
            <h2>Everything You Need For The Perfect Camping Experience</h2>
        </div>

        <div class="row">

            <div class="col-md-4">
                <div class="why-box">
                    <h4>Beautiful Natural Surroundings</h4>
                    <p>
                        Wake up to breathtaking countryside views and enjoy direct access
                        to some of Sussex's most scenic walking and cycling routes.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="why-box">
                    <h4>Spacious Family-Friendly Camping</h4>
                    <p>
                        Our generous camping areas provide plenty of space for families,
                        groups, and outdoor enthusiasts to relax and enjoy nature.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="why-box">
                    <h4>Relaxed Outdoor Lifestyle</h4>
                    <p>
                        From evenings around the campfire to peaceful mornings surrounded
                        by wildlife, every stay offers a genuine outdoor experience.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>

<section class="about-ending">
    <div class="container text-center">

        <h2>Create Memories That Last A Lifetime</h2>

        <p>
            At Alfriston Camping Park, we believe camping is about more than simply staying
            outdoors. It's about spending quality time together, exploring nature,
            enjoying fresh air, and creating unforgettable experiences.
        </p>

        <p>
            We look forward to welcoming you and helping you discover everything that
            makes camping in the South Downs so special.
        </p>

    </div>
</section>
