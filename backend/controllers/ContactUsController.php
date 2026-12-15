<?php

namespace backend\controllers;

use common\models\ContactUs;
use common\models\ContactUsSearch;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use common\models\User;
use yii\filters\AccessControl;
/**
 * ContactUsController implements the CRUD actions for ContactUs model.
 */
class ContactUsController extends Controller
{
    /**
     * @inheritDoc
     */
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

    /**
     * Lists all ContactUs models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new ContactUsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $dataProvider->sort->defaultOrder = ['create_at' => SORT_DESC];

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single ContactUs model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new ContactUs model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new ContactUs();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing ContactUs model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing ContactUs model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        return true;
    }
    
    public function actionBulkDelete()
    {
        $ids = Yii::$app->request->post('ids');
        
        if (!empty($ids)) {
            ContactUs::deleteAll(['id' => $ids]);
        }
    
        return true;
    }

    /**
     * Finds the ContactUs model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return ContactUs the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ContactUs::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
	
	public function actionSendContactReply($id) {
		
		
		
		$model = $this->findModel($id);
		
		if (isset($_POST['ContactUs'])) {
		
           $model->note = $_POST['ContactUs']['note'];
           // $model->note = $_POST['note'];
			$cnote = $_POST['ContactUs']['note'];
			///$cnote = $_POST['note'];
			if( $this->sendReplyEmail($model))
			{
				$model->reply_count = $model->reply_count + 1;
				$model->save();				
				$created_at = date('Y-m-d h:i:s');
			
				$user_id = Yii::$app->user->id;
			
				
				$post = Yii::$app->db->createCommand('INSERT INTO `contact_us_messages` (`contact_id`, `message`, `user_id`, `created_at`) VALUES ('.$id.', "'.$cnote.'", '.$user_id.', "'.$created_at.'")')->queryOne();
				
			}	
			Yii::$app->session->setFlash('flashMsg', 'Reply has been sent successfully to '.$model->email);	
            return $this->redirect(['index']);
       }
	   return $this->render('send_contact_reply', [
            'model' => $model,
        ]);
       
    }
	
	public function sendReplyEmail($model) {
        
        
        $sent = null;
			
		Yii::$app->mailer->compose(
                ['html' => 'contactusReply-html'],
                ['model' => $model]
            )
		->setFrom(Yii::$app->params['adminEmail'])
		->setTo($model->email)
		->setSubject('ACP Contact us')
		->send();
        return true;
    }
	
	
	
    public function actionReply($id)
    {
        $model = $this->findModel($id);

        Yii::$app->mailer->compose('replyTemplate', ['model' => $model])
            ->setFrom('your@mail.com')
            ->setTo($model->email)
            ->setSubject('Mail subject')
            ->send();

        return $this->redirect(['index']);
    }
}
