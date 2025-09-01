<?php

class ControllerNutritionNutrition extends Controller {

    private $error = array();

    public function index() {
        $this->load->language('nutrition/nutrition');

        $this->document->setTitle($this->language->get('heading_title'));

        // die('load model');
        $this->load->model('nutrition/nutrition');

        $this->getList();
    }

    public function add() {
        $this->load->language('nutrition/nutrition');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('nutrition/nutrition');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
            $this->model_nutrition_nutrition->addNutrition($this->request->post);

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

            $this->response->redirect($this->url->link('nutrition/nutrition', 'user_token=' . $this->session->data['user_token'] . $url));
        }

        $this->getForm();
    }

    public function edit() {
        $this->load->language('nutrition/nutrition');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('nutrition/nutrition');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
            $this->model_nutrition_nutrition->editnutrition($this->request->get['nutrition_id'], $this->request->post);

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

            $this->response->redirect($this->url->link('nutrition/nutrition', 'user_token=' . $this->session->data['user_token'] . $url));
        }

        $this->getForm();
    }

    public function delete() {
        $this->load->language('nutrition/nutrition');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('nutrition/nutrition');

        if (isset($this->request->post['selected']) && $this->validateDelete()) {
            foreach ($this->request->post['selected'] as $nutrition_id) {
                $this->model_nutrition_nutrition->deleteNutrition($nutrition_id);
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

            $this->response->redirect($this->url->link('nutrition/nutrition', 'user_token=' . $this->session->data['user_token'] . $url));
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
            'href' => $this->url->link('nutrition/nutrition', 'user_token=' . $this->session->data['user_token'] . $url)
        );

        $data['add'] = $this->url->link('nutrition/nutrition/add', 'user_token=' . $this->session->data['user_token'] . $url);
        $data['delete'] = $this->url->link('nutrition/nutrition/delete', 'user_token=' . $this->session->data['user_token'] . $url);

        $data['nutritions'] = array();

        $filter_data = array(
            'sort' => $sort,
            'order' => $order,
            'start' => ($page - 1) * $this->config->get('config_limit_admin'),
            'limit' => $this->config->get('config_limit_admin')
        );

        $nutrition_total = $this->model_nutrition_nutrition->getTotalNutrition();

        $results = $this->model_nutrition_nutrition->getNutritions($filter_data);
        // echo '<pre>';
        // print_r($results);
        // exit;
        $this->load->model('tool/image');
        foreach ($results as $result) {
            if (is_file(DIR_IMAGE . html_entity_decode($result['image'], ENT_QUOTES, 'UTF-8'))) {
                $image = $this->model_tool_image->resize(html_entity_decode($result['image'], ENT_QUOTES, 'UTF-8'), 50, 50);
            } else {
                $image = $this->model_tool_image->resize(html_entity_decode('no_image.png', ENT_QUOTES, 'UTF-8'), 50, 50);
            }
            $data['nutritions'][] = array(
                'nutrition_id' => $result['nutrition_id'],
                'title' => $result['title'],
                'image' => $image,
                'author' => $result['author'],
                'category' => $result['category'],
                'status' => $result['status'],
                'sort_order' => $result['sort_order'],
                'edit' => $this->url->link('nutrition/nutrition/edit', 'user_token=' . $this->session->data['user_token'] . '&nutrition_id=' . $result['nutrition_id'] . $url)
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

        $data['sort_title'] = $this->url->link('nutrition/nutrition', 'user_token=' . $this->session->data['user_token'] . '&sort=bd.title' . $url);
        $data['sort_sort_order'] = $this->url->link('nutrition/nutrition', 'user_token=' . $this->session->data['user_token'] . '&sort=b.sort_order' . $url);

        $url = '';

        if (isset($this->request->get['sort'])) {
            $url .= '&sort=' . $this->request->get['sort'];
        }

        if (isset($this->request->get['order'])) {
            $url .= '&order=' . $this->request->get['order'];
        }

        $pagination = new Pagination();
        $pagination->total = $nutrition_total;
        $pagination->page = $page;
        $pagination->limit = $this->config->get('config_limit_admin');
        $pagination->url = $this->url->link('nutrition/nutritions', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

        $data['pagination'] = $pagination->render();
        $data['results'] = sprintf($this->language->get('text_pagination'), ($nutrition_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($nutrition_total - $this->config->get('config_limit_admin'))) ? $nutrition_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $nutrition_total, ceil($nutrition_total / $this->config->get('config_limit_admin')));

        //$data['results'] = sprintf($this->language->get('text_pagination'), ($nutrition_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($nutrition_total - $this->config->get('config_limit_admin'))) ? $nutrition_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $nutrition_total, ceil($nutrition_total / $this->config->get('config_limit_admin')));

        $data['sort'] = $sort;
        $data['order'] = $order;

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('nutrition/nutrition_list', $data));
    }

    protected function getForm() {
        $data['text_form'] = !isset($this->request->get['nutrition_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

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

        if (isset($this->error['description'])) {
            $data['error_description'] = $this->error['description'];
        } else {
            $data['error_description'] = array();
        }

        if (isset($this->error['meta_title'])) {
            $data['error_meta_title'] = $this->error['meta_title'];
        } else {
            $data['error_meta_title'] = array();
        }
        if (isset($this->error['category'])) {
            $data['error_category'] = $this->error['category'];
        } else {
            $data['error_category'] = '';
        }

        if (isset($this->error['keyword'])) {
            $data['error_keyword'] = $this->error['keyword'];
        } else {
            $data['error_keyword'] = array();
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
            'href' => $this->url->link('nutrition/nutrition', 'user_token=' . $this->session->data['user_token'] . $url)
        );

        if (!isset($this->request->get['nutrition_id'])) {
            $data['action'] = $this->url->link('nutrition/nutrition/add', 'user_token=' . $this->session->data['user_token'] . $url);
        } else {
            $data['action'] = $this->url->link('nutrition/nutrition/edit', 'user_token=' . $this->session->data['user_token'] . '&nutrition_id=' . $this->request->get['nutrition_id'] . $url);
        }

        $data['cancel'] = $this->url->link('nutrition/nutrition', 'user_token=' . $this->session->data['user_token'] . $url);

        if (isset($this->request->get['nutrition_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
            $nutrition_info = $this->model_nutrition_nutrition->getNutrition($this->request->get['nutrition_id']);
        }

        $data['user_token'] = $this->session->data['user_token'];

        $this->load->model('localisation/language');

        $data['languages'] = $this->model_localisation_language->getLanguages();
        $this->load->model('setting/store');

        $data['stores'] = array();

        $data['stores'][] = array(
            'store_id' => 0,
            'name' => $this->language->get('text_default')
        );

        $stores = $this->model_setting_store->getStores();

        foreach ($stores as $store) {
            $data['stores'][] = array(
                'store_id' => $store['store_id'],
                'name' => $store['name']
            );
        }
        if (isset($this->request->post['nutrition_seo_url'])) {
            $data['nutrition_seo_url'] = $this->request->post['nutrition_seo_url'];
        } elseif (isset($this->request->get['nutrition_id'])) {
            $data['nutrition_seo_url'] = $this->model_nutrition_nutrition->getNutritionSeoUrls($this->request->get['nutrition_id']);
        } else {
            $data['nutrition_seo_url'] = array();
        }

        if (isset($this->request->post['nutrition_description'])) {
            $data['nutrition_description'] = $this->request->post['nutrition_description'];
        } elseif (!empty($nutrition_info)) {
            $data['nutrition_description'] = $this->model_nutrition_nutrition->getNutritionDescriptions($this->request->get['nutrition_id']);
        } else {
            $data['nutrition_description'] = array();
        }

//        if (isset($this->request->post['bottom'])) {
//            $data['bottom'] = $this->request->post['bottom'];
//        } elseif (!empty($nutrition_info)) {
//            $data['bottom'] = $nutrition_info['bottom'];
//        } else {
//            $data['bottom'] = 0;
//        }
        if (isset($this->request->post['date'])) {
            $data['date'] = $this->request->post['date'];
        } elseif (!empty($nutrition_info)) {
            $data['date'] = ($nutrition_info['date'] != '0000-00-00') ? $nutrition_info['date'] : date('Y-m-d');
        } else {
            $data['date'] = date('Y-m-d');
        }
        if (isset($this->request->post['status'])) {
            $data['status'] = $this->request->post['status'];
        } elseif (!empty($nutrition_info)) {
            $data['status'] = $nutrition_info['status'];
        } else {
            $data['status'] = true;
        }

        if (isset($this->request->post['sort_order'])) {
            $data['sort_order'] = $this->request->post['sort_order'];
        } elseif (!empty($nutrition_info)) {
            $data['sort_order'] = $nutrition_info['sort_order'];
        } else {
            $data['sort_order'] = '';
        }
        if (isset($this->request->post['author'])) {
            $data['author'] = $this->request->post['author'];
        } elseif (!empty($nutrition_info)) {
            $data['author'] = $nutrition_info['author'];
        } else {
            $data['author'] = '';
        }
          if (isset($this->request->post['repittation'])) {
            $data['repittation'] = $this->request->post['repittation'];
        } elseif (!empty($nutrition_info)) {
            $data['repittation'] = $nutrition_info['repittation'];
        } else {
            $data['repittation'] = '';
        }
        if (isset($this->request->post['nutritioncat_id'])) {
            $data['nutritioncat_id'] = $this->request->post['nutritioncat_id'];
        } elseif (!empty($nutrition_info)) {
            $data['nutritioncat_id'] = $nutrition_info['nutritioncat_id'];
        } else {
            $data['nutritioncat_id'] = '';
        }

        if (isset($this->request->post['banner_image'])) {
            $data['banner_image'] = $this->request->post['banner_image'];
        } elseif (!empty($nutrition_info)) {
            $data['banner_image'] = $nutrition_info['banner_image'];
        } else {
            $data['banner_image'] = '';
        }

        if (isset($this->request->post['image'])) {
            $data['image'] = $this->request->post['image'];
        } elseif (!empty($nutrition_info)) {
            $data['image'] = $nutrition_info['image'];
        } else {
            $data['image'] = '';
        }
        // $this->load->model('nutrition/nutrition');
        // $data['categories'] = $this->model_nutrition_nutrition->getNutritioncats();

        $this->load->model('tool/image');

        $data['placeholder'] = $this->model_tool_image->resize('no_image.png', 100, 100);

        if (is_file(DIR_IMAGE . html_entity_decode($data['image'], ENT_QUOTES, 'UTF-8'))) {
            $data['thumb'] = $this->model_tool_image->resize(html_entity_decode($data['image'], ENT_QUOTES, 'UTF-8'), 100, 100);
        } else {
            $data['thumb'] = $data['placeholder'];
        }

        if (is_file(DIR_IMAGE . html_entity_decode($data['banner_image'], ENT_QUOTES, 'UTF-8'))) {
            $data['banner_thumb'] = $this->model_tool_image->resize(html_entity_decode($data['banner_image'], ENT_QUOTES, 'UTF-8'), 100, 100);
        } else {
            $data['banner_thumb'] = $data['placeholder'];
        }

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('nutrition/nutrition_form', $data));
    }

    protected function validateForm() {
        if (!$this->user->hasPermission('modify', 'nutrition/nutrition')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }
        foreach ($this->request->post['nutrition_description'] as $language_id => $value) {
            // auto generate seo url
            if (empty($this->request->post['nutrition_seo_url'][$this->config->get('config_store_id') ? $this->config->get('config_store_id') : 0][$language_id])) {
                $this->request->post['nutrition_seo_url'][$this->config->get('config_store_id') ? $this->config->get('config_store_id') : 0][$language_id] = generate_slug($value['title']);
            }
            //
            if ((utf8_strlen(trim($value['title'])) < 1) || (utf8_strlen($value['title']) > 128)) {
                $this->error['title'][$language_id] = $this->language->get('error_title');
            }

            if ((utf8_strlen(trim($value['meta_title'])) < 1) || (utf8_strlen($value['meta_title']) > 255)) {
                $this->error['meta_title'][$language_id] = $this->language->get('error_meta_title');
            }
        }

        if ($this->request->post['nutrition_seo_url']) {
            $this->load->model('design/seo_url');

            foreach ($this->request->post['nutrition_seo_url'] as $store_id => $language) {
                foreach ($language as $language_id => $keyword) {
                    if (!empty($keyword)) {
                        if (count(array_keys($language, $keyword)) > 1) {
                            $this->error['keyword'][$store_id][$language_id] = $this->language->get('error_unique');
                        }

                        $seo_urls = $this->model_design_seo_url->getSeoUrlsByKeyword($keyword);

                        foreach ($seo_urls as $seo_url) {
                            if (($seo_url['store_id'] == $store_id) && (!isset($this->request->get['nutrition_id']) || ($seo_url['query'] != 'nutrition_id=' . $this->request->get['nutrition_id']))) {
                                $this->error['keyword'][$store_id][$language_id] = $this->language->get('error_keyword');
                            }
                        }
                    }
                }
            }
        }
        // if (!$this->request->post['nutritioncat_id']) {
        //     $this->error['category'] = $this->language->get('error_category');
        // }
        if ($this->error && !isset($this->error['warning'])) {
            $this->error['warning'] = $this->language->get('error_warning');
        }

        return !$this->error;
    }

    protected function validateDelete() {
        if (!$this->user->hasPermission('modify', 'nutrition/nutrition')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }
        return !$this->error;
    }

}
