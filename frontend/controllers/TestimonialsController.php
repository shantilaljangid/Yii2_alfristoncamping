<?php

namespace frontend\controllers;

use common\models\Testimonials;
use common\models\TestimonialsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use common\models\Bookings;
use yii\base\ErrorException;
use common\models\Packages;
use yii;
use yii\base\InvalidArgumentException;
use yii\web\BadRequestHttpException;
use yii\filters\AccessControl;
use yii\web\UploadedFile;

/**
 * TestimonialsController implements the CRUD actions for Testimonials model.
 */
class TestimonialsController extends Controller
{
     /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'signup'],
                'rules' => [
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    
    /**
     * Finds the Payments model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Payments the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Testimonials::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
    
    public function actionAllreview()
	{
	
		
		$testimonials =  Testimonials::find()->where('status = 1')->orderBy('id desc')->All();
		
		return $this->render('allreview', [
            'model' => $testimonials,
        ]);
		
	
	}
	 public function actionCreatereview()
	{
	
		$model = new Testimonials();
		
		///print_r($testimonials);
		//exit();
		$user_image='';
		
		if ($this->request->isPost && isset($_FILES['Testimonials']['name']['user_image'])) 
		{	$model->user_image = UploadedFile::getInstance($model, 'user_image');
			$user_image = $model->upload();
			/// $_POST['Testimonials']['user_image'] = $user_image;
        }  
		$camping_image='';
		
		if ($this->request->isPost && isset($_FILES['Testimonials']['name']['camping_image'])) 
		{	$model->camping_image = UploadedFile::getInstance($model, 'camping_image');
			$camping_image = $model->uploadcampingimg();
			//$_POST['Testimonials']['camping_image'] = $camping_image;
        }
		
		if ($this->request->isPost) {
		
           if ($model->load($this->request->post())) 
			{
				//  echo $user_image . $camping_image;
                Yii::info($user_image . ' ' . $camping_image, 'testimonials');
				
				//$model->attributes = $_POST['Testimonials'];
				//
				$model->user_image = $user_image;
				$model->camping_image = $camping_image;
				
				
				// $model->save();
                if ($model->save()) {
                    Yii::$app->session->setFlash(
                        'success',
                        'Thank you for reviewing us. Your review will be published after admin approval.'
                    );

                    return $this->refresh();
                } else {
                    print_r($model->errors);
                    exit;
                }
				
                // Yii::$app->session->setFlash('success', 'Thank you for reviewing us. Your review will be published after admin approval.');
            }
        }
		
		
		return $this->render('createreview', [
            'model' => $model,
        ]);
		
	
	}
	
	
}
