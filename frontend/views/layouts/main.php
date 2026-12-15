<?php

/** @var \yii\web\View $this */
/** @var string $content */

use common\widgets\Alert;
use frontend\assets\AppAsset;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Url;
use common\models\Products;

AppAsset::register($this);

$homeUrl = Yii::$app->homeUrl;

 
/* echo $relativeHomeUrl = Url::home();
echo $absoluteHomeUrl = Url::home(true);
echo $httpsAbsoluteHomeUrl = Url::home('https'); */
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
	<meta name="robots" content="noindex, nofollow">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
	<?php /* <meta name="description" content="Afriston Camping Park, Polegate, Campsite in East Sussex UK Near Brighton, Hastings, Lewes, Newhaven Ferry, on the south coast near seaford" /> */?>
    <link rel="shortcut icon" href="<?= Yii::$app->getUrlManager()->getBaseUrl() . '/img/favicon.ico'; ?>">		
	<link rel="stylesheet" type="text/css" href="<?= Yii::$app->getUrlManager()->getBaseUrl() . '/css/jquery.exzoom.css'; ?>">
	<link rel="stylesheet" type="text/css" href="<?= Yii::$app->getUrlManager()->getBaseUrl() . '/css/slick.css'; ?>">
	<link rel="stylesheet" type="text/css" href="<?= Yii::$app->getUrlManager()->getBaseUrl() . '/css/slick-theme.css'; ?>">
	<link rel="stylesheet" type="text/css" href="<?= Yii::$app->getUrlManager()->getBaseUrl() . '/css/all.min.css'; ?>">
	<link rel="stylesheet" type="text/css" href="<?= Yii::$app->getUrlManager()->getBaseUrl() . '/css/aos.css'; ?>">
	<link rel="stylesheet" type="text/css" href="<?= Yii::$app->getUrlManager()->getBaseUrl() . '/css/fontawesome.min.css'; ?>">
    <?php $this->head() ?>
	<link rel="stylesheet" type="text/css" href="<?= Yii::$app->getUrlManager()->getBaseUrl() . '/css/responsive.css'; ?>">

	<!-- Google Tag Manager -->
	<!-- <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-NN5T6QLD');</script> -->
	<!-- End Google Tag Manager -->

	<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-MHZSVP4W');</script>
<!-- End Google Tag Manager -->
	
</head>
<body>
<!-- Google Tag Manager (noscript) -->
<!-- <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NN5T6QLD"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript> -->
<!-- End Google Tag Manager (noscript) -->

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MHZSVP4W"

height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
 
 

<div class="overlay"></div>
<div id="loader"></div>
<?php $this->beginBody() ?>

<header class="header">
		<!-- <div class="top-header">
			<p>FREE SHIPPING ON ALL ORDERS $50, DON'T MISS DISCOUNT. <a href="#">GET OFFERS</a></p>
		</div> -->
		<div class="bottom-header">
			<div class="header-inner">
				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>
				<a href="<?= $homeUrl ?>" class="logo"><img src="<?=$homeUrl?>/img/logo.png"></a>

				<nav class="navbar navbar-expand-lg">
					
					<div class="collapse navbar-collapse" id="navbarSupportedContent">
						<ul class="navbar-nav me-auto mb-2 mb-lg-0">
							<!-- <li class="nav-item">
								<a class="nav-link active" aria-current="page" href="<?= $homeUrl ?>"> <?= Html::encode('Home') ?></a>
							</li> -->

							<?php
								$glampingProperties = \common\models\GlampingProperty::find()
									->where(['status' => 1])
									->orderBy('id ASC')
									->all();
							?>
							<?php if (!empty($glampingProperties)): ?>
								<li class="nav-item sub-inner">
									<a class="nav-link" href="javascript:void(0);">
										<?= Html::encode('Book Glamping Here') ?>
										<span class="toggle-sub-menu-test"></span>
									</a>

									<ul class="sub-nav-test sub-nav-glamping">
										<?php foreach ($glampingProperties as $property): ?>
											<li class="sub-nav-item">
												<a class="nav-link" href="<?= Yii::$app->urlManager->createAbsoluteUrl(['glamping-property/' . $property->slug]) ?>">
													<?= Html::encode($property->menu_title) ?>
												</a>
											</li>
										<?php endforeach; ?>
									</ul>
								</li>
							<?php endif; ?>

							<!-- <?php
							$glampingListingPage = \common\models\GlampingListingPage::find()
								->where(['status' => 1])
								->one();
							?>

							<?php if ($glampingListingPage): ?>
								<li class="nav-item">
									<a class="nav-link" href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/glamping-listing'); ?>">
										<?= Html::encode('Book Glamping Here') ?>
									</a>
								</li>
							<?php endif; ?> -->

							<!-- <li class="nav-item">
								<a class="nav-link" href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/glamping-listing');?>"><?= Html::encode('Glamping List') ?></a>
							</li> -->

							<!-- <li class="nav-item">
								<a class="nav-link" href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/book-glamping');?>"><?= Html::encode('Book Glamping') ?></a>
							</li> -->

							<li class="nav-item">
								<a class="nav-link" href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/facilities');?>"><?= Html::encode('Facilities') ?></a>
							</li>
							
							<li class="nav-item">
								<a class="nav-link" href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/gallery');?>"><?= Html::encode('Gallery') ?></a>
							</li>

							<!-- <li class="nav-item">
								<a class="nav-link" href="<?= $homeUrl ?>#faq"><?= Html::encode('Faq') ?></a>
							</li> -->
							<!-- <li class="nav-item">
								<a class="nav-link" href="<?= $homeUrl ?>#why_choose"><?= Html::encode('Why ACP') ?></a>
							</li> -->
							<!-- <li class="nav-item">
								<a class="nav-link" href="<?= $homeUrl ?>#priceplan"><?= Html::encode('Book Here') ?></a>
							</li> -->
							<!-- <li class="nav-item">
								<a class="nav-link" href="<?= $homeUrl ?>#facilities"><?= Html::encode('About ACP') ?></a>
							</li> -->
							<li class="nav-item">
								<a class="nav-link" href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/about');?>"><?= Html::encode('About Us') ?></a>
							</li>
							
							
							<li class="nav-item sub-inner">
								<a class="nav-link" href="javascript:void(0);"><?= Html::encode('Testimonials') ?><span class="toggle-sub-menu-test"></span></a>
							
								
								<ul class="sub-nav-test">
									<li class="sub-nav-item">
										<a class="nav-link" href="<?= Yii::$app->urlManager->createAbsoluteUrl('testimonials/allreview');?>"><?= Html::encode('All Review') ?></a>
									</li>
									<li class="sub-nav-item">
										<a class="nav-link" href="<?= Yii::$app->urlManager->createAbsoluteUrl('testimonials/createreview');?>"><?= Html::encode('Post Your Review') ?></a>
									</li>
									<?php /* <li class="sub-nav-item">
										<a class="nav-link" href="<?= $homeUrl ?>#featured-reviews"><?= Html::encode('Featured Reviews') ?></a>
									</li> */ ?>
								</ul>
							</li>
							<!-- <li class="nav-item">
								<a class="nav-link" href="<?= Yii::$app->urlManager->createAbsoluteUrl('products/campingproducts');?>"><?= Html::encode('ACP Shop') ?></a>
							</li> -->
							<!-- <li class="nav-item">
								<a class="nav-link" href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/faq');?>"><?= Html::encode('FAQ') ?></a>
							</li> -->
							<?php /* <li class="nav-item">
								<a class="nav-link" href="<?= $homeUrl ?>#contact"><?= Html::encode('Contact ACP') ?></a>
							</li> */ ?>
							
							<!-- <li class="nav-item sub-inner"> comment -->
								<!-- <a class="nav-link" href="javascript:void(0);"><?= Html::encode('Contact Us') ?><span class="toggle-sub-menu-contact"></span></a> -->
								<!-- <a class="nav-link" href="<?= $homeUrl ?>#contact"><?= Html::encode('Contact ACP') ?></a> -->
								
								<!-- <ul class="sub-nav-contact"> comment -->
									<!-- <li class="sub-nav-item">
										<a class="nav-link" href="<?= $homeUrl ?>#contact"><?= Html::encode('Contact ACP') ?></a>
									</li> -->
									<!-- <li class="sub-nav-item">
										<a class="nav-link" href="<?= Yii::$app->urlManager->createAbsoluteUrl('frankiesfirewood-contact');?>"><?= Html::encode('Contact Frankies Fire Wood') ?></a>
									</li> -->
									<?php /* <li class="sub-nav-item">
										<a class="nav-link" href="<?= $homeUrl ?>#featured-reviews"><?= Html::encode('Featured Reviews') ?></a>
									</li> */ ?>
								<!-- </ul> comment -->
							<!-- </li> comment -->
							<li>
										<a class="nav-link" href="<?= Yii::$app->urlManager->createAbsoluteUrl('frankiesfirewood-contact');?>"><?= Html::encode("FRANKIE'S FIREWOOD") ?></a>
							</li>

							<li class="nav-item">
								<a class="nav-link" href="<?= Yii::$app->urlManager->createAbsoluteUrl('blog/index');?>"><?= Html::encode('Blogs') ?></a>
							</li>

							<!-- <li class="nav-item">
								<a class="nav-link" href="<?= $homeUrl ?>#photo_gallery"><?= Html::encode('Gallery') ?></a>
							</li> -->

							
							<li class="nav-item">
								<div class="book-btn">
									<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/create');?>">Book Camping</a>
								</div>
							</li>
							
							
							
						</ul>
						
					</div>
				</nav>
				<div class="login-block">
					<div class="login">
					<?php
					

 
					if (!Yii::$app->user->isGuest) {
							?>
							<ul class="nav navbar-nav navbar-special">
								<li class="navbar-user"><?= Yii::$app->user->identity->username;?><span class="toggle-sub-menu"></span></li>
									<ul class="navbar-special-sub">
										<li><a href="<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/userinformation');?>">Dashboard</a></li>
										<li><a href="<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/userbookings');?>">ACP Bookings</a></li>
										<li><a href="<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/userorders');?>">ACP Orders</a></li>
										<li><?= Html::a('Logout', Yii::$app->urlManager->createAbsoluteUrl('site/logout'));?></li>
									</ul>
							</ul>
							
							
						<?php 
						}
						else
						{ ?>
							<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/login');?>">Login </a> 
							<span> | </span><a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/signup');?>">Register </a>
						<?php } ?>	
					
					
					
					 </div>
					 <?php
						$product = new Products;
						/* $cookieData = $product->getAllCookieData();
						print_r($cookieData); */
						$CookieSize = $product->countCookieSize();
					?>
					<!-- <a href="<?= Yii::$app->urlManager->createAbsoluteUrl('products/checkout');?>" class="cart"><img src="<?=$homeUrl?>/img/cart.svg"><span class="count-num"><?= $CookieSize;?></span></a> -->
				</div>
			</div>
		</div>
	</header>

        <?= $content ?>
<?php


if(Yii::$app->controller->id == 'frankiesfirewood-contact')
{	
	
	 echo $this->render('footer-frankiesfirewood');
}
else
{
	 echo $this->render('footer');
}	
?>
<?php /* ?>	
<footer> 
			<div class="footer-top">
				<div class="container">
					<div class="row">
						<div class="col-lg-4">
							<h5>ABOUT US</h5>
							<div class="about-footer">
								<p>Alfriston Camping Park A caravan plus camping park in Alfriston, uniquely seperated into Three fields, a Family field plus 2 other seperate fields for other
								groups. Family owned for over 30 years.</p>
							</div>
						</div>
						<div class="col-lg-4">
							<div class="menu-footer">

								<h5>Quick links</h5>
								<ul>
									<li><a href="<?= $homeUrl ?>#faq">Faq</a></li>  
									<li><a href="#">Testimonials</a></li>      
									<li><a href="<?= $homeUrl ?>#why_choose">Why ACP</a></li>   
									<li><a href="#">ACP Shop</a></li>        
									<li><a href="#<?= $homeUrl ?>#priceplan">Book Here</a></li>        
									<li><a href="<?= $homeUrl ?>#contact">Contact ACP </a></li>        
									<li><a href="<?= $homeUrl ?>#facilities">About ACP </a></li>        
									<li><a href="<?= Yii::$app->urlManager->createAbsoluteUrl('frankiesfirewood-contact');?>">
									
									Contact frankies firewood </a></li>        
								</ul>
							</div>

						</div>
						<div class="col-lg-4">
							<div class="contact-footer">

								<h5>CONTACT US</h5>
								<p>Pleasant Rise Farm Alfriston Camping Park Polegate East Sussex</p>
								<a href="">BN26 5TN</a>
								<div class="social-icon">
									<ul>
										<li><a href="https://www.facebook.com/alfristoncampingpark126/"><i class="fa-brands fa-facebook-f"></i></a></li>
										<li><a href="https://twitter.com/hoad_kevin/"><i class="fa-brands fa-twitter"></i></a></li>
										<li><a href="#"><i class="fab fa-google-plus-g"></i></a></li>
										<li><a href="#"><i class="fab fa-instagram"></i></a></li>
										<li><a href="#"><i class="fab fa-pinterest"></i></a></li>
										<li><a href="#"><i class="fab fa-vimeo"></i></a></li>
										<li><a href="https://www.youtube.com/watch?v=m4QDG9Zb7sQ"><i class='fab fa-youtube'></i></a></li>

									</ul>
								</div>
							</div>

						</div>
					</div>
				</div>
			</div>
			<div class="footer-bottom">
				<div class="container">


					<div class="row">
						<div class="col-lg-6">
							<div class="copyright">
								<p>©2024 by alfristoncamping. All rights reserved.</p>
							</div>
						</div>
						<div class="col-lg-6">
							<div class="dots-logo">
								<p>Design and developed by: PremierIT </p>

							</div>
						</div>
					</div>


				</div>


			</div>
		</footer>
<?php */ ?>		
<?php /* <footer class="footer mt-auto py-3 text-muted">
    <div class="container">
        <p class="float-start">&copy; <?= Html::encode(Yii::$app->name) ?> <?= date('Y') ?></p>
        <p class="float-end"><?= Yii::powered() ?></p>
    </div>
</footer> */ ?>

<?php $this->endBody() ?>


	
		
		

</body>
</html>
<script type="text/javascript" src="<?= Yii::$app->getUrlManager()->getBaseUrl() . '/js/bootstrap.min.js'; ?>"></script>
<script type="text/javascript" src="<?= Yii::$app->getUrlManager()->getBaseUrl() . '/js/aos.js'; ?>"></script>
<script>
AOS.init();
AOS.init({
	duration: 1500,
})
</script>
<script src="<?= Yii::$app->getUrlManager()->getBaseUrl() . '/js/slick.js'; ?>" type="text/javascript" charset="utf-8"></script>
<script type="text/javascript" src="<?= Yii::$app->getUrlManager()->getBaseUrl() . '/js/fontawesome.min.js'; ?>"></script>
<script type="text/javascript" src="<?= Yii::$app->getUrlManager()->getBaseUrl() . '/js/ezoom.js'; ?>"></script>
<script type="text/javascript" src="<?= Yii::$app->getUrlManager()->getBaseUrl() . '/js/imagesloaded.pkgd.min.js'; ?>"></script>
<script type="text/javascript" src="<?= Yii::$app->getUrlManager()->getBaseUrl() . '/js/jquery.exzoom.js'; ?>"></script>


	<?php 
		$script = <<< JS
		$(document).ready(function(){ 
			
			function isMobile() {
				return $(window).width() <= 991;
			}
			// Fixed Header
			$(window).on('scroll', function () {
				if ($(window).scrollTop() >= 100) {
					$('.bottom-header').addClass('fixed-header');
				} else {
					$('.bottom-header').removeClass('fixed-header');
				}
			});

			// Contact toggle
			$('.toggle-sub-menu-contact').click(function (e) { 
				e.stopPropagation();
				if (isMobile()) {
					$('.sub-nav-contact').toggleClass('show');
				}
			});

			// Testimonials toggle
			$('.toggle-sub-menu-test').click(function (e) {  
				e.stopPropagation();
				if (isMobile()) {
					// $('.sub-nav-test').toggleClass('show');
					$(this).closest('li.sub-inner').find('> ul.sub-nav-test').toggleClass('show');
				}
			});
			
			// User navbar toggle (no mobile check needed)
			$('.navbar-user').click(function () {  
				$('.navbar-special-sub').toggleClass('activesubuser');      
			});

		});
		JS;
		$this->registerJs($script);
	?>


<?php $this->endPage(); 
