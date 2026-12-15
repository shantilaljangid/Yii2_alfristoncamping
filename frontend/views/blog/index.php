<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\StringHelper;
use yii\widgets\LinkPager;

$this->title = 'Blogs';
$homeUrl = Yii::$app->homeUrl;
?>
<div class="view-banner">
    <img src="<?= $homeUrl ?>/img/slider1.jpg" alt="Blogs">
    <div class="inner-content">
        <div class="title-wrapper">
            <h1 class="title">Blogs</h1>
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
            <li><span>Blogs</span></li></ul>
    </div>
</div>

<section class="booking-page review-page blog-page">
    <div class="container">
        <?php if(!empty($blogs)){ ?>
            <?php foreach ($blogs as $blog) { ?>
                <div class="review-list">
                    <div class="review-details-box">
                        <div class="leftreview">
                            <div class="left-review">
                                <a href="<?= Url::to(['blog/view', 'slug' => $blog->slug]) ?>">
                                    <img class="zoomimg" 
                                        src="<?= Yii::$app->homeUrl . '/backend/web/uploads/blog/' . $blog->image; ?>"
                                        alt="<?= Html::encode($blog->title) ?>"
                                    >
                                </a>
                            </div>
                        </div>
                        <div class="right-review">
                            <h5>
                                <?= Html::encode($blog->title) ?>
                            </h5>

                            <?php if (!empty($blog->created_at)) { ?>
                                <div class="date-review">
                                    <?= date('d F Y', strtotime($blog->created_at)); ?>
                                </div>
                            <?php } ?>

                            <div class="review-comment">
                                <p>
                                    <?= strip_tags($blog->short_description) ?>
                                </p>
                            </div>
                            <div class="bottom-review">
                                <a href="<?= Url::to(['blog/view', 'slug' => $blog->slug]) ?>" class="btn-yellow" > Read More </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="no-blog-found">
                <h3>No Blogs Available</h3>
                <p>Currently no blogs found.</p>
            </div>
        <?php } ?>
    </div>
    <div class="container">
        <?= LinkPager::widget([
            'pagination' => $dataProvider->pagination,
        ]); ?>
    </div>
</section>


<style>
    .no-blog-found{
    text-align:center;
    padding:80px 20px;
    background:#fff;
    border-radius:10px;
}

.no-blog-found h3{
    font-size:32px;
    margin-bottom:15px;
}

.no-blog-found p{
    font-size:18px;
    color:#777;
}
</style>


