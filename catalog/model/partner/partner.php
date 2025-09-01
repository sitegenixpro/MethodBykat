<?php

class ModelPartnerPartner extends Model {

    public function addApplication($data) {

        $sql = "INSERT INTO " . DB_PREFIX . "partnerapply SET "
                . "title = '" . $this->db->escape($data['title']) . "',"
                . " firstname = '" . $this->db->escape($data['firstname']) . "',"
                . " lastname = '" . $this->db->escape($data['lastname']) . "', "
                . " email = '" . $this->db->escape($data['email']) . "', "
                . " phone = '" . $this->db->escape($data['phone']) . "',";
        $sql .= " existingcustomer = '" . $this->db->escape($data['filter']) . "',"; 
        if (isset($data['companyname']) && !empty($data['companyname'])) {
            $sql .= " companyname = '" . $this->db->escape($data['companyname']) . "',";
        }

        if (isset($data['address1']) && !empty($data['address1'])) {
            $sql .= " address1 = '" . $this->db->escape($data['address1']) . "',";
        }

        if (isset($data['address2']) && !empty($data['address2'])) {
            $sql .= " address2 = '" . $this->db->escape($data['address2']) . "',";
        }

        if (isset($data['address3']) && !empty($data['address3'])) {
            $sql .= " address3 = '" . $this->db->escape($data['address3']) . "',";
        }

        if (isset($data['city']) && !empty($data['city'])) {
            $sql .= " city = '" . $this->db->escape($data['city']) . "',";
        }
        if (isset($data['region']) && !empty($data['region'])) {
            $sql .= " region = '" . $this->db->escape($data['region']) . "',";
        }
        if (isset($data['zipcode']) && !empty($data['zipcode'])) {
            $sql .= " zipcode = '" . $this->db->escape($data['zipcode']) . "',";
        }
        if (isset($data['country']) && !empty($data['country'])) {
            $sql .= " country = '" . $this->db->escape($data['country']) . "',";
        }
        if (isset($data['website']) && !empty($data['website'])) {
            $sql .= " website = '" . $this->db->escape($data['website']) . "',";
        }
        if (isset($data['principledirector']) && !empty($data['principledirector'])) {
            $sql .= " principledirector = '" . $this->db->escape($data['principledirector']) . "',";
        }
        if (isset($data['otherlocations']) && !empty($data['otherlocations'])) {
            $sql .= " otherlocations = '" . $this->db->escape($data['otherlocations']) . "',";
        }

        if (isset($data['existingdistributer']) && !empty($data['existingdistributer'])) {
            $sql .= " existingdistributer = '" . $this->db->escape($data['existingdistributer']) . "',";
        }
        if (isset($data['brandscabling']) && !empty($data['brandscabling'])) {
            $sql .= " brandscabling = '" . $this->db->escape($data['brandscabling']) . "',";
        }

        if (isset($data['warrantedsystem']) && !empty($data['warrantedsystem'])) {
            $sql .= " warrantedsystem = '" . $this->db->escape($data['warrantedsystem']) . "',";
        }
        $sql .= " partnerstatus = '" . $this->db->escape($data['partnerstatus']) . "'";
        
        
        $this->db->query($sql);

        $subject = $this->language->get('text_subject_sender');
        $message = $this->language->get('text_message');

        $mail = new Mail();
        $mail->protocol = $this->config->get('config_mail_protocol');
        $mail->parameter = $this->config->get('config_mail_parameter');
        $mail->smtp_hostname = $this->config->get('config_mail_smtp_host');
        $mail->smtp_username = $this->config->get('config_mail_smtp_username');
        $mail->smtp_password = html_entity_decode($this->config->get('config_mail_smtp_password'), ENT_QUOTES, 'UTF-8');
        $mail->smtp_port = $this->config->get('config_mail_smtp_port');
        $mail->smtp_timeout = $this->config->get('config_mail_smtp_timeout');

        $mail->setTo($data['email']);
        $mail->setFrom($this->config->get('config_email'));
        $mail->setSender($this->config->get('config_name'));
        $mail->setSubject($subject);
        $mail->setHTML($message);
        //$mail->send();
$message='';
        $message .= 'Application Details'. "\n";
        $message .= 'First Name :' . $data['firstname'] . "\n";
        $message .= 'Last Name :' . $data['lastname'] . "\n";
        $message .= 'Email :' . $data['email'] . "\n";

        $message .= 'Phone :' . $data['phone'] . "\n";
        if (isset($data['companyname']) && !empty($data['companyname'])) {
            $message .= 'Company Name :' . $data['companyname'] . "\n";
        }

        if (isset($data['address1']) && !empty($data['address1'])) {
            $message .= 'Address 1 :' . $data['address1'] . "\n";
        }

        if (isset($data['address2']) && !empty($data['address2'])) {
            $message .= 'Address 2 :' . $data['address2'] . "\n";
        }

        if (isset($data['address3']) && !empty($data['address3'])) {
            $message .= 'Address 3 :' . $data['address3'] . "\n";
        }

        if (isset($data['city']) && !empty($data['city'])) {
            $message .= 'City Name :' . $data['city'] . "\n";
        }
        if (isset($data['region']) && !empty($data['region'])) {
            $message .= 'Region :' . $data['region'] . "\n";
        }
        if (isset($data['zipcode']) && !empty($data['zipcode'])) {
            $message .= 'Zipcode :' . $data['zipcode'] . "\n";
        }
        if (isset($data['country']) && !empty($data['country'])) {
            $message .= 'Country :' . $data['country'] . "\n";
        }
        if (isset($data['website']) && !empty($data['website'])) {
            $message .= 'Website :' . $data['website'] . "\n";
        }
        if (isset($data['principledirector']) && !empty($data['principledirector'])) {
            $message .= 'Principle Director :' . $data['principledirector'] . "\n";
        }
        if (isset($data['otherlocations']) && !empty($data['otherlocations'])) {
            $message .= 'Other Location :' . $data['otherlocations'] . "\n";
        }
        if (isset($data['partnerstatus']) && !empty($data['partnerstatus'])) {
            $message .= 'Partner Status :' . $data['partnerstatus'] . "\n";
        }
        if (isset($data['existingdistributer']) && !empty($data['existingdistributer'])) {
            $message .= 'Existing Ditributer :' . $data['existingdistributer'] . "\n";
        }
        if (isset($data['brandscabling']) && !empty($data['brandscabling'])) {
            $message .= 'Brand Labeling :' . $data['brandscabling'] . "\n";
        }
        if (isset($data['warrantedsystem']) && !empty($data['warrantedsystem'])) {
            $message .= 'Warranted System :' . $data['warrantedsystem'] . "\n";
        }
        $mail = new Mail();
        $mail->protocol = $this->config->get('config_mail_protocol');
        $mail->parameter = $this->config->get('config_mail_parameter');
        $mail->smtp_hostname = $this->config->get('config_mail_smtp_host');
        $mail->smtp_username = $this->config->get('config_mail_smtp_username');
        $mail->smtp_password = html_entity_decode($this->config->get('config_mail_smtp_password'), ENT_QUOTES, 'UTF-8');
        $mail->smtp_port = $this->config->get('config_mail_smtp_port');
        $mail->smtp_timeout = $this->config->get('config_mail_smtp_timeout');
 
        $email = $this->config->get('config_email');
        $mail->setTo($email);
        $mail->setFrom($this->config->get('config_email'));
        $mail->setSender($this->config->get('config_name'));
        $mail->setSubject($this->language->get('text_subject'));
        $mail->setText($message);
        $mail->send(); 
    }

}
