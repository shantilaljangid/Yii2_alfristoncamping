<?php

namespace backend\controllers;

use Yii;
use common\models\GlampingPropertyGallery;
use common\models\GlampingPropertyGallerySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\User;

class GlampingPropertyGalleryController extends Controller  
{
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

    public function actionIndex()
    {
        
        $searchModel = new GlampingPropertyGallerySearch();
        $dataProvider = $searchModel->search(
            Yii::$app->request->queryParams
        );

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    
    public function actionCreate()
    {
        $model = new GlampingPropertyGallery();
        if ($model->load(Yii::$app->request->post())) {

            $uploadedFile = UploadedFile::getInstance($model, 'image');
            $model->image = $uploadedFile;

            if ($model->validate()) {
                if ($uploadedFile) {
                    $fileName = preg_replace('/\s+/', '-', $uploadedFile->baseName) . '_' . time() . '.' . $uploadedFile->extension;
                    $uploadPath = Yii::getAlias('@backend/web/uploads/glamping_property_gallery/');
                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0777, true);
                    }
                    $uploadedFile->saveAs($uploadPath . $fileName);
                    $model->image = $fileName;
                }

                $model->save(false);
                Yii::$app->session->setFlash('success', 'Glamping property gallery created successfully.');
                return $this->redirect([
                    'view',
                    'id' => $model->id
                ]);
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        // Old image
        $oldImage = $model->image;

        if ($model->load(Yii::$app->request->post())) {
            $uploadedFile = UploadedFile::getInstance($model, 'image');
        
            $model->image = $uploadedFile ?: $oldImage;

            if ($model->validate()) {
                if ($uploadedFile) {
                    $fileName = preg_replace('/\s+/', '-', $uploadedFile->baseName) . '_' . time() . '.' . $uploadedFile->extension;
                    $uploadPath = Yii::getAlias('@backend/web/uploads/glamping_property_gallery/');
                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0777, true);
                    }
                    $uploadedFile->saveAs($uploadPath . $fileName);
                    $model->image = $fileName;
                } else {
                    $model->image = $oldImage;
                }

                $model->save(false);
                Yii::$app->session->setFlash('success', 'Glamping property gallery updated successfully.');
                return $this->redirect([
                    'view',
                    'id' => $model->id,
                ]);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Glamping property gallery deleted successfully.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = GlampingPropertyGallery::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Page not found.');
    }
}