<?php

class ControllerExtensionTotalRegionTaxes extends Controller {

    private $error = array();

    public function index() {
        $this->load->language('extension/total/region_taxes');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('extension/total/region_taxes');


        $this->getList();
    }

    public function add() {
        $this->load->language('extension/total/region_taxes');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('extension/total/region_taxes');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
            $this->model_extension_total_region_taxes->addTax($this->request->post);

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

            $this->response->redirect($this->url->link('extension/total/region_taxes', 'user_token=' . $this->session->data['user_token'] . $url));
        }

        $this->getForm();
    }

    public function edit() {
        $this->load->language('extension/total/region_taxes');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('extension/total/region_taxes');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
            $this->model_extension_total_region_taxes->editTax($this->request->get['tax_id'], $this->request->post);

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

            $this->response->redirect($this->url->link('extension/total/region_taxes', 'user_token=' . $this->session->data['user_token'] . $url));
        }

        $this->getForm();
    }

    public function delete() {
        $this->load->language('extension/total/region_taxes');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('extension/total/region_taxes');

        if (isset($this->request->post['selected']) && $this->validateDelete()) {
            foreach ($this->request->post['selected'] as $tax_id) {
                $this->model_extension_total_region_taxes->deleteTax($tax_id);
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

            $this->response->redirect($this->url->link('extension/total/region_taxes', 'user_token=' . $this->session->data['user_token'] . $url));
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
            'href' => $this->url->link('extension/total/region_taxes', 'user_token=' . $this->session->data['user_token'] . $url)
        );

        $data['add'] = $this->url->link('extension/total/region_taxes/add', 'user_token=' . $this->session->data['user_token'] . $url);
        $data['delete'] = $this->url->link('extension/total/region_taxes/delete', 'user_token=' . $this->session->data['user_token'] . $url);

        $data['taxes'] = array();

        $filter_data = array(
            'sort' => $sort,
            'order' => $order,
            'start' => ($page - 1) * $this->config->get('config_pagination'),
            'limit' => $this->config->get('config_pagination')
        );

        $tax_total = $this->model_extension_total_region_taxes->getTotalTaxes();

        $results = $this->model_extension_total_region_taxes->getTaxes($filter_data);
        foreach ($results as $result) {

            $data['taxes'][] = array(
                'tax_id' => $result['tax_id'],
                'country_name' => $result['name'],
                'rate' => $result['rate'],
                'edit' => $this->url->link('extension/total/region_taxes/edit', 'user_token=' . $this->session->data['user_token'] . '&tax_id=' . $result['tax_id'] . $url)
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

        $data['sort_title'] = $this->url->link('extension/total/region_taxes', 'user_token=' . $this->session->data['user_token'] . '&sort=fd.question' . $url);
        $data['sort_sort_order'] = $this->url->link('extension/total/region_taxes', 'user_token=' . $this->session->data['user_token'] . '&sort=i.sort_order' . $url);

        $url = '';

        if (isset($this->request->get['sort'])) {
            $url .= '&sort=' . $this->request->get['sort'];
        }

        if (isset($this->request->get['order'])) {
            $url .= '&order=' . $this->request->get['order'];
        }

        $data['pagination'] = $this->load->controller('common/pagination', array(
            'total' => $tax_total,
            'page' => $page,
            'limit' => $this->config->get('config_pagination'),
            'url' => $this->url->link('extension/total/region_taxes', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}')
        ));
        $data['action_save'] = $this->url->link('extension/total/region_taxes/save', 'user_token=' . $this->session->data['user_token'] . '&tax_id=' . $this->request->get['tax_id'] . $url);
        if (isset($this->request->post['total_region_taxes_status'])) {
            $data['total_region_taxes_status'] = $this->request->post['total_region_taxes_status'];
        } else {
            $data['total_region_taxes_status'] = $this->config->get('total_region_taxes_status');
        }

        if (isset($this->request->post['total_region_taxes_sort_order'])) {
            $data['total_region_taxes_sort_order'] = $this->request->post['total_region_taxes_sort_order'];
        } else {
            $data['total_region_taxes_sort_order'] = $this->config->get('total_region_taxes_sort_order');
        }
        $data['results'] = sprintf($this->language->get('text_pagination'), ($tax_total) ? (($page - 1) * $this->config->get('config_pagination')) + 1 : 0, ((($page - 1) * $this->config->get('config_pagination')) > ($tax_total - $this->config->get('config_pagination'))) ? $tax_total : ((($page - 1) * $this->config->get('config_pagination')) + $this->config->get('config_pagination')), $tax_total, ceil($tax_total / $this->config->get('config_pagination')));

        $data['sort'] = $sort;
        $data['order'] = $order;

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/total/region_taxes_list', $data));
    }

    protected function getForm() {
        $this->document->addScript('/themes/admin/javascript/ckeditor/ckeditor.js');
        $this->document->addScript('/themes/admin/javascript/ckeditor/adapters/jquery.js');

        $data['text_form'] = !isset($this->request->get['tax_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

        if (isset($this->error['warning'])) {
            $data['error_warning'] = $this->error['warning'];
        } else {
            $data['error_warning'] = '';
        }
        if (isset($this->error['rate'])) {
            $data['error_rate'] = $this->error['rate'];
        } else {
            $data['error_rate'] = '';
        }
        if (isset($this->error['country'])) {
            $data['error_country'] = $this->error['country'];
        } else {
            $data['error_country'] = '';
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
            'href' => $this->url->link('extension/total/region_taxes', 'user_token=' . $this->session->data['user_token'] . $url)
        );

        if (!isset($this->request->get['tax_id'])) {
            $data['action'] = $this->url->link('extension/total/region_taxes/add', 'user_token=' . $this->session->data['user_token'] . $url);
        } else {
            $data['action'] = $this->url->link('extension/total/region_taxes/edit', 'user_token=' . $this->session->data['user_token'] . '&tax_id=' . $this->request->get['tax_id'] . $url);
        }

        $data['cancel'] = $this->url->link('extension/total/region_taxes', 'user_token=' . $this->session->data['user_token'] . $url);

        if (isset($this->request->get['tax_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
            $tax_info = $this->model_extension_total_region_taxes->getTax($this->request->get['tax_id']);
        }

        $data['user_token'] = $this->session->data['user_token'];

        if (isset($this->request->post['country_id'])) {
            $data['country_id'] = $this->request->post['country_id'];
        } elseif (!empty($tax_info)) {
            $data['country_id'] = $tax_info['country_id'];
        } else {
            $data['country_id'] = '';
        }

        if (isset($this->request->post['rate'])) {
            $data['rate'] = $this->request->post['rate'];
        } elseif (!empty($tax_info)) {
            $data['rate'] = $tax_info['rate'];
        } else {
            $data['rate'] = '';
        }
        $data['countries'] = $this->model_extension_total_region_taxes->getCountries();

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/total/region_taxes_form', $data));
    }

    public function save() {
        $this->load->language('extension/total/region_taxes');
        $this->load->model('setting/setting');
        if (($this->request->server['REQUEST_METHOD'] == 'POST')) {
            $this->model_setting_setting->editSetting('total_region_taxes', $this->request->post);

            $this->session->data['success'] = $this->language->get('text_success');

            $this->response->redirect($this->url->link('extension/total/region_taxes', 'user_token=' . $this->session->data['user_token'] . '&type=total'));
        }
    }

    protected function validateForm() {
        if (!$this->user->hasPermission('modify', 'extension/total/region_taxes')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }

        if (empty($this->request->post['rate'])) {
            $this->error['rate'] = "Please add tax percentage.";
        } elseif ($this->request->post['rate'] < 0 || (int) $this->request->post['rate'] > 100 || !is_numeric($this->request->post['rate'])) {
            $this->error['rate'] = "Invalid Tax Percentage.";
        }
//        print_r($this->request->post['country_id']);exit;
        if ($this->request->post['country_id']) {
            $query = $this->db->query("select * from region_taxes where country_id='" . (int) $this->request->post['country_id'] . "'");


            if (($query->row['country_id'] == $this->request->post['country_id']) && (!isset($this->request->get['tax_id']) || ($query->row['tax_id'] != $this->request->get['tax_id']))) {
                $this->error['country'] = "Tax to this country is already applied.";
            }
        }else{
             $this->error['country'] = "Please select country.";
        }

        if ($this->error && !isset($this->error['warning'])) {
            $this->error['warning'] = $this->language->get('error_warning');
        }

        return !$this->error;
    }

    protected function validateDelete() {
        if (!$this->user->hasPermission('modify', 'extension/total/region_taxes')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }
        return !$this->error;
    }

}
