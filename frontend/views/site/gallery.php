<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\StringHelper;
use yii\widgets\LinkPager;

$this->title = 'Gallery';
$homeUrl = Yii::$app->homeUrl;
?>
<div class="view-banner">
    <img src="<?= $homeUrl ?>/img/slider1.jpg" alt="Gallery">
    <div class="inner-content">
        <div class="title-wrapper">
            <h1 class="title">Gallery</h1>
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
            <li><span>Gallery</span></li></ul>
    </div>
</div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css"/>
	<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
	<?php if (!empty($galleryImages)) { ?>
		<section class="photo-gallery-section" id="photo_gallery">
			<div class="container">
				<div class="gallery-header text-center mb-5">
					<h2 class="title">Photo Gallery</h2>
					<p class="short-description">
						Explore our campsite, scenic fields, facilities, and campfire moments before booking your stay.
					</p>
				</div>
				<div class="row">
					<?php foreach($galleryImages as $image) { ?>
						<div class="col-lg-4 col-md-6 mb-4">
							<div class="gallery-card">
								<div class="gallery-image">
									<img src="<?= Yii::$app->homeUrl ?>/backend/web/uploads/photo_gallery/<?= $image->image ?>">
								</div>
								
							</div>
						</div>
					<?php } ?>
				</div>
				<!-- Hidden Full Gallery -->
				<!-- <div style="display:none;">
					<?php foreach($allGalleryImages as $image) { ?>
						<a href="<?= Yii::$app->homeUrl ?>/backend/web/uploads/photo_gallery/<?= $image->image ?>" data-fancybox="photo_gallery">
							<img src="<?= Yii::$app->homeUrl ?>/backend/web/uploads/photo_gallery/<?= $image->image ?>">
						</a>
					<?php } ?>
				</div>
				<div class="book-btn text-center">
					<a href="<?= Yii::$app->homeUrl ?>/backend/web/uploads/photo_gallery/<?= $allGalleryImages[0]->image ?>" data-fancybox="photo_gallery" class="btn btn-primary"> 
						View All Photos
					</a>
				</div> -->
				<!-- Hidden Full Gallery -->
				<div id="photo-gallery-links" style="display:none;">
					<?php foreach($allGalleryImages as $image) { ?>
						<a href="<?= Yii::$app->homeUrl ?>/backend/web/uploads/photo_gallery/<?= $image->image ?>"
						data-fancybox="photo_gallery">
							<img src="<?= Yii::$app->homeUrl ?>/backend/web/uploads/photo_gallery/<?= $image->image ?>">
						</a>
					<?php } ?>
				</div>

				<div class="book-btn text-center">
					<a href="javascript:void(0);" id="view-all-gallery" class="btn btn-primary">
						View All Photos
					</a>
				</div>

				<script>
				document.addEventListener('DOMContentLoaded', function () {
					const btn = document.getElementById('view-all-gallery');
					const firstImage = document.querySelector('#photo-gallery-links a');

					if (btn && firstImage) {
						btn.addEventListener('click', function (e) {
							e.preventDefault();
							firstImage.click();
						});
					}
				});
				</script>
			</div>
		</section>
	<?php }
    else { ?>
        <div class="d-flex justify-content-center align-items-center py-5">
            <div class="card shadow-sm border-0 text-center p-5">
                <h3 class="mb-3">No Gallery Available</h3>
                <p class="text-muted mb-0">
                    Currently, no gallery images are available.
                </p>
            </div>
        </div>
    <?php } ?>







