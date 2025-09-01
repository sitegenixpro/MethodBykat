<?php

class ControllerTrainingVideo extends Controller {

    private $error = array();

    public function index() {
        $this->load->language('training/video');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('training/video');

        $this->getList();
    }

    public function add() {
        $this->load->language('training/video');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('training/video');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
            $this->model_training_video->addVideo($this->request->post);

            $this->session->data['success'] = $this->language->get('text_success');

            $url = '';

            if (isset($this->request->get['sort'])) {
                $url .= '&sort=' . $this->request->get['sort'];
            }

            if (isset($this->request->get['order'])) {
                $url .= '&order=' . $this->request->get['order'];
            }

            if (isset($this->request->get['page'])) {
                $url .= '&page=' . $this->request->get['page'];
            }

            $this->response->redirect($this->url->link('training/video', 'user_token=' . $this->session->data['user_token'] . $url));
        }

        $this->getForm(); 
    }

    public function edit() {
        $this->load->language('training/video');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('training/video');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
            // echo "<pre>".print_r($this->request->post, true)."</pre>";
            // die();
            $this->model_training_video->editVideo($this->request->get['training_video_id'], $this->request->post);

            $this->session->data['success'] = $this->language->get('text_success');

            $url = '';

            if (isset($this->request->get['sort'])) {
                $url .= '&sort=' . $this->request->get['sort'];
            }

            if (isset($this->request->get['order'])) {
                $url .= '&order=' . $this->request->get['order'];
            }

            if (isset($this->request->get['page'])) {
                $url .= '&page=' . $this->request->get['page'];
            }

            $this->response->redirect($this->url->link('training/video', 'user_token=' . $this->session->data['user_token'] . $url));
        }

        $this->getForm();
    }

    public function delete() {
        $this->load->language('training/video');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('training/video');

        if (isset($this->request->post['selected']) && $this->validateDelete()) {
            foreach ($this->request->post['selected'] as $training_video_id) {
                $this->model_training_video->deleteVideo($training_video_id);
            }

            $this->session->data['success'] = $this->language->get('text_success');

            $url = '';

            if (isset($this->request->get['sort'])) {
                $url .= '&sort=' . $this->request->get['sort'];
            }

            if (isset($this->request->get['order'])) {
                $url .= '&order=' . $this->request->get['order'];
            }

            if (isset($this->request->get['page'])) {
                $url .= '&page=' . $this->request->get['page'];
            }

            $this->response->redirect($this->url->link('training/video', 'user_token=' . $this->session->data['user_token'] . $url));
        }

        $this->getList();
    }

    protected function getList() {
        if (isset($this->request->get['sort'])) {
            $sort = $this->request->get['sort'];
        } else {
            $sort = 'bd.title';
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

        $url = '';

        if (isset($this->request->get['sort'])) {
            $url .= '&sort=' . $this->request->get['sort'];
        }

        if (isset($this->request->get['order'])) {
            $url .= '&order=' . $this->request->get['order'];
        }

        if (isset($this->request->get['page'])) {
            $url .= '&page=' . $this->request->get['page'];
        }

        $data['breadcrumbs'] = array();

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])
        );

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('training/video', 'user_token=' . $this->session->data['user_token'] . $url)
        );

        $data['add'] = $this->url->link('training/video/add', 'user_token=' . $this->session->data['user_token'] . $url);
        $data['delete'] = $this->url->link('training/video/delete', 'user_token=' . $this->session->data['user_token'] . $url);

        $data['videos'] = array();

        $filter_data = array(
            'sort' => $sort,
            'order' => $order,
            'start' => ($page - 1) * $this->config->get('config_limit_admin'),
            'limit' => $this->config->get('config_limit_admin')
        );

        $video_total = $this->model_training_video->getTotalVideos();

        $results = $this->model_training_video->getVideos($filter_data);
        $this->load->model('tool/image');
        foreach ($results as $result) {
            if (is_file(DIR_IMAGE . html_entity_decode($result['image'], ENT_QUOTES, 'UTF-8'))) {
                $image = $this->model_tool_image->resize(html_entity_decode($result['image'], ENT_QUOTES, 'UTF-8'), 50, 50);
            } else {
                $image = $this->model_tool_image->resize(html_entity_decode('no_image.png', ENT_QUOTES, 'UTF-8'), 50, 50);
            }
            $data['videos'][] = array(
                'training_video_id' => $result['training_video_id'],
                'title' => $result['title'] . ($result['training_video_id'] == $this->config->get('default_video') ? ' - <strong>Live Classes Video</strong>' : ''),
                'image' => $image,
                'author' => $result['author'],
                'category' => $result['category'],
                'status' => $result['status'],
                'sort_order' => $result['sort_order'],
                'edit' => $this->url->link('training/video/edit', 'user_token=' . $this->session->data['user_token'] . '&training_video_id=' . $result['training_video_id'] . $url)
            );
        }

        if (isset($this->error['warning'])) {
            $data['error_warning'] = $this->error['warning'];
        } else {
            $data['error_warning'] = '';
        }

        if (isset($this->session->data['success'])) {
            $data['success'] = $this->session->data['success'];

            unset($this->session->data['success']);
        } else {
            $data['success'] = '';
        }

        if (isset($this->request->post['selected'])) {
            $data['selected'] = (array) $this->request->post['selected'];
        } else {
            $data['selected'] = array();
        }

        $url = '';

        if ($order == 'ASC') {
            $url .= '&order=DESC';
        } else {
            $url .= '&order=ASC';
        }

        if (isset($this->request->get['page'])) {
            $url .= '&page=' . $this->request->get['page'];
        }

        $data['sort_title'] = $this->url->link('training/video', 'user_token=' . $this->session->data['user_token'] . '&sort=bd.title' . $url);
        $data['sort_sort_order'] = $this->url->link('training/video', 'user_token=' . $this->session->data['user_token'] . '&sort=b.sort_order' . $url);

        $url = '';

        if (isset($this->request->get['sort'])) {
            $url .= '&sort=' . $this->request->get['sort'];
        }

        if (isset($this->request->get['order'])) {
            $url .= '&order=' . $this->request->get['order'];
        }

        $pagination = new Pagination();
        $pagination->total = $video_total;
        $pagination->page = $page;
        $pagination->limit = $this->config->get('config_limit_admin');
        $pagination->url = $this->url->link('training/video', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

        $data['pagination'] = $pagination->render();
        $data['results'] = sprintf($this->language->get('text_pagination'), ($video_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($video_total - $this->config->get('config_limit_admin'))) ? $video_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $video_total, ceil($video_total / $this->config->get('config_limit_admin')));

        //$data['results'] = sprintf($this->language->get('text_pagination'), ($video_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($video_total - $this->config->get('config_limit_admin'))) ? $video_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $video_total, ceil($video_total / $this->config->get('config_limit_admin')));

        $data['sort'] = $sort;
        $data['order'] = $order;

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('training/video_list', $data));
    }

    protected function getForm() {
        $data['text_form'] = !isset($this->request->get['training_video_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

        if (isset($this->error['warning'])) {
            $data['error_warning'] = $this->error['warning'];
        } else {
            $data['error_warning'] = '';
        }

        if (isset($this->error['title'])) {
            $data['error_title'] = $this->error['title'];
        } else {
            $data['error_title'] = array();
        }

        if (isset($this->error['category'])) {
            $data['error_category'] = $this->error['category'];
        } else {
            $data['error_category'] = '';
        }
        if (isset($this->error['vimeo_id'])) {
            $data['error_vimeo_id'] = $this->error['vimeo_id'];
        } else {
            $data['error_vimeo_id'] = '';
        }


         if (isset($this->error['equip'])) {
            $data['error_equip'] = $this->error['equip'];
        } else {
            $data['error_equip'] = '';
        }
         if (isset($this->error['duaration'])) {
            $data['error_duaration'] = $this->error['duaration'];
        } else {
            $data['error_duaration'] = '';
        }
        if (isset($this->error['direct_link'])) {
            $data['error_direct_link'] = $this->error['direct_link'];
        } else {
            $data['error_direct_link'] = '';
        }


        $url = '';

        if (isset($this->request->get['sort'])) {
            $url .= '&sort=' . $this->request->get['sort'];
        }

        if (isset($this->request->get['order'])) {
            $url .= '&order=' . $this->request->get['order'];
        }

        if (isset($this->request->get['page'])) {
            $url .= '&page=' . $this->request->get['page'];
        }

        $data['breadcrumbs'] = array();

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])
        );

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('training/video', 'user_token=' . $this->session->data['user_token'] . $url)
        );

        if (!isset($this->request->get['training_video_id'])) {
            $data['action'] = $this->url->link('training/video/add', 'user_token=' . $this->session->data['user_token'] . $url);
        } else {
            $data['action'] = $this->url->link('training/video/edit', 'user_token=' . $this->session->data['user_token'] . '&training_video_id=' . $this->request->get['training_video_id'] . $url);
        }

        $data['cancel'] = $this->url->link('training/video', 'user_token=' . $this->session->data['user_token'] . $url);

        if (isset($this->request->get['training_video_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
            $video_info = $this->model_training_video->getVideo($this->request->get['training_video_id']);
        }

        $data['user_token'] = $this->session->data['user_token'];

        $this->load->model('localisation/language');

        $data['languages'] = $this->model_localisation_language->getLanguages();

        if (isset($this->request->post['training_video_description'])) {
            $data['training_video_description'] = $this->request->post['training_video_description'];
        } elseif (!empty($video_info)) {
            $data['training_video_description'] = $this->model_training_video->getVideoDescriptions($this->request->get['training_video_id']);
        } else {
            $data['training_video_description'] = array();
        }

        if (isset($this->request->post['date'])) {
            $data['date'] = $this->request->post['date'];
        } elseif (!empty($video_info)) {
            $data['date'] = ($video_info['date'] != '0000-00-00') ? $video_info['date'] : date('Y-m-d');
        } else {
            $data['date'] = date('Y-m-d');
        }
        if (isset($this->request->post['vimeo_id'])) {
            $data['vimeo_id'] = $this->request->post['vimeo_id'];
        } elseif (!empty($video_info)) {
            $data['vimeo_id'] = $video_info['vimeo_id'];
        } else {
            $data['vimeo_id'] = '';
        }

         if (isset($this->request->post['duaration'])) {
            $data['duaration'] = $this->request->post['duaration'];
        } elseif (!empty($video_info)) {
            $data['duaration'] = $video_info['duaration'];
        } else {
            $data['duaration'] = '';
        }
         if (isset($this->request->post['equip'])) {
            $data['equip'] = $this->request->post['equip'];
        } elseif (!empty($video_info)) {
            $data['equip'] = $video_info['equip'];
        } else {
            $data['equip'] = '';
        }
        if (isset($this->request->post['direct_link'])) {
            $data['direct_link'] = $this->request->post['direct_link'];
        } elseif (!empty($video_info)) {
            $data['direct_link'] = $video_info['direct_link'];
        } else {
            $data['direct_link'] = '';
        }

        if (isset($this->request->post['live_class'])) {
            $data['live_class'] = $this->request->post['live_class'];
        } elseif (!empty($video_info)) {
            $data['live_class'] = $this->config->get('default_video') == $this->request->get['training_video_id'] ? 1 : 0;
        } else {
            $data['live_class'] = 0;
        }

        if (isset($this->request->post['level'])) {
            $data['level'] = $this->request->post['level'];
        } elseif (!empty($video_info)) {
            $data['level'] = $video_info['level'];
        } else {
            $data['level'] = 0;
        }
        $data['levels'] = array(0 => "Beginner", 1 => "Advance");
        if (isset($this->request->post['status'])) {
            $data['status'] = $this->request->post['status'];
        } elseif (!empty($video_info)) {
            $data['status'] = $video_info['status']; 
        } else {
            $data['status'] = true;
        }

        if (isset($this->request->post['sort_order'])) {
            $data['sort_order'] = $this->request->post['sort_order'];
        } elseif (!empty($video_info)) {
            $data['sort_order'] = $video_info['sort_order'];
        } else {
            $data['sort_order'] = '';
        }

        if (isset($this->request->post['training_category_id'])) {
            $data['training_category_id'] = $this->request->post['training_category_id'];
        } elseif (!empty($video_info)) {
            $data['training_category_id'] = $video_info['training_category_id'];
        } else {
            $data['training_category_id'] = '';
        }


        if (isset($this->request->post['image'])) {
            $data['image'] = $this->request->post['image'];
        } elseif (!empty($video_info)) {
            $data['image'] = $video_info['image'];
        } else {
            $data['image'] = '';
        }
        $this->load->model('training/category');
        $data['categories'] = $this->model_training_category->getCategories();

        $this->load->model('tool/image');

        $data['placeholder'] = $this->model_tool_image->resize('no_image.png', 100, 100);

        if (is_file(DIR_IMAGE . html_entity_decode($data['image'], ENT_QUOTES, 'UTF-8'))) {
            $data['thumb'] = $this->model_tool_image->resize(html_entity_decode($data['image'], ENT_QUOTES, 'UTF-8'), 100, 100);
        } else {
            $data['thumb'] = $data['placeholder'];
        }

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('training/video_form', $data));
    }

    protected function validateForm() {
        if (!$this->user->hasPermission('modify', 'training/video')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }
        foreach ($this->request->post['training_video_description'] as $language_id => $value) {
            if ((utf8_strlen(trim($value['title'])) < 1) || (utf8_strlen($value['title']) > 128)) {
                $this->error['title'][$language_id] = $this->language->get('error_title');
            }
        }

        if (!$this->request->post['training_category_id']) {
            $this->error['category'] = $this->language->get('error_category');
        }
        if (!$this->request->post['vimeo_id']) {
            $this->error['vimeo_id'] = $this->language->get('error_emtpy_vimeo');
        } 

        if (!$this->request->post['equip']) {
            $this->error['equip'] = "Eqipment Required! ";
        }
        if (!$this->request->post['duaration']) {
            $this->error['duaration'] = "Duaration Required! ";
        } 
//        elseif (!$this->validUrl('https://vimeo.com/' . $this->request->post['vimeo_id'])) {
//            $this->error['vimeo_id'] = $this->language->get('error_invalid_vimeo');
//        }
        if (!$this->request->post['direct_link']) {
            $this->error['direct_link'] = $this->language->get('error_direct_link');
        }

        if ($this->error && !isset($this->error['warning'])) {
            $this->error['warning'] = $this->language->get('error_warning');
        }

        return !$this->error;
    }

    protected function validateDelete() {
        if (!$this->user->hasPermission('modify', 'training/video')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }
        return !$this->error;
    }

    private function validUrl($url) {
        $response = file_get_contents('https://vimeo.com/api/oembed.json?url=' . $url);
        if (!json_decode($response)) {
            return false;
        } else {
            $this->request->post['vimeo_thumbnail'] = json_decode($response)->thumbnail_url;
            $this->request->post['duration'] = json_decode($response)->duration;
            return true;
        }
    }

}
