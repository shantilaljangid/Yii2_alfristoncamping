<?php

namespace backend\controllers;

use Yii;
use common\models\PhotoGallery;
use common\models\PhotoGallerySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\User;

class PhotoGalleryController extends Controller  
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
        
        $searchModel = new PhotoGallerySearch();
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

    // public function actionCreate()
    // {
    //     $model = new PhotoGallery();
    //     if ($model->load(Yii::$app->request->post())) {
    //         $image = UploadedFile::getInstance($model, 'image');
    //         if ($image) {
    //             $fileName = preg_replace('/\s+/', '-', $image->baseName) . '_' . time() . '.' . $image->extension;
    //             $model->image = $fileName;
    //         }

    //         if ($model->validate()) {
    //             if ($image) {
    //                 $image->saveAs('uploads/photo_gallery/' . $fileName);
    //             }
    //             $model->save(false);
    //             return $this->redirect([
    //                 'view',
    //                 'id' => $model->id
    //             ]);
    //         }
    //     }

    //     return $this->render('create', [
    //         'model' => $model,
    //     ]);
    // }

    public function actionCreate()
    {
        $model = new PhotoGallery();
        if ($model->load(Yii::$app->request->post())) {
            $uploadedFile = UploadedFile::getInstance($model, 'image');
            // Assign UploadedFile object for validation
            $model->image = $uploadedFile;
            if ($model->validate()) {
                if ($uploadedFile) {
                    $fileName = preg_replace('/\s+/', '-', $uploadedFile->baseName). '_' . time(). '.' . $uploadedFile->extension;
                    $uploadPath = Yii::getAlias('@backend/web/uploads/photo_gallery/');
                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0777, true);
                    }
                    $uploadedFile->saveAs($uploadPath . $fileName);
                    // Store filename in database
                    $model->image = $fileName;
                }
                $model->save(false);
                return $this->redirect([
                    'view',
                    'id' => $model->id
                ]);
            } else {
                print_r($model->errors);
                exit;
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }


    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $oldImage = $model->image;
        if ($model->load(Yii::$app->request->post())) {
            $image = UploadedFile::getInstance($model, 'image');
            if ($image) {
                $fileName = preg_replace('/\s+/', '-', $image->baseName) . '_' . time() . '.' . $image->extension;
                $model->image = $fileName;
            } else {
                $model->image = $oldImage;
            }

            if ($model->validate()) {
                if ($image) {
                    $image->saveAs('uploads/photo_gallery/' . $fileName);
                }
                $model->save(false);

                return $this->redirect([
                    'view',
                    'id' => $model->id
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

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = PhotoGallery::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Page not found.');
    }
}