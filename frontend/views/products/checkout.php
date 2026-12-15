<?php

$homeUrl = Yii::$app->homeUrl;

$user_id = Yii::$app->user->id;
$highest_price = 0;
$lowest_price = 0;
$productId = "";
$title = "";
$id="";


$this->title = 'Alfriston Camping Park East Sussex UK Checkout';

$this->registerMetaTag([
    'name' => 'title',
    'content' => 'Alfriston Camping Park East Sussex UK Checkout',
]);
$this->registerMetaTag([
    'name' => 'description',
    'content' => 'Alfriston Camping Park East Sussex UK Checkout',
]);
$this->registerMetaTag([
    'name' => 'keywords',
    'content' => 'Alfriston Camping Park East Sussex UK, Checkout',
]);


?>
	<div class="inner-banner product-banner">

		<div class="inner-content">

			<div class="title-wrapper">
				<h2 class="title">Alfriston Camping Park Checkout</h2>
			</div>
		</div>
	</div>
	<div class="breadcrumb">
		<div class="container">
			<ul class="breadcrumb">
				<li>
					<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('products/campingproducts');?>"> <span>ACP Products</span></a>
					<i class="fa fa-angle-right"></i>
				</li>
				<li>
					<span>ACP Checkout</span>
				</li>

			</ul>
		</div>
	</div>
	<section class="cart-checkout">
		<div class="container">
		<?php
				if(Yii::$app->session->getFlash('success')!='')
				{	?>			
					<div class="message-success">
					<?php	echo Yii::$app->session->getFlash('success');	?>
					</div>
			<?php }	?>
		  <?php
		  if($cookieSize>0)
		  { ?>
            <div class="cart-message">
                <h4>Please read this before you pay, Pick Up At Campsite or Delivery</h4>
                <p>
                    Please note all prices shown are for pickup at our ACP campsite, if you wish to have delivery to your home address, this is possible but
                    please contact kevin on 07591880129
                    for details on any delivery charge. <b>We do plan to have a second hand sales section where you can sell your second hand camping
                        product</b>.
                    If you have something you would like to sell, please use our contact us with details, asking price, brief history, and recent photo.
                    <b>Thank you for choosing to buy at ACP.</b>
                </p>
				
            </div>
			
			<div class="cart-page">
			
				<div class="booking-table">
			<div class="table-responsive">
				<table>
					<thead>
						<tr>
							<th> Product </th>
							<th> Name </th>
							<th> MRP </th>
							<th> ACP Price </th>
							<th> Quantity </th>
							<th> Remove Item </th>
						</tr>
					</thead>
					<tbody>
					<input type="hidden" id="updateurl" value="<?= Yii::$app->urlManager->createAbsoluteUrl('products/addremovefromcart');?>?action=add&frm=checkout" />
					<?php
					
					foreach($model as $product)
					{ 
							$itemqty = $productInCookie[$product->id]['qty'];
							
							//$product_pric_of_qty = $product->product_lowest_price;
							
							$highest_price = $highest_price + ($itemqty*$product->product_highest_price);
							$lowest_price = $lowest_price + ($itemqty*$product->product_lowest_price);
							if ($productId=='') 
							{
								$productId = $product->id;
								$title = $productId.":".$product->product_title.":".$itemqty.":".$product->product_lowest_price;
							} else {
								$productId = $productId . ',' . $product->id;
								//$title = $title . "," . $product->product_title;;
								$title = $title . "::" . $product->id.":".$product->product_title.":".$itemqty.":".$product->product_lowest_price;
							}
									
									
						?>
						<tr>
							<td>
								<div class="cart-img">
									<img src="<?= Yii::$app->homeUrl ?>/backend/web/uploads/<?= $product->product_image; ?>">
								</div>
							</td>
							<td><?= $product->product_title; ?></td>
							<td>£ <?= $product->product_highest_price; ?></td>
							<td>£ <?= $product->product_lowest_price; ?></td>
							<td>
								<div class="quantity">
									<button type="button" class="qty-minus">-</button>
									<input class="qty-text" type="text" id="qtyupdate<?= $product->id;?>" value="<?= $itemqty;?>" aria-label="qty-text">
									<button type="button" class="qty-plus">+</button>
									
									
								</div>
								<div class="update-qty" id="divqtyupdate<?= $product->id;?>" style="display:none;">
										<a href="javascript:void(0);" id="update<?= $product->id;?>" class="update-qty-link" title="<?= $product->id;?>"> Update</a>
								</div>
								
							</td>
							<td><a href="<?= Yii::$app->urlManager->createAbsoluteUrl('products/addremovefromcart');?>?pid=<?= $product->id; ?>&action=remove&qty=1&frm=checkout" class="remove-btn btn-yellow"> Remove item</a></td>
						</tr>
					<?php } ?>
					
						
						<?php /* <tr>
							<td>
								<div class="cart-img">
									<img src="img/product-5.png">
								</div>
							</td>
							<td>2 Person Camping Tent</td>
							<td>£ 30</td>
							<td>£ 20</td>
							<td>
								<div class="quantity">
									<button type="button" class="qty-minus">-</button>
									<input class="qty-text" type="text" id="1" value="1" aria-label="qty-text">
									<button type="button" class="qty-plus">+</button>
								</div>
							</td>
							<td><a href="" class="remove-btn btn-yellow"> Remove item</a></td>
						</tr> */ ?>
					</tbody>
				</table>
			</div>
			 <div class="cart-mail">
						<h5>Order Confirmation sent to :-<div> <?= $userModel->email; ?></div></h5>
				</div>

			<div class="cart-button">
					<a href="<?= Yii::$app->urlManager->createAbsoluteUrl('products/campingproducts');?>" class="btn-theme"> Continue Shopping </a>
					<a href="<?=Yii::$app->urlManager->createAbsoluteUrl('payments/doproductpayment');?>?q=<?= base64_encode($productId.','.$user_id) . '&s=' . base64_encode($lowest_price).'&t='. base64_encode($title) ?>" class="btn-yellow"> Place Order </a>
				</div>
			</div>
			<div class="cart-summary">
				<div class="summary">Summary</div>
					
					<div class="cart-total">
						 <span>You Saved</span> 
                         <span class="price-total">£<?php echo $highest_price - $lowest_price; ?></span>
					</div>
					<div class="cart-total">
						 <span>SubTotal :</span> 
                         <span class="price-total">£<?php echo $lowest_price; ?></span>
					</div>
			</div> 
		</div>
			
		
		<?php
		}
		else
		{ ?>
			
			<div class="cart-message">
				<h4>SHOPPING CART</h4>
				<p>
					You have no items in your shopping cart.
				<p>
				</p>
					Click <a href="<?= Yii::$app->urlManager->createAbsoluteUrl('products/campingproducts');?>">here</a> to continue shopping.
				</p>
			</div>
		<?php }	
		?>
		</div>
	</section>

	<?php 
$script = <<< JS
 $(document).ready(function(){ 
         $(".qty-plus").click(function()
		{
			
			$(".update-qty").hide();
			var currentVal = parseInt($(this).prev(".qty-text").val());
			if (currentVal != NaN)
			{
				$(this).prev(".qty-text").val(currentVal + 1);
				
				var textid = $(this).prev(".qty-text").attr('id');
				$("#div"+textid).show();
			} 
		});

		$(".qty-minus").click(function()
		{
			var currentVal = parseInt($(this).next(".qty-text").val());
			if (currentVal != NaN && currentVal>1)
			{
				$(this).next(".qty-text").val(currentVal - 1);
				
				var textid = $(this).next(".qty-text").attr('id');
				$(".update-qty").hide();
				$("#div"+textid).show();
			}
		});
		
		$(".update-qty-link").click(function()
		{
			var pid = $(this).attr('title');
			
			var productid = $(this).attr('id');
			
			var productid = $(this).attr('id');
			var qtyproductid = $('#qty'+productid).val();;
			var updateurl = $('#updateurl').val();;
			
			
			var finalurl =updateurl + '&qty='+qtyproductid+'&pid='+pid;
			location.href=finalurl;
		});
			
    });
JS;
$this->registerJs($script);
?>	
 