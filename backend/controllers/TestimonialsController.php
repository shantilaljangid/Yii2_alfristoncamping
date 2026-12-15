<?php

namespace backend\controllers;

use common\models\Testimonials;
use common\models\TestimonialsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii;
use yii\filters\AccessControl;
use common\models\User;
 

/**
 * Testimonials implements the CRUD actions for Testimonials model.
 */
class TestimonialsController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        
         return [
            'access' => [
                'class' => AccessControl::class,              
                'rules' => [
                    [  
                      
                        'allow' => true,
                        'roles' => ['@'],
						'matchCallback' => function ($rule, $action) {
						    if(User::isUserAdmin(Yii::$app->user->identity->username))
							   return true;
						   else
							   return $this->redirect(Yii::$app->params['siteUrl']);
					   }
                    ],
                   
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all Testimonials models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new TestimonialsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Testimonials model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Testimonials model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
		
        $model = new Testimonials();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Testimonials model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    // public function actionUpdate($id)
    // {
    //     $model = $this->findModel($id);

    //     if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
    //         return $this->redirect(['view', 'id' => $model->id]);
    //     }

    //     return $this->render('update', [
    //         'model' => $model,
    //     ]);
    // }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->scenario = 'update';

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Testimonials model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Testimonials model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Testimonials the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Testimonials::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
	
	public function actionChangeStatus($id) {        
     
		$model = $this->findModel($id);
        if($model->status== 0){
            $post = Yii::$app->db->createCommand('UPDATE testimonials SET status = 1 WHERE id='.$id)->queryOne();
			Yii::$app->session->setFlash('flashMsg', 'Testimonial #'.$id.' status has been updated successfully as Approved.');
        } else {
           $post = Yii::$app->db->createCommand('UPDATE testimonials SET status = 0 WHERE id='.$id)->queryOne();
		   Yii::$app->session->setFlash('flashMsg', 'Testimonial #'.$id.' status has been updated successfully as Pending.');
        }
		
		
        return $this->redirect(['index']);
    }
	
	 public function actionChangeFeatured($id) {        
     
		$model = $this->findModel($id);
        if($model->featured== 0){
            $post = Yii::$app->db->createCommand('UPDATE testimonials SET featured = 1 WHERE id='.$id)->queryOne();
			Yii::$app->session->setFlash('flashMsg', 'Testimonial #'.$id.' has been updated successfully as Featured.');
        } else {
           $post = Yii::$app->db->createCommand('UPDATE testimonials SET featured = 0 WHERE id='.$id)->queryOne();
		   Yii::$app->session->setFlash('flashMsg', 'Testimonial #'.$id.' has been updated successfully as Unfeatured.');
        }
		
		
        return $this->redirect(['index']);
    }
	 public function actionFeaturedPosition($id) {        
     
		$model = $this->findModel($id);
		
		
		
        if($this->request->post('position') !='')
		{
			$position = $this->request->post('position');
            $post = Yii::$app->db->createCommand('UPDATE testimonials SET featured_position = '.$position.' WHERE id='.$id)->queryOne();
			Yii::$app->session->setFlash('flashMsg', 'Testimonial #'.$id.' position has been updated successfully .');
        }
		
		
        return $this->redirect(['index']);
    }
}
