<?php

class ControllerUserPayment extends Controller {

    public function __construct($registery) {

        parent::__construct($registery);

        $this->load->library('jwt/JWT');
        $registery->set('jwt', new JWT());
        $this->load->library('mapi');
        $this->mapi = new mapi($registery);

        $this->mapi->check();
    }

    public function index() {
        /**
         * @api {post} /mapi/user/payment Payment History
         * @apiVersion 0.1.0
         * @apiName Payment History
         * @apiGroup Account
         * 
         * @apiSuccessExample Success-Response:
         *     HTTP/1.1 200 OK
         * {
         *    "payments": [
         *        {
         *            "order_id": "14",
         *            "payment_method": "Cash On Delivery",
         *            "date_added": "08 Sep 2020",
         *            "total": "AED 1thousand_point300"
         *        }
         *    ],
         *    "success": true,
         *    "error": null
         * }
         * @apiSuccess {Object} data
         * @apiSuccess {Boolean} success
         * @apiSuccess {string} error
         * 
         */
       
      
        $this->load->language('account/order');

        $data = array();

        $this->load->model('account/order');
        $this->load->model('account/payment');

        $results = $this->model_account_payment->paymentHistoryForMobile($this->request->post['customer_id'],0, 10);
        
       
        
         
        //$results = $this->model_account_order->getOrders(0, 20);
        if ($results) {
            foreach ($results as $result) {

              $data['payment'][] = array(
                'payment_id' => $result['payment_id'],
                'amount' => $result['amount'],
                'currency' => $result['currency'],
                'response' => $result['response'],
                'trial' => $result['trial'],
                'date' => date('d M Y', strtotime($result['date'])),
                'status' => $result['status'] ? "Success" : "Failed"
            );
                $success=true;
            }
        } else {
            $error= "Sorryy! Payment history is not available.";
        }

###### Return Json Response
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(
                json_encode(
                        array(
                            "payments" => $data ? $data : 'null',
                            "success" => $success ? $success : false,
                            "error" => $error ? $error : null
                        )
                )
        );
    }

}
