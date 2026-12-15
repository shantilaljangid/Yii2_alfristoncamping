<?php

/** @var yii\web\View $this */

use app\widgets\CarouselWidget;

use yii\helpers\Url;
use common\widgets\TrendingProductWidget;  
use common\widgets\TestimonialWidget;  
use common\widgets\LocationWidget;  
use common\widgets\FaqWidget;  
use yii\bootstrap5\ActiveForm;
use yii\captcha\Captcha;
use yii\bootstrap5\Html;
use himiklab\yii2\recaptcha\ReCaptcha2;
use himiklab\yii2\recaptcha\ReCaptchaValidator2;




$supportEmail = Yii::$app->params['supportEmail'];

$this->title = 'Alfriston Camping Park East Sussex UK';

$this->registerMetaTag([
    'name' => 'title',
    'content' => 'Alfriston Camping Park East Sussex UK',
]);
$this->registerMetaTag([
    'name' => 'description',
    'content' => 'Alfriston Camping Park A caravan plus camping park in Alfriston, uniquely separated into three fields, 
    a Family field plus separate fields for other groups. Family owned for over 30 years. ACP is very proud of their camping park, the service offered for
     couples, family units, DofE groups, Schools and others',
]);
$this->registerMetaTag([
    'name' => 'keywords',
    'content' => 'Alfriston Camping Park, Camping Booking',
]);


$this->params['breadcrumbs'][] = $this->title;
$homeUrl = Yii::$app->homeUrl;
?>
<?php
			if(Yii::$app->session->getFlash('success')!='')
			{	?>
			
				<div class="message-success">
				<?php
					echo Yii::$app->session->getFlash('success');
					
					?>
				</div>	
			<?php }
			?>

<style>
    .facility-block p.content {
        display: none;
    }
</style>

<script>
function toggleVisibility(button) {
    var content = button.closest('.facility-block').querySelector('.content');
    if (content.style.display === 'none' || content.style.display === '') {
        content.style.display = 'block';
        button.textContent = 'Hide';
    } else {
        content.style.display = 'none';
        button.textContent = 'Read More';
    }
}
</script>

<section class="lazy banner slider" data-sizes="50vw">
		<div class="slider-img">
			<img data-lazy="<?=$homeUrl?>/img/slider1.jpg" data-srcset="<?=$homeUrl?>/img/banner4.jpg">
			<div class="banner-content">
				<!-- <p>EDUCATIONAL</p> -->
				<!-- <h2>MAYBE EVERYONE IS WIND SURFING!</h2> -->
				<!-- <h2>Welcome to ACP</h2> -->
				<h2>Stay, Explore, and Reconnect with Nature</h2>
				<div class="book-btn">
					<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/create');?>">Book Camping</a>
				</div>
			</div>
		</div>

		<div class="slider-img">
			<img data-lazy="<?=$homeUrl?>/img/home_banner_1.jpg" data-srcset="<?=$homeUrl?>/img/home_banner_1.jpg">
			<div class="banner-content">
				<!-- <p>EDUCATIONAL</p> -->
				<!-- <h2>MAYBE EVERYONE IS WIND SURFING!</h2> -->
				<!-- <h2>Welcome to ACP</h2> -->
				<h2>Your Perfect Glamping Getaway Awaits</h2>
				<div class="book-btn">
					<!-- <a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/book-glamping');?>">Book Camping</a> -->

					<a href="https://alfristoncamping.24livehost.com/glamping-property/marigold-meadow">
						Book Glamping Here
					</a>

				</div>

			</div>
		</div>

		<div class="slider-img">
			<img data-lazy="<?=$homeUrl?>/img/home_banner_3.jpg" data-srcset="<?=$homeUrl?>/img/home_banner_3.jpg">
			<div class="banner-content">
				<!-- <p>EDUCATIONAL</p> -->
				<!-- <h2>MAYBE EVERYONE IS WIND SURFING!</h2> -->
				<!-- <h2>Welcome to ACP</h2> -->
				<h2>Experience Glamping Like Never Before</h2>
				<div class="book-btn">
					<!-- <a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/book-glamping');?>">Book Camping</a> -->
					 <a href="https://alfristoncamping.24livehost.com/glamping-property/bloom-canyon">
						Book Glamping Here
					</a>
				</div>
			</div>
		</div>


		<div class="slider-img">
			<img data-lazy="<?=$homeUrl?>/img/slider2.jpg" data-srcset="<?=$homeUrl?>/img/slider2.jpg" alt="" src="">
			<div class="banner-content">
				<!-- <p>HIKING OR BIKING</p>
				<h2>RELAX AFTER A FUN DAY!</h2> -->
				<!-- <h2>Welcome to ACP</h2> -->
				<h2>Camping Near Seven Sisters Cliffs</h2>

				<div class="book-btn">
					<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/create');?>">Book Camping</a>
				</div>
			</div>
		</div>
		<div class="slider-img">
			<img data-lazy="<?=$homeUrl?>/img/slider3.jpg" data-srcset="<?=$homeUrl?>/img/slider3.jpg">
			<div class="banner-content">
				<!-- <p>HAVE FOND MEMORIES WITH FRIENDS</p>
				<h2>WE ALL LOVE THE MEMORIES AT ACP!</h2> -->
				<!-- <h2>Welcome to ACP</h2> -->
				<h2>Family Camping in East Sussex</h2>

				<div class="book-btn">
					<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/create');?>">Book Camping</a>
				</div>

			</div>
		</div>
		<div class="slider-img">
			<img data-lazy="<?=$homeUrl?>/img/slider4.jpg" data-srcset="<?=$homeUrl?>/img/slider4.jpg">
			<div class="banner-content">
				<!-- <p>FOND MEMORIES TO TAKE HOME</p>
				<h2>WE NEVER FORGET GREAT MEMORIES</h2> -->
				<!-- <h2>Welcome to ACP</h2> -->
				<h2>Your Base for South Downs Adventures</h2>

				<div class="book-btn">
					<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/create');?>">Book Camping</a>
				</div>

			</div>
		</div>
		<div class="slider-img">
			<img data-lazy="<?=$homeUrl?>/img/banner4.jpg" data-srcset="<?=$homeUrl?>/img/slider1.jpg">
			<div class="banner-content">
				<!-- <p>WELCOME TO YOUR ACP ADVENTURE</p>
				<h2>THE FUN STARTS HERE!</h2> -->
				<!-- <h2>Welcome to ACP</h2> -->
				<h2>Relaxing Caravan Holidays in East Sussex</h2>

				<div class="book-btn">
					<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/create');?>">Book Camping</a>
				</div>

			</div>
		</div>
	</section>
	<section class="bg-theme">
    	<div class="container">
		 <?php
                    
                        if(!empty($websiteCongtent)) {
						?>
								<h4><?= $websiteCongtent['page_title'] ?></h4>
								<h4 class="opening-date"><?= $websiteCongtent['text'] ?></h4>
                        <?php                              
                       }
                    ?>
		</div>
    </section>

	<div class="google-badge-wrapper">
		<?php if (!empty($googleRating['rating'])): ?>
			<a href="https://search.google.com/local/writereview?placeid=ChIJfZbCdPZ630cRW07jIFvJDBo" target="_blank" class="google-badge">
				<span class="badge-title">Our customers say</span>
			<img src="<?=$homeUrl?>/img/icon/google_review.png" alt="Google" width="20">
				<div class="badge-stars">
					<?php
					$rating = $googleRating['rating'];
					$full   = floor($rating);
					$half   = ($rating - $full) >= 0.5;

					for ($i = 1; $i <= 5; $i++):
						if ($i <= $full): ?>
							<span class="star full">★</span>

						<?php elseif ($half && $i == $full + 1): ?>
							<span class="star half">★</span>

						<?php else: ?>
							<span class="star empty">★</span>
						<?php endif;
					endfor;
					?>
				</div>
				<span class="badge-score">
					<?= number_format($googleRating['rating'], 1) ?>
				</span>
				<span class="badge-count">
					(<?= number_format($googleRating['total']) ?> Google Reviews)
				</span>
			</a>
		<?php endif; ?>
	</div>

	<marquee>	<div class="about-subheading">alfriston camping</div></marquee>

	<section class="about-sec" id="why_choose">
		<div class="container">
			<div class="row">
				<!-- <div class="col-md-12 col-lg-5">
					<div class="about-content">
						<div class="subtitle"><?php /* <span>01</span><div class="line-subtitle"></div> */?> A little About ACP Fun Places To Go And Visit</div>
						<h2 class="title">Why choose ACP, Campsite near <span>the Newhaven Ferry</span></h2>
						<p>Alfriston Camping On the beautiful South Downs  in Alfriston, uniquely seperated into Three fields, Family field plus separate fields
                            for other groups. Family owned for over 30 years, ACP is very proud of their camping park and the services they offer to couples, family units,
                            DofE groups, Schools, hikers, plus of course those coming from the continent, in camper vans who simply want to stay the night,
                            grab a nice hot shower before going home.</p>
						<div class="about-btn">
							<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/whyacp');?>" class="btn-all read-more">Vew All</a>
						</div>
					</div>
				</div> -->
				<div class="col-md-12 col-lg-5">
					<div class="about-content">
						
						<h3 class="title">Why choose Alfriston Camping Park...</h3>
						<p>
							ACP is in the heart of the East Sussex countryside, set in a valley in the South Downs in Alfriston. We offer a relaxed approach to camping, where guests have the freedom to pitch anywhere across our 3 fields and have raised campfires. 
						</p>
						<h4>
							Tents, motorhomes and caravans are all welcome, as well as Schools and DofE Groups.
						</h4>
						<!-- <p>
							We are surrounded by some of the best areas in East Sussex, including, Seaford with a 4-mile shingle beach, Lewes, the historic county town and Newhaven with a direct ferry link to Dieppe.
					   		<br>
							   We are also situated along the South Downs Way, perfectly positioned us for those walking the challenge.
						</p> -->
						<div class="about-btn">
							<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/whyacp');?>" class="btn-all read-more">Vew All</a>
						</div>
					</div>
				</div>		   


				<div class="col-md-12 col-lg-7 about-img-block">
					<div class="about-img">
						<div class="hover-img">
						<img src="<?=$homeUrl?>/img/about_new-1.png" alt="">
						</div>
					</div>
					<div class="about-logo">
							<div class="about-logo-img">
							<img src="<?=$homeUrl?>/img/logo.png" alt="">
							</div>
						</div>
                    <div class="about-img-2 hover-img">
					<img src="<?=$homeUrl?>/img/about_new-2.png" alt="">
                    </div>
				</div>
			</div> 
		</div>
	</section>
	<section class="acp-facility" id="facilities">
		<div class="container">
			<div class="acp-facility-block">
				<!-- <div class="acp-facility-left">
					<div class="subtitle">Camping Facilities</div>
					<h2 class="title">ACP Facilities, campsite near Seaford beaches</h2>
					<p>Alfriston Camping Park park, Boasting a complete range of modern facilities, site is ideally situated
                    close to the cross channel Ferry routes, shops are close by in the quaint historic village of Alfriston.</p>
					<div class="about-btn">
						<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/facilities');?>" class="btn-all read-more">View All</a>
					</div>
				</div> -->
				<div class="acp-facility-left">
					<h2 class="title">About ACP and our Facilities...</h2>
					<p>
						Alfriston Camping Park welcomes all types of units to stay on our site, with a complete set of facilities, including toilets, showers, washing up and drinking water points.
						<br><br>
						Please click read more for some more information. If you have any other questions, please use the Contact Us form.

					</p>
					<div class="about-btn">
						<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/facilities');?>" class="btn-all read-more">View All</a>
					</div>
				</div>
				<div class="acp-facility-right">
					<div class="facility-slide">
						<div class="facility-right">
							<div class="facility-block">
								<img src="<?=$homeUrl?>/img/arrival_departure_times.jpg" alt="">
								<h3>Arrival/Departure times</h3>
									<p>Check-in is anytime up until 9pm, and check-out is 12pm. We do offer a later check out for a small charge
									</p>
							
									<!-- <p class="content"> after dark, please park at the tennis courts, then walk to main filed.
									BN26 5TN, (post code) turn into the unmade road opposite Dean Place Hotel, keep to walking pace from there
									find our first field on the left after the black gates.</p> -->
								<div class="view-btn">
									<!-- <a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/facilities');?>/#large" class="view-all">Read More</a> -->
									<!-- <button onclick="toggleVisibility(this)" class="view-all">Read More</button> -->

								</div>
							</div>
							
							<div class="facility-block">
								<img src="<?=$homeUrl?>/img/camp_fires_bbq.jpg" alt="">
								<h3>Campfire & BBQs</h3>
								<p>
									We allow campfires/BBQs as long as they are raised off the ground. We hire firepits out at £15 which comes with a bag of logs, kindling and firelighters. Additional logs can then be purchased from us at £9 a bag.
                                </p>
									<!-- <p class="content">  to hire one of our fire barrels, which
                                        comes with kindling, fire lighters
                                plus a large bag of logs, you are of course welcome to bring your own logs, but please don't deface trees down at the campsite.
                                    </p>	 -->

								<div class="view-btn">
									<!-- <a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/facilities');?>/#large" class="view-all">Read More</a> -->
									<!-- <button onclick="toggleVisibility(this)" class="view-all">Read More</button> -->

								</div>
							</div>

							<div class="facility-block">
								<img src="<?=$homeUrl?>/img/create_booking.jpg" alt="">
								<h3>Booking Your Stay</h3>
								<p>
								We always recommend placing a booking if you are planning to stay with us. We can get very busy during peak times and may reach maximum capacity.<br>You can place a boking by visiting the Book Here section of our website. A small, non-refundable deposit, is required to secure your booking.

								</p>
								<!-- <p class="content">you press create booking, you will then be
								able to pay, if you want to pay the whole balance simply ask Bethan for a link, or use our customer login,
								however please bring cash if you are paying when you arrive. </p> -->

								<div class="view-btn">
									<!-- <a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/facilities');?>/#groups" class="view-all">Read More</a> -->
									<!-- <button onclick="toggleVisibility(this)" class="view-all">Read More</button> -->

								</div>
							</div>

							<div class="facility-block">
								<img src="<?=$homeUrl?>/img/PartyGroups.jpg" alt="">
								<h3>DofE/School Groups</h3>
								<p>
									We welcome school groups and Duke of Edinburgh award groups to stay with us all year round (including outside the standard camping season).
									<br>Please email us on<br>
									bookings@alfristoncamping.com , or send us an enquiry via the Contact Us section of the website to enquire about staying with us
								</p>

								<!-- <p class="content">  room area. We have hot showers mens and ladies; there are many fresh drinking water taps throughout  our camping fields, plus washing areas.
								All toilets and showers are cleaned throughout the day. </p>		 -->
								<div class="view-btn">
									<!-- <a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/facilities');?>/#large" class="view-all">Read More</a> -->
									<!-- <button onclick="toggleVisibility(this)" class="view-all">Read More</button> -->

								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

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
				document.getElementById('view-all-gallery').addEventListener('click', function () {
					document.querySelector('#photo-gallery-links a').click();
				});
				</script>
			</div>
		</section>
	<?php } ?>
	
	<section class="priceplan-sec" id="priceplan">
		<div class="price-bg yellow-bg">
			<img src="<?=$homeUrl?>/img/yellow-bg.png" alt="">
		</div>

		<div class="container">
			<div class="row">
				<div class="heading">
				<?php 	/* <div class="subtitle">ACP East Sussex UK campsite near Lewes in Alfriston booking section</div> */ ?>
					<h2 class="title">ACP Price Plans</h2>
					<!--<div>-->
					<!--	<span style="color:red"> DofE and School Bookings</span> <span style="color:black"> must be booked via email. Please contact bookings@alfristoncamping.com </span>-->
					<!--</div>-->
					<div><span style="color:black">DofE Bookings must be booked via email.<br/> Please contact <strong><a href="mailto:bookings@alfristoncamping.com"> bookings@alfristoncamping.com </a></strong> for </span><span style="color:red">General Enquiries </span><span style="color:black"> and </span><span style="color:black"><strong><a href="mailto:dofebookings@alfristoncamping.com"> dofebookings@alfristoncamping.com </a></strong> for </span><span style="color:red">DofE & School bookings</span>
</div>

				</div>
				
				<div class="col-lg-3">
					<div class="priceing-block">
						<div class="price-plan">Adults</div>
						<h4>£<?= $booking_price['adults']?> <span>per person/Night</span></h4>
						<p>Fantastic Memories, Fun Times With Family/Friends!</p>
						<ul>
							<li>Camping/Caravans/Camper-vans</li>
                            <li>Hook-up (Available)</li>
							<li>Friendly Dogs Welcome (FREE)</li>
							<li>Onsite Snake Bar Available</li>
							<li>BN26 5TN Sat Nav Post Code</li>
							<li>A list of <a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/faq');?>">FAQ</a></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-3">
					<div class="priceing-block">
						<div class="price-plan price-light-gray">Under 15s</div>
						<h4>£<?= $booking_price['u15']?> <span>per person/Night</span></h4>
						<p>About Moments We All Share Together!</p>
						<ul>
							<li>Duke OF Edinburgh Award Scheme</li>
							<li>Drusilla's Theme Park 2 Miles </li>
                            <li>Lots Of Fun Things To Do</li>
							<li>How About Some Paragliding?</li>
                            <li>Canoeing Is Always Fun</li>
							<li>To See Camp Rules <a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/termsconditions');?>">Camp Rules</a></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-3">
					<div class="priceing-block">
						<div class="price-plan price-dark-gray">Under 5s</div>
						<h4>£<?= $booking_price['u5']?> <span>per person/Night</span></h4>
						<p>The Best Times Are Family Times For Any Kid!</p>
						<ul>
							<li>Child Friendly Campsite</li>
							<li>Awesome Play For All Ages</li>
                            <li>Outdoor Fun For Everyone</li>
							<li>An Adventure For Any Under 5</li>
							<li>Beaches Are Near By</li>
							<li>Have Your Say <a href="<?= Yii::$app->urlManager->createAbsoluteUrl('testimonials/allreview');?>">Testimonials</a></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-3">
					<div class="priceing-block">
						<div class="price-plan price-dark-grays" style="max-width: 185px;">Fire Pits</div>
						<h4>£<?= $booking_price['fire_pits']?> <span> includes 1 bag of logs,<br> firelighters, kindling</span></h4>
						<p style="padding: 0px 9px;">Fire Pits prices include: Large bag of logs, Kindling/Fire Lighters</p>
						<ul>
							<!-- <li>Large bag of logs</li>
							<li>Kindling / Fire Lighters</li> -->
                            <li>Extra logs £<?= $booking_price['logs']?> Per Large Bag </li>
                            <li>Welcome To Bring your Own Fire Pit/Logs</li>
                            <li>All Fire pits BBQ Must Be Off The Ground</li>
                            <li>Toasted Marsh Mellow Anyone?</li>
                            <li>How About A Game Of Chinese Whispers?</li>
                            <li><a href="<?= Yii::$app->urlManager->createAbsoluteUrl('frankiesfirewood-contact');?>">Contact Frankies Firewood</a> (Firewood Delivered & Stacked)</li>

						</ul>
					</div>
				</div>
				<div class="book-btn">
					<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/create');?>">Book Camping</a>
				</div>
			</div>
		</div>
		<div class="price-bg blue-bg">
			<img src="<?=$homeUrl?>/img/blue-bg.png" alt="">
		</div>
	</section>
	<?php /* <section class="camping-video">
		<div class="container">
			<div class="camping">
				<div class="camping-content">
					<h2 class="title">Alfriston camping, Annual Events, plus camping video</h2>
					<p>Next years Faerie festival date, TO BE DECIDED (Update coming soon), hosted at ACP. Our campsite will be closed to the public on this
                        weekend. To join in the fun, click to see some fun at our 2017 event.</p>
					<a href="">Buy A Ticket Here</a>
					<div class="play-button">
						<a href="">
							<img src="<?=$homeUrl?>/img/play-button.svg" alt="">
						</a>
					</div>
				</div>
				<div class="camping-img">
					<div class="video-img" data-aos="fade-left">
						<img src="<?=$homeUrl?>/img/video-img1.png" alt="">
						<img src="<?=$homeUrl?>/img/shadow-video.png" class="shadow-video" alt="">
					</div>
				</div>
			</div> 
		</div>
	</section> */?>
<!-- comment at 17 nov 2025 -->
<!-- <section class="camping-video">
		<div class="container">
			<div class="camping">
				<div class="camping-content">
					<h2>BELL TENTS AVAILABLE</h2>
					<p>
						Not got your own tent? Through our partnership with Glamping Adventures you can hire a bell tent during your stay with us.
					    Booking is available, please email at mail@glamping-adventures.co.uk for any questions relating to Bell Tent Hire -->
					<!-- </p>
					<div class="book-btn">
							<a href="https://www.glamping-adventures.co.uk/glamping" target="_blank">Book Now</a>
					</div>
					
				</div> -->
				<!-- <div class="camping-img">
					<div class="video-img" data-aos="fade-left">
						<img src="<?=$homeUrl?>/img/video-img1.png" alt="">
						<img src="<?=$homeUrl?>/img/shadow-video.png" class="shadow-video" alt="">
					</div>
				</div> -->
				<!-- <div class="camping-img"  data-aos="fade-left">
					<div class="video-img">
						<div class="hover-img">
							 <img src="img/video-img1.png"> -->
						<!-- <img src="<?=$homeUrl?>/img/video-img2.png" alt=""> -->

						<!-- </div>
						<img src="img/shadow-video.png" class="shadow-video">
						<img src="<?=$homeUrl?>/img/shadow-video.png" class="shadow-video" alt="">


					</div>
					<div class="camping-icon">
						 <img src="img/camping.png"> -->
						<!-- <img src="<?=$homeUrl?>/img/camping2.png" alt=""> -->

					<!-- </div> -->
				<!-- </div> --> 
			<!-- </div>  -->
		<!-- </div> -->
	<!-- </section> --> 

		<?= TrendingProductWidget::widget() ?>
	
		
		
		<?= TestimonialWidget::widget() ?>
		
		
		
		<?= $this->render('_contact-form', [
			'homeUrl'      => $homeUrl,
			'supportEmail' => $supportEmail,
		]) ?>


		<section class="discover-location-section">
			<div class="container">
				<div class="location-content text-center">
					<h2>Discover Our Location</h2>
					<p>
						Nestled <strong> in the heart of the South Downs, Alfriston offers a peaceful
						countryside escape surrounded by nature, riverside views, and charming
						village experiences.</strong>
					</p>
				</div>
			</div>
		</section>

		<?= LocationWidget::widget() ?>
		
<?php /* <div class="site-contact">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>Please follow this link: <?= Html::a('www.alfristoncamping.com', 'http://www.alfristoncamping.com', ['target'=>'_blank']) ?></p>

    <br> To our existing site where you can book your next camping adventure!


</div>    <div id="carousel-hero" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">
            <li data-target="#carousel-hero" data-slide-to="0" class="active"></li>
            <li data-target="#carousel-hero" data-slide-to="1" class=""></li>
            <li data-target="#carousel-hero" data-slide-to="2" class=""></li>
            <li data-target="#carousel-hero" data-slide-to="3" class=""></li>
            <li data-target="#carousel-hero" data-slide-to="4" class=""></li>
        </ol>
        <?php echo CarouselWidget::widget(); ?>
    </div> */?>
	<style>


	</style>
	<?php 
$script = <<< JS
$( document ).ready(function() {
			$('#contact-form').on('beforeSubmit', function() {
					$('.conatct-btn').prop('disabled', true).html('Sending...');
				});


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


<?php
    $this->registerJs("
        setTimeout(function () {
            $('.message-success').fadeOut(500);
        }, 5000); // 5000 = 5 seconds
    ");
?>