<?php

class ControllerCmsFaq extends Controller {

    private $error = array();

    public function index() {
        $this->load->language('cms/faq');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('cms/faq');
        $this->load->model('tool/image');

        $this->getList();
    }

    public function add() {
        $this->load->language('cms/faq');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('cms/faq');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
            $this->model_cms_faq->addFaq($this->request->post);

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

            $this->response->redirect($this->url->link('cms/faq', 'user_token=' . $this->session->data['user_token'] . $url));
        }

        $this->getForm();
    }

    public function edit() {
        $this->load->language('cms/faq');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('cms/faq');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
            $this->model_cms_faq->editFaq($this->request->get['faq_id'], $this->request->post);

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

            $this->response->redirect($this->url->link('cms/faq', 'user_token=' . $this->session->data['user_token'] . $url));
        }

        $this->getForm();
    }

    public function delete() {
        $this->load->language('cms/faq');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('cms/faq');

        if (isset($this->request->post['selected']) && $this->validateDelete()) {
            foreach ($this->request->post['selected'] as $faq_id) {
                $this->model_cms_faq->deleteFaq($faq_id);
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

            $this->response->redirect($this->url->link('cms/faq', 'user_token=' . $this->session->data['user_token'] . $url));
        }

        $this->getList();
    }

    protected function getList() {
        if (isset($this->request->get['sort'])) {
            $sort = $this->request->get['sort'];
        } else {
            $sort = 'fd.question';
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
            'href' => $this->url->link('cms/faq', 'user_token=' . $this->session->data['user_token'] . $url)
        );

        $data['add'] = $this->url->link('cms/faq/add', 'user_token=' . $this->session->data['user_token'] . $url);
        $data['delete'] = $this->url->link('cms/faq/delete', 'user_token=' . $this->session->data['user_token'] . $url);

        $data['faqs'] = array();

        $filter_data = array(
            'sort' => $sort,
            'order' => $order,
            'start' => ($page - 1) * $this->config->get('config_pagination'),
            'limit' => $this->config->get('config_pagination')
        );

        $faq_total = $this->model_cms_faq->getTotalFaqs();

        $results = $this->model_cms_faq->getFaqs($filter_data);
        foreach ($results as $result) {
            if(is_file(DIR_IMAGE.$result['image'])){
                $thumb= $this->model_tool_image->resize($result['image'],100,100);
            }else{
                $thumb= $this->model_tool_image->resize('no_image',100,100);
            }
            $data['faqs'][] = array(
                'faq_id' => $result['faq_id'],
                'question' => $result['question'],
                'answer' => implode(' ', array_slice(explode(' ', $result['answer']), 0, 20))."...\n",
                'thumb' => $thumb,
                'current_episode' => $result['current_episode'],
                'total_episodes' => $result['total_episodes'],
                'url' => $result['url'],
                'sort_order' => $result['sort_order'],
                'status' => $result['status'],
                'edit' => $this->url->link('cms/faq/edit', 'user_token=' . $this->session->data['user_token'] . '&faq_id=' . $result['faq_id'] . $url)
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

        $data['sort_title'] = $this->url->link('cms/faq', 'user_token=' . $this->session->data['user_token'] . '&sort=fd.question' . $url);
        $data['sort_sort_order'] = $this->url->link('cms/faq', 'user_token=' . $this->session->data['user_token'] . '&sort=i.sort_order' . $url);

        $url = '';

        if (isset($this->request->get['sort'])) {
            $url .= '&sort=' . $this->request->get['sort'];
        }

        if (isset($this->request->get['order'])) {
            $url .= '&order=' . $this->request->get['order'];
        }

        $data['pagination'] = $this->load->controller('common/pagination', array(
            'total' => $faq_total,
            'page' => $page,
            'limit' => $this->config->get('config_pagination'),
            'url' => $this->url->link('cms/faq', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}')
        ));

        $data['results'] = sprintf($this->language->get('text_pagination'), ($faq_total) ? (($page - 1) * $this->config->get('config_pagination')) + 1 : 0, ((($page - 1) * $this->config->get('config_pagination')) > ($faq_total - $this->config->get('config_pagination'))) ? $faq_total : ((($page - 1) * $this->config->get('config_pagination')) + $this->config->get('config_pagination')), $faq_total, ceil($faq_total / $this->config->get('config_pagination')));

        $data['sort'] = $sort;
        $data['order'] = $order;

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('cms/faq_list', $data));
    }

    protected function getForm() {
        $this->document->addScript('/themes/admin/javascript/ckeditor/ckeditor.js');
        $this->document->addScript('/themes/admin/javascript/ckeditor/adapters/jquery.js');

        $data['text_form'] = !isset($this->request->get['faq_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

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
            'href' => $this->url->link('cms/faq', 'user_token=' . $this->session->data['user_token'] . $url)
        );

        if (!isset($this->request->get['faq_id'])) {
            $data['action'] = $this->url->link('cms/faq/add', 'user_token=' . $this->session->data['user_token'] . $url);
        } else {
            $data['action'] = $this->url->link('cms/faq/edit', 'user_token=' . $this->session->data['user_token'] . '&faq_id=' . $this->request->get['faq_id'] . $url);
        }

        $data['cancel'] = $this->url->link('cms/faq', 'user_token=' . $this->session->data['user_token'] . $url);

        if (isset($this->request->get['faq_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
            $faq_info = $this->model_cms_faq->getFaq($this->request->get['faq_id']);
        }

        $data['user_token'] = $this->session->data['user_token'];

        $this->load->model('localisation/language');

        $data['languages'] = $this->model_localisation_language->getLanguages();

        if (isset($this->request->post['faq_description'])) {
            $data['faq_description'] = $this->request->post['faq_description'];
        } elseif (!empty($faq_info)) {
            $data['faq_description'] = $this->model_cms_faq->getFaqDescriptions($this->request->get['faq_id']);
        } else {
            $data['faq_description'] = array();
        }

        if (isset($this->request->post['bottom'])) {
            $data['bottom'] = $this->request->post['bottom'];
        } elseif (!empty($faq_info)) {
            $data['bottom'] = $faq_info['bottom'];
        } else {
            $data['bottom'] = 0;
        }

        if (isset($this->request->post['status'])) {
            $data['status'] = $this->request->post['status'];
        } elseif (!empty($faq_info)) {
            $data['status'] = $faq_info['status'];
        } else {
            $data['status'] = true;
        }

        if (isset($this->request->post['sort_order'])) {
            $data['sort_order'] = $this->request->post['sort_order'];
        } elseif (!empty($faq_info)) {
            $data['sort_order'] = $faq_info['sort_order'];
        } else {
            $data['sort_order'] = '';
        }
        if (isset($this->request->post['total_episodes'])) {
            $data['total_episodes'] = $this->request->post['total_episodes'];
        } elseif (!empty($faq_info)) {
            $data['total_episodes'] = $faq_info['total_episodes'];
        } else {
            $data['total_episodes'] = '';
        }
       
        if (isset($this->request->post['current_episode'])) {
            $data['current_episode'] = $this->request->post['current_episode'];
        } elseif (!empty($faq_info)) {
            $data['current_episode'] = $faq_info['current_episode'];
        } else {
            $data['current_episode'] = '';
        }
        if (isset($this->request->post['iframe'])) {
            $data['iframe'] = $this->request->post['iframe'];
        } elseif (!empty($faq_info)) {
            $data['iframe'] = $faq_info['iframe'];
        } else {
            $data['iframe'] = '';
        }
        if (isset($this->request->post['url'])) {
            $data['url'] = $this->request->post['url'];
        } elseif (!empty($faq_info)) {
            $data['url'] = $faq_info['url'];
        } else {
            $data['url'] = '';
        }
        if (isset($this->request->post['all_episodes_url'])) {
            $data['all_episodes_url'] = $this->request->post['all_episodes_url'];
        } elseif (!empty($faq_info)) {
            $data['all_episodes_url'] = $faq_info['all_episodes_url'];
        } else {
            $data['all_episodes_url'] = '';
        }
       
        if (isset($this->request->post['banner_image'])) {
            $data['banner_image'] = $this->request->post['banner_image'];
        } elseif (!empty($faq_info)) {
            $data['banner_image'] = $faq_info['banner_image'];
        } else {
            $data['banner_image'] = '';
        }

        if (isset($this->request->post['image'])) {
            $data['image'] = $this->request->post['image'];
        } elseif (!empty($faq_info)) {
            $data['image'] = $faq_info['image'];
        } else {
            $data['image'] = '';
        }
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

        $this->response->setOutput($this->load->view('cms/faq_form', $data));
    }

    protected function validateForm() {
        if (!$this->user->hasPermission('modify', 'cms/faq')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }
      
        foreach ($this->request->post['faq_description'] as $language_id => $value) {
            
            if ((utf8_strlen(trim($value['question'])) < 1) || (utf8_strlen($value['question']) > 64)) {
                $this->error['title'][$language_id] = $this->language->get('error_title');
            }

            if ((utf8_strlen(trim($value['answer'])) < 6)) {
                $this->error['description'][$language_id] = $this->language->get('error_description');
            }

        }

        if ($this->error && !isset($this->error['warning'])) {
            $this->error['warning'] = $this->language->get('error_warning');
        }

        return !$this->error;
    }

    protected function validateDelete() {
        if (!$this->user->hasPermission('modify', 'cms/faq')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }
        return !$this->error;
    }

}
