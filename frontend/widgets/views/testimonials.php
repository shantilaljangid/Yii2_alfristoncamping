<?php

/** @var yii\web\View $this */
/** @var string $content */

use yii\helpers\Url;
use yii\helpers\Html;
use app\models\Testimonial;

?>
<section class="light" id="clients">
    <div class="container">
        <div class="sub-title">
            What campers say about their fantastic adventure at ACP
        </div>
        <h2>
            Reviews you can trust, Why not add your own?
        </h2>
        <div class="content">

            <div id="testimonials" class="carousel slide" data-ride="carousel" data-interval="50000">
                <ol class="carousel-indicators">
                    <li data-target="#testimonials" data-slide-to="0" class="active"></li>
                    <li data-target="#testimonials" data-slide-to="1" class=""></li>
                    <li data-target="#testimonials" data-slide-to="2" class=""></li>
                    <li data-target="#testimonials" data-slide-to="3" class=""></li>
                    <li data-target="#testimonials" data-slide-to="4" class=""></li>
                </ol>
                <div class="carousel-inner">
                    <?php
                    foreach ($testimonial as $key => $testi) {
                        $image = ($testi->user_image == NULL) ? 'user.png' : $testi->user_image;
                        ?>
                        <div class="item <?php echo ($key == 0) ? 'active' : ''; ?>">
                            <div class="row">
                                <div class="col-sm-10 col-sm-offset-1">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <div class="photo">
                                                <img width="927" height="540" src="<?php echo Url::base(true) . '/img/user/' . $image; ?>" alt="holiday review alfriston camping" class="img-circle center-block img-responsive" />
                                            </div>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="c-info">
                                                <div class="rating-box pull-left">
                                                    <span class="rating-star full-star"></span>
                                                    <span class="rating-star full-star"></span>
                                                    <span class="rating-star full-star"></span>
                                                    <span class="rating-star full-star"></span>
                                                    <span class="rating-star full-star"></span>
                                                </div>
                                                <div class="f-posts-box pull-right">
                                                    <?php
                                                    $count = (new Testimonial)->countVote($testi->id);
                                                    $upcount = $count['up'];
                                                    $downcount = $count['down'];
                                                    echo Html::a(
                                                            $text = "<i class='fa fa-thumbs-up'> Like <span class='up$testi->id'>($upcount)</span></i>", $url = Yii::$app->urlManager->createUrl('testimonials/like'), array(
                                                        'data' => array('id' => $testi->id),
                                                        'type' => 'POST',
                                                        'success' => 'js:function(count){
                                                                        var obj = JSON.parse(count);
                                                                        $(obj.vp).html(obj.voteup);
                                                                        $(obj.dp).html(obj.votedown);
                                                                    }'
                                                            )
                                                    );
                                                    ?>
                                                    <?php
                                                    echo Html::a(
                                                            $text = "<i class='fa fa-thumbs-down'> Dislike <span class='down$testi->id'>($downcount)</span></i>", $url = Yii::$app->urlManager->createUrl('testimonials/dislike'), //ajaxURL
                                                            array(
                                                        'data' => array('id' => $testi->id),
                                                        'type' => 'POST',
                                                        'success' => 'js:function(count){
                                                                        var obj = JSON.parse(count);
                                                                        $(obj.vp).html(obj.voteup);
                                                                        $(obj.dp).html(obj.votedown);
                                                                    }'
                                                            )
                                                    );
                                                    ?>
                                                </div>
                                                <div class="clearfix"></div>
                                                <p>
                                                    <em><?php echo $testi->review_body; ?></em>
                                                </p>

                                            </div>
                                            <div class="v-more addlTextTrigger"> Read More..</div>
                                            <div class="info">
                                                <strong>
    <?php echo $testi->first_name . ' ' . $testi->last_name; ?>
                                                </strong> / <span>UK</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
<?php } ?>

                </div>
            </div> 
        </div>
    </div>
</section>

 <script>
    $(document).ready(function () {
        // testimonials

        $('.addlTextTrigger').show();
        $(".c-info").addClass("readLess");

        function handle1() {
            $(".c-info").removeClass("readLess");
            $(".c-info").addClass("readMore");
            $(this).text("Read Less");
            $('.addlTextTrigger').one('click', handle2);
        }

        function handle2() {
            $(".c-info").addClass("readLess");
            $(".c-info").removeClass("readMore");
            $(this).text("Read More");
            $('.addlTextTrigger').one('click', handle1);
        }

        $('.addlTextTrigger').one('click', handle1);
    });

</script> 
