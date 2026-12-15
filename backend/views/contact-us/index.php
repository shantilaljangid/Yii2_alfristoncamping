<?php

use common\models\ContactUs;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

$this->registerCssFile("@web/css/bookings-verified.css");

/** @var yii\web\View $this */
/** @var common\models\ContactUsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Manage Contacts');
$this->params['breadcrumbs'][] = $this->title;
$this->registerJs("
    $(document).on('click', '.ajax-delete', function(e) {
        e.preventDefault();
        if (!confirm('Are you sure you want to delete this user?')) {
            return;
        }
        var url = $(this).data('url');
        var row = $(this).closest('tr');
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _csrf: yii.getCsrfToken()
            },
            success: function() {
                row.fadeOut(300, function() {
                    $(this).remove();
                });
            },
            error: function(xhr) {
                alert('Delete failed: ' + xhr.status);
            }
        });
    });
");
$this->registerJs("
    $('#bulk-delete-btn').click(function() {
        var keys = $('#contact-grid-view').yiiGridView('getSelectedRows');
        if (keys.length === 0) {
            alert('Please select at least one record.');
            return;
        }
        if (!confirm('Are you sure you want to delete selected records?')) {
            return;
        }
        var url = $(this).data('url'); 
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                ids: keys,
                _csrf: yii.getCsrfToken()
            },
            success: function() {
                keys.forEach(function(id) {
                    $('tr[data-key=\"' + id + '\"]').fadeOut(300, function() {
                        $(this).remove();
                    });
                });
            },
            error: function(xhr) {
                alert('Error: ' + xhr.status);
            }
        });
    });
");
?>
<?php if (Yii::$app->session->hasFlash('flashMsg')){ ?>
    <div class="alert alert-success">
        <!-- flash message -->		
         <?php echo Yii::$app->session->getFlash('flashMsg'); ?>
    </div>
<?php } ?>
<div class="inner-content contact-us-index">

	<div class="title-main">
		<div class="container">
			 <div class="sub-section">
				<h1><?= Html::encode($this->title) ?></h1>
				<div class="create-btn">
					 <?= Html::a(Yii::t('app', 'Email Login'), 'https://webmail.alfristoncamping.com/', ['class' => 'btn btn-success align-button custom-btn','target' => "_blank"]) ?>
				</div>
			 </div>	
			 
		</div>
	</div>

	<div class="container-outer">
		<div class="container">
			<?php // echo $this->render('_search', ['model' => $searchModel]); 
            echo Html::button('Delete Selected', [
                'class' => 'btn btn-danger',
                'id' => 'bulk-delete-btn',
                'data-url' => Url::to(['/contact-us/bulk-delete']),
            ]);
            ?>
			<?= GridView::widget([
			    'id' => 'contact-grid-view',
				'dataProvider' => $dataProvider,
				'filterModel' => $searchModel,
				'columns' => [
				    ['class' => 'yii\grid\CheckboxColumn'],
				   // 'id',
				    [
						'attribute' => 'id',
						'contentOptions' => ['class' => 'narrow-column'],
						'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
					],
					[
						'attribute' => 'name',
						'contentOptions' => ['class' => 'narrow-column'],
						'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
					],
					[
						'attribute' => 'email',
						'contentOptions' => ['class' => 'narrow-column'],
						'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
					],

					[
						'attribute' => 'message',
						'contentOptions' => ['class' => 'wide-column'],
						'format' => 'raw',
						'headerOptions' => ['class' => 'header-narrow contact-message', 'style' => 'text-align:center; white-space: normal;'],
					],
					[
						'attribute' => 'ip',
						'contentOptions' => ['class' => 'narrow-column'],
						'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
					],
					
					[
						'attribute' => 'create_at',
						'label' => Yii::t('app', 'Created<br>At'),
						'encodeLabel' => false,
						'contentOptions' => ['class' => 'narrow-column'],
						'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
					],
					[
						'attribute' => 'reply_count',
						'contentOptions' => ['class' => 'narrow-column'],
						'headerOptions' => ['class' => 'header-narrow', 'style' => 'text-align:center; white-space: normal;'],
					],	
					[
						'class' => 'yii\grid\ActionColumn',
						'header' => 'Actions',
						'headerOptions' => ['class' => 'header-narrow action', 'style' => 'text-align:center; white-space: normal;'],
						'contentOptions' => ['class' => 'actions-btns'],
						'template' => '{reply} {view} {update} {delete}',
						'buttons' => [
							'reply' => function($url, $model, $key) {                        
								$mailtoUrl = Url::to(['contact-us/send-contact-reply', 'id' => $model->id]);
								return Html::a('Reply', $mailtoUrl, ['target' => '','class'=>'reply-icon','title'=>'Send Reply']);
							},
							'view' => function($url, $model, $key) {                        
								$mailtoUrl = Url::to(['contact-us/view', 'id' => $model->id]);
								return Html::a('View', $mailtoUrl, ['target' => '','class'=>'view-icon','title'=>'View']);
							},
							'update' => function($url, $model, $key) {                        
								$mailtoUrl = Url::to(['contact-us/update', 'id' => $model->id]);
								return Html::a('Update', $mailtoUrl, ['target' => '','class'=>'update-icon','title'=>'Update']);
							},
							'delete' => function($url, $model, $key) {
                                return Html::a('Delete', 'javascript:void(0);', [
                                    'class' => 'delete-icon ajax-delete',
                                    'data-url' => $url,
                                    'title' => 'Delete',
                                ]);
                            }
						],
					],
				],
			]); ?>

		</div>
	</div>
</div>
