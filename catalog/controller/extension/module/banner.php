<?php

class ControllerExtensionModuleBanner extends Controller {

    public function index($setting) {
        static $module = 0;

        $this->load->model('design/banner');
        $this->load->model('tool/image');
        $data['banners'] = array();

        $results = $this->model_design_banner->getBanner($setting['banner_id']);

        foreach ($results as $result) {
            $image = is_file(DIR_IMAGE . $result['image']) ? UPLOAD_FOLDER . $result['image'] : '';
            $data['banners'][] = array(
                'title' => $result['title'],
                'description' => html_entity_decode($result['description']),
                'button_text' => $result['button_text'],
                'link' => $result['link'],
                'image' => $image
            );
        }

        $data['module'] = $module++;

        return $this->load->view('extension/module/banner', $data);
    }

}
