<?php

namespace common\models;
use yii\web\UploadedFile;
use Yii;
use yii\web\Cookie;



/**
 * This is the model class for table "block_booking_details".
 *
 * The followings are the available columns in table 'block_booking_details':
 * @property integer $id
 * @property string $booking_block_date
 * @property string $create_at
 */
class Products extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'products';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['product_title', 'product_description', 'product_highest_price', 'product_lowest_price','in_stock','is_new','quantity','is_sale','product_slug'], 'required'],
			[['orderNo','in_stock','is_new','quantity','is_sale'], 'integer'],
			[['id', 'product_title', 'product_description', 'product_highest_price', 'product_lowest_price', 'product_status', 'date_created'], 'safe'],
            [['product_title', 'product_description', 'meta_title', 'meta_description','meta_keywords','product_slug'], 'string', 'max' => 255],
			//[['product_image'], 'file', 'skipOnEmpty' => false, 'extensions' => 'png, jpg'],
        ];
    }
	
	 public function upload()
    {
		///public_html/backend/web/uploads
		$uploadDir = Yii::getAlias('@webroot/uploads/');
	
		
		if(isset($this->product_image->baseName))
		{	
			$datafff =  $this->product_image->saveAs($uploadDir . $this->product_image->baseName .time(). '.' . $this->product_image->extension);
			if($this->product_image->baseName)
				return $this->product_image->baseName .time(). '.' . $this->product_image->extension;
			else
				return "";	
		}
		else
		{
			return "";
		}	
		
    }
	
	/**
	 * @return array relational rules.
	 */
	public function relations() {
	    
		return array(
		  'user'=>array(self::BELONGS_TO, 'User', 'user_id'),
		);
	}
	
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'product_title' => Yii::t('app', 'Title'),			
            'product_slug' => Yii::t('app', 'Product Slug'),
            'product_description' => Yii::t('app', 'Description'),
            'product_highest_price' => Yii::t('app', 'Highest Price'),
            'product_lowest_price' => Yii::t('app', 'Lowest Price'),
            'product_image' => Yii::t('app', 'Product Image'),
            'product_status' => Yii::t('app', 'Status'),
            'orderNo' => Yii::t('app', 'Order No'),
            'meta_title' => Yii::t('app', 'Meta Title'),
            'meta_description' => Yii::t('app', 'Meta Description'),
            'meta_keywords' => Yii::t('app', 'Meta Keywords'),
            'in_stock' => Yii::t('app', 'Stock Status'),
            'is_new' => Yii::t('app', 'Is New'),
            'is_sale' => Yii::t('app', 'Is Sale'),
            'date_created' => Yii::t('app', 'Created')
        ];
    }
	
	 public function setCookieData($arr, $action) {


/* $cookies = Yii::$app->response->cookies; 
   // add a new cookie to the response to be sent 
   $cookies->add(new \yii\web\Cookie([ 
      'name' => 'language', 
      'value' => 'ru-RU', 
   ])); 


$cookies = Yii::$app->request->cookies; 
   // get the "language" cookie value 
   // if the cookie does not exist, return "ru" as the default value 
echo  $language = $cookies->getValue('language', 'ru'); 
   
   
echo "test"; */
      /*  $cookiedata = $this->getAllCookieData();
	   //$cookiedata = array();
        if ($cookiedata == null) {
            $cookiedata = array();
        }*/
		$cookiedata = $this->getAllCookieData();
		
        foreach ($arr as $name => $value) {
            if ($action == "remove") {
                unset($cookiedata[$name]);
            } else {
                $cookiedata[$name] = $value;
            }
        }  
		//$cookiedata =array();
		
		$cookies = Yii::$app->response->cookies;
		
		// add a new cookie to the response to be sent
		$cookies->add(new \yii\web\Cookie([
			'name' => 'product',
			'value' => serialize($cookiedata),
			'expire' => time() + (60 * 60 * 24),
			'httpOnly' => false
		]));


		
	
		/* $cookie = new Cookie([
			'name' => 'product',
			'value' => serialize($cookiedata),
			'expire' => time() + (60 * 60 * 24),
		]);
		Yii::$app->getResponse()->getCookies()->add($cookie); */
		
		/* echo $formdata = \Yii::$app->getRequest()->getCookies()->getValue('product');
		
		echo unserialize($formdata);
		exit(); */
		

       /*  $cookie = new CHttpCookie('product', serialize($cookiedata));
        $cookie->expire = time() + (60 * 60 * 24);
        Yii::app()->request->cookies['product'] = $cookie; */
    }
	public function getAllCookieData() {	
		
		
		$cookies = Yii::$app->request->cookies;
		
		$cookiesk = $cookies->get('product');
		
		
		 if ($cookiesk!=null) {
            $formdata = $cookies->get('product');
            if ($formdata != '') {
                return unserialize($formdata);
            } else {
                return array();
            }
        } else {
            return null;
        }
		
		
		
    }
	
	 public function countCookieSize() {

        $cookies = $this->getCookieData();
		
		
		
        if(!empty($cookies)) {
            return count($cookies);
        }else {
            return 0;
        }
    }
	
	 private function getCookieData() {

        $cookiedata = $this->getAllCookieData();
        if ($cookiedata != null) {
            return $cookiedata;
        }
        return "";
    }
}
