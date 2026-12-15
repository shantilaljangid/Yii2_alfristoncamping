<?php

namespace backend\controllers;

use Yii;
use common\models\GlampingListingPage;
use common\models\GlampingListingPageSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\filters\VerbFilter;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use common\models\User;


class GlampingListingPageController  extends Controller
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
        $searchModel = new GlampingListingPageSearch();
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
        $model = new GlampingListingPage();
        if ($model->load(Yii::$app->request->post())) {

            $activitiesFile = UploadedFile::getInstance($model, 'activities_image');
            $outdoorsFile = UploadedFile::getInstance($model, 'outdoors_image');
            $localAreaFile = UploadedFile::getInstance($model, 'local_area_image');

            $model->activities_image = $activitiesFile;
            $model->outdoors_image = $outdoorsFile;
            $model->local_area_image = $localAreaFile;

            if ($model->validate()) {
                if ($activitiesFile) {
                    $activitiesName = preg_replace('/\s+/', '-', $activitiesFile->baseName) . '_' . time() . '.' . $activitiesFile->extension;
                    $activitiesFile->saveAs(Yii::getAlias('@backend/web/uploads/glamping_listing_page/') . $activitiesName);
                    $model->activities_image = $activitiesName;
                }

                if ($outdoorsFile) {
                    $outdoorsName = preg_replace('/\s+/', '-', $outdoorsFile->baseName) . '_' . time() . '.' . $outdoorsFile->extension;
                    $outdoorsFile->saveAs(Yii::getAlias('@backend/web/uploads/glamping_listing_page/') . $outdoorsName);
                    $model->outdoors_image = $outdoorsName;
                }

                if ($localAreaFile) {
                    $localAreaName = preg_replace('/\s+/', '-', $localAreaFile->baseName) . '_' . time() . '.' . $localAreaFile->extension;
                    $localAreaFile->saveAs(Yii::getAlias('@backend/web/uploads/glamping_listing_page/') . $localAreaName);
                    $model->local_area_image = $localAreaName;
                }

                $model->save(false);
                Yii::$app->session->setFlash('success', 'Glamping Listing Page created successfully.');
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
        $oldActivitiesImage = $model->activities_image;
        $oldOutdoorsImage = $model->outdoors_image;
        $oldLocalAreaImage = $model->local_area_image;

        if ($model->load(Yii::$app->request->post())) {
            $activitiesFile = UploadedFile::getInstance($model, 'activities_image');
            $outdoorsFile = UploadedFile::getInstance($model, 'outdoors_image');
            $localAreaFile = UploadedFile::getInstance($model, 'local_area_image');

            $model->activities_image = $activitiesFile ?: $oldActivitiesImage;
            $model->outdoors_image = $outdoorsFile ?: $oldOutdoorsImage;
            $model->local_area_image = $localAreaFile ?: $oldLocalAreaImage;

            if ($model->validate()) {
                if ($activitiesFile) {
                    $activitiesName = preg_replace('/\s+/', '-', $activitiesFile->baseName) . '_' . time() . '.' . $activitiesFile->extension;
                    $activitiesFile->saveAs(Yii::getAlias('@backend/web/uploads/glamping_listing_page/') . $activitiesName);
                    $model->activities_image = $activitiesName;
                } else {
                    $model->activities_image = $oldActivitiesImage;
                }

                if ($outdoorsFile) {
                    $outdoorsName = preg_replace('/\s+/', '-', $outdoorsFile->baseName) . '_' . time() . '.' . $outdoorsFile->extension;
                    $outdoorsFile->saveAs(Yii::getAlias('@backend/web/uploads/glamping_listing_page/') . $outdoorsName);
                    $model->outdoors_image = $outdoorsName;
                } else {
                    $model->outdoors_image = $oldOutdoorsImage;
                }

                if ($localAreaFile) {
                    $localAreaName = preg_replace('/\s+/', '-', $localAreaFile->baseName) . '_' . time() . '.' . $localAreaFile->extension;
                    $localAreaFile->saveAs(Yii::getAlias('@backend/web/uploads/glamping_listing_page/') . $localAreaName);
                    $model->local_area_image = $localAreaName;
                } else {
                    $model->local_area_image = $oldLocalAreaImage;
                }

                $model->save(false);
                Yii::$app->session->setFlash('success', 'Glamping Listing Page updated successfully.');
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
        Yii::$app->session->setFlash('success', 'Glamping Listing Page deleted successfully.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = GlampingListingPage::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Page not found.');
    }

}