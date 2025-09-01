<?php

class ModelPartnerPartner extends Model {
 
 
    public function deletepartner($partner_id) {
        $this->db->query("DELETE FROM " . DB_PREFIX . "partnerapply WHERE id = '" . (int) $partner_id . "'");
     }

    public function getpartner($partner_id) {
        $query = $this->db->query("SELECT DISTINCT * FROM " . DB_PREFIX . "partnerapply r WHERE r.id = '" . (int) $partner_id . "'"); 
        return $query->row;
    }

    public function getpartners($data = array()) {
        $sql = "SELECT r.* FROM " . DB_PREFIX . "partnerapply r ";
        $sql .= " ORDER BY r.date_added"; 
        $sql .= " DESC";
        if (isset($data['start']) || isset($data['limit'])) {
            if ($data['start'] < 0) {
                $data['start'] = 0;
            } 
            if ($data['limit'] < 1) {
                $data['limit'] = 20;
            } 
            $sql .= " LIMIT " . (int) $data['start'] . "," . (int) $data['limit'];
        } 
        $query = $this->db->query($sql); 
        return $query->rows;
    }

    public function getTotalpartners($data = array()) {
        $sql = "SELECT COUNT(*) AS total FROM " . DB_PREFIX . "partnerapply r "; 
        $query = $this->db->query($sql); 
        return $query->row['total'];
    }
 
}
