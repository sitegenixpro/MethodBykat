<?php

class ControllerTrainingClass extends Controller {

    public function __construct($registery) {

        parent::__construct($registery);

        $this->load->library('member');

        $route = new Member($registery);

        if ($this->customer->isMember() && !$route->membersRoute($this->request->get['route'], $this->request->get['_route_'])) {
            $this->response->redirect($this->url->link('common/home'));
        } else if (!$this->customer->isMember() && !$route->nonMembersRoute($this->request->get['route'], $this->request->get['_route_'])) {
            $this->response->redirect($this->url->link('common/home'));
        }
    }
    

    public function live() {
        if ($this->request->server['HTTPS']) {
            $server = $this->config->get('config_ssl');
        } else {
            $server = $this->config->get('config_url');
        }
        $this->load->model('training/video');

        // Video Details from db
        $dbvideo = $this->model_training_video->getVideo($this->config->get('default_video'));
       
        if ($dbvideo) {
            $data['video'] = $dbvideo['direct_link'];//json_decode(vimeoVideo($dbvideo['vimeo_id']));
            if (is_file(DIR_IMAGE . $dbvideo['image'])) {
                $data['image'] = $server . UPLOAD_FOLDER . $dbvideo['image'];
            } else {
                $data['image'] = $data['video'] ? $data['video']->thumbnail_url : false;
            }
            $data['title'] = $dbvideo['title'];
        }
        // echo "<pre>".print_r($dbvideo, true)."";
        // die();
        $this->document->setTitle("Live Classes");
        $data['logged'] = $this->customer->isLogged();
        $data['get_started'] = $server . 'become-a-member';

        $data['login'] = $this->url->link('account/login', '', true);
        $data['THEME_PATH'] = THEME_PATH;

        $data['column_left']    = $this->load->controller('common/column_left');
        $data['column_right']   = $this->load->controller('common/column_right');
        $data['content_top']    = $this->load->controller('common/content_top');
        $data['content_bottom'] = $this->load->controller('common/content_bottom');
        $data['footer']         = $this->load->controller('common/footer');
        $data['header']         = $this->load->controller('common/header');
        $this->response->setOutput($this->load->view('training/live_class', $data));
    }

//    public function start() {
//        $data['column_left'] = $this->load->controller('common/column_left');
//        $data['column_right'] = $this->load->controller('common/column_right');
//        $data['content_top'] = $this->load->controller('common/content_top');
//        $data['content_bottom'] = $this->load->controller('common/content_bottom');
//        $data['footer'] = $this->load->controller('common/footer');
//        $data['header'] = $this->load->controller('common/header');
//
////        $this->response->setOutput($this->load->view('training/get_start', $data));
//    }

}
