<?php

namespace backend\controllers;

use common\models\LoginForm;
use Yii;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use common\models\User;
use common\models\Bookings;
use common\models\ExcelForm;
use common\models\BookingsSearch;

/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,  
				'only' => ['index','logout','create'],	
                'rules' => [
                    [  
                        'actions' => ['index','logout','create'],
                        'allow' => true,
                        'roles' => ['@'],
						'matchCallback' => function ($rule, $action) {
						    if(User::isUserAdmin(Yii::$app->user->identity->username))
							   return true;
						   else
							   return $this->redirect(Yii::$app->params['siteUrl']);
					   }
                    ],
					[
                        'allow' => true,
                        'actions' => ['login'],
                        'roles' => ['?'],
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
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
        ];
    }

	 /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionCreate()
    {
		 $bookingurl = Yii::$app->urlManager->createAbsoluteUrl('/bookings/create');
		 
		 return $this->redirect($bookingurl);
		 
      
	  
		
    }
	
    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
       // return $this->render('index');
		//return $this->redirect(['bookings-verified']);
		
		$bookingurl = Yii::$app->urlManager->createAbsoluteUrl('/bookings/bookings-verified');
		 
		return $this->redirect($bookingurl);
		 
		
		$model = new ExcelForm();  // Create an instance of ExcelForm

        $searchModel = new BookingsSearch();
        $dataProvider = $searchModel->searchVerified(Yii::$app->request->queryParams);

        return $this->render('/bookings/bookings-verified', [
            'model' => $model,  // Pass ExcelForm model view
            'searchModel' => $searchModel,  // Pass the search model to view
            'dataProvider' => $dataProvider,  // Pass the data provider to view
        ]);
		
    }

    /**
     * Login action.
     *
     * @return string|Response
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'blank';

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
