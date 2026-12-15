<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\StringHelper;
use yii\widgets\LinkPager;


$this->title = "Book Glamping - " . $model->title;
$meta_title = !empty($model->meta_title) ? $model->meta_title : $model->title;
$meta_description = !empty($model->meta_description) ? $model->meta_description : $model->title;
$meta_keywords = !empty($model->meta_keywords) ? $model->meta_keywords : $model->title;


// Meta Title
$this->registerMetaTag([
    'name' => 'title',
    'content' => $meta_title,
]);

// Meta Description
$this->registerMetaTag([
    'name' => 'description',
    'content' => $meta_description,
]);

$this->registerMetaTag([
    'name' => 'keywords',
    'content' => $meta_keywords,
]);


$homeUrl = Yii::$app->homeUrl;
$totalProperties = count($glampingProperties);
$isOddCount = ($totalProperties % 2 !== 0);

// If odd count, separate out the last property for the featured/bottom layout
$gridProperties = $glampingProperties;
$featuredProperty = null;

if ($isOddCount && $totalProperties > 0) {
    $featuredProperty = array_pop($gridProperties); // removes & returns last element
}

?>
<div class="view-banner">
    <img src="<?= $homeUrl ?>/img/glamping_list_banner.png" alt="Glamping Listing">
    <div class="inner-content">
        <div class="title-wrapper">
            <h1 class="title"><?= Html::encode($model->title) ?></h1>
			<div class="book-btn">
                     <a href="#accommodation">Find out more</a>
			</div>
        </div>
    </div>
</div>
<!-- <div class="breadcrumb">
    <div class="container">
        <ul class="breadcrumb">
            <li>
                <a href="<?= Yii::$app->homeUrl ?>"><span>Home</span></a>
                <i class="fa fa-angle-right"></i>
            </li>
            <li><span><?= Html::encode($model->title) ?></span></li></ul>
    </div>
</div> -->

<section class="holiday-features-section">
    <div class="container">
        <div class="holiday-section-heading">
            <h2>
                <?php if ($model->simplifying_title): ?>
                    <?= Html::encode($model->simplifying_title) ?>
                <?php endif; ?>
            </h2>
            <p>
                <?php if ($model->simplifying_description): ?>
                   <?= Html::encode($model->simplifying_description) ?>
                <?php endif; ?>
            </p>
        </div>
        <div class="holiday-slider-wrapper">
            <button class="holiday-arrow holiday-arrow-left" type="button">
                <i class="fa fa-arrow-left"></i>
            </button>
            <div class="holiday-feature-slider">
                <div class="holiday-feature-item">
                    <div class="holiday-feature-card green">
                        <div class="holiday-feature-icon">
                            <img src="<?= $homeUrl ?>/img/icon/bell_tents.png" alt="">
                        </div>
                        <h4>Bell Tents &<br>Shepherds Huts</h4>
                    </div>
                </div>
                <div class="holiday-feature-item">
                    <div class="holiday-feature-card peach">
                        <div class="holiday-feature-icon">
                            <img src="<?= $homeUrl ?>/img/icon/built_electricity.png" alt="">
                        </div>
                        <h4>Built-In Electricity</h4>
                    </div>
                </div>
                <div class="holiday-feature-item">
                    <div class="holiday-feature-card blue">
                        <div class="holiday-feature-icon">
                            <img src="<?= $homeUrl ?>/img/icon/toilets_showers.png" alt="">
                        </div>
                        <h4>Toilets & Showers</h4>
                    </div>
                </div>
                <div class="holiday-feature-item">
                    <div class="holiday-feature-card yellow">
                        <div class="holiday-feature-icon">
                            <img src="<?= $homeUrl ?>/img/icon/suitable_family.png" alt="">
                        </div>
                        <h4>Suitable For Families</h4>
                    </div>
                </div>
                <div class="holiday-feature-item">
                    <div class="holiday-feature-card pink">
                        <div class="holiday-feature-icon">
                            <img src="<?= $homeUrl ?>/img/icon/in_nature.png" alt="">
                        </div>
                        <h4>In Nature</h4>
                    </div>
                </div>
                <div class="holiday-feature-item">
                    <div class="holiday-feature-card yellow">
                        <div class="holiday-feature-icon">
                            <img src="<?= $homeUrl ?>/img/icon/communal_fridge.png" alt="">
                        </div>
                        <h4>Communal fridge<br> freezer</h4>
                    </div>
                </div>
            </div>
            <button class="holiday-arrow holiday-arrow-right" type="button">
                <i class="fa fa-arrow-right"></i>
            </button>
        </div>
    </div>
</section>

<section class="accommodation-section" id="accommodation">
    <div class="container">
        <div class="accommodation-content">
            <h2>
            <?php if ($model->accommodation_title): ?>
                <?= Html::encode($model->accommodation_title) ?>
            <?php endif; ?>
            </h2>
            <p>
                <?php if ($model->accommodation_description): ?>
                    <?= Html::encode($model->accommodation_description) ?>
                <?php endif; ?>
            </p>
        </div>
    </div>

    <?php if (!empty($glampingProperties)): ?>
    <section class="glamping-properties-section">
        <div class="glamping-properties-grid">
            <?php foreach ($gridProperties as $property): ?>
                <a href="<?= Yii::$app->urlManager->createAbsoluteUrl(['glamping-property/' . $property->slug]) ?>"
                class="glamping-property-card">
                    <div class="glamping-property-card__image">
                        <img src="<?= Html::encode($homeUrl . '/backend/web/uploads/glamping_property/' . $property->thumbnail_image) ?>"
                            alt="<?= Html::encode($property->name) ?>"
                            loading="lazy">
                    </div>
                    <div class="glamping-property-card__content">
                        <h3><?= Html::encode($property->menu_title) ?></h3>
                        <p><?= Html::encode($property->short_description) ?></p>
                        <span class="btn-view-details">View Details</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if ($featuredProperty): ?>
            <div class="glamping-properties-featured">
                <a href="<?= Yii::$app->urlManager->createAbsoluteUrl(['glamping-property/' . $featuredProperty->slug]) ?>"
                class="glamping-property-card glamping-property-card--featured">
                    <div class="glamping-property-card__image">
                        <img src="<?= Html::encode($homeUrl . '/backend/web/uploads/glamping_property/' . $featuredProperty->thumbnail_image) ?>"
                            alt="<?= Html::encode($featuredProperty->name) ?>"
                            loading="lazy">
                    </div>
                    <div class="glamping-property-card__content">
                        <h3><?= Html::encode($featuredProperty->menu_title) ?></h3>
                        <p><?= Html::encode($featuredProperty->short_description) ?></p>
                        <span class="btn-view-details">View Details</span>
                    </div>
                </a>
            </div>
        <?php endif; ?>
    </section>
    <?php endif; ?>
</section>



<section class="experience-section">
    <div class="container">
        <div class="experience-heading">
            <h2>
                <?php if ($model->special_title): ?>
                    <?= Html::encode($model->special_title) ?>
                <?php endif; ?>
            </h2>
            <p> 
                <?php if ($model->special_description): ?>
                    <?= Html::encode($model->special_description) ?>
                <?php endif; ?>
            </p>
        </div>

        <div class="experience-wrapper">
            <div class="experience-image">
                 <?php if ($model->activities_image): ?>
                    <img src="<?= Html::encode($homeUrl . '/backend/web/uploads/glamping_listing_page/' . $model->activities_image) ?>" alt="<?= Html::encode($model->activities_title) ?>">
                <?php endif; ?>
            </div>
            <div class="experience-content">
                <h3>
                    <?php if ($model->activities_title): ?>
                        <?= Html::encode($model->activities_title) ?>
                    <?php endif; ?>
                </h3>
                <div class="experience-text">
                    <p>
                        <?php if ($model->activities_description): ?>
                            <?= Html::encode($model->activities_description) ?>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="outdoor-section">
    <div class="container">
        <div class="outdoor-wrapper">
            <div class="outdoor-image">
                 <?php if ($model->outdoors_image): ?>
                    <img src="<?= Html::encode($homeUrl . '/backend/web/uploads/glamping_listing_page/' . $model->outdoors_image) ?>" alt="<?= Html::encode($model->outdoors_title) ?>">
                <?php endif; ?>
            </div>
            <div class="outdoor-content">
                <h2>
                    <?php if ($model->outdoors_title): ?>
                        <?= Html::encode($model->outdoors_title) ?>
                    <?php endif; ?>
                </h2>
                <div class="outdoor-text"> 
                    <p>
                        <?php if ($model->outdoors_description): ?>
                            <?= Html::encode($model->outdoors_description) ?>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="local-area-section">
    <div class="container">
        <div class="local-area-wrapper">
            <div class="local-area-image">
                 <?php if ($model->local_area_image): ?>
                    <img src="<?= Html::encode($homeUrl . '/backend/web/uploads/glamping_listing_page/' . $model->local_area_image) ?>" alt="<?= Html::encode($model->local_area_title) ?>">
                <?php endif; ?>
            </div>
            <div class="local-area-content">
                <h2>
                    <?php if ($model->local_area_title): ?>
                        <?= Html::encode($model->local_area_title) ?>
                    <?php endif; ?>
                </h2>
                <div class="local-area-text">
                    <p>
                        <?php if ($model->local_area_description): ?>
                            <?= Html::encode($model->local_area_description) ?>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css">
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"> </script>

<?php if (!empty($glampingAllGalleries)): ?>
    <?php
    $galleryImages = array_values(
        array_filter(
            $glampingAllGalleries,
            function ($gallery) {
                return !empty($gallery->image);
            }
        )
    );

    $totalGalleryImages = count($galleryImages);
    $visibleGalleryImages = 14;

    if ($totalGalleryImages === 0) {
        return;
    }
    ?>

    <section class="explore-campsite">
        
            <div class="explore-campsite__header">
                <h2 class="explore-campsite__title">
                    Explore The Campsite
                </h2>
            </div>

            <div class="explore-campsite__grid">
                <?php
                    $visibleImages = array_slice($galleryImages,0,$visibleGalleryImages);
                ?>
                <?php foreach ($visibleImages as $gallery): ?>
                    <?php
                        $imageUrl = $homeUrl .'/backend/web/uploads/glamping_property_gallery/' .$gallery->image;
                    ?>
                    <div class="explore-campsite__item">
                        <a
                            href="<?= Html::encode($imageUrl) ?>"
                            data-fancybox="explore_campsite_gallery"
                            class="explore-campsite__link"
                        >
                            <img src="<?= Html::encode($imageUrl) ?>" alt="<?= Html::encode('Gallery image') ?>" loading="lazy">
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($totalGalleryImages > $visibleGalleryImages): ?>
                <div id="explore-campsite-hidden-gallery" class="explore-campsite__hidden-gallery">
                    <?php
                        $hiddenImages = array_slice($galleryImages,$visibleGalleryImages);
                    ?>

                    <?php foreach ($hiddenImages as $gallery): ?>
                        <?php
                            $imageUrl =$homeUrl .'/backend/web/uploads/glamping_property_gallery/' .$gallery->image;
                        ?>
                        <a
                            href="<?= Html::encode($imageUrl) ?>"
                            data-fancybox="explore_campsite_gallery"
                            class="explore-campsite-hidden-link"
                        >
                            <img src="<?= Html::encode($imageUrl) ?>" alt="<?= Html::encode('Gallery image') ?>">
                        </a>
                    <?php endforeach; ?>
                </div>

                <div class="explore-campsite__view-more">
                    <button type="button" id="explore-campsite-view-more" class="explore-campsite__view-more-btn" >
                        View More Photos
                    </button>
                </div>
            <?php endif; ?>
    
    </section>

    <script>
        document.addEventListener(
            "DOMContentLoaded",
            function () {
                if (typeof Fancybox === "undefined") {
                    console.error(
                        "Fancybox is not loaded."
                    );
                    return;
                }
                Fancybox.bind(
                    '[data-fancybox="explore_campsite_gallery"]',
                    {
                        Hash: false
                    }
                );

                const viewMoreButton = document.getElementById("explore-campsite-view-more");
                
                if (viewMoreButton) {
                    viewMoreButton.addEventListener(
                        "click",
                        function () {
                            const firstGalleryImage =
                                document.querySelector(
                                    '[data-fancybox="explore_campsite_gallery"]'
                                );

                            if (firstGalleryImage) {
                                firstGalleryImage.click();
                            }
                        }
                    );
                }
            }
        );
    </script>
    
<?php endif; ?>


<section class="glamping-discover-location-section">
    <div class="container">
        <div class="discover-location-content">
            <h2>
                <?php if ($model->location_title): ?>
                    <?= Html::encode($model->location_title) ?>
                <?php endif; ?>
            </h2>
            <p>
                <?php if ($model->location_description): ?>
                    <?= Html::encode($model->location_description) ?>
                <?php endif; ?>
            </p>
        </div>

    </div>
</section>

<section class="map-sec" id="map_block">
	<div class="map-holder">
	    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d10085.855206543192!2d0.151074!3d50.804045!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47df7af7d7d326ef%3A0x62de6d732b0f28a0!2sAlfriston%2C+Polegate+BN26+5TN%2C+UK!5e0!3m2!1sen!2suk!4v1492144132053"  height="529"  style="width:100%;border:0" allowfullscreen></iframe>
	</div>
</section>

<style>
    .glamping-property-card {
        text-decoration: none;
        color: inherit;
    }

    .glamping-property-card:hover {
        text-decoration: none;
        color: inherit;
    }
    .glamping-properties-section {
        max-width: 1320px;
        margin: 0 auto;
        padding: 60px 20px 50px;
    }

    .glamping-properties-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
        margin-bottom: 24px;
    }

    /* Regular card */
    .glamping-property-card {
        background: #ffffff;
        overflow: hidden;
        display: flex;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .glamping-property-card__image {
        flex: 0 0 45%;
    }

    .glamping-property-card__image img {
        width: 100%;
        height: 100%;
        min-height: 190px;
        object-fit: cover;
        display: block;
    }

    .glamping-property-card__content {
        flex: 1;
        padding: 24px 28px;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
    }

    .glamping-property-card__content h3 {
        font-size: 20px;
        font-weight: 500;
        color: #000000;
        margin: 0 0 12px;
    }

    .glamping-property-card__content p {
        font-size: 15px;
        line-height: 1.7;
        color: #555;
        margin: 0 0 18px;
    }

    .btn-view-details {
        display: inline-block;
        align-self: flex-start;
        background-color: #003441;
        color: #ffffff;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        padding: 10px 22px;
        border-radius: 20px;
        transition: background-color 0.2s ease;
    }

    .btn-view-details:hover {
        background-color: #14555a;
        color: #ffffff;
    }

    .glamping-property-card--featured {
        grid-column: 1 / -1;
    }

    .glamping-property-card--featured .glamping-property-card__image {
        flex: 0 0 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .glamping-property-card--featured .glamping-property-card__image img {
        width: 100%;
        height: 330px;
        object-fit: cover;
    }

    .glamping-property-card--featured .glamping-property-card__content {
        padding: 40px 60px;
        justify-content: flex-start;
        align-items: flex-start;
    }

    .glamping-property-card--featured .glamping-property-card__content h3 {
        font-size: 24px;
        font-weight: 500;
    }

    .glamping-property-card--featured .glamping-property-card__content p {
        font-size: 15px;
        line-height: 1.8;
        color: #555;
    }

    #accommodation {
        scroll-margin-top: 140px;
    }

    .accommodation-section{
        padding: 60px 0 0px;
        background:#f9f4f1;
        background-repeat:repeat;
        background-size:cover;
    }

    .accommodation-content{
        max-width:950px;
        margin:0 auto;
        text-align:center;
    }

    .accommodation-content h2{
        margin:0 0 25px;
        font-size:34px;
        font-weight:600;
        line-height:1.2;
        color:#07294D;
    }

    .accommodation-content p{
        margin:0 auto;
        max-width:860px;
        font-size:20px;
        line-height:1.8;
        color:#000000;
    }

    .explore-campsite {
        background-color: #003441;
        padding: 48px 32px;
    }

    .explore-campsite__link {
        display: block;
        width: 100%;
        height: 100%;
    }

    .explore-campsite__hidden-gallery {
        display: none;
    }

    .explore-campsite__view-more {
        display: flex;
        justify-content: center;
        margin-top: 30px;
    }

    .explore-campsite__view-more-btn {
        display: inline-block;
        padding: 12px 30px;
        background: #ffffff;
        color: #003f49;
        border: 1px solid #003f49;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition:all 0.3s ease;
        border-radius: 50px;
    }

    .explore-campsite__view-more-btn:hover {
        background: #003f49;
        color: #ffffff;
    }

    .explore-campsite__title {
        text-align: center;
        color: #ffffff;
        font-size: 34px;
        font-weight: 600;
        margin-bottom: 32px;
    }

    .explore-campsite__grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 12px;
        max-width: 1900px;
        margin: 0 auto;
    }

    .explore-campsite__item {
        display: block;
        aspect-ratio: 3 / 4;
        overflow: hidden;
        border-radius: 0px;
    }

    .explore-campsite__item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.3s ease;
    }

    .explore-campsite__item:hover img {
        transform: scale(1.05);
    }

    .glamping-discover-location-section{
        padding: 60px 0 30px;
        background:#fff;
    }

    .discover-location-content{
        max-width:900px;
        margin:0 auto;
        text-align:center;
    }

    .discover-location-content h2{
        margin:0 0 20px;
        font-size:34px;
        font-weight:700;
        line-height:1.2;
        color:#07294D;
    }

    .discover-location-content p{
        margin:0;
        font-size:20px;
        line-height:1.8;
        color:#000000;
        max-width:860px;
        margin-left:auto;
        margin-right:auto;
    }

    .local-area-section{
        padding:60px 0;
        background:#fff;
    }

    .local-area-wrapper{
        position:relative;
        max-width:1320px;
        margin:0 auto;
    }

    .local-area-image img{
        width:72%;
        height:520px;
        object-fit:cover;
        display:block;
    }

    .local-area-content {
        position: absolute;
        right: 0px;
        top: 50%;
        transform: translateY(-50%);
        width: 700px;
        padding: 60px 125px;
        background: rgba(255, 255, 255, .68);
        backdrop-filter: blur(0px);
        -webkit-backdrop-filter: blur(18px);
        /* box-shadow: 0 12px 35px rgba(0, 0, 0, .08); */
    }

    .local-area-content h2{
        font-size:34px;
        line-height:1.2;
        margin-bottom:35px;
        color:#000000;
        font-weight:600;
    }

    .local-area-text{
        border-left:3px solid #1d5f85;
        padding-left:20px;
    }

    .local-area-text p{
        font-size:18px;
        line-height:1.9;
        color:#000000;
        margin:0;
        font-weight: 400;
    }

    .outdoor-section{
        padding:60px 0;
        background:#fff;
    }

    .outdoor-wrapper{
        position:relative;
        max-width:1300px;
        margin:0 auto;
    }

    .outdoor-image{
        display:flex;
        justify-content:flex-end;
    }

    .outdoor-image img{
        width:75%;
        height:520px;
        object-fit:cover;
        display:block;
    }

    
    .outdoor-content {
        position: absolute;
        left: 0px;
        top: 50%;
        transform: translateY(-50%);
        width: 535px;
        padding: 60px 40px;
        background: rgba(255, 255, 255, .65);
        backdrop-filter: blur(0px);
        -webkit-backdrop-filter: blur(18px);
        /* box-shadow: 0 10px 40px rgba(0, 0, 0, .08); */
    }

    .outdoor-content h2{
        font-size:34px;
        line-height:1.2;
        color:#000000;
        margin-bottom:35px;
        font-weight:600;
    }

    .outdoor-text{
        border-left:3px solid #1d5f85;
        padding-left:20px;
    }

    .outdoor-text p{
        font-size:18px;
        line-height:1.8;
        color:#000000;
        margin:0;
        font-weight: 400;
    }

    .experience-section{
        padding:60px 0;
        background:#fff;
    }

    .experience-heading{
        max-width:900px;
        margin:0 auto 60px;
        text-align:center;
    }

    .experience-heading h2{
        font-size:34px;
        font-weight:600;
        color:#07294D;
        margin-bottom:20px;
    }

    .experience-heading p{
        font-size:20px;
        line-height:1.8;
        color:#000000;
    }

    .experience-wrapper{
        position:relative;
        max-width:1250px;
        margin:0 auto;
    }

    .experience-image img{
        width:75%;
        height:520px;
        object-fit:cover;
        display:block;
    }

    .experience-content{
        position:absolute;
        right:40px;
        top:60px;
        width:635px;
        background:rgba(255,255,255,.88);
        backdrop-filter:blur(0px);
        -webkit-backdrop-filter:blur(8px);
        padding: 80px 75px;
    }

    .experience-content h3{
        font-size:34px;
        font-weight:600;
        line-height:1.2;
        margin-bottom:35px;
        color:#000000;
    }

    .experience-text{
        border-left:3px solid #1d5f85;
        padding-left:18px;
    }

    .experience-text p{
        font-size:18px;
        line-height:1.8;
        color:#000000;
        font-weight: 400;
    }

    .holiday-features-section{
        padding:60px 0;
    }

    .holiday-section-heading{
        text-align:center;
        max-width:800px;
        margin:0 auto 50px;
    }

    .holiday-section-heading h2{
        font-size:34px;
        color:#07294D;
        margin-bottom:20px;
        font-weight: 600;
    }

    .holiday-section-heading p{
        font-size:20px;
        line-height:1.7;
        color: #000000;
    }

    .holiday-slider-wrapper{
        position:relative;
        padding:0 45px;
    }

    .holiday-feature-item{
        padding:10px;
    }

    .holiday-feature-card{
        height:205px;
        border-radius:12px;
        padding:30px 20px;
        text-align:center;
    }

    .holiday-feature-icon{
        width:105px;
        height:105px;
        margin:0 auto 20px;
        border-radius:50%;
        background:rgba(255,255,255,.4);
        display:flex;
        justify-content:center;
        align-items:center;
    }

    .holiday-feature-icon img{
        width:75px;
        height:70px;
        object-fit:contain;
    }

    .holiday-feature-card h4{
        font-size:16px;
        line-height:1.4;
        font-weight:500;
        color: #000000;
    }

    .green{background:#edf4e6;}
    .peach{background:#faecd8;}
    .blue{background:#e8eaf8;}
    .yellow{background:#f7f4df;}
    .pink{background:#f8e8e8;}

    .holiday-arrow{
        position:absolute;
        top:50%;
        transform:translateY(-50%);
        width:46px;
        height:46px;
        border:none;
        border-radius:50%;
        background:#fff;
        /* box-shadow:0 5px 20px rgba(0,0,0,.15); */
        cursor:pointer;
        z-index:20;
    }

    .holiday-arrow-left{
        left:30px;
    }

    .holiday-arrow-right{
        right:25px;
    }

</style>

<style>
     /* Responsive */
    @media (max-width: 991px) {
        .glamping-properties-grid {
            grid-template-columns: 1fr;
        }

        .glamping-property-card,
        .glamping-property-card--featured {
            flex-direction: column;
        }

        .glamping-property-card__image,
        .glamping-property-card--featured .glamping-property-card__image {
            flex: none;
        }

        .glamping-property-card__image img,
        .glamping-property-card--featured .glamping-property-card__image img {
            height: 220px;
            min-height: auto;
        }

        .glamping-property-card__content,
        .glamping-property-card--featured .glamping-property-card__content {
            padding: 20px;
        }

        .accommodation-section{
            padding:70px 0;
        }

        .accommodation-content h2{
            font-size:38px;
        }

        .accommodation-content p{
            font-size:18px;
            line-height:1.7;
        }

        .glamping-discover-location-section{
            padding:60px 0;
        }

        .discover-location-content h2{
            font-size:38px;
        }

        .discover-location-content p{
            font-size:18px;
        }

        .local-area-image img{
            width:100%;
            height:420px;
        }

        .local-area-content{
            position:relative;
            right:auto;
            top:auto;
            transform:none;
            width:100%;
            margin-top:-80px;
            padding:40px;
        }

        .outdoor-image img{
            width:100%;
            height:420px;
        }

        .outdoor-content{
            position:relative;
            width:100%;
            left:0;
            top:auto;
            transform:none;
            margin-top:-70px;
            padding:40px;
        }

        .experience-wrapper{
            display:flex;
            flex-direction:column;
        }

        .experience-content{
            position:relative;
            top:auto;
            right:auto;
            width:100%;
            background:#fff;
            padding:40px 30px;
        }

        .experience-image img{
            height:420px;
            width: 100%;
        }

    }


    @media (max-width:576px){

        .accommodation-section{
            padding:50px 15px;
        }

        .accommodation-content h2{
            font-size:30px;
        }

        .accommodation-content p{
            font-size:16px;
            line-height:1.6;
        }

        .glamping-discover-location-section{
            padding:45px 0;
        }

        .discover-location-content h2{
            font-size:30px;
        }

        .discover-location-content p{
            font-size:16px;
            line-height:1.7;
        }

    }


    /* Responsive breakpoints */
    @media (max-width: 1200px) {
        .explore-campsite__grid {
            grid-template-columns: repeat(4, 1fr);
        }

        .local-area-content{
            width:420px;
            padding:45px;
        }

        .local-area-content h2{
            font-size:40px;
        }

        .local-area-text p{
            font-size:18px;
        }

        .outdoor-content{
            width:430px;
            padding:50px;
        }

        .outdoor-content h2{
            font-size:40px;
        }

        .outdoor-text p{
            font-size:18px;
        }

        .experience-content{
            width:380px;
            padding:45px;
        }

        .experience-content h3{
            font-size:38px;
        }





    }

    @media (max-width: 768px) {
        .explore-campsite__grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .explore-campsite__title {
            font-size: 22px;
        }

        .local-area-section{
            padding:60px 0;
        }

        .local-area-image img{
            height:300px;
        }

        .local-area-content{
            margin-top:0;
            padding:30px;
        }

        .local-area-content h2{
            font-size:30px;
        }

        .local-area-text p{
            font-size:16px;
            line-height:1.7;
        }

        .experience-heading h2{
            font-size:34px;
        }

        .experience-heading p{
            font-size:17px;
        }

        .experience-content h3{
            font-size:30px;
        }

        .experience-text p{
            font-size:18px;
        }

        .experience-image img{
            height:300px;
        }


    }


    @media(max-width:767px){

    #accommodation {
        scroll-margin-top: 140px;
    }

    .outdoor-section{
        padding:60px 0;
    }

    .outdoor-image img{
        height:280px;
    }

    .outdoor-content{
        margin-top:0;
        padding:30px;
    }

    .outdoor-content h2{
        font-size:30px;
    }

    .outdoor-text p{
        font-size:16px;
    }

    .explore-campsite__view-more {
        margin-top: 20px;
    }

    .explore-campsite__view-more-btn {
        padding: 10px 24px;
        font-size: 14px;
    }

    }



</style>



<?php

    $holidaySliderJs = <<<JS

    $(function () {

        $('.holiday-feature-slider').slick({
            slidesToShow:5,
            slidesToScroll:1,
            infinite:true,
            autoplay:true,
            autoplaySpeed:3000,
            speed:500,
            arrows:false,
            dots:false,

            responsive:[
                {
                    breakpoint:1200,
                    settings:{
                        slidesToShow:4
                    }
                },
                {
                    breakpoint:992,
                    settings:{
                        slidesToShow:3
                    }
                },
                {
                    breakpoint:768,
                    settings:{
                        slidesToShow:2
                    }
                },
                {
                    breakpoint:576,
                    settings:{
                        slidesToShow:1
                    }
                }
            ]
        });

        $('.holiday-slider-wrapper').on('click','.holiday-arrow-left',function(e){
            e.preventDefault();
            $('.holiday-feature-slider').slick('slickPrev');
        });

        $('.holiday-slider-wrapper').on('click','.holiday-arrow-right',function(e){
            e.preventDefault();
            $('.holiday-feature-slider').slick('slickNext');
        });

    });

    JS;

$this->registerJs($holidaySliderJs);
?>
