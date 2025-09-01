<?php

class ControllerProductShop extends Controller {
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
     * @api {post} /mapi/product/shop Shop
     * @apiVersion 0.1.0
     * @apiName Api for Shop Screen
     * @apiGroup Shop
     *
     * 
     * @apiParam {Int} category_id Optional
     * @apiParam {Int} page Optional
     * 
     * * @apiParamExample {array} Request-Example:
     *     [{
     *        "category_id"	: "139" 
     *        "page"	: "2" 
     *     }]
     * 
     * @apiSuccessExample Success-Response:
     *     HTTP/1.1 200 OK
     * {
     *    "data": {
     *        "default_category": {
     *            "category_id": "139",
     *            "name": "Equipment",
     *            "description": "Sed ut perspiciatis unde omnis iste natus error sit voluptatem",
     *            "banner_image": "http://mbk.lbatechnologies.com/image/catalog/banners/video-library-5.png"
     *        },
     *        "categories": [
     *            {
     *                "category_id": "139",
     *                "name": "Equipment"
     *            }
     *        ],
     *        "products": [
     *            {
     *                "product_id": "683",
     *                "thumb": "http://mbk.lbatechnologies.com/image/catalog/products/shop-product-1.png",
     *                "name": "Product Equipment 16",
     *                "description": "Product Description\r\n                    Sed ut perspiciatis unde omnis iste natus error sit volupta..",
     *                "price": "<span>AED</span> 500",
     *                "special": false,
     *                "options": false,
     *                "minimum": "1",
     *                "rating": 0
     *            }
     *        ],
     *        "product_total": "16",
     *        "page": "2"
     *    },
     *    "success": true
     * }
     * @apiSuccess {Object} data
     * @apiSuccess {Boolean} success
     * 
     */
    public function index() {
        $this->load->language('product/shop');

        $this->load->model('catalog/category');

        $this->load->model('catalog/product');
        $this->load->model('tool/image');
        $this->load->model('account/wishlist');

        if ($this->request->server['HTTPS']) {
            $server = $this->config->get('config_ssl');
        } else {
            $server = $this->config->get('config_url');
        }

        $sort = 'p.sort_order';

        $range = null;

        $order = 'ASC';

        if (isset($this->request->post['page'])) {
            $page = $this->request->post['page'];
        } else {
            $page = 1;
        }

        $limit = $this->config->get('theme_' . $this->config->get('config_theme') . '_product_limit');
        $data['default_category'] = array();
        $data['categories'] = array();

        $categories = $this->model_catalog_category->getCategories(0);
        if ($categories) {
            foreach ($categories as $result) {
                $data['categories'][] = array(
                    'category_id' => $result['category_id'],
                    'name' => $result['name'],
                );
            }
        } else {
            $data['categories'] = null;
        }

// Default Category
        if (!empty((int) $this->request->post['category_id'])) {
            $default_category = $this->model_catalog_category->getCategory($this->request->post['category_id']);
        } else {
            $default_category = $this->model_catalog_category->getDefCategory();
        }
        $data['default_category']['category_id'] = $default_category['category_id'];
        $data['default_category']['name'] = $default_category['name'];
        $data['default_category']['description'] = strip_tags(html_entity_decode($default_category['description'], ENT_QUOTES, 'UTF-8'));
        if (is_file(DIR_IMAGE . $default_category['banner_image'])) {
            $data['default_category']['banner_image'] = $server . UPLOAD_FOLDER . $default_category['banner_image'];
        } else {
            $data['default_category']['banner_image'] = '';
        }

        $filter_data = array(
            'filter_category_id' => $data['default_category']['category_id'],
            'filter_sub_category' => true,
            'filter_filter' => $filter = '',
            'filter_name' => $filter_name = '',
            'sort' => $sort,
            'order' => $order,
            'range' => $range,
            'order' => $order,
            'start' => ($page - 1) * $limit,
            'limit' => $limit
        );

        $data['products'] = array();

        $data['product_total'] = $this->model_catalog_product->getTotalProducts($filter_data);

        $results = $this->model_catalog_product->getProducts($filter_data);

        foreach ($results as $result) {

            if ($result['image']) {
                $image = $this->model_tool_image->updatedresize($result['image'], $this->config->get('theme_' . $this->config->get('config_theme') . '_image_product_width'), $this->config->get('theme_' . $this->config->get('config_theme') . '_image_product_height'));
            } else {
                $image = $this->model_tool_image->updatedresize('placeholder.png', $this->config->get('theme_' . $this->config->get('config_theme') . '_image_product_width'), $this->config->get('theme_' . $this->config->get('config_theme') . '_image_product_height'));
            }

            if ($this->customer->isLogged() || !$this->config->get('config_customer_price')) {
                /// Customer Group Discount
//                $result['price'] = $this->customer->getDiscountedPrice($result['price']);
                $price = $this->currency->format($this->tax->calculate($result['price'], $result['tax_class_id'], $this->config->get('config_tax')), $this->session->data['currency']);
            } else {
                $price = false;
            }

            if ((float) $result['special']) {
                /// Customer Group Discount
//                $result['special'] = $this->customer->getDiscountedPrice($result['special']);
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
                'options' => $this->model_catalog_product->hasOptions($result['product_id']),
                'description' => utf8_substr(trim(strip_tags(html_entity_decode($result['description'], ENT_QUOTES, 'UTF-8'))), 0, $this->config->get('theme_' . $this->config->get('config_theme') . '_product_description_length')) . '..',
                'price' => (string) strip_tags($price),
                'special' => (string) strip_tags($special),
                'minimum' => $result['minimum'] > 0 ? $result['minimum'] : 1,
                'rating' => $result['rating'],
                'in_wishlist'=> $this->model_account_wishlist->inWishlist($result['product_id']),
                'href' => $this->url->link('product/product', 'product_id=' . $result['product_id'])
            );
        }
        $data['page'] = $page;
        $success = true;
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(
                json_encode(
                        array(
                            "data" => $data,
                            "success" => $success,
                            "error" => null
                        )
                )
        );
    }

}
