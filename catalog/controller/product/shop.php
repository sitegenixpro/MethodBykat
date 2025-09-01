<?php

class ControllerProductShop extends Controller {

    public function index() {

        $this->load->language('product/shop');

        $this->load->model('catalog/category');

        $this->load->model('catalog/product');
        $this->load->model('catalog/menu');

        $this->load->model('tool/image');

        if (isset($this->request->get['filter'])) {
            $filter = $this->request->get['filter'];
        } else {
            $filter = '';
        }
        if (isset($this->request->get['filter_name'])) {
            $filter_name = $this->request->get['filter_name'];
        } else {
            $filter_name = '';
        }
        if ($this->request->server['HTTPS']) {
            $server = $this->config->get('config_ssl');
        } else {
            $server = $this->config->get('config_url');
        }

        if (isset($this->request->get['sort'])) {
            $sort = $this->request->get['sort'];
        } else {
            $sort = 'p.sort_order';
        }
        if (isset($this->request->get['range']) && !empty($this->request->get['range'])) {
            $range = $this->request->get['range'];
        } else {
            $range = null;
        }
        if (isset($this->request->get['order'])) {
            $order = $this->request->get['order'];
        } else {
            $order = 'ASC';
        }

        if (isset($this->request->get['page'])) {
            $page = $this->request->get['page'];
        } else {
            $page = 1;
        }

        if (isset($this->request->get['limit'])) {
            $limit = (int) $this->request->get['limit'];
        } else {
            $limit = $this->config->get('theme_' . $this->config->get('config_theme') . '_product_limit');
        }

        $data['page_detail'] = $this->model_catalog_menu->pageDetails($this->request->get['route']);

        $this->document->setTitle($data['page_detail']['title']);
        $this->document->setDescription($data['page_detail']['meta_description']);
        $this->document->setKeywords($data['page_detail']['meta_keyword']);

        $data['heading_title'] = $data['page_detail']['name'];

        $data['text_compare'] = sprintf($this->language->get('text_compare'), (isset($this->session->data['compare']) ? count($this->session->data['compare']) : 0));


        $url = '';

        if (isset($this->request->get['filter'])) {
            $url .= '&filter=' . $this->request->get['filter'];
        }
        if (isset($this->request->get['filter_name'])) {
            $url .= '&filter_name=' . $this->request->get['filter_name'];
        }

        if (isset($this->request->get['sort'])) {
            $url .= '&sort=' . $this->request->get['sort'];
        }

        if (isset($this->request->get['order'])) {
            $url .= '&order=' . $this->request->get['order'];
        }
        if (isset($this->request->get['range'])) {
            $url .= '&range=' . $this->request->get['range'];
        }

        if (isset($this->request->get['limit'])) {
            $url .= '&limit=' . $this->request->get['limit'];
        }

        $data['categories'] = array();

        $categories = $this->model_catalog_category->getCategories(0);

        foreach ($categories as $result) {
            $data['categories'][] = array(
                'category_id' => $result['category_id'],
                'name' => $result['name'],
//                'name' => $result['name'] . ($this->config->get('config_product_count') ? ' (' . $this->model_catalog_product->getTotalProducts($filter_data) . ')' : ''),
                'href' => $server . $this->request->get['_route_'] . '?category_id=' . $result['category_id']
            );
        }

        if (!empty((int) $this->request->get['category_id'])) {
            $data['default_category'] = $this->model_catalog_category->getCategory($this->request->get['category_id']);
        } else {
            $data['default_category'] = $this->model_catalog_category->getDefCategory();
        }
      
        if (is_file(DIR_IMAGE . $data['default_category']['banner_image'])) {
            $data['default_category']['banner_image'] = $server . UPLOAD_FOLDER . $data['default_category']['banner_image'];
        } else {
            $data['default_category']['banner_image'] = '';
        }
        $data['default_category']['description'] = html_entity_decode($data['default_category']['description']);
        $filter_data = array(
            'filter_category_id' => $data['default_category']['category_id'],
            'filter_sub_category' => true,
            'filter_filter' => $filter,
            'filter_name' => $filter_name,
            'sort' => $sort,
            'order' => $order,
            'range' => $range,
            'order' => $order,
            'start' => ($page - 1) * $limit,
            'limit' => $limit
        );

        $data['products'] = array();

        $product_total = $this->model_catalog_product->getTotalProducts($filter_data);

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
//                'wishlist' => $this->cart->wishlistProduct($result['product_id']),
                'name' => $result['name'],
                'description' => utf8_substr(trim(strip_tags(html_entity_decode($result['description'], ENT_QUOTES, 'UTF-8'))), 0, $this->config->get('theme_' . $this->config->get('config_theme') . '_product_description_length')) . '..',
                'price' => $price,
                'special' => $special,
                'tax' => $tax,
                'minimum' => $result['minimum'] > 0 ? $result['minimum'] : 1,
                'rating' => $result['rating'],
                'href' => $this->url->link('product/product', 'path=' . $this->request->get['path'] . '&product_id=' . $result['product_id'] . $url)
            );
        }
//dev($data);exit;
        $url = '';

        if (isset($this->request->get['filter'])) {
            $url .= '&filter=' . $this->request->get['filter'];
        }
        if (isset($this->request->get['filter_name'])) {
            $url .= '&filter_name=' . $this->request->get['filter_name'];
        }

        if (isset($this->request->get['limit'])) {
            $url .= '&limit=' . $this->request->get['limit'];
        }

        $data['sorts'] = array();

        $data['sorts'][] = array(
            'text' => $this->language->get('text_default'),
            'value' => 'p.sort_order-ASC',
            'href' => $server . $this->request->get['_route_'] . '?category_id=' . $data['default_category']['category_id'] . '&sort=p.sort_order&order=ASC' . $url
        );

        $data['sorts'][] = array(
            'text' => $this->language->get('text_name_asc'),
            'value' => 'pd.name-ASC',
            'href' => $server . $this->request->get['_route_'] . '?category_id=' . $data['default_category']['category_id'] . '&sort=pd.name&order=ASC' . $url
        );

        $data['sorts'][] = array(
            'text' => $this->language->get('text_name_desc'),
            'value' => 'pd.name-DESC',
            'href' => $server . $this->request->get['_route_'] . '?category_id=' . $data['default_category']['category_id'] . '&sort=pd.name&order=DESC' . $url
        );

        $data['sorts'][] = array(
            'text' => $this->language->get('text_price_asc'),
            'value' => 'p.price-ASC',
            'href' => $server . $this->request->get['_route_'] . '?category_id=' . $data['default_category']['category_id'] . '&sort=p.price&order=ASC' . $url
        );

        $data['sorts'][] = array(
            'text' => $this->language->get('text_price_desc'),
            'value' => 'p.price-DESC',
            'href' => $server . $this->request->get['_route_'] . '?category_id=' . $data['default_category']['category_id'] . '&sort=p.price&order=DESC' . $url
        );

        if ($this->config->get('config_review_status')) {
            $data['sorts'][] = array(
                'text' => $this->language->get('text_rating_desc'),
                'value' => 'rating-DESC',
                'href' => $server . $this->request->get['_route_'] . '?category_id=' . $data['default_category']['category_id'] . '&sort=rating&order=DESC' . $url
            );

            $data['sorts'][] = array(
                'text' => $this->language->get('text_rating_asc'),
                'value' => 'rating-ASC',
                'href' => $server . $this->request->get['_route_'] . '?category_id=' . $data['default_category']['category_id'] . '&sort=rating&order=ASC' . $url
            );
        }

        $data['limits'] = array();

        $limits = array_unique(array($this->config->get('theme_' . $this->config->get('config_theme') . '_pagination'), 25, 50, 75, 100));

        sort($limits);

        foreach ($limits as $value) {
            $data['limits'][] = array(
                'text' => $value,
                'value' => $value,
                'href' => $server . $this->request->get['_route_'] . '?category_id=' . $data['default_category']['category_id'] . '&limit=' . $value
            );
        }

        $url = '';

        if (isset($this->request->get['filter_name'])) {
            $url .= '&filter_name=' . $this->request->get['filter_name'];
        }

        if (isset($this->request->get['sort'])) {
            $url .= '&sort=' . $this->request->get['sort'];
        }

        if (isset($this->request->get['order'])) {
            $url .= '&order=' . $this->request->get['order'];
        }

        if (isset($this->request->get['range'])) {
            $url .= '&range=' . $this->request->get['range'];
        }

        if (isset($this->request->get['limit'])) {
            $url .= '&limit=' . $this->request->get['limit'];
        }
        $pagination = new Pagination();
        $pagination->total = $product_total;
        $pagination->page = $page;
        $pagination->limit = $limit;
        $pagination->url = $server . $this->request->get['_route_'] . $url . '&category_id=' . $data['default_category']['category_id'] . '&page={page}';

        $data['pagination'] = $pagination->render();

        $data['results'] = sprintf($this->language->get('text_pagination'), ($product_total) ? (($page - 1) * $limit) + 1 : 0, ((($page - 1) * $limit) > ($product_total - $limit)) ? $product_total : ((($page - 1) * $limit) + $limit), $product_total, ceil($product_total / $limit));

        // http://googlewebmastercentral.blogspot.com/2011/09/pagination-with-relnext-and-relprev.html
        if ($page == 1) {
            $this->document->addLink($this->url->link('product/shop'), 'canonical');
        } else {
            $this->document->addLink($this->url->link('product/shop', 'page=' . $page), 'canonical');
        }

        if ($page > 1) {
            $this->document->addLink($this->url->link('product/shop', (($page - 2) ? '&page=' . ($page - 1) : '')), 'prev');
        }

        if ($limit && ceil($product_total / $limit) > $page) {
            $this->document->addLink($this->url->link('product/shop', 'page=' . ($page + 1)), 'next');
        }

        $data['sort'] = $sort;
        $data['order'] = $order;
        $data['range'] = $range;
        $data['filter_name'] = $filter_name;
        $data['limit'] = $limit;

        $data['THEME_PATH'] = THEME_PATH;


        // Condition for Ajax Request
        if (!empty($this->request->server['HTTP_X_REQUESTED_WITH']) && strtolower($this->request->server['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' && isset($this->request->get) && $this->request->get['ajax_data'] == 'true') {
            $data['header'] = false;
            $data['footer'] = false;
            $this->response->setOutput($this->load->view('product/shop', $data));
        } else {

            $data['column_left'] = $this->load->controller('common/column_left');

            $data['column_right'] = $this->load->controller('common/column_right');
            $data['content_top'] = $this->load->controller('common/content_top');

            $data['content_bottom'] = $this->load->controller('common/content_bottom');
            $data['footer'] = $this->load->controller('common/footer');
            $data['header'] = $this->load->controller('common/header');


            $this->response->setOutput($this->load->view('product/shop', $data));
        }
    }

}
