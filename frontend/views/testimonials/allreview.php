

<?php $homeUrl = Yii::$app->homeUrl;?>
<div class="view-banner">
		<img src="<?=$homeUrl?>/img/allreview_banner.jpg" alt="">
		<div class="inner-content">

			<div class="title-wrapper">

				
				<div class="review-btn">
					<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('testimonials/createreview');?>" class="btn-yellow">Please Share Your Review</a>
				</div>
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
							<span>View Testimonials </span>
						</li>

					</ul>
					</div>
				</div>
	<section class="booking-page review-page">
		<div class="container">
		
			<?php
			
			 $jk=0;
			foreach($model as $data)
			{
				
			
?>			
			   <div class="review-list">
			   	  <div class="review-details-box">
			   	  	<div class="leftreview">
			   	  	  <div class="leftreview">
			   	  	  <div class="left-review">
			   	  	  	  <img  class="zoomimg" src="
						  <?php echo!empty($data->user_image) ? Yii::$app->homeUrl . '/img/user/' . $data->user_image : Yii::$app->homeUrl . '/img/review1.png'; ?>">
			   	  	  </div>
			   	  	  </div>
			   	  	  </div>
			   	  	  <div class="right-review">
			   	  	  		<h5><?php echo $data->first_name . ' ' . $data->last_name; ?></h5>
			   	  	  		<div class="date-review"><?php echo date('d F Y', strtotime($data->created)); ?></div>
			   	  	  		<div class="rating-box">
							<?php
						
							
							$n = $data->review_star;
							 $whole = floor($n);
							 $fraction = $n - $whole;

							?>
							
							<label class="half" for="star3half" title="Above Average - 3.5 stars"></label>
							<?php for ($i = 0; $i < $whole; $i++) { ?>
								<i class="fa fa-star active"></i>
							<?php } 
							
							if($fraction!=0)
							{ ?>	
								<i class="fa fa-star half deactive"></i>
							<?php }
							
							
							
							if($fraction!=0)
								$i = $i + 1 ;
							
							if($i<5)
							{	
								for ($j = $i; $j < 5; $j++) { ?>
								<i class="fa fa-star deactive"></i>
							<?php } 
							}
							
							?>
							
							
						
			   	  	  	</div>
			   	  	  	<div class="review-title"><?php echo $data->review_title; ?></div>
			   	  	  	
			   	  	  	<div class="review-comment">
			   	  	  		<p><?php echo $data->review_body; ?></p>
			   	  	  	</div>
						<div class="image-collection">
						<?php
						if($data->user_image!='')
						{ ?>	
						
			   	  	    <div class="user_image">
							
							<img src="<?php echo Yii::$app->homeUrl . '/img/user/' . $data->user_image ; ?>"  class="zoomimg user-review-img" alt="user-photo" title="Click to large view" >
						  
						</div>
			   	  	  	<?php 
						} ?>
						
						<?php
						if($data->camping_image!='')
						{
							$rtitle = preg_replace('/[^A-Za-z0-9 ]/', '', $data->review_title);
							
						
							?>	
						
			   	  	    <div class="camping_image">
							
							<img src="<?php echo Yii::$app->homeUrl . '/img/user/' . $data->camping_image ; ?>"  class="zoomimg camping-review-img" alt="<?php echo str_replace(' ','-',strtolower($rtitle)); ?>" title="Click to large view" >
						  
						</div>
			   	  	  	<?php 
						} ?>
			   	  	  	</div>
			   	  	 <?php  /* 	<div class="bottom-review">
			   	  	  		<div class="posts-box">
			   	  	  		
			   	  	  			<a href="" class="comment-btn" id="comment-tab"> <span class="post-comment">Comment</span> <span class="number">(0)</span></a>
			   	  	  			
			   	  	  		</div>
			   	  	  		
			   	  	  	</div> */ ?>
			   	  	  </div>
			   	  </div>
			   </div>
			   <?php
			}
			?>
		</div>
	</section>
	

	
	<?php 
$script = <<< JS
 $(document).ready(function(){

			ezoom.onInit($('.right-review img'), {
				hideControlBtn: false,
				onClose: function (result) {
					console.log(result);
				},
				onRotate: function (result) {
					console.log(result);
				},
			});

		});
JS;
$this->registerJs($script);
?>
