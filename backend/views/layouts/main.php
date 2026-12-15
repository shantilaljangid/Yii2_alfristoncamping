<?php

/** @var \yii\web\View $this */
/** @var string $content */
$this->registerCssFile("@web/css/site.css");


use backend\assets\AppAsset;
use common\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Url;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
	<link rel="shortcut icon" href="<?= Yii::$app->params['siteUrl']; ?>/img/favicon.ico" type="image/x-icon" />
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header>





    <?php
    NavBar::begin([
        'brandLabel' => '<img src="/backend/web/img/acp-main-logo.png" />',
        'brandUrl' => Yii::$app->homeUrl,
        'options' => [
            'class' => 'navbar navbar-expand-md navbar-dark bg-dark',
        ],
    ]);
    $menuItems = [
        ['label' => Yii::t('app','Home'), 'url' => ['/bookings/bookings-verified']],
        ['label' => Yii::t('app','Contact Us'), 'url' => ['/contact-us/index']],
        ['label' => Yii::t('app','Order'), 'url' => ['/order/index']],
        ['label' => Yii::t('app','Customers'), 'url' => ['/users/index']],
        ['label' => 'Bookings', 'items' => [
            ['label' => Yii::t('app','Verified Bookings'), 'url' => ['/bookings/bookings-verified']],
            ['label' => Yii::t('app', 'Unverified Bookings'), 'url' => ['/bookings/bookings-unverified']],
			['label' => Yii::t('app', 'Block Booking'), 'url' => ['/block-booking-detail']],
            ['label' => Yii::t('app', 'Payments On Graph'), 'url' => ['/pay/show']],
            ['label' => Yii::t('app', 'Bookings On Graph'), 'url' => ['/bookings-on-graph/show']],
            ['label' => Yii::t('app', 'Bookings Payments'), 'url' => ['/payments']],
            ['label' => Yii::t('app', 'Bookings Packages'), 'url' => ['/packages']],
            
        ]],
		
        ['label' => 'Other', 'items' => [
            ['label' => Yii::t('app','Newsletters'), 'url' => ['/newsletter/index']],
            ['label' => Yii::t('app','Newsletter Content'), 'url' => ['/newsletter-content/index']],
            ['label' => Yii::t('app','Testimonials'), 'url' => ['/testimonials']],
            ['label' => Yii::t('app','Website Contents'), 'url' => ['/website-contents']],
            ['label' => Yii::t('app','Blog'), 'url' => ['/blog/index']],
            ['label' => Yii::t('app', 'Gallery'), 'url' => ['/photo-gallery/index']],
        ]],
		['label' => 'Manage Prices', 'items' => [
            ['label' => Yii::t('app','Price'), 'url' => ['/booking-prices']]
        ]],
		['label' => 'Products', 'items' => [
            ['label' => Yii::t('app','Admin Product'), 'url' => ['/products/index']],
            ['label' => Yii::t('app','Admin Product Payment'), 'url' => ['/product-payment/index']],           
        ]],

        ['label' => 'Glamping', 'items' => [
            ['label' => Yii::t('app','Glamping Listing Page'), 'url' => ['/glamping-listing-page/index']],
            ['label' => Yii::t('app','Glamping Property'), 'url' => ['/glamping-property/index']],
            ['label' => Yii::t('app','Glamping Property Gallery'), 'url' => ['/glamping-property-gallery/index']],
        ]],

        ['label' => 'Gate', 'items' => [
            ['label' => Yii::t('app', 'Gate / ANPR'), 'url' => ['/gate/index']],
            ['label' => Yii::t('app', 'Staff & Emergency Vehicles'), 'url' => ['/gate-vehicle/index']],
            ['label' => Yii::t('app', 'Gate Settings'), 'url' => ['/gate-settings/index']],
            ['label' => Yii::t('app', 'Overstay Alert'), 'url' => ['/gate-overstay/index']],
            
        ]],



        
        
    ];
    if (Yii::$app->user->isGuest) {
        $menuItems[] = ['label' => 'Login', 'url' => ['/site/login']];
    }     
    echo Nav::widget([
        'options' => ['class' => 'navbar-nav me-auto mb-2 mb-md-0'],
        'items' => $menuItems,
    ]);
    if (Yii::$app->user->isGuest) {
        echo Html::tag('div',Html::a('Login',['/site/login'],['class' => ['btn btn-link login text-decoration-none']]),['class' => ['d-flex']]);
    } else {
        echo Html::beginForm(['/site/logout'], 'post', ['class' => 'd-flex'])
            . Html::submitButton(
                'Logout (' . Yii::$app->user->identity->username . ')',
                ['class' => 'btn btn-link logout text-decoration-none']
            )
            . Html::endForm();
    }
    NavBar::end();
    ?>
</header>

<main role="main" class="flex-shrink-0">
		<div class="container bread">
        <?= Breadcrumbs::widget([
            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
        ]) ?>
		</div>
        <?= Alert::widget() ?>


<div class="mid-content">

        <?= $content ?>
</div>        


</main>


<footer id="footer" class="dark footer-bg">
    <div class="back-top">
        <div class="arrow-box"><span class="fa fa-angle-up fa-3x"></span></div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-sm-12 text-center">
                <ul class="list-inline">
                    <li><a href=""><span class="fa fa-facebook"></span></a></li>
                    <li><a href=""><span class="fa fa-twitter"></span></a></li>
                    <li><a href=""><span class="fa fa-google-plus"></span></a></li>
                    <li><a href=""><span class="fa fa-instagram"></span></a></li>
                    <li><a href=""><span class="fa fa-pinterest"></span></a></li>
                    <li><a href=""><span class="fa fa-vimeo"></span></a></li>
                    <li><a href=""><span class="fa fa-youtube-play"></span></a></li>
                    <li><a href=""><span class="fa fa-dribbble"></span></a></li>
                    <li><a href=""><span class="fa fa-linkedin"></span></a></li>
                </ul>
            </div>
            <div class="col-sm-12 text-center copy_text">
                &copy; 2024 - http://www.alfristoncamping.co.uk/ Site designed and maintained by PremierIT. www.premieritservice.co.uk
            </div>
        </div>
    </div>

</footer>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage();
?>
<script>
//$( ".dropdown-item.active" ).parent().parent().css( "background-color", "#093542" );



var htxt = $( ".sub-section").find("h1").text();



if(htxt == 'Not Verified Bookings')
{
	$( "#w4" ).parent().find(".dropdown-toggle.nav-link").addClass("active");
	$( "#w4" ).find("a:nth-child(2)").addClass("active");
}	
if(htxt == 'Manage Block Booking')
{
	$( "#w3" ).parent().find(".dropdown-toggle.nav-link").addClass("active");
	$( "#w3" ).find("a:nth-child(3)").addClass("active");
}	
if(htxt == 'Show Payments on Graph')
{
	$( "#w2" ).parent().find(".dropdown-toggle.nav-link").addClass("active");
	$( "#w2" ).find("a:nth-child(4)").addClass("active");
}	
if(htxt == 'View Bookings on graph')
{
	$( "#w2" ).parent().find(".dropdown-toggle.nav-link").addClass("active");
	$( "#w2" ).find("a:nth-child(5)").addClass("active");
}	
if(htxt == 'Manage Payments')
{
	$( "#w3" ).parent().find(".dropdown-toggle.nav-link").addClass("active");
	$( "#w3" ).find("a:nth-child(6)").addClass("active");
}	
if(htxt == 'Manage Packages')
{
	$( "#w3" ).parent().find(".dropdown-toggle.nav-link").addClass("active");
	$( "#w3" ).find("a:nth-child(7)").addClass("active");
}
if(htxt == 'Newsletters')
{
	$( "#w4" ).parent().find(".dropdown-toggle.nav-link").addClass("active");
	$( "#w4" ).find("a:nth-child(1)").addClass("active");
}	
if(htxt == 'Manage Website Contents')
{
	$( "#w4" ).parent().find(".dropdown-toggle.nav-link").addClass("active");
	$( "#w4" ).find("a:nth-child(4)").addClass("active");
}	
if(htxt == 'Manage Booking Prices')
{
	$( "#w5" ).parent().find(".dropdown-toggle.nav-link").addClass("active");
	$( "#w5" ).find("a:nth-child(1)").addClass("active");
}	
if(htxt == 'Manage Products')
{
	$( "#w6" ).parent().find(".dropdown-toggle.nav-link").addClass("active");
	$( "#w6" ).find("a:nth-child(1)").addClass("active");
}	
if(htxt == 'Manage Product Payment')
{
	$( "#w6" ).parent().find(".dropdown-toggle.nav-link").addClass("active");
	$( "#w6" ).find("a:nth-child(2)").addClass("active");
}	

var htxtk = $( ".container").find("h1").text();
if(htxtk == 'Manage Newsletter Content')
{	
	$( "#w4" ).parent().find(".dropdown-toggle.nav-link").addClass("active");
	$( "#w4" ).find("a:nth-child(2)").addClass("active");
}		
if(htxtk == 'Manage Testimonials')
{
	
	$( "#w4" ).parent().find(".dropdown-toggle.nav-link").addClass("active");
	$( "#w4" ).find("a:nth-child(3)").addClass("active");
}		



</script>