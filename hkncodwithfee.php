<?php
/**
 * Cash on Delivery with Fee Module for PrestaShop 8/9
 *
 * @author    Daniel Ionașcu
 * @copyright 2025 Daniel Ionașcu
 * @license   MIT
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

class HknCodWithFee extends PaymentModule
{
    public function __construct()
    {
        $this->name = 'hkncodwithfee';
        $this->tab = 'payments_gateways';
        $this->version = '1.0.0';
        $this->author = 'Daniel Ionașcu';
        $this->need_instance = 0;
        $this->ps_versions_compliancy = [
            'min' => '8.0.0',
            'max' => '9.9.9',
        ];
        $this->bootstrap = true;
        $this->currencies = true;
        $this->currencies_mode = 'checkbox';

        parent::__construct();

        $this->displayName = $this->l('Cash on Delivery with Fee');
        $this->description = $this->l('Accept COD payments with configurable surcharge.');
        $this->confirmUninstall = $this->l('Are you sure you want to uninstall this module?');

        if (!Configuration::get('COD_FEE_ENABLED')) {
            $this->warning = $this->l('Cash on Delivery is not enabled.');
        }
    }

    public function install()
    {
        if (!parent::install()
            || !$this->registerHook('paymentOptions')
            || !$this->registerHook('paymentReturn')
            || !$this->registerHook('displayOrderDetail')
        ) {
            return false;
        }

        Configuration::updateValue('COD_FEE_ENABLED', 1);
        Configuration::updateValue('COD_FEE_AMOUNT', 5.00);
        Configuration::updateValue('COD_FEE_TYPE', 'fixed');
        Configuration::updateValue('COD_COUNTRIES', '');

        return true;
    }

    public function uninstall()
    {
        if (!parent::uninstall()) {
            return false;
        }

        Configuration::deleteByName('COD_FEE_ENABLED');
        Configuration::deleteByName('COD_FEE_AMOUNT');
        Configuration::deleteByName('COD_FEE_TYPE');
        Configuration::deleteByName('COD_COUNTRIES');

        return true;
    }

    public function getContent()
    {
        $output = '';

        if (Tools::isSubmit('submit' . $this->name)) {
            $enabled = Tools::getValue('COD_FEE_ENABLED');
            $amount = Tools::getValue('COD_FEE_AMOUNT');
            $type = Tools::getValue('COD_FEE_TYPE');
            $countries = Tools::getValue('COD_COUNTRIES');

            if (!Validate::isFloat($amount) || $amount < 0) {
                $output .= $this->displayError($this->l('Invalid fee amount.'));
            } else {
                Configuration::updateValue('COD_FEE_ENABLED', (int)$enabled);
                Configuration::updateValue('COD_FEE_AMOUNT', (float)$amount);
                Configuration::updateValue('COD_FEE_TYPE', pSQL($type));
                Configuration::updateValue('COD_COUNTRIES', is_array($countries) ? implode(',', $countries) : '');

                $output .= $this->displayConfirmation($this->l('Settings updated successfully.'));
            }
        }

        return $output . $this->renderForm();
    }

    protected function renderForm()
    {
        $helper = new HelperForm();
        $helper->show_toolbar = false;
        $helper->table = $this->table;
        $helper->module = $this;
        $helper->default_form_language = $this->context->language->id;
        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG', 0);
        $helper->identifier = $this->identifier;
        $helper->submit_action = 'submit' . $this->name;
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false)
            . '&configure=' . $this->name . '&tab_module=' . $this->tab . '&module_name=' . $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');

        $helper->tpl_vars = [
            'fields_value' => $this->getConfigFormValues(),
            'languages' => $this->context->controller->getLanguages(),
            'id_language' => $this->context->language->id,
        ];

        return $helper->generateForm([$this->getConfigForm()]);
    }

    protected function getConfigForm()
    {
        $countries = Country::getCountries($this->context->language->id);
        $countryOptions = [];
        foreach ($countries as $country) {
            $countryOptions[] = [
                'id' => $country['id_country'],
                'name' => $country['name'],
            ];
        }

        return [
            'form' => [
                'legend' => [
                    'title' => $this->l('COD Fee Settings'),
                    'icon' => 'icon-money',
                ],
                'input' => [
                    [
                        'type' => 'switch',
                        'label' => $this->l('Enable COD'),
                        'name' => 'COD_FEE_ENABLED',
                        'is_bool' => true,
                        'values' => [
                            [
                                'id' => 'active_on',
                                'value' => 1,
                                'label' => $this->l('Yes'),
                            ],
                            [
                                'id' => 'active_off',
                                'value' => 0,
                                'label' => $this->l('No'),
                            ],
                        ],
                    ],
                    [
                        'type' => 'radio',
                        'label' => $this->l('Fee Type'),
                        'name' => 'COD_FEE_TYPE',
                        'values' => [
                            [
                                'id' => 'fixed',
                                'value' => 'fixed',
                                'label' => $this->l('Fixed Amount'),
                            ],
                            [
                                'id' => 'percentage',
                                'value' => 'percentage',
                                'label' => $this->l('Percentage'),
                            ],
                        ],
                    ],
                    [
                        'type' => 'text',
                        'label' => $this->l('Fee Amount'),
                        'name' => 'COD_FEE_AMOUNT',
                        'suffix' => Configuration::get('PS_CURRENCY_DEFAULT') == 1 ? '€ or %' : '%',
                        'class' => 'fixed-width-sm',
                        'desc' => $this->l('Enter fixed amount or percentage value.'),
                    ],
                    [
                        'type' => 'select',
                        'label' => $this->l('Allowed Countries'),
                        'name' => 'COD_COUNTRIES',
                        'multiple' => true,
                        'options' => [
                            'query' => $countryOptions,
                            'id' => 'id',
                            'name' => 'name',
                        ],
                        'desc' => $this->l('Select countries where COD is available. Leave empty for all countries.'),
                    ],
                ],
                'submit' => [
                    'title' => $this->l('Save'),
                ],
            ],
        ];
    }

    protected function getConfigFormValues()
    {
        $countries = Configuration::get('COD_COUNTRIES');
        return [
            'COD_FEE_ENABLED' => Configuration::get('COD_FEE_ENABLED'),
            'COD_FEE_AMOUNT' => Configuration::get('COD_FEE_AMOUNT'),
            'COD_FEE_TYPE' => Configuration::get('COD_FEE_TYPE'),
            'COD_COUNTRIES' => !empty($countries) ? explode(',', $countries) : [],
        ];
    }

    public function getFeeAmount($cartTotal)
    {
        $feeType = Configuration::get('COD_FEE_TYPE');
        $feeAmount = (float)Configuration::get('COD_FEE_AMOUNT');

        if ($feeType === 'percentage') {
            return ($cartTotal * $feeAmount) / 100;
        }

        return $feeAmount;
    }

    public function hookPaymentOptions($params)
    {
        if (!$this->active || !Configuration::get('COD_FEE_ENABLED')) {
            return [];
        }

        $cart = $params['cart'];
        $deliveryAddress = new Address($cart->id_address_delivery);
        $allowedCountries = Configuration::get('COD_COUNTRIES');

        if (!empty($allowedCountries)) {
            $allowedCountryIds = explode(',', $allowedCountries);
            if (!in_array($deliveryAddress->id_country, $allowedCountryIds)) {
                return [];
            }
        }

        $cartTotal = $cart->getOrderTotal(true, Cart::BOTH);
        $fee = $this->getFeeAmount($cartTotal);
        $feeType = Configuration::get('COD_FEE_TYPE');

        $this->context->smarty->assign([
            'fee_amount' => $fee,
            'fee_formatted' => Tools::displayPrice($fee, $this->context->currency),
            'fee_type' => $feeType,
            'cart_total' => $cartTotal,
            'total_with_fee' => $cartTotal + $fee,
            'total_with_fee_formatted' => Tools::displayPrice($cartTotal + $fee, $this->context->currency),
        ]);

        $newOption = new PrestaShop\PrestaShop\Core\Payment\PaymentOption();
        $newOption->setModuleName($this->name)
            ->setCallToActionText($this->l('Cash on Delivery'))
            ->setAction($this->context->link->getModuleLink($this->name, 'validation', [], true))
            ->setAdditionalInformation($this->fetch('module:hkncodwithfee/views/templates/hook/payment.tpl'));

        return [$newOption];
    }

    public function hookPaymentReturn($params)
    {
        if (!$this->active) {
            return;
        }

        $order = $params['order'];

        $this->context->smarty->assign([
            'shop_name' => $this->context->shop->name,
            'order_reference' => $order->reference,
            'order_total' => Tools::displayPrice($order->total_paid, new Currency($order->id_currency)),
        ]);

        return $this->fetch('module:hkncodwithfee/views/templates/hook/payment_return.tpl');
    }
}
