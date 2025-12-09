<?php
/**
 * @author    Daniel Ionașcu
 * @copyright 2025 Daniel Ionașcu
 * @license   MIT
 */

class HknCodWithFeeValidationModuleFrontController extends ModuleFrontController
{
    public function postProcess()
    {
        if (!$this->module->active || !Configuration::get('COD_FEE_ENABLED')) {
            Tools::redirect('index.php?controller=order&step=1');
        }

        $cart = $this->context->cart;

        if ($cart->id_customer == 0 || $cart->id_address_delivery == 0 || $cart->id_address_invoice == 0 || !$this->module->active) {
            Tools::redirect('index.php?controller=order&step=1');
        }

        $customer = new Customer($cart->id_customer);

        if (!Validate::isLoadedObject($customer)) {
            Tools::redirect('index.php?controller=order&step=1');
        }

        $currency = $this->context->currency;
        $cartTotal = $cart->getOrderTotal(true, Cart::BOTH);
        $fee = $this->module->getFeeAmount($cartTotal);
        $totalWithFee = $cartTotal + $fee;

        $paymentStatus = (int)Configuration::get('PS_OS_COD');
        if (!$paymentStatus) {
            $paymentStatus = (int)Configuration::get('PS_OS_PREPARATION');
        }

        $extraVars = [
            'transaction_id' => '',
        ];

        $this->module->validateOrder(
            (int)$cart->id,
            $paymentStatus,
            (float)$totalWithFee,
            $this->module->displayName,
            sprintf($this->l('COD Fee: %s'), Tools::displayPrice($fee, $currency)),
            $extraVars,
            (int)$currency->id,
            false,
            $customer->secure_key
        );

        Tools::redirect('index.php?controller=order-confirmation&id_cart=' . (int)$cart->id . '&id_module=' . (int)$this->module->id . '&id_order=' . (int)$this->module->currentOrder . '&key=' . $customer->secure_key);
    }
}
