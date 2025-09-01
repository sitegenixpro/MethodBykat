<?php

class ControllerProductDetail extends Controller {

    private $error = array();

    public function __construct($registery) {

        parent::__construct($registery);

        $this->load->library('jwt/JWT');
        $registery->set('jwt', new JWT());
        $this->load->library('mapi');
        $this->mapi = new mapi($registery);

        $this->mapi->check();
                 $this->load->library('cart/cart');
    }

    /**
     * @api {post} /mapi/product/detail Product Detail
     * @apiVersion 0.1.0
     * @apiName Api Product Detail
     * @apiGroup Shop
     *
     * 
     * @apiParam {Int} product_id Required
     * 
     * * @apiParamExample {array} Request-Example:
     *     [{
     *        "product_id"	: "39" 
     *     }]
     * 
     * @apiSuccessExample Success-Response:
     *     HTTP/1.1 200 OK
     * {
     *     "data": {
     *         "title": "Product Equipment 9",
     *         "product_id": 684,
     *         "description": "\r\n                    Product Description\r\n                    Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit  amet, consectetur, adipisci velit.\r\n                \r\n                \r\n                    Specifications\r\n                    \r\n                        \r\n                            Suspendisse sodales libero quis arcu ultrices, sed fringilla ex volutpat.\r\n                            Sed eleifend sapien sit amet interdum feugiat.\r\n                            Praesent ut velit malesuada, commodo diam et, ultricies erat.\r\n                            Vestibulum commodo lectus nec laoreet pulvinar.\r\n                            Mauris non neque consectetur, sagittis ligula eget, aliquet sapien.\r\n                        \r\n                    \r\n                ",
     *         "banner": "",
     *         "stock": true,
     *         "stock": true,
     *         "thumb": "http://mbk.lbatechnologies.com/image/catalog/products/shop-product-1.png",
     *         "images": [
     *             {
     *                 "popup": "http://mbk.lbatechnologies.com/image/catalog/products/gallery3.jpg",
     *                 "thumb": "http://mbk.lbatechnologies.com/image/catalog/products/gallery3.jpg"
     *             },
     *             {
     *                 "popup": "http://mbk.lbatechnologies.com/image/catalog/products/gallery2.jpg",
     *                 "thumb": "http://mbk.lbatechnologies.com/image/catalog/products/gallery2.jpg"
     *             },
     *             {
     *                 "popup": "http://mbk.lbatechnologies.com/image/catalog/products/gallery1.jpg",
     *                 "thumb": "http://mbk.lbatechnologies.com/image/catalog/products/gallery1.jpg"
     *             }
     *         ],
     *         "price": "AED 500",
     *         "special": false,
     *         "discounts": [],
     *         "options": [],
     *         "minimum": "1",
     *         "share": "http://mbk.lbatechnologies.com/product-equipment-9",
     *         "products": [
     *             {
     *                 "product_id": "670",
     *                 "thumb": "http://mbk.lbatechnologies.com/image/catalog/products/shop-product-1.png",
     *                 "name": "Product Equipment 1",
     *                 "description": "Product Description\r\n                    Sed ut perspiciatis unde omnis iste natus error sit volupta..",
     *                 "price": "AED 500",
     *                 "special": "",
     *                 "options": false,
     *                 "stock": true,
     *                 "minimum": "1"
     *             }
     *         ]
     *     },
     *     "success": true
     * }
     * @apiSuccess {Object} data
     * @apiSuccess {Boolean} success
     * 
     *  * @apiErrorExample Error-Response:
     *     HTTP/1.1 404 Not Found
     * {
     * "data": null,
     *  "success": false
     *  }
     * 
     */
    public function index() {
        $this->load->model('account/wishlist');
        $this->load->model('catalog/category');
        $this->load->model('tool/image');
        if (isset($this->request->post['product_id'])) {
            $product_id = (int) $this->request->post['product_id'];
        } else {
            $product_id = 0;
        }

        $this->load->model('catalog/product');

        $product_info = $this->model_catalog_product->getProduct($product_id);
        
        if ($product_info) {

            $data['title'] = $product_info['name'];
            $data['product_id'] = (int) $this->request->post['product_id'];
            $data['description'] = html_entity_decode($product_info['description'], ENT_QUOTES, 'UTF-8');
            
            // Product Banner

            if ($this->request->server['HTTPS']) {
                $base = $this->config->get('config_ssl');
            } else {
                $base = $this->config->get('config_url');
            }
            if (is_file(DIR_IMAGE . $product_info['banner_image'])) {
                $data['banner'] = $base . 'image/' . $product_info['banner_image'];
            } else {
                $data['banner'] = '';
            }

            $data['stock'] = $product_info['quantity'] > 0 ? true : false;

            if ($product_info['image']) {
                $data['thumb'] = $this->model_tool_image->updatedresize($product_info['image'], $this->config->get('theme_' . $this->config->get('config_theme') . '_image_thumb_width'), $this->config->get('theme_' . $this->config->get('config_theme') . '_image_thumb_height'));
            } else {
                $data['thumb'] = $this->model_tool_image->updatedresize('placeholder.png', $this->config->get('theme_' . $this->config->get('config_theme') . '_image_category_width'), $this->config->get('theme_' . $this->config->get('config_theme') . '_image_category_height'));
            }

            $data['images'] = array();

            $results = $this->model_catalog_product->getProductImages($this->request->post['product_id']);

            foreach ($results as $result) {
                $data['images'][] = array(
                    'popup' => $this->model_tool_image->updatedresize($result['image'], $this->config->get('theme_' . $this->config->get('config_theme') . '_image_popup_width'), $this->config->get('theme_' . $this->config->get('config_theme') . '_image_popup_height')),
                    'thumb' => $this->model_tool_image->updatedresize($result['image'], $this->config->get('theme_' . $this->config->get('config_theme') . '_image_additional_width'), $this->config->get('theme_' . $this->config->get('config_theme') . '_image_additional_height'))
                );
            }

            if ($this->customer->isLogged() || !$this->config->get('config_customer_price')) {
                /// Customer Group Discount
                $product_info['price'] = $this->customer->getDiscountedPrice($product_info['price']);
                $data['price'] = strip_tags($this->currency->format($this->tax->calculate($product_info['price'], $product_info['tax_class_id'], $this->config->get('config_tax')), $this->session->data['currency']));
            } else {
                $data['price'] = false;
            }

            if ((float) $product_info['special']) {
                /// Customer Group Discount
                $product_info['special'] = $this->customer->getDiscountedPrice($product_info['special']);

                $data['special'] = strip_tags($this->currency->format($this->tax->calculate($product_info['special'], $product_info['tax_class_id'], $this->config->get('config_tax')), $this->session->data['currency']));
            } else {
                $data['special'] = false;
            }

            $discounts = $this->model_catalog_product->getProductDiscounts($this->request->post['product_id']);

            $data['discounts'] = array();

            foreach ($discounts as $discount) {
                $data['discounts'][] = array(
                    'quantity' => $discount['quantity'],
                    'price' => strip_tags($this->currency->format($this->tax->calculate($discount['price'], $product_info['tax_class_id'], $this->config->get('config_tax')), $this->session->data['currency']))
                );
            }

            $data['options'] = array();

            foreach ($this->model_catalog_product->getProductOptions($this->request->post['product_id']) as $option) {
                $product_option_value_data = array();

                foreach ($option['product_option_value'] as $option_value) {
                    if (!$option_value['subtract'] || ($option_value['quantity'] > 0)) {
                        if ((($this->config->get('config_customer_price') && $this->customer->isLogged()) || !$this->config->get('config_customer_price')) && (float) $option_value['price']) {
                            $price = $this->currency->format($this->tax->calculate($option_value['price'], $product_info['tax_class_id'], $this->config->get('config_tax') ? 'P' : false), $this->session->data['currency']);
                        } else {
                            $price = false;
                        }

                        $product_option_value_data[] = array(
                            'product_option_value_id' => $option_value['product_option_value_id'],
                            'option_value_id' => $option_value['option_value_id'],
                            'name' => $option_value['name'],
                            'image' => $option_value['image'] ? $this->model_tool_image->updatedresize($option_value['image'], 50, 50) : "",
                            'price' => strip_tags($price),
                            'price_prefix' => $option_value['price_prefix']
                        );
                    }
                }

                $data['options'][] = array(
                    'product_option_id' => $option['product_option_id'],
                    'product_option_value' => $product_option_value_data,
                    'option_id' => $option['option_id'],
                    'name' => $option['name'],
                    'type' => $option['type'],
                    'value' => $option['value'],
                    'required' => $option['required']
                );
            }

            if ($product_info['minimum']) {
                $data['minimum'] = $product_info['minimum'];
            } else {
                $data['minimum'] = 1;
            }

            $data['share'] = $this->url->link('product/product', 'product_id=' . (int) $this->request->post['product_id']);
            $data['href'] = $this->url->link('product/product', 'product_id=' . (int) $this->request->post['product_id']);

            // Check in wishlist
            $data['in_wishlist'] = $this->model_account_wishlist->inWishlist((int) $this->request->post['product_id']);

            $data['products'] = array();

            $results = $this->model_catalog_product->getProductRelated($this->request->post['product_id']);

            
            
            foreach ($results as $result) {
                if ($result['image']) {
                    $image = $this->model_tool_image->updatedresize($result['image'], $this->config->get('theme_' . $this->config->get('config_theme') . '_image_related_width'), $this->config->get('theme_' . $this->config->get('config_theme') . '_image_related_height'));
                } else {
                    $image = $this->model_tool_image->updatedresize('placeholder.png', $this->config->get('theme_' . $this->config->get('config_theme') . '_image_related_width'), $this->config->get('theme_' . $this->config->get('config_theme') . '_image_related_height'));
                }

                if ($this->customer->isLogged() || !$this->config->get('config_customer_price')) {
                    $price = $this->currency->format($this->tax->calculate($result['price'], $result['tax_class_id'], $this->config->get('config_tax')), $this->session->data['currency']);
                } else {
                    $price = false;
                }

                if ((float) $result['special']) {
                    $special = $this->currency->format($this->tax->calculate($result['special'], $result['tax_class_id'], $this->config->get('config_tax')), $this->session->data['currency']);
                } else {
                    $special = false;
                }

                if ($this->config->get('config_tax')) {
                    $tax = $this->currency->format((float) $result['special'] ? $result['special'] : $result['price'], $this->session->data['currency']);
                } else {
                    $tax = false;
                }

                if ($this->config->get('config_review_status')) {
                    $rating = (int) $result['rating'];
                } else {
                    $rating = false;
                }

                $data['products'][] = array(
                    'product_id' => $result['product_id'],
                    'thumb' => $image,
                    'name' => $result['name'],
                    'description' => utf8_substr(trim(strip_tags(html_entity_decode($result['description'], ENT_QUOTES, 'UTF-8'))), 0, $this->config->get('theme_' . $this->config->get('config_theme') . '_product_description_length')) . '..',
                    'price' => strip_tags($price),
                    'special' => strip_tags($special),
                    'href' => $this->url->link('product/product', 'product_id=' . $result['product_id']),
                    'options' => $this->model_catalog_product->hasOptions($result['product_id']),
                    'in_wishlist' => $this->model_account_wishlist->inWishlist($result['product_id']),
                    'stock' => $result['quantity'] > 0 ? true : false,
                    'minimum' => $result['minimum'] > 0 ? $result['minimum'] : 1,
                );
            }

            $this->model_catalog_product->updateViewed($this->request->post['product_id']);

            $success = true;
            $error = null;
        } else {
            $this->response->addHeader($this->request->server['SERVER_PROTOCOL'] . ' 404 Not Found');
            $success = false;
            $error = "Product detail is not available.";
        }
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(
                json_encode(
                        array(
                            "data" => $data,
                            "success" => $success,
                            "error" => $error
                        )
                )
        );
    }

}
