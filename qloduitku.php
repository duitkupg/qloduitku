<?php
/**
 * NOTICE OF LICENSE
 *
 * This module is released under the Academic Free License 3.0 (AFL‑3.0).
 * You can find the full license in LICENSE.md.
 *
 * @author KangLeian
 * @copyright 2025 PT Kharisma Catur Mandala
 * @license AFL‑3.0
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

class QloDuitku extends PaymentModule {
    public function __construct()
    {
        $this->name = 'qloduitku';
        $this->version = '1.0.0';
        $this->author = 'Duitku';
        $this->ps_versions_compliancy = array('min' => '1.6', 'max' => _PS_VERSION_);
        $this->bootstrap = true;
        $this->need_instance = 0;
        $this->tab = 'payments_gateways';

        $this->currencies = true;
        $this->currencies_mode = 'checkbox';

        parent::__construct();

        $this->displayName = $this->l('Duitku for Qloapps');
        $this->description = $this->l('Accept payments for your products via Duitku. Through all supported payment channels like Virtual Account, Retail, QRIS, Credit Card, Paylater, etc.');

        $this->confirmUninstall = $this->l('Are you sure you want to uninstall this module?');

        $this->payment_type = OrderPaymentCore::PAYMENT_TYPE_ONLINE;
    }

    public function getContent()
    {
        $html = '';
        $paymentLabel = strval(Tools::getValue('QloduitkuPaymentLabel'));
        if (Tools::isSubmit('submit'.$this->name)) {
            $merchantCode = strval(Tools::getValue('merchantCode'));
            $apiKey = strval(Tools::getValue('apiKey'));
            $environment = strval(Tools::getValue('environment'));
            $expiryPeriod = intval(Tools::getValue('expiryPeriod'));

            if (!$merchantCode ) {
                $this->addLogError('Merchant code is required.');
                $html .= $this->displayError($this->l('Merchant code is required.'));
            }else if (!$apiKey) {
                $this->addLogError('API key is required.');
                $html .= $this->displayError($this->l('API key is required.'));
            }else if (!$expiryPeriod || !Validate::isInt($expiryPeriod) || $expiryPeriod<10 || $expiryPeriod>180) {
                $this->addLogError('Invalid expiry period value. The value should be in number between 10 to 180. It count in minutes.');
                $html .= $this->displayError($this->l('Invalid expiry period value. The value should be in number between 10 to 180. It count in minutes.'));
            } else if (!$paymentLabel) {
                $this->addLogError('Payment label is required.');
                $html .= $this->displayError($this->l('Payment label is required.'));
            } else {
                Configuration::updateValue('QloduitkuPaymentLabel', $paymentLabel);
                Configuration::updateValue('merchantCode', $merchantCode);
                Configuration::updateValue('apiKey', $apiKey);
                Configuration::updateValue('environment', $environment);
                Configuration::updateValue('expiryPeriod', $expiryPeriod);
                $this->addLogInfo('Duitku configuration is updated.');
                $html .= $this->displayConfirmation($this->l('Duitku configuration is updated.'));
            }
        }

        return $html.$this->displayForm();
    }

    public function displayForm()
    {
        // Get default language
        $defaultLang = (int) Configuration::get('PS_LANG_DEFAULT');

        // Declaration env list
        $environments = array(
            array(
                'id' => 'sandbox',
                'name' => $this->l('Sandbox')
            ),
            array(
                'id' => 'production',
                'name' => $this->l('Production')
            )
        );

        // Init Fields form array
        $fieldsForm[0]['form'] = array(
            'legend' => array(
                'title' => $this->l('Duitku credential configurations.'),
            ),
            'input' => array(
                array(
                    'type' => 'text',
                    'label' => $this->l('Payment Label'),
                    'name' => 'QloduitkuPaymentLabel',
                    'required' => true,
                    'hint' => $this->l('This will be displayed on the checkout page.')
                ),
                array(
                    'type' => 'text',
                    'label' => $this->l('Merchant Code'),
                    'name' => 'merchantCode',
                    'size' => 20,
                    'required' => true,
                    'hint' => $this->l('Your Duitku merchant code.')
                ),
                array(
                    'type' => 'text',
                    'label' => $this->l('API Key'),
                    'name' => 'apiKey',
                    'required' => true,
                    'hint' => $this->l('Your Duitku API Key, should be came as a pairs with merchant code.')
                ),
                array(
                    'type' => 'select',
                    'label' => $this->l('Environment'),
                    'name' => 'environment',
                    'required' => true,
                    'class' => 'chosen',
                    'options' => array(
                        'query' => $environments,
                        'id' => 'id',
                        'name' => 'name'
                    ),
                    'hint' => $this->l('Environment that align with your Duitku credentials.')
                ),
                array(
                    'type' => 'text',
                    'label' => $this->l('Expiry Period'),
                    'name' => 'expiryPeriod',
                    'required' => true,
                    'hint' => $this->l('Number in minutes. Range 10 to 180.'),
                )
            ),
            'submit' => array(
                'title' => $this->l('Save'),
                'class' => 'btn btn-default pull-right'
            )
        );

        $helper = new HelperForm();

        // Module, token and currentIndex
        $helper->module = $this;
        $helper->name_controller = $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->currentIndex = AdminController::$currentIndex.'&configure='.$this->name;

        // Language
        $helper->default_form_language = $defaultLang;
        $helper->allow_employee_form_lang = $defaultLang;

        // Title and toolbar
        $helper->title = $this->displayName;
        $helper->show_toolbar = true;        // false -> remove toolbar
        $helper->toolbar_scroll = true;      // yes - > Toolbar is always visible on the top of the screen.
        $helper->submit_action = 'submit'.$this->name;
        $helper->toolbar_btn = array(
            'save' => array(
                'desc' => $this->l('Save'),
                'href' => AdminController::$currentIndex.'&configure='.$this->name.'&save'.$this->name.
                '&token='.Tools::getAdminTokenLite('AdminModules'),
            ),
            'back' => array(
                'href' => AdminController::$currentIndex.'&token='.Tools::getAdminTokenLite('AdminModules'),
                'desc' => $this->l('Back to list'),
            )
        );

        // Load current value
        $helper->fields_value['QloduitkuPaymentLabel'] = Configuration::get('QloduitkuPaymentLabel');
        $helper->fields_value['merchantCode'] = Configuration::get('merchantCode');
        $helper->fields_value['apiKey'] = Configuration::get('apiKey');
        $helper->fields_value['environment'] = Configuration::get('environment');
        $helper->fields_value['expiryPeriod'] = Configuration::get('expiryPeriod');

        return $helper->generateForm($fieldsForm);
    }

    public function install()
    {
        if (!parent::install()
            || !$this->registerHook('displayPayment')
            || !$this->registerHook('actionFrontControllerSetMedia')
            || !$this->registerHook('displayOrderDetail')
            || !$this->registerHook('displayOrderConfirmation')
        ) {
            $this->addLogError("Duitku module install failed");
            return false;
        }

        Configuration::updateValue('QloduitkuPaymentLabel', 'Online Payment by Duitku');
        $this->addLogInfo("Duitku module successfully installed.");
        return true;
    }

    public function uninstall()
    {
        if (!parent::uninstall()
            || !Configuration::deleteByName('QloduitkuPaymentLabel')
            || !Configuration::deleteByName('merchantCode')
            || !Configuration::deleteByName('apiKey')
            || !Configuration::deleteByName('environment')
            || !Configuration::deleteByName('expiryPeriod')
        ) {
            $this->addLogError("Duitku module uninstall failed");
            return false;
        }

        $this->addLogInfo("Duitku module successfully uninstalled.");
        return true;
    }

    public function hookDisplayPayment($params)
    {
        if (!$this->active) {
            return;
        }

        if (!$this->checkCurrency($params['cart'])) {
            return;
        }

        $this->smarty->assign(array(
            'payment_label' => Configuration::get('QloduitkuPaymentLabel'),
            'this_path' => $this->_path,
            'this_path_bw' => $this->_path,
            'this_path_ssl' => Tools::getShopDomainSsl(true, true).__PS_BASE_URI__.'modules/'.$this->name.'/'
        ));
        
        return $this->display(__FILE__, 'payment.tpl');
    }

    public function hookActionFrontControllerSetMedia($params)
    {
        //Add image through style css file
        $this->context->controller->addCSS($this->_path.'views/css/front/qloduitku.css');
    }

    public function hookDisplayOrderDetail($params)
    {
        /** @var Order $order */
        $order = $params['order'];

        if (!Validate::isLoadedObject($order)) {
            return;
        }

        // Only show button for your module's orders and specific status
        if (
            $order->module !== $this->name 
            || ( 
                $order->getCurrentState() != ConfigurationCore::get('_PS_OS_PROCESSING_')
                && $order->getCurrentState() != ConfigurationCore::get('PS_OS_AWAITING_PAYMENT')
                )
        ) {
            return;
        }

        $retryUrl = $this->context->link->getModuleLink(
            $this->name,
            'retry',
            ['id_order' => $order->id],
            true
        );

        $this->context->smarty->assign([
            'retry_url' => $retryUrl,
        ]);

        return $this->display(__FILE__, 'retry.tpl');
    }
    
    public function hookDisplayOrderConfirmation($params)
    {
        /** @var Order $order */
        $order = $params['objOrder'];

        if (!Validate::isLoadedObject($order)) {
            return;
        }

        // Only show button for your module's orders and specific status
        if (
            $order->module !== $this->name 
            || ( 
                $order->getCurrentState() != ConfigurationCore::get('_PS_OS_PROCESSING_')
                && $order->getCurrentState() != ConfigurationCore::get('PS_OS_AWAITING_PAYMENT')
                )
        ) {
            return;
        }
        
        $retryUrl = $this->context->link->getModuleLink(
            $this->name,
            'retry',
            ['id_order' => $order->id],
            true
        );

        $this->context->smarty->assign([
            'retry_url' => $retryUrl,
        ]);
        
        return $this->display(__FILE__, 'retry.tpl');
    }

    public function checkCurrency($cart)
    {
        $currency_order = new Currency($cart->id_currency);
        $currencies_module = $this->getCurrency($cart->id_currency);

        if (is_array($currencies_module)) {
            foreach ($currencies_module as $currency_module) {
                //restrict only IDR can do payment
                if ($currency_order->id == $currency_module['id_currency'] && $currency_order->iso_code == "IDR" ) {
                    return true;
                }
            }
        }
        return false;
    }

    /***
     * Wrapping log for
     * PrestaShopLoggerCore::addLog(
                "message",
                3, // severity: 1(info), 2(warning), 3(error), 4(major)
                null,
                'Module',
                $this->id
            );
     */
    public function addLogInfo($message){
        PrestaShopLoggerCore::addLog($message, 1, null, 'qloduitku', $this->id);
    }

    public function addLogWarning($message){
        PrestaShopLoggerCore::addLog($message, 2, null, 'qloduitku', $this->id);
    }

    public function addLogError($message){
        PrestaShopLoggerCore::addLog($message, 3, null, 'qloduitku', $this->id);
    }

    /**
     * Duitku Helper
     */
    public function createInvoice($order, $customer){
        $header = $this->createHeaderDuitku();
        $body = $this->createBodyDuitku($order, $customer);
        $params = json_encode($body);

        $url = 'https://api-sandbox.duitku.com/api/merchant/createInvoice';
        if(Configuration::get('environment') == "production"){
            $url = 'https://api-prod.duitku.com/api/merchant/createInvoice';
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url); 
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");                                                                     
        curl_setopt($ch, CURLOPT_POSTFIELDS, $params);                                                                  
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $headerCurl = array(
            'Content-Type: application/json',
            'Content-Length:' . strlen($params)
        );
        // merger param $mergedHeaders
        $mergedHeaders = array_merge($headerCurl, $header);                                                                      
        curl_setopt($ch, CURLOPT_HTTPHEADER, $mergedHeaders);   
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        //execute post
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        $this->addLogInfo("Request to Duitku");
        $this->addLogInfo("URL: " . $url);
        $this->addLogInfo("header: " . json_encode($mergedHeaders));
        $this->addLogInfo("Body: " . $params);
        $this->addLogInfo("httpCode: " . $httpCode);
        $this->addLogInfo("response: " . $response);

        $returnData = array(
            'response'=>$response,
            'httpCode'=>$httpCode,
        );

        return $returnData;
    }

    public function createHeaderDuitku(){
        date_default_timezone_set('Asia/Jakarta');

        $timestamp = round(microtime(true) * 1000);
		$signature = hash_hmac('sha256', Configuration::get('merchantCode') . $timestamp , Configuration::get('apiKey'));

		$header = array(
			'x-duitku-signature:' . $signature,
			'x-duitku-timestamp:' . $timestamp,
			'x-duitku-merchantcode:' . Configuration::get('merchantCode')
		);

		return $header;
    }

    public function createBodyDuitku($order, $customer){

        $currency = $this->context->currency;

        $paymentAmount      = intval($order->total_paid);
        $email              = $customer->email; // your customer email
        $phoneNumber        = $customer->phone; // your customer phone number (optional)
        $productDetails     = "[$order->reference]" . "Payment for " . Configuration::get('PS_SHOP_NAME');
        $merchantOrderId    = strval($order->id); // from merchant, unique   
        $additionalParam    = json_encode(array(
            'currencyId'        => $currency->id,
            'customerSecureKey' => $customer->secure_key,
            'reference'         => $order->reference,
        ));
        $merchantUserInfo   = "$customer->firstname $customer->lastname"; // optional
        $customerVaName     = "$customer->firstname $customer->lastname"; // display name on bank confirmation display
        $callbackUrl        = $this->context->link->getModuleLink(
                                    'qloduitku', 
                                    'callback'
                                ); // url for callback
        $returnUrl          = $this->context->link->getPageLink(
                                    'order-confirmation',
                                    true,
                                    $this->context->language->id,
                                    [
                                        'id_cart' => $order->id_cart,
                                        'id_module' => $this->id,
                                        'id_order' => $order->id,
                                        'key' => $customer->secure_key,
                                    ]
                                ); // url for redirect
        $expiryPeriod       = (int)Configuration::get('expiryPeriod'); // set the expired time in minutes

        // Item Details
        $item1 = array(
            'name'      => $productDetails,
            'price'     => $paymentAmount,
            'quantity'  => 1
        );


        $itemDetails = array(
            $item1
        );

        $customerDetail = array(
            'firstName' => $customer->firstname, 
            'lastName' => $customer->lastname, 
            'email' => $email, 
            'phoneNumber' => $phoneNumber,
        );

        $body = array(
            'paymentAmount'     => $paymentAmount,
            'merchantOrderId'   => $merchantOrderId,
            'productDetails'    => $productDetails,
            'additionalParam'   => $additionalParam,
            'merchantUserInfo'  => $merchantUserInfo,
            'customerVaName'    => $customerVaName,
            'email'             => $email,
            'phoneNumber'       => $phoneNumber,
            'itemDetails'       => $itemDetails,
            'customerDetail'    => $customerDetail,
            'callbackUrl'       => $callbackUrl,
            'returnUrl'         => $returnUrl,
            'expiryPeriod'      => $expiryPeriod
        );

        return $body;
    }

}