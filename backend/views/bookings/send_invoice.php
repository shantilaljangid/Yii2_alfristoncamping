<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$this->registerCssFile("@web/css/send-invoice__form.css");
?>
<div class="container">
            <div class="send-invoice">
                <div class="send-invoice-form">
                    <h1>Send Booking Invoice</h1>
                    <div class="send-form">
                        <?php $form = ActiveForm::begin([
								'id' => 'booking-form' ,
								'validateOnBlur'=>false,
								'enableAjaxValidation'=>false,
								'validateOnChange'=>false,
								'enableClientValidation' => false 
						]); ?>
                        <div class="form-group">
                            <?= $form->field($model, 'booking_person_email')->textInput(['placeholder' => 'Email Address','readonly'=> true])->label('To') ?>
                        </div>
						
                        
                        <?php

                        if($model->is_d_of_e == 1) { 
                            $dOfE = $bookingPriceModel->d_of_e;
                            $total = (($model->number_of_adults) * ($dOfE)) + (($model->number_of_under_15) * ($dOfE)) + (($model->number_of_under_5) + ($model->number_of_under_5) * ($dOfE));
							
							$number_of_adults = $model->number_of_adults;
							
							$number_of_adults_val = $model->number_of_adults.' * '.$dOfE .'= £'.number_format((float)($model->number_of_adults) * ($dOfE), 2, '.', '');
							
							$number_of_under_15_val = $model->number_of_under_15.' * '.$dOfE. '= £'.number_format((float)($model->number_of_under_15) * ($dOfE  ), 2, '.', '');
							
							$number_of_under_5_val = $model->number_of_under_5.' * '.$dOfE.' = £'.number_format((float)($model->number_of_under_5) * ($dOfE), 2, '.', '');
							
							
							
							
                        ?>
                            <div class="form-group">
                                <?php if(isset($model->number_of_adults)){}else{$model->number_of_adults=0;}?>
								
								<?= $form->field($model, 'number_of_adults')->textInput(['placeholder' => 'number_of_adults','readonly'=> true, 'value'=>$number_of_adults_val])->label('Adults('.$number_of_adults.')') ?>
								
                            </div>
                            
                            <div class="form-group">
                                <?php if(isset($model->number_of_under_15)){}else{$model->number_of_under_15=0;}?>
								
								<?= $form->field($model, 'number_of_under_15')->textInput(['placeholder' => 'number_of_under_15','readonly'=> true, 'value'=>$number_of_under_15_val])->label('Under 15('.$model->number_of_under_15.')') ?>						
								
                                
                            </div>
							
                          
                            <div class="form-group">
                                <?php if(isset($model->number_of_under_5)){}else{$model->number_of_under_5=0;}?>
								
								<?= $form->field($model, 'number_of_under_5')->textInput(['placeholder' => 'number_of_under_5','readonly'=> true, 'value'=>$number_of_under_5_val])->label('Under 5('.$model->number_of_under_5.')') ?>							
								
                               
                            </div>
                        
                        <?php 
                           
                        } else { 
                            $adult = $bookingPriceModel->adults;
                            $u15 = $bookingPriceModel->u15;
                            $u5 = $bookingPriceModel->u5;
                            $dogs = $bookingPriceModel->dogs;
                        
						$number_of_adults_val = $model->number_of_adults.' * '.$adult .'= £'.number_format((float)($model->number_of_adults) * ($adult), 2, '.', '');
							
						$number_of_under_15_val = $model->number_of_under_15.' * '.$u15. '= £'.number_format((float)($model->number_of_under_15) * ($u15), 2, '.', '');
						
						$number_of_under_5_val = $model->number_of_under_5.' * '.$u5.' = £'.number_format((float)($model->number_of_under_5) * ($u5), 2, '.', '');
						
						$no_of_dogs_val = $model->no_of_dogs .' * '.$dogs.' = £'.number_format((float)($model->no_of_dogs) * ($dogs), 2, '.', '');						
                        ?>
                        
                       <div class="form-group">
					   
                        <?php if(isset($model->number_of_adults)){}else{$model->number_of_adults=0;}?>
						
						 <?= $form->field($model, 'number_of_adults')->textInput(['placeholder' => 'number_of_adults','readonly'=> true, 'value'=>$number_of_adults_val])->label('Adults('.$model->number_of_adults.')') ?>	
						 
						</div>
                        
                        <div class="form-group">
                            <?php if(isset($model->number_of_under_15)){}else{$model->number_of_under_15=0;}?>
							
							<?= $form->field($model, 'number_of_under_15')->textInput(['placeholder' => 'number_of_under_15','readonly'=> true, 'value'=>$number_of_under_15_val])->label('Under 15('.$model->number_of_under_15.')') ?>							
                            
                        </div>
                        
                        <div class="form-group">
                            <?php if(isset($model->number_of_under_5)){}else{$model->number_of_under_5=0;}?>
							
							<?= $form->field($model, 'number_of_under_5')->textInput(['placeholder' => 'number_of_under_5','readonly'=> true, 'value'=>$number_of_under_5_val])->label('Under 5('.$model->number_of_under_5.')') ?>							
							
                        </div>
                        
                         <div class="form-group">
                            <?php if(isset($model->no_of_dogs )){}else{$model->no_of_dogs =0;}?>
							
							<?= $form->field($model, 'no_of_dogs')->textInput(['placeholder' => 'no_of_dogs','readonly'=> true, 'value'=>$no_of_dogs_val])->label('Dogs('.$model->no_of_dogs.')') ?>	
							
                        </div>
                       
                        <?php 
                            $total = ($model->number_of_adults * $adult) + ($model->number_of_under_15 * $u15) + ($model->number_of_under_5 * $u5) + ($model->no_of_dogs * $dogs); 
                         }
                           
                            $finalTot = $total * $totalDay;
                            $res = $totalDay .'*'.$total;
                            
                            
                            if($model->is_d_of_e == 1) {
                                $vat = $bookingPriceModel->tax; 
                                $res = $totalDay .'*'.$total .'+'.($finalTot*$vat/100) .'(VAT)';
                                $finalTot = $finalTot + ($finalTot * $vat/100);
                            }
                            
							
							
                            if($model->payment_status != "pay on site") 
							{
								
                                $deposit =  $model->getPayment($model->id);
								$deposit =str_replace('paid ','',$deposit);
							
                               // if(isset($deposit) && !is_string($deposit)) {
                                if(isset($deposit)) {
									
                                    $finalTot =  $finalTot - (float)$deposit;
                                    $res = $totalDay .'*'.$total.'-'.$deposit;
                                } else {
									
                                    $deposit = 0.00;
                                }
                                
                            
                        ?>
                        
                        <div class="form-group">
							
							<?= $form->field($model, 'payment_status')->textInput(['placeholder' => 'payment_status','readonly'=> true, 'value'=>"£".$deposit])->label('Deposit') ?>	
							
						
							
                        </div>
                        <?php } 
						
						?>
                        
                        <div class="form-group">
						
							<?= $form->field($model, 'total')->textInput(['placeholder' => 'total', 'value'=> $res.'= £'.number_format((float)$finalTot, 2, '.', '')])->label('Total(For '.$totalDay.' Days)') ?>	
							
                          
							
                        </div>
                       
                        <div class="form-group addition">
						
							<?= $form->field($model, 'note')->textInput(['placeholder' => 'Additional Note' ])->label('Additional Note') ?>
							
                        </div>
                        
                        <div class="buttons">
                            <?= Html::submitButton(Yii::t('app', 'Send Booking Invoice'), ['class' => 'btn btn-success']) ?>
                        </div>

                        <?php ActiveForm::end(); ?>

                    </div>
                </div>
            </div>

</div>

<?php 
$script = <<< JS
$(document).ready(function(){	 
	$('.form-group').removeClass('required');
	
}); 
JS;
$this->registerJs($script);
?>