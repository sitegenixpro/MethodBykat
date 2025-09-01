<?php

class ControllerCheckoutPayment extends Controller {

    public function address() {
        
        /**
         * @api {post} /mapi/checkout/payment/address Payment Addresses Get
         * @apiVersion 0.1.0
         * @apiName Payment Addresses
         * @apiGroup Checkout
         * 
         * @apiSuccessExample Success-Response:
         *     HTTP/1.1 200 OK
         * {
         *     "data": {
         *         "address_id": "80",
         *         "addresses": {
         *             "80": {
         *                 "address_id": "80",
         *                 "firstname": "umer",
         *                 "lastname": "javed",
         *                 "company": "",
         *                 "address_1": "testing address 1",
         *                 "address_2": "testing address 2",
         *                 "postcode": "123",
         *                 "city": "testing",
         *                 "zone_id": "3506",
         *                 "zone": "Abu Dhabi",
         *                 "zone_code": "ADH",
         *                 "country_id": "221",
         *                 "country": "United Arab Emirates",
         *                 "iso_code_2": "AE",
         *                 "iso_code_3": "ARE",
         *                 "address_format": "",
         *                 "custom_field": null
         *              }
         *         },
         *         "country_id": "221",
         *         "zone_id": "3560",
         *         "countries": [
         *             {
         *                 "country_id": "244",
         *                 "name": "Aaland Islands",
         *                 "iso_code_2": "AX",
         *                 "iso_code_3": "ALA",
         *                 "address_format": "",
         *                 "postcode_required": "0",
         *                 "status": "1"
         *             }
         * 
         *         ],
         *         "zones": [
         *             {
         *                 "zone_id": "3506",
         *                 "country_id": "221",
         *                 "name": "Abu Dhabi",
         *                 "code": "ADH",
         *                 "status": "1"
         *             }
         *         ]
         *     },
         *     "success": true,
         *     "error": null
         * }
         * @apiSuccess {Object} data
         * @apiSuccess {Boolean} success
         * @apiSuccess {string} error
         * 
         */
        $this->load->language('checkout/checkout');

        if (isset($this->session->data['payment_address']['address_id'])) {
            $data['address_id'] = $this->session->data['payment_address']['address_id'];
        } else {
            $data['address_id'] = $this->customer->getAddressId();
        }

        $this->load->model('account/address');

        $data['addresses'] = $this->model_account_address->getAddresses();

        if (isset($this->session->data['payment_address']['country_id'])) {
            $data['country_id'] = $this->session->data['payment_address']['country_id'];
        } else {
            $data['country_id'] = $this->config->get('config_country_id');
        }

        if (isset($this->session->data['payment_address']['zone_id'])) {
            $data['zone_id'] = $this->session->data['payment_address']['zone_id'];
        } else {
            $data['zone_id'] = '';
        }

        $this->load->model('localisation/country');
        $this->load->model('localisation/zone');

        $data['countries'] = $this->model_localisation_country->getCountries();
        $data['zones'] = $this->model_localisation_zone->getZonesByCountryId();
    

        $success = true;
        $error = null;

###### Return Json Response
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(
                json_encode(
                        array(
                            "data" => $data ? $data : null,
                            "success" => $success ? $success : false,
                            "error" => $error ? $error : null
                        )
                )
        );
    }

    public function save_address() {
             /**
         * @api {post} /mapi/checkout/payment/save_address Payment Address Save
         * @apiVersion 0.1.0
         * @apiName Save Payment Address
         * @apiGroup Checkout
         * 
         * @apiParam {String} payment_address Optional -- If user want to select from existing addresses then send payment_address=existing
         * @apiParam {Int} address_id Optional -- It is 'Required' in case if user selects address from the existing addresses
         * 
         * @apiParam {String} firstname Required
         * @apiParam {String} lastname Optional
         * @apiParam {String} address_1 Required
         * @apiParam {String} address_2 Optional
         * @apiParam {Int} country_id required
         * @apiParam {Int} zone_id required
         * 
         * @apiSuccessExample Success-Response:
         *     HTTP/1.1 200 OK
         * {
         *    "data": null,
         *    "success": true,
         *    "error": null
         * }
         * @apiSuccess {Object} data
         * @apiSuccess {Boolean} success
         * @apiSuccess {string} error
         * 
         */
        $this->load->language('checkout/checkout');

        // Validate if customer is logged in.
          if ((!$this->cart->hasProducts() && empty($this->session->data['vouchers']))) {
            $error = $this->language->get('error_empty_cart');
        } elseif ((!$this->cart->hasStock() && !$this->config->get('config_stock_checkout'))) {
            $error = $this->language->get('error_stock');
        }

        if (!$error) {
            $this->load->model('account/address');

            if (isset($this->request->post['payment_address']) && $this->request->post['payment_address'] == 'existing') {
                if (empty($this->request->post['address_id'])) {
                    $error = $this->language->get('error_address');
                } elseif (!in_array($this->request->post['address_id'], array_keys($this->model_account_address->getAddresses()))) {
                    $error = $this->language->get('error_address');
                }

                if (!$error) {
                    $this->session->data['payment_address'] = $this->model_account_address->getAddress($this->request->post['address_id']);

                    unset($this->session->data['payment_method']);
                    unset($this->session->data['payment_methods']);
                      $success=true;
                }
            } else {
                if (!$error) {
                    $address_id = $this->model_account_address->addAddress($this->customer->getId(), $this->request->post);

                    $this->session->data['payment_address'] = $this->model_account_address->getAddress($address_id);

                    // If no default address ID set we use the last address
                    if (!$this->customer->getAddressId()) {
                        $this->load->model('account/customer');

                        $this->model_account_customer->editAddressId($this->customer->getId(), $address_id);
                    }

                    unset($this->session->data['payment_method']);
                    unset($this->session->data['payment_methods']);
                       $success=true;
                }
            }
        }

         ###### Return Json Response
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(
                json_encode(
                        array(
                            "data" => null,
                            "success" => $success ? $success : false,
                            "error" => $error ? $error : null
                        )
                )
        );
    }

    public function methods() {
        $this->load->language('checkout/checkout');

        if (isset($this->session->data['payment_address'])) {
            // Totals
            $totals = array();
            $taxes = $this->cart->getTaxes();
            $total = 0;

            // Because __call can not keep var references so we put them into an array.
            $total_data = array(
                'totals' => &$totals,
                'taxes' => &$taxes,
                'total' => &$total
            );

            $this->load->model('setting/extension');

            $sort_order = array();

            $results = $this->model_setting_extension->getExtensions('total');

            foreach ($results as $key => $value) {
                $sort_order[$key] = $this->config->get('total_' . $value['code'] . '_sort_order');
            }

            array_multisort($sort_order, SORT_ASC, $results);

            foreach ($results as $result) {
                if ($this->config->get('total_' . $result['code'] . '_status')) {
                    $this->load->model('extension/total/' . $result['code']);

                    // We have to put the totals in an array so that they pass by reference.
                    $this->{'model_extension_total_' . $result['code']}->getTotal($total_data);
                }
            }

            // Payment Methods
            $method_data = array();

            $this->load->model('setting/extension');

            $results = $this->model_setting_extension->getExtensions('payment');

            $recurring = $this->cart->hasRecurringProducts();

            foreach ($results as $result) {
                if ($this->config->get('payment_' . $result['code'] . '_status')) {
                    $this->load->model('extension/payment/' . $result['code']);

                    $method = $this->{'model_extension_payment_' . $result['code']}->getMethod($this->session->data['payment_address'], $total);

                    if ($method) {
                        if ($recurring) {
                            if (property_exists($this->{'model_extension_payment_' . $result['code']}, 'recurringPayments') && $this->{'model_extension_payment_' . $result['code']}->recurringPayments()) {
                                $method_data[$result['code']] = $method;
                            }
                        } else {
                            $method_data[$result['code']] = $method;
                        }
                    }
                }
            }

            $sort_order = array();

            foreach ($method_data as $key => $value) {
                $sort_order[$key] = $value['sort_order'];
            }

            array_multisort($sort_order, SORT_ASC, $method_data);

            $this->session->data['payment_methods'] = $method_data;
        }

        if (empty($this->session->data['payment_methods'])) {
            $data['error_warning'] = sprintf($this->language->get('error_no_payment'), $this->url->link('information/contact'));
        } else {
            $data['error_warning'] = '';
        }

        if (isset($this->session->data['payment_methods'])) {
            $data['payment_methods'] = $this->session->data['payment_methods'];
        } else {
            $data['payment_methods'] = array();
        }

        if (isset($this->session->data['payment_method']['code'])) {
            $data['code'] = $this->session->data['payment_method']['code'];
        } else {
            $data['code'] = '';
        }

        if (isset($this->session->data['comment'])) {
            $data['comment'] = $this->session->data['comment'];
        } else {
            $data['comment'] = '';
        }

        $data['scripts'] = $this->document->getScripts();

        if ($this->config->get('config_checkout_id')) {
            $this->load->model('catalog/information');

            $information_info = $this->model_catalog_information->getInformation($this->config->get('config_checkout_id'));

            if ($information_info) {
                $data['text_agree'] = sprintf($this->language->get('text_agree'), $this->url->link('information/information', 'information_id=' . $this->config->get('config_checkout_id'), true), $information_info['title'], $information_info['title']);
            } else {
                $data['text_agree'] = '';
            }
        } else {
            $data['text_agree'] = '';
        }

        if (isset($this->session->data['agree'])) {
            $data['agree'] = $this->session->data['agree'];
        } else {
            $data['agree'] = '';
        }

        $this->response->setOutput($this->load->view('checkout/payment_method', $data));
    }

    public function save_method() {
        $this->load->language('checkout/checkout');

        $json = array();

        // Validate if payment address has been set.
        if (!isset($this->session->data['payment_address'])) {
            $json['redirect'] = $this->url->link('checkout/checkout', '', true);
        }

        // Validate cart has products and has stock.
        if ((!$this->cart->hasProducts() && empty($this->session->data['vouchers'])) || (!$this->cart->hasStock() && !$this->config->get('config_stock_checkout'))) {
            $json['redirect'] = $this->url->link('checkout/cart');
        }

        // Validate minimum quantity requirements.
        $products = $this->cart->getProducts();

        foreach ($products as $product) {
            $product_total = 0;

            foreach ($products as $product_2) {
                if ($product_2['product_id'] == $product['product_id']) {
                    $product_total += $product_2['quantity'];
                }
            }

            if ($product['minimum'] > $product_total) {
                $json['redirect'] = $this->url->link('checkout/cart');

                break;
            }
        }

        if (!isset($this->request->post['payment_method'])) {
            $json['error']['warning'] = $this->language->get('error_payment');
        } elseif (!isset($this->session->data['payment_methods'][$this->request->post['payment_method']])) {
            $json['error']['warning'] = $this->language->get('error_payment');
        }

        if ($this->config->get('config_checkout_id')) {
            $this->load->model('catalog/information');

            $information_info = $this->model_catalog_information->getInformation($this->config->get('config_checkout_id'));

            if ($information_info && !isset($this->request->post['agree'])) {
                $json['error']['warning'] = sprintf($this->language->get('error_agree'), $information_info['title']);
            }
        }

        if (!$json) {
            $this->session->data['payment_method'] = $this->session->data['payment_methods'][$this->request->post['payment_method']];

            $this->session->data['comment'] = strip_tags($this->request->post['comment']);
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

}
