<?php

/** @var yii\web\View $this */
/** @var string $content */

use yii\helpers\Url;

?>

<section class="price-plans-section price-table-fix" id="priceplan">
    <div class="table-holder">
        <div class="container">
            <div class="sub-title">
                ACP East Sussex UK campsite near Lewes in Alfriston booking section
            </div>
            <h2>
                ACP Price Plans Camping on the south downs UK
            </h2>
            <div class="row">
                <div class="col-md-4 col-sm-4">
                    <div class="table-style-1">
                        <div class="head">
                            <span>
                                Adults Price Plan
                            </span> 
                            <strong class="amount">
                                <?php echo '£' . $model[0]->package_price ; ?><em>/Night: The best Family fun!</em>
                            </strong>
                            <p>
                                Fantastic Memories, Fun Times With Family/Friends!
                            </p>
                        </div>
                        <ul>
                            <li><i class="fa fa-check"></i>Camping/caravans/camper-vans</li>
                            <li><i class="fa fa-check"></i>Relax after a fun day out <!-- <a href = "https://www.glamping-adventures.co.uk/glamping-in-alfriston" target="_blank"> Glamping</a></li> </li>-->
                            <li><i class="fa fa-check"></i>Friendly dogs welcome (FREE)</li>
                            <li><i class="fa fa-check"></i>Fire Barrels, logs available</li>
							<li><i class="fa fa-check"></i>BN26 5TN Sat Nav Post Code</li>
							<li><i class="fa fa-square"></i>A list of FAQ <a href = "https://www.alfristoncamping.com/site/faq"> FAQ</a></li>

                        </ul>
                        <div class="btn-row">
                            <a title="Alfriston Camping booking" href="<?php echo Url::base(true) . '/bookings/create' ?>" class="btn-style-3 book-now-btn" style="z-index: 2147483647;">Book Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4">
                    <div class="table-style-1">
                        <div class="head">
                            <span>
                                Under 15's Price Plan
                            </span> 
                            <strong class="amount"> 
                                <?php echo '£'. $model[1]->package_price ; ?><em>/Night: Amazing, happy teens!</em>
                            </strong>
                            <p>
                                About Moments We All Share Together!
                            </p>
                        </div>
                        <ul>
                            <li><i class="fa fa-check"></i>Affordable Family Break</li>
                            <li><i class="fa fa-check"></i>Duke OF Edinburgh Award Scheme</li>
                            <li><i class="fa fa-check"></i>HookUP (Available)</li>
                            <li><i class="fa fa-check"></i>Meeting New Friends </li>
							<li><i class="fa fa-check"></i>Outdoor Fun For Everyone</li>
							<li><i class="fa fa-square"></i>To see camp rules <a href = "https://www.alfristoncamping.com/site/TermsConditions"> Camp Rules</a></li>
                        </ul>
                        <div class="btn-row">
                            <a title="Alfriston Camping booking" href="<?php echo Url::base(true) . '/bookings/create' ?>" class="btn-style-3 book-now-btn" style="z-index: 2147483647;">Book Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4">
                    <div class="table-style-1">
                        <div class="head">
                            <span>
                                Under 5's
                            </span> 
                            <strong class="amount">
                                <?php echo ($model[2]->package_price == 0) ? 'FREE' : '£'. $model[2]->package_price ;?><em>Fantastic, A BARGAIN!</em>
                            </strong>
                            <p>
                               The Best Times Are Family Times For Any Kid!
                            </p>
                        </div>
                        <ul>
                            <li><i class="fa fa-check"></i>Child friendly camp site</li>
                            <li><i class="fa fa-check"></i>Family group specialists</li>
                            <li><i class="fa fa-check"></i>Educational</li>
                            <li><i class="fa fa-check"></i>An Adventure For Any Under 5</li>
							<li><i class="fa fa-check"></i>Beaches Are Near By</li>
							<li><i class="fa fa-square"></i>Have your say <a href = "https://www.alfristoncamping.com/testimonials/allreview">Testimonials</a></li>
                        </ul>
                        <div class="btn-row">
                            <a title="Alfriston Camping booking" href="<?php echo Url::base(true) . '/bookings/create' ?>" class="btn-style-3 book-now-btn">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>