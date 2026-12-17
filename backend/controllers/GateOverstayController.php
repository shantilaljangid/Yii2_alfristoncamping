<?php

namespace backend\controllers;

use common\components\GateOverstayService;
use common\models\GateOverstaySearch;
use common\models\GateOverstay;
use common\models\User;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;

/**
 * Admin: vehicles still on site after the stay ended. Staff close each case once it is sorted.
 */
class GateOverstayController extends Controller
{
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
                            return (bool) User::isUserAdmin(Yii::$app->user->identity->username);
                        },
                    ],
                ],
                'denyCallback' => function () {
                    if (Yii::$app->user->isGuest) {
                        return Yii::$app->user->loginRequired();
                    }
                    return Yii::$app->response->redirect(Yii::$app->params['siteUrl']);
                },
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['waive' => ['post'], 'check-now' => ['post']],
            ],
        ];
    }


    public function actionIndex($all = 0)
    {
        $searchModel = new GateOverstaySearch();

        $provider = $searchModel->search(
            Yii::$app->request->queryParams,
            (int)$all
        );

        return $this->render('index', [
            'searchModel' => $searchModel,
            'provider'    => $provider,
            'all'         => (int)$all,
            'enabled'     => GateOverstayService::enabled(),
        ]);
    }


    public function actionCheckNow()
    {
        $r = GateOverstayService::run();

        // own flash name: shown as a banner that stays until closed (see views/gate-overstay/index.php)
        Yii::$app->session->setFlash(
            'checkNowResult',
            "Overstay check completed successfully. "
            . "Open cases: {$r['open']} ({$r['new']} new), "
            . "Closed cases: {$r['closed']}, "
            . "Staff emails: {$r['staff_mails']}, "
            . "Guest reminders: {$r['guest_mails']}, "
            . "Stay-ending reminders: {$r['pre_mails']}."
        );

        return $this->redirect(['index']);
    }

    
    public function actionWaive($booking_id)
    {
        $ok = GateOverstayService::waive(
            (int)$booking_id,
            trim((string) Yii::$app->request->post('note', ''))
        );

        if ($ok) {
            Yii::$app->session->setFlash(
                'success',
                'Overstay alert successfully closed. The resolution note has been saved.'
            );
        } else {
            Yii::$app->session->setFlash(
                'danger',
                'Unable to close the overstay alert. The case may no longer exist or may already be closed.'
            );
        }

        return $this->redirect(['index']);
    }
}