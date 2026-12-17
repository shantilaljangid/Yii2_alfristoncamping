<?php

namespace backend\controllers;

use backend\models\GateSettingsForm;
use common\components\GateMail;
use common\models\GateSetting;
use common\models\User;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\Query;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;

/**
 * Admin: gate times, exit allowance and exit rule. Changes reach the gates within about a minute.
 */
class GateSettingsController extends Controller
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
                'actions' => ['test-mail' => ['post']],
            ],
        ];
    }

    /** Sends a sample welcome or thank-you email with the saved settings, to the test address (or the offline alert address). */
    public function actionTestMail($type = 'welcome')
    {
        $saved = GateSetting::all();
        $to = trim((string)($saved[GateSetting::GUEST_MAIL_TEST_TO] ?? ''));
        if ($to === '') {
            $alert = GateSetting::alertEmails();
            $to = $alert[0] ?? '';
        }
        if ($to === '') {
            Yii::$app->session->setFlash('danger', 'Please enter a test address in the Guest emails section and save it first.');
            return $this->redirect(['index']);
        }
        try {
            $ok = GateMail::sendSample($type === 'thanks' ? 'thanks' : 'welcome', $to);
        } catch (\Throwable $e) {
            Yii::error('Test guest email failed: ' . $e->getMessage(), __METHOD__);
            $ok = false;
        }
        Yii::$app->session->setFlash($ok ? 'success' : 'danger', $ok
            ? 'Test ' . ($type === 'thanks' ? 'thank-you' : 'welcome') . ' email sent to ' . $to . '.'
            : 'The test email could not be sent. Check the mail settings of the site.');
        return $this->redirect(['index']);
    }

    public function actionIndex()
    {
        $model = new GateSettingsForm();
        $model->loadCurrent();

        if ($model->load(Yii::$app->request->post())) {
            $changed = $model->save();
            if ($changed >= 0) {
                Yii::$app->session->setFlash('success', $changed > 0
                    ? 'Gate settings saved. The gates use them within about a minute.'
                    : 'No changes to save.');
                return $this->refresh();
            }
        }

        $log = new ActiveDataProvider([
            'query' => (new Query())
                ->select(['l.*', 'u.username'])
                ->from(['l' => '{{%gate_setting_log}}'])
                ->leftJoin(['u' => '{{%user}}'], 'u.id = l.changed_by')
                ->orderBy(['l.id' => SORT_DESC]),
            'pagination' => ['pageSize' => 10],
        ]);

        return $this->render('index', ['model' => $model, 'log' => $log]);
    }
}
