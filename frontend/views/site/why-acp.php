<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\LoginForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;
use common\widgets\TestimonialWidget; 

$this->title = 'Why Choose ACP for your camping adventure?';
$this->params['breadcrumbs'][] = $this->title;
$homeUrl = Yii::$app->homeUrl;
?>

<div class="view-banner">

    <img src="<?=$homeUrl?>/img/whyacp_banner.jpg" alt="">
		<div class="inner-content">

			<div class="title-wrapper">
				<h2 class="title">Why Choose ACP for your camping adventure?</h2>
			</div>
		</div>
	</div>
	<div class="breadcrumb">
		<div class="container">
			<ul class="breadcrumb">
			<li>
				<a href="<?= Yii::$app->homeUrl ?>"> <span>Home</span></a>
				<i class="fa fa-angle-right"></i>
			</li>
			<li>
				<span>Why Choose ACP Camping Park </span>
			</li>

		</ul>	
		</div>
	</div>
	<!-- <section class="contact-sec whychoose-us">
		        <div class="container">
                    <div class="row">
                        <div class="col-sm-12 col-lg-12 col-md-12">
                            <p><span class="bt-head">Alfriston Camping Park</span> A caravan plus camping park in Alfriston, has uniquely seperated fields; a
                                Family field plus two other separate fields for other groups. Family owned for over 30 years. ACP is very proud of
                                their camping park, the service offered for couples, family units, DofE groups, Schools and others.</p>
                            <p>Camping at ACP provides some of the best opportunities to take photos and show off some of the cool things you’re doing.
                                Plus of course have some memorable fond moments; share with friends in later years.
                            </p><p>ACP has some gorgeous landscapes, mouth-watering places nearby to eat, fantastic places to visit, make some more great friends, meet
                                some great staff and have a crazy adventure.</p>
                            <p>Even ACP's longest stay campers are guaranteed plenty to see and do.
                                <h4>A small list of things to do,
                                plus places to visit</h4>
                            <p>Particularly popular with families and well worth a visit is Drusillas Park Zoo, only 2 miles away, lots of fun for families and
                                kids. <a title="Drusilla Park Website" href="https://www.drusillas.co.uk/" target="_blank"><b>(Drusilla's Park Website)</b></a></p>
                            <p>ACP is situated in the heart of the South Downs National Park in a historic, picture postcard village. Our privileged location
                                affords stunning views and spectacular walking routes nearby; such as the famous Seven
                                Sisters. <a title="seven sisters" href="http://www.sevensisters.org.uk/" target="_blank"><b>(To See A Great View)</b></a></p>
                            <p>There really is something for everyone. Whether you like eating out in a typical country pub, of which there are many, or maybe
                                taking a family stroll with your dog or simply visiting a local attraction.</p>
                            <p>Like the Air works Paragliding Centre (a must for budding pilots and adrenaline junkies, there need never be a dull moment
                                <a title="Join Them If You Dare" href="http://www.airworks.co.uk/" target="_blank"><b>(Join Them If You Dare!)</b> </a></p>
                            <p>Buzz Active in nearby Cuckmere, offers many activities, one being windsurfing, the purest form of sailing.
                                They are a Royal Yachting Association (RYA) windsurfing training centre
                                and offer a variety of coaching options for all levels and ages.
                                <a title="See their many offers" href="https://www.buzzactive.org.uk/activity/windsurfing/" target="_blank"><b>(See their Many Offers!)</b> </a></p>
                            <p>For those of a literary bent, Virginia Woolf's house is open to the public in nearby Rodmell; not to mention the historic town
                                of Lewes; a mere few miles.</p>
                            <p>For opera lovers Glyndebourne festival opera is a 10 minute drive away, offering unmissable touring Opera treats
                                <a title="Glyndebourne Opera Website" href="http://www.glyndebourne.com/" target="_blank"><b>(Glyndebourne Opera Website)</b></a> </p>

							<p>Local beaches are close by in Seaford (3-4 miles) and Eastbourne (10 miles), not to mention nearby Newhaven, all of which enjoy a balmy,
                                equable summer climate, ranked near the top of the U.K. sunshine league.</p>
                            <p>  Beachy Head, just this side of Eastbourne (about 7 miles) is the highest chalk sea cliff in Britain, rising to over 530 feet above sea level and offering commanding views along a considerable stretch of coast. (If visiting please stay away from the edge, as the edges
                                can be unsafe, please keep to marked pathways).
                                <a title="A Great View Of Beachy Head" href="https://www.visiteastbourne.com/countryside/beachyhead.aspx" target="_blank"><b>(A Great View Of Beachy Head)</b></a></p>
                            <p>

                                On the campsite itself there is a small snack bar where you can purchase snacks and drinks.

                                There is plenty of room for the kids to play in a friendly, safe environment.

                                A great chance to meet new friendly people, just like you, with a similar outlook.
                            </p><p>A game like Chinese whispers is always great fun round the campfire while enjoying some food, a few jokes plus a chat with family / friends,
                                Kids love it as well.

                                We have always had grateful customers who visit us many times, some in the same year.</p>
                            <p class="green">We think you will have a fantastic stay and like many of our other campers  want to come again and recommend us to your friends. A lot of our business is repeat
                                business and our activity has expanded well as a result of word of mouth recommendation. We Believe Camping at ACP is about fun moments you can share with others!</p>
                        </div>
                    </div>
                </div>
	</section> -->


<section class="about-story choose-acp">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <img src="<?= $homeUrl ?>/img/about_new-1.png" class="img-fluid rounded shadow" alt="Guests relaxing at Alfriston Camping Park">
            </div>
            <div class="col-lg-6">
                <span class="section-subtitle">Why Choose ACP</span>
                <h2>Where Every Guest Feels at Home</h2>
                <p>
                    Alfriston Camping Park has been family-owned and run for over 30 years &mdash;
                    not a franchise, not a chain. That means the same care, the same attention to
                    detail, and the same warm welcome, whether it's your first visit or your fifteenth.
                </p>
                <p>
                    We're proud that so much of our business comes from
                    <strong>repeat guests and word-of-mouth recommendations.</strong>
                    People don't come back to a campsite by accident; they come back because it
                    felt right the first time.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="why-us">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-subtitle">Our Location</span>
            <h2>Right in the Heart of the South Downs</h2>
            <p>
                We sit inside the <strong>South Downs National Park</strong>, in the historic,
                postcard-perfect village of Alfriston.
            </p>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="why-box">
                    <h4>Stunning, Uninterrupted Countryside Views</h4>
                    <p>
                        Wake up to open fields and rolling downland in every direction,
                        right outside your tent or van.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="why-box">
                    <h4>Direct Access to Walking Routes</h4>
                    <p>
                        Step straight out onto local trails, including the famous
                        <strong>Seven Sisters</strong>.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="why-box">
                    <h4>A Genuinely Quiet, Rural Setting</h4>
                    <p>
                        Peaceful and tucked away, yet only minutes from real attractions
                        worth visiting.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="camp-features">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-subtitle">On-Site Facilities</span>
            <h2>Everything You Need, On Site</h2>
        </div>
        <div class="feature-grid">
            <div class="feature-card">
                <img src="<?= $homeUrl ?>/img/icon/parking.svg" alt="Free Parking">
                <div class="card_title">
                    <h4>Free Parking</h4>
                    <p>- Reserved spaces available.</p>
                </div>
            </div>

            <div class="feature-card">
                <img src="<?= $homeUrl ?>/img/icon/riverside.svg" alt="Riverside Views">
                <div class="card_title">
                    <h4>Riverside Views</h4>
                    <p>- Enjoy the tranquillity.</p>
                </div>
            </div>

            <div class="feature-card">
                <img src="<?= $homeUrl ?>/img/icon/fire-icon.svg" alt="Campfire Area">
                <div class="card_title">
                    <h4>Campfire Area</h4>
                    <p>- Evening gatherings.</p>
                </div>    
            </div>

            <div class="feature-card">
                <img src="<?= $homeUrl ?>/img/icon/family-icon.svg" alt="Family Friendly">
                <div class="card_title">
                    <h4>Family Friendly</h4>
                    <p>- Activities for all ages.</p>
                </div>    
            </div>

            <div class="feature-card">
                <img src="<?= $homeUrl ?>/img/icon/night-sky.svg" alt="Night Sky">
                <div class="card_title">
                    <h4>Night Sky Observing</h4>
                    <p>- Minimum light pollution. View thousands of stars.</p>
                </div>    
            </div>

            <div class="feature-card">
                <img src="<?= $homeUrl ?>/img/icon/washroom-icon.svg" alt="Washrooms">
                <div class="card_title">
                    <h4>Washrooms & Showers</h4>
                    <p>- Modern & clean.</p>
                </div>
            </div>

            <div class="feature-card">
                <img src="<?= $homeUrl ?>/img/icon/outdoor-icon.svg" alt="Outdoor Seating">
                <div class="card_title">
                    <h4>Outdoor Seating</h4>
                    <p>- Relax and dine outside.</p>
                </div> 
            </div>

            <div class="feature-card">
                <img src="<?= $homeUrl ?>/img/icon/pet-icon.svg" alt="Outdoor Seating">
                <div class="card_title">
                    <h4>Pet Friendly</h4>
                    <p>- Furry friends welcome!</p>
                </div>
            </div>

            <div class="feature-card">
                <img src="<?= $homeUrl ?>/img/icon/hiking-icon.svg" alt="Hiking Access">
                <div class="card_title">
                    <h4>Hiking Access</h4>
                    <p>- Trailheads on-site.</p>
                </div>
            </div>

            <div class="feature-card">
                <img src="<?= $homeUrl ?>/img/icon/cafe-icon.svg" alt="Hiking Access">
                <div class="card_title">
                    <h4>Café & Dining</h4>
                    <p>- Short walk away.</p>
                </div>
            </div>

        </div>

    </div>
</section>


<section class="nearby-attractions-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-subtitle">Nearby Attractions</span>
            <h2>Surrounded by Things Worth Doing</h2>
            <p>You won't run out of things to do, even on a long stay:</p>
        </div>
        <div class="table-responsive attraction-table-wrapper">
            <table class="table attraction-table align-middle">
                <thead>
                    <tr>
                        <th>Attraction</th>
                        <th>Distance</th>
                        <th>Good For</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><a href="https://www.drusillas.co.uk/" target="_blank" rel="nofollow noopener noreferrer">Drusillas Park Zoo</a></td>
                        <td>2 miles</td>
                        <td>Families &amp; kids</td>
                    </tr>
                    <tr>
                        <td><a href="http://www.sevensisters.org.uk/" target="_blank" rel="nofollow noopener noreferrer">Seven Sisters</a></td>
                        <td>Nearby</td>
                        <td>Walkers, views</td>
                    </tr>
                    <tr>
                        <td><a href="http://www.airworks.co.uk/" target="_blank" rel="nofollow noopener noreferrer">Air Works Paragliding</a></td>
                        <td>Nearby</td>
                        <td>Thrill-seekers</td>
                    </tr>
                    <tr>
                        <td><a href="https://www.buzzactive.org.uk/activity/windsurfing/" target="_blank" rel="nofollow noopener noreferrer">Buzz Active Windsurfing (Cuckmere)</a></td>
                        <td>Nearby</td>
                        <td>RYA-certified water sports</td>
                    </tr>
                    <tr>
                        <td><a href="http://www.glyndebourne.com/" target="_blank" rel="nofollow noopener noreferrer">Glyndebourne Opera</a></td>
                        <td>10 min drive</td>
                        <td>Opera &amp; culture</td>
                    </tr>
                    <tr>
                        <td>Virginia Woolf's House (Rodmell)</td>
                        <td>Nearby</td>
                        <td>Literary visits</td>
                    </tr>
                    <tr>
                        <td>Historic Lewes</td>
                        <td>Few miles</td>
                        <td>History, day trips</td>
                    </tr>
                    <tr>
                        <td>Seaford Beach</td>
                        <td>3&ndash;4 miles</td>
                        <td>Beach days</td>
                    </tr>
                    <tr>
                        <td>Eastbourne Beach</td>
                        <td>10 miles</td>
                        <td>Beach days</td>
                    </tr>
                    <tr>
                        <td>Beachy Head</td>
                        <td>7 miles</td>
                        <td>Coastal views (530ft chalk cliffs)</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?= TestimonialWidget::widget() ?>

<section class="about-ending booking-cta-section">
    <div class="container text-center">
        <h2>Ready to Book Your Stay?</h2>
        <p>
            Join the thousands of campers who keep coming back, year after year.
        </p>

        <div class="book-btn">
            <a href="<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/create');?>">
                Book Camping
            </a>
        </div>
    </div>
</section>



<?php 
$script = <<< JS
$( document ).ready(function() {
			
    $(".lazy").slick({     

        dots: true,	
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplay: true,
        fade: true,
        autoplaySpeed: 2000,
        arrows: true

    });
    
    
    $(".facility-right").slick({     

        dots: true,	
        slidesToShow: 2,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 5000,
        arrows: true,
        responsive: [
        {
            breakpoint: 1199,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 2,
                infinite: true,
                dots: true
            }
        },
        {
            breakpoint: 600,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1
            }
        }
        ]
    });	
    




$('.testimonial-review').slick({
    arrows: true,
    dots: true,
    infinite: true,
    initialSlide: 0,
    slidesToScroll: 1,
    slidesToShow: 1
    });
    
    const slider = $(".testimonial-review");
    var scrollCount = null;
var scroll= null;

    slider.on('wheel', (function(e) {
    e.preventDefault();
    
    clearTimeout(scroll);
    scroll = setTimeout(function(){scrollCount=0;}, 200);
    if(scrollCount) return 0;
    scrollCount=1;

    if (e.originalEvent.deltaY < 0) {
        $(this).slick('slickNext');
    } else {
        $(this).slick('slickPrev');
    }
    responsive: [
        {
            breakpoint: 991,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 2,
                infinite: true,
                dots: true
            }
        }
        
        ]
    }));


    
    
}); 
JS;
$this->registerJs($script);
?>

	