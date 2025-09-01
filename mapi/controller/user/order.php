<?php

class ControllerUserOrder extends Controller {

    private $error = array();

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
         * @api {post} /mapi/user/order Orders
         * @apiVersion 0.1.0
         * @apiName User Orders
         * @apiGroup Account
         * 
         * @apiSuccessExample Success-Response:
         *     HTTP/1.1 200 OK
         * {
         *   "orders": [
         *       {
         *           "order_id": "14",
         *           "name": "Umer ",
         *           "status": "Order under process",
         *           "date_added": "08pm30UTC_f2020Tue, 08 Sep 2020 15:04:39 +000009pm30_39032020Tue, 08 Sep 2020 15:04:39 +000030",
         *           "products": 2,
         *           "total": "AED 1thousand_point300"
         *       }
         *   ],
         *   "success": true,
         *   "error": null
          }
         * @apiSuccess {Object} data
         * @apiSuccess {Boolean} success
         * @apiSuccess {string} error
         * 
         */
        if ($this->customer->isLogged()) {

            if (isset($this->request->post['page'])) {
                $page = $this->request->post['page'];
            } else {
                $page = 1;
            }

            $data = array();

            $this->load->model('account/order');

            $results = $this->model_account_order->getOrders(0, 20);

            foreach ($results as $result) {
                $product_total = $this->model_account_order->getTotalOrderProductsByOrderId($result['order_id']);
                $voucher_total = $this->model_account_order->getTotalOrderVouchersByOrderId($result['order_id']);

                $data[] = array(
                    'order_id' => $result['order_id'],
                    'name' => $result['firstname'] . ' ' . $result['lastname'],
                    'status' => $result['status'],
                    'date_added' => date($this->language->get('date_format_short'), strtotime($result['date_added'])),
                    'products' => ($product_total + $voucher_total),
                    'total' => strip_tags($this->currency->format($result['total'], $result['currency_code'], $result['currency_value'])),
                );
            }
            $success = true;
        } else {
            $error = "Invalid call to Api";
        }

###### Return Json Response
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(
                json_encode(
                        array(
                            "orders" => $data ? $data : null,
                            "success" => $success ? $success : false,
                            "error" => $error ? $error : null
                        )
                )
        );
    }

    public function detail() {
        /**
         * @api {post} /mapi/user/detail Order Detail
         * @apiVersion 0.1.0
         * @apiName  Order Detail
         * @apiGroup Account
         * 
         * @apiParam {String} order_id required
         * 
         * @apiSuccessExample Success-Response:
         *     HTTP/1.1 200 OK
         * {
         *   "data": {
         *       "order_id": "14",
         *       "date_added": "08pm30UTC_f2020Tue, 08 Sep 2020 15:04:39 +000009pm30_39032020Tue, 08 Sep 2020 15:04:39 +000030",
         *       "payment_address": "Umer Javed<br />Avaque trust complex F-5/1 Islamabad<br />Ras al Khaimah<br />United Arab Emirates",
         *       "payment_method": "Cash On Delivery",
         *       "shipping_address": "Umer Javed<br />Avaque trust complex F-5/1 Islamabad<br />Ras al Khaimah<br />United Arab Emirates",
         *       "shipping_method": "Flat Shipping Rate",
         *       "products": [
         *           {
         *               "name": "Product Equipment 2",
         *               "model": "testing",
         *               "option": [],
         *               "quantity": "1",
         *               "price": "AED 500",
         *               "total": "AED 500"
         *           },
         *           {
         *               "name": "Product Equipment 6",
         *               "model": "testing",
         *               "option": [],
         *               "quantity": "1",
         *               "price": "AED 500",
         *               "total": "AED 500"
         *           }
         *       ],
         *       "totals": [
         *           {
         *               "title": "Sub-Total",
         *               "text": "AED 1thousand_point000"
         *           },
         *           {
         *               "title": "VAT 5% Charges",
         *               "text": "AED 50"
         *           },
         *           {
         *               "title": "Flat Shipping Rate",
         *               "text": "AED 250"
         *           },
         *           {
         *               "title": "Total",
         *               "text": "AED 1thousand_point300"
         *           }
         *       ],
         *       "comment": "",
         *       "histories": [
         *           {
         *               "date_added": "08pm30UTC_f2020Tue, 08 Sep 2020 15:04:43 +000009pm30_43032020Tue, 08 Sep 2020 15:04:43 +000030",
         *               "status": "Order under process",
         *               "comment": ""
         *           }
         *       ]
         *   },
         *  "success": true,
         *  "error": null
         * }
         * @apiSuccess {Object} data
         * @apiSuccess {Boolean} success
         * @apiSuccess {string} error
         * 
         */
        $this->load->language('account/order');

        if (isset($this->request->post['order_id'])) {
            $order_id = $this->request->post['order_id'];
        } else {
            $order_id = 0;
        }

        $this->load->model('account/order');
        $this->load->model('tool/image');

        $order_info = $this->model_account_order->getOrder($order_id);

        if ($order_info) {

            $data['order_id'] = $this->request->post['order_id'];
            $data['date_added'] = date($this->language->get('date_format_short'), strtotime($order_info['date_added']));

            if ($order_info['payment_address_format']) {
                $format = $order_info['payment_address_format'];
            } else {
                $format = '{firstname} {lastname}' . "\n" . '{company}' . "\n" . '{address_1}' . "\n" . '{address_2}' . "\n" . '{city} {postcode}' . "\n" . '{zone}' . "\n" . '{country}';
            }

            $find = array(
                '{firstname}',
                '{lastname}',
                '{company}',
                '{address_1}',
                '{address_2}',
                '{city}',
                '{postcode}',
                '{zone}',
                '{zone_code}',
                '{country}'
            );

            $replace = array(
                'firstname' => $order_info['payment_firstname'],
                'lastname' => $order_info['payment_lastname'],
                'company' => $order_info['payment_company'],
                'address_1' => $order_info['payment_address_1'],
                'address_2' => $order_info['payment_address_2'],
                'city' => $order_info['payment_city'],
                'postcode' => $order_info['payment_postcode'],
                'zone' => $order_info['payment_zone'],
                'zone_code' => $order_info['payment_zone_code'],
                'country' => $order_info['payment_country']
            );

            $data['payment_address'] = str_replace(array("\r\n", "\r", "\n"), '<br />', preg_replace(array("/\s\s+/", "/\r\r+/", "/\n\n+/"), '<br />', trim(str_replace($find, $replace, $format))));

            $data['payment_method'] = $order_info['payment_method'];

            if ($order_info['shipping_address_format']) {
                $format = $order_info['shipping_address_format'];
            } else {
                $format = '{firstname} {lastname}' . "\n" . '{company}' . "\n" . '{address_1}' . "\n" . '{address_2}' . "\n" . '{city} {postcode}' . "\n" . '{zone}' . "\n" . '{country}';
            }

            $find = array(
                '{firstname}',
                '{lastname}',
                '{company}',
                '{address_1}',
                '{address_2}',
                '{city}',
                '{postcode}',
                '{zone}',
                '{zone_code}',
                '{country}'
            );

            $replace = array(
                'firstname' => $order_info['shipping_firstname'],
                'lastname' => $order_info['shipping_lastname'],
                'company' => $order_info['shipping_company'],
                'address_1' => $order_info['shipping_address_1'],
                'address_2' => $order_info['shipping_address_2'],
                'city' => $order_info['shipping_city'],
                'postcode' => $order_info['shipping_postcode'],
                'zone' => $order_info['shipping_zone'],
                'zone_code' => $order_info['shipping_zone_code'],
                'country' => $order_info['shipping_country']
            );

            $data['shipping_address'] = str_replace(array("\r\n", "\r", "\n"), '<br />', preg_replace(array("/\s\s+/", "/\r\r+/", "/\n\n+/"), '<br />', trim(str_replace($find, $replace, $format))));

            $data['shipping_method'] = $order_info['shipping_method'];

            $this->load->model('catalog/product');
            $this->load->model('tool/upload');

            // Products
            $data['products'] = array();

            $products = $this->model_account_order->getOrderProducts($this->request->post['order_id']);

            foreach ($products as $product) {
                $option_data = array();

                $options = $this->model_account_order->getOrderOptions($this->request->post['order_id'], $product['order_product_id']);

                foreach ($options as $option) {
                    if ($option['type'] != 'file') {
                        $value = $option['value'];
                    } else {
                        $upload_info = $this->model_tool_upload->getUploadByCode($option['value']);

                        if ($upload_info) {
                            $value = $upload_info['name'];
                        } else {
                            $value = '';
                        }
                    }

                    $option_data[] = array(
                        'name' => $option['name'],
                        'value' => (utf8_strlen($value) > 20 ? utf8_substr($value, 0, 20) . '..' : $value)
                    );
                }
                if (is_file(DIR_IMAGE . $product['image'])) {
                    $image = $this->model_tool_image->updatedresize($product['image'], $this->config->get('theme_' . $this->config->get('config_theme') . '_image_related_width'), $this->config->get('theme_' . $this->config->get('config_theme') . '_image_related_height'));
                } else {
                    $image = $this->model_tool_image->updatedresize('placeholder.png', $this->config->get('theme_' . $this->config->get('config_theme') . '_image_related_width'), $this->config->get('theme_' . $this->config->get('config_theme') . '_image_related_height'));
                }
                $data['products'][] = array(
                    'name' => $product['name'],
                    'model' => $product['model'],
                    'thumb' => $image,
                    'option' => $option_data ? $option_data : null,
                    'quantity' => $product['quantity'],
                    'price' => strip_tags($this->currency->format($product['price'] + ($this->config->get('config_tax') ? $product['tax'] : 0), $order_info['currency_code'], $order_info['currency_value'])),
                    'total' => strip_tags($this->currency->format($product['total'] + ($this->config->get('config_tax') ? ($product['tax'] * $product['quantity']) : 0), $order_info['currency_code'], $order_info['currency_value']))
                );
            }

            // Totals
            $data['totals'] = array();

            $totals = $this->model_account_order->getOrderTotals($this->request->post['order_id']);

            foreach ($totals as $total) {
                $data['totals'][] = array(
                    'title' => $total['title'],
                    'text' => strip_tags($this->currency->format($total['value'], $order_info['currency_code'], $order_info['currency_value'])),
                );
            }

            $data['comment'] = nl2br($order_info['comment']);
            // History
            $data['histories'] = array();

            $results = $this->model_account_order->getOrderHistories($this->request->post['order_id']);

            foreach ($results as $result) {
                $data['histories'][] = array(
                    'date_added' => date($this->language->get('date_format_short'), strtotime($result['date_added'])),
                    'status' => $result['status'],
                    'comment' => $result['notify'] ? nl2br($result['comment']) : ''
                );
            }
            $success = true;
        } else {
            $success = false;
            $error = "Sorry! Order details are not available.";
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
