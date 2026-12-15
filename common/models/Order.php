<?php

namespace common\models;

use Yii;
use common\models\Booking_Prices;
use common\models\Products;
use common\models\ProductPayment;


/**
 * This is the model class for table "orders".
 *
 * The followings are the available columns in table 'orders':
 * @property integer $id
 * @property string $create_at
 */
class Order extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'orders';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'product_id'], 'required'],			
			[['id', 'user_id', 'product_id', 'payment_id', 'create_at'], 'safe'],
            
        ];
    }
	
	/**
	 * @return array relational rules.
	 */
	public function relations() {
	    
		 return array(
            'user'=>array(self::BELONGS_TO, 'User', 'user_id'),
            'product'=>array(self::BELONGS_TO, 'Product', 'product_id'),
            'productPayment'=>array(self::BELONGS_TO, 'ProductPayment', 'payment_id'),
        );
	}
	
	public function getProduct()
    {
        // a customer has many comments
        return $this->hasOne(Products::class, ['id' => 'product_id']);
    }
	public function getProductPayment()
    {
        // a customer has many comments
        return $this->hasOne(ProductPayment::class, ['id' => 'payment_id'])->orderBy(['id' => 'desc']);
    }
	
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'user_id' => Yii::t('app', 'User'),
            'product_id' => Yii::t('app', 'Product'),
            'payment_id' => Yii::t('app', 'Payment'),
            'create_at' => Yii::t('app', 'Create At')
        ];
    }
	public function getuseremail($id)
    {
         $model = Users::find()->where(["id" => $id])->one();
		if(!empty($model)){
			return $model->email;
		}
    }
	public function getPaymenthistorymyaccount($id=null) {
        
		$get_payment = ProductPayment::find()
						->where(['order_id' => $id])
						->asArray()
						->all();	
		$totalPaid = 0;
		$totalhtml = '<table class="bptmts"><tr ><td>&nbsp;</td><td><b>Transaction Number</b></td><td><b>Amount</b></td><td><b>Payment Status</b></td><td><b>Payment Date</b></td></tr>';
		$ij=0;
			foreach ($get_payment as $dataitem) {
				$ij++;
				$totalhtml .= "<tr><td>".$ij.".</td><td>".$dataitem['transaction_number']."</td>";
				$totalhtml .= "<td>£".$dataitem['payment_amount']."</td>";
				$totalhtml .= "<td>".$dataitem['payment_status']."</td>";
				$totalhtml .= "<td>".date('Y-m-d h:i A',strtotime($dataitem['payment_date']))."</td></tr>";
				
				$totalPaid =  $totalPaid + $dataitem['payment_amount'];
				
			}		
			if($totalPaid>0)
			{	
				//$totalhtml .= "<tr><td>&nbsp;</td><td><b>Total Paid</b></td>";
				//$totalhtml .= "<td colspan='3'><b>£".$totalPaid."</b></td></tr></table>";	
				$totalhtml .= "</table>";	
				return $totalhtml;	
			}	
			return 'No Data Found';
			
	}				
	
	public function getorderitemdata($orderid, $product_id)
    {
		if($product_id == 0)
		{	
			$post = Yii::$app->db->createCommand('SELECT order_items.*, products.product_image  FROM order_items INNER JOIN products ON products.id = order_items.product_id WHERE order_items.order_id='.$orderid)
			   ->queryAll();
			if($post)
				return $post;
			else
				return array();
		}
		else
		{
			$post = Yii::$app->db->createCommand('SELECT product_title FROM products WHERE id='.$product_id)
			   ->queryOne();
			
			if(!empty($post)){
				return $post['product_title'];
			}
			return '';
		}	
    }
	
	
	public function getproductdata($orderid,$id)
    {
		if($id==0)
		{	
			$post = Yii::$app->db->createCommand('SELECT order_items.*, products.product_image  FROM order_items INNER JOIN products ON products.id = order_items.product_id WHERE order_items.order_id='.$orderid)
           ->queryAll();
			if($post)
			{	
				$myhml =  '<div class="order-items">';
							$i=0;
							foreach($post as $oitems)
							{ 
								$i++;
								$myhml .= '<div class="item-row-product"><div class="item-name">'.$i.'.&nbsp; '.$oitems['product_title'].'</div><div class="item-name">Qty: '.$oitems['ordered_qty'].'&nbsp;&nbsp;&nbsp;&nbsp;Total Price: &pound;'.$oitems['row_total'].'</div></div>';
								
							
							} 
				$myhml .='</div>';
			
				return $myhml;
			}
			else
				return '';
		}
		else
		{	
         //$model = Products::find()->where(["id" => $id])->one();
		 
			$post = Yii::$app->db->createCommand('SELECT product_title FROM products WHERE id='.$id)
			   ->queryOne();
			
			if(!empty($post)){
				return "<b>".$post['product_title']."</b>";
			}
			return '';
		}
    }
	
	public function getproductname($id)
    {
		
         //$model = Products::find()->where(["id" => $id])->one();
		 
		 $post = Yii::$app->db->createCommand('SELECT product_title FROM products WHERE id='.$id)
           ->queryOne();
		
		if(!empty($post)){
			return "<b>".$post['product_title']."</b>";
		}
		return '';
    }
	public function gettransactionnumber($id)
    { 
		$post = Yii::$app->db->createCommand('SELECT transaction_number FROM product_payments WHERE id='.$id)
           ->queryOne();
		
		if(!empty($post)){
			return $post['transaction_number'];
		}
		
      return '';
    }
	public function getpaymentamount($id)
    { 
		$post = Yii::$app->db->createCommand('SELECT payment_amount FROM product_payments WHERE id='.$id)
           ->queryOne();
		
		if(!empty($post)){
			return $post['payment_amount'];
		}
		
      return '';
    }
	
}
