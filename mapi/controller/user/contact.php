<?php

class ControllerUserContact extends Controller {

    private $error = array();

    /**
     * @api {post} /mapi/information/Comments Submit Comment
     * @apiVersion 0.1.0
     * @apiName Submit Comment
     * @apiGroup Cms
     * @apiParam {Object}  body
     * @apiParam {String}  body.fname
     * @apiParam {String}  body.email
     * @apiParam {String}  body.Phone
     * @apiParam {String}  body.message
     * @apiHeader {String} Authorization Bearer token value.
     *
     * @apiSuccess {Number} success 1: Success, 0: Fail.
     * @apiSuccess {Array} error  List error messages.
     * @apiSuccess {Array} data  {}.
     *
     * @apiSuccessExample Success-Response:
     *     HTTP/1.1 200 OK
     *      {
     *         "success": 1,
     *         "error": [],
     *         "data": []
     *     }
     *
     */
    public function index() {
        ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
            $email = $_POST['email'];
            $fname = $_POST['fname'];
            $phone = $_POST['phone'];
            $message = $_POST['message'];
            // echo $email;
            $mail = new Mail();
            $mail->protocol = $this->config->get('config_mail_protocol');
            $mail->parameter = $this->config->get('config_mail_parameter');
            $mail->smtp_hostname = $this->config->get('config_mail_smtp_host');
            $mail->smtp_username = $this->config->get('config_mail_smtp_username');
            $mail->smtp_password = html_entity_decode($this->config->get('config_mail_smtp_password'), ENT_QUOTES, 'UTF-8');
            $mail->smtp_port = $this->config->get('config_mail_smtp_port');
            $mail->smtp_timeout = $this->config->get('config_mail_smtp_timeout');
            $mail->setTo($this->config->get('config_email'));//$this->config->get('config_email')
            $mail->setFrom($email);
            $mail->setSender($fname);
            $mail->setSubject($phone);

            $msg='';
            if (isset($message)) {
                $msg = 'Message : ' . $message;
            }
            $msg = 'fName : ' . $this->request->post['fname'] . '<br>'
            . 'phone :' . $this->request->post['phone'] . '<br>'
            . 'Email : ' . $this->request->post['email'] . '<br>'
            .$msg;

            $mail->setHtml($msg);
            $send  = $mail->send();
            echo $send;
          
            $this->response->addHeader('Content-Type: application/json');
            $this->response->setOutput(json_encode(["success" => 1, "error" => [], "data" => []]));
        } else {
            $this->response->addHeader('Content-Type: application/json');
            $this->response->setOutput(json_encode(["success" => 0, "error" => array_values($this->error), "data" => []]));
        }
    }

    protected function validate() {

        if ((utf8_strlen($this->request->post['fname']) < 1)) {
            $this->error['fname'] = "Please Enter Full Name.";
        }
        if ((utf8_strlen($this->request->post['phone']) < 1)) {
            $this->error['subject'] = "Please Enter Phone Number.";
        }

        return !$this->error;
    }

}

