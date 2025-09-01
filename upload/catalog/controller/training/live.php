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
class ControllerTrainingLive extends Controller {

    //put your code here
    public function __construct($registery) {

        parent::__construct($registery);

        $this->load->library('member');

        // $route = new Member($registery);

        // if ($this->customer->isMember() && !$route->membersRoute($this->request->get['route'], $this->request->get['_route_'])) {
        //     $this->response->redirect($this->url->link('common/home'));
        // } else if (!$this->customer->isMember() && !$route->nonMembersRoute($this->request->get['route'], $this->request->get['_route_'])) {
        //     $this->response->redirect($this->url->link('common/home'));
        // }
        
    }

    public function index() {
      
        $this->load->language('training/live');
        $this->load->model('training/live');
        $this->load->model('tool/image');

        if ($this->request->server['HTTPS']) {
            $server = $this->config->get('config_ssl');
        } else {
            $server = $this->config->get('config_url');
        }
        $this->document->setTitle("Live Library");

        if (isset($this->request->get['page'])) {
            $page = $this->request->get['page'];
        } else {
            $page = 1;
        }
        $limit = $this->config->get('theme_' . $this->config->get('config_theme') . '_product_limit');

        $data['slug'] = str_replace("/", "-", $this->request->get['_route_']);
        $data['heading_title'] = "Live Library";
        $data['training_category_id'] = 0;

        if (!empty((int) $this->request->get['training_category_id'])) {
            $data['training_category_id'] = $this->request->get['training_category_id'];
        }

        $filter_data = array(
            'start' => ($page - 1) * $limit,
            'limit' => $limit,
            'sort' => 'v.sort_order',
            'order' => 'ASC'
        );
        $lives_total = $this->model_training_live->getTotalVideos($filter_data);

        $data['categories'] = $data['lives'] = array();


        $lives = $this->model_training_live->getVideos($filter_data);
        if ($this->request->server['HTTPS']) {
            $base = $this->config->get('config_ssl');
        } else {
            $base = $this->config->get('config_url');
        }

        if ($lives) {
            foreach ($lives as $live) {

                if (is_file(DIR_IMAGE . html_entity_decode($live['image'], ENT_QUOTES, 'UTF-8'))) {
                    $thumb = $base . UPLOAD_FOLDER . html_entity_decode($live['image'], ENT_QUOTES, 'UTF-8');
                } else {
                    $thumb = $live['vimeo_thumbnail'] ? $live['vimeo_thumbnail'] : $base . UPLOAD_FOLDER . html_entity_decode('no_image.png', ENT_QUOTES, 'UTF-8');
                }

                $data['lives'][] = array(
                    'training_live_id' => $live['training_live_id'],
                    'title' => $live['title'],
                    'description' => html_entity_decode($live['description']),
                    'vimeo_id' => $live['vimeo_id'],
                    'direct_link' => $live['direct_link'],
                    'date' => date('M d, Y', strtotime($live['date'])),
                    'image' => $thumb,
                );
            }
        }
// Categories
        // $pageType = 'live_library';
        // // $categories = $this->model_training_live->getCategories($pageType);
        // //echo '<pre>'; print_r($categories); exit;
        // if ($categories) {
        //     $data['categories'][] = array(
        //         'training_category_id' => 0,
        //         'name' => 'All',
        //         'href' => $server . $this->request->get['_route_']
        //     );
        //     foreach ($categories as $category) {
        //         $data['categories'][] = array(
        //             'training_category_id' => $category['training_category_id'],
        //             'name' => $category['title'],
        //             'href' => $server . $this->request->get['_route_'] . '?training_category_id=' . $category['training_category_id']);
        //     }
        // }
        $data['THEME_PATH'] = THEME_PATH;
//dev($data);exit;
        $url = !empty((int) $data['training_category_id']) ? 'training_category_id=' . $data['training_category_id'] . '&' : '';
        $pagination = new Pagination();
        $pagination->total = $lives_total;
        $pagination->page = $page;
        $pagination->limit = $limit;
        $pagination->url = $server . $this->request->get['_route_'] . '?' . $url . 'page={page}';
        $data['pagination'] = $pagination->renderUpdate();
        if (!empty($this->request->server['HTTP_X_REQUESTED_WITH']) && strtolower($this->request->server['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' && isset($this->request->get) && $this->request->get['ajax_data'] == 'true') {
            $this->response->setOutput($this->load->view('training/live', $data));
        } else {
            $data['column_left'] = $this->load->controller('common/column_left');
            $data['column_right'] = $this->load->controller('common/column_right');
            $data['content_top'] = $this->load->controller('common/content_top');
            $data['content_bottom'] = $this->load->controller('common/content_bottom');
            $data['footer'] = $this->load->controller('common/footer');
            $data['header'] = $this->load->controller('common/header');

            $this->response->setOutput($this->load->view('training/live', $data));
        }
    }



    public function weekly() {
      
        $this->load->language('training/live');
        $this->load->model('training/live');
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

        $filter_data = array(
            'order' => 'ASC'
        );

        $lives_total = $this->model_training_live->getTotalVideos($filter_data);


        $lives = $this->model_training_live->getVideos($filter_data);
        $pageType = 'virtual_classes';
        $categories_filter = $this->model_training_live->getCategories($pageType);
        //echo '<pre>'; print_r($lives); exit;
        if ($this->request->server['HTTPS']) {
            $base = $this->config->get('config_ssl');
        } else {
            $base = $this->config->get('config_url');
        }
        // echo '<pre>'; print_r($categories_filter); exit;
        if ($lives) {
            foreach ($categories_filter as $cat) {
                foreach ($lives as $live) {
                    if ($cat['training_category_id'] == $live['training_category_id']) {
                        if (is_file(DIR_IMAGE . html_entity_decode($live['image'], ENT_QUOTES, 'UTF-8'))) {
                            $thumb = $base . UPLOAD_FOLDER . html_entity_decode($live['image'], ENT_QUOTES, 'UTF-8');
                        } else {
                            $thumb = $live['vimeo_thumbnail'] ? $live['vimeo_thumbnail'] : $base . UPLOAD_FOLDER . html_entity_decode('no_image.png', ENT_QUOTES, 'UTF-8');
                        }

                        $data['lives'][] = array(
                            'training_live_id' => $live['training_live_id'],
                            'title' => $live['title'],
                            'description' => html_entity_decode($live['description']),
                            'vimeo_id' => $live['vimeo_id'],
                            'direct_link' => $live['direct_link'],
                            'date' => date('M d, Y', strtotime($live['date'])),
                            'image' => $thumb,
                        );
                    }
                }
            }
        }
// Categories
        $pageType = 'virtual_classes';
        $categories = $this->model_training_live->getCategories($pageType);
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
        $pagination->total = $lives_total;
        $pagination->page = $page;
        $pagination->limit = $limit;
        $pagination->url = $server . $this->request->get['_route_'] . '?' . $url . 'page={page}';
        $data['pagination'] = $pagination->renderUpdate();
        // echo '<pre>'; print_r($data); exit;
        if (!empty($this->request->server['HTTP_X_REQUESTED_WITH']) && strtolower($this->request->server['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' && isset($this->request->get) && $this->request->get['ajax_data'] == 'true') {
            $this->response->setOutput($this->load->view('training/lives', $data));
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
        $this->load->language('training/live');
        $this->load->model('training/live');
        $this->load->model('tool/image');

        if ($this->request->server['HTTPS']) {
            $server = $this->config->get('config_ssl');
        } else {
            $server = $this->config->get('config_url');
        }
        $this->document->setTitle("Live Library");

        if (isset($this->request->get['page'])) {
            $page = $this->request->get['page'];
        } else {
            $page = 1;
        }
        $limit = $this->config->get('theme_' . $this->config->get('config_theme') . '_product_limit');

        $data['slug'] = str_replace("/", "-", $this->request->get['_route_']);
        $data['heading_title'] = "Lives Library";
        $data['training_category_id'] = 0;


        $filter_data = array(
            'weekly' => true,
            'sort' => 'v.date',
            'order' => 'DESC',
            'start' => ($page - 1) * $limit,
            'limit' => $limit
        );
        $lives_total = $this->model_training_live->getTotalVideos($filter_data);


        $data['lives'] = array();


        $lives = $this->model_training_live->getLives($filter_data);
        if ($this->request->server['HTTPS']) {
            $base = $this->config->get('config_ssl');
        } else {
            $base = $this->config->get('config_url');
        }

        if ($lives) {
            foreach ($lives as $live) {


                if (is_file(DIR_IMAGE . html_entity_decode($live['image'], ENT_QUOTES, 'UTF-8'))) {
                    $thumb = $base . UPLOAD_FOLDER . html_entity_decode($live['image'], ENT_QUOTES, 'UTF-8');
                } else {
                    $thumb = $live['vimeo_thumbnail'] ? $live['vimeo_thumbnail'] : $base . UPLOAD_FOLDER . html_entity_decode('no_image.png', ENT_QUOTES, 'UTF-8');
                }

                if ($live['duration']) {
                    $h = floor($live['duration'] / 3600);
                    $i = floor(($live['duration'] / 60) % 60);
                    $s = $live['duration'] % 60;
                    $live['duration'] = ($h ? $h . ' Hr, ' : '') . ($i ? $i . ' Min, ' : '') . ($s ? $s . ' Sec ' : '') . '<br>';
                }

                $data['lives'][] = array(
                    'training_live_id' => $live['training_live_id'],
                    'title' => $live['title'],
                    'vimeo_id' => $live['vimeo_id'],
                    'direct_link' => $live['direct_link'],
                    'date' => date('M d, Y', strtotime($live['date'])),
                    'image' => $thumb,
                    'duration' => $live['duration']
                );
            }
        }

        $data['THEME_PATH'] = THEME_PATH;

        $url = !empty((int) $data['training_category_id']) ? 'training_category_id=' . $data['training_category_id'] . '&' : '';
        $pagination = new Pagination();
        $pagination->total = $lives_total;
        $pagination->page = $page;
        $pagination->limit = $limit;
        $pagination->url = $server . $this->request->get['_route_'] . '?' . $url . 'page={page}';
        $data['pagination'] = $pagination->renderUpdate();
        if (!empty($this->request->server['HTTP_X_REQUESTED_WITH']) && strtolower($this->request->server['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' && isset($this->request->get) && $this->request->get['ajax_data'] == 'true') {
            $this->response->setOutput($this->load->view('training/lives', $data));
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
