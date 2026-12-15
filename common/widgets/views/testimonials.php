<section id="featured-reviews">
	<marquee><div class="testimonial-heading">Reviews you can trust, Why not add your own?</div></marquee>
</section>
<section class="testimonials">
			
			<div class="container">
				<div class="row">
					<div class="col-lg-5">
						<!-- <div class="subtitle">Featured  Reviews</div> -->
						<h3 class="title">Customer  Reviews</h3>
						<p>Want to add your own? Click on the testimonals section at the top of the hompeage.</p>
						<div class="about-btn">
							<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('testimonials/allreview');?>" class="btn-all read-more">View All</a>
						</div>
					
					</div>
					<div class="col-lg-7">
						<div class="testimonial-review">
						<?php
							foreach($model as $item)
							{ 
								$image = ($item->user_image == NULL) ? 'user.png' : $item->user_image;
								?> 
							<div class="item">
								<div class="testimonial-block">
									<div class="review-img">
										<img src="/img/user/<?= $image?>" class="zoomimg">
										<div class="testimonial-name">
											<h4><?= $item->first_name . ' ' . $item->last_name; ?></h4>
											<p>UK</p>
										</div>
										<div class="review-star">
											<img src="img/star.svg">
											5.0
										</div>
									</div>
									<p><?= substr($item->review_body,0,200); ?>  <a class="addtocart" href="<?= Yii::$app->urlManager->createAbsoluteUrl('testimonials/allreview');?>">Read More..</a></p>
									<?php /* <div class="posts-box">
										<a href="" class="postlike" tabindex="0"><span class="post-comment">Like</span> <span class="number">(0)</span></a>
										<a href="" class="postdislike" tabindex="0"><span class="post-comment">Dislike</span>  <span class="number">(0)</span></a>
									</div> */ ?>
								
								</div>
							</div>
							<?php } ?>	
							
						</div>
						<span id="faq"></span> 
					</div>
				</div>
			</div>
			
		</section>
