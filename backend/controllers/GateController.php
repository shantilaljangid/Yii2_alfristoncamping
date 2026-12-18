<?php

namespace backend\controllers;

use common\helpers\GateExport;
use common\models\AnprEvent;
use common\models\AnprEventSearch;
use common\models\Bookings;
use common\models\GateCommandSearch;
use common\models\GateCommand;
use common\models\GateDevice;
use common\models\GateStats;
use common\models\User;
use common\models\BookingMeetingNote;
use yii\web\Response;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

//new git branch create ai-assistent
/**
 * Admin: gate status, plate log with photos, "Open gate" button.
 */
class GateController extends Controller
{
    /** Most rows one CSV export may hold (keeps the server and Excel happy). */
    const EXPORT_MAX = 50000;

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
                'actions' => ['open' => ['post'], 'emergency' => ['post'],'meeting-status' => ['post'],'meeting-notes' => ['get'],'add-meeting-note' => ['post']],
            ],
        ];
    }

    /**
     * POST gate/emergency?id=1&on=1|0
     * ON: both gates open for every car, and both barriers are opened straight away.
     * OFF: back to normal (bookings + staff/emergency vehicles only).
     */
    public function actionEmergency($id, $on)
    {
        $device = GateDevice::findOne($id);
        if (!$device) {
            throw new NotFoundHttpException();
        }
        $on = (bool)(int)$on;

        // Who and why: the popup sends a reason (needed to switch ON, optional note to switch OFF).
        $reason = mb_substr(trim(preg_replace('/\s+/u', ' ', (string)Yii::$app->request->post('reason'))), 0, 150);
        if ($on && mb_strlen($reason) < 3) {
            Yii::$app->session->setFlash('danger', 'Emergency mode was NOT switched on: please give a reason (at least 3 characters).');
            return $this->redirect(['index', 'tab' => 'events']);
        }

        $device->updateAttributes([
            'emergency_mode'   => $on ? 1 : 0,
            'emergency_set_by' => Yii::$app->user->id,
            'emergency_set_at' => date('Y-m-d H:i:s'),
        ]);

        $who = Yii::$app->user->identity->username;
        if ($on) {
            // Lift both barriers now; GateBridge then keeps opening for every car while the mode is on.
            foreach (['entry', 'exit'] as $gate) {
                if ($gate === 'exit' && empty(Yii::$app->params['gateExitEnabled'])) {
                    continue;
                }
                $cmd = new GateCommand([
                    'device_id' => $device->id, 'command' => 'open', 'gate' => $gate,
                    'requested_by' => Yii::$app->user->id, 'status' => 'pending',
                ]);
                if ($cmd->hasAttribute('reason')) {
                    $cmd->reason = $reason;      // shown in the Gate commands tab
                }
                $cmd->save(false);
            }
        }
        (new AnprEvent([
            'device_id' => $device->id, 'direction' => 'entry', 'plate_read' => 'EMERGENCY',
            'decision' => AnprEvent::DECISION_MANUAL,
            'reason' => 'Emergency mode ' . ($on ? 'ON' : 'OFF') . ' by ' . $who . ($reason !== '' ? ' - ' . $reason : ''),
            'read_at' => date('Y-m-d H:i:s'),
        ]))->save(false);

        Yii::$app->session->setFlash($on ? 'danger' : 'success', $on
            ? 'EMERGENCY MODE ON (' . $reason . '): both barriers are opening and will open for every car until you switch it off.'
            : 'Emergency mode OFF: gates are back to normal.');
        return $this->redirect(['index', 'tab' => $on ? 'commands' : 'events']);
    }

    /**
     * gate/index?tab=events|commands
     * Device card on top; below it ONE table at a time (tabs), each with search and paging.
     */
    public function actionIndex($tab = 'events')
    {
        $tab = $tab === 'commands' ? 'commands' : 'events';
        $params = Yii::$app->request->queryParams;

        $searchModel = new AnprEventSearch();
        $events = $searchModel->search($params, ['tab' => 'events']);

        $commandSearch = new GateCommandSearch();
        $commands = $commandSearch->search($params, ['tab' => 'commands']);

        // Dashboard cards (On site / Arrived / Expected / Denied ...). The page must still open if this fails.
        try {
            $stats = GateStats::compute();
        } catch (\Throwable $e) {
            Yii::error('Gate stats failed: ' . $e->getMessage(), __METHOD__);
            $stats = null;
        }

        $devices = GateDevice::find()->where(['status' => 1])->all();

        // who switched emergency mode on, and why (read from its log row, so no new column is needed)
        $emergencyInfo = [];
        foreach ($devices as $d) {
            if (!$d->emergency_mode) {
                continue;
            }
            $ev = AnprEvent::find()->where(['device_id' => $d->id, 'plate_read' => 'EMERGENCY'])
                ->andWhere(['like', 'reason', 'Emergency mode ON by'])->orderBy(['id' => SORT_DESC])->one();
            if ($ev && preg_match('/^Emergency mode ON by (.+?)(?: - (.*))?$/su', (string)$ev->reason, $m)) {
                $emergencyInfo[$d->id] = ['by' => $m[1], 'reason' => $m[2] ?? ''];
            }
        }

        return $this->render('index', [
            'stats'         => $stats,
            'devices'       => $devices,
            'emergencyInfo' => $emergencyInfo,
            'tab'           => $tab,
            'searchModel'   => $searchModel,
            'events'        => $events,
            'commandSearch' => $commandSearch,
            'commands'      => $commands,
            'eventCount'    => (int)AnprEvent::find()->count(),
            'commandCount'  => (int)GateCommand::find()->count(),
        ]);
    }

    /** POST gate/open?id=1&gate=entry|exit */
    public function actionOpen($id, $gate = 'entry')
    {
        $device = GateDevice::findOne($id);
        if (!$device) {
            throw new NotFoundHttpException();
        }
        $gate = $gate === 'exit' ? 'exit' : 'entry';
        $gateName = $gate === 'exit' ? 'Exit gate' : 'Entry gate';

        // Why the gate is opened by hand: the popup sends it (required), and it is saved on the command.
        $reason = mb_substr(trim(preg_replace('/\s+/u', ' ', (string)Yii::$app->request->post('reason'))), 0, 150);
        if (mb_strlen($reason) < 3) {
            Yii::$app->session->setFlash('danger', "{$gateName} was NOT opened: please give a reason (at least 3 characters).");
            return $this->redirect(['index', 'tab' => 'commands']);
        }

        // Optional: open the entry camera directly over Hikvision ISAPI when the server can reach it.
        if ($gate === 'entry' && !empty(Yii::$app->params['gateDirectIsapi']) && Yii::$app->has('hikvision')) {
            $r = Yii::$app->hikvision->openGate();
            if ($r['ok']) {
                $e = new AnprEvent([
                    'device_id' => $device->id, 'direction' => $gate, 'plate_read' => 'MANUAL',
                    'decision' => AnprEvent::DECISION_MANUAL,
                    'reason' => 'admin ' . Yii::$app->user->identity->username . ' (ISAPI) - ' . $reason, 'read_at' => date('Y-m-d H:i:s'),
                ]);
                $e->save(false);
                Yii::$app->session->setFlash('success', "{$gateName} opened.");
                return $this->redirect(['index', 'tab' => 'commands']);
            }
        }

        $cmd = new GateCommand([
            'device_id'    => $device->id,
            'command'      => 'open',
            'gate'         => $gate,
            'requested_by' => Yii::$app->user->id,
            'status'       => 'pending',
        ]);
        if ($cmd->hasAttribute('reason')) {
            $cmd->reason = $reason;              // shown in the Gate commands tab
        }
        $cmd->save(false);

        Yii::$app->session->setFlash(
            $device->isOnline() ? 'success' : 'warning',
            $device->isOnline()
                ? "{$gateName}: open command sent - it opens within a few seconds."
                : "{$gateName}: command queued, but the gate PC has not checked in for over 2 minutes. Check the site PC."
        );
        return $this->redirect(['index', 'tab' => 'commands']);
    }

    /**
     * gate/export?AnprEventSearch[...]  (same filters and dates as the Gate events table)
     * CSV with a UTF-8 mark, so Excel opens it directly. All matching rows, not just one page.
     */
    public function actionExport()
    {
        $search   = new AnprEventSearch();
        $provider = $search->search(Yii::$app->request->queryParams, ['tab' => 'events']);
        $query    = $provider->query;

        $total = (int)(clone $query)->count();
        if ($total > self::EXPORT_MAX) {
            Yii::$app->session->setFlash('danger', 'That is ' . number_format($total) . ' events. Choose a shorter period (the limit is ' . number_format(self::EXPORT_MAX) . ' per export).');
            return $this->redirect(array_merge(['index'], Yii::$app->request->queryParams, ['tab' => 'events']));
        }

        $fh = fopen('php://temp', 'w+');
        fwrite($fh, "\xEF\xBB\xBF"); // UTF-8 mark
        fputcsv($fh, GateExport::HEADERS, ',', '"', '\\');

        // oldest first, like a report
        foreach ($query->orderBy(['read_at' => SORT_ASC, 'id' => SORT_ASC])->batch(500) as $rows) {
            $ids = array_values(array_unique(array_filter(ArrayHelper::getColumn($rows, 'booking_id'))));
            $guests = $ids ? Bookings::find()
                ->select(['id', 'booking_person_first_name', 'booking_person_last_name', 'visit_date', 'return_date','anpr_meeting_status'])
                ->where(['id' => $ids])->asArray()->indexBy('id')->all() : [];
            foreach ($rows as $e) {
                $g = $guests[$e->booking_id] ?? null;
                GateExport::putRow($fh, [
                    $e->id,
                    $e->read_at,
                    $e->direction === 'exit' ? 'Exit' : 'Entry',
                    GateExport::plateFormat($e->plate_read),
                    $e->decision,
                    (string)$e->reason,
                    ($e->confidence === null || $e->confidence === '') ? '' : (int)$e->confidence,
                    (string)$e->camera,
                    $e->booking_id ?: '',
                    $g ? trim($g['booking_person_first_name'] . ' ' . $g['booking_person_last_name']) : '',
                    $g ? substr((string)$g['visit_date'], 0, 10) : '',
                    $g ? substr((string)$g['return_date'], 0, 10) : '',
                    $g ? ((int)$g['anpr_meeting_status'] === 1 ? 'Met' : 'Not Met') : '',
                    $e->image_path ? 'Yes' : 'No',
                    $e->image_path ? Yii::$app->urlManager->createAbsoluteUrl(['gate/image', 'id' => $e->id]) : '',
                ]);
            }
        }
        rewind($fh);

        $from = AnprEventSearch::cleanDate($search->date_from);
        $to   = AnprEventSearch::cleanDate($search->date_to);
        $day  = AnprEventSearch::cleanDate($search->read_at);
        $name = 'gate-events_' . ($from || $to ? (($from ?: 'start') . '_to_' . ($to ?: 'now')) : ($day ?: 'all')) . '.csv';
        return Yii::$app->response->sendStreamAsFile($fh, $name, ['mimeType' => 'text/csv; charset=UTF-8']);
    }

    /** Plate photo, admins only. */
    public function actionImage($id)
    {
        $e = AnprEvent::findOne($id);
        if (!$e || !$e->image_path || !is_file($e->image_path)) {
            throw new NotFoundHttpException();
        }
        return Yii::$app->response->sendFile($e->image_path, null, ['inline' => true, 'mimeType' => 'image/jpeg']);
    }

    /**
     * POST gate/meeting-status?id=BOOKING_ID
     * Update meeting status for the complete booking.
     */

    public function actionMeetingStatus($id)
    {
        $booking = Bookings::findOne((int)$id);

        if (!$booking) {
            throw new NotFoundHttpException('Booking not found.');
        }

        $newStatus = ((int)$booking->anpr_meeting_status === 1) ? 0 : 1;

        $booking->updateAttributes([
            'anpr_meeting_status' => $newStatus,
        ]);

        Yii::$app->session->setFlash(
            'success',
            'Booking #' . $booking->id . ' (' .
            trim($booking->booking_person_first_name . ' ' . $booking->booking_person_last_name) .
            ') – Meeting status successfully updated to ' .
            ($newStatus ? 'Met' : 'Not Met') . '.'
        );
        
        return $this->redirect(Yii::$app->request->referrer ?: ['index', 'tab' => 'events']);
    }


    public function actionMeetingNotes($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $booking = Bookings::findOne((int)$id);

        if (!$booking) {
            Yii::$app->response->statusCode = 404;

            return [
                'success' => false,
                'message' => 'Booking not found.',
            ];
        }

        $notes = BookingMeetingNote::find()
            ->where(['booking_id' => $booking->id])
            ->orderBy(['id' => SORT_DESC])
            ->all();

        $lastNote = !empty($notes) ? $notes[0] : null;

        
        $history = [];

        foreach ($notes as $note) {
            $history[] = [
                'id' => $note->id,
                'note' => $note->note,
                'created_at' => Yii::$app->formatter->asDatetime(
                    $note->created_at,
                    'php:d M Y, h:i A'
                ),
            ];
        }

        return [
            'success' => true,

            'booking' => [
                'id' => $booking->id,
                'customer_name' => trim(
                    $booking->booking_person_first_name . ' ' .
                    $booking->booking_person_last_name
                ),
                'vehicle_registration' => array_filter([
                    trim($booking->car_reg1),
                    trim($booking->car_reg2),
                ]),
                'meeting_status' => (int) $booking->anpr_meeting_status,
            ],

            'notes' => $history,
            'count' => count($history),

            'last_discussion' => $lastNote
                ? Yii::$app->formatter->asDatetime(
                    $lastNote->created_at,
                    'php:d M Y, h:i A'
                )
                : null,
        ];

    }

    /**
     * POST gate/add-meeting-note
     * Save a new note. Existing notes cannot be edited or deleted.
     */
    public function actionAddMeetingNote()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $bookingId = (int)Yii::$app->request->post('booking_id');
        $noteText = trim((string)Yii::$app->request->post('note'));

        $booking = Bookings::findOne($bookingId);

        if (!$booking) {
            Yii::$app->response->statusCode = 404;
            return [
                'success' => false,
                'message' => 'Booking not found.',
            ];
        }

        if ($noteText === '') {
            return [
                'success' => false,
                'message' => 'Please enter a note.',
            ];
        }

        if (mb_strlen($noteText) > 500) {
            return [
                'success' => false,
                'message' => 'Note cannot exceed 500 characters.',
            ];
        }

        $model = new BookingMeetingNote();
        $model->booking_id = $booking->id;
        $model->note = $noteText;
        $model->created_by = Yii::$app->user->id;
        $model->created_at = date('Y-m-d H:i:s');

        if (!$model->save()) {
            Yii::$app->response->statusCode = 422;

            return [
                'success' => false,
                'message' => 'Unable to save note.',
                'errors' => $model->getErrors(),
            ];
        }

        return [
            'success' => true,
            'message' => 'Note saved successfully.',
        ];
    }

}
