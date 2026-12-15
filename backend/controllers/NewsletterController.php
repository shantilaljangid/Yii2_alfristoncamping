<?php

namespace backend\controllers;

use common\models\Newsletter;
use common\models\NewsletterSearch;
use common\models\NewsletterContent;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\User;

/**
 * NewsletterController implements the CRUD actions for Newsletter model.
 */
class NewsletterController extends Controller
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
						//'actions' => ['create', 'update', 'delete','index','view','send-newsletter-email'],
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
                    'deleted' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all Newsletter models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new NewsletterSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Newsletter model.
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
     * Creates a new Newsletter model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Newsletter();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
				Yii::$app->session->setFlash('flashMsg', 'Email has been added successfully.');
                return $this->redirect(['index']);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Newsletter model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
			
			Yii::$app->session->setFlash('flashMsg', 'Newsletter has been updated successfully.');
			
            return $this->redirect(['view', 'id' => $model->id]);
			
			
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Newsletter model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Newsletter model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Newsletter the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Newsletter::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
	
	
	public function actionSendNewsletterEmail($id) {
		
		
		$model = $this->findModel($id);
		
		$NewsletterContentModel = NewsletterContent::find()->where(['id'=>1])->one();
		// $NewsletterContentModel = NewsletterContent::find()->where(['id'=>3])->one();
		
		if($model->name && $model->status==1)
		{	
			$ndata = str_replace("{NAME}",$model->name,$NewsletterContentModel->content);
			$edata = str_replace("{EMAIL}",$model->email,$ndata);
			//$url = Yii::$app->urlManager->createAbsoluteUrl('site/unsubscribe').'?email='.$model->email;
			//$edata = str_replace("{UNSUBSCRIBEEMAIL}",$url,$ndata);
			
			
			Yii::$app->mailer->compose(
					['html' => 'newsletter-html'],
					['emailcontent' => $edata]
				)
			->setFrom(Yii::$app->params['adminEmail'])
			->setTo($model->email)
			->setSubject($NewsletterContentModel->subject)
			->send();
			Yii::$app->session->setFlash('flashMsg', 'Newsletter has been sent successfully to '.$model->email);
		}
		else
		{
			Yii::$app->session->setFlash('flashMsg', 'This email '.$model->email.' is not active');
		}	
		
		
		return $this->redirect(['index']);
       
    }


    public function actionExportTxt()
    {
        $newsletters = Newsletter::find()
            ->where(['status' => 1])
            ->orderBy(['id' => SORT_ASC])
            ->all();
        
        // $newsletters = Newsletter::find()
        //     ->where(['status' => 1])
        //     ->orderBy(['id' => SORT_ASC])
        //     ->limit(5)
        //     ->all();

        $content = '';

        foreach ($newsletters as $newsletter) {

            $name = trim($newsletter->name);
            $email = trim($newsletter->email);

            // Name, Email
            $content .= $email . ', ' . $name . PHP_EOL;
        }

        $filename = 'newsletter_subscribers_' . date('Y-m-d_H-i-s') . '.txt';

        return Yii::$app->response->sendContentAsFile(
            $content,
            $filename,
            [
                'mimeType' => 'text/plain',
                'inline' => false,
            ]
        );
    }

	
}
