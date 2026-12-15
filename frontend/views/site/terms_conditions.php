<?php

/** @var yii\web\View $this */

use app\widgets\CarouselWidget;

use yii\helpers\Url;
use common\widgets\TrendingProductWidget;  
use common\widgets\TestimonialWidget;  
use common\widgets\LocationWidget;  
use yii\bootstrap5\ActiveForm;
use yii\captcha\Captcha;
use yii\bootstrap5\Html;




$supportEmail = Yii::$app->params['supportEmail'];

$this->title = $data['name'];

$this->params['breadcrumbs'][] = $this->title;
$homeUrl = Yii::$app->homeUrl;
?>
<div class="inner-banner">

		<div class="inner-content">

			<div class="title-wrapper">                                        

				<h2 class="title">Alfriston Camping Parks Campsite Rules, Camping In Sussex UK</h2>
			</div>
		</div>
	</div>
	<section class="terms-page inner-page">
		<div class="container">
			<h2>Terms and conditions rules on site</h2>
			<p>At ACP Your enjoyment and safety whilst here is paramount, therefore we would kindly ask you to read and follow the campsite code: Respect your neighbours, we are all here to enjoy ourselves but please be respectful with noise levels and language at all times with strictly no music after 10pm. Respect the environment, please ensure not to litter and take all your rubbish to the appropriate bins. Dogs must be kept on leads at all times. Please keep fires and BBQs in designated containers, raised from the ground and located at least 3m from tents or vehicles. Please familiarise yourself with where the nearest fire extinguisher is and where the emergency meeting points are located. If you need any assistance during your stay, please ask a member of staff. Many thanks and we hope you enjoy</p>
			<ol>
				<li>Tents must be erected and vehicles parked at a minimum of 6 metres from their nearest neighbour(s).</li>
				<li>Drivers must observe a maximum speed of 5 m.p.h. on the campsite.</li>
				<li>Drivers returning after dark must leave their vehicle at the tennis court, from where it is only a short walk to any pitch.</li>
				<li>Facilities must be left in the clean and tidy condition in which other users would expect to find them.</li>
				<li>Noise must be kept to a minimum between the hours of 10p.m. and 9a.m. Campers are asked to avoid playing music during these hours.</li>
				<li>Climbing or defacing trees is expressly prohibited, as is using their branches for firewood. If needed, firewood can be bought from the site reception.</li>
				<li>Climbing or defacing fences or gates is similarly forbidden.</li>
				<li>It is strictly prohibited to trespass onto neighbouring property or for campers, children and pets to enter the working farmyard.</li>
				<li>Fireworks and Chinese lanterns are forbidden and must not be brought on site.</li>
				<li>Any mess made by pets on site, welcome though they are, must be cleaned up by their owners.</li>
				<li>On departure pitches must be left tidy and free of litter. Please help us by bagging up your rubbish and putting it in our designated bin.</li>
				<li>There can be no fly tipping on the lane or in the woods of neighbouring areas</li>
				<li>Vehicles must be driven slowly and carefully when leaving the site. Horses are constantly being ridden down the lane.</li>
				<li>Campers on and visitors to the site must accept that any use of the facilities provided is entirely at their own risk. ACP cannot accept any liability for loss, damage, or injury to persons or property caused whilst on its premises other than its strict legal liability.</li>
				<li>Campers must accept that use of fire pits is at their own risk. Responsibility for your fire is entirely your own. Fire must be made in the fire pits provided or raised off the ground if you use your own equipment.</li>
				<li>Fire pits that are provided must not be moved for safety reasons.</li>
				<li>Anyone lighting a fire must ensure it is extinguished before going to sleep.</li>
				<li> Disposable barbecues must not be placed directly on the grass.</li>
				<li>Please leave the showers and toilets as you would like to find them.</li>
			</ol>
			<h3>Respect Each Other</h3>
			<p>Remember sometimes your enjoyment could be someone else's misery or misfortune please respect each other.</p>
			<h4>Please enjoy your stay, treat others as you would wish to be treated  and we hope to see you all again..</h4>
			<p>We beg to remind you that all persons staying on or visiting the farm and campsite use the facilities provided entirely at their own risk. Alfriston Camping Park will not be held responsible.</p>
			<ul>
				<li>Duke Of Edinburgh Groups Welcome</li>
				<li>Families Welcome</li>
				<li>Friendly Dogs Welcome (FREE)</li>
			</ul>
			<p>Owners of dogs are expected to clean up after their dogs. (Rule 10)</p>
			<div class="term-highlight">
				<p>A comment from  a face book user Kerry Beazer plus left us a TESTIMONIAL: 5 stars!!We had an amazing time at ACP.. we are booking 
					again and this is now our go to campsite :) we highly recommend it to anyone we speak to!! 
				Fantastic Place plus the kids loved it as well.</p>
			</div>
			<p>A big thank you to all who use our site, for all the feedback, comments and ideas We understand that without customers like you we don't have a business so thank you all.</p>
		</div>
	</section>
	<section class="terms-botttom">
		<div class="container">
			<div class="row">
				<div class="col-lg-3">
					<div class="terms-block">
						<img src="<?=$homeUrl;?>/img/history.png">
						<h5>History</h5>
						<p>The origin of name of the East Sussex village Alfriston comes from the original name for the settlement, Aelfric tun.</p>
					</div>
				</div>
				<div class="col-lg-3">
					<div class="terms-block">
						<img src="<?=$homeUrl;?>/img/motto.png">
						<h5>Our Motto</h5>
						<p>Treat each other in a manner we would like to be treated ourselves we will not just get on as a group we will all be happier and more content.</p>
					</div>
				</div>
				<div class="col-lg-3">
					<div class="terms-block">
						<img src="<?=$homeUrl;?>/img/what-we-do.png">
						<h5>What We Do</h5>
						<p>Provide a safe place for families, groups of people, young or old to have some fun meet new friends at affordable prices.</p>
					</div>
				</div>
				<div class="col-lg-3">
					<div class="terms-block">
						<img src="<?=$homeUrl;?>/img/why-us.png">
						<h5>Why Us</h5>
						<p>We think you will have a fantastic stay and like many of our other campers want to come again and recommend us to your friends.</p>
					</div>
				</div>
			</div>
		</div>
	</section>