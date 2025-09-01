<?php

class ControllerCommonHome extends Controller {

    public function index() {

        $this->document->setTitle($this->config->get('config_meta_title'));
        $this->document->setDescription($this->config->get('config_meta_description'));
        $this->document->setKeywords($this->config->get('config_meta_keyword'));
        $this->load->model('catalog/testimonials');
        $this->load->model('catalog/projectrefrences');
        $this->load->model('tool/image');
        $this->load->model('projectreference/projectreference');

        if (isset($this->request->get['route'])) {
            $this->document->addLink($this->config->get('config_url'), 'canonical');
        }

        if ($this->request->server['HTTPS']) {
            $server = $this->config->get('config_ssl');
        } else {
            $server = $this->config->get('config_url');
        }
        $dummy_image = $this->model_tool_image->resize('dummy_user.png', 100, 100);

        $data['testmonialsurl'] = $this->url->link('testimonials/testimonials');
        $filter_data = array(
            'order' => 'DESC',
            'start' => 0,
            'limit' => 10
        );
        $testimonials = $this->model_catalog_testimonials->gettestimonialss($filter_data);

        $data['testimonials'] = array();

        foreach ($testimonials as $test) {
            if (is_file(DIR_IMAGE . $test['image'])) {
                $image = $server . UPLOAD_FOLDER . $test['image'];
            } else {
                $image = $dummy_image;
            }
            $test['image'] = $image;
            $test['text'] = html_entity_decode($test['text'], ENT_QUOTES, 'UTF-8');
            $data['testimonials'][] = $test;
        }

        $d = array('sort' => 'sort_order', 'limit' => '3', 'start' => '0');
       

        $data['column_left'] = $this->load->controller('common/column_left');
        $data['column_right'] = $this->load->controller('common/column_right');
        $data['content_top'] = $this->load->controller('common/content_top');
        $data['content_bottom'] = $this->load->controller('common/content_bottom');
        $data['footer'] = $this->load->controller('common/footer');
        $data['header'] = $this->load->controller('common/header');
        $data['THEME_PATH'] = THEME_PATH;
            // recaptcha key
        $data['site_key'] = $this->config->get('captcha_google_key');
        
        $this->response->setOutput($this->load->view('common/home', $data));
    }
    

}
