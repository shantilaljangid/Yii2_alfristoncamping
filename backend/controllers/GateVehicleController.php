<?php

namespace backend\controllers;

use common\models\GateVehicle;
use common\models\GateVehicleSearch;
use common\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Admin: staff / emergency / supplier vehicles that open both gates without a booking.
 */
class GateVehicleController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [[
                    'allow' => true,
                    'roles' => ['@'],
                    'matchCallback' => function () {
                        return (bool) User::isUserAdmin(Yii::$app->user->identity->username);
                    },
                ]],
                'denyCallback' => function () {
                    if (Yii::$app->user->isGuest) {
                        return Yii::$app->user->loginRequired();
                    }
                    return Yii::$app->response->redirect(Yii::$app->params['siteUrl']);
                },
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['delete' => ['post'], 'toggle' => ['post']],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new GateVehicleSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $counts = [];
        foreach (array_merge(array_keys(GateVehicle::STATUSES), array_keys(GateVehicle::EXTRA_FILTERS)) as $status) {
            $counts[$status] = GateVehicle::find()->where(GateVehicle::statusCondition($status))->count();
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'counts' => $counts,
        ]);
    }

    public function actionCreate()
    {
        $model = new GateVehicle(['category' => 'staff', 'active' => 1]);
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', "Vehicle {$model->plate} added. The gates pick it up within a minute.");
            return $this->redirect(['index']);
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', "Vehicle {$model->plate} updated.");
            return $this->redirect(['index']);
        }
        return $this->render('update', ['model' => $model]);
    }

    /** Switch a vehicle on or off without deleting it. */
    public function actionToggle($id)
    {
        $model = $this->findModel($id);
        $model->active = $model->active ? 0 : 1;
        $model->save(false);
        Yii::$app->session->setFlash('success', "Vehicle {$model->plate} " . ($model->active ? 'activated.' : 'deactivated.'));
        return $this->redirect(Yii::$app->request->referrer ?: ['index']);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->delete();
        Yii::$app->session->setFlash('success', "Vehicle {$model->plate} removed.");
        return $this->redirect(Yii::$app->request->referrer ?: ['index']);
    }

    private function findModel($id): GateVehicle
    {
        $m = GateVehicle::findOne((int)$id);
        if (!$m) {
            throw new NotFoundHttpException('Vehicle not found.');
        }
        return $m;
    }
}