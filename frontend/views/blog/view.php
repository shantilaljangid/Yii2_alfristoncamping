<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\StringHelper;

$this->title = $model->title;

$this->registerMetaTag([
    'name' => 'title',
    'content' => $model->meta_title,
]);
$this->registerMetaTag([
    'name' => 'description',
    'content' => $model->meta_description,
]);
$this->registerMetaTag([
    'name' => 'keywords',
    'content' => $model->meta_keywords,
]);


$homeUrl = Yii::$app->homeUrl;
?>

<div class="view-banner">
    <!-- <img src="<?= $homeUrl ?>/img/slider1.jpg" alt="<?= Html::encode($model->title) ?>"> -->
    <img src="<?= $homeUrl . '/backend/web/uploads/blog/' . $model->image; ?>" alt="<?= Html::encode($model->title) ?>">

    <!-- <div class="inner-content">
        <div class="title-wrapper">
            <h1 class="title"><?= Html::encode($model->title) ?></h1>
        </div>
    </div> -->
</div>

<div class="breadcrumb">
    <div class="container">
        <ul class="breadcrumb">
            <li>
                <a href="<?= Yii::$app->homeUrl ?>">
                    <span>Home</span>
                </a>
                <i class="fa fa-angle-right"></i>
            </li>
            <li>
                <a href="<?= Url::to(['blog/index']) ?>">
                    <span>Blogs</span>
                </a>
                <i class="fa fa-angle-right"></i>
            </li>
            <li>
                <span><?= Html::encode($model->title) ?></span>
            </li>
        </ul>
    </div>
</div>

<section class="booking-page review-page blog-view-page">
    <div class="container">
        <div class="review-list">
            <div class="review-details-box">
                <div class="leftreview">
                    <div class="left-review">
                        <img
                            class="zoomimg"
                            src="<?= Yii::$app->homeUrl . '/backend/web/uploads/blog/' . $model->image; ?>"
                            alt="<?= Html::encode($model->title) ?>"
                        >
                    </div>
                </div>
                <div class="right-review">
                    <h1>
                        <?= Html::encode($model->title) ?>
                    </h1>
                    <?php if (!empty($model->created_at)) { ?>
                        <div class="date-review">
                            <?= date('d F Y', strtotime($model->created_at)); ?>
                        </div>
                    <?php } ?>

                    <?php if(!empty($model->short_description)){ ?>
                        <div class="review-title">
                            <?= Html::encode($model->short_description) ?>
                        </div>
                    <?php } ?>

                    <div class="review-comment blog-description">
                        <?= $model->description ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>