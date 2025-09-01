<?php

class ControllerCmsMenu extends Controller {

    private $error = array();

    public function index() {

        $this->load->language('cms/menu');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('cms/menu');

        $this->getList();
    }

    public function add() {
        $this->load->language('cms/menu');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('cms/menu');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {


            $this->model_cms_menu->addMenu($this->request->post);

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

            $this->response->redirect($this->url->link('cms/menu', 'user_token=' . $this->session->data['user_token'] . $url));
        }

        $this->getForm();
    }

    public function edit() {
        $this->load->language('cms/menu');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('cms/menu');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
            $this->model_cms_menu->editMenu($this->request->get['menu_id'], $this->request->post);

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

            $this->response->redirect($this->url->link('cms/menu', 'user_token=' . $this->session->data['user_token'] . $url));
        }

        $this->getForm();
    }

    public function delete() {
        $this->load->language('cms/menu');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('cms/menu');

        if (isset($this->request->post['selected']) && $this->validateDelete()) {
            foreach ($this->request->post['selected'] as $menu_id) {
                $this->model_cms_menu->deleteMenu($menu_id);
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

            $this->response->redirect($this->url->link('cms/menu', 'user_token=' . $this->session->data['user_token'] . $url));
        }

        $this->getList();
    }

    protected function getList() {
        if (isset($this->request->get['sort'])) {
            $sort = $this->request->get['sort'];
        } else {
            $sort = 'md.title';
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
            'href' => $this->url->link('cms/menu', 'user_token=' . $this->session->data['user_token'] . $url)
        );

        $data['add'] = $this->url->link('cms/menu/add', 'user_token=' . $this->session->data['user_token'] . $url);
        $data['delete'] = $this->url->link('cms/menu/delete', 'user_token=' . $this->session->data['user_token'] . $url);

        $data['menus'] = array();

        $filter_data = array(
            'sort' => $sort,
            'order' => $order,
            'start' => ($page - 1) * $this->config->get('config_pagination'),
            'limit' => $this->config->get('config_pagination')
        );

        $menu_total = $this->model_cms_menu->getTotalMenus();

        $results = $this->model_cms_menu->getMenus($filter_data);

        foreach ($results as $result) {
            $position = $result['top'] == '1' ? 'Top, ' : '';
            $position .= $result['bottom'] == '1' ? 'Bottom' : '';
            $data['menus'][] = array(
                'menu_id' => $result['menu_id'],
                'title' => $result['title'],
                'position' => trim($position, ', '),
                'status' => $result['status'] == '1' ? $this->language->get('text_enabled') : $this->language->get('text_disabled'),
                'sort_order' => $result['sort_order'],
                'edit' => $this->url->link('cms/menu/edit', 'user_token=' . $this->session->data['user_token'] . '&menu_id=' . $result['menu_id'] . $url)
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

        $data['sort_title'] = $this->url->link('cms/menu', 'user_token=' . $this->session->data['user_token'] . '&sort=md.title' . $url);
        $data['sort_sort_order'] = $this->url->link('cms/menu', 'user_token=' . $this->session->data['user_token'] . '&sort=m.sort_order' . $url);

        $url = '';

        if (isset($this->request->get['sort'])) {
            $url .= '&sort=' . $this->request->get['sort'];
        }

        if (isset($this->request->get['order'])) {
            $url .= '&order=' . $this->request->get['order'];
        }

        $data['pagination'] = $this->load->controller('common/pagination', array(
            'total' => $menu_total,
            'page' => $page,
            'limit' => $this->config->get('config_pagination'),
            'url' => $this->url->link('cms/menu', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}')
        ));

        $data['results'] = sprintf($this->language->get('text_pagination'), ($menu_total) ? (($page - 1) * $this->config->get('config_pagination')) + 1 : 0, ((($page - 1) * $this->config->get('config_pagination')) > ($menu_total - $this->config->get('config_pagination'))) ? $menu_total : ((($page - 1) * $this->config->get('config_pagination')) + $this->config->get('config_pagination')), $menu_total, ceil($menu_total / $this->config->get('config_pagination')));

        $data['sort'] = $sort;
        $data['order'] = $order;

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('cms/menu_list', $data));
    }

    protected function getForm() {

        $data['text_form'] = !isset($this->request->get['menu_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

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

        if (isset($this->error['keyword'])) {
            $data['error_keyword'] = $this->error['keyword'];
        } else {
            $data['error_keyword'] = array();
        }
        if (isset($this->error['query'])) {
            $data['error_query'] = $this->error['query'];
        } else {
            $data['error_query'] = array();
        }

        if (isset($this->error['information_id'])) {
            $data['error_information_id'] = $this->error['information_id'];
        } else {
            $data['error_information_id'] = array();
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
            'href' => $this->url->link('cms/menu', 'user_token=' . $this->session->data['user_token'] . $url)
        );

        if (!isset($this->request->get['menu_id'])) {
            $data['action'] = $this->url->link('cms/menu/add', 'user_token=' . $this->session->data['user_token'] . $url);
        } else {
            $data['action'] = $this->url->link('cms/menu/edit', 'user_token=' . $this->session->data['user_token'] . '&menu_id=' . $this->request->get['menu_id'] . $url);
        }

        $data['cancel'] = $this->url->link('cms/menu', 'user_token=' . $this->session->data['user_token'] . $url);

        if (isset($this->request->get['menu_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
            $menu_info = $this->model_cms_menu->getMenu($this->request->get['menu_id']);
        }

        $data['user_token'] = $this->session->data['user_token'];

        $this->load->model('localisation/language');

        $data['languages'] = $this->model_localisation_language->getLanguages();

        if (isset($this->request->post['menu_description'])) {
            $data['menu_description'] = $this->request->post['menu_description'];
        } elseif (!empty($menu_info)) {
            $data['menu_description'] = $this->model_cms_menu->getMenuDescriptions($this->request->get['menu_id']);
        } else {
            $data['menu_description'] = array();
        }

        if (isset($this->request->post['bottom'])) {
            $data['bottom'] = $this->request->post['bottom'];
        } elseif (!empty($menu_info)) {
            $data['bottom'] = $menu_info['bottom'];
        } else {
            $data['bottom'] = 0;
        }
        if (isset($this->request->post['top'])) {
            $data['top'] = $this->request->post['top'];
        } elseif (!empty($menu_info)) {
            $data['top'] = $menu_info['top'];
        } else {
            $data['top'] = 0;
        }
        if (isset($this->request->post['bottom'])) {
            $data['bottom'] = $this->request->post['bottom'];
        } elseif (!empty($menu_info)) {
            $data['bottom'] = $menu_info['bottom'];
        } else {
            $data['bottom'] = 0;
        }
        if (isset($this->request->post['top'])) {
            $data['top'] = $this->request->post['top'];
        } elseif (!empty($menu_info)) {
            $data['top'] = $menu_info['top'];
        } else {
            $data['top'] = 0;
        }
        if (isset($this->request->post['member'])) {
            $data['member'] = $this->request->post['member'];
        } elseif (!empty($menu_info)) {
            $data['member'] = $menu_info['member'];
        } else {
            $data['member'] = 0;
        }
        if (isset($this->request->post['non_member'])) {
            $data['non_member'] = $this->request->post['non_member'];
        } elseif (!empty($menu_info)) {
            $data['non_member'] = $menu_info['non_member'];
        } else {
            $data['non_member'] = 0;
        }

        if (isset($this->request->post['status'])) {
            $data['status'] = $this->request->post['status'];
        } elseif (!empty($menu_info)) {
            $data['status'] = $menu_info['status'];
        } else {
            $data['status'] = true;
        }

        // Parent Menus
        $data['parent_menus'] = array();
        $parent_menus = $this->model_cms_menu->parentMenus();
        foreach ($parent_menus as $parent) {
            if (!$this->request->get['menu_id'] || $this->request->get['menu_id'] != $parent['menu_id']) {
                $data['parent_menus'][] = $parent;
            }
        }
        if (isset($this->request->post['parent_id'])) {
            $data['parent_id'] = $this->request->post['parent_id'];
        } elseif (!empty($menu_info)) {
            $data['parent_id'] = $menu_info['parent_id'];
        } else {
            $data['parent_id'] = 0;
        }

        if (isset($this->request->post['sort_order'])) {
            $data['sort_order'] = $this->request->post['sort_order'];
        } elseif (!empty($menu_info)) {
            $data['sort_order'] = $menu_info['sort_order'];
        } else {
            $data['sort_order'] = '';
        }

        if (isset($this->request->post['seo_url'])) {
            $data['seo_url'] = $this->request->post['seo_url'];
        } elseif (!empty($menu_info)) {
            $data['seo_url'] = $this->model_cms_menu->getMenuSeoUrls($this->request->get['menu_id']);
        } else {
            $data['seo_url'] = array();
        }

        $data['informations'] = $this->model_cms_menu->getInformations();
        if (isset($this->request->post['information_id'])) {
            $data['information_id'] = $this->request->post['information_id'];
        } elseif (!empty($menu_info) && $menu_info['menu_type'] == 'cms') {
            $data['information_id'] = $this->model_cms_menu->getInformationId($menu_info['menu_id']);
        } else {
            $data['information_id'] = 0;
        }

        if (isset($this->request->post['menu_type'])) {
            $data['menu_type'] = $this->request->post['menu_type'];
        } elseif (!empty($menu_info)) {
            $data['menu_type'] = $menu_info['menu_type'];
        } else {
            $data['menu_type'] = "custom";
        }

        $data['menu_types'] = array("cms" => "Information Page", "custom" => "Custom");

        $this->load->model('design/layout');

        $data['layouts'] = $this->model_design_layout->getLayouts();

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('cms/menu_form', $data));
    }

    protected function validateForm() {
        if (!$this->user->hasPermission('modify', 'cms/menu')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }

        foreach ($this->request->post['menu_description'] as $language_id => $value) {
            if ((utf8_strlen(trim($value['title'])) < 1) || (utf8_strlen($value['title']) > 64)) {
                $this->error['title'][$language_id] = $this->language->get('error_title');
            }
            if ((utf8_strlen(trim($value['meta_title'])) < 1) || (utf8_strlen($value['meta_title']) > 255)) {
                $this->error['meta_title'][$language_id] = $this->language->get('error_meta_title');
            }
        }

        if ($this->request->post['menu_type'] == 'cms' && empty($this->request->post['information_id'])) {

            $this->error['information_id'] = $this->language->get('error_information_id');
        } elseif ($this->request->post['menu_type'] == 'custom') {
            $this->request->post['information_id'] = '';
            $this->load->model('design/seo_url');
            $store_id = $this->config->get('config_store_id') ? $this->config->get('config_store_id') : 0;

            foreach ($this->request->post['seo_url'] as $language_id => $value) {
                if ($value['keyword']) {
                    if (preg_match('/[^a-zA-Z0-9_-#]|[\p{Cyrillic}]+/u', $value['keyword'])) {
                        $this->error['keyword'][$language_id] = $this->language->get('error_keyword');
                    }

                    $seo_urls = $this->model_design_seo_url->getSeoUrlsByKeyword($value['keyword']);

                    foreach ($seo_urls as $seo_url) {
                        if ($seo_url['store_id'] == $store_id && $seo_url['language_id'] == $language_id) {
                            if (!isset($this->request->get['menu_id']) || $seo_url['menu_id'] != $this->request->get['menu_id']) {
                                $this->error['keyword'][$language_id] = $this->language->get('error_keyword_exists');

                                break;
                            }
                        }
                    }
                } else {
                    $this->error['keyword'][$language_id] = $this->language->get('error_keyword');
                }

//                if ((utf8_strlen(trim($value['query'])) < 3) || (utf8_strlen($value['query']) > 255)) {
//                    $this->error['query'][$language_id] = $this->language->get('error_query');
//                } else {
//
//                    $seo_urls = $this->model_design_seo_url->getSeoUrlsByQuery($value['query']);
//
//                    foreach ($seo_urls as $seo_url) {
//
//                        // We need to make to check the query is not all ready been used.
//
//                        if ($seo_url['store_id'] == $store_id && $seo_url['language_id'] == $language_id) {
//                            if (!isset($this->request->get['menu_id']) || $seo_url['menu_id'] != $this->request->get['menu_id']) {
//                                $this->error['query'][$language_id] = $this->language->get('error_query_exists');
//
//                                break;
//                            }
//                        }
//                    }
//                }
            }
        }

        if ($this->error && !isset($this->error['warning'])) {
            $this->error['warning'] = $this->language->get('error_warning');
        }

        return !$this->error;
    }

    protected function validateDelete() {
        if (!$this->user->hasPermission('modify', 'cms/menu')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }

        return !$this->error;
    }

}
