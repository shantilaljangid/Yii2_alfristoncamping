<?php
$homeUrl = Yii::$app->homeUrl;
?>
<footer class="frankiesfirewood"> 	
			<div class="footer-top">
				<div class="container">
					<div class="row">
						<!-- <div class="col-lg-4">
							<h5>ABOUT US</h5>
							<div class="about-footer">
								<p>Frankies Firewood is the sister to ACP, in addition to taking bookings for campers, DofE groups, he  also delivers, locally
                                    Firewood, Kindling. FREE Delivery to anyone within 30 miles radius of Alfriston Village.

								</p>
							</div>
						</div> -->
						<div class="col-lg-6">
							<div class="menu-footer">

								<h5>Quick links</h5>
								<ul>
									<li><a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/whyacp');?>">Why ACP</a></li> 
									<li><a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/facilities');?>">Facilities</a></li>
									<li><a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/gallery');?>">Gallery</a></li>
									<li><a href="<?= Yii::$app->urlManager->createAbsoluteUrl('testimonials/allreview');?>">Testimonials</a></li>
									<li><a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/about');?>">About Us </a></li> 
									<li><a href="<?= Yii::$app->urlManager->createAbsoluteUrl('blog/index');?>">Blogs </a></li> 
									<li><a class="nav-link" href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/faq');?>">FAQs</a></li>
									<!-- <li><a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/book-glamping');?>">Book Glamping </a></li>  -->
									<li><a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/privacy-policy');?>">Privacy Policy </a></li> 
									<li><a href="<?= Yii::$app->urlManager->createAbsoluteUrl('site/contact-page');?>">Contact Us </a></li>  
									<li><a href="<?= Yii::$app->urlManager->createAbsoluteUrl('frankiesfirewood-contact');?>"> Contact Franike’s Firewood </a></li>


									<!-- <li><a href="<?= $homeUrl ?>#faq">Faq</a></li>   -->
									<!-- <li><a href="#">Testimonials</a></li>  -->
									<!-- <li><a href="<?= $homeUrl ?>#why_choose">Why ACP</a></li>   -->
									<!-- <li><a href="javascript:void(0);">ACP Shop</a></li>         -->
									<!-- <li><a href="<?= $homeUrl ?>#priceplan">Book Here</a></li>         -->
									<!-- <li><a href="<?= $homeUrl ?>#contact">Contact ACP </a></li>   -->
									<!-- <li><a href="<?= $homeUrl ?>#facilities">About ACP </a></li> -->     
								</ul>
							</div>

						</div>
						<div class="col-lg-6">
							<div class="contact-footer">

								<h5>CONTACT US</h5>
								<!-- <p>Pleasant Rise Farm Alfriston Camping Park Polegate East Sussex</p>
								<a href="javascript:void(0);">BN26 5TN</a> -->
								
								<!-- <br><br> -->
								<div class="contact-block contact-location">
									<img src="<?=$homeUrl?>/img/location.svg" alt="">
									<div class="contact-detail">
										<div class="contact-title">Address</div>
										<p>Pleasant Rise Farm Alfriston Camping Park Polegate East Sussex BN26 5TN &nbsp;

										<a href="https://maps.app.goo.gl/s8Vmu2qswpajDxETA" target="_blank" rel="noopener" class="book-now-btn">
											Get Directions
										</a></p>
									</div>
								</div>
								<div class="social-icon">
									<ul>
										<li><a href="https://www.facebook.com/alfristoncampingpark126/"><i class="fa-brands fa-facebook-f"></i></a></li>
										<li><a href="https://twitter.com/hoad_kevin/"><i class="fa-brands fa-twitter"></i></a></li>
										<!-- <li><a href="javascript:void(0);"><i class="fab fa-google-plus-g"></i></a></li>
										<li><a href="javascript:void(0);"><i class="fab fa-instagram"></i></a></li>
										<li><a href="javascript:void(0);"><i class="fab fa-pinterest"></i></a></li>
										<li><a href="javascript:void(0);"><i class="fab fa-vimeo"></i></a></li> -->
										<li><a href="https://www.youtube.com/watch?v=m4QDG9Zb7sQ"><i class='fab fa-youtube'></i></a></li>

									</ul>
								</div>
							</div>
							
							<?php
							$route = Yii::$app->controller->route;
							// echo $route;

							$hideBookNowBar = in_array($route, [
								'site/login',
								'site/signup',
								'site/request-password-reset',
								'site/reset-password',
								'bookings/create',
								'bookings/afterbooking',
								'payments/confirm',
								'site/error',
								'site/privacy-policy',
							]);
							?>
							<body class="<?= !$hideBookNowBar ? 'has-book-now-bar' : '' ?>">

							<?php if (!$hideBookNowBar): ?>
								<div id="book-now-bar" class="book-now-bar" role="navigation" aria-label="Booking bar">
									<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('bookings/create'); ?>" class="book-now-btn">
										Book Camping
									</a>
								</div>
							<?php endif; ?>

						</div>
					</div>
				</div>
			</div>
			<div class="footer-bottom">
				<div class="container">


					<div class="row">
						<div class="col-lg-6">
							<div class="copyright">
								<p>©2026
									<a href="<?= $homeUrl ?>" rel="noopener" class="book-now-btn"> Alfriston Camping Park. </a> All Rights Reserved.
								</p>
							</div>
						</div>
						<div class="col-lg-6">
							<div class="dots-logo">
								<p>Managed by: <img src="<?=$homeUrl?>/img/dotsquares_logo.png" alt="DotSquares Logo"> </p>

							</div>
						</div>
					</div>


				</div>


			</div>
			
		</footer>