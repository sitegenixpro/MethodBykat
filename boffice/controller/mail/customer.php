<?php

class ControllerMailCustomer extends Controller {

    public function approve(&$route, &$args, &$output) {
        $this->load->model('customer/customer');

        $customer_info = $this->model_customer_customer->getCustomer($args[0]);

        $data['password'] = token(12);


        if ($customer_info) {
            $this->load->model('setting/store');

            $store_info = $this->model_setting_store->getStore($customer_info['store_id']);

            if ($store_info) {
                $store_name = html_entity_decode($store_info['name'], ENT_QUOTES, 'UTF-8');
                $store_url = $store_info['url'] . 'index.php?route=account/login';
            } else {
                $store_name = html_entity_decode($this->config->get('config_name'), ENT_QUOTES, 'UTF-8');
                $store_url = HTTP_CATALOG . 'index.php?route=account/login';
            }

            $this->load->model('localisation/language');

            $language_info = $this->model_localisation_language->getLanguage($customer_info['language_id']);

            if ($language_info) {
                $language_code = $language_info['code'];
            } else {
                $language_code = $this->config->get('config_language');
            }
            $this->model_customer_customer->editPassword($args[0], $data['password']);

            $language = new Language($language_code);
            $language->load($language_code);
            $language->load('mail/customer_approve');

            $subject = sprintf($language->get('text_subject'), $store_name);

            $data['text_welcome'] = sprintf($language->get('text_welcome'), $store_name);

            $data['$login'] = $store_url . 'index.php?route=account/login';
            $data['store'] = $store_name;

            $msg = '<p>Dear ' . $customer_info['firstname'] . ',<br><br>';
            $msg .= 'Welcome and thank you for registering at ' . $store_name . '!<br><br>';
            $msg .= 'Your login details are: <br>';
            $msg .= '<b>Email:</b> ' . $customer_info['email'] . '<br>';
            $msg .= '<b>Password:</b> ' . $data['password'] . '<br><br>';
            $msg .= 'Click <a href="' . $store_url . '">Here</a> to login.<br>';
            $msg .= 'Thanks</p>';

            $mail = new Mail($this->config->get('config_mail_engine'));
            $mail->parameter = $this->config->get('config_mail_parameter');
            $mail->smtp_hostname = $this->config->get('config_mail_smtp_hostname');
            $mail->smtp_username = $this->config->get('config_mail_smtp_username');
            $mail->smtp_password = html_entity_decode($this->config->get('config_mail_smtp_password'), ENT_QUOTES, 'UTF-8');
            $mail->smtp_port = $this->config->get('config_mail_smtp_port');
            $mail->smtp_timeout = $this->config->get('config_mail_smtp_timeout');

            $mail->setTo($customer_info['email']);

            $mail->setFrom($this->config->get('config_email'));
            $mail->setSender($store_name);
            $mail->setSubject($subject);
            $mail->setHtml($msg);
            $mail->send();
        }
    }

    public function deny(&$route, &$args, &$output) {
        $this->load->model('customer/customer');

        $customer_info = $this->model_customer_customer->getCustomer($args[0]);

        if ($customer_info) {

            if ($this->request->server['HTTPS']) {
                $base = HTTPS_CATALOG;
            } else {
                $base = HTTP_CATALOG;
            }

            $this->load->model('localisation/language');

            $language_info = $this->model_localisation_language->getLanguage($customer_info['language_id']);

            if ($language_info) {
                $language_code = $language_info['code'];
            } else {
                $language_code = $this->config->get('config_language');
            }
            $data['contact'] = $base . 'index.php?route=information/contact';
            $language = new Language($language_code);
            $language->load($language_code);
            $language->load('mail/customer_deny');

            $subject = sprintf($language->get('text_subject'), $this->config->get('config_name'));

            $msg = '<p>Hi '.$customer_info['firstname'].',</p>';
            $msg .= '<p>' . sprintf($language->get('text_welcome'), $this->config->get('config_name')) . '<br>';
            $msg .= sprintf($language->get('text_denied'), $data['contact']) . '<br>';
            $msg .= $language->get('text_thanks');
            $msg .= '</p>';

            $mail = new Mail($this->config->get('config_mail_engine'));
            $mail->parameter = $this->config->get('config_mail_parameter');
            $mail->smtp_hostname = $this->config->get('config_mail_smtp_hostname');
            $mail->smtp_username = $this->config->get('config_mail_smtp_username');
            $mail->smtp_password = html_entity_decode($this->config->get('config_mail_smtp_password'), ENT_QUOTES, 'UTF-8');
            $mail->smtp_port = $this->config->get('config_mail_smtp_port');
            $mail->smtp_timeout = $this->config->get('config_mail_smtp_timeout');

            $mail->setTo($customer_info['email']);
            $mail->setFrom($this->config->get('config_email'));
            $mail->setSender($this->config->get('config_name'));
            $mail->setSubject($subject);
            $mail->setHtml($msg);
            $mail->send();
        }
    }

}
