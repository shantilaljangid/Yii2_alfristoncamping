<?php

/** @var yii\web\View $this */
/** @var string $content */

use yii\helpers\Url;
use yii\captcha\Captcha;
use yii\bootstrap5\ActiveForm;

?>
<style>
.invalid-feedback{
    color: red;
}
</style>
<section class="dark world-bg" id="contact">
    <div class="container">
        <div class="sub-title">
            Contact Alfriston Camping Park East Sussex UK ACP near Lewes
        </div>
        <h2>
            ACP Enquiries
        </h2>
        <div class="content contact-us">
            <div class="col-sm-4 pull-right text-left">
                <ul class="list-unstyled">
                    <li class="clearfix">
                        <div class="pull-left">
                            <img width="60" height="60" src="<?php echo  Url::base(true) . '/img/icon/circle-blue-big-pin.png'; ?>" alt="contact alfriston campsite east Sussex icon" />
                        </div>
                        <div class="pull-left">
                            Pleasant Rise Farm 
                            <br/>Alfriston Camping Park
                            <br/>Polegate East Sussex
                            <br/>BN26 5TN
                        </div>
                    </li>
                    <li class="clearfix">
                        <div class="pull-left">
                            <img width="60" height="60" src="<?php echo Url::base(true) . '/img/icon/circle-blue-big-envelope.png'; ?>" alt="campsite in alfriston conact ACP icon near lewes" />
                        </div>
                        <div class="pull-left">
                            Please use this section to email us
                            <br/>Our email will be sent by return
                        </div>
                    </li>
                    <li class="clearfix">
                        <div class="pull-left">
                            <img width="60" height="60" src="<?php echo Url::base(true) . '/img/icon/circle-blue-big-phone.png'; ?>" alt="contact ACP best campsite in the uk near brighton" />
                        </div>
                        <div class="pull-left">
                            You are Welcome to message
                            <br/>Bethan from this page.
                        </div>
                    </li>
                </ul>
            </div>
            <div class="overlay" style="display:none;">
                <div class="txt"><i class="fa fa-spinner fa-spin" style="font-size:24px"></i></div>
            </div>
            <div class="col-sm-8">
                <p id="validationError"></p>
                <?php $form = ActiveForm::begin([
                        'id' => 'contact-form'
                    ]);
                ?>
                    <div class="row">
                        <div class="col-sm-12">
                             <div class="col-sm-12 col-md-4">
                                <div class="form-group">
                                    <?php echo $form->field($model, 'name')->textInput(['placeholder' => 'Name*', 'class' => 'form-control']) ?>
                                </div>
                              </div>
                             <div class="col-sm-12 col-md-4">  
                                <div class="form-group">
                                    <?php echo $form->field($model, 'email')->textInput(['placeholder' => 'Email*', 'class' => 'form-control']) ?>
                                </div>
                             </div>   
                             <div class="col-sm-12 col-md-4">
                                <div class="form-group">
                                    <?php echo  $form->field($model, 'phone')->textInput(['placeholder' => 'Phone*', 'class' => 'form-control']) ?>
                                </div>
                            </div>       
                        </div>
                        <div class="col-sm-12">
                            <div class="col-sm-12 col-md-12">
                                <div class="form-group">
                                    <?php echo $form->field($model, 'message')->textarea(['placeholder' => 'Message*', 'class' => 'form-control', 'rows' => '2']) ?>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-12">
                                <div class="form-group">
                                    <?= $form->field($model, 'verifyCode')->widget(Captcha::class, [
                                        'template' => '<div class="row"><div class="col-lg-3">{image}</div><div class="col-lg-6">{input}</div></div>',
                                    ]) ?>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-12">
                                <div class="c-btn">
                                    <input type="submit" value="Send" class ="cin">
                                </div>
                            </div>    
                        </div>
                    </div>
                <?php $form->end(); ?>
            </div>
        </div>
    </div>
</section>
<script>
    $(document).ready(

        $("#contact-form").submit(function (e) {

            e.preventDefault();
            e.stopImmediatePropagation();
            $('#contactus-name').css('border-bottom', '');
            $('#contactus-email').css('border-bottom', '');
            $('#contactus-phone').css('border-bottom', '');
            $('#contactus-message').css('border-bottom', '');
            $('#contactus-verifycode').css('border-bottom', '');
            var url = "<?php echo Url::base(true).'/site/contact'?>";
            $.ajax({
                beforeSend: function(){$(".overlay").show();},
                url: url,
                type: 'post',
                data: $("#contact-form").serialize(),
                dataType: "json",
                complete: function(){$(".overlay").hide();},
                success: function(data) {
                    if (data.success) {
                        $('#validationError').css('color', 'green');
                        $('#validationError').html(data.success);
                        $("#contact-form").trigger('reset');
                        $('#contactus-verifycode-image').trigger('click');
                    } else {
                        var errorText = '';
                        $.each(data, function (key, value) {
                            errorText = errorText + ' ' + value;
                            $('#' + key).css('border-bottom', '1px solid red');
                        })
                        $('#validationError').css('color', '');
                        $('#validationError').css('color', 'red');
                        $('#validationError').html(errorText);
                        $('#contactus-verifycode-image').trigger('click');
                    }
                }
            });
            return false;
        }),
    );
</script>
