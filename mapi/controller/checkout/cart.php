<?php

class ControllerCheckoutCart extends Controller {

    public function __construct($registery) {

        parent::__construct($registery);

        $this->load->library('jwt/JWT');
        $registery->set('jwt', new JWT());
        $this->load->library('mapi');
        $this->mapi = new mapi($registery);
    
        $this->mapi->check();
            $this->load->library('cart/cart');

    }

    public function index() {
        /**
         * @api {post} /mapi/checkout/cart Cart Details
         * @apiVersion 0.1.0
         * @apiName Cart Detail
         * @apiGroup Cart
         * 
         * @apiSuccessExample Success-Response:
         * HTTP/1.1 200 OK
         * {
         *    "data": {
         *        "error": "",
         *        "success": "",
         *        "products": [
         *            {
         *                "cart_id": "470",
         *                "thumb": "http://mbk.lbatechnologies.com/image/catalog/products/shop-product-1.png",
         *                "name": "Product Equipment 9",
         *                "option": [],
         *                "quantity": "1",
         *                "stock": true,
         *                "price": "AED 500",
         *                "total": "AED 500"
         *            }
         *        ],
         *        "totals": [
         *            {
         *                "title": "text_sub_total",
         *                "class": "text_sub_total",
         *                "text": "AED 500"
         *            },
         *            {
         *                "title": "text_total",
         *                "class": "text_total",
         *                "text": "AED 500"
         *            }
         *        ]
         *    },
         *    "success": true
         * }
         * @apiSuccess {Object} data
         * @apiSuccess {Boolean} success
         * 
         */

         ////////////////////////

         $this->load->model('account/address');
        $addresses = $this->model_account_address->getAddresses();

        $key = array_values($addresses)[0];

        $this->session->data['shipping_address'] = $key;

         /////////////////////////////

        $this->load->language('checkout/cart');
        if ($this->cart->hasProducts() || !empty($this->session->data['vouchers'])) {
            if (!$this->cart->hasStock()) {
                $data['error'] = $this->language->get('error_stock');
            } elseif (isset($this->session->data['error'])) {
                $data['error'] = $this->session->data['error'];

                unset($this->session->data['error']);
            } else {
                $data['error'] = '';
            }

            if (isset($this->session->data['success'])) {
                $data['success'] = $this->session->data['success'];

                unset($this->session->data['success']);
            } else {
                $data['success'] = '';
            }

            $this->load->model('tool/image');

            $data['products'] = array();

            $products = $this->cart->getProducts();

            foreach ($products as $product) {
                /// Customer Group Discount
                $product['price'] = $this->customer->getDiscountedPrice($product['price']);
                $product_total = 0;

                foreach ($products as $product_2) {
                    if ($product_2['product_id'] == $product['product_id']) {
                        $product_total += $product_2['quantity'];
                    }
                }

                if ($product['minimum'] > $product_total) {
                    $data['error'] = sprintf($this->language->get('error_minimum'), $product['name'], $product['minimum']);
                }

                if ($product['image']) {
                    $image = $this->model_tool_image->updatedresize($product['image'], $this->config->get('theme_' . $this->config->get('config_theme') . '_image_cart_width'), $this->config->get('theme_' . $this->config->get('config_theme') . '_image_cart_height'));
                    if (!$image) {
                        $image = $this->model_tool_image->updatedresize('placeholder.png', $this->config->get('theme_' . $this->config->get('config_theme') . '_image_cart_width'), $this->config->get('theme_' . $this->config->get('config_theme') . '_image_cart_height'));
                    }
                } else {
                    $image = $this->model_tool_image->updatedresize('placeholder.png', $this->config->get('theme_' . $this->config->get('config_theme') . '_image_cart_width'), $this->config->get('theme_' . $this->config->get('config_theme') . '_image_cart_height'));
                }

                $option_data = array();

                foreach ($product['option'] as $option) {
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

                // Display prices
                if ($this->customer->isLogged() || !$this->config->get('config_customer_price')) {

                    $unit_price = $this->tax->calculate($product['price'], $product['tax_class_id'], $this->config->get('config_tax'));

                    $price = $this->currency->format($unit_price, $this->session->data['currency']);
                    $total = $this->currency->format($unit_price * $product['quantity'], $this->session->data['currency']);
                } else {
                    $price = false;
                    $total = false;
                }

                $data['products'][] = array(
                    'cart_id' => $product['cart_id'],
                    'thumb' => $image,
                    'name' => $product['name'],
                    'option' => $option_data,
                    'quantity' => $product['quantity'],
                    'stock' => $product['stock'] ? true : false,
                    'price' => strip_tags($price),
                    'total' => strip_tags($total)
                );
            }


            // Totals
            $this->load->model('setting/extension');

            $totals = array();
            $taxes = $this->cart->getTaxes();
            $total = 0;

            // Because __call can not keep var references so we put them into an array.
            $total_data = array(
                'totals' => &$totals,
                'taxes' => &$taxes,
                'total' => &$total
            );


            // Display prices
            if ($this->customer->isLogged() || !$this->config->get('config_customer_price')) {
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

                $sort_order = array();

                foreach ($totals as $key => $value) {
                    $sort_order[$key] = $value['sort_order'];
                }

                array_multisort($sort_order, SORT_ASC, $totals);
            }

            $data['totals'] = array();

            foreach ($totals as $total) {
                $data['totals'][] = array(
                    'title' => $total['title'],
                    'text' => strip_tags($this->currency->format($total['value'], $this->session->data['currency']))
                );
            }
            $success = true;
        } else {
            $error = $this->language->get('text_empty');
        }


        

        ///////////////////////////////////////////////////////
//        $method_data = array();
//        $this->load->model('account/address');
//        $addresses = $this->model_account_address->getAddresses();
//
//        $key = array_values($addresses)[0];
//
//        $this->session->data['shipping_address'] = $key;
//
//        if (isset($this->session->data['shipping_address'])) {
//            // Shipping Methods
//            $method_data = array();
//
//            $this->load->model('setting/extension');
//
//            $results = $this->model_setting_extension->getExtensions('shipping');
//
//            foreach ($results as $result) {
////                dev($result);
//                if ($this->config->get('shipping_' . $result['code'] . '_status')) {
//                    $this->load->model('extension/shipping/' . $result['code']);
////dev($this->session->data['shipping_address']);exit;
//                    $quote = $this->{'model_extension_shipping_' . $result['code']}->getQuote($this->session->data['shipping_address']);
//
//                    if ($quote) {
//                        $method_data[$result['code']] = array(
//                            'title' => $quote['title'],
//                            'quote' => $quote['quote'],
//                            'sort_order' => $quote['sort_order'],
//                            'error' => $quote['error']
//                        );
//                    }
//                }
//            }
//
//            $sort_order = array();
//
//            foreach ($method_data as $key => $value) {
//                $sort_order[$key] = $value['sort_order'];
//            }
//
//            array_multisort($sort_order, SORT_ASC, $method_data);
//            
//			$this->session->data['shipping_methods'] = $method_data;
//                         $success=true;
//        }
//
//        if (empty($this->session->data['shipping_methods'])) {
//            $error = sprintf($this->language->get('error_no_shipping'), $this->url->link('information/contact'));
//            $success=false;
//        } 
//
//        if (isset($this->session->data['shipping_methods'])) {
//            $data['shipping_methods'] = $this->session->data['shipping_methods'];
//        } else {
//            $data['shipping_methods'] = array();
//        }
//
//        if (isset($this->session->data['shipping_method']['code'])) {
//            $data['code'] = $this->session->data['shipping_method']['code'];
//        } else {
//            $data['code'] = '';
//        }
//
//        if (isset($this->session->data['comment'])) {
//            $data['comment'] = $this->session->data['comment'];
//        } else {
//            $data['comment'] = '';
//        }

        ///////////////////////////////////////////

	// echo '<pre>'.print_r($data, true).'</pre>';
	// die();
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

    public function add() {
        /**
         * @api {post} /mapi/checkoout/cart/add Add to Cart
         * @apiVersion 0.1.0
         * @apiName Api add to cart
         * @apiGroup Cart
         *
         * 
         * @apiParam {Int} product_id Required
         * @apiParam {Int} quantity Optional
         * @apiParam {Array} option[] Required if a product have mandatory options to select
         * 
         * * @apiParamExample {array} Request-Example:
         *     [{
         *        "product_id"	: "39" 
         *        "quantity"	: "1" 
         *        "option[]"	: "227" 
         *     }]
         * 
         * @apiSuccessExample Success-Response:
         *  HTTP/1.1 200 OK
         * {
         *       "data": {
         *           "videos": [
         *               {
         *               "training_video_id": "38",
         *               "title": "lorem Ispum 1 - 38",
         *              "vimeo_id": "238573128",
         *              "duration": null,
         *              "date": "Nov 30, -0001",
         *              "image": "http://mbk.lbatechnologies.com/image/catalog/videos/video-library-1.png"
         *           }
         *          
         *          ],
         *          "categories": [
         *              {
         *                  "training_category_id": 0,
         *                  "name": "All"
         *           }
         *         ]
         *      },
         *      "success": true
         *  }
         * @apiSuccess {Object} data Note! If data[redirect]=true it means options are required so redirect to product detail screen
         * @apiSuccess {Boolean} success
         * @apiSuccess {error} null
         * 
         * 
         * 
         */
        $this->load->language('checkout/cart');

        $json = array();

        if (isset($this->request->post['product_id'])) {
            $product_id = (int) $this->request->post['product_id'];
        } else {
            $product_id = 0;
        }

        $this->load->model('catalog/product');

        $product_info = $this->model_catalog_product->getProduct($product_id);

        if ($product_info) {
            if (isset($this->request->post['quantity'])) {
                $quantity = (int) $this->request->post['quantity'];
            } else {
                $quantity = 1;
            }
            if (isset($this->request->post['option'])) {
                $option = array_filter($this->request->post['option']);
            } else {
                $option = array();
            }

            $product_options = $this->model_catalog_product->getProductOptions($this->request->post['product_id']);
           if(!empty($option)){
                foreach ($product_options as $product_option) {
                    if ($product_option['required'] && empty($option[$product_option['product_option_id']])) {
                        $json['redirect'] = true;
                    }
                }
           }     

            if (!$json) {
                $this->cart->add($this->request->post['product_id'], $quantity, $option, $recurring_id);

                $json['message'] = "Success: You have added " . $product_info['name'] . " to your shopping cart!";

                // Unset all shipping and payment methods
                unset($this->session->data['shipping_method']);
                unset($this->session->data['shipping_methods']);
                unset($this->session->data['payment_method']);
                unset($this->session->data['payment_methods']);

                // Totals
                $this->load->model('setting/extension');

                $totals = array();
                $taxes = $this->cart->getTaxes();
                $total = 0;

                // Because __call can not keep var references so we put them into an array.
                $total_data = array(
                    'totals' => &$totals,
                    'taxes' => &$taxes,
                    'total' => &$total
                );

                // Display prices
                if ($this->customer->isLogged() || !$this->config->get('config_customer_price')) {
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

                    $sort_order = array();

                    foreach ($totals as $key => $value) {
                        $sort_order[$key] = $value['sort_order'];
                    }

                    array_multisort($sort_order, SORT_ASC, $totals);
                }
                $json['total'] = $this->cart->countProducts();
                $json['redirect'] = false;
            }
            $success = true;
        } else {
            $error = "Sorry! This product is not acceptable by the cart!";
        }
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(
                json_encode(
                        array(
                            "data" => $json ? $json : null,
                            "success" => $success ? $success : false,
                            "params" => 'ProductId=>'.$product_id.'==Quantity=>'.$quantity.'==Options=>'.$option,
                            "error" => $error ? $error : null
                        )
                )
        );
    }

    public function edit() {
        /**
         * @api {post} /mapi/checkout/cart/edit Edit Cart
         * @apiVersion 0.1.0
         * @apiName Api Edit Cart
         * @apiGroup Cart
         *
         * @apiParam {Array} quantity[cart_id] Required (cart_id will be the key in quantity array)
         * 
         * * @apiParamExample {array} Request-Example:
         *     [{
         *        "quantity[472]"	: "2" 
         *     }]
         * 
         * @apiSuccessExample Success-Response:
         *  HTTP/1.1 200 OK
         * {
         *    "data": null,
         *    "success": true
         *    "error": null
         * }
         * @apiSuccess {Object} data
         * @apiSuccess {Boolean} success
         * @apiSuccess {string} null
         * 
         */
        $this->load->language('checkout/cart');

        // Update
        if (!empty($this->request->post['quantity'])) {
            foreach ($this->request->post['quantity'] as $key => $value) {
                $this->cart->update($key, $value);
            }
            unset($this->session->data['shipping_method']);
            unset($this->session->data['shipping_methods']);
            unset($this->session->data['payment_method']);
            unset($this->session->data['payment_methods']);
            unset($this->session->data['reward']);
            $success = true;
        } else {
            $error = "Please select quantity!";
        }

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

    public function remove() {
        /**
         * @api {post} /mapi/checkout/cart/remove Remove from Cart
         * @apiVersion 0.1.0
         * @apiName Api Remove  Cart
         * @apiGroup Cart
         *
         * @apiParam {Int} cart_id Required
         * 
         * * @apiParamExample {array} Request-Example:
         *     [{
         *        "cart_id"	: "472" 
         *     }]
         * 
         * @apiSuccessExample Success-Response:
         *  HTTP/1.1 200 OK
         * {
         *    "data": {
         *        "success": "Success: You have modified your shopping cart!"
         *    },
         *    "success": true
         *    "error": null
         * }
         * @apiSuccess {Object} data
         * @apiSuccess {Boolean} success
         * @apiSuccess {string} error
         * 
         */
        $this->load->language('checkout/cart');

        $json = array();

        // Remove
        $this->request->post['key'] = $this->request->post['cart_id'];
        if (isset($this->request->post['key'])) {
            $this->cart->remove($this->request->post['key']);

            unset($this->session->data['vouchers'][$this->request->post['key']]);

            $json['success'] = $this->language->get('text_remove');

            unset($this->session->data['shipping_method']);
            unset($this->session->data['shipping_methods']);
            unset($this->session->data['payment_method']);
            unset($this->session->data['payment_methods']);
            unset($this->session->data['reward']);

            // Totals
            $this->load->model('setting/extension');

            $totals = array();
            $taxes = $this->cart->getTaxes();
            $total = 0;

            // Because __call can not keep var references so we put them into an array.
            $total_data = array(
                'totals' => &$totals,
                'taxes' => &$taxes,
                'total' => &$total
            );

            // Display prices
            if ($this->customer->isLogged() || !$this->config->get('config_customer_price')) {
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

                $sort_order = array();

                foreach ($totals as $key => $value) {
                    $sort_order[$key] = $value['sort_order'];
                }

                array_multisort($sort_order, SORT_ASC, $totals);
            }
            $json['total'] = sprintf($this->language->get('text_items'), $this->cart->countProducts() + (isset($this->session->data['vouchers']) ? count($this->session->data['vouchers']) : 0), $this->currency->format($total, $this->session->data['currency']));
            $success = true;
        } else {
            $json = null;
            $error = "Sorry! Something went wrong please try again later.";
        }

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
