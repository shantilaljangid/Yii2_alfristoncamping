<?php
namespace backend\controllers;

use Yii;
use common\models\GlampingProperty;
use common\models\GlampingPropertySearch;
use common\models\GlampingPropertyImages;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\filters\VerbFilter;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use common\models\User;

class GlampingPropertyController extends Controller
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
        $searchModel = new GlampingPropertySearch();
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
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionCreate()
    {
        $model = new GlampingProperty();
        if ($model->load(Yii::$app->request->post())) {

            $thumbnailFile = UploadedFile::getInstance($model, 'thumbnail_image');
            $bannerFile = UploadedFile::getInstance($model, 'banner_image');
            $hostFile = UploadedFile::getInstance($model, 'host_image');

            $model->thumbnail_image = $thumbnailFile;
            $model->banner_image = $bannerFile;
            $model->host_image = $hostFile;

            if ($model->validate()) {
                if ($thumbnailFile) {
                    $thumbnailName = preg_replace('/\s+/', '-', $thumbnailFile->baseName) . '_' . time() . '.' . $thumbnailFile->extension;
                    $thumbnailFile->saveAs(Yii::getAlias('@backend/web/uploads/glamping_property/') . $thumbnailName);
                    $model->thumbnail_image = $thumbnailName;
                }

                if ($bannerFile) {
                    $bannerName = preg_replace('/\s+/', '-', $bannerFile->baseName) . '_' . time() . '.' . $bannerFile->extension;
                    $bannerFile->saveAs(Yii::getAlias('@backend/web/uploads/glamping_property/') . $bannerName);
                    $model->banner_image = $bannerName;
                }

                if ($hostFile) {
                    $hostName = preg_replace('/\s+/', '-', $hostFile->baseName) . '_' . time() . '.' . $hostFile->extension;
                    $hostFile->saveAs(Yii::getAlias('@backend/web/uploads/glamping_property/') . $hostName);
                    $model->host_image = $hostName;
                }
            
                $model->save(false);
                Yii::$app->session->setFlash('success', 'Glamping Property created successfully.');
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
        // Old images
        $oldThumbnail = $model->thumbnail_image;
        $oldBanner = $model->banner_image;
        $oldHost = $model->host_image;

        if ($model->load(Yii::$app->request->post())) {
            $thumbnailFile = UploadedFile::getInstance($model, 'thumbnail_image');
            $bannerFile = UploadedFile::getInstance($model, 'banner_image');
            $hostFile = UploadedFile::getInstance($model, 'host_image');

            $model->thumbnail_image = $thumbnailFile ?: $oldThumbnail;
            $model->banner_image = $bannerFile ?: $oldBanner;
            $model->host_image = $hostFile ?: $oldHost;

            if ($model->validate()) {
                if ($thumbnailFile) {
                    $thumbnailName = preg_replace('/\s+/', '-', $thumbnailFile->baseName) . '_' . time() . '.' . $thumbnailFile->extension;
                    $thumbnailFile->saveAs(Yii::getAlias('@backend/web/uploads/glamping_property/') . $thumbnailName);
                    $model->thumbnail_image = $thumbnailName;
                } else {
                    $model->thumbnail_image = $oldThumbnail;
                }

                if ($bannerFile) {
                    $bannerName = preg_replace('/\s+/', '-', $bannerFile->baseName) . '_' . time() . '.' . $bannerFile->extension;
                    $bannerFile->saveAs(Yii::getAlias('@backend/web/uploads/glamping_property/') . $bannerName);
                    $model->banner_image = $bannerName;
                } else {
                    $model->banner_image = $oldBanner;
                }

                if ($hostFile) {
                    $hostName = preg_replace('/\s+/', '-', $hostFile->baseName) . '_' . time() . '.' . $hostFile->extension;
                    $hostFile->saveAs(Yii::getAlias('@backend/web/uploads/glamping_property/') . $hostName);
                    $model->host_image = $hostName;
                } else {
                    $model->host_image = $oldHost;
                }

                $model->save(false);
                Yii::$app->session->setFlash('success', 'Glamping Property updated successfully.');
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
        Yii::$app->session->setFlash('success', 'Glamping Property deleted successfully.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = GlampingProperty::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Page not found.');
    }
}