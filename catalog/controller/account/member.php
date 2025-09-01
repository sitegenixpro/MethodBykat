<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Member
 * This Class holds the functionality of Membership
 * @author SDS Dev
 */
class ControllerAccountMember extends Controller {

    private $recurring = 'https://paymentservices.payfort.com/FortAPI/paymentApi';
    private $recurringSandboxHost = 'https://sbpaymentservices.payfort.com/FortAPI/paymentApi';
//    private $recurring = 'https://checkout.payfort.com/';
//    private $recurringSandboxHost = 'https://sbcheckout.payfort.com/';
    /*
     * To Generat Token
     */
    private $tokenizer = 'https://checkout.payfort.com/FortAPI/paymentPage';
    private $permanenttokenizer = 'https://paymentservices.payfort.com/FortAPI/paymentApi';
    private $sandboxTokenizer = 'https://sbcheckout.payfort.com/FortAPI/paymentPage';
    private $sandboxPermanentTokenizer = 'https://sbpaymentservices.payfort.com/FortAPI/paymentApi';

    public function __construct($registery) {

        parent::__construct($registery);

        $this->load->library('member');
    }

    public function index() {
        // session_start();
        // echo '<pre>' . print_r($this->session->data, true) . '</pre>';
        // die();
        if ($this->customer->isMember() || !isset($this->session->data['temp_customer_id'])) {
            $this->response->redirect($this->url->link('common/home'));
        }
        $this->load->language('account/member');
        if ($this->config->get('payment_payfort_fort_status')) {

            if ($this->config->get('payment_payfort_fort_entry_sandbox_mode')) {
                $data['action'] = $this->sandboxTokenizer;
            } else {
                $data['action'] = $this->tokenizer;
            }

            $merchantReference = $this->session->data['temp_customer_id'];
            $data['params'] = array(
                "access_code" => $this->config->get('payment_payfort_fort_entry_access_code'),
                // 'amount' => '1',
                // 'currency' => 'AED',
                // "customer_email" => 'rizwan@sigmads.com',
                "merchant_identifier" => $this->config->get('payment_payfort_fort_entry_merchant_identifier'),
                'merchant_reference' => $merchantReference . strtotime(date('m/d/Y', time())),
                "language" => 'en',
                "return_url" => $this->url->link("account/member/response"),
                "service_command" => "TOKENIZATION"
            );





            $data['params']['signature'] = $this->signature($data['params'], 'request');
            //echo '<pre>'; print_r($data['params']); exit;

            $arr_js_messages = array(
                'error_invalid_card_number' => $this->language->get('error_invalid_card_number'),
                'error_invalid_card_holder_name' => $this->language->get('error_invalid_card_holder_name'),
                'error_invalid_expiry_date' => $this->language->get('error_invalid_expiry_date'),
                'error_invalid_cvc_code' => $this->language->get('error_invalid_cvc_code'),
                'error_invalid_cc_details' => $this->language->get('error_invalid_cc_details'),
            );

            $data['arr_js_messages'] = $this->loadJsMessages($arr_js_messages);
            $data['months'] = array();

            for ($i = 1; $i <= 12; $i++) {
                $data['months'][] = array(
                    'text' => strftime('%B', mktime(0, 0, 0, $i, 1, 2000)),
                    'value' => sprintf('%02d', $i)
                );
            }

            $today = getdate();

            $data['year_expire'] = array();

            for ($i = $today['year']; $i < $today['year'] + 11; $i++) {
                $data['year_expire'][] = array(
                    'text' => strftime('%Y', mktime(0, 0, 0, 1, 1, $i)),
                    'value' => strftime('%y', mktime(0, 0, 0, 1, 1, $i))
                );
            }

            $data['currency'] = $this->config->get('config_currency');
            $data['subscription_amount'] = $this->config->get('config_monthly_fee');

            $data['column_left'] = $this->load->controller('common/column_left');
            $data['column_right'] = $this->load->controller('common/column_right');
            $data['content_top'] = $this->load->controller('common/content_top');
            $data['content_bottom'] = $this->load->controller('common/content_bottom');
            $data['footer'] = $this->load->controller('common/footer');
            $data['header'] = $this->load->controller('common/header');
            $data['THEME_PATH'] = THEME_PATH;
        }

        $this->response->setOutput($this->load->view('account/member', $data));
    }

    public function mobile() {

        if ($this->customer->isMember() || !isset($this->session->data['temp_customer_id'])) {
            $this->response->redirect($this->url->link('common/home'));
        }
        $this->load->language('account/member');
        if ($this->config->get('payment_payfort_fort_status')) {

            if ($this->config->get('payment_payfort_fort_entry_sandbox_mode')) {
                $data['action'] = $this->sandboxTokenizer;
            } else {
                $data['action'] = $this->tokenizer;
            }
            $merchantReference = $this->session->data['temp_customer_id'];
            $data['params'] = array(
                "access_code" => $this->config->get('payment_payfort_fort_entry_access_code'),
                'amount' => '1',
                'currency' => 'AED',
                // "customer_email" => 'saddamrao@gmail.com',
                "merchant_identifier" => $this->config->get('payment_payfort_fort_entry_merchant_identifier'),
                'merchant_reference' => $merchantReference,
                "language" => 'en',
                "return_url" => $this->url->link("account/member/responsemapi"),
                "service_command" => "TOKENIZATION"
            );
            $data['params']['signature'] = $this->signature($data['params'], 'request');

            $arr_js_messages = array(
                'error_invalid_card_number' => $this->language->get('error_invalid_card_number'),
                'error_invalid_card_holder_name' => $this->language->get('error_invalid_card_holder_name'),
                'error_invalid_expiry_date' => $this->language->get('error_invalid_expiry_date'),
                'error_invalid_cvc_code' => $this->language->get('error_invalid_cvc_code'),
                'error_invalid_cc_details' => $this->language->get('error_invalid_cc_details'),
            );

            $data['arr_js_messages'] = $this->loadJsMessages($arr_js_messages);
            $data['months'] = array();

            for ($i = 1; $i <= 12; $i++) {
                $data['months'][] = array(
                    'text' => strftime('%B', mktime(0, 0, 0, $i, 1, 2000)),
                    'value' => sprintf('%02d', $i)
                );
            }

            $today = getdate();

            $data['year_expire'] = array();

            for ($i = $today['year']; $i < $today['year'] + 11; $i++) {
                $data['year_expire'][] = array(
                    'text' => strftime('%Y', mktime(0, 0, 0, 1, 1, $i)),
                    'value' => strftime('%y', mktime(0, 0, 0, 1, 1, $i))
                );
            }

            $data['currency'] = $this->config->get('config_currency');
            $data['subscription_amount'] = $this->config->get('config_monthly_fee');

            $data['column_left'] = $this->load->controller('common/column_left');
            $data['column_right'] = $this->load->controller('common/column_right');
            $data['content_top'] = $this->load->controller('common/content_top');
            $data['content_bottom'] = $this->load->controller('common/content_bottom');
            $data['footer'] = $this->load->controller('common/footer');
            $data['header'] = $this->load->controller('common/header');
            $data['THEME_PATH'] = THEME_PATH;
        }

        $this->response->setOutput($this->load->view('account/member', $data));
    }

    public function updateMembershipStatus() {
        echo 'cron job tested agian';
        $this->load->model('account/payment');
        $result = $this->model_account_payment->getTrialExpiredMembers();
        $result2 = $this->model_account_payment->getSubsExpiredMembers();
        // echo"<pre>".print_r($result2, true)."</pre>";
        // die();

        if (isset($result)) {
            foreach ($result as $row) {
                // $this->refundPayment($response_params); 
                // $this->model_account_payment->updateMembership($row['email'], $type = 0);
                //$this->model_account_payment->endTrial($row['email'], $type = 0);
                $dataUP = $this->model_account_payment->UpdateStatus($row['customer_id']);
                $this->autoChargandScribe($row['customer_id'], 1);
                // echo"<pre>".print_r($row['customer_id'], true)."</pre>";
                //die();
            }
        }
        if (isset($result2)) {
            foreach ($result2 as $row) {
                // $this->refundPayment($response_params); 
                //  $this->model_account_payment->updateMembership($row['email'], $type = 0);
                //  $this->model_account_payment->endSubs($row['email'], $current = 0);
                $dataUP = $this->model_account_payment->UpdateStatus($row['customer_id']);
                $this->autoChargandScribe($row['customer_id'], 0);
                
            }
        }
        print_r($result);
        echo "Subuscribers Charged ";
        print_r($result2);
        exit;
    }

    public function responsemapi() {
        $response_params = array_merge($this->request->get, $this->request->post);
        $email = $this->session->data['temp_customer_email'];

        if (empty($response_params)) {
            $this->session->data['payfort_response_success'] = false;
            $this->session->data['payfort_response_message'] = "Processing Error";
        } else {

            $notIncludedParams = array('signature', 'route', 'signature', 'integration_type', '3ds');

            $responseSignature = $response_params['signature'];
            $user_id = $response_params['merchant_reference'];

            $responseGatewayParams = $response_params;
            foreach ($responseGatewayParams as $k => $v) {
                if (in_array($k, $notIncludedParams)) {
                    unset($responseGatewayParams[$k]);
                }
            }
            $calculatedSignature = $this->signature($responseGatewayParams, 'response');
            $this->session->data['payfort_response_success'] = true;
            $this->session->data['payfort_response_message'] = '';
            if ($responseSignature != $calculatedSignature) {
                $this->session->data['payfort_response_success'] = false;
                $this->session->data['payfort_response_message'] = 'Invalid signature.';
            } else {
                $response_code = $response_params['response_code'];
                $response_message = $response_params['response_message'];

                if (substr($response_code, 2) !== '000') {
                    $this->session->data['payfort_response_success'] = false;
                    $this->session->data['payfort_response_message'] = $response_message;
                } else {
                    $this->session->data['payfort_response_success'] = true;
                    $this->load->model('account/customer');
                    $this->load->language('account/success');

                    $member = $this->model_account_customer->tempCustomerDetails($user_id);
                    $email = $member['email'];

                    if ($member && !$this->customer->isLogged()) {
                        $member['details'] = unserialize($member['details']);
                        if (!$this->model_account_customer->getTotalCustomersByEmail($member['email'])) {
                            $this->model_account_customer->addCustomer($member['details'], 1);

                            // Clear any previous login attempts for unregistered accounts.
                            $this->model_account_customer->deleteLoginAttempts($member['email']);

                            $this->customer->login($member['email'], $member['details']['password']);

                            unset($this->session->data['guest']);
                            $this->session->data['payfort_response_message'] = $this->language->get('text_register');
                        } else {
                            $this->model_account_customer->updateMembership($this->session->data['temp_customer_email'], 1);
                            $this->session->data['payfort_response_message'] = $this->language->get('text_member');
                        }
                        $response_params['email'] = $this->session->data['temp_customer_email'];
                        $this->model_account_customer->removeTempCustomer($this->session->data['temp_customer_id']);
                        unset($this->session->data['temp_customer_id']);
                        unset($this->session->data['temp_customer_email']);
                    } else {
                        $response_params['email'] = $this->customer->getEmail();
                        $this->session->data['payfort_response_message'] = $this->language->get('text_member');
                        $this->model_account_customer->updateMembership($this->customer->getEmail(), 1);
                    }
                }
            }
            $response_params['status'] = $this->session->data['payfort_response_success'];
            $response_params['trial'] = 1;
            $response_params['currency'] = $this->config->get('config_currency');
            $this->load->model('account/payment');
            // $this->makeTempPayment($response_params); 
            //$this->createToken($response_params); 
            $response_params['email'] = $email;
            $token_name = $response_params['token_name'];
            //  $response_params= json_decode($response_params, TRUE);
            $response_params = $this->getPermanentToken($response_params);
            $response_params = json_decode($response_params, TRUE);
            $response_params['token_name'] = $token_name;
            $response_params['showexitbtn'] = 1;
            if ($response_params['status'] == 20) {

                $this->model_account_payment->addSubscription($response_params);
            }
            //  if(isset($response_params['3ds_url']) )
            //  {
            //    $this->response->redirect($response_params['3ds_url']);
            //       print_r($response_params['3ds_url']);
            //       echo 'url called';
            // exit;
            //   } else {
            //       $this->response->redirect($this->url->link('account/member/message'));
            //       print_r($response_params);
            //         echo 'url not called';
            // exit;
            ////}
            //$this->model_account_payment->addSubscription($response_params); 
        }
        $this->response->redirect($this->url->link('account/member/message&mbk_mapi_jwt=mapi'));
    }

    public function response() {
        $response_params = array_merge($this->request->get, $this->request->post);


        //$email;
        $email = $this->session->data['temp_customer_email'];
        if (empty($response_params)) {
            $this->session->data['payfort_response_success'] = false;
            $this->session->data['payfort_response_message'] = "Processing Error";
        } else {

            $notIncludedParams = array('signature', 'route', 'signature', 'integration_type', '3ds');

            $responseSignature = $response_params['signature'];
            $user_id = $response_params['merchant_reference'];

            $responseGatewayParams = $response_params;
            foreach ($responseGatewayParams as $k => $v) {
                if (in_array($k, $notIncludedParams)) {
                    unset($responseGatewayParams[$k]);
                }
            }
            $calculatedSignature = $this->signature($responseGatewayParams, 'response');
            $_SESSION['signature'] = $calculatedSignature;
            // echo '<pre>' . print_r($responseSignature, true) . '</pre>';
            // echo '<pre>' . print_r($calculatedSignature, true) . '</pre>';



            $this->session->data['payfort_response_success'] = true;
            $this->session->data['payfort_response_message'] = '';
            if (trim($responseSignature) != trim($calculatedSignature)) {
                // die('No match');
                $this->session->data['payfort_response_success'] = false;
                $this->session->data['payfort_response_message'] = 'Invalid signature.';
            } else {


                $response_code = $response_params['response_code'];
                $response_message = $response_params['response_message'];

                // echo '<pre>' . print_r(substr($response_code, 2), true) . '</pre>';
            //    echo '<pre>' . print_r($response_message, true) . '</pre>';
                

                if (substr($response_code, 2) !== '000') {
                    // die('Mismatch');
                    $this->session->data['payfort_response_success'] = false;
                    $this->session->data['payfort_response_message'] = $response_message;
                     
                } else {

                    // die('match');
                    $this->session->data['payfort_response_success'] = true;
                    $this->load->model('account/customer');
                    $this->load->language('account/success');

                    $member = $this->model_account_customer->tempCustomerDetails2();
                    // echo '<pre>' . print_r($member, true) . '</pre>';
                    // die();
                    $email = $member['email'];
                    // echo '<pre>' . print_r($email, true) . '</pre>';
                    // die();
                    $customer_id = 0;
                    if ($member && !$this->customer->isLogged()) {
                        $member['details'] = unserialize($member['details']);
                        if (!$this->model_account_customer->getTotalCustomersByEmail($member['email'])) {
                            
                            $customer_id = $this->model_account_customer->addCustomer($member['details'], 1);
                            // echo "IN";
                            // die();
                            // Clear any previous login attempts for unregistered accounts.
                            // $this->model_account_customer->deleteLoginAttempts($member['email']);

                            // $this->customer->login($member['email'], $member['details']['password']);

                            // unset($this->session->data['guest']);
                            // $this->session->data['payfort_response_message'] = $this->language->get('text_register');
                            // die($id);
                        } else {
                            // die('22');
                            $this->model_account_customer->updateMembership($email, 1);
                            $this->session->data['payfort_response_message'] = $this->language->get('text_member');
                        }
                        $response_params['email'] = $email;
                        $this->model_account_customer->removeTempCustomer($member['temp_customer_id']);
                        unset($this->session->data['temp_customer_id']);
                        unset($this->session->data['temp_customer_email']);
                    } else {
                    //     echo '<pre>' . print_r($this->session->data, true) . '</pre>';
                    // die('k');
                        $response_params['email'] = $this->session->data['temp_customer_email'];

                        $this->session->data['payfort_response_message'] = $this->language->get('text_member');

                   
                        $this->model_account_customer->updateMembership($this->customer->getEmail(), 1);
                    }
                }
            }
            // echo '<pre>' . print_r($this->session->data, true) . '</pre>';
            // die('k2');
            $response_params['status'] = $this->session->data['payfort_response_success'];
            $response_params['trial'] = 1;
            $response_params['currency'] = $this->config->get('config_currency');
            $this->load->model('account/payment');
            // $this->makeTempPayment($response_params); 
            //$this->createToken($response_params); 
            $response_params['email'] = $email;
            $token_name = $response_params['token_name'];
            // echo '<pre>';
            //  print_r($response_params);
             
            // echo 'first called';
            //  $response_params= json_decode($response_params, TRUE);
            $response_params = $this->getPermanentToken($response_params);
            $response_params = json_decode($response_params, TRUE);
            $response_params['token_name'] = $token_name;
            $response_params['customer_id'] = $customer_id;
            // print_r($response_params);
            // echo 'url called';
            // echo '<pre>' . print_r($this->session->data, true) . '</pre>';
            
            // echo $response_params['status'];
            // die();
             //exit;
            if ($response_params['status'] == "20") {
                $this->response->redirect($response_params['3ds_url']);
                exit;
            } elseif ($response_params['status'] == "14") {
                $this->session->data['payfort_response_success'] = true;
                $this->session->data['payfort_response_message']=$response_params['response_message'];
                $this->model_account_payment->addSubscription($response_params);

                $mail = new Mail($this->config->get('config_mail_engine'));
                $mail->parameter = $this->config->get('config_mail_parameter');
                $mail->smtp_hostname = $this->config->get('config_mail_smtp_hostname');
                $mail->smtp_username = $this->config->get('config_mail_smtp_username');
                $mail->smtp_password = html_entity_decode($this->config->get('config_mail_smtp_password'), ENT_QUOTES, 'UTF-8');
                $mail->smtp_port = $this->config->get('config_mail_smtp_port');
                $mail->smtp_timeout = $this->config->get('config_mail_smtp_timeout');

                $embody = "Account has been created, You have 7 days free trial.  <br> Thanks <br>";

                $mail->setTo($email);
                $mail->setFrom($this->config->get('config_email'));
                $mail->setReplyTo($this->request->post['email']);
                $mail->setSender(html_entity_decode("Method By KAT", ENT_QUOTES, 'UTF-8'));
                $mail->setSubject('Metho By KAT! Account Created');
                $mail->setHtml($embody);
                $mail->send();
            } else {
                $this->session->data['payfort_response_success'] = false;
                $this->session->data['payfort_response_message'] = $response_params['response_message'];
            }
            //  if(isset($response_params['3ds_url']) )
            //  {
            //    $this->response->redirect($response_params['3ds_url']);
            //       print_r($response_params['3ds_url']);
            //       echo 'url called';
            // exit;
            //   } else {
            //       $this->response->redirect($this->url->link('account/member/message'));
            //       print_r($response_params);
            //         echo 'url not called';
            // exit;
            ////}
            //$this->model_account_payment->addSubscription($response_params); 
        }
        $this->response->redirect($this->url->link('account/member/message'));
    }

    public function savePaymentToken() {
        $this->load->model('account/payment');
        $this->load->model('account/customer');
        // echo '<pre>' . print_r($this->request->post, true) . '</pre>';
        //     die();
        $data= $this->request->post;
        $data2 = $this->model_account_payment->get_customer($data['customer_email']);
        $data['customer_id'] = $data2[0]['customer_id'];
        $this->session->data['payfort_response_message']= $data['response_message'];
        if ($data['status'] == "14") {
            $this->session->data['payfort_response_success'] = true;
        //$this->session->data['payfort_response_message']=$response_params['response_message'];
        $this->model_account_payment->addSubscription($data);

        $mail = new Mail($this->config->get('config_mail_engine'));
        $mail->parameter = $this->config->get('config_mail_parameter');
        $mail->smtp_hostname = $this->config->get('config_mail_smtp_hostname');
        $mail->smtp_username = $this->config->get('config_mail_smtp_username');
        $mail->smtp_password = html_entity_decode($this->config->get('config_mail_smtp_password'), ENT_QUOTES, 'UTF-8');
        $mail->smtp_port = $this->config->get('config_mail_smtp_port');
        $mail->smtp_timeout = $this->config->get('config_mail_smtp_timeout');

        $embody = "Account has been created, You have 7 days free trial.  <br> Thanks <br>";

        $mail->setTo($this->request->post['customer_email']);
        $mail->setFrom($this->config->get('config_email'));
        $mail->setReplyTo($this->request->post['email']);
        $mail->setSender(html_entity_decode("Method By KAT", ENT_QUOTES, 'UTF-8'));
        $mail->setSubject('Metho By KAT! Account Created');
        $mail->setHtml($embody);
        $mail->send();
        http_response_code(302);
        $this->response->redirect($this->url->link('account/member/message'));
        exit;
        } elseif ($data['status'] == "00") {
            $this->session->data['payfort_response_success'] = true;
        http_response_code(302);
        $this->response->redirect($this->url->link('account/member/message3'));
        exit;
        }  else {
            // die($data['response_message']);
            $this->session->data['payfort_response_success'] = 0;
            $this->session->data['payfort_response_message'] = $data['response_message'];

            http_response_code(302);
            $this->response->redirect($this->url->link('account/member/message2'));
            exit;
        }
        // print_r($this->session->data);
        //     die();
        
        
    }

    public function makeTempPayment($data) {
        echo '<br/>';
        echo 'temp payment  function';

        $client  = @$_SERVER['HTTP_CLIENT_IP'];
        $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
        $remote  = $_SERVER['REMOTE_ADDR'];

        if(filter_var($client, FILTER_VALIDATE_IP))
        {
            $ip = $client;
        }
        elseif(filter_var($forward, FILTER_VALIDATE_IP))
        {
            $ip = $forward;
        }
        else
        {
            $ip = $remote;
        }

        //make token permanent 
        $sParams = array(
            "access_code" => $data['access_code'],
            "amount" => 1,
            "command" => "AUTHORIZATION",
            "currency" => 'AED',
            "customer_email" => 'saddamrao@gmail.com',
            "customer_ip" => $ip, //$data['REMOTE_ADDR'],
            "language" => 'en',
            "merchant_identifier" => $data['merchant_identifier'],
            "merchant_reference" => $data['merchant_reference'], //. '-'. strtotime(date('m/d/Y', time()))
            "token_name" => $data['token_name'],
        );

        //  $sParams['card_number'] = $data['card_number'];
        //  $sParams['expiry_date'] = $data['expiry_date'];
        //$sParams['return_url'] = 'http://mbk.lbatechnologies.com/index.php' ;

        $sParams['signature'] = $this->signature($sParams);
        $headers = array(
            'Content-Type:application/json'
        );
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://sbpaymentservices.payfort.com/FortAPI/paymentApi');
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($sParams));
        $result = curl_exec($ch);
        curl_close($ch);
        echo $result;
        exit;
    }

    public function getPermanentToken($data) {
        echo '<br/>';
        echo 'update token function';

        $client  = @$_SERVER['HTTP_CLIENT_IP'];
        $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
        $remote  = $_SERVER['REMOTE_ADDR'];

        if(filter_var($client, FILTER_VALIDATE_IP))
        {
            $ip = $client;
        }
        elseif(filter_var($forward, FILTER_VALIDATE_IP))
        {
            $ip = $forward;
        }
        else
        {
            $ip = $remote;
        }

        $tData = array(
            "access_code" => $data['access_code'],
            "amount" => '1',
            "command" => "PURCHASE",
            "currency" => 'AED',
            "customer_email" => $data['email'],
            "customer_ip" => $ip, //$_SERVER['REMOTE_ADDR'],
            "language" => 'en',
            "merchant_identifier" => $data['merchant_identifier'],
            "merchant_reference" => $data['merchant_reference'], //. '-'. strtotime(date('m/d/Y', time()))
            "token_name" => $data['token_name'],
        );


        $tData['signature'] = $this->signature($tData, 'request');
        //  $tData['customer_ip'] = '192.168.8.102';
        //  $tData['token_name'] = $data['token_name'];
        $headers = array(
            'Content-Type:application/json'
        );

        //s print_r($tData);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://sbpaymentservices.payfort.com/FortAPI/paymentApi');
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($tData));

        $result = curl_exec($ch);
        curl_close($ch);
        echo '<pre>';
        print_r($result);
        // exit;
        return $result;
    }

    public function createToken($data) {
        echo '<br/>';
        echo 'create token function';
        //make token permanent 
        $sParams = array(
            "service_command" => "CREATE_TOKEN",
            "access_code" => $data['access_code'],
            "merchant_identifier" => $data['merchant_identifier'],
            "merchant_reference" => $data['merchant_reference'], //. '-'  . strtotime(date('m/d/Y', time()))
            "card_number" => $data['card_number'],
            "expiry_date" => $data['expiry_date'],
            "return_url" => 'http://mbk.scdwapps.com/index.php',
            //  "amount" => 1,
            //"currency" => 'AED',
            "language" => 'en',
                // "customer_email" => 'saddamrao@gmail.com',
                // "customer_ip" => $data['REMOTE_ADDR'],
                //"token_name" => $data['token_name'],    
        );

        //  $sParams['card_number'] = $data['card_number'];
        //  $sParams['expiry_date'] = $data['expiry_date'];
        //$sParams['return_url'] = 'http://mbk.lbatechnologies.com/index.php' ;

        $sParams['signature'] = $this->signature($sParams);
        $headers = array(
            'Content-Type:application/json'
        );
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://sbpaymentservices.payfort.com/FortAPI/paymentApi');
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($sParams));

        $result = curl_exec($ch);
        curl_close($ch);
        echo $result;
        exit;
    }

    public function refund() {

        $this->load->model('account/payment');
        $result = $this->model_account_payment->getMembersForRefund();

        foreach ($result as $row) {
            $this->refundPayment($row);
        }
    }

    public function refundPayment($data) {
        echo '<br/>';
        echo 'refund token function';


        $url = 'https://sbpaymentservices.payfort.com/FortAPI/paymentApi';


        $arrData = array(
            'access_code' => 'qTpsOOzHKdrFooJpoE10',
            'amount' => '1',
            'command' => 'REFUND',
            'currency' => 'AED',
            'fort_id' => $data['fort_id'],
            //'fort_id' => '169996200000668341',
            'language' => 'en',
            'merchant_identifier' => '6f07c0ec',
                //'merchant_reference' => '23-sawew'.'-'.rand(1,900),
                //'maintenance_reference' => '2-664',
        );
        $arrData['signature'] = $this->signature($arrData, 'request');
        // $arrData['fort_id']='169996200000509307';
        // $arrData['maintenance_reference']='2-664';
        // print_r($arrData);

        $headers = array(
            'Content-Type:application/json'
        );


        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($arrData));

        $result = curl_exec($ch);
        curl_close($ch);
        return $result;
        // exit;
    }

    public function message() {
        if (isset($this->session->data['payfort_response_success'])) {

            $data['success'] = $this->session->data['payfort_response_success'];

            $data['message'] = $this->session->data['payfort_response_message'];
            unset($this->session->data['payfort_response_success']);
            unset($this->session->data['payfort_response_message']);
            $data['column_left'] = $this->load->controller('common/column_left');
            $data['column_right'] = $this->load->controller('common/column_right');
            $data['content_top'] = $this->load->controller('common/content_top');
            $data['content_bottom'] = $this->load->controller('common/content_bottom');
            $data['footer'] = $this->load->controller('common/footer');
            $data['header'] = $this->load->controller('common/header');
            if (isset($this->request->get['mbk_mapi_jwt'])) {
                $data['showexitbtn'] = 1;
            }

            $data['THEME_PATH'] = THEME_PATH;
            $data['payed'] = 1;
            $this->response->setOutput($this->load->view('account/member_response', $data));
        } else {
            $data['payed'] = 2;
            $this->response->redirect($this->url->link('error/not_found'));
        }
    }

    public function message2() {
        // if (isset($this->session->data['payfort_response_success'])) {

            // $data['success'] = $this->session->data['payfort_response_success'];

            $data['message'] = 'Payment Failed'; //$this->session->data['payfort_response_message'];
            unset($this->session->data['payfort_response_success']);
            unset($this->session->data['payfort_response_message']);
            $data['column_left'] = $this->load->controller('common/column_left');
            $data['column_right'] = $this->load->controller('common/column_right');
            $data['content_top'] = $this->load->controller('common/content_top');
            $data['content_bottom'] = $this->load->controller('common/content_bottom');
            $data['footer'] = $this->load->controller('common/footer');
            $data['header'] = $this->load->controller('common/header');
            if (isset($this->request->get['mbk_mapi_jwt'])) {
                $data['showexitbtn'] = 1;
            }

            $data['THEME_PATH'] = THEME_PATH;
            $data['payed'] = 1;
            $this->response->setOutput($this->load->view('account/member_response', $data));
        // } else {
            // $data['payed'] = 2;
            // $this->response->redirect($this->url->link('error/not_found'));
        // }
    }
    public function message3() {
        // if (isset($this->session->data['payfort_response_success'])) {

            // $data['success'] = $this->session->data['payfort_response_success'];

            $data['message'] = 'Order Already Processed'; //$this->session->data['payfort_response_message'];
            unset($this->session->data['payfort_response_success']);
            unset($this->session->data['payfort_response_message']);
            $data['column_left'] = $this->load->controller('common/column_left');
            $data['column_right'] = $this->load->controller('common/column_right');
            $data['content_top'] = $this->load->controller('common/content_top');
            $data['content_bottom'] = $this->load->controller('common/content_bottom');
            $data['footer'] = $this->load->controller('common/footer');
            $data['header'] = $this->load->controller('common/header');
            if (isset($this->request->get['mbk_mapi_jwt'])) {
                $data['showexitbtn'] = 1;
            }

            $data['THEME_PATH'] = THEME_PATH;
            $data['payed'] = 1;
            $this->response->setOutput($this->load->view('account/member_response', $data));
        // } else {
            // $data['payed'] = 2;
            // $this->response->redirect($this->url->link('error/not_found'));
        // }
    }

    private function loadJsMessages($messages, $isReturn = true, $category = 'payfort_fort') {
        $result = '';
        foreach ($messages as $label => $translation) {
            $result .= "arr_messages['{$category}.{$label}']='" . $translation . "';\n";
        }
        if ($isReturn) {
            return $result;
        } else {
            echo $result;
        }
    }

    /**
     * calculate fort signature
     * @param array $arrData
     * @param string $signType request or response
     * @return string fort signature
     */
    private function signature($arrData, $request = 'request') {
        $shaString = '';
        ksort($arrData);
        foreach ($arrData as $key => $value) {
            $shaString .= "$key=$value";
        }
        $shaString = $this->config->get('payment_payfort_fort_entry_' . $request . '_sha_phrase') . $shaString . $this->config->get('payment_payfort_fort_entry_' . $request . '_sha_phrase');


        return hash($this->config->get('payment_payfort_fort_entry_hash_algorithm'), $shaString);
    }

    public function autoChargandScribe($customerID, $trial) {
        $this->load->model('account/payment');
        $expired_trials = $this->model_account_payment->getCustomerForSubscribe($customerID, $trial);
        // print_r($expired_trials);
        // exit;
        //$expired_subscriptions = $this->model_account_payment->getExpiredMembers(0);
        // $emails = array_column($expired_trials, 'email', 'customer_id') + array_column($expired_subscriptions, 'email', 'customer_id');
        // $members = array_column($expired_trials, 'payment_token', 'customer_id') + array_column($expired_subscriptions, 'payment_token', 'customer_id');
        //echo '<pre>';

        if ($this->config->get('payment_payfort_fort_status')) {

            if ($this->config->get('payment_payfort_fort_entry_sandbox_mode')) {
                $url = $this->recurringSandboxHost;
            } else {
                $url = $this->recurring;
            }
            $params = array(
                "command" => "PURCHASE",
                "access_code" => $this->config->get('payment_payfort_fort_entry_access_code'),
                "merchant_identifier" => $this->config->get('payment_payfort_fort_entry_merchant_identifier'),
                "amount" => $this->config->get('config_monthly_fee') * 100,
                "currency" => $this->config->get('config_currency'),
                "language" => 'en'
            );
            //$params['merchant_reference'] = '169996200000668341';

            $params['merchant_reference'] = $expired_trials[0]['fort_id'];
            $params['customer_email'] = $expired_trials[0]['email'];
            $params['token_name'] = $expired_trials[0]['token_name'];
            $params['eci'] = 'RECURRING';
            echo '<pre>';

            $params['signature'] = $this->signature($params);
            $headers = array(
                'Content-Type:application/json'
            );

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));

            $result = curl_exec($ch);
            curl_close($ch);
            echo $result;
            $response_params = json_decode($result, TRUE);
            echo $response_params;

            $response_params['refund'] = 1;
            $response_params['trial'] = 0;
            $response_params['currunt'] = 1;


            if ($response_params['status'] == '14') {
                $this->model_account_payment->updateMembershipPayment($customerID, $type = 1);
                $response_params['customer_id'] = $customerID;
                $response_params['amount'] = $this->config->get('config_monthly_fee');
                $this->model_account_payment->addSubscription($response_params);
                $this->session->data['payfort_response_success'] = true;
                $this->session->data['payfort_response_message'] = $this->language->get('text_member');


                echo"<pre>ok" . print_r($response_params, true) . "</pre>";
                
                $mail = new Mail($this->config->get('config_mail_engine'));
                $mail->parameter = $this->config->get('config_mail_parameter');
                $mail->smtp_hostname = $this->config->get('config_mail_smtp_hostname');
                $mail->smtp_username = $this->config->get('config_mail_smtp_username');
                $mail->smtp_password = html_entity_decode($this->config->get('config_mail_smtp_password'), ENT_QUOTES, 'UTF-8');
                $mail->smtp_port = $this->config->get('config_mail_smtp_port');
                $mail->smtp_timeout = $this->config->get('config_mail_smtp_timeout');

                $embody = "You have Renewed Your Subscription. Please check Your Acount to see the Status of Your Subscription  <br> Thanks <br>";

                $mail->setTo($params['customer_email']);
                $mail->setFrom($this->config->get('config_email'));
                $mail->setReplyTo($this->request->post['email']);
                $mail->setSender(html_entity_decode("Method By KAT", ENT_QUOTES, 'UTF-8'));
                $mail->setSubject('Metho By KAT! Subscription Renewd');
                $mail->setHtml($embody);
                $mail->send();
                //die();
                return 1;
            } else {
                if ($trial == 1) {
                    $this->load->model('account/payment');
                    $this->model_account_payment->updateMembership($response_params['email'], $type = 0);
                    $this->model_account_payment->endTrial($expired_trials[0]['payment_id'], $type = 0);
                    echo"<pre>1" . print_r($expired_trials[0]['payment_id'], true) . "</pre>";
                    // die();
                } else {

                    $this->load->model('account/payment');
                    $this->model_account_payment->updateMembership($response_params['email'], $type = 0);
                    $this->model_account_payment->endSubs($expired_trials[0]['payment_id'], $customerID, $current = 0);
                    echo"<pre>0" . print_r($expired_trials[0]['payment_id'], true) . "</pre>";
                    // die();
                }
                return 0;
            }

            echo 'fail';
            print_r($response_params);
            //  exit;
            //$this->response->redirect($this->url->link('account/member/message'));       
        }
    }
    public function subscribe_auto($id) {

        $tmpData = array();
        echo '<br/>';
        echo 'Subscription  token function';
        

//      if (isset($this->request->post['subscribe_members']) && !empty($this->request->post['subscribe_members'])) {

        $this->load->model('account/payment');
        $this->load->model('account/customer');
        $expired_trials = $this->model_account_payment->getCustomerForSubscribe($this->customer->getId(), 'manually');

        // $expired_subscriptions = $this->model_account_payment->getExpiredMembers(0);
        // $emails = array_column($expired_trials, 'email', 'customer_id') + array_column($expired_subscriptions, 'email', 'customer_id');
        // $members = array_column($expired_trials, 'payment_token', 'customer_id') + array_column($expired_subscriptions, 'payment_token', 'customer_id');
        //echo '<pre>';
        // print_r($expired_trials);
        //exit;
        if ($this->config->get('payment_payfort_fort_status')) {

            if ($this->config->get('payment_payfort_fort_entry_sandbox_mode')) {
                $url = $this->recurringSandboxHost;
            } else {
                $url = $this->recurring;
            }
            $params = array(
                "command" => "PURCHASE",
                "access_code" => $this->config->get('payment_payfort_fort_entry_access_code'),
                "merchant_identifier" => $this->config->get('payment_payfort_fort_entry_merchant_identifier'),
                "amount" => $this->config->get('config_monthly_fee') * 100,
                "currency" => $this->config->get('config_currency'),
                "language" => 'en'
            );
            // echo "<pre>".print_r($params, true)."</pre>";
            // die();
            //$params['merchant_reference'] = '169996200000668341';

            $params['merchant_reference'] = $expired_trials[0]['fort_id'];
            $params['customer_email'] = $expired_trials[0]['email'];
            $params['token_name'] = $expired_trials[0]['token_name'];
            $params['amount'] = $params['amount'] / 100;
            $params['eci'] = 'RECURRING';
            echo '<pre>';
            print_r($params);
            //  exit;
            $params['signature'] = $this->signature($params);
            $headers = array(
                'Content-Type:application/json'
            );
            $this->load->model('account/payment');
            $this->model_account_payment->updateMembershipPayment($this->customer->getId(), $type = 1);

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));

            $result = curl_exec($ch);
            curl_close($ch);
            echo $result;
            // echo "<pre>".print_r($expired_trials, true)."</pre>";
            // die();
            $response_params = json_decode($result, TRUE);
            if ($response_params['status'] == 14) {

                $response_params['refund'] = 1;
                $response_params['trial'] = 0;
                $response_params['current'] = 1;
                $this->model_account_payment->addSubscription($response_params);
                $this->session->data['payfort_response_success'] = true;
                $this->session->data['payfort_response_message'] = $this->language->get('text_member');

                $mail = new Mail($this->config->get('config_mail_engine'));
                $mail->parameter = $this->config->get('config_mail_parameter');
                $mail->smtp_hostname = $this->config->get('config_mail_smtp_hostname');
                $mail->smtp_username = $this->config->get('config_mail_smtp_username');
                $mail->smtp_password = html_entity_decode($this->config->get('config_mail_smtp_password'), ENT_QUOTES, 'UTF-8');
                $mail->smtp_port = $this->config->get('config_mail_smtp_port');
                $mail->smtp_timeout = $this->config->get('config_mail_smtp_timeout');

                $embody = "You have Purchased/ Renewed Your Subscription. Please check Your Acount to see the Status of Your Subscription  <br> Thanks <br>";

                $mail->setTo($params['customer_email']);
                $mail->setFrom($this->config->get('config_email'));
                $mail->setReplyTo($this->request->post['email']);
                $mail->setSender(html_entity_decode("Method By KAT", ENT_QUOTES, 'UTF-8'));
                $mail->setSubject('Metho By KAT! Subscription Renewd');
                $mail->setHtml($embody);
                $mail->send();

                $this->response->redirect($this->url->link('account/member/message'));
            }
            //  exit;
            //print_r($params['signature']);
            // exit;


            foreach ($members as $customer_id => $token) {


                $params['merchant_reference'] = $customer_id;
                $params['customer_email'] = $emails[$customer_id];
                $params['token_name'] = $token;
                //genrate signature to get token
                // echo '<pre>';
                //  print_r($params);
                // exit;

                $params['signature'] = $this->signature($params);




                $params['merchant_reference'] = number_format((float) $customer_id, 1, '.', '');
                $params['amount'] = number_format((float) $this->config->get('config_monthly_fee') * 100, 1, '.', '');
                $params['token_name'] = $token;
                $headers = array(
                    'Content-Type:application/json'
                );


                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));

                $result = curl_exec($ch);
                curl_close($ch);
                echo $result;
                // exit;
//             
//                sleep(1);
            }//loop closingg
        }

//        }
                
        $this->response->redirect("/account");
    }

    public function subscribe() {

        $tmpData = array();
        echo '<br/>';
        echo 'Subscription  token function';
        

//      if (isset($this->request->post['subscribe_members']) && !empty($this->request->post['subscribe_members'])) {

        $this->load->model('account/payment');
        $this->load->model('account/customer');
        $expired_trials = $this->model_account_payment->getCustomerForSubscribe($this->customer->getId(), 'manually');

        // $expired_subscriptions = $this->model_account_payment->getExpiredMembers(0);
        // $emails = array_column($expired_trials, 'email', 'customer_id') + array_column($expired_subscriptions, 'email', 'customer_id');
        // $members = array_column($expired_trials, 'payment_token', 'customer_id') + array_column($expired_subscriptions, 'payment_token', 'customer_id');
        //echo '<pre>';
        // print_r($expired_trials);
        //exit;
        if ($this->config->get('payment_payfort_fort_status')) {

            if ($this->config->get('payment_payfort_fort_entry_sandbox_mode')) {
                $url = $this->recurringSandboxHost;
            } else {
                $url = $this->recurring;
            }
            $params = array(
                "command" => "PURCHASE",
                "access_code" => $this->config->get('payment_payfort_fort_entry_access_code'),
                "merchant_identifier" => $this->config->get('payment_payfort_fort_entry_merchant_identifier'),
                "amount" => $this->config->get('config_monthly_fee') * 100,
                "currency" => $this->config->get('config_currency'),
                "language" => 'en'
            );
            // echo "<pre>".print_r($params, true)."</pre>";
            // die();
            //$params['merchant_reference'] = '169996200000668341';

            $params['merchant_reference'] = $expired_trials[0]['fort_id'];
            $params['customer_email'] = $expired_trials[0]['email'];
            $params['token_name'] = $expired_trials[0]['token_name'];
            $params['eci'] = 'RECURRING';
            echo '<pre>';
            print_r($params);
            //  exit;
            $params['signature'] = $this->signature($params);
            $headers = array(
                'Content-Type:application/json'
            );
            $this->load->model('account/payment');
            $this->model_account_payment->updateMembershipPayment($this->customer->getId(), $type = 1);

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));

            $result = curl_exec($ch);
            curl_close($ch);
            echo $result;
            // echo "<pre>".print_r($expired_trials, true)."</pre>";
            // die();
            $response_params = json_decode($result, TRUE);
            if ($response_params['status'] == 14) {

                $response_params['refund'] = 1;
                $response_params['trial'] = 0;
                $response_params['current'] = 1;
                $response_params['amount'] = $response_params['amount'] / 100;
                $this->model_account_payment->addSubscription($response_params);
                $this->session->data['payfort_response_success'] = true;
                $this->session->data['payfort_response_message'] = $this->language->get('text_member');

                $mail = new Mail($this->config->get('config_mail_engine'));
                $mail->parameter = $this->config->get('config_mail_parameter');
                $mail->smtp_hostname = $this->config->get('config_mail_smtp_hostname');
                $mail->smtp_username = $this->config->get('config_mail_smtp_username');
                $mail->smtp_password = html_entity_decode($this->config->get('config_mail_smtp_password'), ENT_QUOTES, 'UTF-8');
                $mail->smtp_port = $this->config->get('config_mail_smtp_port');
                $mail->smtp_timeout = $this->config->get('config_mail_smtp_timeout');

                $embody = "You have Renewed Your Subscription. Please check Your Acount to see the Status of Your Subscription  <br> Thanks <br>";

                $mail->setTo($params['customer_email']);
                $mail->setFrom($this->config->get('config_email'));
                $mail->setReplyTo($this->request->post['email']);
                $mail->setSender(html_entity_decode("Method By KAT", ENT_QUOTES, 'UTF-8'));
                $mail->setSubject('Metho By KAT! Subscription Renewd');
                $mail->setHtml($embody);
                $mail->send();

                $this->response->redirect($this->url->link('account/member/message'));
            }
            //  exit;
            //print_r($params['signature']);
            // exit;


            foreach ($members as $customer_id => $token) {


                $params['merchant_reference'] = $customer_id;
                $params['customer_email'] = $emails[$customer_id];
                $params['token_name'] = $token;
                //genrate signature to get token
                // echo '<pre>';
                //  print_r($params);
                // exit;

                $params['signature'] = $this->signature($params);




                $params['merchant_reference'] = number_format((float) $customer_id, 1, '.', '');
                $params['amount'] = number_format((float) $this->config->get('config_monthly_fee') * 100, 1, '.', '');
                $params['token_name'] = $token;
                $headers = array(
                    'Content-Type:application/json'
                );


                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));

                $result = curl_exec($ch);
                curl_close($ch);
                echo $result;
                // exit;
//             
//                sleep(1);
            }//loop closingg
        }

//        }
                
        $this->response->redirect("/account");
    }

}
