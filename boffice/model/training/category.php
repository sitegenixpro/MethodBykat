<?php

class ModelTrainingCategory extends Model {

    public function addCategory($data) {
        $show_page = implode(',', $data['show_on_page']);
        $this->db->query("INSERT INTO " . DB_PREFIX . "training_category SET "
                . "sort_order = '" . (int) $data['sort_order'] . "', "
                . "image= '" . (string) $data['image'] . "',"
                . " status = '" . (int) $data['status'] . "' , "
                . " show_on_page = '" .  $show_page . "' ,
                "  
                . " show_on_app = '" .  $data['show_on_app'] . "',"
                . " show_on_app_vl = '" .  $data['show_on_app_vl'] . "'
                "  
            );

        $training_category_id = $this->db->getLastId();

        foreach ($data['training_category_description'] as $language_id => $value) {
            $this->db->query("INSERT INTO " . DB_PREFIX . "training_category_description SET training_category_id = '" . (int) $training_category_id . "', language_id = '" . (int) $language_id . "', title = '" . $this->db->escape($value['title']) . "', meta_title = '" . $this->db->escape($value['meta_title']) . "',description = '" . $this->db->escape($value['description']) . "', meta_description = '" . $this->db->escape($value['meta_description']) . "', meta_keyword = '" . $this->db->escape($value['meta_keyword']) . "'");
        }

        $this->cache->delete('training_category');

        return $training_category_id;
    }

    public function editCategory($training_category_id, $data) {
        $show_page = implode(',', $data['show_on_page']);
        // echo "<pre>".print_r($show_page, true)."</pre>";
        // die();
        $this->db->query("UPDATE " . DB_PREFIX . "training_category SET sort_order = '" . (int) $data['sort_order'] . "', 
        image= '" . (string) $data['image'] . "', 
        status = '" . (int) $data['status'] . "' , 
        show_on_page = '" .  $show_page . "' , 
        show_on_app_vl = '" .  $data['show_on_app_vl'] . "' , 
        show_on_app = '" .  $data['show_on_app'] . "' WHERE training_category_id = '" . (int) $training_category_id . "'");

        $this->db->query("DELETE FROM " . DB_PREFIX . "training_category_description WHERE training_category_id = '" . (int) $training_category_id . "'");

        foreach ($data['training_category_description'] as $language_id => $value) {
            $this->db->query("INSERT INTO " . DB_PREFIX . "training_category_description SET training_category_id = '" . (int) $training_category_id . "', language_id = '" . (int) $language_id . "', title = '" . $this->db->escape($value['title']) . "', meta_title = '" . $this->db->escape($value['meta_title']) . "',description = '" . $this->db->escape($value['description']) . "',  meta_description = '" . $this->db->escape($value['meta_description']) . "', meta_keyword = '" . $this->db->escape($value['meta_keyword']) . "'");
        }

        $this->cache->delete('training_category');
    }

    public function deleteCategory($training_category_id) {
        $this->db->query("DELETE FROM `" . DB_PREFIX . "training_category` WHERE training_category_id = '" . (int) $training_category_id . "'");
        $this->db->query("DELETE FROM `" . DB_PREFIX . "training_category_description` WHERE training_category_id = '" . (int) $training_category_id . "'");
      
        $this->cache->delete('training_category');
    }

    public function getCategory($training_category_id) {
        $query = $this->db->query("SELECT DISTINCT * FROM " . DB_PREFIX . "training_category WHERE training_category_id = '" . (int) $training_category_id . "'");

        return $query->row;
    }

    public function getCategories($data = array()) {
        if ($data) {
            $sql = "SELECT * FROM " . DB_PREFIX . "training_category tc LEFT JOIN " . DB_PREFIX . "training_category_description tcd ON (tc.training_category_id = tcd.training_category_id) WHERE tcd.language_id = '" . (int) $this->config->get('config_language_id') . "'";

            $sort_data = array(
                'tcd.title',
                'tc.sort_order'
            );

            if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
                $sql .= " ORDER BY " . $data['sort'];
            } else {
                $sql .= " ORDER BY tcd.title";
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
            $training_category_data = $this->cache->get('training_category.' . (int) $this->config->get('config_language_id'));

            if (!$training_category_data) {

                $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "training_category tc LEFT JOIN " . DB_PREFIX . "training_category_description tcd ON (tc.training_category_id = tcd.training_category_id) WHERE tcd.language_id = '" . (int) $this->config->get('config_language_id') . "' ORDER BY tcd.title");

                $training_category_data = $query->rows;

                $this->cache->set('training_category.' . (int) $this->config->get('config_language_id'), $training_category_data);
            }

            return $training_category_data;
        }
    }

    public function getCategorySeoUrls($training_category_id) {
        $training_category_seo_url_data = array();

        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "seo_url WHERE query = 'training_category_id=" . (int) $training_category_id . "'");

        foreach ($query->rows as $result) {
            $training_category_seo_url_data[$result['store_id']][$result['language_id']] = $result['keyword'];
        }

        return $training_category_seo_url_data;
    }

    public function getCategoryDescriptions($training_category_id) {
        $training_category_description_data = array();

        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "training_category_description WHERE training_category_id = '" . (int) $training_category_id . "'");

        foreach ($query->rows as $result) {
            $training_category_description_data[$result['language_id']] = array(
                'title' => $result['title'],
                'description' => $result['description'],
                'meta_title' => $result['meta_title'],
                'meta_description' => $result['meta_description'],
                'meta_keyword' => $result['meta_keyword']
            );
        }
        $query_seo = $this->db->query("select * from `" . DB_PREFIX . "seo_url` where query = 'training_category_id=" . (int) $training_category_id . "'");
        foreach ($query_seo->rows as $result) {
            $training_category_description_data[$result['language_id']]['keyword'] = $result['keyword'];
        }
        return $training_category_description_data;
    }

    public function getTotalCategories() {
        $query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "training_category");

        return $query->row['total'];
    }

}
