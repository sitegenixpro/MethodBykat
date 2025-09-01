<?php

class ModelBlogsBlogcats extends Model {

    public function addBlogcat($data) {
        $this->db->query("INSERT INTO " . DB_PREFIX . "blogcat SET "
                . "sort_order = '" . (int) $data['sort_order'] . "', "
                . "image= '" . (string) $data['image'] . "',"
                . " status = '" . (int) $data['status'] . "'");

        $blogcat_id = $this->db->getLastId();

        foreach ($data['blogcat_description'] as $language_id => $value) {
            $this->db->query("INSERT INTO " . DB_PREFIX . "blogcat_description SET blogcat_id = '" . (int) $blogcat_id . "', language_id = '" . (int) $language_id . "', title = '" . $this->db->escape($value['title']) . "', meta_title = '" . $this->db->escape($value['meta_title']) . "',description = '" . $this->db->escape($value['description']) . "', meta_description = '" . $this->db->escape($value['meta_description']) . "', meta_keyword = '" . $this->db->escape($value['meta_keyword']) . "'");
        }

        // SEO URL
        if (isset($data['blogcat_seo_url'])) {
            foreach ($data['blogcat_seo_url'] as $store_id => $language) {
                foreach ($language as $language_id => $keyword) {
                    if (!empty($keyword)) {
                        $this->db->query("INSERT INTO " . DB_PREFIX . "seo_url SET store_id = '" . (int) $store_id . "', language_id = '" . (int) $language_id . "', query = 'blogcat_id=" . (int) $blogcat_id . "', keyword = '" . $this->db->escape($keyword) . "'");
                    }
                }
            }
        }
        $this->cache->delete('blogcat');

        return $blogcat_id;
    }

    public function editBlogcat($blogcat_id, $data) {
        $this->db->query("UPDATE " . DB_PREFIX . "blogcat SET sort_order = '" . (int) $data['sort_order'] . "', image= '" . (string) $data['image'] . "', status = '" . (int) $data['status'] . "' WHERE blogcat_id = '" . (int) $blogcat_id . "'");

        $this->db->query("DELETE FROM " . DB_PREFIX . "blogcat_description WHERE blogcat_id = '" . (int) $blogcat_id . "'");

        $this->db->query("DELETE FROM " . DB_PREFIX . "seo_url WHERE query = 'blogcat_id=" . (int) $blogcat_id . "'");

        foreach ($data['blogcat_description'] as $language_id => $value) {
            $this->db->query("INSERT INTO " . DB_PREFIX . "blogcat_description SET blogcat_id = '" . (int) $blogcat_id . "', language_id = '" . (int) $language_id . "', title = '" . $this->db->escape($value['title']) . "', meta_title = '" . $this->db->escape($value['meta_title']) . "',description = '" . $this->db->escape($value['description']) . "',  meta_description = '" . $this->db->escape($value['meta_description']) . "', meta_keyword = '" . $this->db->escape($value['meta_keyword']) . "'");
        }
        // SEO URL
        if (isset($data['blogcat_seo_url'])) {
            foreach ($data['blogcat_seo_url'] as $store_id => $language) {
                foreach ($language as $language_id => $keyword) {
                    if (!empty($keyword)) {
                        $this->db->query("INSERT INTO " . DB_PREFIX . "seo_url SET store_id = '" . (int) $store_id . "', language_id = '" . (int) $language_id . "', query = 'blogcat_id=" . (int) $blogcat_id . "', keyword = '" . $this->db->escape($keyword) . "'");
                    }
                }
            }
        }

        $this->cache->delete('blogcat');
    }

    public function deleteBlogcat($blogcat_id) {
        $this->db->query("DELETE FROM `" . DB_PREFIX . "blogcat` WHERE blogcat_id = '" . (int) $blogcat_id . "'");
        $this->db->query("DELETE FROM `" . DB_PREFIX . "blogcat_description` WHERE blogcat_id = '" . (int) $blogcat_id . "'");
        $this->db->query("DELETE FROM `" . DB_PREFIX . "seo_url` WHERE query = 'blogcat_id=" . (int) $blogcat_id . "'");

        $this->cache->delete('blogcat');
    }

    public function getBlogcat($blogcat_id) {
        $query = $this->db->query("SELECT DISTINCT * FROM " . DB_PREFIX . "blogcat WHERE blogcat_id = '" . (int) $blogcat_id . "'");

        return $query->row;
    }

    public function getBlogcats($data = array()) {
        if ($data) {
            $sql = "SELECT * FROM " . DB_PREFIX . "blogcat bc LEFT JOIN " . DB_PREFIX . "blogcat_description bcd ON (bc.blogcat_id = bcd.blogcat_id) WHERE bcd.language_id = '" . (int) $this->config->get('config_language_id') . "'";

            $sort_data = array(
                'bcd.title',
                'bc.sort_order'
            );

            if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
                $sql .= " ORDER BY " . $data['sort'];
            } else {
                $sql .= " ORDER BY bcd.title";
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
            $blogcat_data = $this->cache->get('blogcat.' . (int) $this->config->get('config_language_id'));

            if (!$blogcat_data) {

                $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "blogcat bc LEFT JOIN " . DB_PREFIX . "blogcat_description bcd ON (bc.blogcat_id = bcd.blogcat_id) WHERE bcd.language_id = '" . (int) $this->config->get('config_language_id') . "' ORDER BY bcd.title");

                $blogcat_data = $query->rows;

                $this->cache->set('blogcat.' . (int) $this->config->get('config_language_id'), $blogcat_data);
            }

            return $blogcat_data;
        }
    }

    public function getBlogcatSeoUrls($blogcat_id) {
        $blogcat_seo_url_data = array();

        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "seo_url WHERE query = 'blogcat_id=" . (int) $blogcat_id . "'");

        foreach ($query->rows as $result) {
            $blogcat_seo_url_data[$result['store_id']][$result['language_id']] = $result['keyword'];
        }

        return $blogcat_seo_url_data;
    }

    public function getBlogcatDescriptions($blogcat_id) {
        $blogcat_description_data = array();

        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "blogcat_description WHERE blogcat_id = '" . (int) $blogcat_id . "'");

        foreach ($query->rows as $result) {
            $blogcat_description_data[$result['language_id']] = array(
                'title' => $result['title'],
                'description' => $result['description'],
                'meta_title' => $result['meta_title'],
                'meta_description' => $result['meta_description'],
                'meta_keyword' => $result['meta_keyword']
            );
        }
        $query_seo = $this->db->query("select * from `" . DB_PREFIX . "seo_url` where query = 'blogcat_id=" . (int) $blogcat_id . "'");
        foreach ($query_seo->rows as $result) {
            $blogcat_description_data[$result['language_id']]['keyword'] = $result['keyword'];
        }
        return $blogcat_description_data;
    }

    public function getTotalBlogcats() {
        $query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "blogcat");

        return $query->row['total'];
    }

    public function getBlogcatStores($blogcat_id) {
        $blogcat_store_data = array();

        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "blogcat_to_store WHERE blogcat_id = '" . (int) $blogcat_id . "'");

        foreach ($query->rows as $result) {
            $blogcat_store_data[] = $result['store_id'];
        }

        return $blogcat_store_data;
    }

}
