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
        if ($model->load(Yii::$app->request->post())) {
            if ($model->save()) {
                Yii::$app->session->setFlash('success', $this->vehicleLabel($model) . ' was added. The gates pick it up within a minute.');
                return $this->redirect(['index']);
            }
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        if ($model->load(Yii::$app->request->post())) {
            if ($model->save()) {
                Yii::$app->session->setFlash('success', $this->vehicleLabel($model) . ' was updated.');
                return $this->redirect(['index']);
            }
        }
        return $this->render('update', ['model' => $model]);
    }

    /** Switch a vehicle on or off without deleting it. */
    public function actionToggle($id)
    {
        $model = $this->findModel($id);
        $label = $this->vehicleLabel($model);
        $word = $model->active ? 'off' : 'on';
        $model->active = $model->active ? 0 : 1;
        if ($model->save(false)) {
            Yii::$app->session->setFlash('success', $label . ' was switched ' . $word . '.');
        } else {
            Yii::$app->session->setFlash('danger', $label . ' could not be switched ' . $word . '.');
        }
        return $this->redirect(Yii::$app->request->referrer ?: ['index']);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $label = $this->vehicleLabel($model); // read before delete
        if ($model->delete() !== false) {
            Yii::$app->session->setFlash('success', $label . ' was removed.');
        } else {
            Yii::$app->session->setFlash('danger', $label . ' could not be removed. Please try again.');
        }
        return $this->redirect(Yii::$app->request->referrer ?: ['index']);
    }

    /** "Vehicle AB12XYZ (John Smith)" for the messages (plain text, the page strips tags and shows it as text). */
    private function vehicleLabel(GateVehicle $model): string
    {
        $name = trim((string)$model->name);
        return 'Vehicle ' . $model->plate . ($name !== '' ? ' (' . $name . ')' : '');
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