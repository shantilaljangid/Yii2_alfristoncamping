<?php

namespace frontend\controllers;

use common\components\GateMail;
use common\helpers\PlateHelper;
use common\models\AnprEvent;
use common\models\GateCommand;
use common\models\GateDevice;
use Yii;
use yii\filters\auth\HttpBearerAuth;
use yii\rest\Controller;
use yii\web\Response;
use yii\web\UploadedFile;

/**
 * REST API for the Hikvision gate service (GateBridge on the campsite PC).
 * Only GateBridge calls these; it authenticates with a Bearer token (gate_device.api_token).
 *
 *  GET  /anpr/allowlist                         plates allowed now / next 2 days / still leaving
 *  GET  /anpr/check?plate=...&direction=exit    live check for one plate at entry or exit
 *  POST /anpr/event                             log a plate read (+ photo, direction, camera)
 *  GET  /anpr/commands                          pending "Open gate" clicks from admin (with gate)
 *  POST /anpr/command-result      confirm a command
 *
 * Uses the separate `gateUser` component (frontend/config/main.php) so customer
 * logins and sessions are not touched. yii\rest\Controller has CSRF off and returns JSON.
 */
class AnprController extends Controller
{
    public function behaviors()
    {
        $b = parent::behaviors();
        unset($b['rateLimiter']);
        $b['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'user'  => Yii::$app->get('gateUser'),
        ];
        return $b;
    }

    /**
     * Allowed HTTP methods per action (used by the parent's VerbFilter).
     * A wrong method gets "405 Method Not Allowed" instead of saving an empty event.
     */
    protected function verbs()
    {
        return [
            'allowlist'      => ['GET', 'HEAD'],
            'check'          => ['GET', 'HEAD'],
            'event'          => ['POST'],
            'commands'       => ['GET', 'HEAD'],
            'command-result' => ['POST'],
        ];
    }

    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }
        $this->device()->touchSeen();
        return true;
    }

    private function device(): GateDevice
    {
        return Yii::$app->get('gateUser')->identity;
    }

    public function actionAllowlist()
    {
        // Always a full list (a few hundred rows at most); GateBridge replaces its cache with it.
        // Bookings + staff/emergency vehicles, plus the emergency switch and the exit rule
        // (admin -> Gate Settings) for this site.
        $vehicles = Yii::$app->anpr->authorisedVehicles();
        return [
            'server_time'    => date('Y-m-d H:i:s'),
            'full'           => true,
            'emergency_mode' => (bool)$this->device()->emergency_mode,
            'exit_policy'    => Yii::$app->anpr->exitPolicy,
            'vehicles'       => $vehicles,
        ];
    }

    /** ?plate=AB12XYZ&direction=entry|exit */
    public function actionCheck($plate, $direction = 'entry')
    {
        $direction = $direction === 'exit' ? 'exit' : 'entry';
        $v = Yii::$app->anpr->findAuthorised((string)$plate, $direction);
        return [
            'plate'      => PlateHelper::normalise($plate),
            'direction'  => $direction,
            'allowed'    => $v !== null,
            'booking_id' => $v ? (int)$v['booking_id'] : null,
            'label'      => $v['label'] ?? null,
        ];
    }

    public function actionEvent()
    {
        $r = Yii::$app->request;
        $e = new AnprEvent();
        $e->device_id  = $this->device()->id;
        $e->direction  = $r->post('direction') === 'exit' ? 'exit' : 'entry';
        $e->camera     = mb_substr((string)$r->post('camera'), 0, 32) ?: null;
        $e->plate_read = PlateHelper::normalise($r->post('plate')) ?: 'UNKNOWN';
        $e->booking_id = $r->post('booking_id') ? (int)$r->post('booking_id') : null;
        $e->decision   = $r->post('decision', AnprEvent::DECISION_DENIED);
        $e->reason     = mb_substr((string)$r->post('reason'), 0, 255);
        $e->confidence = $r->post('confidence') !== null ? (int)$r->post('confidence') : null;
        $e->read_at    = $r->post('read_at', date('Y-m-d H:i:s'));

        $img = UploadedFile::getInstanceByName('image');
        if ($img && in_array(strtolower($img->extension), ['jpg', 'jpeg'], true) && $img->size < 5 * 1024 * 1024) {
            $dir = Yii::getAlias(Yii::$app->params['anprImagePath'] ?? '@common/runtime/anpr') . '/' . date('Y/m/d');
            if (!is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            $file = $dir . '/' . uniqid($e->plate_read . '_') . '.jpg';
            if ($img->saveAs($file)) {
                $e->image_path = $file;
            }
        }

        if (!$e->save()) {
            Yii::$app->response->statusCode = 422;
            return ['ok' => false, 'errors' => $e->errors];
        }

        // Guest emails (welcome on entry, thank you on exit): only a row is written here, the email is sent
        // right after the gate PC has its answer, so the gate is never kept waiting for the mail server.
        $mailIds = GateMail::queueFromEvent($e);
        if ($mailIds) {
            Yii::$app->response->on(Response::EVENT_AFTER_SEND, function () use ($mailIds) {
                ignore_user_abort(true);
                if (function_exists('fastcgi_finish_request')) {
                    fastcgi_finish_request();
                }
                try {
                    GateMail::sendIds($mailIds);
                } catch (\Throwable $ex) {
                    Yii::error('Guest email send failed: ' . $ex->getMessage(), __METHOD__);
                }
            });
        }

        return ['ok' => true, 'id' => $e->id];
    }

    public function actionCommands()
    {
        $rows = GateCommand::find()
            ->where(['device_id' => $this->device()->id, 'status' => 'pending'])
            ->andWhere(['>=', 'created_at', date('Y-m-d H:i:s', time() - 60)]) // ignore old clicks
            ->orderBy('id')
            ->all();

        foreach ($rows as $c) {
            $c->status = 'sent';
            $c->save(false);
        }
        // GateBridge polls this every few seconds, so the emergency switch reaches the gates fast.
        Yii::$app->response->headers->set('X-Emergency-Mode', $this->device()->emergency_mode ? '1' : '0');
        return array_map(function ($c) {
            return ['id' => (int)$c->id, 'command' => $c->command, 'gate' => $c->gate ?: 'entry'];
        }, $rows);
    }

    public function actionCommandResult()
    {
        $r = Yii::$app->request;
        $c = GateCommand::findOne(['id' => (int)$r->post('id'), 'device_id' => $this->device()->id]);
        if ($c) {
            $c->status = $r->post('ok') ? 'done' : 'failed';
            $c->result = mb_substr((string)$r->post('message'), 0, 255);
            $c->save(false);
        }
        return ['ok' => (bool)$c];
    }
}
