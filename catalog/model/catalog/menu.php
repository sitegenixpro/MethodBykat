<?php

class ModelCatalogMenu extends Model {

    public function getTopMenus($parent_id = 0) {
        $sql = "SELECT * FROM " . DB_PREFIX . "menu m LEFT JOIN " . DB_PREFIX . "menu_description "
                . "md ON (m.menu_id = md.menu_id) LEFT JOIN " . DB_PREFIX . "seo_url "
                . "su ON (m.menu_id = su.menu_id) WHERE "
                . "md.language_id = '" . (int) $this->config->get('config_language_id') . "' "
                . "And su.language_id = '" . (int) $this->config->get('config_language_id') . "' "
                . "AND su.store_id = '" . (int) $this->config->get('config_store_id') . "' "
                . "AND m.status = '1' and m.parent_id='" . $parent_id . "' AND m.top = '1' group by m.menu_id ORDER BY m.sort_order, LCASE(md.title) ASC ";
        $query = $this->db->query($sql);

        return $query->rows;
    }
    public function getCustomer($customer_id) {
        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "customer WHERE customer_id = '" . (int) $customer_id . "'");

        return $query->row;
    }

    public function getFooterMenu() {
        $sql = "SELECT * FROM " . DB_PREFIX . "menu m LEFT JOIN " . DB_PREFIX . "menu_description "
                . "md ON (m.menu_id = md.menu_id) LEFT JOIN " . DB_PREFIX . "seo_url "
                . "su ON (m.menu_id = su.menu_id) WHERE "
                . "md.language_id = '" . (int) $this->config->get('config_language_id') . "' "
                . "And su.language_id = '" . (int) $this->config->get('config_language_id') . "' "
                . "AND su.store_id = '" . (int) $this->config->get('config_store_id') . "' "
                . "AND m.status = '1' AND m.bottom = '1' group by m.menu_id ORDER BY m.sort_order, LCASE(md.title) ASC ";

        $query = $this->db->query($sql);

        return $query->rows;
    }

    public function pageDetails($query_string) {
        $sql = "SELECT * FROM " . DB_PREFIX . "menu m LEFT JOIN " . DB_PREFIX . "menu_description "
                . "md ON (m.menu_id = md.menu_id) LEFT JOIN " . DB_PREFIX . "seo_url "
                . "su ON (m.menu_id = su.menu_id) WHERE "
                . "md.language_id = '" . (int) $this->config->get('config_language_id') . "' "
                . "And su.language_id = '" . (int) $this->config->get('config_language_id') . "' "
                . "AND su.store_id = '" . (int) $this->config->get('config_store_id') . "' "
                . "AND m.status = '1' AND su.query='" . $this->db->escape($query_string) . "' LIMIT 1";
        $query = $this->db->query($sql);
        return $query->row;
    }

    public function pageCustomDetails($query_string) {
        $sql = "SELECT * FROM " . DB_PREFIX . "menu m LEFT JOIN " . DB_PREFIX . "menu_description "
                . "md ON (m.menu_id = md.menu_id) LEFT JOIN " . DB_PREFIX . "seo_url "
                . "su ON (m.menu_id = su.menu_id) WHERE "
                . "md.language_id = '" . (int) $this->config->get('config_language_id') . "' "
                . "And su.language_id = '" . (int) $this->config->get('config_language_id') . "' "
                . "AND su.store_id = '" . (int) $this->config->get('config_store_id') . "' "
                . "AND m.status = '1' AND su.keyword='" . $this->db->escape($query_string) . "' LIMIT 1";
        $query = $this->db->query($sql);
        return $query->row;
    }

}
