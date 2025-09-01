<?php

class ModelBlogBlogcats extends Model {

    public function getCategories() {
        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "blogcat bc "
                . "LEFT JOIN " . DB_PREFIX . "blogcat_description bcd ON (bc.blogcat_id = bcd.blogcat_id) WHERE bcd.language_id = '" . (int) $this->config->get('config_language_id') . "' AND bc.status = '1' ORDER BY bc.sort_order, LCASE(bcd.title) ASC");

        return $query->rows;
    }

    


    public function getCategoriesnutritions() {
        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "category_nutrition  WHERE language_id = '" . (int) $this->config->get('config_language_id') . "' AND status = '1' ORDER BY sort_order ASC");

        return $query->rows;
    }
    public function getCategory($category_id) {
        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "blogcat bc "
                . "LEFT JOIN " . DB_PREFIX . "blogcat_description bcd ON (bc.blogcat_id = bcd.blogcat_id) WHERE bc.blogcat_id ='".$category_id."' and bcd.language_id = '" . (int) $this->config->get('config_language_id') . "' AND bc.status = '1' ORDER BY bc.sort_order, LCASE(bcd.title) ASC");

        return $query->row;
    }

    public function keyword($blogcat_id) {

        $query = $this->db->query("select * from `" . DB_PREFIX . "seo_url` where query = 'blogcat_id=" . (int) $blogcat_id . "' and language_id = '" . (int) $this->config->get('config_language_id') . "' limit 1");

          return $query->row['keyword'];
    }
    

}
