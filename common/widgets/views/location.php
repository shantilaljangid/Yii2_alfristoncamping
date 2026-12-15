
<?php $homeUrl = Yii::$app->homeUrl;?>

<section class="map-sec" id="map_block">
	<div class="map-holder">

	 <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d10085.855206543192!2d0.151074!3d50.804045!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47df7af7d7d326ef%3A0x62de6d732b0f28a0!2sAlfriston%2C+Polegate+BN26+5TN%2C+UK!5e0!3m2!1sen!2suk!4v1492144132053"  height="450"  style="width:100%;border:0" allowfullscreen></iframe>
	
    <!-- <img src="<?=$homeUrl?>/img/slider2.jpg" width="100px" height="50px"> -->
	<!-- <a href="#" onclick="window.open('<?=$homeUrl?>/img/site-map2.jpg', 'newName', 'width=1900, height=950 '); return false;">
		<img src="<?=$homeUrl?>/img/site-map2.jpg" alt="">
	</a> -->
	<!-- 09-06-26	 -->
	<!-- <a href="#" onclick="openParkImage(); return false;">
    	<img src="<?= $homeUrl?>/img/site-map2.jpg" alt="Park Image">
	</a> -->
	<script>
	function openParkImage() {
		var newWindow = window.open('', 'newName', 'width=2000,height=950');
		newWindow.document.write('<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Alfriston Camping Park</title></head><body><img src="<?= $homeUrl?>/img/site-map2.jpg" width="2000" height="950" alt="Alfriston Camping Park"></body></html>');
		newWindow.document.close();
	}
	</script>

	


		<!-- <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d10085.855206543192!2d0.151074!3d50.804045!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47df7af7d7d326ef%3A0x62de6d732b0f28a0!2sAlfriston%2C+Polegate+BN26+5TN%2C+UK!5e0!3m2!1sen!2suk!4v1492144132053"  height="450"  style="width:100%;border:0" allowfullscreen></iframe> -->
		<!-- <div style="text-align: center">
			<i class="fa fa-map-marker" aria-hidden="true"></i>
			<p>Our exact location if heading towards Seaford is on the right hand side, opposite Deans Place Hotel, by the road sign (Alfriston Village, also sign posted Pleasant Rise Farm).
                Turn into the unmade road, go past
			the horses then the Tennis Courts, then go through the black gate, where you will find, our first large field. (Note we do have other fields)
                If you are using a Sat Nav BN26 5TN gets you very close;<b> please observe
			the 5mph max speed limit</b> (children, horses, campers do use this unmade road).</p>
		</div> -->
	</div>
</section>

<section class="campground-guide-section">
	<div class="guide-container">
		<div class="guide-map guide-map_desktop">
			<img src="<?= $homeUrl?>/img/site-map2-dekstop.jpg" alt="Park Image">
		</div>

		<div class="guide-map guide-map_mobile">
			<img src="<?= $homeUrl?>/img/map_location_left.png" alt="Park Image">
		</div>

		<div class="guide-content">
			<h1>YOUR CAMPGROUND GUIDE</h1>
			<h2>EXPLORE ALFRISTON CAMPING FACILITIES</h2>
			<hr>
			<div class="guide-grid">
				<div class="guide-item">
					<h3>STAY OPTIONS</h3>
					<h4>Main Field (Grass Pitches)</h4>
					<p>
						Classic camping for tents, campervans, and caravans on
						well-maintained grass. Quiet and scenic.
					</p>
				</div>
				<div class="guide-item">
					<h3>SHARED AMENITIES</h3>
					<h4>Modern Washblock & Toilets</h4>
					<p>
						Clean, accessible facilities with warm showers,
						toilets, and hand-washing basins.
					</p>
				</div>
				<div class="guide-item">
					<h3>PREMIUM CAMPING</h3>
					<h4>Electric Hook-Up Areas</h4>
					<p>
						Powered pitches available for full-service camping.
						Perfect for motorhomes and longer stays.
					</p>
				</div>
				<div class="guide-item">
					<h3>SERVICES & EXTRAS</h3>
					<h4>On-Site Water Points & Designated Fire Points</h4>
					<p>
						Conveniently located water taps. Dedicated fire pits and
						firewood (Frankie’s Firewood) available for cozy evenings.
						Check with reception for safety.
					</p>
				</div>
				<div class="guide-item">
					<h3>SHARED AMENITIES</h3>
					<h4>Modern Washblock & Toilets</h4>
					<p>
						Clean, accessible facilities with warm showers,
						toilets, and hand-washing basins.
					</p>
				</div>
				<div class="guide-item">
					<h3>IMPORTANT LINKS</h3>
					<p class="links">
						<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/create');?>">Book Your Pitch </a> |
						<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/faq');?>">Check FAQs </a> |
						<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('testimonials/allreview');?>">Read Testimonials </a> |
						<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/gallery');?>">Gallery </a>
					</p>
				</div>
			</div>
			<!-- <div class="guide-footer">
				<span>Updated: May 25, 2026 &nbsp;&nbsp;&nbsp; Alfriston, United Kingdom</span>
			</div> -->
		</div>
	</div>
</section>


<!-- <section class="footer-about-sec" id="why_choose">
		<div class="container">
			<div class="row">
				<div class="col-md-12 col-lg-6">
					<div class="footer-content">
							<p>Our exact location if heading towards Seaford is on the right hand side, opposite Deans Place Hotel, by the road sign (Alfriston Village, also sign posted Pleasant Rise Farm).
						Turn into the unmade road, go past
					the horses then the Tennis Courts, then go through the black gate, where you will find, our first large field. (Note we do have other fields)
						If you are using a Sat Nav BN26 5TN gets you very close;<b> please observe
					the 5mph max speed limit</b> (children, horses, campers do use this unmade road).</p>
						
					</div>
				</div>
				<div class="col-md-12 col-lg-6">
					<div class="about-image">
						<div class="hover-img">
							<img src="<?=$homeUrl?>/img/footer_map_down.jpg" alt="">
						</div>
					</div>
				</div>
			</div> 
		</div>
	</section> -->

	<!-- <section class="map-sec" id="map_block">
	<div class="map-holder">
		<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d10085.855206543192!2d0.151074!3d50.804045!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47df7af7d7d326ef%3A0x62de6d732b0f28a0!2sAlfriston%2C+Polegate+BN26+5TN%2C+UK!5e0!3m2!1sen!2suk!4v1492144132053"  height="450"  style="width:100%;border:0" allowfullscreen></iframe>
		<div style="text-align: center">
			<i class="fa fa-map-marker" aria-hidden="true"></i>
			<p>Our exact location if heading towards Seaford is on the right hand side, opposite Deans Place Hotel, by the road sign (Alfriston Village, also sign posted Pleasant Rise Farm).
                Turn into the unmade road, go past
			the horses then the Tennis Courts, then go through the black gate, where you will find, our first large field. (Note we do have other fields)
                If you are using a Sat Nav BN26 5TN gets you very close;<b> please observe
			the 5mph max speed limit</b> (children, horses, campers do use this unmade road).</p>
		</div>
	</div>
</section> -->

<section class="footer-about-sec" id="why_choose">
    <div class="price-bg yellow-bg">
			<!-- <img src="https://www.alfristoncamping.co.uk/img/yellow-bg.png" alt=""> -->
			<img src="<?=$homeUrl?>/img/yellow-bg.png" alt="">

		</div>
		<div class="container">
			<div class="footer-about-box">
			<div class="row">
				<div class="col-md-12 col-lg-6">
					<div class="about-image">
						<div class="hover-img">
							<!-- <img src="https://www.alfristoncamping.co.uk/img/footer_map_down.jpg" alt=""> -->
							<img src="<?=$homeUrl?>/img/footer_map_down.jpg" alt="">
						</div>
					</div>
				</div>

             <div class="col-md-12 col-lg-6">
					<div class="footer-content">
							<!-- <p>Our exact location if heading towards Seaford is on the right hand side, opposite Deans Place Hotel, by the road sign (Alfriston Village,
                                also sign posted Pleasant Rise Farm).
						Turn into the unmade road, (as shown in the image) go past
					the horses then the Tennis Courts, then go through the black gate, where you will find, our first large field. (Note we do have other fields)
						If you are using a Sat Nav BN26 5TN gets you very close;<b> please observe
					the 5mph max speed limit</b> (children, horses, campers, hikers do use this unmade road).</p> -->
						<p>
						“To find us - when heading towards Seaford, on the right-hand-side opposite Deans Place Hotel, you will turn in to an unmade track. Follow the track and you will soon reach the camping fields on your left. Continue along the track to find overflow fields.
						what3words to campsite entrance: ///lasts.impulsive.dazzling”
						</p>
					</div>
				</div>
				</div>
			</div> 
		</div>
	</section>

