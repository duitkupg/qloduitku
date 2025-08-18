<?php
class QloDuitkuCreateInvoiceModuleFrontController extends ModuleFrontController {
    /**
	 * @see FrontController::postProcess()
	 */
	public function postProcess()
	{
        $cart = $this->context->cart;
		if ($cart->id_customer == 0 || !$this->module->active)
			Tools::redirect('index.php?controller=order&step=1');

		// Check that this payment option is still available in case the customer changed his address just before the end of the checkout process
		$authorized = false;
		foreach (Module::getPaymentModules() as $module)
			if ($module['name'] == 'qloduitku')
			{
				$authorized = true;
				break;
			}
		if (!$authorized)
			die($this->module->l('This payment method is not available.', 'validation'));

		// check all service products are available
		ServiceProductCartDetail::validateServiceProductsInCart();

		// Check Order restrict condition before Payment by the customer
		if (Module::isInstalled('hotelreservationsystem') && Module::isEnabled('hotelreservationsystem')) {
            require_once _PS_MODULE_DIR_.'hotelreservationsystem/define.php';
            if (HotelOrderRestrictDate::validateOrderRestrictDateOnPayment($this)) {
                Tools::redirect('index.php?controller=order-opc');
            }
        }

		$customer = new Customer($cart->id_customer);
		if (!Validate::isLoadedObject($customer))
			Tools::redirect('index.php?controller=order&step=1');

		$currency = $this->context->currency;

		// if advance payment is available and customer has chosen advance payment
		if ($cart->is_advance_payment) {
			$total = $cart->getOrderTotal(true, Cart::ADVANCE_PAYMENT);
        } else {
            $total = $cart->getOrderTotal(true, Cart::BOTH);
		}

		$this->module->validateOrder($cart->id, Configuration::get('PS_OS_AWAITING_PAYMENT'), $total, 'Duitku', NULL, NULL, (int)$currency->id, false, $customer->secure_key);
		$id_order = (int)$this->module->currentOrder;
		$order = new Order($id_order);

		$returnData = $this->module->createInvoice($order, $customer);
        $result = json_decode($returnData['response'], true);

		if ($returnData['httpCode'] == 200) {
            $this->module->addLogInfo('Duitku Response: ' . $returnData['response']);
            $this->module->addLogInfo('paymentUrl: ' . $result['paymentUrl']);
            Tools::redirectLink($result['paymentUrl']);
        } else {
            $this->module->addLogWarning('Duitku Response: ' . $returnData['response']);
			$this->errors[] = $this->module->l('Duitku Response: ' . $returnData['response']);
            Tools::redirect($this->context->link->getPageLink('order', true, NULL, "step=1"));
        }
    }
}