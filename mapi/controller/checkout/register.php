<?php

class ControllerCheckoutRegister extends Controller {

    private $error = array();

    public function __construct($registery) {

        parent::__construct($registery);

        $this->load->library('jwt/JWT');
        $registery->set('jwt', new JWT());
        $this->load->library('mapi');
        $this->mapi = new mapi($registery);
    }

    public function index() {

        /**
         * @api {post} /mapi/checkout/register Registration Form
         * @apiVersion 0.1.0
         * @apiName Register
         * @apiGroup Checkout
         * 
         * @apiSuccessExample Success-Response:
         *     HTTP/1.1 200 OK
         * {
         *     "data": {
         *         "country_id": "221",  //Deafault Country Id
         *         "countries": [
         *             {
         *                 "country_id": "244",
         *                 "name": "Aaland Islands",
         *                 "iso_code_2": "AX",
         *                 "iso_code_3": "ALA",
         *                 "address_format": "",
         *                 "postcode_required": "0",
         *                 "status": "1"
         *             },
         *             {
         *                 "country_id": "221",
         *                 "name": "United Arab Emirates",
         *                 "iso_code_2": "AE",
         *                 "iso_code_3": "ARE",
         *                 "address_format": "",
         *                 "postcode_required": "0",
         *                 "status": "1"
         *             }
         *         ],
         *         "zones": [
         *             {
         *                 "zone_id": "3506",
         *                 "country_id": "221",
         *                 "name": "Abu Dhabi",
         *                 "code": "ADH",
         *                 "status": "1"
         *             }, 
         *             {
         *                 "zone_id": "3509",
         *                 "country_id": "221",
         *                 "name": "Sharjah",
         *                 "code": "SH",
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

        $this->load->model('localisation/country');
        $this->load->model('localisation/zone');

        // Validate cart has products and has stock.
        if ((!$this->cart->hasProducts() && empty($this->session->data['vouchers']))) {
            $error = $this->language->get('error_empty_cart');
        } elseif ((!$this->cart->hasStock() && !$this->config->get('config_stock_checkout'))) {
            $error = $this->language->get('error_stock');
        }

        // Validate if customer is already logged out.

        if (!$error && $this->customer->isLogged()) {
            $error = $this->language->get('error_already_login');
        } else {
            $data['country_id'] = $this->config->get('config_country_id');
            $data['countries'] = $this->model_localisation_country->getCountries();

            $data['zones'] = $this->model_localisation_zone->getZonesByCountryId();

            $success = true;
            $error = null;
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

    public function submit() {

        /**
         * @api {post} /mapi/checkout/register Registration Submit
         * @apiVersion 0.1.0
         * @apiName Registration Submit
         * @apiGroup Checkout
         * @apiParam {String} firstname Required
         * @apiParam {String} lastname Optional
         * @apiParam {String} email Required
         * @apiParam {String} telephone Required
         * @apiParam {String} password Required
         * @apiParam {String} confirm Required
         * @apiParam {String} address_1 Required
         * @apiParam {String} address_2 Optional
         * @apiParam {String} postcode Optional
         * @apiParam {Int} country_id required
         * @apiParam {Int} zone_id required
         * 
         * @apiSuccessExample Success-Response:
         *     HTTP/1.1 200 OK
         * {
         *    "data": {
         *        "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJtYmtfYXBwX2FwaV9pc3MwMDkiLCJhdWQiOiJtYmtfYXBwX2FwaV9hdWQwMDkiLCJpYXQiOjE2MDAxNTI3MzksIm5iZiI6MTYwMDE1Mjc0MCwiZXhwIjoxMjM0NTY5NDg3ODA3MDYwLCJkYXRhIjp7ImN1c3RvbWVyX2lkIjoiNzEiLCJjdXN0b21lcl9ncm91cF9pZCI6IjEiLCJzdG9yZV9pZCI6IjAiLCJsYW5ndWFnZV9pZCI6IjEiLCJmaXJzdG5hbWUiOiJ1bWVyIiwibGFzdG5hbWUiOiJqYXZlZCIsImVtYWlsIjoibmF1bWFuQGxiYXRlY2hub2xvZ2llcy5jb20iLCJ0ZWxlcGhvbmUiOiIxMjM0NTU2NyIsImFkZHJlc3MiOiIiLCJmYXgiOiIiLCJwYXNzd29yZCI6ImNlNDk1OTY2Y2IyYTQ5Mjc3ZDk2YTIyNWExNGY4MGU0NTg2YmI5ZWQiLCJzYWx0IjoiNm96TDdMWHhGIiwiY2FydCI6bnVsbCwid2lzaGxpc3QiOm51bGwsIm5ld3NsZXR0ZXIiOiIwIiwiYWRkcmVzc19pZCI6IjgwIiwiY3VzdG9tX2ZpZWxkIjoiIiwiaXAiOiIxODIuMTkxLjEyMy4yMDAiLCJzdGF0dXMiOiIxIiwic2FmZSI6IjAiLCJ0b2tlbiI6IiIsImNvZGUiOiIiLCJkYXRlX2FkZGVkIjoiMjAyMC0wOS0xNSAxMDo1MjoxOSIsInR5cGUiOiIwIn19.Yh2YI-f0bazwvBwQa99hfxE1qEQ0EqRzF68_U414ib8"
         *    },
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
        if ($this->customer->isLogged()) {
            $error = $this->language->get('error_already_login');
        }

        // Validate cart has products and has stock.
        if ((!$this->cart->hasProducts() && empty($this->session->data['vouchers']))) {
            $error = $this->language->get('error_empty_cart');
        } elseif ((!$this->cart->hasStock() && !$this->config->get('config_stock_checkout'))) {
            $error = $this->language->get('error_stock');
        }

        if (!$error) {

            $this->load->model('account/customer');

            if ($this->model_account_customer->getTotalCustomersByEmail($this->request->post['email'])) {
                $error = $this->language->get('error_exists');
            }
        }

        if (!$error && $this->request->post) {

            $customer_id = $this->model_account_customer->addCustomer($this->request->post);

            // Default Payment Address
            $this->load->model('account/address');

            $address_id = $this->model_account_address->addAddress($customer_id, $this->request->post);

            // Set the address as default
            $this->model_account_customer->editAddressId($customer_id, $address_id);

            // Clear any previous login attempts for unregistered accounts.
            $this->model_account_customer->deleteLoginAttempts($this->request->post['email']);

            $this->session->data['account'] = 'register';

            $this->load->model('account/customer_group');

            $this->customer->login($this->request->post['email'], $this->request->post['password']);

            $this->session->data['payment_address'] = $this->model_account_address->getAddress($this->customer->getAddressId());

            $customer_info = $this->model_account_customer->getCustomer($customer_id);

            $json['token'] = $this->mapi->generateToken($customer_info);

            $success = true;

            unset($this->session->data['guest']);
            unset($this->session->data['shipping_method']);
            unset($this->session->data['shipping_methods']);
            unset($this->session->data['payment_method']);
            unset($this->session->data['payment_methods']);
        }

        ###### Return Json Response
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(
                json_encode(
                        array(
                            "data" => $json ? $json : null,
                            "success" => $success ? $success : false,
                            "error" => $error ? $error : null
                        )
                )
        );
    }

}
