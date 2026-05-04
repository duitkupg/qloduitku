<?php

class QloDuitkuCallbackModuleFrontController extends ModuleFrontController
{
    public $ssl = true;
    public $display_column_left = false;

    /**
     * @see FrontController::initContent()
     */
    public function initContent()
    {
        parent::initContent();

        $this->module->addLogInfo("Callback Initiated : " . json_encode(Tools::getAllValues()));
        $merchantCode = Tools::getValue('merchantCode');
        $amount = Tools::getValue('amount');
        $merchantOrderId = Tools::getValue('merchantOrderId');
        $signature = Tools::getValue('signature');
        $additionalParam = Tools::getValue('additionalParam');
        $additionalParam = urldecode($additionalParam);
        $additionalParamJson = json_decode($additionalParam);
        $currencyId = $additionalParamJson->currencyId;
        $customerSecureKey = $additionalParamJson->customerSecureKey;
        $this->module->addLogInfo(strval($currencyId));
        $this->module->addLogInfo(strval($customerSecureKey));

        
        if(!empty($merchantCode) && !empty($amount) && !empty($merchantOrderId) && !empty($signature))
        {
            $stringToSign = $merchantCode . $amount . $merchantOrderId;
            $hashedString = hash_hmac('sha256',$stringToSign,Configuration::get('apiKey'));

            if($signature == $hashedString)
            {
                $this->module->addLogInfo("Callback validated");
                // Only update if not already paid
                $order = new Order($merchantOrderId);
                if ($order->current_state != Configuration::get('PS_OS_PAYMENT_ACCEPTED')) {
                    $history = new OrderHistory();
                    $history->id_order = (int) $order->id;
                    $history->changeIdOrderState((int) Configuration::get('PS_OS_PAYMENT_ACCEPTED'), $order, false);
                    $history->addWithemail(true); // sends email to customer
                    $this->module->addLogInfo("Order status updated to Payment Accepted");
                } else {
                    $this->module->addLogInfo("Order already in Payment Accepted status");
                }
            }
            else
            {
                $this->module->addLogWarning("Callback Bad Signature");
            }
        }
        else
        {
            $this->module->addLogWarning("Callback Bad Parameter");
        }

        return;
    }

    
}
