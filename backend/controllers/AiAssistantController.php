<?php

namespace backend\controllers;

use common\components\AiAgentService;
use common\models\AiLog;
use common\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Admin: AI assistant for the Gate modules (read-only questions about gate events, settings, vehicles and overstays).
 * Hidden (404) until params['aiAssistantEnabled'] is true. See common\components\AiAgentService.
 */
class AiAssistantController extends Controller
{
    /** Most questions one admin may ask in a 10-minute window (params['aiRateLimit'] overrides). */
    const DEFAULT_RATE_LIMIT = 20;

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
                'actions' => ['ask' => ['post']],
            ],
        ];
    }

    public function beforeAction($action)
    {
        if (!AiAgentService::flagEnabled()) {
            throw new NotFoundHttpException();
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $service = new AiAgentService();
        return $this->render('index', [
            'mock' => $service->isMock(),
            'examples' => [
                'How many vehicles are on site now?',
                "Show today's gate numbers",
                'Any denied reads recently?',
                'Is the gate PC online?',
                'Is emergency mode on?',
                'Show recent gate commands',
                'Are there open overstay alerts?',
                'What are the current gate settings?',
                'Which staff vehicles are registered?',
            ],
        ]);
    }

    /** POST ai-assistant/ask  (question) -> JSON {ok, answer|error, tools, mode} */
    public function actionAsk()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $question = trim(preg_replace('/\s+/u', ' ', (string)Yii::$app->request->post('question', '')));
        $question = mb_substr($question, 0, 500);
        if (mb_strlen($question) < 3) {
            Yii::$app->response->statusCode = 400;
            return ['ok' => false, 'error' => 'Please type a question (at least 3 characters).'];
        }

        $userId = (int)Yii::$app->user->id;
        $limit = (int)(Yii::$app->params['aiRateLimit'] ?? self::DEFAULT_RATE_LIMIT);
        try {
            $recent = (int)AiLog::find()
                ->where(['user_id' => $userId])
                ->andWhere(['>=', 'created_at', Yii::$app->anpr->now('Y-m-d H:i:s', '-10 minutes')])
                ->count();
        } catch (\Throwable $e) {
            Yii::error('ai_log not available: ' . $e->getMessage(), __METHOD__);
            Yii::$app->response->statusCode = 503;
            return ['ok' => false, 'error' => 'The assistant is not set up yet (the ai_log table is missing). Ask the developer to run the migration.'];
        }
        if ($recent >= $limit) {
            Yii::$app->response->statusCode = 429;
            return ['ok' => false, 'error' => 'You have asked a lot of questions in a short time. Please wait a few minutes and try again.'];
        }

        $service = new AiAgentService();
        $res = $service->ask($question);

        try {
            $log = new AiLog([
                'user_id'       => $userId,
                'question'      => $question,
                'mode'          => $res['mode'],
                'tools_used'    => mb_substr(implode(',', $res['tools']), 0, 255) ?: null,
                'status'        => $res['status'],
                'error'         => $res['error'] !== null ? mb_substr($res['error'], 0, 255) : null,
                'answer_chars'  => mb_strlen($res['answer']),
                'input_tokens'  => $res['input_tokens'],
                'output_tokens' => $res['output_tokens'],
                'duration_ms'   => $res['duration_ms'],
            ]);
            $log->save(false);
        } catch (\Throwable $e) {
            Yii::error('ai_log save failed: ' . $e->getMessage(), __METHOD__);
        }

        if ($res['status'] === 'ok') {
            return ['ok' => true, 'answer' => $res['answer'], 'tools' => $res['tools'], 'mode' => $res['mode']];
        }
        return ['ok' => false, 'error' => $res['answer']];
    }
}
