<?php

namespace common\module\components;

use Yii;
use common\module\models\PaypalSetting;use common\module\components\IpnListener;
use yii\base\Component;

class Paypal extends Component
{
    const PAYPAL_PRODUCTION = 'https://www.paypal.com/cgi-bin/webscr';
    const ENDPOINT_PRODUCTION = 'https://api-3t.paypal.com/nvp';
    const PAYPAL_SANDBOX = 'https://www.sandbox.paypal.com/cgi-bin/webscr';
    const ENDPOINT_SANDBOX = 'https://api-3t.sandbox.paypal.com/nvp';

    public $returnUrl;
    public $cancelUrl;
    public $notifyUrl;
    public $currency = 'GBP';
    public $endPoint;
    public $paypalUrl;
    public $businessEmail;
    public $paypalSandbox;
    public $lastError;
    public $ipnResponse;
    public $ipnData = [];
    public $fields = [];

    public function init()
    {
        parent::init();
    }

    public function customConfig($id)
    {
        if (!PaypalSetting::findOne($id)) {
            $model = new PaypalSetting();
            $model->currency = 'USD';
            $model->save(false);
        }
        $model = PaypalSetting::findOne($id);
        $this->paypalSandbox = (bool)$model->sandbox;
        if ((bool)$model->sandbox === false) {
            $this->paypalUrl = self::PAYPAL_PRODUCTION;
            $this->endPoint = self::ENDPOINT_PRODUCTION;
        } else {
            $this->paypalUrl = self::PAYPAL_SANDBOX;
            $this->endPoint = self::ENDPOINT_SANDBOX;
        }
        $this->returnUrl = Yii::$app->urlManager->createAbsoluteUrl($model->return_url);
        $this->cancelUrl = Yii::$app->urlManager->createAbsoluteUrl($model->cancel_url);
        $this->notifyUrl = Yii::$app->urlManager->createAbsoluteUrl($model->notify_url);
        $this->currency = $model->currency;
        $this->businessEmail = $model->business_email;

        $this->addField('rm', '2');
        $this->addField('cmd', '_xclick');
        $this->addField('business', $this->businessEmail);
        $this->addField('return', $this->returnUrl . '?q=success');
        $this->addField('cancel_return', $this->cancelUrl . '?q=cancel');
        $this->addField('notify_url', $this->notifyUrl);
        $this->addField('currency_code', $this->currency);
    }

    public function test()
    {
        echo 'paypalUrl: ' . $this->paypalUrl . '<br/>';
        echo 'returnUrl: ' . $this->returnUrl . '<br/>';
        echo 'cancelUrl: ' . $this->cancelUrl . '<br/>';
        echo 'notifyUrl: ' . $this->notifyUrl . '<br/>';
        echo 'currency: ' . $this->currency . '<br/>';
        echo 'businessEmail: ' . $this->businessEmail . '<br/>';

        print '<pre>' . print_r($this->fields, 1) . '</pre>';
    }

    public function addField($field, $value)
    {
        $this->fields["$field"] = $value;
    }

    // public function submitPaypalPost()
    // {
    //     ob_start();

    //     $html = "<html>\n";
    //     $html .= "<head><title>Processing Payment...</title></head>\n";
    //     $html .= "<body onLoad=\"document.form.submit();\">\n";
    //     $html .= "<h3>Please wait, your request is being processed...</h3>\n";
    //     $html .= "<form method=\"post\" name=\"form\" action=\"" . $this->paypalUrl . "\">\n";
    //     foreach ($this->fields as $name => $value) {
    //         $html .= "<input type=\"hidden\" name=\"$name\" value=\"$value\">";
    //     }
    //     $html .= "</form>\n";
    //     $html .= "</body></html>\n";

    //     echo $html;

    //     ob_end_flush();
    // }
    public function submitPaypalPost()
    {
        $html = "<html>\n";
        $html .= "<head><title>Processing Payment...</title></head>\n";
        $html .= "<body onLoad=\"document.form.submit();\">\n";
        $html .= "<h3>Please wait, your request is being processed...</h3>\n";
        $html .= "<form method=\"post\" name=\"form\" action=\"" . $this->paypalUrl . "\">\n";
        foreach ($this->fields as $name => $value) {
            $html .= "<input type=\"hidden\" name=\"$name\" value=\"" . htmlspecialchars($value, ENT_QUOTES) . "\">";
        }
        $html .= "</form>\n";
        $html .= "</body></html>\n";

        Yii::$app->response->content = $html;
        Yii::$app->response->format = \yii\web\Response::FORMAT_HTML;
        Yii::$app->end(); // Gracefully ends without causing headers error
    }

    public function notify()
    {		$listener = new IpnListener(); // Make sure you have the IpnListener class available
        $listener->use_curl = false;
        $listener->use_sandbox = $this->paypalSandbox;
        return $listener->processIpn();
    }
}
