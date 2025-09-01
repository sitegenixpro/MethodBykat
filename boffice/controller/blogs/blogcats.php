<?php

class ControllerBlogsBlogcats extends Controller {

    private $error = array();

    public function index() {
        $this->load->language('blogs/blogcats');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('blogs/blogcats');

        $this->getList();
    }

    public function add() {
        $this->load->language('blogs/blogcats');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('blogs/blogcats');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
            $this->model_blogs_blogcats->addBlogcat($this->request->post);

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

            $this->response->redirect($this->url->link('blogs/blogcats', 'user_token=' . $this->session->data['user_token'] . $url));
        }

        $this->getForm();
    }

    public function edit() {
              
        $this->load->language('blogs/blogcats');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('blogs/blogcats');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
            $this->model_blogs_blogcats->editBlogcat($this->request->get['blogcat_id'], $this->request->post);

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

            $this->response->redirect($this->url->link('blogs/blogcats', 'user_token=' . $this->session->data['user_token'] . $url));
        }

        $this->getForm();
    }

    public function delete() {
        $this->load->language('blogs/blogcats');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('blogs/blogcats');

        if (isset($this->request->post['selected']) && $this->validateDelete()) {
            foreach ($this->request->post['selected'] as $blogcat_id) {
                $this->model_blogs_blogcats->deleteBlogcat($blogcat_id);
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

            $this->response->redirect($this->url->link('blogs/blogcats', 'user_token=' . $this->session->data['user_token'] . $url));
        }

        $this->getList();
    }

    protected function getList() {
        if (isset($this->request->get['sort'])) {
            $sort = $this->request->get['sort'];
        } else {
            $sort = 'bcd.title';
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
            'href' => $this->url->link('blogs/blogcats', 'user_token=' . $this->session->data['user_token'] . $url)
        );

        $data['add'] = $this->url->link('blogs/blogcats/add', 'user_token=' . $this->session->data['user_token'] . $url);
        $data['delete'] = $this->url->link('blogs/blogcats/delete', 'user_token=' . $this->session->data['user_token'] . $url);

        $data['blogcats'] = array();

        $filter_data = array(
            'sort' => $sort,
            'order' => $order,
            'start' => ($page - 1) * $this->config->get('config_limit_admin'),
            'limit' => $this->config->get('config_limit_admin')
        );

        $blogcat_total = $this->model_blogs_blogcats->getTotalBlogcats();

        $results = $this->model_blogs_blogcats->getBlogcats($filter_data);

        foreach ($results as $result) {
            $data['blogcats'][] = array(
                'blogcat_id' => $result['blogcat_id'],
                'title' => $result['title'],
                'status' => $result['status'],
                'sort_order' => $result['sort_order'],
                'edit' => $this->url->link('blogs/blogcats/edit', 'user_token=' . $this->session->data['user_token'] . '&blogcat_id=' . $result['blogcat_id'] . $url)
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

        $data['sort_title'] = $this->url->link('blogs/blogcats', 'user_token=' . $this->session->data['user_token'] . '&sort=bcd.title' . $url);
        $data['sort_sort_order'] = $this->url->link('blogs/blogcats', 'user_token=' . $this->session->data['user_token'] . '&sort=bc.sort_order' . $url);

        $url = '';

        if (isset($this->request->get['sort'])) {
            $url .= '&sort=' . $this->request->get['sort'];
        }

        if (isset($this->request->get['order'])) {
            $url .= '&order=' . $this->request->get['order'];
        }

         $pagination = new Pagination();
        $pagination->total = $blogcat_total;
        $pagination->page = $page;
        $pagination->limit = $this->config->get('config_limit_admin');
        $pagination->url = $this->url->link('blogs/blogcats', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

        $data['pagination'] = $pagination->render();

        $data['results'] = sprintf($this->language->get('text_pagination'), ($blogcat_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($blogcat_total - $this->config->get('config_limit_admin'))) ? $blogcat_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $blogcat_total, ceil($blogcat_total / $this->config->get('config_limit_admin')));


        $data['sort'] = $sort;
        $data['order'] = $order;

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('blogs/blogcats_list', $data));
    }

    protected function getForm() {

        $data['text_form'] = !isset($this->request->get['blogcat_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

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

        if (isset($this->request->post['blogcat_seo_url'])) {
            $data['blogcat_seo_url'] = $this->request->post['blogcat_seo_url'];
        } elseif (isset($this->request->get['blogcat_id'])) {
            $data['blogcat_seo_url'] = $this->model_blogs_blogcats->getBlogcatSeoUrls($this->request->get['blogcat_id']);
        } else {
            $data['blogcat_seo_url'] = array();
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
            'href' => $this->url->link('blogs/blogcats', 'user_token=' . $this->session->data['user_token'] . $url)
        );

        if (!isset($this->request->get['blogcat_id'])) {
            $data['action'] = $this->url->link('blogs/blogcats/add', 'user_token=' . $this->session->data['user_token'] . $url);
        } else {
            $data['action'] = $this->url->link('blogs/blogcats/edit', 'user_token=' . $this->session->data['user_token'] . '&blogcat_id=' . $this->request->get['blogcat_id'] . $url);
        }

        $data['cancel'] = $this->url->link('blogs/blogcats', 'user_token=' . $this->session->data['user_token'] . $url);

        if (isset($this->request->get['blogcat_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
            $blogcat_info = $this->model_blogs_blogcats->getBlogcat($this->request->get['blogcat_id']);
        }

        $data['user_token'] = $this->session->data['user_token'];

        $this->load->model('localisation/language');

        $data['languages'] = $this->model_localisation_language->getLanguages();
        
		$this->load->model('setting/store');

		$data['stores'] = array();
		
		$data['stores'][] = array(
			'store_id' => 0,
			'name'     => $this->language->get('text_default')
		);
		
		$stores = $this->model_setting_store->getStores();

		foreach ($stores as $store) {
			$data['stores'][] = array(
				'store_id' => $store['store_id'],
				'name'     => $store['name']
			);
		}


        if (isset($this->request->post['blogcat_description'])) {
            $data['blogcat_description'] = $this->request->post['blogcat_description'];
        } elseif (!empty($blogcat_info)) {
            $data['blogcat_description'] = $this->model_blogs_blogcats->getBlogcatDescriptions($this->request->get['blogcat_id']);
        } else {
            $data['blogcat_description'] = array();
        }


        if (isset($this->request->post['status'])) {
            $data['status'] = $this->request->post['status'];
        } elseif (!empty($blogcat_info)) {
            $data['status'] = $blogcat_info['status'];
        } else {
            $data['status'] = true;
        }

        if (isset($this->request->post['sort_order'])) {
            $data['sort_order'] = $this->request->post['sort_order'];
        } elseif (!empty($blogcat_info)) {
            $data['sort_order'] = $blogcat_info['sort_order'];
        } else {
            $data['sort_order'] = '';
        }
        if (isset($this->request->post['image'])) {
            $data['image'] = $this->request->post['image'];
        } elseif (!empty($blogcat_info)) {
            $data['image'] = $blogcat_info['image'];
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

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('blogs/blogcats_form', $data));
    }

    protected function validateForm() {
        if (!$this->user->hasPermission('modify', 'blogs/blogcats')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }
        foreach ($this->request->post['blogcat_description'] as $language_id => $value) {
            if (empty($this->request->post['blogcat_seo_url'][$this->config->get('config_store_id') ? $this->config->get('config_store_id') : 0][$language_id])) {

                $this->request->post['blogcat_seo_url'][$this->config->get('config_store_id') ? $this->config->get('config_store_id') : 0][$language_id] = generate_slug($value['title']);
            }
            if ((utf8_strlen(trim($value['title'])) < 1) || (utf8_strlen($value['title']) > 64)) {
                 
                $this->error['title'][$language_id] = $this->language->get('error_title');
            }

            if ((utf8_strlen(trim($value['meta_title'])) < 1) || (utf8_strlen($value['meta_title']) > 255)) {
                $this->error['meta_title'][$language_id] = $this->language->get('error_meta_title');
            }
        }
        if ($this->request->post['blogcat_seo_url']) {
            $this->load->model('design/seo_url');

            foreach ($this->request->post['blogcat_seo_url'] as $store_id => $language) {
                foreach ($language as $language_id => $keyword) {
                    if (!empty($keyword)) {
                        if (count(array_keys($language, $keyword)) > 1) {
                            $this->error['keyword'][$store_id][$language_id] = $this->language->get('error_unique');
                        }

                        $seo_urls = $this->model_design_seo_url->getSeoUrlsByKeyword($keyword);

                        foreach ($seo_urls as $seo_url) {
                            if (($seo_url['store_id'] == $store_id) && (!isset($this->request->get['blogcat_id']) || ($seo_url['query'] != 'blogcat_id=' . $this->request->get['blogcat_id']))) {
                                $this->error['keyword'][$store_id][$language_id] = $this->language->get('error_keyword');
                            }
                        }
                    }
                }
            }
        }

        if ($this->error && !isset($this->error['warning'])) {
            $this->error['warning'] = $this->language->get('error_warning');
        }

        return !$this->error;
    }

    protected function validateDelete() {
        if (!$this->user->hasPermission('modify', 'blogs/blogcats')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }
        return !$this->error;
    }

}
