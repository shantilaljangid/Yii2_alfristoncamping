<?php
$homeUrl = Yii::$app->homeUrl; 
?>	
	
	
	<div class="customer-product">
		<h3> ACP Trending Products, You Might Like The Look Of : Enquiry Now</h3>
		<div class="row">
			 <?php foreach($productData as $item) 
			 { ?>
				<div class="col-md-6 col-lg-3">
					<div class="trending-block">
						<div class="trending-img hover-img">
							<img src="<?="/backend/web/uploads/".$item['product_image']; ?>" alt="<?= $item['product_title'] ?>">
						</div>
						<div class="trending-content">
							<h3><?= $item['product_title'] ?></h3>
							<div class="price-product">£<?= $item['product_lowest_price'] ?></div>
							<div class="add-to-cart">
								<a href="<?= $homeUrl ?>?pname=<?= base64_encode($item['product_title'])?>#contact" class="addtocart"> Enquiry Now </a>
							</div>
						</div>
					</div>
				</div>
			<?php 
			 }
			 ?>
			
			

		</div>
	</div>
								