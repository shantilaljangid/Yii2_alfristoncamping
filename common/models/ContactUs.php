<?php

namespace common\models;

use Yii;
use yii\data\ActiveDataProvider;

/**
 * This is the model class for table "contact_us".
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property string $message
 * @property string|null $ip
 * @property int $reply_count
 * @property string $create_at
 */
class ContactUs extends \yii\db\ActiveRecord
{
	public $note;
	public $verifyCode;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'contact_us';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'email', 'message'], 'required'], 
            [['message'], 'string'],
            [['reply_count'], 'integer'],
            [['create_at'], 'safe'],
            [['name', 'email', 'phone', 'ip'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'name' => Yii::t('app', 'Name'),
            'email' => Yii::t('app', 'Email'),
            'phone' => Yii::t('app', 'Phone'),
            'message' => Yii::t('app', 'Message'),
            'ip' => Yii::t('app', 'Ip'),
            'reply_count' => Yii::t('app', 'Reply Count'),
            'create_at' => Yii::t('app', 'Created At'),
        ];
    }
	
	public function sentReply($id)
	{
		
		$contact_us_messages = Yii::$app->db->createCommand('select * from contact_us_messages INNER JOIN users
ON contact_us_messages.user_id = users.id where contact_us_messages.contact_id='.$id.' order by contact_us_messages.id asc')->queryAll();
		$html ='';
		$i=0;
		foreach($contact_us_messages as $row) {
			$i++;
			$html .= "<tr class = 'message-tbl-row'>";
			$html .= "<td>";
			$html .= $i;
			$html .= "</td>";				
			$html .= "<td>";
			$html .= $row['message'];
			$html .= "</td>";			
			$html .= "<td>";
			$html .= $row['username'];
			$html .= "</td>";
			$html .= "<td>";
			$html .= $row['created_at'];
			$html .= "</td>";
			$html .= "</tr>";
			
			
		}
		if($html!='')
		{
			return "<table width='90%' class='message-tbl' style='border:1px solid #c2c2c2;margin:5px;'><tr class = 'message-tbl-head'><td><b>No.</b></td><td><b>Message</b></td><td><b>Sender</b></td><td><b>Date</b></td></tr>".$html."</table>";
		}	
		return $html;
		
	}

}
