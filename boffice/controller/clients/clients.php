<?php

class ControllerClientsClients extends Controller {

    private $error = array();

    public function index() {
        $this->load->language('clients/clients');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('clients/clients');

        $this->getList();
    }

    public function add() {
        $this->load->language('clients/clients');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('clients/clients');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
            $this->model_clients_clients->addClient($this->request->post); 
            $this->session->data['success'] = $this->language->get('text_success'); 
            $url = ''; 
            if (isset($this->request->get['filter_status'])) {
                $url .= '&filter_status=' . $this->request->get['filter_status'];
            } 
            if (isset($this->request->get['filter_date_added'])) {
                $url .= '&filter_date_added=' . $this->request->get['filter_date_added'];
            } 
            if (isset($this->request->get['sort'])) {
                $url .= '&sort=' . $this->request->get['sort'];
            } 
            if (isset($this->request->get['order'])) {
                $url .= '&order=' . $this->request->get['order'];
            } 
            if (isset($this->request->get['page'])) {
                $url .= '&page=' . $this->request->get['page'];
            } 
            $this->response->redirect($this->url->link('clients/clients', 'user_token=' . $this->session->data['user_token'] . $url, true));
        }

        $this->getForm();
    }

    public function edit() {
        $this->load->language('clients/clients'); 
        $this->document->setTitle($this->language->get('heading_title')); 
        $this->load->model('clients/clients'); 
        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
            $this->model_clients_clients->editClient($this->request->get['id'], $this->request->post); 
            $this->session->data['success'] = $this->language->get('text_success'); 
            $url = ''; 
            if (isset($this->request->get['filter_status'])) {
                $url .= '&filter_status=' . $this->request->get['filter_status'];
            } 
            if (isset($this->request->get['filter_date_added'])) {
                $url .= '&filter_date_added=' . $this->request->get['filter_date_added'];
            } 
            if (isset($this->request->get['sort'])) {
                $url .= '&sort=' . $this->request->get['sort'];
            } 
            if (isset($this->request->get['order'])) {
                $url .= '&order=' . $this->request->get['order'];
            } 
            if (isset($this->request->get['page'])) {
                $url .= '&page=' . $this->request->get['page'];
            } 
            $this->response->redirect($this->url->link('clients/clients', 'user_token=' . $this->session->data['user_token'] . $url, true));
        } 
        $this->getForm();
    }

    public function delete() {
        $this->load->language('clients/clients'); 
        $this->document->setTitle($this->language->get('heading_title')); 
        $this->load->model('clients/clients'); 
        if (isset($this->request->post['selected']) && $this->validateDelete()) {
            foreach ($this->request->post['selected'] as $id) {
                $this->model_clients_clients->deleteClient($id);
            } 
            $this->session->data['success'] = $this->language->get('text_success'); 
            $url = ''; 
            if (isset($this->request->get['filter_status'])) {
                $url .= '&filter_status=' . $this->request->get['filter_status'];
            } 
            if (isset($this->request->get['filter_date_added'])) {
                $url .= '&filter_date_added=' . $this->request->get['filter_date_added'];
            } 
            if (isset($this->request->get['sort'])) {
                $url .= '&sort=' . $this->request->get['sort'];
            } 
            if (isset($this->request->get['order'])) {
                $url .= '&order=' . $this->request->get['order'];
            } 
            if (isset($this->request->get['page'])) {
                $url .= '&page=' . $this->request->get['page'];
            } 
            $this->response->redirect($this->url->link('clients/clients', 'user_token=' . $this->session->data['user_token'] . $url, true));
        } 
        $this->getList();
    }

    protected function getList() {
        if (isset($this->request->get['filter_status'])) {
            $filter_status = $this->request->get['filter_status'];
        } else {
            $filter_status = '';
        } 
        if (isset($this->request->get['filter_date_added'])) {
            $filter_date_added = $this->request->get['filter_date_added'];
        } else {
            $filter_date_added = '';
        } 
        if (isset($this->request->get['order'])) {
            $order = $this->request->get['order'];
        } else {
            $order = 'DESC';
        } 
        if (isset($this->request->get['sort'])) {
            $sort = $this->request->get['sort'];
        } else {
            $sort = 'r.date_added';
        }

        if (isset($this->request->get['page'])) {
            $page = $this->request->get['page'];
        } else {
            $page = 1;
        }

        $url = ''; 

        if (isset($this->request->get['filter_status'])) {
            $url .= '&filter_status=' . $this->request->get['filter_status'];
        }

        if (isset($this->request->get['filter_date_added'])) {
            $url .= '&filter_date_added=' . $this->request->get['filter_date_added'];
        }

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
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
        );

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('clients/clients', 'user_token=' . $this->session->data['user_token'] . $url, true)
        );

        $data['add'] = $this->url->link('clients/clients/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
        $data['delete'] = $this->url->link('clients/clients/delete', 'user_token=' . $this->session->data['user_token'] . $url, true);

        $data['clients'] = array();

        $filter_data = array(
            'filter_status' => $filter_status,
            'filter_date_added' => $filter_date_added,
            'sort' => $sort,
            'order' => $order,
            'start' => ($page - 1) * $this->config->get('config_limit_admin'),
            'limit' => $this->config->get('config_limit_admin')
        );

        $careers_total = $this->model_clients_clients->getTotalClients($filter_data);

        $results = $this->model_clients_clients->getClients($filter_data);

        foreach ($results as $result) {
            $data['clients'][] = array(
                'id' => $result['id'],
                'title' => $result['title'],
                'status' => ($result['status']) ? $this->language->get('text_enabled') : $this->language->get('text_disabled'),
                'edit' => $this->url->link('clients/clients/edit', 'user_token=' . $this->session->data['user_token'] . '&id=' . $result['id'] . $url, true)
            );
        }

        $data['user_token'] = $this->session->data['user_token'];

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

        if (isset($this->request->get['filter_status'])) {
            $url .= '&filter_status=' . $this->request->get['filter_status'];
        }

        if (isset($this->request->get['filter_date_added'])) {
            $url .= '&filter_date_added=' . $this->request->get['filter_date_added'];
        }

        if ($order == 'ASC') {
            $url .= '&order=DESC';
        } else {
            $url .= '&order=ASC';
        }

        if (isset($this->request->get['page'])) {
            $url .= '&page=' . $this->request->get['page'];
        }

        $data['sort_status'] = $this->url->link('clients/clients', 'user_token=' . $this->session->data['user_token'] . '&sort=r.status' . $url, true);
        $data['sort_date_added'] = $this->url->link('clients/clients', 'user_token=' . $this->session->data['user_token'] . '&sort=r.date_added' . $url, true);

        $url = '';



        if (isset($this->request->get['filter_status'])) {
            $url .= '&filter_status=' . $this->request->get['filter_status'];
        }

        if (isset($this->request->get['filter_date_added'])) {
            $url .= '&filter_date_added=' . $this->request->get['filter_date_added'];
        }

        if (isset($this->request->get['sort'])) {
            $url .= '&sort=' . $this->request->get['sort'];
        }

        if (isset($this->request->get['order'])) {
            $url .= '&order=' . $this->request->get['order'];
        }

        $pagination = new Pagination();
        $pagination->total = $careers_total;
        $pagination->page = $page;
        $pagination->limit = $this->config->get('config_limit_admin');
        $pagination->url = $this->url->link('clients/clients', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

        $data['pagination'] = $pagination->render();

        $data['results'] = sprintf($this->language->get('text_pagination'), ($careers_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($careers_total - $this->config->get('config_limit_admin'))) ? $careers_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $careers_total, ceil($careers_total / $this->config->get('config_limit_admin')));
        $data['filter_status'] = $filter_status;
        $data['filter_date_added'] = $filter_date_added;

        $data['sort'] = $sort;
        $data['order'] = $order;

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('clients/clients_list', $data));
    }

    protected function getForm() {
        $data['text_form'] = !isset($this->request->get['id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

        if (isset($this->error['warning'])) {
            $data['error_warning'] = $this->error['warning'];
        } else {
            $data['error_warning'] = '';
        }
        if (isset($this->error['keyword'])) {
            $data['error_keyword'] = $this->error['keyword'];
        } else {
            $data['error_keyword'] = '';
        }
        
        if (isset($this->error['title'])) {
            $data['error_title'] = $this->error['title'];
        } else {
            $data['error_title'] = '';
        }
        
        if (isset($this->error['banner'])) {
            $data['error_banner'] = $this->error['banner'];
        } else {
            $data['error_banner'] = '';
        }
        
        
  
        if (isset($this->error['title'])) {
            $data['error_title'] = $this->error['title'];
        } else {
            $data['error_title'] = '';
        }
  

        $url = '';

        if (isset($this->request->get['filter_status'])) {
            $url .= '&filter_status=' . $this->request->get['filter_status'];
        }

        if (isset($this->request->get['filter_date_added'])) {
            $url .= '&filter_date_added=' . $this->request->get['filter_date_added'];
        }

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
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
        );

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('clients/clients', 'user_token=' . $this->session->data['user_token'] . $url, true)
        );

        if (!isset($this->request->get['id'])) {
            $data['action'] = $this->url->link('clients/clients/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
        } else {
            $data['action'] = $this->url->link('clients/clients/edit', 'user_token=' . $this->session->data['user_token'] . '&id=' . $this->request->get['id'] . $url, true);
        }

        $data['cancel'] = $this->url->link('clients/clients', 'user_token=' . $this->session->data['user_token'] . $url, true);

        if (isset($this->request->get['id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
            $Client_info = $this->model_clients_clients->getClient($this->request->get['id']);
        }
 
        $data['user_token'] = $this->session->data['user_token'];

        if (isset($this->request->post['title'])) {
            $data['title'] = $this->request->post['title'];
        } elseif (!empty($Client_info)) {
            $data['title'] = $Client_info['title'];
        } else {
            $data['title'] = '';
        }

        if (isset($this->request->post['url'])) {
            $data['url'] = $this->request->post['url'];
        } elseif (!empty($Client_info)) {
            $data['url'] = $Client_info['url'];
        } else {
            $data['url'] = '';
        }
        
     
        if (isset($this->request->post['banner'])) {
            $data['banner'] = $this->request->post['banner'];
        } elseif (!empty($Client_info)) {
            $data['banner'] = $Client_info['banner'];
        } else {
            $data['banner'] = '';
        }

        $this->load->model('tool/image');
        if (isset($this->request->post['banner']) && is_file(DIR_IMAGE . $this->request->post['banner'])) {
            $data['thumb'] = $this->model_tool_image->resize($this->request->post['banner'], 100, 100);
        } elseif (!empty($Client_info) && is_file(DIR_IMAGE . $Client_info['banner'])) {
            $data['thumb'] = $this->model_tool_image->resize($Client_info['banner'], 100, 100);
        } else {
            $data['thumb'] = $this->model_tool_image->resize('no_image.png', 100, 100);
        }
        $data['placeholder'] = $this->model_tool_image->resize('no_image.png', 100, 100);


     
 

        if (isset($this->request->post['status'])) {
            $data['status'] = $this->request->post['status'];
        } elseif (!empty($Client_info)) {
            $data['status'] = $Client_info['status'];
        } else {
            $data['status'] = '';
        }

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('clients/clients_form', $data));
    }

    protected function validateForm() {
        if (!$this->user->hasPermission('modify', 'clients/clients')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }

        if ((utf8_strlen(trim($this->request->post['title'])) < 1) || (utf8_strlen($this->request->post['title']) > 64)) {
            $this->error['title'] = 'Title must be greater then 2 charachter and less then 40';
        }
        
        
 

        if ((utf8_strlen(trim($this->request->post['banner'])) < 1)) {
            $this->error['banner'] = 'Please Upload Image';
        }
         
        return !$this->error;
    }

    protected function validateDelete() {
        if (!$this->user->hasPermission('modify', 'clients/clients')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }

        return !$this->error;
    }

}
