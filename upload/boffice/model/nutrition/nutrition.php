<?php

class ModelNutritionNutrition extends Model {

    public function addNutrition($data) {
        $this->db->query("INSERT INTO " . DB_PREFIX . "nutrition SET "
                . " sort_order = '" . (int) $data['sort_order'] . "', "
                . " image= '" . (string) $data['image'] . "',"
                . " banner_image= '" . (string) $data['banner_image'] . "',"
                . " author= '" . (string) $data['author'] . "',"
                . " date= '" . $data['date'] . "',"
                . " repittation= '" . (string) $data['repittation'] . "',"
                . " status = '" . (int) $data['status'] . "'");

        $nutrition_id = $this->db->getLastId();

        foreach ($data['nutrition_description'] as $language_id => $value) {
            $this->db->query("INSERT INTO " . DB_PREFIX . "nutrition_description SET nutrition_id = '" . (int) $nutrition_id . "', language_id = '" . (int) $language_id . "', title = '" . $this->db->escape($value['title']) . "', meta_title = '" . $this->db->escape($value['meta_title']) . "', description = '" . $this->db->escape($value['description']) . "', meta_description = '" . $this->db->escape($value['meta_description']) . "', meta_keyword = '" . $this->db->escape($value['meta_keyword']) . "'");
        }

        // SEO URL
        if (isset($data['nutrition_seo_url'])) {
            foreach ($data['nutrition_seo_url'] as $store_id => $language) {
                foreach ($language as $language_id => $keyword) {
                    if (!empty($keyword)) {
                        $this->db->query("INSERT INTO " . DB_PREFIX . "seo_url SET store_id = '" . (int) $store_id . "', language_id = '" . (int) $language_id . "', query = 'nutrition_id=" . (int) $nutrition_id . "', keyword = '" . $this->db->escape($keyword) . "'");
                    }
                }
            }
        }

        $this->cache->delete('nutrition');

        return $nutrition_id;
    }

    public function editnutrition($nutrition_id, $data) {
       
        $this->db->query("UPDATE " . DB_PREFIX . "nutrition SET "
                . " sort_order = '" . (int) $data['sort_order'] . "', "
                . " image= '" . (string) $data['image'] . "',"
                . " banner_image= '" . (string) $data['banner_image'] . "',"
                . " author= '" . (string) $data['author'] . "',"
                . " date= '" . $data['date'] . "',"
                . " repittation= '" . $data['repittation'] . "',"
                . "status = '" . (int) $data['status'] . "' WHERE nutrition_id = '" . (int) $nutrition_id . "'");

        $this->db->query("DELETE FROM " . DB_PREFIX . "nutrition_description WHERE nutrition_id = '" . (int) $nutrition_id . "'");

        $this->db->query("DELETE FROM " . DB_PREFIX . "seo_url WHERE query = 'nutrition_id=" . (int) $nutrition_id . "'");

        foreach ($data['nutrition_description'] as $language_id => $value) {
            $this->db->query("INSERT INTO " . DB_PREFIX . "nutrition_description SET nutrition_id = '" . (int) $nutrition_id . "', language_id = '" . (int) $language_id . "', title = '" . $this->db->escape($value['title']) . "', description = '" . $this->db->escape($value['description']) . "',  meta_title = '" . $this->db->escape($value['meta_title']) . "', meta_description = '" . $this->db->escape($value['meta_description']) . "', meta_keyword = '" . $this->db->escape($value['meta_keyword']) . "'");
        }

        // SEO URL
        if (isset($data['nutrition_seo_url'])) {
            foreach ($data['nutrition_seo_url'] as $store_id => $language) {
                foreach ($language as $language_id => $keyword) {
                    if (!empty($keyword)) {
                        $this->db->query("INSERT INTO " . DB_PREFIX . "seo_url SET store_id = '" . (int) $store_id . "', language_id = '" . (int) $language_id . "', query = 'nutrition_id=" . (int) $nutrition_id . "', keyword = '" . $this->db->escape($keyword) . "'");
                    }
                }
            }
        }

        $this->cache->delete('nutrition');
    }

    public function deleteNutrition($nutrition_id) {
     
        $this->db->query("DELETE FROM `" . DB_PREFIX . "nutrition` WHERE nutrition_id = '" . (int) $nutrition_id . "'");
        $this->db->query("DELETE FROM `" . DB_PREFIX . "nutrition_description` WHERE nutrition_id = '" . (int) $nutrition_id . "'");
        $this->db->query("DELETE FROM `" . DB_PREFIX . "seo_url` WHERE query = 'nutrition_id=" . (int) $nutrition_id . "'");

        $this->cache->delete('nutrition');
    }

    public function getNutrition($nutrition_id) {
        $query = $this->db->query("SELECT DISTINCT * FROM " . DB_PREFIX . "nutrition WHERE nutrition_id = '" . (int) $nutrition_id . "'");
        return $query->row;
    }

    public function getNutritions($data = array()) {
        if ($data) {
            $sql = "SELECT b.*, bd.*, bcd.title as category FROM " . DB_PREFIX . "nutrition b LEFT JOIN " . DB_PREFIX . "nutrition_description bd ON (b.nutrition_id = bd.nutrition_id) LEFT JOIN " . DB_PREFIX . "nutritioncat_description bcd ON (b.nutritioncat_id = bcd.nutritioncat_id) WHERE bd.language_id = '" . (int) $this->config->get('config_language_id') . "'";
            // echo $sql;exit;
            $sort_data = array(
                'bd.title',
                'b.sort_order'
            );

            if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
                $sql .= " ORDER BY " . $data['sort'];
            } else {
                $sql .= " ORDER BY bd.title";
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
            $nutrition_data = $this->cache->get('nutrition.' . (int) $this->config->get('config_language_id'));

            if (!$nutrition_data) {
                $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "nutrition i LEFT JOIN " . DB_PREFIX . "nutrition_description bd ON (b.nutrition_id = bd.nutrition_id) WHERE bd.language_id = '" . (int) $this->config->get('config_language_id') . "' ORDER BY bd.title");

                $nutrition_data = $query->rows;

                $this->cache->set('nutrition.' . (int) $this->config->get('config_language_id'), $nutrition_data);
            }

            return $nutrition_data;
        }
    }

    public function getNutritionDescriptions($nutrition_id) {
        $nutrition_description_data = array();

        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "nutrition_description WHERE nutrition_id = '" . (int) $nutrition_id . "'");

        foreach ($query->rows as $result) {
            $nutrition_description_data[$result['language_id']] = array(
                'title' => $result['title'],
                'description' => $result['description'],
                'meta_title' => $result['meta_title'],
                'meta_description' => $result['meta_description'],
                'meta_keyword' => $result['meta_keyword']
            );
        }
        $query_seo = $this->db->query("select * from `" . DB_PREFIX . "seo_url` where query = 'nutrition_id=" . (int) $nutrition_id . "'");
        foreach ($query_seo->rows as $result) {
            $nutrition_description_data[$result['language_id']]['keyword'] = $result['keyword'];
        }
        return $nutrition_description_data;
    }

    public function getTotalNutrition() {
        $query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "nutrition");

        return $query->row['total'];
    }

    public function getNutritionSeoUrls($nutrition_id) {
        $nutrition_seo_url_data = array();

        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "seo_url WHERE query = 'nutrition_id=" . (int) $nutrition_id . "'");

        foreach ($query->rows as $result) {
            $nutrition_seo_url_data[$result['store_id']][$result['language_id']] = $result['keyword'];
        }

        return $nutrition_seo_url_data;
    }

}
