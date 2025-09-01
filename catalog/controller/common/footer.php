<?php

class ControllerCommonFooter extends Controller {

    public function index() {
        $this->load->language('common/footer');
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
        $this->load->model('catalog/information');
        $this->load->model('catalog/menu');
        $this->load->model('catalog/category');

        $data['informations'] = array();

        foreach ($this->model_catalog_information->getInformations() as $result) {
            if ($result['bottom']) {
                $data['informations'][] = array(
                    'title' => $result['title'],
                    'href' => $this->url->link('information/information', 'information_id=' . $result['information_id'])
                );
            }
        }
        $data['categories'] = array();

        $categories = $this->model_catalog_category->getCategories(0);

        foreach ($categories as $category) {
            if ($category['bottom']) {
                // Level 1
                $data['categories'][] = array(
                    'name' => $category['name'],
                    'href' => $this->url->link('product/shop', 'category_id=' . $category['category_id'])
                );
            }
        }
//        dev($data['categories']);exit;
        $data['year'] = date('Y');
         $data['mobile']= $this->request->server['REQUEST_URI'];
        $data['home'] = $this->url->link('common/home');
        $data['contact'] = $this->url->link('information/contact');
        $data['return'] = $this->url->link('account/return/add', '', true);
        $data['sitemap'] = $this->url->link('information/sitemap');
        $data['tracking'] = $this->url->link('information/tracking');
        $data['manufacturer'] = $this->url->link('product/manufacturer');
        $data['voucher'] = $this->url->link('account/voucher', '', true);
        $data['affiliate'] = $this->url->link('affiliate/login', '', true);
        $data['special'] = $this->url->link('product/special');
        $data['account'] = $this->url->link('account/account', '', true);
        $data['order'] = $this->url->link('account/order', '', true);
        $data['wishlist'] = $this->url->link('account/wishlist', '', true);
        $data['newsletter'] = $this->url->link('account/newsletter', '', true);
        $data['social_media'] = html_entity_decode($this->config->get('config_social_media'));
        $data['groups'] = html_entity_decode($this->config->get('config_footer_groups'));
        $data['power'] = html_entity_decode($this->config->get('config_footer_power'));

        $data['powered'] = sprintf($this->language->get('text_powered'), $this->config->get('config_name'), date('Y', time()));
        if(isset($this->request->get['mbk_mapi_jwt']))
        {
            $data['mbk_mapi_jwt']=$this->request->get['mbk_mapi_jwt'];
        }
        // Whos Online
        if ($this->config->get('config_customer_online')) {
            $this->load->model('tool/online');

            if (isset($this->request->server['REMOTE_ADDR'])) {
                $ip = $this->request->server['REMOTE_ADDR'];
            } else {
                $ip = '';
            }

            if (isset($this->request->server['HTTP_HOST']) && isset($this->request->server['REQUEST_URI'])) {
                $url = ($this->request->server['HTTPS'] ? 'https://' : 'http://') . $this->request->server['HTTP_HOST'] . $this->request->server['REQUEST_URI'];
            } else {
                $url = '';
            }

            if (isset($this->request->server['HTTP_REFERER'])) {
                $referer = $this->request->server['HTTP_REFERER'];
            } else {
                $referer = '';
            }

            $this->model_tool_online->addOnline($ip, $this->customer->getId(), $url, $referer);
        }

        $data['scripts'] = $this->document->getScripts('footer');
        $menus = $this->model_catalog_menu->getFooterMenu();

        $data['footer_menus'] = array();
        foreach ($menus as $menu) {
            if ($this->customer->isMember() && $menu['member']) {
                $data['footer_menus'][] = $menu;
            } elseif (!$this->customer->isMember() && $menu['non_member']) {
                $data['footer_menus'][] = $menu;
            }
        }

        // recaptcha key
        $data['site_key'] = $this->config->get('captcha_google_key');
        // Theme Path
        $data['config_social_media'] = html_entity_decode($this->config->get('config_social_media'));
        $data['THEME_PATH'] = THEME_PATH;
        return $this->load->view('common/footer', $data);
    }

}
