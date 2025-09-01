<?php

class ControllerUserWishList extends Controller {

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
         * @api {post} /mapi/user/wishList Wishlist
         * @apiVersion 0.1.0
         * @apiName Wishlist
         * @apiGroup Account
         * 
         * @apiSuccessExample Success-Response:
         *     HTTP/1.1 200 OK
         * {
         *     "data": {
         *         "products": [
         *             {
         *                 "product_id": "678",
         *                 "thumb": "http://mbk.lbatechnologies.com/image/catalog/products/shop-product-1.png",
         *                 "name": "Product Equipment 11",
         *                 "description": "Product Description\r\n                    Sed ut perspiciatis unde omnis iste natus error sit volupta..",
         *                 "model": "testing",
         *                 "stock": true,
         *                 "price": "AED 500",
         *                 "special": false
         *             }
         *         ],
         *         "total": "3"
         *     },
         *     "success": true,
         *     "error": null
         * }
         * @apiSuccess {Object} data
         * @apiSuccess {Boolean} success
         * @apiSuccess {string} error
         * 
         */
        $this->load->language('account/wishlist');
        $this->load->model('account/wishlist');

        $this->load->model('catalog/product');

        $this->load->model('tool/image');

        $data['products'] = array();

        $results = $this->model_account_wishlist->getWishlist();
        if ($results) {
            foreach ($results as $result) {
                $product_info = $this->model_catalog_product->getProduct($result['product_id']);

                if ($product_info) {
                    if ($product_info['image']) {
                        $image = $this->model_tool_image->updatedresize($product_info['image'], $this->config->get('theme_' . $this->config->get('config_theme') . '_image_wishlist_width'), $this->config->get('theme_' . $this->config->get('config_theme') . '_image_wishlist_height'));
                    } else {
                        $image = false;
                    }

                    if ($product_info['quantity'] <= 0) {
                        $stock = $product_info['stock_status'];
                    } elseif ($this->config->get('config_stock_display')) {
                        $stock = $product_info['quantity'];
                    } else {
                        $stock = $this->language->get('text_instock');
                    }

                    if ($this->customer->isLogged() || !$this->config->get('config_customer_price')) {
                        $price = $this->currency->format($this->tax->calculate($product_info['price'], $product_info['tax_class_id'], $this->config->get('config_tax')), $this->session->data['currency']);
                    } else {
                        $price = false;
                    }

                    if ((float) $product_info['special']) {
                        $special = $this->currency->format($this->tax->calculate($product_info['special'], $product_info['tax_class_id'], $this->config->get('config_tax')), $this->session->data['currency']);
                    } else {
                        $special = false;
                    }

                    $data['products'][] = array(
                        'product_id' => $product_info['product_id'],
                        'thumb' => $image,
                        'name' => $product_info['name'],
                        'description' => utf8_substr(trim(strip_tags(html_entity_decode($product_info['description'], ENT_QUOTES, 'UTF-8'))), 0, $this->config->get('theme_' . $this->config->get('config_theme') . '_product_description_length')) . '..',
                        'model' => $product_info['model'],
                        'price' => strip_tags($price),
                        'special' => strip_tags($special)
                    );
                } else {
                    $this->model_account_wishlist->deleteWishlist($result['product_id']);
                }
               
            }
             $data['total'] = $this->model_account_wishlist->getTotalWishlist();
            $success = true;
        } else {
            $error = "Sorry! No products found in your wishlist.";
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

    public function add() {
        /**
         * @api {post} /mapi/user/wishList/add Add to Wish list
         * @apiVersion 0.1.0
         * @apiName Add to Wish list
         * @apiGroup Account
         * 
         * @apiParam {String} product_id required
         * 
         * @apiSuccessExample Success-Response:
         *     HTTP/1.1 200 OK
         * {
         *     "data": {
         *         "success": "Success: You have added <a href=\"http://mbk.lbatechnologies.com/product-equipment-1\">Product Equipment 1</a> to your <a href=\"http://mbk.lbatechnologies.com/wishlist\">wish list</a>!",
         *         "total": "Wish List (2)"
         *     },
         *     "success": true,
         *     "error": null
         * }
         * @apiSuccess {Object} data
         * @apiSuccess {Boolean} success
         * @apiSuccess {string} error
         * 
         */
        $this->load->language('account/wishlist');

        $data = array();

        if (isset($this->request->post['product_id'])) {
            $product_id = $this->request->post['product_id'];
        } else {
            $product_id = 0;
        }

        $this->load->model('catalog/product');

        $product_info = $this->model_catalog_product->getProduct($product_id);

        if ($product_info) {

            $this->load->model('account/wishlist');

            $this->model_account_wishlist->addWishlist($this->request->post['product_id']);

            $data['message'] = sprintf($this->language->get('text_success'), $product_info['name']);

            $data['total'] = $this->model_account_wishlist->getTotalWishlist();

            $success = true;
        } else {
            $error = "Product cannot be added in the wishlist!";
        }

###### Return JSON Response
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

    public function remove() {
        /**
         * @api {post} /mapi/user/wishList/remove Remove from Wish list
         * @apiVersion 0.1.0
         * @apiName Remove from Wish list
         * @apiGroup Account
         * 
         * @apiParam {String} remove required
         * 
         * @apiSuccessExample Success-Response:
         *     HTTP/1.1 200 OK
         * {
         *     "data": null,
         *     "success": true,
         *     "error": null
         * }
         * @apiSuccess {Object} data
         * @apiSuccess {Boolean} success
         * @apiSuccess {string} error
         * 
         */
        $this->load->language('account/wishlist');
        $this->load->model('account/wishlist');
        if (isset($this->request->post['remove'])) {
            // Remove Wishlist
            $this->model_account_wishlist->deleteWishlist($this->request->post['remove']);

            $data['message'] = $this->language->get('text_remove');
            $data['total'] = $this->model_account_wishlist->getTotalWishlist();
###### Return Json Response
            $this->response->addHeader('Content-Type: application/json');
            $this->response->setOutput(
                    json_encode(
                            array(
                                "data" => $data ? $data : null,
                                "success" => true,
                                "error" => null
                            )
                    )
            );
        }
    }

}
