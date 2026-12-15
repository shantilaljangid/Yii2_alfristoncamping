<?php

namespace common\models;

use Yii;
use common\models\Booking_Prices;
use common\models\Payments;
use common\models\Packages;


/**
 * This is the model class for table "bookings".
 *
 * @property int $id
 * @property int $booking_price_id
 * @property string $visit_date
 * @property string $return_date
 * @property int $number_of_adults
 * @property int|null $number_of_under_15
 * @property int|null $number_of_under_5
 * @property int $no_of_dogs
 * @property string $booking_person_first_name
 * @property string $booking_person_last_name
 * @property string $booking_person_email
 * @property string|null $payment_status
 * @property int $booking_status
 * @property int $anpr_meeting_status
 * @property string|null $additional_notes
 * @property string $phone
 * @property string|null $car_reg1  vehicle registration for the ANPR gate
 * @property string|null $car_reg2  second vehicle (optional)
 * @property int $is_d_of_e
 * @property int $is_adult
 * @property int $is_seen
 * @property string $date_requested
 */
class Bookings extends \yii\db\ActiveRecord
{
	public $total;
    public $vat;
    public $note;
    public $compareAOp;
    public $compareROp;
	 public $depositbooking;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'bookings';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['is_d_of_e', 'visit_date', 'return_date', 'number_of_adults', 'booking_person_first_name', 'booking_person_last_name', 'booking_person_email', 'phone'], 'required'],
            [['booking_price_id', 'number_of_adults', 'number_of_under_15', 'number_of_under_5', 'no_of_dogs', 'booking_status', 'is_d_of_e', 'is_adult', 'is_seen','anpr_meeting_status'], 'integer'],
            ['anpr_meeting_status', 'in', 'range' => [0, 1]],
            [['id','visit_date', 'return_date', 'date_requested'], 'safe'],
            [['booking_person_first_name', 'booking_person_last_name', 'booking_person_email', 'payment_status', 'additional_notes', 'phone'], 'string', 'max' => 255],
            ['is_seen', 'validateIsSeen'],
            ['return_date', 'validateReturnDate'],
            [['fire_pits'], 'safe'],
            [['logs'], 'safe'],
            [['is_adult'], 'required', 'message' => 'Please choose Yes to confirm.'],
            
            // ANPR gate: vehicle registrations
            [['car_reg1', 'car_reg2'], 'filter', 'filter' => [\common\helpers\PlateHelper::class, 'normalise'] ],

            [['car_reg1', 'car_reg2'], 'string',
                'min' => 2,
                'max' => 8,
                'tooShort' => 'Please enter a valid registration.',
                'tooLong' => 'Please enter a valid registration.',
                'skipOnEmpty' => true,
            ],

            // First vehicle registration is required for new frontend and backend bookings
            ['car_reg1', 'required',
                'message' => 'Please enter your vehicle registration so the gate opens for you.',
                'when' => function ($model) {
                    return $model->isNewRecord;
                },
                'whenClient' => 'function () { return true; }',
            ],

            // Second registration is optional, but must be different from the first
            ['car_reg2', 'compare',
                'compareAttribute' => 'car_reg1',
                'operator' => '!=',
                'skipOnEmpty' => true,
                'message' => 'Second vehicle must be different from the first.',
            ],


            // Adjusted rule
            /* ['is_seen', function ($attribute, $params, $validator) {
                $currentDate = date('Y-m-d');
                $visitDate = date('Y-m-d', strtotime($this->visit_date));

                if($currentDate != $visitDate) {
                    $this->addError($attribute, 'Can only change on the day of arrival.');
                }

            }, 'skipOnEmpty' => false], */
        ];
    }
    /**
     * ANPR gate: booking_status = 1 opens the barrier, so on the public website it can never
     * come from a submitted form. Code (payment callback, admin) still sets it directly.
     */
    public function load($data, $formName = null)
    {
        if (Yii::$app->id === 'app-frontend') {
            $scope = $formName === null ? $this->formName() : $formName;
            if ($scope === '') {
                unset($data['booking_status'], $data['payment_status']);
            } elseif (isset($data[$scope]) && is_array($data[$scope])) {
                unset($data[$scope]['booking_status'], $data[$scope]['payment_status']);
            }
        }
        return parent::load($data, $formName);
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'booking_price_id' => Yii::t('app', 'Booking Price ID'),
            'visit_date' => Yii::t('app', 'Arriving Date'),
            'return_date' => Yii::t('app', 'Leaving Date'),
            'number_of_adults' => Yii::t('app', 'Number Of Adults'),
            'number_of_under_15' => Yii::t('app', 'Number Of Under 15'),
            'number_of_under_5' => Yii::t('app', 'Number Of Under 5'),
            'no_of_dogs' => Yii::t('app', 'No Of Dogs'),
            'booking_person_first_name' => Yii::t('app', 'Booking Person First Name'),
            'booking_person_last_name' => Yii::t('app', 'Booking Person Last Name'),
            'booking_person_email' => Yii::t('app', 'Booking Person Email'),
            'payment_status' => Yii::t('app', 'Payment Status'),
            'booking_status' => Yii::t('app', 'Booking Status'),
            'additional_notes' => Yii::t('app', 'Additional Notes'),
            'phone' => Yii::t('app', 'Phone'),
            'car_reg1' => Yii::t('app', 'Vehicle Registration'),
            'car_reg2' => Yii::t('app', 'Second Vehicle Registration'),
            'anpr_meeting_status' => Yii::t('app', 'Meeting Status'),
            'is_d_of_e' => Yii::t('app', 'DofE'),
            'is_adult' => Yii::t('app', 'Is Adult'),
            'is_seen' => Yii::t('app', 'Seen'),
            'date_requested' => Yii::t('app', 'Date Requested'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return BookingsQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new BookingsQuery(get_called_class());
    }
	
	public function getBookingPrices()
    {
        // a customer has many comments
        return $this->hasOne(Booking_Prices::class, ['id' => 'booking_price_id']);
    }
	public function getBookingPayment()
    {
        // a customer has many comments
        return $this->hasMany(Payments::class, ['booking_id' => 'id'])->orderBy(['id' => 'desc']);
    }
	
	
    public static function fetchAndProcess($startDate, $endDate)
    {
        return self::find()
            ->where(['between', 'visit_date', $startDate, $endDate])
            ->andWhere(['booking_status'=>1])
            ->orderBy('visit_date')
            ->all();
    }
    public function getTotalNumber()
    {
        $adults = !empty($this->number_of_adults) ? $this->number_of_adults : 0;
        $under_15 = !empty($this->number_of_under_15) ? $this->number_of_under_15 : 0;
        $under_5 = !empty($this->number_of_under_5) ? $this->number_of_under_5 : 0;

        return $adults + $under_15 + $under_5;
    }
    public function calculateFinalTotal($booking_price_id=null) {
        $year = date('Y', strtotime($this->visit_date));
        switch ($year) {
            case 2017:
                $booking_prices = Booking_prices::find()->where(['id' => 1]) ->one();
                break;
            case 2018:
                $booking_prices = Booking_prices::find()->where(['id' => 2]) ->one();
                break;
            case 2019:
                $booking_prices = Booking_prices::find()->where(['id' => 3]) ->one();
                break;
            case 2020:
                $booking_prices = Booking_prices::find()->where(['id' => 4]) ->one();
                break;
            case 2021:
                $booking_prices = Booking_prices::find()->where(['id' => 5]) ->one();
                break;
            case 2022:
                $booking_prices = Booking_prices::find()->where(['id' =>  6]) ->one();
                break;
            case 2024:
                $booking_prices = booking_prices::find()->where(['id' => 7]) ->one();
            default:
                $booking_prices = booking_prices::find()->where(['id' => 8]) ->one();
        }
		if($booking_price_id)
			 $booking_prices = booking_prices::find()->where(['id' => $booking_price_id]) ->one();
		 
        $adults = $this->number_of_adults;
        $under15 = $this->number_of_under_15;
        $under5 = $this->number_of_under_5;
        $dogs = $this->no_of_dogs;
        $paid_on_site_web_site = $this->payment_status;

        if($this->is_d_of_e == 1) {
            $vat = $booking_prices->tax;
            $total = (($this->number_of_adults) * ($booking_prices->d_of_e)) +
                (($this->number_of_under_15) * ($booking_prices->d_of_e)) +
                (($this->number_of_under_5) * ($booking_prices->d_of_e));

            $totalDay = (strtotime($this->return_date) - strtotime($this->visit_date)) / (60 * 60 * 24);
            $finalTot = $total*$totalDay;
            $finalTot = $finalTot + ($finalTot * $vat/100);
        } else {
            $adult = $booking_prices->adults;
            $u15 = $booking_prices->u15;
            $u5 = $booking_prices->u5;
            $dogs = $booking_prices->dogs;
            $total = ($this->number_of_adults * $adult) + ($this->number_of_under_15 * $u15) + ($this->number_of_under_5 * $u5) + ($this->no_of_dogs*$dogs);
            $totalDay = (strtotime($this->return_date) - strtotime($this->visit_date)) / (60 * 60 * 24);
            $finalTot = $total*$totalDay;
        }
		
        $paid_on_site_web_site = preg_replace('/\D/', '', $paid_on_site_web_site);
        //turn string paid on site to int number
        $paid_on_site_web_site = (float)$paid_on_site_web_site;
        $paid_on_site_web_site = $paid_on_site_web_site/100;
		
		
		
        // this will be the total that should be collected on campsite.
        $finalTot = $finalTot - $paid_on_site_web_site;
       
        return $finalTot;
    }
    public function beforeSave($insert)
    {
		
        if (parent::beforeSave($insert)) {

            // Save NULL when second vehicle registration is empty
            if (trim((string)$this->car_reg2) === '') {
                $this->car_reg2 = null;
            }

            if ($this->isNewRecord) {
				
				// start get booking price id 				
				$get_booking_prices = Booking_prices::find()
						->select(['id'])
						->where(['status' => 1])
						->orderBy('id desc')
						->asArray()
						->all();	
				foreach ($get_booking_prices as $dataitem) {
					$booking_price_id =  $dataitem['id'];
					break;
				}
				// end  get booking price id 
				
                $this->date_requested = date('Y-m-d H:i:s');
                $this->booking_price_id = $booking_price_id; // setting booking_price_id to 8
                $this->number_of_under_15 = $this->number_of_under_15 ?: 0; // default to 0 if not set
                $this->number_of_under_5 = $this->number_of_under_5 ?: 0; // default to 0 if not set
                $this->no_of_dogs = $this->no_of_dogs ?: 0;
				$this->is_adult = $this->is_adult ?: 0;
                $this->booking_status = $this->booking_status ?? 0; // no longer posted by the website form
            }
            return true;
        }

        return false;
    }
    public function validateIsSeen($attribute, $params)
    {
        $currentDate = strtotime(date('Y-m-d'));
        $visitDate = strtotime($this->visit_date);
        $returnDate = strtotime($this->return_date);
			
        if($currentDate < $visitDate || $currentDate > $returnDate) {
			
			if($this->is_seen!=0)
			{	
            $this->addError($attribute, 'You cannot alter is_seen before the visit date or after the return date.');
			}
        }
    }
	 public function validateReturnDate($attribute, $params)
    {
        $currentDate = strtotime(date('Y-m-d'));
        $visitDate = strtotime($this->visit_date);
        $returnDate = strtotime($this->return_date);

        if($returnDate < $visitDate) {
            $this->addError($attribute, 'You cannot add return date less than visit date.');
			
        }
    }
	
	public function getPaymenthistory($id=null) {
        
		$get_payment = Payments::find()
						->where(['booking_id' => $id])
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
				$totalhtml .= "<td>".date('Y-m-d i:s A',strtotime($dataitem['payment_date']))."</td></tr>";
				
				$totalPaid =  $totalPaid + $dataitem['payment_amount'];
				
			}		
			if($totalPaid>0)
			{	
				$totalhtml .= "<tr><td>&nbsp;</td><td><b>Total Paid</b></td>";
				$totalhtml .= "<td colspan='3'><b>£".$totalPaid."</b></td></tr></table>";	
				return $totalhtml;	
			}	
			return 'No Data Found';
			
	}					
	public function getPaymenthistorymyaccount($id=null) {
        
		$get_payment = Payments::find()
						->where(['booking_id' => $id])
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
	public function getPayment($id=null) {
        
		$get_payment = Payments::find()
						->where(['booking_id' => $id])
						->asArray()
						->all();	
		if($get_payment)
		{	$totalPaid = 0;
			foreach ($get_payment as $dataitem) {
				$totalPaid =  $dataitem['payment_amount'];
				
			}
			$totalPaid = number_format($totalPaid, 2);
			 return $totalPaid;
		}
		else
		{  //pending £256.80
			$bookingModel = Bookings::findOne(['id' => $id]);
			//echo $bookingModel->payment_status;
			 $payment_status = str_replace('pending  £','',$bookingModel->payment_status);
			
			return $payment_status;
		}	
    }


	public function getPackageDetails($id=null) {
      //  Booking_prices::find()->where(['id' => 1]) ->one();
		$PackageModel = Packages::findOne(['id' => $id]);
		$result = $PackageModel->package_description =="Otto" ? true : false;
        return $result;
			
        
    }
	

}
