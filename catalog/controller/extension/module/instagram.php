<?php

class ControllerExtensionModuleInstagram extends Controller {

    public function index() {
        $this->load->language('extension/module/information');

        $this->load->model('catalog/information');

        $data['instagram_feeds'] = array();

//        $url = "https://graph.instagram.com/me/media?fields=id,username,permalink,media_url,username,thumbnail_url,media_type,timestamp&media_type=IMAGE&access_token=" . $this->config->get('module_instagram_access_token');
        $url = "https://graph.instagram.com/me/media?fields=id,username,permalink,media_url,thumbnail_url,media_type&limit={$this->config->get('module_instagram_photo_amount')}&access_token=" . $this->config->get('module_instagram_access_token');

        $data['instagram_feeds'] = $this->request($url)["data"];

        return $this->load->view('extension/module/instagram', $data);
    }

    private function request($url) {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HEADER, false);
        $request = curl_exec($curl);
        curl_close($curl);
        $request = json_decode($request, true);
        return $request;
    }

}
