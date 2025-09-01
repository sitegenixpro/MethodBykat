<?php

class ControllerCheckoutShipping extends Controller {

    public function __construct($registery) {

        parent::__construct($registery);

        $this->load->library('jwt/JWT');
        $registery->set('jwt', new JWT());
        $this->load->library('mapi');
        $this->mapi = new mapi($registery);
    }

    public function address() {

        /**
         * @api {post} /mapi/checkout/shipping/address Shipping Get Addresses
         * @apiVersion 0.1.0
         * @apiName Shipping Addresses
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

        if (isset($this->session->data['shipping_address']['address_id'])) {
            $data['address_id'] = $this->session->data['shipping_address']['address_id'];
        } else {
            $data['address_id'] = $this->customer->getAddressId();
        }

        $this->load->model('account/address');

        $data['addresses'] = $this->model_account_address->getAddresses();

        $data['country_id'] = $this->config->get('config_country_id');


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
         * @api {post} /mapi/checkout/shipping/save_address Shipping Save Address  
         * @apiVersion 0.1.0
         * @apiName Save Shipping Address
         * @apiGroup Checkout
         * 
         * @apiParam {String} shipping_address Optional -- If user want to select from existing addresses then send shipping_address=existing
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

        $json = array();

        // Validate if customer is already logged out.
//        if ($this->customer->isLogged()) {
//            $error = $this->language->get('error_already_login');
//        }

        // Validate cart has products and has stock.
        if ((!$this->cart->hasProducts() && empty($this->session->data['vouchers']))) {
            $error = $this->language->get('error_empty_cart');
        } elseif ((!$this->cart->hasStock() && !$this->config->get('config_stock_checkout'))) {
            $error = $this->language->get('error_stock');
        }

        if (!$error && $this->request->post) {
            $this->load->model('account/address');

            if (isset($this->request->post['shipping_address']) && $this->request->post['shipping_address'] == 'existing') {
                if (empty($this->request->post['address_id'])) {
                   $error = $this->language->get('error_address');
                } elseif (!in_array($this->request->post['address_id'], array_keys($this->model_account_address->getAddresses()))) {
                    $error = $this->language->get('error_address');
                }

                if (!$error) {
                    $address_already = $this->model_account_address->getAddress($this->request->post['address_id']);
                    if ($address_already['country_id'] == $this->config->get('config_country_id')) {
                        $this->session->data['shipping_address'] = $address_already;
                        unset($this->session->data['shipping_method']);
                        unset($this->session->data['shipping_methods']);
                          $success=true;
                    }
                }
            } else {

                if (!$error) {
                    $address_id = $this->model_account_address->addAddress($this->customer->getId(), $this->request->post);

                    $this->session->data['shipping_address'] = $this->model_account_address->getAddress($address_id);

                    // If no default address ID set we use the last address
                    if (!$this->customer->getAddressId()) {
                        $this->load->model('account/customer');

                        $this->model_account_customer->editAddressId($this->customer->getId(), $address_id);
                    }

                    unset($this->session->data['shipping_method']);
                    unset($this->session->data['shipping_methods']);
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
        
        /**
         * @api {post} /mapi/checkout/shipping/methods Shipping Methods Get
         * @apiVersion 0.1.0
         * @apiName Shipping Methods
         * @apiGroup Checkout
         * 
         * @apiSuccessExample Success-Response:
         *     HTTP/1.1 200 OK
         * {
         *     "data": {
         *         "shipping_methods": {
         *             "flat": {
         *                 "title": "Flat Rate",
         *                 "quote": {
         *                     "flat": {
         *                         "code": "flat.flat",
         *                         "title": "Flat Shipping Rate",
         *                         "cost": "250",
         *                         "tax_class_id": "9",
         *                         "text": "AED 250"
         *                     }
         *                 },
         *                 "sort_order": "1",
         *                 "error": false
         *             }
         *         },
         *         "code": "",
         *         "comment": ""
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

        if (isset($this->session->data['shipping_address'])) {
            // Shipping Methods
            $method_data = array();

            $this->load->model('setting/extension');

            $results = $this->model_setting_extension->getExtensions('shipping');

            foreach ($results as $result) {
//                dev($result);
                if ($this->config->get('shipping_' . $result['code'] . '_status')) {
                    $this->load->model('extension/shipping/' . $result['code']);
//dev($this->session->data['shipping_address']);exit;
                    $quote = $this->{'model_extension_shipping_' . $result['code']}->getQuote($this->session->data['shipping_address']);

                    if ($quote) {
                        $method_data[$result['code']] = array(
                            'title' => $quote['title'],
                            'quote' => $quote['quote'],
                            'sort_order' => $quote['sort_order'],
                            'error' => $quote['error']
                        );
                    }
                }
            }

            $sort_order = array();

            foreach ($method_data as $key => $value) {
                $sort_order[$key] = $value['sort_order'];
            }

            array_multisort($sort_order, SORT_ASC, $method_data);
            
			$this->session->data['shipping_methods'] = $method_data;
                         $success=true;
        }

        if (empty($this->session->data['shipping_methods'])) {
            $error = sprintf($this->language->get('error_no_shipping'), $this->url->link('information/contact'));
            $success=false;
        } 

        if (isset($this->session->data['shipping_methods'])) {
            $data['shipping_methods'] = $this->session->data['shipping_methods'];
        } else {
            $data['shipping_methods'] = array();
        }

        if (isset($this->session->data['shipping_method']['code'])) {
            $data['code'] = $this->session->data['shipping_method']['code'];
        } else {
            $data['code'] = '';
        }

        if (isset($this->session->data['comment'])) {
            $data['comment'] = $this->session->data['comment'];
        } else {
            $data['comment'] = '';
        }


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

    public function save_method() {
         /**
         * @api {post} /mapi/checkout/shipping/save_method Shipping Method Save
         * @apiVersion 0.1.0
         * @apiName Save Shipping Method
         * @apiGroup Checkout
         * 
         * @apiParam {String} shipping_method Required
         * 
         * @apiSuccessExample Success-Response:
         *     HTTP/1.1 200 OK
         *{
         *     "data": {
         *         "shipping_method": {
         *             "code": "flat.flat",
         *             "title": "Flat Shipping Rate",
         *             "cost": "250",
         *             "tax_class_id": "9",
         *             "text": "AED 250"
         *         },
         *         "comment": ""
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


//        // Validate if customer is already logged out.
//        if ($this->customer->isLogged()) {
//            $error = $this->language->get('error_already_login');
//        }
        // Validate cart has products and has stock.
        if ((!$this->cart->hasProducts() && empty($this->session->data['vouchers']))) {
            $error = $this->language->get('error_empty_cart');
        } elseif ((!$this->cart->hasStock() && !$this->config->get('config_stock_checkout'))) {
            $error = $this->language->get('error_stock');
        }


        if (!isset($this->request->post['shipping_method'])) {
            $error = $this->language->get('error_shipping');
        } else {
            $shipping = explode('.', $this->request->post['shipping_method']);

            if (!isset($shipping[0]) || !isset($shipping[1]) || !isset($this->session->data['shipping_methods'][$shipping[0]]['quote'][$shipping[1]])) {
                $error = $this->language->get('error_shipping');
            }
        }

        if (!$error) {
            $data['shipping_method'] = $this->session->data['shipping_methods'][$shipping[0]]['quote'][$shipping[1]];

           $data['comment'] = strip_tags($this->request->post['comment']);
            $success = true;
        }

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

}
