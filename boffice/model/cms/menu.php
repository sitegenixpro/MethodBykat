<?php

class ModelCmsMenu extends Model {

    public function addMenu($data) {

        $this->db->query("INSERT INTO " . DB_PREFIX . "menu SET "
                . "sort_order = '" . (int) $data['sort_order'] . "', "
                . "top = '" . (int) $data['top'] . "', "
                . "bottom = '" . (int) $data['bottom'] . "', "
                . "member = '" . (int) $data['member'] . "', "
                . "non_member = '" . (int) $data['non_member'] . "', "
                . "parent_id = '" . (int) $data['parent_id'] . "', "
                . "menu_type = '" . $data['menu_type'] . "', "
                . "status = '" . (int) $data['status'] . "'");

        $menu_id = $this->db->getLastId();
        if ($data['menu_type'] == 'cms') {
            $url_sql = $this->db->query("update `seo_url` set menu_id='" . (int) $menu_id . "' WHERE `query` = 'information_id=" . (int) $data['information_id'] . "'");
        } elseif ($data['menu_type'] == 'custom') {
            // SEO URL
            $store_id = $this->config->get('config_store_id') ? $this->config->get('config_store_id') : 0;
            if (isset($data['seo_url'])) {
                foreach ($data['seo_url'] as $language_id => $value) {
                    $this->db->query("INSERT INTO " . DB_PREFIX . "seo_url SET store_id = '" . (int) $store_id . "', language_id = '" . (int) $language_id . "', "
                            . "query = '" . $value['query'] . "', "
                            . "keyword = '" . $this->db->escape($value['keyword']) . "', "
                            . "menu_id = '" . (int) $menu_id . "'");
                }
            }
        }
        foreach ($data['menu_description'] as $language_id => $value) {
            $this->db->query("INSERT INTO " . DB_PREFIX . "menu_description SET menu_id = '" . (int) $menu_id . "', language_id = '" . (int) $language_id . "', title = '" . $this->db->escape($value['title']) . "', description = '" . $this->db->escape($value['description']) . "', meta_title = '" . $this->db->escape($value['meta_title']) . "', meta_description = '" . $this->db->escape($value['meta_description']) . "', meta_keyword = '" . $this->db->escape($value['meta_keyword']) . "'");
        }

        $this->cache->delete('menu');

        return $menu_id;
    }

    public function editMenu($menu_id, $data) {

        $this->db->query("UPDATE " . DB_PREFIX . "menu set "
                . "sort_order = '" . (int) $data['sort_order'] . "', "
                . "top = '" . (int) $data['top'] . "', "
                . "bottom = '" . (int) $data['bottom'] . "', "
                . "member = '" . (int) $data['member'] . "', "
                . "non_member = '" . (int) $data['non_member'] . "', "
                . "menu_type = '" . $data['menu_type'] . "', "
                . "parent_id = '" . (int) $data['parent_id'] . "', "
                . "status = '" . (int) $data['status'] . "' "
                . "WHERE menu_id = '" . (int) $menu_id . "'");

        $this->db->query("DELETE FROM " . DB_PREFIX . "menu_description WHERE menu_id = '" . (int) $menu_id . "'");

        foreach ($data['menu_description'] as $language_id => $value) {
            $this->db->query("INSERT INTO " . DB_PREFIX . "menu_description SET menu_id = '" . (int) $menu_id . "', language_id = '" . (int) $language_id . "', title = '" . $this->db->escape($value['title']) . "', description = '" . $this->db->escape($value['description']) . "', meta_title = '" . $this->db->escape($value['meta_title']) . "', meta_description = '" . $this->db->escape($value['meta_description']) . "', meta_keyword = '" . $this->db->escape($value['meta_keyword']) . "'");
        }
        if ($data['menu_type'] == 'cms') {

            $this->db->query("update " . DB_PREFIX . "`seo_url`  set menu_id='" . (int) $menu_id . "' WHERE `query` = 'information_id=" . (int) $data['information_id'] . "'");

            $this->db->query("DELETE FROM " . DB_PREFIX . "seo_url WHERE menu_id='" . (int) $menu_id . "' and `query` != 'information_id=" . (int) $data['information_id'] . "'");
        } elseif ($data['menu_type'] == 'custom') {

            $this->db->query("update " . DB_PREFIX . "`seo_url` set menu_id='' WHERE menu_id='" . (int) $menu_id . "' and `query` like '%information_id=%'");

            $this->db->query("DELETE FROM " . DB_PREFIX . "seo_url WHERE menu_id='" . (int) $menu_id . "'");

            // SEO URL
            $store_id = $this->config->get('config_store_id') ? $this->config->get('config_store_id') : 0;
            if (isset($data['seo_url'])) {
                foreach ($data['seo_url'] as $language_id => $value) {
                    $this->db->query("INSERT INTO " . DB_PREFIX . "seo_url SET store_id = '" . (int) $store_id . "', language_id = '" . (int) $language_id . "', "
                            . "query = '" . $value['query'] . "', "
                            . "keyword = '" . $this->db->escape($value['keyword']) . "', "
                            . "menu_id = '" . (int) $menu_id . "'");
                }
            }
        }
    }

    public function deleteMenu($menu_id) {
        $this->db->query("DELETE FROM `" . DB_PREFIX . "menu` WHERE menu_id = '" . (int) $menu_id . "'");
        $this->db->query("DELETE FROM `" . DB_PREFIX . "menu_description` WHERE menu_id = '" . (int) $menu_id . "'");
        $this->db->query("Update " . DB_PREFIX . "`seo_url` set menu_id='' WHERE menu_id='" . (int) $menu_id . "' and `query` like '%information_id=%'");
        $this->db->query("DELETE FROM `" . DB_PREFIX . "seo_url` WHERE query = 'menu_id=" . (int) $menu_id . "'");

        $this->cache->delete('menu');
    }

    public function getMenu($menu_id) {
        $query = $this->db->query("SELECT DISTINCT * FROM " . DB_PREFIX . "menu WHERE menu_id = '" . (int) $menu_id . "'");

        return $query->row;
    }

    public function getMenus($data = array()) {
        if ($data) {
            $sql = "SELECT * FROM " . DB_PREFIX . "menu m LEFT JOIN " . DB_PREFIX . "menu_description md ON (m.menu_id = md.menu_id) WHERE md.language_id = '" . (int) $this->config->get('config_language_id') . "'";

            $sort_data = array(
                'md.title',
                'm.sort_order'
            );

            if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
                $sql .= " ORDER BY " . $data['sort'];
            } else {
                $sql .= " ORDER BY md.title";
            }

            if (isset($data['order']) && ($data['order'] == 'DESC')) {
                $sql .= " DESC";
            } else {
                $sql .= " ASC";
            }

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
        } else {
            $menu_data = $this->cache->get('menu.' . (int) $this->config->get('config_language_id'));

            if (!$menu_data) {
                $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "menu m LEFT JOIN " . DB_PREFIX . "menu_description md ON (m.menu_id = md.menu_id) WHERE md.language_id = '" . (int) $this->config->get('config_language_id') . "' ORDER BY md.title");

                $menu_data = $query->rows;

                $this->cache->set('menu.' . (int) $this->config->get('config_language_id'), $menu_data);
            }

            return $menu_data;
        }
    }

    public function getInformations($data = array()) {

        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "information i LEFT JOIN " . DB_PREFIX . "information_description id ON (i.information_id = id.information_id) WHERE id.language_id = '" . (int) $this->config->get('config_language_id') . "' and i.status='1' ORDER BY id.title");

        $menu_data = $query->rows;

        return $menu_data;
    }

    public function getMenuDescriptions($menu_id) {
        $menu_description_data = array();

        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "menu_description WHERE menu_id = '" . (int) $menu_id . "'");

        foreach ($query->rows as $result) {
            $menu_description_data[$result['language_id']] = array(
                'title' => $result['title'],
                'description' => $result['description'],
                'meta_title' => $result['meta_title'],
                'meta_description' => $result['meta_description'],
                'meta_keyword' => $result['meta_keyword']
            );
        }

        return $menu_description_data;
    }

    public function getMenuSeoUrls($menu_id) {
        $menu_seo_url_data = array();

        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "seo_url WHERE menu_id='" . (int) $menu_id . "'");

        foreach ($query->rows as $result) {
            $menu_seo_url_data[$result['language_id']]['keyword'] = $result['keyword'];
            $menu_seo_url_data[$result['language_id']]['query'] = $result['query'];
        }

        return $menu_seo_url_data;
    }

    public function getTotalMenus() {
        $query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "menu");

        return $query->row['total'];
    }

    public function getInformationId($menu_id) {
        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "`seo_url` where menu_id='" . $menu_id . "' and query like '%information_id=%'");
        return str_replace("information_id=", "", $query->row['query']);
    }
    public function parentMenus(){

          $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "menu m JOIN " . DB_PREFIX . "menu_description md ON (m.menu_id = md.menu_id) WHERE md.language_id = '" . (int) $this->config->get('config_language_id') . "' and m.status='1' and m.parent_id='0' ORDER BY md.title");

        return$query->rows;
    }

}
