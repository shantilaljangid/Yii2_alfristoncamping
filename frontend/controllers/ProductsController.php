<?php

namespace frontend\controllers;

use common\models\Products;
use common\models\ProductsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use common\models\Bookings;
use yii\base\ErrorException;
use common\models\Packages;
use yii;
use yii\base\InvalidArgumentException;
use yii\web\BadRequestHttpException;
use yii\filters\AccessControl;
use yii\web\UploadedFile;
use common\models\User;
/**
 * ProductsController implements the CRUD actions for Products model.
 */
class ProductsController extends Controller
{
     /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'signup', 'checkout'],
                'rules' => [
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout', 'checkout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    
    /**
     * Finds the Payments model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Payments the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Products::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
    
	public function actionCheckout()
	{
			$product = new Products;
			$CookieSize = $product->countCookieSize();
			$productInCookie = $product->getAllCookieData();
			$productsdata = array();
			if($CookieSize>0)
			{				
				$itemarray=array();
				foreach($productInCookie as $key=>$value)
				{
					$itemarray[] = $key;
				}

				$productsdata = Products::find()->where(['in', 'id', $itemarray])->all();
				
			}
			
			$user_id = Yii::$app->user->id;
			$userModel =  User::findIdentity($user_id);
		
		
			return $this->render('checkout', [
				'model' => $productsdata,
				'productInCookie' => $productInCookie,
				'cookieSize' => $CookieSize,
				'userModel' => $userModel
			]);
	}
	
	
	public function actionDetail($product_id = null)
	{
		if (!empty($product_id) || $product_id != null) {
			 
			$product = new Products;
			$CookieSize = $product->countCookieSize();
			$productInCookie = $product->getAllCookieData();
		
            $products = Products::find()->where(['id' => $product_id])->one();
			
			//$query = "SELECT * from products where user_id IS NULL ORDER BY RAND() LIMIT 4";
			//$recommended = Yii::app()->db->createCommand($query)->queryAll();
       
			$recommended = Yii::$app->db->createCommand('SELECT * from products ORDER BY RAND() LIMIT 4')->queryAll();	
			$metadata = array("title" => 'test', "description" => 'descriptionsdfs ');
			return $this->render('product-detail', [
				'model' => $products,
				'productInCookie' => $productInCookie,
				'recommended'=>$recommended,
				'metadata'=>$metadata,
				
			]);
        } else {
            $this->redirect('campingproducts');
        } 
	}
	
	
	private function array_to_attributes($array_attributes) {
        
        $attributes_array = array();
        if(isset($array_attributes) && !empty($array_attributes)) {
            foreach ($array_attributes as $attribute => $value) {
                array_push($attributes_array, $value);
            }
        }
        return $attributes_array;
    }
	
    public function actionCampingproducts()
	{
		
		$product = new Products;
       // $cookieData = $product->getAllCookieData();
        $CookieSize = $product->countCookieSize();
        $productInCookie = $product->getAllCookieData();
			
		$Products =  Products::find()->where(['product_status' => 'active'])->orderBy('orderNo asc')->All();
		
		return $this->render('product-list', [
            'model' => $Products,
			'productInCookie' => $productInCookie
        ]);
	}
	 public function actionCreatereview()
	{
	
		$model = new Products();
		
		$user_image='';
		
		if ($this->request->isPost && isset($_FILES['Products']['name']['user_image'])) 
		{	$model->user_image = UploadedFile::getInstance($model, 'user_image');
			$user_image = $model->upload();			
        }  
		$camping_image='';
		
		if ($this->request->isPost && isset($_FILES['Products']['name']['camping_image'])) 
		{	$model->camping_image = UploadedFile::getInstance($model, 'camping_image');
			$camping_image = $model->uploadcampingimg();			
        }
		
		if ($this->request->isPost) {
		
           if ($model->load($this->request->post())) 
			{
				// echo $user_image . $camping_image;
				
				$model->user_image = $user_image;
				$model->camping_image = $camping_image;
				
				
				$model->save();
				
                Yii::$app->session->setFlash('success', 'Thank you for reviewing us. Your review will be published after admin approval.');
            }
        }
		
		
		return $this->render('createreview', [
            'model' => $model,
        ]);
		
	
	}
	
	public function actionAddremovefromcart()
	{
	
	
		 if(isset($_GET) && !empty($_GET)) {  
           $productId = $_GET['pid'];
            $action = $_GET['action'];
            $qty = $_GET['qty'];
			$productdata = new Products;			
			$productoption = array('id'=>$productId,'qty'=>$qty);
			$productdata->setCookieData(array($productId=>$productoption), $action);
			$CookieSize = $productdata->countCookieSize();
			if($action == 'remove')
				Yii::$app->session->setFlash('success', 'Item has been removed fron Cart.');
			else
				Yii::$app->session->setFlash('success', 'Item has been added in Cart.');
			
			if($_GET['frm']=='checkout' && $action == 'add')
				Yii::$app->session->setFlash('success', 'Item quantity has been updated in Cart.');
			
			if($_GET['frm']=='list')
				$this->redirect('campingproducts');
			elseif($_GET['frm']=='checkout')
				$this->redirect('checkout');
			else
				$this->redirect('detail?product_id='.$productId);
          
        }
	}
	
}