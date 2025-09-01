<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of videos
 * This Controller Holds the operations of Training Videos and Weekly Training videos
 * 
 * @author Umer
 */
class ControllerTrainingvideos extends Controller {

    //put your code here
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

    public function index() {
      
        $this->load->language('training/video');
        $this->load->model('training/video');
        $this->load->model('tool/image');

        if ($this->request->server['HTTPS']) {
            $server = $this->config->get('config_ssl');
        } else {
            $server = $this->config->get('config_url');
        }
        $this->document->setTitle("Video Library");

        if (isset($this->request->get['page'])) {
            $page = $this->request->get['page'];
        } else {
            $page = 1;
        }
        $limit = $this->config->get('theme_' . $this->config->get('config_theme') . '_product_limit');

        $data['slug'] = str_replace("/", "-", $this->request->get['_route_']);
        $data['heading_title'] = "Videos Library";
        $data['training_category_id'] = 0;

        if (!empty((int) $this->request->get['training_category_id'])) {
            $data['training_category_id'] = $this->request->get['training_category_id'];
        }

        $filter_data = array(
            'training_category_id' => $data['training_category_id'],
            'start' => ($page - 1) * $limit,
            'limit' => $limit,
            'sort' => 'v.sort_order',
            'order' => 'ASC'
        ); 
        $videos_total = $this->model_training_video->getTotalVideos($filter_data);

        $data['categories'] = $data['videos'] = array();


        $videos = $this->model_training_video->getVideos($filter_data);
        if ($this->request->server['HTTPS']) {
            $base = $this->config->get('config_ssl');
        } else {
            $base = $this->config->get('config_url');
        }

        if ($videos) {
            foreach ($videos as $video) {

                if (is_file(DIR_IMAGE . html_entity_decode($video['image'], ENT_QUOTES, 'UTF-8'))) {
                    $thumb = $base . UPLOAD_FOLDER . html_entity_decode($video['image'], ENT_QUOTES, 'UTF-8');
                } else {
                    $thumb = $video['vimeo_thumbnail'] ? $video['vimeo_thumbnail'] : $base . UPLOAD_FOLDER . html_entity_decode('no_image.png', ENT_QUOTES, 'UTF-8');
                }

                $data['videos'][] = array(
                    'training_video_id' => $video['training_video_id'],
                    'title' => $video['title'],
                    'description' => html_entity_decode($video['description']),
                    'vimeo_id' => $video['vimeo_id'],
                    'direct_link' => $video['direct_link'],
                    'equip' => $video['equip'],
                    'duaration' => $video['duaration'],
                    'date' => date('M d, Y', strtotime($video['date'])),
                    'image' => $thumb,
                );
            }
        }
// Categories
        $pageType = 'video_library';
        $categories = $this->model_training_video->getCategories($pageType);
        //echo '<pre>'; print_r($categories); exit;
        if ($categories) {
            $data['categories'][] = array(
                'training_category_id' => 0,
                'name' => 'All',
                'href' => $server . $this->request->get['_route_']
            );
            foreach ($categories as $category) {
                $data['categories'][] = array(
                    'training_category_id' => $category['training_category_id'],
                    'name' => $category['title'],
                    'href' => $server . $this->request->get['_route_'] . '?training_category_id=' . $category['training_category_id']);
            } 
        }
        $data['THEME_PATH'] = THEME_PATH;
//dev($data);exit;
        $url = !empty((int) $data['training_category_id']) ? 'training_category_id=' . $data['training_category_id'] . '&' : '';
        $pagination = new Pagination();
        $pagination->total = $videos_total;
        $pagination->page = $page;
        $pagination->limit = $limit;
        $pagination->url = $server . $this->request->get['_route_'] . '?' . $url . 'page={page}';
        $data['pagination'] = $pagination->renderUpdate();
        if (!empty($this->request->server['HTTP_X_REQUESTED_WITH']) && strtolower($this->request->server['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' && isset($this->request->get) && $this->request->get['ajax_data'] == 'true') {
            $this->response->setOutput($this->load->view('training/videos', $data));
        } else {
            $data['column_left'] = $this->load->controller('common/column_left');
            $data['column_right'] = $this->load->controller('common/column_right');
            $data['content_top'] = $this->load->controller('common/content_top');
            $data['content_bottom'] = $this->load->controller('common/content_bottom');
            $data['footer'] = $this->load->controller('common/footer');
            $data['header'] = $this->load->controller('common/header');

            $this->response->setOutput($this->load->view('training/videos', $data));
        }
    }

  public function weekly(){

     $this->load->language('training/video');
        $this->load->model('training/video');
        $this->load->model('tool/image');

        if ($this->request->server['HTTPS']) {
            $server = $this->config->get('config_ssl');
        } else {
            $server = $this->config->get('config_url');
        }
        $this->document->setTitle("Virtual Classes");
        $data['videos'] = $this->model_training_video->getliveclasses();
        


        // echo '<pre>'; print_r($data); exit;
        if (!empty($this->request->server['HTTP_X_REQUESTED_WITH']) && strtolower($this->request->server['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' && isset($this->request->get) && $this->request->get['ajax_data'] == 'true') {

            $this->response->setOutput($this->load->view('training/videos', $data));
        } else {
            $data['column_left'] = $this->load->controller('common/column_left');
            $data['column_right'] = $this->load->controller('common/column_right');
            $data['content_top'] = $this->load->controller('common/content_top');
            
            $data['content_bottom'] = $this->load->controller('common/content_bottom');
            $data['footer'] = $this->load->controller('common/footer');
            $data['header'] = $this->load->controller('common/header');

            $this->response->setOutput($this->load->view('training/weekly_training', $data));
        }

  }

    public function weeklyold() {

      
        $this->load->language('training/video');
        $this->load->model('training/video');
        $this->load->model('tool/image');

        if ($this->request->server['HTTPS']) {
            $server = $this->config->get('config_ssl');
        } else {
            $server = $this->config->get('config_url');
        }
        $this->document->setTitle("Virtual Classes");

        if (isset($this->request->get['page'])) {
            $page = $this->request->get['page'];
        } else {
            $page = 1;
        }
        $limit = $this->config->get('theme_' . $this->config->get('config_theme') . '_product_limit');

        $data['slug'] = str_replace("/", "-", $this->request->get['_route_']);
        $data['heading_title'] = "Virtual Classess";
        $data['training_category_id'] = 0;

        if (!empty((int) $this->request->get['training_category_id'])) {
            $data['training_category_id'] = $this->request->get['training_category_id'];
        }

        $filter_data = array(
            'training_category_id' => $data['training_category_id'],
            'start' => ($page - 1) * $limit,
            'limit' => $limit,
            'sort' => 'v.sort_order',
            'order' => 'ASC'
        );
        $videos_total = $this->model_training_video->getTotalVideos($filter_data);

        $data['categories'] = $data['videos'] = array();


        $videos = $this->model_training_video->getVideos($filter_data);
        $pageType = 'virtual_classes';
        $categories_filter = $this->model_training_video->getCategories($pageType);
        //echo '<pre>'; print_r($videos); exit;
        if ($this->request->server['HTTPS']) {
            $base = $this->config->get('config_ssl');
        } else {
            $base = $this->config->get('config_url');
        }
        // echo '<pre>'; print_r($categories_filter); exit;
        if ($videos) {
            foreach ($categories_filter as $cat) {
                foreach ($videos as $video) {
                    if ($cat['training_category_id'] == $video['training_category_id']) {
                        if (is_file(DIR_IMAGE . html_entity_decode($video['image'], ENT_QUOTES, 'UTF-8'))) {
                            $thumb = $base . UPLOAD_FOLDER . html_entity_decode($video['image'], ENT_QUOTES, 'UTF-8');
                        } else {
                            $thumb = $video['vimeo_thumbnail'] ? $video['vimeo_thumbnail'] : $base . UPLOAD_FOLDER . html_entity_decode('no_image.png', ENT_QUOTES, 'UTF-8');
                        }

                        $data['videos'][] = array(
                            'training_video_id' => $video['training_video_id'],
                            'title' => $video['title'],
                            'description' => html_entity_decode($video['description']),
                            'vimeo_id' => $video['vimeo_id'],
                            'direct_link' => $video['direct_link'],
                            'date' => date('M d, Y', strtotime($video['date'])),
                            'image' => $thumb,
                        );
                    }
                }
            }
        }
// Categories
        $pageType = 'virtual_classes';
        $categories = $this->model_training_video->getCategories($pageType);
    //    echo '<pre>'; print_r($categories); exit;
        if ($categories) {
            $data['categories'][] = array(
                'training_category_id' => 0,
                'name' => 'All',
                'href' => $server . $this->request->get['_route_']
            );
            foreach ($categories as $category) {
                $data['categories'][] = array(
                    'training_category_id' => $category['training_category_id'],
                    'name' => $category['title'],
                    'href' => $server . $this->request->get['_route_'] . '?training_category_id=' . $category['training_category_id']);
            }
        }
        $data['THEME_PATH'] = THEME_PATH;
//dev($data);exit;
        $url = !empty((int) $data['training_category_id']) ? 'training_category_id=' . $data['training_category_id'] . '&' : '';
        $pagination = new Pagination();
        $pagination->total = $videos_total;
        $pagination->page = $page;
        $pagination->limit = $limit;
        $pagination->url = $server . $this->request->get['_route_'] . '?' . $url . 'page={page}';
        $data['pagination'] = $pagination->renderUpdate();
        // echo '<pre>'; print_r($data); exit;
        if (!empty($this->request->server['HTTP_X_REQUESTED_WITH']) && strtolower($this->request->server['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' && isset($this->request->get) && $this->request->get['ajax_data'] == 'true') {

            $this->response->setOutput($this->load->view('training/videos', $data));
        } else {
            $data['column_left'] = $this->load->controller('common/column_left');
            $data['column_right'] = $this->load->controller('common/column_right');
            $data['content_top'] = $this->load->controller('common/content_top');
            
            $data['content_bottom'] = $this->load->controller('common/content_bottom');
            $data['footer'] = $this->load->controller('common/footer');
            $data['header'] = $this->load->controller('common/header');

            $this->response->setOutput($this->load->view('training/weekly_training', $data));
        }
    }

    public function weeklyBackup() {
        $this->load->language('training/video');
        $this->load->model('training/video');
        $this->load->model('tool/image');

        if ($this->request->server['HTTPS']) {
            $server = $this->config->get('config_ssl');
        } else {
            $server = $this->config->get('config_url');
        }
        $this->document->setTitle("Video Library");

        if (isset($this->request->get['page'])) {
            $page = $this->request->get['page'];
        } else {
            $page = 1;
        }
        $limit = $this->config->get('theme_' . $this->config->get('config_theme') . '_product_limit');

        $data['slug'] = str_replace("/", "-", $this->request->get['_route_']);
        $data['heading_title'] = "Videos Library";
        $data['training_category_id'] = 0;


        $filter_data = array(
            'weekly' => true,
            'sort' => 'v.date',
            'order' => 'DESC',
            'start' => ($page - 1) * $limit,
            'limit' => $limit
        );
        $videos_total = $this->model_training_video->getTotalVideos($filter_data);


        $data['videos'] = array();


        $videos = $this->model_training_video->getVideos($filter_data);
        if ($this->request->server['HTTPS']) {
            $base = $this->config->get('config_ssl');
        } else {
            $base = $this->config->get('config_url');
        }

        if ($videos) {
            foreach ($videos as $video) {


                if (is_file(DIR_IMAGE . html_entity_decode($video['image'], ENT_QUOTES, 'UTF-8'))) {
                    $thumb = $base . UPLOAD_FOLDER . html_entity_decode($video['image'], ENT_QUOTES, 'UTF-8');
                } else {
                    $thumb = $video['vimeo_thumbnail'] ? $video['vimeo_thumbnail'] : $base . UPLOAD_FOLDER . html_entity_decode('no_image.png', ENT_QUOTES, 'UTF-8');
                }

                if ($video['duration']) {
                    $h = floor($video['duration'] / 3600);
                    $i = floor(($video['duration'] / 60) % 60);
                    $s = $video['duration'] % 60;
                    $video['duration'] = ($h ? $h . ' Hr, ' : '') . ($i ? $i . ' Min, ' : '') . ($s ? $s . ' Sec ' : '') . '<br>';
                }

                $data['videos'][] = array(
                    'training_video_id' => $video['training_video_id'],
                    'title' => $video['title'],
                    'vimeo_id' => $video['vimeo_id'],
                    'direct_link' => $video['direct_link'],
                    'date' => date('M d, Y', strtotime($video['date'])),
                    'image' => $thumb,
                    'duration' => $video['duration']
                );
            }
        }

        $data['THEME_PATH'] = THEME_PATH;

        $url = !empty((int) $data['training_category_id']) ? 'training_category_id=' . $data['training_category_id'] . '&' : '';
        $pagination = new Pagination();
        $pagination->total = $videos_total;
        $pagination->page = $page;
        $pagination->limit = $limit;
        $pagination->url = $server . $this->request->get['_route_'] . '?' . $url . 'page={page}';
        $data['pagination'] = $pagination->renderUpdate();
        if (!empty($this->request->server['HTTP_X_REQUESTED_WITH']) && strtolower($this->request->server['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' && isset($this->request->get) && $this->request->get['ajax_data'] == 'true') {
            $this->response->setOutput($this->load->view('training/videos', $data));
        } else {
            $data['column_left'] = $this->load->controller('common/column_left');
            $data['column_right'] = $this->load->controller('common/column_right');
            $data['content_top'] = $this->load->controller('common/content_top');
            $data['content_bottom'] = $this->load->controller('common/content_bottom');
            $data['footer'] = $this->load->controller('common/footer');
            $data['header'] = $this->load->controller('common/header');

            $this->response->setOutput($this->load->view('training/weekly_training', $data));
        }
    }

}
