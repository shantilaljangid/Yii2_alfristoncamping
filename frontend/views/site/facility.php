<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\LoginForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'ACP Facilities';
$this->params['breadcrumbs'][] = $this->title;
$homeUrl = Yii::$app->homeUrl;
?>

    <div class="view-banner">
        <img src="<?=$homeUrl?>/img/facilities_banner.jpg" alt="">
		<div class="inner-content">

			<div class="title-wrapper">
				<h2 class="title">ACP Facilities</h2>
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
				<span>ACP Facilities </span>
			</li>

		</ul>	
		</div>
	</div>
    

    <section class="camp-features">
        <div class="container">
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
    
	<section class="contact-sec facilities-page">
	
		<div class="container">
			<div class="row">
                        <div class="col-sm-4">
                            <div class="media media-gap">
                                <span class="pull-left">
                                    <img width="60" height="61" class="media-object" src="<?=$homeUrl?>/img/arrival_departure_times.jpg" alt="Alfriston Camping PARK uk near seaford">
                                </span>
                                <div class="media-body">
                                    <h5 class="media-heading"> 
                                         Arrival/Departure Times
                                    </h5>
                                   <p>  </p><p> Check-in is anytime up until 9pm, and check-out is 12pm. We do offer a later check out for a small charge
                                   </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4" id="large">
                            <div class="media media-gap">
                                <span class="pull-left">
                                    <img width="60" height="61" class="media-object" src="<?=$homeUrl?>/img/camp_fires_bbq.jpg" alt="Camping events in ALFRISTON">
                                </span>
                                <div class="media-body">
                                    <h5 class="media-heading">  
                                         Campfire & BBQs
                                    </h5>
                                    <p>
                                        We allow campfires/BBQs as long as they are raised off the ground. We hire firepits out at £15 which comes with a bag of logs, kindling and firelighters. Additional logs can then be purchased from us at £9 a bag.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="media media-gap">
                                <span class="pull-left">
                                    <img width="60" height="61" class="media-object" src="<?=$homeUrl?>/img/create_booking.jpg" alt="Camping IN sussex Hook up available">
                                </span>
                                <div class="media-body">
                                    <h5 class="media-heading">
                                        Booking Your Stay
                                    </h5>
                                    <p>
                                        We always recommend placing a booking if you are planning to stay with us. We can get very busy during peak times and may reach maximum capacity. <br>
                                        You can place a boking by visiting the Book Here section of our website. A small, non-refundable deposit, is required to secure your booking.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
					
					<div class="row">
                        <div class="col-sm-4">
                            <div class="media media-gap">
                                <span class="pull-left">
                                    <img width="60" height="61" class="media-object" src="<?=$homeUrl?>/img/PartyGroups.jpg" alt="Sussex Camping washing up areas and shower blocks">
                                </span>
                                <div class="media-body">
                                    <h5 class="media-heading">
                                        DofE/School Groups
                                    </h5>
                                    <p>
                                         We welcome school groups and Duke of Edinburgh award groups to stay with us all year round (including outside the standard camping season).
									    <br>Please email us on<br>
									    bookings@alfristoncamping.com , or send us an enquiry via the Contact Us section of the website to enquire about staying with us
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="media media-gap">
                                <span class="pull-left">
                                    <img width="60" height="61" class="media-object" src="<?=$homeUrl?>/img/large_group_booking.jpg" alt="large bookings and small bookings welcome on-line">
                                </span>
                                <div class="media-body">
                                    <h5 class="media-heading">
                                        Large Group bookings
                                    </h5>
                                    <p>
                                        We openly allow group bookings at Alfriston Camping Park. You can either place one booking for the entire group, or get the individual family units to book separately. When booking separately, we would encourage you to use a common reference in the comments section of the booking form.
                                        <br>                                     
                                        Please note, due to the large number of group bookings we receive, we can only reserve an area for groups of 50 or more.

                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="media media-gap">
                                <span class="pull-left">
                                    <img width="60" height="61" class="media-object" src="<?=$homeUrl?>/img/making_payment.jpg" alt="Camp fires available but you can use your own">
                                </span>
                                <div class="media-body">
                                    <h5 class="media-heading">
                                        Making Payments
                                    </h5>
                                    <p>
                                        You can either pay your booking in full at the point of placing your booking. 
                                        <br>
                                        Or, you can request a link to pay the remaining balance of your booking if you wish to settle up before arrival. Send us an email to 
                                        <br>
                                        bookings@alfristoncamping.com
                                        <br>
                                        Alternatively, you can pay the balance on arrival by cash or card.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
					<div class="row">
                        <div class="col-sm-4">
                            <div class="media media-gap">
                                <span class="pull-left">
                                    <img width="60" height="61" class="media-object" src="<?=$homeUrl?>/img/Alfriston-Village.jpg" alt="Alfriston camping water taps">
                                </span>
                                <div class="media-body">
                                    <h5 class="media-heading">
                                        Music and Quiet Policy
                                    </h5>
                                    <p>
                                        We allow guests to play music whilst staying with us. However, we have a strict quiet policy from 10pm.
                                        <br>
                                        No music is to be played after 10pm. If you choose to ignore this rule, you will be asked by staff to turn the music off. 
                                        <br>
                                        Any groups which choose to repeatedly ignore requests to respect the quiet policy from 10pm may be asked to leave the site.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4" id="groups">
                            <div class="media media-gap">
                                <span class="pull-left">
                                    <img width="60" height="61" class="media-object" src="<?=$homeUrl?>/img/hook-up.jpg" alt="Caravans, campervans tents welcome at alfriston camping park">
                                </span>
                                <div class="media-body">
                                    <h5 class="media-heading">
                                        Electric Hook Up
                                    </h5>
                                    <p>
                                        We have a small number of EHU points on site at either end of our main field.
                                        <br>
                                        There are 2 plug in points at each end which operate on a meter accepting £1 and £2 coins. 24 hours costs £4.
                                        <br>
                                        The EHU cannot be booked, instead we operate them on a first come first served basis. 
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="media media-gap">
                                <span class="pull-left">
                                    <img width="60" height="61" class="media-object" src="<?=$homeUrl?>/img/acp-login.jpg" alt="Camping payments at alfriston all cards taken">
                                </span>
                                <div class="media-body">
                                    <h5 class="media-heading">
                                        Customer Login
                                    </h5>
                                    <p>
                                        Creating an account on our website allows you to manage your booking via our customer portal. On here, you are able to amend the number of people on the booking, change the dates of your booking and make any payments outstanding on your booking.
                                        <br>
                                        Please note, if you create an account after placing your booking, please ensure you use the email address entered on the booking form to ensure your booking shows on your account.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="media media-gap">
                                <span class="pull-left">
                                    <img width="60" height="61" class="media-object" src="<?=$homeUrl?>/img/acp_toilets.jpg" alt="Alfriston tents, campervans, caravans, camping equipment">
                                </span>
                                <div class="media-body">
                                    <h5 class="media-heading">
                                        Facilities
                                    </h5>
                                    <p>
                                        There are multiple toilet blocks situated around the site. 
                                        <br>
                                        We have a shower block housing 10 womens and 10 mens showers. Next to the showers you will find the washing up area.
                                        <br>
                                        There are also numerous drinking water points across the site.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="col-sm-4">
                            <div class="media media-gap">
                                <span class="pull-left">
                                    <img width="60" height="61" class="media-object" src="<?=$homeUrl?>/img/hook-up.jpg" alt="Caravans, campervan welcome at alfriston camping park">
                                </span>
                                <div class="media-body">
                                    <h5 class="media-heading">
                                        Hook UP Is  AVAILABLE</h5>
                                    <p>
                                        We are delighted to be able to offer (HOOK UP), there are hook up points both ends of our MAIN field,
										However it is unlikely we will be able to offer it to everyone who wants it all the times, so we offer it
										on a first come first served bases. It is not possible to book hook up in advance.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="media media-gap">
                                <span class="pull-left">
                                    <img width="60" height="61" class="media-object" src="<?=$homeUrl?>/img/acp-login.jpg" alt="Booking at ACP is easy, book you camping trip here">
                                </span>
                                <div class="media-body">
                                    <h5 class="media-heading">
                                        ACP Customer Login
                                    </h5>
                                    <p> Please NOTE: You do not need a customer login to book a camping trip, if you choose to have a customer login, you would be able to view;
									    Edit, even book your next trip without having to fill out most of your details. 
										You would need a customer login if you would like to purchase any camping products from our online shop or sell your own product.
                                    </p>
                                </div>
                            </div>
                        </div> -->
                    </div>
					
		</div>
	</section>

	