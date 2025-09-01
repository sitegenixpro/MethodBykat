<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of route
 *
 * @author SDS Dev
 */
class member {

    public function __construct($register) {
        $this->db = $register->get('db');
    }

    public function membersRoute($route, $keyword = "") {
        $sql="SELECT m.* FROM " . DB_PREFIX . "menu m JOIN " . DB_PREFIX . "seo_url su ON m.menu_id=su.menu_id and su.query='" . $this->db->escape($route) . "'";
        if ($keyword) {
            $sql .= " and su.keyword='" . $keyword . "'";
        }
        $result = $this->db->query($sql);
        if ($result->row['member'] == 1) {
            return true;
        } else {
            return false;
        }
    }

    public function nonMembersRoute($route, $keyword = "") {

        $sql = "SELECT DISTINCT * FROM " . DB_PREFIX . "menu m JOIN " . DB_PREFIX . "seo_url su ON m.menu_id=su.menu_id where su.query='" . $this->db->escape($route) . "' ";
        if ($keyword) {
            $sql .= " and su.keyword='" . $keyword . "'";
        }
        $result = $this->db->query($sql);

        if ($result->num_rows) {
            if ($result->row['non_member'] == 1) {
                return true;
            } else {
                return false;
            }
        } else {
            return true;
        }
    }

}
