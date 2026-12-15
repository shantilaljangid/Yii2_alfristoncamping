<?php

/** @var yii\web\View $this */
/** @var string $content */

use yii\helpers\Url;

?>
<div class="similar-product-wrap home-trending">
    <div class="container">
        <div class="sub-title">
            Alfriston Camping Park products Campsite Near Polgate
        </div>
        <h3>
           ACP Trending Products camping in beautiful East Sussex
        </h3>
        <div class="row">
            <?php foreach($model as $product) { ?>
                <div class="product-detail-col">
                    <div class="product-detail-inner-col">
                        <div class="dt-img-box">
                            <a href="<?php echo Url::base(true).'products/detail?product_id='.$product['id']; ?>">
                                <img width="540" height="384" class="dt-product-img" src="<?php echo Url::base(true).'/upload/productImages/thumb/'.$product['product_image']; ?>" alt="<?php echo $product['product_title']; ?>">
                            </a>
                        </div>
                        <h3 class="dt-product-name">
                           <a title="<?php echo $product['product_title']; ?>" href="<?php echo Url::base(true).'products/detail?product_id='.$product['id']; ?>"><?php echo $product['product_title']; ?></a>
                        </h3>
                        <div class="dt-product-price">
                            <span class="dt-product-compare">
                                <span class="dt-product-money"><?php echo '£'.$product['product_highest_price']; ?></span>
                            </span>
                            <span class="dt-product-price-sale">
                                <span class="dt-product-money"><?php echo '£'.$product['product_lowest_price']; ?></span>
                            </span>
                        </div>
                        <div class="dt-product-button">
                           <a href="<?php echo Url::base(true).'/products/detail?product_id='.$product['id']; ?>" class="btn btn-primary add-to-cart qs-add-cart" title="View Now">View Now </a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>