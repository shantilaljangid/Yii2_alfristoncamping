<?php

namespace backend\controllers;

use common\models\Products;
use common\models\ProductsSearch;
use yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use yii\filters\AccessControl;
use common\models\User;

/**
 * Products implements the CRUD actions for Products model.
 */
class ProductsController extends Controller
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
                        //'actions' => ['payments','index','view','create','update','delete'],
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
     * Lists all Products models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new ProductsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Products model.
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
     * Creates a new Products model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
		
        $model = new Products();
		$product_image='';
		
		if ($this->request->isPost && isset($_FILES['Products']['name']['product_image'])) 
		{	
			//if ($this->request->isPost) {
		
			$model->product_image = UploadedFile::getInstance($model, 'product_image');
			$product_image = $model->upload();
            /* if ($model->upload()) {
                // file is uploaded successfully
               
            } */
        }  
		
	
	
        if ($this->request->isPost) {
			
            if ($model->load($this->request->post()) ) {
				$model->product_image = $product_image;
				$model->save();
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
     * Updates an existing Products model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
		
        $model = $this->findModel($id);
		
		
		
		if ($this->request->isPost && isset($_FILES['Products']['name']['product_image'])) 
		{	
			
		echo $_FILES['Products']['name']['product_image'].'test';
				if($_FILES['Products']['name']['product_image']!='')
				{	
					$model->product_image = UploadedFile::getInstance($model, 'product_image');
					$product_image = $model->upload();
				}
				else
				{
					$product_image = $model->product_image;
				}	
        }  
			
	
	
       // if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
        if ($this->request->isPost) {
			
			 if ($model->load($this->request->post()) ) {				
				$model->product_image = $product_image;
				$model->save();
			 }	
				
            return  $this->render('update', [
						'model' => $model,
					]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Products model.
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
     * Finds the Products model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Products the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Products::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
