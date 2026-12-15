<?php
$this->title = 'Alfriston Camping Products';

$this->registerMetaTag([
    'name' => 'title',
    'content' => 'Alfriston Camping Products',
]);
$this->registerMetaTag([
    'name' => 'description',
    'content' => 'Afriston Camping Park, Polegate, Campsite in East Sussex UK Near Brighton, Hastings, Lewes, Newhaven Ferry, on the south coast near seaford',
]);
$this->registerMetaTag([
    'name' => 'keywords',
    'content' => 'New Arrivals, What&#039;s New, latest arrivals, what&#039;s new at ACP',
]);
$homeUrl = Yii::$app->homeUrl;
?>
<div class="view-banner product-banner">
	<img src="<?=$homeUrl?>/img/campingproducts_banner.jpg" alt="">
	<div class="inner-content">

		<div class="title-wrapper">
			<h2 class="title">Alfriston camping park New Products</h2>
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
							<span>Camping Products </span>
						</li>

					</ul>	
					</div>
				</div>
	<section class="all-products">

		
			
		<div class="container">
			
			<div class="row">
			<?php
			if(Yii::$app->session->getFlash('success')!='')
			{	?>			
				<div class="message-success">
				<?php	echo Yii::$app->session->getFlash('success');	?>
				</div>
		<?php }	?>
			
			
				<?php
						foreach($model as $product)
						{
							/*e cho "<br/>_________________________<br/>";
							echo "<br/>    |_";
							echo $product->product_image;
							echo "<br/>    |_";
							echo $product->product_title;
							echo "<br/>    |_";
							echo $product->product_highest_price;
							echo "<br/>    |_";
							echo $product->product_lowest_price;
							echo "<br/>    |_";
							echo $product->id;
							echo "<br/>    |_";
							echo $product->stock_status;
							echo "<br/>_________________________<br/>"; */
							?>
							<div class="col-md-6 col-lg-4">
								<div class="trending-block">
									<div class="trending-img">
										<img src="<?= Yii::$app->homeUrl ?>/backend/web/uploads/<?= $product->product_image; ?>">
									<?php 
										if($product->in_stock=='0')
										{?>	
											<div class="outstock">OUT OF STOCK</div>
										<?php } ?>
									</div>
									<div class="trending-content">
										<h3><?= $product->product_title; ?></h3>
										
										
										<div class="price-product">
										<?php
										if($product->product_lowest_price < $product->product_highest_price && $product->product_lowest_price>0)
										{ ?>	
											<span class="price-compare">£<?= $product->product_highest_price; ?></span>
											<span class="price-sale">£<?= $product->product_lowest_price; ?></span>
										<?php
										}
										else
										{?>												
											<span class="price-sale">£<?= $product->product_highest_price; ?></span>
										<?php
											
										}	
										?>
										</div>										
										
										
										
									</div>
									<div class="product-link">
										<?php 
										if($product->in_stock=='1')
										{
												$action='add';
												$cartbuttonlabel='Add To Cart';
											 
												//if(in_array($product->id, $productInCookie)) 
												if(isset($productInCookie[$product->id]))
												{
													$action='remove';
													$cartbuttonlabel='Remove from Cart';
												}
												
		
											?>									
											<div class="addcart">
												<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('products/addremovefromcart');?>?pid=<?= $product->id; ?>&action=<?= $action; ?>&qty=1&frm=list" id="<?= $product->id; ?>" class="btn-theme cart-btn" ><?= $cartbuttonlabel; ?></a>
											</div>
										<?php } ?>
										<div class="view-more">
										<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('products/detail');?>?product_id=<?= $product->id; ?>" class="btn-yellow">View More</a>
										</div>
									</div>
								</div>
							</div>
						<?php
							
						}
				?>	
			
			</div>
		</div>
	</section>
	



	<?php 
$script = <<< JS
 $(document).ready(function(){ 
        
		//function AddProducttoCart(productId) {
		
		/* 
		$('.cart-btn').on('click', function () {
			
			
			
			 $('#loader').show();
			 $('.overlay').show();
  
			var productId = $(this).attr('id');
			
			 $.ajax({
				url: "/frontend/web/site/addremovefromcart",
				type: 'POST',
				data: {productId:productId, action:'add'},
				success: function(result) {
					//alert(result);
					$('#loader').hide();
					$('.overlay').hide();
					$('.count-num').html(result);
					/* if(result == "Add") {
						var html = "Add to cart";
					} */
					//$(id).html(html);
					//$(id).attr("ref", result);
				}
			}); 
		}); */
		
			
    });
JS;
$this->registerJs($script);
?>