<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of mapi
 *
 * @author SDS Dev
 */
class mapi {

    private $token;
    private $iat;
    private $nbf;
    private $exp;
    private $key = "mbk_app_api_key009";
    private $iss = "mbk_app_api_iss009";
    private $aud = "mbk_app_api_aud009";

    public function __construct($registery) {

        $this->iat = time();
        $this->nbf = time() + 1;
        $this->exp = time() + 1234567887654321;

        $this->jwt = $registery->get('jwt');

        $this->customer = $registery->get('customer');
        $this->request = $registery->get('request');
        $this->response = $registery->get('response');
        $this->session = $registery->get('session');
       
      
    }

    public function getKey() {
        return $this->key;
    }

    public function generateToken($data = array()) {
        $payload = array(
            "iss" => $this->iss,
            "aud" => $this->aud,
            "iat" => $this->iat,
            "nbf" => $this->nbf,
            "exp" => $this->exp,
            "data" => $data
        );
        return $this->token = $this->jwt->encode($payload, $this->key);
    }

    public function getToken() {
        return $this->token;
    }

    public function mapiCookie($jwt) {

        $decoded = $this->jwt->decode($jwt, $this->key, array('HS256'));

        if (is_object($decoded) && !empty($decoded)) {
            if (isset($decoded->data->mbk_mapi_session_id)) {
                return $decoded->data->mbk_mapi_session_id;
            } else {
                return '';
            }
        }
    }

    public function getUserInfo($jwt) {

        return $this->jwt->decode($jwt, $this->key, array('HS256')); 
    }

    public function verify($jwt) {

        if ($jwt) {
            try {
                $decoded = $this->jwt->decode($jwt, $this->key, array('HS256'));

                if (is_object($decoded) && !empty($decoded)) {
                    $this->customer->SetCustomerInfo((array) $decoded);
                    return true;
                } else {
                    return false;
                }
            } catch (\Exception $e) {
                return false;
            }
            return false;
        } else {
            return false;
        }
    }

    public function getAuthorizationHeader() {

        $headers = null;

        if (isset($this->request->server['Authorization'])) {
            $headers = trim($this->request->server["Authorization"]);
        } else if (isset($this->request->server['HTTP_AUTHORIZATION'])) { //Nginx or fast CGI
            $headers = trim($this->request->server["HTTP_AUTHORIZATION"]);
        } elseif (function_exists('apache_request_headers')) {
            $requestHeaders = apache_request_headers();
            // Server-side fix for bug in old Android versions (a nice side-effect of this fix means we don't care about capitalization for Authorization)
            $requestHeaders = array_combine(array_map('ucwords', array_keys($requestHeaders)), array_values($requestHeaders));
            //print_r($requestHeaders);
            if (isset($requestHeaders['Authorization'])) {
                $headers = trim($requestHeaders['Authorization']);
            }
        }

        if (!empty($headers)) {
            if (preg_match('/Bearer\s(\S+)/', $headers, $matches)) {
                return $matches[1];
            }
        }
        return null;
    }

    public function check() {
        $route = '';

        if (isset($this->request->get['_route_'])) {
            $route = $this->request->get['_route_'];
        }
        $token = $this->getAuthorizationHeader();

        if (isset($this->request->get['_route_'])) {
            $ignore = array(
                'mapi/error/not_found',
                'mapi/user/account/register',
                'mapi/user/account/tempregister',
                'mapi/user/account/login',
                'mapi/user/account/forgotten',
                'mapi/error/permission'
            );

            if (!in_array($route, $ignore) && !$this->verify($token)) {
                $this->error();
            }
        } else {
            if ($token != null || $this->verify($token)) {
                $this->error();
            }
        }
    }

    public function error() {
        header("HTTP/1.0 404 Not Found");
        header("Content-type:application/json");

        $data['success'] = false;
        $data['error'] = 'Permissions Denied! Invalid call to api.';
        $data['data'] = null;
        echo json_encode($data);
        exit;
    }

    //put your code here
}
