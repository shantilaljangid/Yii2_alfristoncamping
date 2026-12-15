<?php

namespace frontend\controllers;

use frontend\models\ResendVerificationEmailForm;
use frontend\models\VerifyEmailForm;
use Yii;
use yii\base\InvalidArgumentException;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\helpers\Url;
use common\models\LoginForm;
use frontend\models\PasswordResetRequestForm;
use frontend\models\ResetPasswordForm;
use frontend\models\SignupForm;
use frontend\models\ChangePassword;
use frontend\models\ContactForm;
use common\models\WebsiteContents;
use common\models\ContactUs;
use common\models\Booking_Prices;
use common\models\User;
use common\models\Products;
use common\models\Newsletter;
use common\models\Sitemap;
use common\models\PhotoGallery;

use common\models\GlampingProperty;
use common\models\GlampingListingPage;
use common\models\GlampingPropertyGallery;

use yii\web\NotFoundHttpException;



/**
 * Site controller
 */
class SiteController extends Controller
{
	private  $_sub_map_xml_string = '';
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'signup'],
                'rules' => [
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout','changepassword'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ]
            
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
                'view' => '@app/views/site/error404.php',
            ],
            'captcha' => [
                'class' => \yii\captcha\CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        
		//echo Yii::$app->user->isAdmin();
		//echo "test";
		 $jsonLdData = array(
            'context' => 'http://schema.org',
            'type' => 'Organization',
            'name' => 'Alfriston Camping Park East Sussex UK',
            'image' => 'https://www.alfristoncamping.com/themes/classic/img/logo.png',
            'description' => strip_tags(htmlspecialchars('Alfriston Camping Park A caravan plus camping park in Alfriston, uniquely seperated into two fields, a Family field plus seperate fields for other groups. Family owned for over 20 years. ACP is very proud of their camping park, the service offered for couples, family units, DofE groups, Schools and others'))
                );
				
				
			
		$websiteCongtentrs = WebsiteContents::find()->where(['page_name' => 'Main_Page'])->one();
		$websiteCongtent['page_title'] =$websiteCongtentrs->page_title;	
		$websiteCongtent['text'] =$websiteCongtentrs->text;	
		
		$booking_prices = booking_prices::find()->where(['status' => 1])->one();		 
		$booking_prices_data['adults'] = $booking_prices->adults;
		$booking_prices_data['u15'] = $booking_prices->u15;
		$booking_prices_data['u5'] = $booking_prices->u5;
		$booking_prices_data['dogs'] = $booking_prices->dogs;
		$booking_prices_data['fire_pits'] = $booking_prices->fire_pits;
		$booking_prices_data['logs'] = $booking_prices->logs;
		
			
		$Contactmodel = new ContactForm();

        $galleryImages = PhotoGallery::find()->where(['status' => 1])->orderBy(['id' => SORT_DESC])->limit(6)->all();
        $allGalleryImages = PhotoGallery::find()->where(['status' => 1])->orderBy(['id' => SORT_DESC])->all();

        // $googleRating = Yii::$app->googleReviews->getRating();
        $googleRating = [
            'rating' => 4.5,
            'total'  => 265,
            'name'   => 'Test Hotel',
        ];
        // dd($googleRating);

        return $this->render('index',array('data' => $jsonLdData, "websiteCongtent"=>$websiteCongtent,'Contactmodel'=>$Contactmodel, 'booking_price'=>$booking_prices_data,'galleryImages' => $galleryImages,'allGalleryImages' => $allGalleryImages,'googleRating' => $googleRating));
    }

    public function actionRefresh()
    {
        Yii::$app->cache->delete('google_rating_' . Yii::$app->googleReviews->placeId);
        $data = Yii::$app->googleReviews->getRating();
        echo "Refreshed: {$data['rating']}★ from {$data['total']} reviews\n";
    }

    public function actionClear()
    {
        Yii::$app->cache->flush();

        echo "Cache cleared successfully.\n";
    }

	public function  actionUnsubscribe()
	{
		if(Yii::$app->request->get('email'))
		{
			$useremail = Yii::$app->request->get('email');
			if($useremail!='')
			{	
				$query = "update  newsletter set status = '0' 
							where email ='".$useremail."'";
				Yii::$app->db->createCommand($query)->execute();
				Yii::$app->session->setFlash('success', 'You have been successfully removed from our mailing list.');				
				return $this->redirect('index');
			}
			
		}	
		
	}
	
	// public function actionFaq()
	// {
	// 	return $this->redirect(Yii::$app->homeUrl.'#faq');
	// }

    public function actionGallery()
	{
        $galleryImages = PhotoGallery::find()->where(['status' => 1])->orderBy(['id' => SORT_DESC])->limit(6)->all();
        $allGalleryImages = PhotoGallery::find()->where(['status' => 1])->orderBy(['id' => SORT_DESC])->all();

        return $this->render('gallery',array('galleryImages' => $galleryImages,'allGalleryImages' => $allGalleryImages));
    //    return $this->render('faq');
	}

    public function actionFaq()
	{
       return $this->render('faq');
	}
    /**
     * Logs in a user.
     *
     * @return mixed
     */
    public function actionLogin()
    {
		
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
		
		if(Yii::$app->request->post())
		{	
	
			$username = $_POST['LoginForm']['username'];
			$checkuserdata = User::findByUsername($username);

			if ($checkuserdata === null) {
			// User not found
				Yii::$app->session->setFlash('error', 'Username not found. Please check your username or register if you are a new user.');
				//return $this->redirect('request-password-reset'); // Or redirect to a different page if appropriate
				return $this->render('login', [
					'model' => $model,
				]);

			}

			if (!$checkuserdata->password_hash) {
				// User found but no password hash
				Yii::$app->session->setFlash('error', 'Sorry but our new website has an updated encryption, so we were unable to migrate your old password. Please reset your password with your registered email.');
				return $this->redirect('request-password-reset');
			}				
		}
		
       if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        } 
      
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logs out the current user.
     *
     * @return mixed
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
	
	 public function actionChangepassword()
    {
		
        if (Yii::$app->user->isGuest) {
            return $this->goHome();
        }

		/* $user_id = Yii::$app->user->id;
		
		
		$userModel =  User::findIdentity($user_id);
		
		echo $userModel->validatePassword('Kishan@1947');
		echo "test"; */
		//echo $userModel->getPassword();
		//echo $userModel->encrypting('Kishan@1947');
		///echo $userModel->password_hash;
		
		
		 $model = new ChangePassword();
        if ($model->load(Yii::$app->request->post()) && $model->updatepassword()) {
            Yii::$app->session->setFlash('success', 'Your password has been changed successfully.');
           // return $this->goHome();
		   return $this->render('changepassword', [
				'model' => $model,
			]);
        }
		
		return $this->render('changepassword', [
            'model' => $model,
        ]);
    }

    /**
     * Displays contact page.
     *
     * @return mixed
     */
    // public function actionContact()
    // {	
	
    //     $model = new ContactForm();
       
    //     $honeypot = Yii::$app->request->post('website');
    //     if (!empty($honeypot)) {
    //        return $this->redirect(Yii::$app->homeUrl);
    //     }

		
    //     if ($model->load(Yii::$app->request->post()) && $model->validate()) {
			
			
    //         //if ($model->sendEmail(Yii::$app->params['adminEmail'])) 
	// 		if(Yii::$app->request->post())	
	// 		{
	// 			$model->sendEmail($_POST['ContactForm']['name'],$_POST['ContactForm']['email'],$_POST['ContactForm']['message']);
			
			
	// 			// save in contact 
			
	// 			$cmodel = new ContactUs();
	// 			//$cmodel->load();
	// 			$pname ='';
	// 			if($_POST['pname']!='')
	// 			{	
	// 				$pname = 'Product Enquiry for '.$_POST['pname'].":
	// 			";
	// 			}
	// 			$cmodel->name=$_POST['ContactForm']['name'];
	// 			$cmodel->email=$_POST['ContactForm']['email'];
	// 			$cmodel->message=$pname.$_POST['ContactForm']['message'];		
	// 			$cmodel->phone='';		
	// 			$cmodel->ip=Yii::$app->getRequest()->getUserIP();
	// 			$cmodel->save();
    //             Yii::$app->session->setFlash('success', 'Thank you, we have received your message and will get back to you as soon as possible.');
    //         } else {
    //             Yii::$app->session->setFlash('error', 'There was an error sending your message.');
    //         }

			 
	// 		return $this->redirect(Yii::$app->homeUrl.'#contact-success');		
           
    //     }
    //     return $this->render('index');
    // }

    public function actionContact()
    {	
	
        $model = new ContactForm();
       
        $honeypot = Yii::$app->request->post('website');
        if (!empty($honeypot)) {
           return $this->redirect(Yii::$app->homeUrl);
        }

		
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
			
			
            //if ($model->sendEmail(Yii::$app->params['adminEmail'])) 
			if(Yii::$app->request->post())	
			{
				$model->sendEmail($_POST['ContactForm']['name'],$_POST['ContactForm']['email'],$_POST['ContactForm']['message']);
			
			
				// save in contact 
			
				$cmodel = new ContactUs();
				//$cmodel->load();
				$pname ='';
				if($_POST['pname']!='')
				{	
					$pname = 'Product Enquiry for '.$_POST['pname'].":
				";
				}
				$cmodel->name=$_POST['ContactForm']['name'];
				$cmodel->email=$_POST['ContactForm']['email'];
				$cmodel->message=$pname.$_POST['ContactForm']['message'];		
				$cmodel->phone='';		
				$cmodel->ip=Yii::$app->getRequest()->getUserIP();
				$cmodel->save();
                Yii::$app->session->setFlash('success', 'Thank you, we have received your message and will get back to you as soon as possible.');
            } else {
                Yii::$app->session->setFlash('error', 'There was an error sending your message.');
            }

			 
			return $this->redirect(Yii::$app->homeUrl.'#contact-success');		
           
        }
        return $this->render('index');
    }

    public function actionContactPage()
    {	
	
        $model = new ContactForm();
       
        $honeypot = Yii::$app->request->post('website');
        if (!empty($honeypot)) {
           return $this->redirect(Yii::$app->homeUrl);
        }

		
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
			
			
            //if ($model->sendEmail(Yii::$app->params['adminEmail'])) 
			if(Yii::$app->request->post())	
			{
				$model->sendEmail($_POST['ContactForm']['name'],$_POST['ContactForm']['email'],$_POST['ContactForm']['message']);
			
			
				// save in contact 
			
				$cmodel = new ContactUs();
				//$cmodel->load();
				$pname ='';
				if($_POST['pname']!='')
				{	
					$pname = 'Product Enquiry for '.$_POST['pname'].":
				";
				}
				$cmodel->name=$_POST['ContactForm']['name'];
				$cmodel->email=$_POST['ContactForm']['email'];
				$cmodel->message=$pname.$_POST['ContactForm']['message'];		
				$cmodel->phone='';		
				$cmodel->ip=Yii::$app->getRequest()->getUserIP();
				$cmodel->save();
                Yii::$app->session->setFlash('success', 'Thank you, we have received your message and will get back to you as soon as possible.');
            } else {
                Yii::$app->session->setFlash('error', 'There was an error sending your message.');
            }

            return $this->redirect(Yii::$app->urlManager->createUrl(['site/contact-page']) . '#contact-success');	
           
        }
        return $this->render('contact');
    }

    

    // public function actionContactNew()
    // {
    //     // GET request — contact page render karo
    //     if (Yii::$app->request->isGet) {
    //         return $this->render('contact', [
    //             'homeUrl'      => Yii::$app->homeUrl,
    //             'supportEmail' => Yii::$app->params['supportEmail'] ?? Yii::$app->params['adminEmail'],
    //         ]);
    //     }
    //     // POST request — AJAX JSON response
    //     Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    //     // Honeypot check
    //     $honeypot = Yii::$app->request->post('website');
    //     if (!empty($honeypot)) {
    //         return ['success' => false, 'message' => 'Spam detected.'];
    //     }

    //     $model = new ContactForm();

    //     try {
    //         $post = Yii::$app->request->post();
    //         $model->name            = trim($post['name']    ?? '');
    //         $model->email           = trim($post['email']   ?? '');
    //         $model->message         = trim($post['message'] ?? '');
    //         $model->recaptcha_token = $post['recaptcha_token'] ?? '';

    //         if ($model->validate()) {
    //             $pname = '';
    //             if (!empty($post['pname'])) {
    //                 $pname = 'Product Enquiry for ' . strip_tags($post['pname']) . ":\n";
    //             }

    //             $model->sendEmail($model->name, $model->email, $pname . $model->message);

    //             $cmodel          = new ContactUs();
    //             $cmodel->name    = $model->name;
    //             $cmodel->email   = $model->email;
    //             $cmodel->message = $pname . $model->message;
    //             $cmodel->phone   = '';
    //             $cmodel->ip      = Yii::$app->request->userIP;

    //             if (!$cmodel->save(false)) {
    //                 Yii::error('ContactUs save failed: ' . json_encode($cmodel->errors), __METHOD__);
    //             }

    //             return [
    //                 'success' => true,
    //                 'message' => 'Thank you, we have received your message and will get back to you as soon as possible.',
    //             ];
    //         }
    //         return [
    //             'success' => false,
    //             'errors'  => $model->errors,
    //         ];

    //     } catch (\Throwable $e) {
    //         Yii::error($e->getMessage(), __METHOD__);
    //         return [
    //             'success' => false,
    //             'message' => 'Something went wrong. Please try again.',
    //         ];
    //     }
    // }

	 /**
     * Displays about page.
     *
     * @return mixed
     */
    public function actionWhyacp()
    {
				
		$jsonLdData = array(
            'context' => 'http://schema.org',
            'type' => 'Organization',
            'name' => 'Alfriston Camping Park East Sussex UK',
            'image' => 'https://www.alfristoncamping.co.uk/img/logo.png',
            'description' => strip_tags(htmlspecialchars('Alfriston Camping Park A caravan plus camping park in Alfriston, uniquely seperated into two fields, a Family field plus seperate fields for other groups. Family owned for over 20 years. ACP is very proud of their camping park, the service offered for couples, family units, DofE groups, Schools and others'))
                );
         return $this->render('why-acp',array('data' => $jsonLdData));
		
    }
	
	 /**
     * Displays about page.
     *
     * @return mixed
     */
    public function actionFacilities()
    {
		  $jsonLdData = array(
            'context' => 'http://schema.org',
            'type' => 'Organization',
            'name' => 'Alfriston Camping Park East Sussex UK',
            'image' => 'https://www.alfristoncamping.co.uk/img/logo.png',
            'description' => strip_tags(htmlspecialchars('Alfriston Camping Park A caravan plus camping park in Alfriston, uniquely seperated into two fields, a Family field plus seperate fields for other groups. Family owned for over 20 years. ACP is very proud of their camping park, the service offered for couples, family units, DofE groups, Schools and others'))
                );
        
		
        return $this->render('facility',array('data' => $jsonLdData));
    }
	
    /**
     * Displays about page.
     *
     * @return mixed
     */
    public function actionAbout()
    {
        return $this->render('about');
    }

    public function actionBookGlamping()
    {
        return $this->render('book-glamping');
    }

    public function actionGlampingProperty($slug)
    {
        $model = GlampingProperty::findOne(['slug' => $slug, 'status' => 1]);

        if (!$model) {
            throw new NotFoundHttpException('The requested Glamping Property does not exist.');
        }

        $relatedProperties = GlampingProperty::find()
            ->where(['status' => 1])
            ->andWhere(['!=', 'id', $model->id])
            ->orderBy('id DESC')
            ->all();

        return $this->render('glamping-property', [
            'model' => $model,
            'relatedProperties' => $relatedProperties,
        ]);
    }

    public function actionGlampingListing()
    {
        $model = GlampingListingPage::findOne(['status' => 1]);

        if (!$model) {
            throw new NotFoundHttpException('The requested Glamping Listing does not exist.');
        }

        $glampingProperties = GlampingProperty::find()->where(['status' => 1])->orderBy('id ASC')->all();

        $glampingAllGalleries = GlampingPropertyGallery::find()
            ->joinWith('glampingProperty')
            ->where([
                'glamping_property_gallery.status' => 1,
                'glamping_property.status' => 1,
            ])
            ->orderBy(['glamping_property_gallery.id' => SORT_DESC])
            ->all();


        return $this->render('glamping-listing-page', [
            'model' => $model,
            'glampingProperties' => $glampingProperties,
            'glampingAllGalleries' => $glampingAllGalleries,
        ]);

    }


    public function actionPrivacyPolicy()
    {
        return $this->render('privacy-policy');
    }

    /**
     * Signs user up.
     *
     * @return mixed
     */
    public function actionSignup()
    {
		if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }
		
		
        $model = new SignupForm();
		if(Yii::$app->request->post())
		{
		
			if(strlen($_POST['SignupForm']['username'])<35)
			{	
			
				if ($model->load(Yii::$app->request->post()) && $model->signup()) {
					Yii::$app->session->setFlash('success', 'Thank you for registration. Please check your inbox for verification email.');
				   // return $this->goHome();
				   return $this->render('signup', [
						'model' => $model,
					]);
				}
			}	
        }
		return $this->render('signup', [
            'model' => $model,
        ]);
    }

    /**
     * Requests password reset.
     *
     * @return mixed
     */
    public function actionRequestPasswordReset()
    {
        $model = new PasswordResetRequestForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');

                return $this->render('requestPasswordResetToken', [
					'model' => $model,
				]);
            }
            Yii::$app->session->setFlash('error', 'Sorry, we are unable to reset password for the provided email address.');
        }
        return $this->render('requestPasswordResetToken', [
            'model' => $model,
        ]);
    }

    /**
     * Resets password.
     *
     * @param string $token
     * @return mixed
     * @throws BadRequestHttpException
     */
    public function actionResetPassword($token)
    {
        try {
            $model = new ResetPasswordForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->session->setFlash('success', 'New password saved.');
			/* 	$model = new LoginForm();
			   return $this->render('login', [
				'model' => $model,
			]); */
			
			return $this->redirect('login');			
        }
        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }

    /**
     * Verify email address
     *
     * @param string $token
     * @throws BadRequestHttpException
     * @return yii\web\Response
     */
    public function actionVerifyEmail($token)
    {
        try {
            $model = new VerifyEmailForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }
        if (($user = $model->verifyEmail()) && Yii::$app->user->login($user)) {
            Yii::$app->session->setFlash('success', 'Your email has been confirmed!');
            return $this->goHome();
        }

        Yii::$app->session->setFlash('error', 'Sorry, we are unable to verify your account with provided token.');
        return $this->goHome();
    }

    /**
     * Resend verification email
     *
     * @return mixed
     */
    public function actionResendVerificationEmail()
    {
        $model = new ResendVerificationEmailForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');
                return $this->goHome();
            }
            Yii::$app->session->setFlash('error', 'Sorry, we are unable to resend verification email for the provided email address.');
        }
        return $this->render('resendVerificationEmail', [
            'model' => $model
        ]);
    }
	
	
	public function actionTermsconditions() {
		
        $jsonLdData = array(
            'context' => 'http://schema.org',
            'type' => 'Organization',
            'name' => 'Alfriston Camping Parks Terms and Conditions Camping In Sussex UK',
            'image' => Yii::$app->homeUrl.'/img/logo.png',
            'description' => strip_tags(htmlspecialchars('Alfriston Camping Park A caravan plus camping park in Alfriston, uniquely seperated into two fields, a Family field plus seperate fields for other groups. Family owned for over 20 years. ACP is very proud of their camping park, the service offered for couples, family units, DofE groups, Schools and others'))
                );
        
		  return $this->render('terms_conditions', [
            'data' => $jsonLdData
        ]);
		
    }
	
	public function actionAddremovefromcart()
	{
		 if(isset($_POST) && !empty($_POST)) {  
           $productId = $_POST['productId'];
            $action = $_POST['action'];
			$productdata = new Products;			
			$productdata->setCookieData(array($productId=>$productId), $action);
			echo $CookieSize = $productdata->countCookieSize();
			exit();          
        }
	}	
	
	public function actionSitemap() {
    
       /// $details = Sitemap::model()->findAll(array('condition'=>'active=1'));
	   $details = array();
	   $details = Sitemap::find()->where(['active' => '1'])->All();
	   
        foreach($details as $detail) {

             $priority = ($detail['priority'] !== null && $detail['priority'] !== '')
            ? number_format((float) $detail['priority'], 2)
            : '0.80';

            $lastmod = !empty($detail['last_modified_date'])
            ? date('c', strtotime($detail['last_modified_date']))
            : date('c');

            $this->_sub_map_xml_string .= "\n<url>\n";
            $this->_sub_map_xml_string .= "<loc>".$detail['url']."</loc>\n";
            $this->_sub_map_xml_string .= "<lastmod>".$lastmod."</lastmod>\n";
            $this->_sub_map_xml_string.= "<priority>$priority</priority>";
            $this->_sub_map_xml_string .= "</url>";
        }
        $this->renderSiteMap();
    }
    
    private function renderSiteMap() {
        
       //ob_clean();
        header("Content-Type: application/xml; charset=utf-8");        
        echo $this->getFullSiteMap();
       exit();
    }
    
    private function getFullSiteMap() {
       
        return '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">'.trim($this->_sub_map_xml_string).'</urlset>';
    }


    
}
