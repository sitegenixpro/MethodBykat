<?php

class ControllerInstagramGallery extends Controller {

    public function index() {
        $this->load->language('extension/module/information');

        $data['instagram_feeds'] = array();
//      $url = "https://graph.instagram.com/me/media?fields=id,username,permalink,media_url,username,thumbnail_url,media_type,timestamp&media_type=IMAGE&access_token=" . $this->config->get('module_instagram_access_token');
    //   echo $this->config->get('module_instagram_access_token');
      
       $url = "https://graph.instagram.com/me/media?fields=id,username,media_url,permalink,thumbnail_url,media_type&limit=12&access_token=" . $this->config->get('module_instagram_access_token');
    //    echo $url;
    //    die(); 
       $insta_feeds = $this->request($url);
        $data['instagram_feeds'] = $insta_feeds["data"];
        $data['paging'] = $insta_feeds['paging'];

        $data['column_left'] = $this->load->controller('common/column_left');
        $data['column_right'] = $this->load->controller('common/column_right');
        $data['content_top'] = $this->load->controller('common/content_top');
        $data['content_bottom'] = $this->load->controller('common/content_bottom');
        $data['footer'] = $this->load->controller('common/footer');
        $data['header'] = $this->load->controller('common/header');
        $this->response->setOutput($this->load->view('instagram/gallery', $data));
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

    public function next() {
        if (isset($this->request->post['next'])) {
            $url = "https://graph.instagram.com/me/media?fields=id,username,permalink,media_url,thumbnail_url,media_type&limit=12&access_token=" . $this->config->get('module_instagram_access_token') . '&after=' . $this->request->post['next'];
            $insta_feeds = $this->request($url);
            $data['instagram_feeds'] = $insta_feeds["data"];
            $data['paging'] = $insta_feeds['paging'];
            if ($insta_feeds['paging']['cursors']['after']) {
                $data['next'] = true;
            } else {
                 $data['next'] = false;
            }
            $this->response->setOutput(json_encode($data));
        }
    }

}
