<?php

class ControllerAccountEdit extends Controller {

    private $error = array();

    public function index() {
        if (!$this->customer->isLogged()) {
            $this->session->data['redirect'] = $this->url->link('account/edit', '', true);

            $this->response->redirect($this->url->link('account/login', '', true));
        }

        
        $this->load->language('account/edit');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('account/customer');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
            $this->model_account_customer->editCustomer($this->customer->getId(), $this->request->post);

            $this->session->data['success'] = $this->language->get('text_success');

            $this->response->redirect($this->url->link('account/edit', '', true));
        }
        if (isset($this->session->data['success'])) {
            $data['success'] = $this->session->data['success'];

            unset($this->session->data['success']);
        } else {
            $data['success'] = '';
        }
        $data['breadcrumbs'] = array();

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/home')
        );

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_account'),
            'href' => $this->url->link('account/account', '', true)
        );

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_edit'),
            'href' => $this->url->link('account/edit', '', true)
        );

        if (isset($this->error['warning'])) {
            $data['error_warning'] = $this->error['warning'];
        } else {
            $data['error_warning'] = '';
        }

        if (isset($this->error['firstname'])) {
            $data['error_firstname'] = $this->error['firstname'];
        } else {
            $data['error_firstname'] = '';
        }

        if (isset($this->error['lastname'])) {
            $data['error_lastname'] = $this->error['lastname'];
        } else {
            $data['error_lastname'] = '';
        }

        if (isset($this->error['email'])) {
            $data['error_email'] = $this->error['email'];
        } else {
            $data['error_email'] = '';
        }

        if (isset($this->error['telephone'])) {
            $data['error_telephone'] = $this->error['telephone'];
        } else {
            $data['error_telephone'] = '';
        }

        if (isset($this->error['address'])) {
            $data['error_address'] = $this->error['address'];
        } else {
            $data['error_address'] = '';
        }

        if (isset($this->error['custom_field'])) {
            $data['error_custom_field'] = $this->error['custom_field'];
        } else {
            $data['error_custom_field'] = array();
        }

        $data['action'] = $this->url->link('account/edit', '', true);

        if ($this->request->server['REQUEST_METHOD'] != 'POST') {
            $customer_info = $this->model_account_customer->getCustomer($this->customer->getId());
        }

        if (isset($this->request->post['firstname'])) {
            $data['firstname'] = $this->request->post['firstname'];
        } elseif (!empty($customer_info)) {
            $data['firstname'] = $customer_info['firstname'];
        } else {
            $data['firstname'] = '';
        }
        if (isset($this->request->post['address'])) {
            $data['address'] = $this->request->post['address'];
        } elseif (!empty($customer_info)) {
            $data['address'] = $customer_info['address'];
        } else {
            $data['address'] = '';
        }

        if (isset($this->request->post['lastname'])) {
            $data['lastname'] = $this->request->post['lastname'];
        } elseif (!empty($customer_info)) {
            $data['lastname'] = $customer_info['lastname'];
        } else {
            $data['lastname'] = '';
        }

        if (isset($this->request->post['email'])) {
            $data['email'] = $this->request->post['email'];
        } elseif (!empty($customer_info)) {
            $data['email'] = $customer_info['email'];
        } else {
            $data['email'] = '';
        }

        if (isset($this->request->post['telephone'])) {
            $data['telephone'] = $this->request->post['telephone'];
        } elseif (!empty($customer_info)) {
            $data['telephone'] = $customer_info['telephone'];
        } else {
            $data['telephone'] = '';
        }

        // Custom Fields
        $data['custom_fields'] = array();

        $this->load->model('account/custom_field');

        $custom_fields = $this->model_account_custom_field->getCustomFields($this->config->get('config_customer_group_id'));

        foreach ($custom_fields as $custom_field) {
            if ($custom_field['location'] == 'account') {
                $data['custom_fields'][] = $custom_field;
            }
        }

        if (isset($this->request->post['custom_field']['account'])) {
            $data['account_custom_field'] = $this->request->post['custom_field']['account'];
        } elseif (isset($customer_info)) {
            $data['account_custom_field'] = json_decode($customer_info['custom_field'], true);
        } else {
            $data['account_custom_field'] = array();
        }
        $data['back'] = $this->url->link('account/account', '', true);
        
         $this->load->model('account/payment');
         $this->load->model('account/customer');
        $days=$this->model_account_payment->getTrialDays($this->customer->getId()); 
         $date1 = new DateTime($days[0]['date']);
         $date2 = new DateTime(date("Y-m-d H:i:s"));
        $datetime1 = $date1;
        $datetime2 = $date2;
        $difference = $datetime1->diff($datetime2);
         $days = (int) $this->config->get('config_trial_days') ? $this->config->get('config_trial_days') : 7;
        $data['trialDays']=$days-$difference->d;

        $daysub=$this->model_account_payment->getSubsDays($this->customer->getId()); 
         $date1 = new DateTime($daysub[0]['date']);
         $date2 = new DateTime(date("Y-m-d H:i:s"));
        $datetime1 = $date1;
        $datetime2 = $date2;
        $differencesub = $datetime1->diff($datetime2);
         $daysub = 30;
        $data['subDays']=$daysub-$differencesub->d;
        // echo"<pre>".print_r($differencesub, true)."</pre>";
        // die();

        $checking = $this->model_account_payment->getSubsDetail($this->customer->getId());
        
        
        
        foreach ($checking as $check) {
            $values = array( 
                'type' => $check['type'],
                'current' => $check['current'],
                'trial' => $check['trial']
            );
        }
        // foreach ($trial_current as $trial_current) {
        //     $current_val = $trial_current['current'];
        //      $trial_val = $trial_current['trial'];
        // }
        // foreach ($cust_type as $cust_type) {
        //     $type_val = $cust_type['type'];
        // }
        // echo"<pre>".print_r($data['email'], true)."</pre>";
        // die();
        
        
        if ($values['trial'] == 0 && $values['current'] == 0 && $values['type'] == 0) {
            $data['alert_message'] = "Subscription Expire Please Renew ";
            //mail
                 $mail = new Mail($this->config->get('config_mail_engine'));
                $mail->parameter = $this->config->get('config_mail_parameter');
                $mail->smtp_hostname = $this->config->get('config_mail_smtp_hostname');
                $mail->smtp_username = $this->config->get('config_mail_smtp_username');
                $mail->smtp_password = html_entity_decode($this->config->get('config_mail_smtp_password'), ENT_QUOTES, 'UTF-8');
                $mail->smtp_port = $this->config->get('config_mail_smtp_port');
                $mail->smtp_timeout = $this->config->get('config_mail_smtp_timeout');

                $embody = "Your Subscription Has expired Please renew.<br> Thanks <br>";

                $mail->setTo($data['email']);
                $mail->setFrom($this->config->get('config_email'));
                $mail->setReplyTo($this->request->post['email']);
                $mail->setSender(html_entity_decode("Method By KAT", ENT_QUOTES, 'UTF-8'));
                $mail->setSubject('Metho By KAT! Expired Trail/Subscription');
                $mail->setHtml($embody);
                $mail->send();
            $data['subs_link'] = 1;
        } elseif ($values['trial'] == 0 && $values['current'] == 1 && $values['type'] == 0) {
            $data['alert_message'] = "Trial Expire Please Subscribe";

            //mail
                $mail = new Mail($this->config->get('config_mail_engine'));
                $mail->parameter = $this->config->get('config_mail_parameter');
                $mail->smtp_hostname = $this->config->get('config_mail_smtp_hostname');
                $mail->smtp_username = $this->config->get('config_mail_smtp_username');
                $mail->smtp_password = html_entity_decode($this->config->get('config_mail_smtp_password'), ENT_QUOTES, 'UTF-8');
                $mail->smtp_port = $this->config->get('config_mail_smtp_port');
                $mail->smtp_timeout = $this->config->get('config_mail_smtp_timeout');

                $embody = "Your Trail has expired Please renew.<br> Thanks <br>";

                $mail->setTo($data['email']);
                $mail->setFrom($this->config->get('config_email'));
                $mail->setReplyTo($this->request->post['email']);
                $mail->setSender(html_entity_decode("Method By KAT", ENT_QUOTES, 'UTF-8'));
                $mail->setSubject('Metho By KAT! Expired Trail/Subscription');
                $mail->setHtml($embody);
                $mail->send();
            $data['subs_link'] = 1;
        } elseif ($values['trial'] == 1 && $values['current'] == 1 && $values['type'] == 1) {
            $data['alert_message'] = "Trial Active";
            $data['days_message'] = 1;
        } elseif ($values['trial'] == 0 && $values['current'] == 1 && $values['type'] == 1) {
            $data['alert_message'] = "You are Subscribed";
            $data['subs_active'] = 1;
        } else {
            $data['alert_message'] = "Trial Active";
            $data['days_message'] = 1;
        }
        
        // die();
        //$data['trialDays']=2;
        

        $data['column_left'] = $this->load->controller('common/column_left');
        $data['column_right'] = $this->load->controller('common/column_right');
        $data['content_top'] = $this->load->controller('common/content_top');
        $data['content_bottom'] = $this->load->controller('common/content_bottom');
        $data['footer'] = $this->load->controller('common/footer');
        $data['header'] = $this->load->controller('common/header');

        $this->response->setOutput($this->load->view('account/account', $data));
    }

    protected function validate() {
        if (isset($this->request->post['firstname']) && (utf8_strlen(trim($this->request->post['firstname'])) < 3) || (utf8_strlen(trim($this->request->post['firstname'])) > 32)) {
            $this->error['firstname'] = $this->language->get('error_firstname');
        }
        if (isset($this->request->post['address']) && (utf8_strlen(trim($this->request->post['address'])) < 10) || (utf8_strlen(trim($this->request->post['address'])) > 128)) {
            $this->error['address'] = $this->language->get('error_address');
        }

//        if ((utf8_strlen(trim($this->request->post['lastname'])) < 1) || (utf8_strlen(trim($this->request->post['lastname'])) > 32)) {
//            $this->error['lastname'] = $this->language->get('error_lastname');
//        }

        if ((utf8_strlen($this->request->post['email']) > 96) || !filter_var($this->request->post['email'], FILTER_VALIDATE_EMAIL)) {
            $this->error['email'] = $this->language->get('error_email');
        }

        if (($this->customer->getEmail() != $this->request->post['email']) && $this->model_account_customer->getTotalCustomersByEmail($this->request->post['email'])) {
            $this->error['warning'] = $this->language->get('error_exists');
        }

//        if ((utf8_strlen($this->request->post['telephone']) < 3) || (utf8_strlen($this->request->post['telephone']) > 32)) {
//            $this->error['telephone'] = $this->language->get('error_telephone');
//        }
        // Custom field validation
        $this->load->model('account/custom_field');

        $custom_fields = $this->model_account_custom_field->getCustomFields('account', $this->config->get('config_customer_group_id'));

        foreach ($custom_fields as $custom_field) {
            if ($custom_field['location'] == 'account') {
                if ($custom_field['required'] && empty($this->request->post['custom_field'][$custom_field['location']][$custom_field['custom_field_id']])) {
                    $this->error['custom_field'][$custom_field['custom_field_id']] = sprintf($this->language->get('error_custom_field'), $custom_field['name']);
                } elseif (($custom_field['type'] == 'text') && !empty($custom_field['validation']) && !filter_var($this->request->post['custom_field'][$custom_field['location']][$custom_field['custom_field_id']], FILTER_VALIDATE_REGEXP, array('options' => array('regexp' => $custom_field['validation'])))) {
                    $this->error['custom_field'][$custom_field['custom_field_id']] = sprintf($this->language->get('error_custom_field'), $custom_field['name']);
                }
            }
        }

        return !$this->error;
    }

}
