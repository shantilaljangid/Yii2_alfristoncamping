
<?php
	
$homeUrl = Yii::$app->homeUrl;

$this->title = $model->product_title;

$this->registerMetaTag([
    'name' => 'title',
    'content' => $model->meta_title,
]);
$this->registerMetaTag([
    'name' => 'description',
    'content' => $model->meta_description,
]);
$this->registerMetaTag([
    'name' => 'keywords',
    'content' => $model->meta_keywords,
]);


?>
<div class="view-banner product-banner">

		<img src="<?=$homeUrl?>/img/campingproducts_banner.jpg" alt="">
		<div class="inner-content">

			<div class="title-wrapper">
				<h2 class="title">View Your ACP Products, campsite near the Newhaven Ferry</h2>
			</div>
		</div>
	</div>
	<div class="breadcrumb">
		<div class="container">
			<ul class="breadcrumb">
				<li>
					<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('products/campingproducts');?>"> <span>ACP Shop</span></a>
					<i class="fa fa-angle-right"></i>
				</li>
				<li>
					<span><?= $model->product_title; ?> </span>
				</li>

			</ul>
		</div>
	</div>
	<section class="all-products catlog-product">
		<div class="container">
		<?php
					if(Yii::$app->session->getFlash('success')!='')
					{	?>			
						<div class="message-success">
						<?php	echo Yii::$app->session->getFlash('success');	?>
						</div>
				<?php }	?>
			<div class="product-column">
				
				<div class="product-media">
				
				
					<div class="exzoom hidden" id="exzoom">
						<div class="exzoom_img_box">
							<ul class='exzoom_img_ul'>
								<li><img src="<?= Yii::$app->homeUrl ?>/backend/web/uploads/<?= $model->product_image; ?>"/></li>
								
								<?php /* <li><img src="https://picsum.photos/320/320/?random"/></li>
								<li><img src="https://picsum.photos/600/600/?random"/></li>
								<li><img src="https://picsum.photos/500/500/?random"/></li>
								<li><img src="https://picsum.photos/700/700/?random"/></li>
								<li><img src="https://picsum.photos/310/310/?random"/></li>
								<li><img src="https://picsum.photos/410/410/?random"/></li>
								<li><img src="https://picsum.photos/400/400/?random"/></li> */ ?>
							</ul>
						</div>
						<div class="exzoom_nav"></div>
						<p class="exzoom_btn">
							<a href="javascript:void(0);" class="exzoom_prev_btn"> < </a>
							<a href="javascript:void(0);" class="exzoom_next_btn"> > </a>
						</p>
					</div>
				

					<?php /* <div class="product-media-img">
						<img src="<?= Yii::$app->homeUrl ?>/backend/web/uploads/<?= $model->product_image; ?>">
					</div>
					<div class="product-thumbnail">
						<ul>
							<li>
								<a href=""><img src="<?= $homeUrl?>/img/product-5.png"></a>
							</li>
							<li>
								<a href=""><img src="<?= $homeUrl?>/img/product-5.png"></a>
							</li>
							<li>
								<a href=""><img src="<?= $homeUrl?>/img/product-5.png"></a>
							</li>
							<li>
								<a href=""><img src="<?= $homeUrl?>/img/product-5.png"></a>
							</li>
						</ul>
					</div> */ ?>
				</div>
				<div class="product-info-content">
					<div class="product-title">
						<h2><?= $model->product_title; ?></h2>
					</div>

					<div class="product-info-block">
						<div class="stock available">
						
						<?php 
							if($model->in_stock=='0')
							{?>	
								<span class="product-out-of-stock">Out of Stock</span>  
						<?php }
							else
							{	?>	
								<span>In Stock</span> 
						<?php
								
							}		?>
										
							
						</div>
						<div class="product-price">
						
						<?php
						if($model->product_lowest_price < $model->product_highest_price && $model->product_lowest_price>0)
						{ ?>	
							<span class="price-compare">£<?= $model->product_highest_price; ?></span>
							<span class="price-sale">£<?= $model->product_lowest_price; ?></span>
						<?php
						}
						else
						{?>												
							<span class="price-sale">£<?= $model->product_highest_price; ?></span>
						<?php
							
						}	
						?>									
										
							
						</div>
					</div>
					<div class="product-description">
						<p><?php echo $model->product_description; ?></p>
						<div class="product-feature-title"> Key Points</div>
						<ul>
							<li>Prices shown are for Pick up at (alfriston camping) park site, normally on your camping venture. </li>
							<li>There may be a delivery charge if posted to your home address.</li>
							<li>All Products are brand new unless otherwise stated.</li>
							<li>Call Kevin On 07591880129 should you want any items delivered to your home address.</li>
						</ul>
					</div>
					<div class="product-options">
					<?php 
					if($model->in_stock=='1')
					{	
							$action='add';
							$cartbuttonlabel='Add To Cart';
						 
							//if(in_array($product->id, $productInCookie)) 
							if(isset($productInCookie[$model->id]))
							{
								$action='remove';
								$cartbuttonlabel='Remove from Cart';
							}
							

						?>
				
						<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('products/addremovefromcart');?>?pid=<?= $model->id; ?>&action=<?= $action; ?>&qty=1&frm=detail" class="cart-btn btn-theme"><?= $cartbuttonlabel; ?></a>
						<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('products/addremovefromcart');?>?pid=<?= $model->id; ?>&qty=1&action=add&frm=checkout" class="add-to-cart btn-yellow">Buy Now </a>
					<?php } ?>	
						
						<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('products/campingproducts');?>" class="btn-theme"> Continue Shopping  </a>
					</div>
				</div>
			</div>
		</section>
		<section class="all-products similar-products">
			<div class="container">
				<h2>
					Recommended Products
				</h2>
				<div class="row">
				
				
				<?php
				foreach($recommended as $reitems)
				{ 
					if($model->id == $reitems['id'])
						continue;
				
				?>
						<div class="col-md-6 col-lg-4">
							<div class="trending-block">
								<div class="trending-img">
									<img src="<?= Yii::$app->homeUrl ?>/backend/web/uploads/<?= $reitems['product_image']; ?>">
									<?php 
										if($reitems['in_stock']=='0')
										{?>	
											<div class="outstock">OUT OF STOCK</div>
										<?php } ?>
										
								</div>
								<div class="trending-content">
									<h3><?= $reitems['product_title']; ?></h3>
									<div class="price-product">
										<span class="price-compare">£<?= $reitems['product_highest_price']; ?></span>
										<span class="price-sale">£<?= $reitems['product_lowest_price']; ?></span>
									</div>
								

								</div>
								<div class="product-link">									
									<div class="view-more">
										<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('products/detail');?>?product_id=<?= $reitems['id']; ?>" class="btn-yellow">View More</a>
									</div>
								</div>
							</div>
						</div>
					
				<?php }			
				?>
					
					<?php /* <div class="col-md-6 col-lg-3">
						<div class="trending-block">
							<div class="trending-img">
								<img src="<?= $homeUrl?>/img/product1.png">
								<div class="outstock">OUT OF STOCK</div>
							</div>
							<div class="trending-content">
								<h3>ACP Camping Hat</h3>
								<div class="price-product"><span class="price-compare">£20</span></div>
								<p>The Perfect Gift, Perfect To Keep 
									The Sun From Burning, Be A Cool 
									Dude At ACP
								</p>

							</div>
							<div class="product-link">
								
								<div class="view-more">
									<a href="" class="btn-yellow">View More</a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-3">
						<div class="trending-block">
							<div class="trending-img">
								<img src="<?= $homeUrl?>/img/product-2.jpg">
								<div class="outstock">OUT OF STOCK</div>
							</div>
							<div class="trending-content">
								<h3>ACP Out Door Hat</h3>
								<div class="price-product"><span class="price-compare">£20</span></div>
								<p>Perfect Gift; Or Does My Hair Look Good In My New ACP Hat?

								</p>

							</div>
							<div class="product-link">
								
								<div class="view-more">
									<a href="" class="btn-yellow">View More</a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-3">
						<div class="trending-block">
							<div class="trending-img">
								<img src="<?= $homeUrl?>/img/product-3.png">
								<div class="outstock">OUT OF STOCK</div>
							</div>
							<div class="trending-content">
								<h3>Roll-up Camping Fitness and Beach Mat </h3>
								<div class="price-product"><span class="price-compare">£7</span></div>
								<p>Roll-Up Camping Fitness And Beach Mat

								</p>

							</div>
							<div class="product-link">
								
								<div class="view-more">
									<a href="" class="btn-yellow">View More</a>
								</div>
							</div>
						</div>
					</div> */ ?>

				</div>
			</div>
		</section>
		

<?php 
$script = <<< JS
 $(document).ready(function(){			 
			 
			  
			 $('.product-media').imagesLoaded( function() {
			  $("#exzoom").exzoom({
					autoPlay: false,
					
				});
			  $("#exzoom").removeClass('hidden');
			});
			
			
		

		});
JS;
$this->registerJs($script);
?>
