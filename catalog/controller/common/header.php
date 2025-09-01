<?php

class ControllerCommonHeader extends Controller {

    public function index() {
        // Analytics
        $this->load->model('setting/extension');
        $this->load->model('catalog/menu');

        $data['analytics'] = array();

        $analytics = $this->model_setting_extension->getExtensions('analytics');

        foreach ($analytics as $analytic) {
            if ($this->config->get('analytics_' . $analytic['code'] . '_status')) {
                $data['analytics'][] = $this->load->controller('extension/analytics/' . $analytic['code'], $this->config->get('analytics_' . $analytic['code'] . '_status'));
            }
        }
        $data['noscript'] = html_entity_decode($this->config->get('config_noscript'));
        $data['topmenu'] = html_entity_decode($this->config->get('config_topmenu'));

        if ($this->request->server['HTTPS']) {
            $server = $this->config->get('config_ssl');
        } else {
            $server = $this->config->get('config_url');
        }

        if (is_file(DIR_IMAGE . $this->config->get('config_icon'))) {
            $this->document->addLink($server . 'image/' . $this->config->get('config_icon'), 'icon');
            $data['icon'] = $server . 'image/' . $this->config->get('config_icon');
        }
            
        if(isset($this->request->get['mbk_mapi_jwt']))
        {
            $data['mbk_mapi_jwt']=$this->request->get['mbk_mapi_jwt'];
        }
        $data['title'] = $this->document->getTitle();
       $data['mobile']= $this->request->server['REQUEST_URI'];

        $data['base'] = $server;
        $data['curr_page'] = rtrim($server, '/') . $this->request->server['REQUEST_URI'];

        $data['description'] = $this->document->getDescription();
        $data['keywords'] = $this->document->getKeywords();
        $data['links'] = $this->document->getLinks();
        $data['styles'] = $this->document->getStyles();

        $data['scripts'] = $this->document->getScripts('header');
        $data['lang'] = $this->language->get('code');
        $data['direction'] = $this->language->get('direction');

        $data['name'] = $this->config->get('config_name');
        
        if (is_file(DIR_IMAGE . $this->config->get('config_logo'))) {
            $data['logo'] = $server . UPLOAD_FOLDER . $this->config->get('config_logo');
        } else {
            $data['logo'] = '';
        }

        $this->load->language('common/header'); 

        // Wishlist
        if ($this->customer->isLogged()) {
            $username = $this->model_catalog_menu->getCustomer($this->customer->getId());
        $data['firstl'] = substr($username['firstname'], 0, 1);
        $data['lastl'] = substr($username['lastname'], 0, 1);
            $this->load->model('account/wishlist');

            $data['text_wishlist'] = sprintf($this->language->get('text_wishlist'), $this->model_account_wishlist->getTotalWishlist());
        } else {
            $data['text_wishlist'] = sprintf($this->language->get('text_wishlist'), (isset($this->session->data['wishlist']) ? count($this->session->data['wishlist']) : 0));
        }

        $data['text_logged'] = sprintf($this->language->get('text_logged'), $this->url->link('account/account', '', true), $this->customer->getFirstName(), $this->url->link('account/logout', '', true));

        $data['home'] = $this->url->link('common/home');
        $data['wishlist'] = $this->url->link('account/wishlist', '', true);
        $data['logged'] = $this->customer->isLogged();
        $data['account'] = $this->url->link('account/edit', '', true);
        $data['register'] = $this->url->link('account/register', '', true);
        $data['login'] = $this->url->link('account/login', '', true);
        $data['order'] = $this->url->link('account/order', '', true);
        $data['transaction'] = $this->url->link('account/transaction', '', true);
        $data['download'] = $this->url->link('account/download', '', true);
        $data['logout'] = $this->url->link('account/logout', '', true);
        $data['shopping_cart'] = $this->url->link('checkout/cart');
        $data['checkout'] = $this->url->link('checkout/checkout', '', true);
        $data['contact'] = $this->url->link('information/contact');
        $data['telephone'] = $this->config->get('config_telephone');

        $data['language'] = $this->load->controller('common/language');
        $data['currency'] = $this->load->controller('common/currency');
        $data['search'] = $this->load->controller('common/search');
        $data['mobile_search'] = $this->load->controller('common/search/mobile');

        $data['cart'] = $this->url->link('checkout/cart', '', true);
        $data['cart_total'] = $this->cart->countProducts();
        $data['THEME_PATH'] = THEME_PATH;

        $header_menus = $this->model_catalog_menu->getTopMenus(0);

        $data['header_menus'] = array();
        foreach ($header_menus as $menu) {
            $menu['class']= str_replace(' ', '-', strtolower($menu['title']));
            $menu['child_menus'] = array();
            $childrens = $this->model_catalog_menu->getTopMenus($menu['menu_id']);
            if ($this->customer->isMember() && $menu['member']) {

                foreach ($childrens as $child) {
                    if ($this->customer->isMember() && $child['member']) {
                        $menu['child_menus'][] = $child;
                    }
                }
                $data['header_menus'][] = $menu;
            } elseif (!$this->customer->isMember() && $menu['non_member']) {
                foreach ($childrens as $child) {
                    if (!$this->customer->isMember() && $child['non_member']) {
                        $menu['child_menus'][] = $child;
                    }
                }
                $data['header_menus'][] = $menu;
            }
        }
      

        $data['body_class'] = generate_slug($this->request->get['route']) . ' ' . @$this->request->get['_route_'];

        $data['certification'] = $this->url->link('affiliate/login', '', true);
        $data['support'] = $this->url->link('affiliate/login', '', true);

        return $this->load->view('common/header', $data);
    }

}
