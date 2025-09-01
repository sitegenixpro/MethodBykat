<?php

class ControllerUserAccount extends Controller {

    private $error = array();

    public function __construct($registery) {


        parent::__construct($registery);

        $this->load->library('jwt/JWT');
        $registery->set('jwt', new JWT());
        $this->load->library('mapi');
        $this->mapi = new mapi($registery);

        $this->mapi->check();
    }
    public function getUserDetails()
    {
       $token = $this->mapi->getAuthorizationHeader();
       if($token){
            $data = $this->mapi->getUserInfo($token);
            $data->data->token = $token;
            $success = true;
            $cust_id = $data->data->customer_id;
            $cust_fname = $data->data->firstname;
            $cust_lname = $data->data->lastname;
            $cust_email = $data->data->email;
            $cust_password = $data->data->pass;
            // echo "<pre>".print_r($cust_id, true)."</pre>";
            // $this->customer->login($cust_email, $cust_password);
            $this->load->model('account/wishlist');
            $this->load->library('cart/cart');
            $this->load->model('account/customer');
            $data= $this->model_account_customer->getCustomer($cust_id);
            

            $data['token'] = $this->mapi->generateToken($data);
            $data['wishlist']  = (int)$this->model_account_wishlist->getTotalWishlistAuto($cust_id);
            $data['cart'] = (int)$this->cart->countProducts2($cust_id);
                // echo "<pre>".print_r($data, true)."</pre>";
                //             die();
       } else {
           $error = 'Token Invalid';
       }    
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(
                json_encode(
                        array(
                            "customer_info" => $data ? $data : null,
                            "success" => isset($success) ? $success : false,
                            "error" => isset($error) ? $error : ""
                        )
                )
        );
    }

    public function login() {

       // return $this->testAPI();

        /**
         * @api {post} /mapi/user/account/login User Login
         * @apiVersion 0.1.0
         * @apiName User Login
         * @apiGroup Account
         *
         * 
         * @apiParam {String} email Required
         * @apiParam {String} password Required
         * 
         * * @apiParamExample {array} Request-Example:
         *     [{
         *        "email"	: "umar@lbatechnologies.com",
         *        "password": "Spiralclick"
         *     }]
         * 
         * @apiSuccessExample Success-Response:
         *     HTTP/1.1 200 OK
         * {
          "customer_info": {
          "customer_id": "68",
          "customer_group_id": "1",
          "store_id": "0",
          "language_id": "1",
          "firstname": "Umer",
          "lastname": "",
          "email": "umar@lbatechnologies.com",
          "telephone": "312312321",
          "address": "Dubai, UAE",
          "fax": "",
          "password": "b8482599559a6ee95c482338ed153b2df2b17943",
          "salt": "lKT1OiT5Q",
          "cart": null,
          "wishlist": null,
          "newsletter": "0",
          "address_id": "78",
          "custom_field": "[]",
          "ip": "182.191.123.199",
          "status": "1",
          "safe": "0",
         * "code": "",
          "date_added": "2020-09-07 16:44:23",
          "type": "1",
          "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJtYmtfYXBwX2FwaV9pc3MwMDkiLCJhdWQiOiJtYmtfYXBwX2FwaV9hdWQwMDkiLCJpYXQiOjE2MDAwNjU4NTgsIm5iZiI6MTYwMDA2NTg1OSwiZXhwIjoxMjM0NTY5NDg3NzIwMTc5LCJkYXRhIjp7ImN1c3RvbWVyX2lkIjoiNjgiLCJjdXN0b21lcl9ncm91cF9pZCI6IjEiLCJzdG9yZV9pZCI6IjAiLCJsYW5ndWFnZV9pZCI6IjEiLCJmaXJzdG5hbWUiOiJVbWVyIiwibGFzdG5hbWUiOiIiLCJlbWFpbCI6InVtYXJAbGJhdGVjaG5vbG9naWVzLmNvbSIsInRlbGVwaG9uZSI6IjMxMjMxMjMyMSIsImFkZHJlc3MiOiJEdWJhaSwgVUFFIiwiZmF4IjoiIiwicGFzc3dvcmQiOiJiODQ4MjU5OTU1OWE2ZWU5NWM0ODIzMzhlZDE1M2IyZGYyYjE3OTQzIiwic2FsdCI6ImxLVDFPaVQ1USIsImNhcnQiOm51bGwsIndpc2hsaXN0IjpudWxsLCJuZXdzbGV0dGVyIjoiMCIsImFkZHJlc3NfaWQiOiI3OCIsImN1c3RvbV9maWVsZCI6IltdIiwiaXAiOiIxODIuMTkxLjEyMy4xOTkiLCJzdGF0dXMiOiIxIiwic2FmZSI6IjAiLCJ0b2tlbiI6IiIsImNvZGUiOiIiLCJkYXRlX2FkZGVkIjoiMjAyMC0wOS0wNyAxNjo0NDoyMyIsInR5cGUiOiIxIn19.V4Mg1blUBEkxzdMzi8tGDF5_h3IxA6vyRPCeQdF8Tm0"
          
          },
          "success": true,
          "error": null
          }
         * @apiSuccess {Object} data
         * @apiSuccess {Boolean} success
         * @apiSuccess {string} error
         * 
         */
        $customer_info = array();
        $this->load->language('account/login');
        $this->load->model('account/customer');
        $token = $this->mapi->getAuthorizationHeader();
        if ($token != null && $this->mapi->verify($token)) {

            http_response_code(200);
            $error = 'You are Already Login';
        } else if ($token != null && !$this->mapi->verify($token)) {
            http_response_code(200);
            $error = 'Unable to Verify The Token';
        }
        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateLogin()) {

            $this->load->model('account/activity');
            $activity_data = array(
                'customer_id' => $this->customer->getId(),
                'name' => $this->customer->getFirstName() . ' ' . $this->customer->getLastName()
            );
//            ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
            $this->model_account_activity->addActivity('login', $activity_data);
            $this->load->library('cart/cart');
           // $customer_info['user_types']=null;
            $customer_info = $this->model_account_customer->getCustomer($this->customer->getId());

            $customer_info['cart'] = (int)$this->cart->countProducts();
            $this->load->model('account/wishlist');
            
            $customer_info['wishlist'] = (int)$this->model_account_wishlist->getTotalWishlist();
            $customer_info['mbk_mapi_session_id'] = $this->db->escape($this->session->getId());
            $customer_info['user_types']= $customer_info['type'];
            $customer_info['date_added']= $customer_info['date_added'];
            $customer_info['code']= $customer_info['code'];
            $customer_info['type']= $customer_info['type'];
            $customer_info['payment_token']= $customer_info['payment_token'];
                
            

            //$customer_info['token'] =null;
             $customer_info['token'] = $this->mapi->generateToken($customer_info);
             // $customer_info=rsort($customer_info);
            $success = true;
        } else {
            $this->response->addHeader('HTTP/1.0 401 Unauthorized');
            $error = $this->error['warning'];
        }
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(
                json_encode(
                        array(
                            "customer_info" => $customer_info ? $customer_info : null,
                            "success" => $success ? $success : false,
                            "error" => $error ? $error : ""
                        )
                )
        );
    }

    private function validateLogin() {

        // Check how many login attempts have been made.
        $login_info = $this->model_account_customer->getLoginAttempts($this->request->post['email']);

        if ($login_info && ($login_info['total'] >= $this->config->get('config_login_attempts')) && strtotime('-1 hour') < strtotime($login_info['date_modified'])) {
            $this->error['warning'] = $this->language->get('error_attempts');
        }

        // Check if customer has been approved.
        $customer_info = $this->model_account_customer->getCustomerByEmail($this->request->post['email']);

        if ($customer_info && !$customer_info['status']) {
            $this->error['warning'] = $this->language->get('error_approved');
        }

        if (!$this->error) {
            if (!$this->customer->login($this->request->post['email'], $this->request->post['password'])) {
                $this->error['warning'] = $this->language->get('error_login');

                $this->model_account_customer->addLoginAttempt($this->request->post['email']);
            } else {
                $this->model_account_customer->deleteLoginAttempts($this->request->post['email']);
            }
        }

        return !$this->error;
    }

    public function tempregister() {


        /**
         * @api {post} /mapi/user/account/tempregister User Temporary Registration
         * @apiVersion 0.1.0
         * @apiName User Temporary Registration
         * @apiGroup Account
         *
         * 
         * @apiParam {Object}  body
         * @apiParam {String} body.firstname
         * @apiParam {String} body.address
         * @apiParam {String} body.email
         * @apiParam {String} body.password
         * @apiParam {String} body.confirm
         * 
         * * @apiParamExample {Object} Request-Example:
         *     {
         *        "firstname"   : "umar",
         *        "address"     : "test my address"
         *        "email"	    : "umar@lbatechnologies.com",
         *        "password"    : "Spiralclick" 
         *        "confirm"     : "Spiralclick"
         *     }
         * 
         * @apiSuccessExample Success-Response:
         *     HTTP/1.1 200 OK
          {
          "customer_info": {
          "temp_customer_id": "11",
          "temp_customer_email": "nauman@lbatechnologies.com"
          },
          "success": true,
          "error": null
          }
         * @apiSuccess {Object} data
         * @apiSuccess {Boolean} success
         * @apiSuccess {String} error
         * 
         */
        $this->load->language('account/register');
        $this->load->model('account/customer');
        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateRegister($this->request->post)) {
            $data['temp_customer_id'] = $this->model_account_customer->addTemporayCustomer($this->request->post);
            $data['temp_customer_email'] = $this->request->post['email'];
            $success = true;
        } else {
            $error = $this->error['email'];
            $this->response->addHeader('HTTP/1.0 400 Bad Request');
        }
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(
                json_encode(
                        array(
                            "customer_info" => $data ? $data : null,
                            "success" => $success ? $success : false,
                            "error" => $error ? $error : null
                        )
                )
        );
    }

    private function validateRegister($params) {


        if (!isset($params['email']) || (utf8_strlen($params['email']) > 96) || !filter_var($params['email'], FILTER_VALIDATE_EMAIL)) {
            $this->error['email'] = $this->language->get('error_email');
        } elseif ($this->model_account_customer->getTotalCustomersByEmail($params['email'])) {
            $this->error['email'] = $this->language->get('error_exists');
        }

        return !$this->error;
    }

    public function changepassword() {
        /**
         * @api {post} /mapi/user/account/changepassword Change User Password
         * @apiVersion 0.1.0
         * @apiName Change Password
         * @apiGroup Account
         * 
         * @apiHeader {String} Authorization Bearer token value.
         * 
         * @apiParam {Object}  body
         * @apiParam {String} body.oldpassword
         * @apiParam {String} body.password
         * @apiParam {String} body.confirm 
         * 
         * * @apiParamExample {Object} Request-Example:
         *     { "oldpassword"	: "admin",
         *        "password"    : "admin", 
         *        "confirm"		: "admin" 
         *     }
         * 
         * @apiSuccessExample Success-Response:
         *  HTTP/1.1 200 OK
         * {
          "customer_info": null,
          "success": true,
          "error": null
          }
         * @apiSuccess {Object} data
         * @apiSuccess {Boolean} success
         * @apiSuccess {String} error
         * 
         */
        if (!$this->customer->isLogged()) {
            $this->response->addHeader('HTTP/1.0 401 Unauthorized');
            $error = "Please login to change password";
        }
        $customer_info = array();

        $this->load->language('account/password');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateChangePass()) {
            $this->load->model('account/customer');

            $this->model_account_customer->editPassword($this->customer->getEmail(), $this->request->post['password']);

            // Add to activity log
            $this->load->model('account/activity');

            $activity_data = array(
                'customer_id' => $this->customer->getId(),
                'name' => $this->customer->getFirstName() . ' ' . $this->customer->getLastName()
            );

            $this->model_account_activity->addActivity('password', $activity_data);
            $this->response->addHeader('Content-Type: application/json');
            $success = true;
        } else {
            $error = $this->error['password'];
        }

        ###### Return Json Response
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(
                json_encode(
                        array(
                            "customer_info" => $customer_info ? $customer_info : null,
                            "success" => $success ? $success : false,
                            "error" => $error ? $error : null
                        )
                )
        );
    }

    private function validateChangePass() {
        if ((utf8_strlen(html_entity_decode($this->request->post['password'], ENT_QUOTES, 'UTF-8')) < 4) || (utf8_strlen(html_entity_decode($this->request->post['password'], ENT_QUOTES, 'UTF-8')) > 40)) {
            $this->error['password'] = $this->language->get('error_password');
            return;
        }
        if (empty($this->request->post['oldpassword'])) {
            $this->error['password'] = $this->language->get('error_old_required');
        }
        if ($this->request->post['oldpassword'] && !$this->customer->checkOld($this->customer->getEmail(), $this->request->post['oldpassword'])) {
            $this->error['password'] = $this->language->get('error_oldpassword');
        }
        if ($this->request->post['confirm'] != $this->request->post['password']) {
            $this->error['password'] = $this->language->get('error_confirm');
        }

        return !$this->error;
    }

    public function forgotten() {
        /**
         * @api {post} /mapi/user/account/forgotten Forget User Password
         * @apiVersion 0.1.0
         * @apiName Forget User Password
         * @apiGroup Account
         * 
         * @apiParam {Object}  body
         * @apiParam {String} body.email 
         * 
         * * @apiParamExample {Object} Request-Example:
         *     {  
         * 	    "email"	: "admin@gmail.com"  
         *     }
         * 
         * @apiSuccessExample Success-Response:
         *     HTTP/1.1 200 OK
         *  {
         *   "success": true,
         *   "error": null,
         * }
         * 
         * @apiSuccess {Boolean} success
         * @apiSuccess {String} error
         * 
         */
        if ($this->customer->isLogged()) {
            $this->response->addHeader('HTTP/1.0 401 Unauthorized');
            $error = "You Are Already Login";
        } else {

            $this->load->language('account/forgotten');
            $this->load->model('account/customer');

            if ($this->request->server['REQUEST_METHOD'] == 'POST' && $this->validateForgot()) {
                $this->model_account_customer->editCode($this->request->post['email'], token(40));

                $this->session->data['success'] = $this->language->get('text_success');

                $error = null;
                $success = true;
            } else {

                $success = false;
                $error = array_values($this->error)[0];
            }
        }
        ###### Return Json Response
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(
                json_encode(
                        array(
                            "success" => $success ? $success : false,
                            "error" => $error ? $error : null
                        )
                )
        );
    }

    private function validateForgot() {
        if (!isset($this->request->post['email'])) {
            $this->error['warning'] = $this->language->get('error_email');
        } elseif (!$this->model_account_customer->getTotalCustomersByEmail($this->request->post['email'])) {
            $this->error['warning'] = $this->language->get('error_email');
        }

        // Check if customer has been approved.
        $customer_info = $this->model_account_customer->getCustomerByEmail($this->request->post['email']);

        if ($customer_info && !$customer_info['status']) {
            $this->error['warning'] = $this->language->get('error_approved');
        }

        return !$this->error;
    }

    public function editProfile() {
        /**
         * @api {post} /mapi/user/account/editProfile Edit User Profile
         * @apiVersion 0.1.0
         * @apiName Edit User Profile
         * @apiGroup Account
         * @apiHeader {String} Authorization Bearer token value.
         * 
         * @apiParam {String} firstname required
         * @apiParam {String} email   required
         * @apiParam {String} address required
         * 
         * @apiSuccessExample Success-Response:
         *     HTTP/1.1 200 OK
         *  * {
         * 	"success": true,
         * 	"data": {
         *              "message","Password changed successfully!"
         *          }
         * }
         * 
         * @apiSuccess {Object} data
         * @apiSuccess {Boolean} success
         * 
         */
        if (!$this->customer->isLogged()) {
            $this->response->addHeader('HTTP/1.0 401 Unauthorized');
            $error = "Please login to update profile!";
            $success = false;
        } else {

            $this->load->language('account/register');
            $this->load->model('account/customer');
            if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateEditProfile($this->request->post)) {
                
                $this->model_account_customer->editCustomer($this->customer->getId(), $this->request->post);
                
               
                $customer['data'] = $this->model_account_customer->getCustomer($this->request->post['customer_id']);
               
                $this->customer->SetCustomerInfo((array) $customer['data']);
                $success = true;
            } else {
                $error = $this->error['email'];
            }
        }
        ###### Return Json Response
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(
                json_encode(
                        array(
                            "success" => $success ? $success : false,
                            "error" => $error ? $error : null
                        )
                )
        );
    }

    private function validateEditProfile() {
        if ((utf8_strlen($this->request->post['email']) > 96) || !filter_var($this->request->post['email'], FILTER_VALIDATE_EMAIL)) {
            $this->error['email'] = $this->language->get('error_email');
        }

        if (($this->customer->getEmail() != $this->request->post['email']) && $this->model_account_customer->getTotalCustomersByEmail($this->request->post['email'])) {
            $this->error['email'] = $this->language->get('error_exists');
        }

        return !$this->error;
    }

    public function logout() {
        /**
         * @api {post} /mapi/user/account/logout User Logout
         * @apiVersion 0.1.0
         * @apiName Logout
         * @apiGroup Account
         * @apiHeader {String} Authorization Bearer token value.
         * 
         * @apiSuccess {Number} success 1: Success, 0: Fail.
         * @apiSuccess {Array} error  List error messages.
         * @apiSuccess {Array} data  [].
         * 
         */
        if ($this->customer->isLogged()) {
            $this->customer->logout();
            $this->response->addHeader('Content-Type: application/json');

            $this->response->setOutput(json_encode(["success" => true, "error" => null]));
        } else {
            $this->response->addHeader('Content-Type: application/json');

            $this->response->addHeader('HTTP/1.0 401 Unauthorized');
            $this->response->setOutput(json_encode(["success" => false, "erro" => "No Permission"]));
        }
    }

}
