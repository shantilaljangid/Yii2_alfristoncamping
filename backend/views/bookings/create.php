<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Bookings $model */

$this->title = Yii::t('app', 'Create Bookings');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Bookings'), 'url' => ['bookings-verified']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="form-layout">

<div class="container">

<div class="create-form-block">
<div class="blue-title">
    <h1><?= Html::encode($this->title) ?></h1>
 </div>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
</div>
</div>



<?php 
$script = <<< JS
$(document).ready(function(){	 
	$('#bookings-is_d_of_e').val('0');
	$('#bookings-is_adult').val('1');
}); 
JS;
$this->registerJs($script);
?>
