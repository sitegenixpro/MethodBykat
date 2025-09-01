<?php

class ControllerExtensionPaymentPayfortFort extends Controller {

    private $error = array();

    public function index() {
        $this->language->load('extension/payment/payfort_fort');
        $this->document->setTitle($this->language->get('heading_title'));
        $this->load->model('setting/setting');
        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
             
            $this->model_setting_setting->editSetting('payment_payfort_fort', $this->request->post); 
            $sadad_post = $this->fixPostData($this->request->post, 'sadad');
            $this->model_setting_setting->editSetting('payment_payfort_fort_sadad', $sadad_post);
            $qpay_post = $this->fixPostData($this->request->post, 'qpay');
            $this->model_setting_setting->editSetting('payment_payfort_fort_qpay', $qpay_post);

            $this->session->data['success'] = $this->language->get('text_success');
            $this->response->redirect($this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=payment', true));
        }
        
          
            
        $url = new Url(HTTP_CATALOG, $this->config->get('config_secure') ? HTTPS_CATALOG : HTTP_CATALOG);
        $host_to_host_url = $url->link('extension/payment/payfort_fort/response', '', 'SSL');
        $data['host_to_host_url'] = $host_to_host_url;


        if (isset($this->error['warning'])) {
            $data['error_warning'] = $this->error['warning'];
        } else {
            $data['error_warning'] = '';
        }
        if (isset($this->error['payfort_fort_entry_merchant_identifier'])) {
            $data['error_payfort_fort_entry_merchant_identifier'] = $this->error['payfort_fort_entry_merchant_identifier'];
        } else {
            $data['error_payfort_fort_entry_merchant_identifier'] = '';
        }
        if (isset($this->error['payfort_fort_entry_access_code'])) {
            $data['error_payfort_fort_entry_access_code'] = $this->error['payfort_fort_entry_access_code'];
        } else {
            $data['error_payfort_fort_entry_access_code'] = '';
        }
        if (isset($this->error['payfort_fort_entry_request_sha_phrase'])) {
            $data['error_payfort_fort_entry_request_sha_phrase'] = $this->error['payfort_fort_entry_request_sha_phrase'];
        } else {
            $data['error_payfort_fort_entry_request_sha_phrase'] = '';
        }

        if (isset($this->error['payfort_fort_entry_response_sha_phrase'])) {
            $data['error_payfort_fort_entry_response_sha_phrase'] = $this->error['payfort_fort_entry_response_sha_phrase'];
        } else {
            $data['error_payfort_fort_entry_response_sha_phrase'] = '';
        }

        if (isset($this->error['payfort_fort_payment_method_required'])) {
            $data['payfort_fort_payment_method_required'] = $this->error['payfort_fort_payment_method_required'];
        } else {
            $data['payfort_fort_payment_method_required'] = '';
        }



        $data['breadcrumbs'] = array();

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
        );

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_extension'),
            'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=payment', true)
        );

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('extension/payment/payfort_fort', 'user_token=' . $this->session->data['user_token'], true)
        );

        $data['action'] = $this->url->link('extension/payment/payfort_fort', 'user_token=' . $this->session->data['user_token'], true);


        $data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=payment', true);

        if (isset($this->request->post['payment_payfort_fort_entry_merchant_identifier'])) {
            $data['payment_payfort_fort_entry_merchant_identifier'] = $this->request->post['payment_payfort_fort_entry_merchant_identifier'];
        } else {
            $data['payment_payfort_fort_entry_merchant_identifier'] = $this->config->get('payment_payfort_fort_entry_merchant_identifier');
        }

        if (isset($this->request->post['payment_payfort_fort_entry_access_code'])) {
            $data['payment_payfort_fort_entry_access_code'] = $this->request->post['payment_payfort_fort_entry_access_code'];
        } else {
            $data['payment_payfort_fort_entry_access_code'] = $this->config->get('payment_payfort_fort_entry_access_code');
        }

        if (isset($this->request->post['payment_payfort_fort_entry_command'])) {
            $data['payment_payfort_fort_entry_command'] = $this->request->post['payment_payfort_fort_entry_command'];
        } else {
            $data['payment_payfort_fort_entry_command'] = $this->config->get('payment_payfort_fort_entry_command');
        }

        if (isset($this->request->post['payment_payfort_fort_entry_sandbox_mode'])) {
            $data['payment_payfort_fort_entry_sandbox_mode'] = $this->request->post['payment_payfort_fort_entry_sandbox_mode'];
        } else {
            $data['payment_payfort_fort_entry_sandbox_mode'] = $this->config->get('payment_payfort_fort_entry_sandbox_mode');
        }

        if (isset($this->request->post['payment_payfort_fort_entry_request_sha_phrase'])) {
            $data['payment_payfort_fort_entry_request_sha_phrase'] = $this->request->post['payment_payfort_fort_entry_request_sha_phrase'];
        } else {
            $data['payment_payfort_fort_entry_request_sha_phrase'] = $this->config->get('payment_payfort_fort_entry_request_sha_phrase');
        }

        if (isset($this->request->post['payment_payfort_fort_entry_response_sha_phrase'])) {
            $data['payment_payfort_fort_entry_response_sha_phrase'] = $this->request->post['payment_payfort_fort_entry_response_sha_phrase'];
        } else {
            $data['payment_payfort_fort_entry_response_sha_phrase'] = $this->config->get('payment_payfort_fort_entry_response_sha_phrase');
        }

         
        if (isset($this->request->post['payment_payfort_fort_entry_hash_algorithm'])) {
            $data['payment_payfort_fort_entry_hash_algorithm'] = $this->request->post['payment_payfort_fort_entry_hash_algorithm'];
        } else {
            $data['payment_payfort_fort_entry_hash_algorithm'] = $this->config->get('payment_payfort_fort_entry_hash_algorithm');
        }

        if (isset($this->request->post['payment_payfort_fort_order_status_id'])) {
            $data['payment_payfort_fort_order_status_id'] = $this->request->post['payment_payfort_fort_order_status_id'];
        } else {
            $data['payment_payfort_fort_order_status_id'] = $this->config->get('payment_payfort_fort_order_status_id');
        }

        if (isset($this->request->post['payment_payfort_fort_entry_gateway_currency'])) {
            $data['payment_payfort_fort_entry_gateway_currency'] = $this->request->post['payment_payfort_fort_entry_gateway_currency'];
        } else {
            $data['payment_payfort_fort_entry_gateway_currency'] = $this->config->get('payment_payfort_fort_entry_gateway_currency');
        }

        if (isset($this->request->post['payment_payfort_fort_debug'])) {
            $data['payment_payfort_fort_debug'] = $this->request->post['payment_payfort_fort_debug'];
        } else {
            $data['payment_payfort_fort_debug'] = $this->config->get('payment_payfort_fort_debug');
        }

        if (isset($this->request->post['payment_payfort_fort_order_placement'])) {
            $data['payment_payfort_fort_order_placement'] = $this->request->post['payment_payfort_fort_order_placement'];
        } else {
            $data['payment_payfort_fort_order_placement'] = $this->config->get('payment_payfort_fort_order_placement');
        }

        $this->load->model('localisation/order_status');

        $data['order_statuses'] = $this->model_localisation_order_status->getOrderStatuses();

        if (isset($this->request->post['payment_payfort_fort_sadad'])) {
            $data['payment_payfort_fort_sadad'] = $this->request->post['payment_payfort_fort_sadad'];
        } else {
            $data['payment_payfort_fort_sadad'] = $this->config->get('payment_payfort_fort_sadad');
        }

        if (isset($this->request->post['payment_payfort_fort_naps'])) {
            $data['payment_payfort_fort_naps'] = $this->request->post['payment_payfort_fort_naps'];
        } else {
            $data['payment_payfort_fort_naps'] = $this->config->get('payment_payfort_fort_naps');
        }

        if (isset($this->request->post['payment_payfort_fort_credit_card'])) {
            $data['payment_payfort_fort_credit_card'] = $this->request->post['payment_payfort_fort_credit_card'];
        } else {
            $data['payment_payfort_fort_credit_card'] = $this->config->get('payment_payfort_fort_credit_card');
        }

        if (isset($this->request->post['payment_payfort_fort_cc_integration_type'])) {
            $data['payment_payfort_fort_cc_integration_type'] = $this->request->post['payment_payfort_fort_cc_integration_type'];
        } else {
            $data['payment_payfort_fort_cc_integration_type'] = $this->config->get('payment_payfort_fort_cc_integration_type');
        }

        if (isset($this->request->post['payment_payfort_fort_status'])) {
            $data['payment_payfort_fort_status'] = $this->request->post['payment_payfort_fort_status'];
        } else {
            $data['payment_payfort_fort_status'] = $this->config->get('payment_payfort_fort_status');
        }

        if (isset($this->request->post['payfort_fort_sort_order'])) {
            $data['payfort_fort_sort_order'] = $this->request->post['payfort_fort_sort_order'];
        } else {
            $data['payfort_fort_sort_order'] = $this->config->get('payfort_fort_sort_order');
        }

        if (isset($this->request->post['payment_payfort_fort_sadad_sort_order'])) {
            $data['payment_payfort_fort_sadad_sort_order'] = $this->request->post['payment_payfort_fort_sadad_sort_order'];
        } else {
            $data['payment_payfort_fort_sadad_sort_order'] = $this->config->get('payment_payfort_fort_sadad_sort_order');
        }

        if (isset($this->request->post['payment_payfort_fort_qpay_sort_order'])) {
            $data['payment_payfort_fort_qpay_sort_order'] = $this->request->post['payment_payfort_fort_qpay_sort_order'];
        } else {
            $data['payment_payfort_fort_qpay_sort_order'] = $this->config->get('payment_payfort_fort_qpay_sort_order');
        }
 
        $data['header'] = $this->load->controller('common/header');
        $data['footer'] = $this->load->controller('common/footer');
        $data['column_left'] = $this->load->controller('common/column_left');
         
        $this->response->setOutput($this->load->view('extension/payment/payfort_fort', $data));
    }

    protected function validate() {
        if (!$this->user->hasPermission('modify', 'extension/payment/payfort_fort')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }

        if (!$this->request->post['payment_payfort_fort_entry_merchant_identifier']) {
            $this->error['payfort_fort_entry_merchant_identifier'] = $this->language->get('error_payfort_fort_entry_merchant_identifier');
        }

        if (!$this->request->post['payment_payfort_fort_entry_access_code']) {
            $this->error['payfort_fort_entry_access_code'] = $this->language->get('error_payfort_fort_entry_access_code');
        }

        if (!$this->request->post['payment_payfort_fort_entry_request_sha_phrase']) {
            $this->error['payfort_fort_entry_request_sha_phrase'] = $this->language->get('error_payfort_fort_entry_request_sha_phrase');
        }

        if (!$this->request->post['payment_payfort_fort_entry_response_sha_phrase']) {
            $this->error['payfort_fort_entry_response_sha_phrase'] = $this->language->get('error_payfort_fort_entry_response_sha_phrase');
        }
 
        if (!$this->request->post['payment_payfort_fort_credit_card'] && !$this->request->post['payment_payfort_fort_sadad'] && !$this->request->post['payment_payfort_fort_naps'] && $this->request->post['payment_payfort_fort_status']) {
            $this->error['payfort_fort_payment_method_required'] = $this->language->get('payfort_fort_payment_method_required');
        }

        if (!$this->error) {
            return true;
        } else {
            return false;
        }
    }

//    public function install() {
//        $this->load->model('extension/extension');
//        $this->model_extension_extension->install('payment', 'payfort_fort_sadad');
//        $this->model_extension_extension->install('payment', 'payfort_fort_qpay');
//    }
//
//    public function uninstall() {
//        $this->load->model('extension/extension');
//        $this->model_extension_extension->uninstall('payment', 'payfort_fort_sadad');
//        $this->model_extension_extension->uninstall('payment', 'payfort_fort_qpay');
//
//        $this->load->model('setting/setting');
//        $this->model_setting_setting->deleteSetting('payfort_fort_sadad');
//        $this->model_setting_setting->deleteSetting('payfort_fort_qpay');
//    }

    private function fixPostData($post, $code) {
        $newPost = array();
        foreach ($post as $key => $value) {
            $newstr = substr_replace($key, '_' . $code, strlen('payfort_fort'), 0);
            if (isset($this->request->post[$newstr])) {
                $newPost[$newstr] = $this->request->post[$newstr];
            } else {
                $newPost[$newstr] = $value;
            }
        }
        return $newPost;
    }

}
