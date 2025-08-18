<?php
class QloDuitkuRetryModuleFrontController extends ModuleFrontController {
    public $ssl = true;
    public $display_column_left = false;

    /**
     * @see FrontController::initContent()
     */
    public function initContent()
    {
        parent::initContent();
        $idOrder = Tools::getValue('id_order');
        $order = new Order($idOrder);
        $customer = new Customer($order->id_customer);

        if (!Validate::isLoadedObject($order) || $order->module !== $this->module->name || !Validate::isLoadedObject($customer)) {
            Tools::redirect('index.php');
        }

        $returnData = $this->module->createInvoice($order, $customer);
        $result = json_decode($returnData['response'], true);

		if ($returnData['httpCode'] == 200) {
            $this->module->addLogInfo('Duitku Response: ' . $returnData['response']);
            $this->module->addLogInfo('paymentUrl: ' . $result['paymentUrl']);
            Tools::redirectLink($result['paymentUrl']);
        } else {
            $this->module->addLogWarning('Duitku Response: ' . $returnData['response']);
        }
    }
}