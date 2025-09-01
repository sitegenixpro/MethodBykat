<?php

class ModelAccountPayment extends Model {

    public function addSubscription($data = array()) {
        if (!empty($data)) {
            
            $this->db->query("UPDATE " . DB_PREFIX . "subscription_history SET current = '0' WHERE customer_id = '" . (int) $data['customer_id'] . "'");
            $this->db->query("INSERT INTO " . DB_PREFIX . "subscription_history SET "
                    . "customer_id = '" . (isset($data['customer_id']) ? $data['customer_id'] : $this->customer->getId()). "',"
                    . "email='" . $this->db->escape($data['customer_email']) . "', "
                    . "token_name='" . $this->db->escape($data['token_name']) . "', "
                    . "amount='" . (isset($data['amount']) ? $data['amount'] : 0) . "', "
                    . "status='" . ($data['status'] ? 1 : 0) . "', "
                    . "response='" . $this->db->escape($data['response_message']) . "', "
                    . "currency='" . $this->db->escape($data['currency']) . "', "
                    . "trial='" . (isset($data['trial']) ? $data['trial'] : 1) . "', "
                    . "current='" . (isset($data['current']) ? $data['current'] : 1) . "', "
                    . "refund='" . (isset($data['refund']) ? $data['refund'] : 0) . "', "
                     . "fort_id='" . $data['fort_id'] . "', "
                    . "date = NOW()");
            // $this->db->query("UPDATE " . DB_PREFIX . "subscription_history SET current = '0' WHERE customer_id = '" . (int) $this->customer->getId() . "' and payment_id!='{$this->db->getLastId()}'");
                
           
            $this->updateCustomerToken($data['token_name'], $this->customer->getId());

            
        }
    }

    public function updateCustomerToken($token, $customer_id) {
        $this->db->query("UPDATE " . DB_PREFIX . "customer SET payment_token = '" . $this->db->escape($token) . "' WHERE customer_id = '" . (int) $customer_id . "'");
    }

    public function paymentHistory($star, $limit) {
        return $this->db->query("Select * from " . DB_PREFIX . "subscription_history where customer_id='" . $this->customer->getId() . "' limit {$star},{$limit} ")->rows;
    }
    public function get_customer($email) {
        return $this->db->query("Select * from " . DB_PREFIX . "customer where email='" . $email . "'")->rows;
    }
    
    public function paymentHistoryForMobile($customer,$star, $limit) {
        return $this->db->query("Select * from " . DB_PREFIX . "subscription_history where customer_id='" . $$customer . "' limit {$star},{$limit} ")->rows;
    }
    
     public function updateMembership($email, $type = 0) {
        $this->db->query("UPDATE " . DB_PREFIX . "customer SET type = '" . $type . "' WHERE email = '" . $this->db->escape($email) . "'");
    }
    public function updateSubsMembership($email, $current = 0) {
        $this->db->query("UPDATE " . DB_PREFIX . "subscription_history SET current = '" . $current . "' WHERE email = '" . $this->db->escape($email) . "'");
    }
    
      public function endTrial($paymentID, $trial = 0) {
        $this->db->query("UPDATE " . DB_PREFIX . "subscription_history SET trial = '" . $trial . "' WHERE payment_id = '" . $paymentID . "'");
    }
    public function endSubs($paymentID,$customer_id, $current = 0) {
        $this->db->query("UPDATE " . DB_PREFIX . "subscription_history SET current = '" . $current . "' WHERE payment_id = '" . $paymentID . "'");
         //$this->db->query("UPDATE " . DB_PREFIX . "subscription_history SET trial = '" . 0 . "'  , current=1 WHERE customer_id = '" . $this->db->escape($customer_id) . "'");
    
          $this->db->query("UPDATE " . DB_PREFIX . "customer SET type = '" . 0 . "' WHERE customer_id = '" . $this->db->escape($customer_id) . "'");
    }
    public function updateMembershipPayment($customer_id, $type = 1) {
           $this->db->query("UPDATE " . DB_PREFIX . "subscription_history SET trial = '" . 0 . "'  , current=1 WHERE customer_id = '" . $this->db->escape($customer_id) . "'");
    
             $this->db->query("UPDATE " . DB_PREFIX . "customer SET type = '" . 1 . "' WHERE customer_id = '" . $this->db->escape($customer_id) . "'");
    }
    


    public function paymentHistoryTotal() {
        $sql = "Select * from " . DB_PREFIX . "subscription_history where customer_id='" . $this->customer->getId() . "' ";
        return $this->db->query($sql)->num_rows;
    }

    public function getExpiredMembers($trial=0) {

        if ($trial) {
            $days = (int) $this->config->get('config_trial_days') ? $this->config->get('config_trial_days') : 7;
        } else {
            $days = 7;
        }

        $sql = "SELECT sh.*,c.email,c.payment_token,c.type FROM " . DB_PREFIX . "subscription_history sh join " . DB_PREFIX . "customer c on sh.customer_id=c.customer_id WHERE c.status='1' and c.type='1' and c.payment_token IS NOT NULL and sh.date <= CURDATE() - INTERVAL {$days} DAY and trial={$trial} and current='1' GROUP BY sh.customer_id order by sh.date DESC";

        return $this->db->query($sql)->rows;
    }
    
      public function getTrialExpiredMembers() {
          $trial=0;
        if ($trial) {
            $days = (int) $this->config->get('config_trial_days') ? $this->config->get('config_trial_days') : 7;
        } else {
            $days = 7;
        }

        $sql = "SELECT sh.*,c.email,c.payment_token,c.type FROM " . DB_PREFIX . "subscription_history sh join " . DB_PREFIX . "customer c on sh.customer_id=c.customer_id WHERE c.status='1' and sh.trial='1' and c.type='1' and refund='0' and  date < DATE_SUB(NOW(), INTERVAL 7 DAY) GROUP BY sh.customer_id order by sh.date DESC";

        //print_r($sql);
        //exit;
        return $this->db->query($sql)->rows;
    }

    public function UpdateStatus($id) {
        // echo "UPDATE " . DB_PREFIX . "subscription_history SET current = '" . 0 . "' WHERE customer_id = '" . $this->db->escape($id) . "'";
        $this->db->query("UPDATE " . DB_PREFIX . "subscription_history SET current = '" . 0 . "' WHERE customer_id = '" . $this->db->escape($id) . "'");
    }
    public function getSubsExpiredMembers() {
        //     $trial=0;
        // if ($trial) {
        //     $days = (int) $this->config->get('config_trial_days') ? $this->config->get('config_trial_days') : 7;
        // } else {
        //     $days = 7;
        // }

          $sql = "SELECT sh.*,c.email,c.payment_token,c.type FROM " . DB_PREFIX . "subscription_history sh join " . DB_PREFIX . "customer c on sh.customer_id=c.customer_id WHERE c.status='1' and c.type='1' and refund='1' and trial='0' and current='1' and  date < DATE_SUB(NOW(), INTERVAL 30 DAY) GROUP BY sh.customer_id order by sh.date DESC";

        // print_r($sql);
        // exit;
        return $this->db->query($sql)->rows;
    }
    
      public function getMembersForRefund() {

        $sql = "SELECT sh.*,c.email,c.payment_token,c.type FROM " . DB_PREFIX . "subscription_history sh join " . DB_PREFIX . "customer c on sh.customer_id=c.customer_id WHERE c.status='1' and c.type='1' and refund='0' and  date < DATE_SUB(NOW(), INTERVAL 1 DAY) GROUP BY sh.customer_id order by sh.date DESC";

        //print_r($sql);
        //exit;
        return $this->db->query($sql)->rows;
        
    }
    
      public function getTrialDays($customerID) {
        $sql = "SELECT date FROM " . DB_PREFIX . "subscription_history sh join " . DB_PREFIX . "customer c on sh.customer_id=c.customer_id WHERE c.status='1' and sh.trial='1' and sh.customer_id='". $customerID ."' GROUP BY sh.customer_id order by sh.date DESC";
        
        return $this->db->query($sql)->rows;
        
    }
    public function getSubsDays($customerID) {
        $sql = "SELECT date FROM " . DB_PREFIX . "subscription_history sh join " . DB_PREFIX . "customer c on sh.customer_id=c.customer_id WHERE c.status='1' and sh.trial='0' and sh.current='1' and c.type='1' and sh.customer_id='". $customerID ."' order by sh.date DESC limit 1";
        
        return $this->db->query($sql)->rows;
        
    }
      public function getCustomerForSubscribe($customerID,$trial) {
          
          if($trial==1)
          {
               $sql = "SELECT * FROM " . DB_PREFIX . "subscription_history sh join " . DB_PREFIX . "customer c on sh.customer_id=c.customer_id WHERE c.status='1'   and  sh.customer_id='". $customerID ."' and refund='0'   GROUP BY sh.customer_id order by sh.payment_id DESC ";
          } else {
               $sql = "SELECT * FROM " . DB_PREFIX . "subscription_history sh join " . DB_PREFIX . "customer c on sh.customer_id=c.customer_id WHERE c.status='1' and sh.trial='0' and sh.refund='1'  and sh.current='1' and sh.customer_id='". $customerID ."'  GROUP BY sh.customer_id order by sh.date DESC limit 1 ";
          }
          
           if($trial=='manually')
          {
               $sql = "SELECT * FROM " . DB_PREFIX . "subscription_history where customer_id='". $customerID ."'  order by payment_id DESC limit 1 ";
          }
       
           
        
        return $this->db->query($sql)->rows;
        
    }
       public function getsubsmanualy($paymentID,$trial) {
          
         // if($trial==1)
         // {
         //      $sql = "SELECT * FROM " . DB_PREFIX . "subscription_history sh join " . DB_PREFIX . "customer c on sh.customer_id=c.customer_id WHERE c.status='1'   and  sh.customer_id='". $customerID ."' and refund='0'   GROUP BY sh.customer_id order by sh.payment_id DESC ";
         // } else {
               $sql = "SELECT * FROM " . DB_PREFIX . "subscription_history sh join " . DB_PREFIX . "customer c on sh.customer_id=c.customer_id WHERE c.status='1' and  sh.payment_id='". $paymentID ."'  GROUP BY sh.customer_id order by sh.date DESC limit 1 ";
        //  }
       
        
        return $this->db->query($sql)->rows;
        
    }

    public function getTrialSubs($customerID) {
        $sql = "SELECT trial , current FROM " . DB_PREFIX . "subscription_history sh join " . DB_PREFIX . "customer c on sh.customer_id=c.customer_id WHERE c.status='1' and sh.customer_id='". $customerID ."' GROUP BY sh.customer_id order by sh.date DESC limit 1";
        
        return $this->db->query($sql)->rows;
        
    }
    public function getTrialCur($customerID) {
        $sql = "SELECT current , trial FROM " . DB_PREFIX . "subscription_history sh join " . DB_PREFIX . "customer c on sh.customer_id=c.customer_id WHERE c.status='1' and sh.customer_id='". $customerID ."' GROUP BY sh.customer_id order by sh.date DESC limit 1";
        
        return $this->db->query($sql)->rows;
        
    }
    public function getSubsDetail($customerID) {
        $sql = "SELECT sh.current , sh.trial, c.type FROM " . DB_PREFIX . "subscription_history sh join " . DB_PREFIX . "customer c on sh.customer_id=c.customer_id WHERE c.status='1' and sh.customer_id='". $customerID ."' order by sh.date DESC limit 1";
        
        return $this->db->query($sql)->rows;
        
    }
    public function getTypeCust($customerID) {
        $sql = "SELECT type FROM " . DB_PREFIX . "customer c join " . DB_PREFIX . "subscription_history sh on c.customer_id=sh.customer_id WHERE c.status='1' and c.customer_id='". $customerID ."' GROUP BY c.customer_id order by c.date_added DESC ";
        
        return $this->db->query($sql)->rows;
        
    }

}
