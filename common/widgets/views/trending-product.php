<?php
if(count($productData)>0)
{ ?>	
<section class="trending-products">
		<div class="container">
			<div class="heading">
				<div class="subtitle">Alfriston Camping Park products Campsite Near Polegate</div>
				<h2 class="title">ACP Trending Products</h2>
			</div>
			<div class="row">
			 <?php foreach($productData as $item) { ?>
				<div class="col-md-6 col-lg-4">
					<div class="trending-block">
						<div class="trending-img hover-img">
							<img src="<?="/backend/web/uploads/".$item['product_image']; ?>" alt="<?= $item['product_title'] ?>">
						</div>
						<div class="trending-content">
							<h3><?= $item['product_title'] ?></h3>
							
							<div class="price-product">
								<span class="price-old">£<?= $item['product_highest_price'] ?></span> £<?= $item['product_lowest_price'] ?>
							</div>
						
							<p><?= $item['product_description'] ?>
							</p>
							<div class="add-to-cart">
								<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('products/detail');?>?product_id=<?= $item['id']; ?>" class="addtocart">View More</a>
							</div>
						</div>
					</div>
				</div>
			 <?php } ?>	
			
				<div class="all-product">
					<img src="img/arrow-1.svg">
					<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('products/campingproducts');?>" class="btn-all read-more">View All Products</a>
					<img src="img/arrow-2.svg">
				</div>
			</div>
		</section>
<?php } ?>		