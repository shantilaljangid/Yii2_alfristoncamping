<?php

/** @var yii\web\View $this */
/** @var string $content */

use yii\helpers\Url;

?>
<section class="dark video-bg" id="videobg">
    <div class="container">
        <div class="">
            <h4>
                Alfriston camping, Annual Events, plus camping video 
            </h4>
            <div class="sub-title">
                Why not watch SKY TV coverage of some fun at the Faerie festival 2017? or view our campsite as seen by customers.
            </div>
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div id="fc1" class="front-content">
                        <p>
                            Next years Faerie festival date, TO BE DECIDED (Update coming soon), hosted at ACP. Our campsite will be closed to the public on this weekend. To join in the fun,
							click to see some fun at our 2017 event.
                            <br><a title="Buy A Ticket Here" href="http://www.magicalfestivals.co.uk/" target="_blank"><b>Buy A Ticket Here</b></a>
                        </p>
                        <div class="action">
                            <span class="button-play" id="play-video">
                                <img width="64" height="64" src="<?php echo Url::base(true) . '/img/sprite/play-btn.png'; ?>" alt="Alfriston camping video faerie festival 2017">
                            </span>
                        </div>
                    </div>
                    <div class='embed-container video-background hide video-bg1'>
                        <iframe id="video1" src="https://www.youtube.com/embed/wq3gfl8OHPg" style="position:absolute;width:100%;border:0;height:100%;left:0" width="608" height="360" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div id="fc2" class="front-content">
                        <p>
                            Click to see a Video, of our campsite as seen from customers who stayed at our camping park, thank you from all at ACP for the Video we are grateful.
                        </p>
                        <div class="action">
                            <span class="button-play" id="play-video2">
                                <img width="64" height="64" src="<?php echo Url::base(true). '/img/sprite/play-btn.png'; ?>" alt="Alfriston camping video faerie festival 2017">
                            </span>
                        </div>
                    </div>
                    <div class='embed-container video-background hide video-bg2'>
                        <iframe id="video2" src="https://www.youtube.com/embed/-__hdwQp8JE" style="position:absolute;width:100%;border:0;height:100%;left:0" width="608" height="360" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                    </div>
                </div>
            </div>    
        </div>
    </div>
</section>
