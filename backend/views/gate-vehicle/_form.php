<?php

use common\models\GateVehicle;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\GateVehicle $model */
?>

<div class="newsletter-form">

    <?php $form = ActiveForm::begin(['id' => 'gate-vehicle-form', 'options' => ['class' => 'form-blog']]); ?>

    <h2 class="gv-section">
        Vehicle details
        <?php if (!$model->isNewRecord && $model->updated_at): ?>
            <small class="gv-updated">Last updated: <?= date('d M Y, H:i', strtotime($model->updated_at)) ?></small>
        <?php endif; ?>
    </h2>

    <?= $form->field($model, 'plate')
        ->textInput(['class' => 'form-control gv-plate-input', 'placeholder' => 'AB12 XYZ', 'maxlength' => 10, 'autofocus' => $model->isNewRecord])
        ->label('Vehicle registration number')
        ->hint('Spaces and small letters are fine. They are tidied up when you save.') ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'name')
                ->textInput(['placeholder' => 'e.g. John Smith (warden)', 'maxlength' => 64])
                ->label('Driver or vehicle name') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'category')
                ->dropDownList(GateVehicle::CATEGORIES, ['prompt' => 'Select a type'])
                ->label('Vehicle type') ?>
        </div>
    </div>

    <h2 class="gv-section">Access period</h2>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'valid_from')->input('date')
                ->label('Valid from')->hint('Empty means no start date.') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'valid_to')->input('date')
                ->label('Valid until')->hint('Empty means no end date.') ?>
        </div>
    </div>

    <?= $form->field($model, 'active', ['options' => ['class' => 'form-group gv-switch']])
        ->checkbox(['label' => 'Gate access', 'uncheck' => 0])
        ->hint('Switch off to stop access without deleting the vehicle.') ?>

    <div id="gv-emergency-warning" class="gv-warning" role="alert" hidden>
        This is an emergency services vehicle. Switching it off may delay access to the site.
    </div>

    <?php
    $this->registerJs(<<<'JS'
    (function () {
        var type = document.getElementById('gatevehicle-category');
        var active = document.getElementById('gatevehicle-active');
        var warning = document.getElementById('gv-emergency-warning');

        function check() {
            warning.hidden = !(type.value === 'emergency' && !active.checked);
        }

        type.addEventListener('change', check);
        active.addEventListener('change', check);
        check();
    })();
    JS
    );
    ?>

    <?= $form->field($model, 'notes')
        ->textarea(['rows' => 2, 'maxlength' => 255, 'placeholder' => 'Optional, e.g. contact number or purpose of visit'])
        ->label('Notes') ?>

    <div class="gv-actions">
        <?= Html::a('Cancel', ['index'], ['class' => 'btn gv-cancel']) ?>
        <?= Html::submitButton($model->isNewRecord ? 'Add vehicle' : 'Save changes', ['class' => 'btn gv-save']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?php
$this->registerJs(<<<'JS'
$('#gate-vehicle-form').on('beforeSubmit', function () {
    var btn = $(this).find('.gv-save');
    if (btn.prop('disabled')) {
        return false;
    }
    btn.prop('disabled', true).text('Saving...');
    return true;
});
JS
);
?>

<style>
    #gate-vehicle-form .gv-section {
        color: #fff; font-size: 17px; font-weight: 700; margin: 18px 0 12px;
        padding-bottom: 6px; border-bottom: 1px solid rgba(255, 255, 255, .3);
    }
    #gate-vehicle-form label { color: #fff; }
    #gate-vehicle-form .hint-block { color: #f2f9ff !important; font-size: 13px; margin-top: 4px; }
    #gate-vehicle-form .gv-plate-input {
        max-width: 260px; background: #ffd700 !important; color: #000 !important;
        font-size: 22px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; text-align: center;
    }
    #gate-vehicle-form .gv-plate-input::placeholder { color: rgba(0, 0, 0, .4); }

    #gate-vehicle-form .gv-switch label { display: inline-flex; align-items: center; gap: 10px; cursor: pointer; }
    #gate-vehicle-form .gv-switch input[type="checkbox"] {
        appearance: none; -webkit-appearance: none; position: relative; flex: 0 0 auto;
        width: 46px !important; height: 24px !important; margin: 0 !important;
        border: 0; border-radius: 12px; background: #adb5bd; cursor: pointer;
    }
    #gate-vehicle-form .gv-switch input[type="checkbox"]::after {
        content: ""; position: absolute; top: 3px; left: 3px; width: 18px; height: 18px;
        border-radius: 50%; background: #fff; transition: left .2s;
    }
    #gate-vehicle-form .gv-switch input[type="checkbox"]:checked { background: #198754; }
    #gate-vehicle-form .gv-switch input[type="checkbox"]:checked::after { left: 25px; }
    #gate-vehicle-form .gv-switch input[type="checkbox"]:focus-visible { outline: 2px solid #fff; outline-offset: 2px; }

    #gate-vehicle-form .gv-actions { display: flex; justify-content: space-between; gap: 12px; margin-top: 22px; }
    #gate-vehicle-form .gv-actions .btn { min-width: 150px; padding: 11px 20px; font-weight: 700; border-radius: 6px; }
    #gate-vehicle-form .gv-cancel { background: transparent; color: #fff; border: 1px solid #fff; }
    #gate-vehicle-form .gv-cancel:hover { background: #fff; color: #000; }
    #gate-vehicle-form .gv-save { background: #ffd700; color: #000; border: 1px solid #ffd700; }
    #gate-vehicle-form .gv-save:hover { background: #e6c200; }



    .create-form-block { max-width: 680px !important; margin: 0 auto !important; }
    .create-form-block .blue-title { padding: 14px 20px !important; }
    .create-form-block .blue-title h1 { font-size: 22px !important; margin: 0 !important; }
    .create-form-block .newsletter-form,
    #gate-vehicle-form { padding-top: 8px !important; padding-bottom: 12px !important; }

    #gate-vehicle-form .gv-section { margin: 8px 0; font-size: 15px; }
    #gate-vehicle-form .form-group { margin-bottom: 10px !important; }
    #gate-vehicle-form input.form-control,
    #gate-vehicle-form select.form-control { height: 38px !important; }
    #gate-vehicle-form textarea.form-control { height: 54px !important; border-radius: 0; }
    #gate-vehicle-form .gv-plate-input { font-size: 18px; max-width: 220px; }
    #gate-vehicle-form .hint-block { margin-top: 2px; font-size: 12px; }
    #gate-vehicle-form .gv-actions { margin-top: 12px; }
    #gate-vehicle-form .gv-actions .btn { min-width: 130px; padding: 8px 18px; }

    #gate-vehicle-form .gv-warning {
        background: #fff3cd; color: #7a5a00; border: 1px solid #ffe69c;
        border-radius: 6px; padding: 8px 10px; font-size: 13px; margin-bottom: 10px;
    }

    #gate-vehicle-form .gv-updated { float: right; color: #f2f9ff; font-size: 12px; font-weight: 400; line-height: 1.8; }

    @supports selector(:has(*)) {
        #gate-vehicle-form .gv-switch label::after { content: ": Off"; margin-left: -8px; }
        #gate-vehicle-form .gv-switch label:has(input:checked)::after { content: ": On"; }
    }


</style>