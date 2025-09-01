<?php

class ModelBlogsBlogs extends Model {

    public function addBlog($data) {
        $this->db->query("INSERT INTO " . DB_PREFIX . "blog SET "
                . " sort_order = '" . (int) $data['sort_order'] . "', "
                . " image= '" . (string) $data['image'] . "',"
                . " banner_image= '" . (string) $data['banner_image'] . "',"
                . " author= '" . (string) $data['author'] . "',"
                . " blogcat_id= '" . $data['blogcat_id'] . "',"
                . " date= '" . $data['date'] . "',"
                . " repittation= '" . (string) $data['repittation'] . "',"
                . " status = '" . (int) $data['status'] . "'");

        $blog_id = $this->db->getLastId();

        foreach ($data['blog_description'] as $language_id => $value) {
            $this->db->query("INSERT INTO " . DB_PREFIX . "blog_description SET blog_id = '" . (int) $blog_id . "', language_id = '" . (int) $language_id . "', title = '" . $this->db->escape($value['title']) . "', meta_title = '" . $this->db->escape($value['meta_title']) . "', description = '" . $this->db->escape($value['description']) . "', meta_description = '" . $this->db->escape($value['meta_description']) . "', meta_keyword = '" . $this->db->escape($value['meta_keyword']) . "'");
        }

        // SEO URL
        if (isset($data['blog_seo_url'])) {
            foreach ($data['blog_seo_url'] as $store_id => $language) {
                foreach ($language as $language_id => $keyword) {
                    if (!empty($keyword)) {
                        $this->db->query("INSERT INTO " . DB_PREFIX . "seo_url SET store_id = '" . (int) $store_id . "', language_id = '" . (int) $language_id . "', query = 'blog_id=" . (int) $blog_id . "', keyword = '" . $this->db->escape($keyword) . "'");
                    }
                }
            }
        }

        $this->cache->delete('blog');

        return $blog_id;
    }

    public function editBlog($blog_id, $data) {
       
        $this->db->query("UPDATE " . DB_PREFIX . "blog SET "
                . " sort_order = '" . (int) $data['sort_order'] . "', "
                . " image= '" . (string) $data['image'] . "',"
                . " banner_image= '" . (string) $data['banner_image'] . "',"
                . " author= '" . (string) $data['author'] . "',"
                . " blogcat_id= '" . $data['blogcat_id'] . "',"
                . " date= '" . $data['date'] . "',"
                . " repittation= '" . $data['repittation'] . "',"
                . "status = '" . (int) $data['status'] . "' WHERE blog_id = '" . (int) $blog_id . "'");

        $this->db->query("DELETE FROM " . DB_PREFIX . "blog_description WHERE blog_id = '" . (int) $blog_id . "'");

        $this->db->query("DELETE FROM " . DB_PREFIX . "seo_url WHERE query = 'blog_id=" . (int) $blog_id . "'");

        foreach ($data['blog_description'] as $language_id => $value) {
            $this->db->query("INSERT INTO " . DB_PREFIX . "blog_description SET blog_id = '" . (int) $blog_id . "', language_id = '" . (int) $language_id . "', title = '" . $this->db->escape($value['title']) . "', description = '" . $this->db->escape($value['description']) . "',  meta_title = '" . $this->db->escape($value['meta_title']) . "', meta_description = '" . $this->db->escape($value['meta_description']) . "', meta_keyword = '" . $this->db->escape($value['meta_keyword']) . "'");
        }

        // SEO URL
        if (isset($data['blog_seo_url'])) {
            foreach ($data['blog_seo_url'] as $store_id => $language) {
                foreach ($language as $language_id => $keyword) {
                    if (!empty($keyword)) {
                        $this->db->query("INSERT INTO " . DB_PREFIX . "seo_url SET store_id = '" . (int) $store_id . "', language_id = '" . (int) $language_id . "', query = 'blog_id=" . (int) $blog_id . "', keyword = '" . $this->db->escape($keyword) . "'");
                    }
                }
            }
        }

        $this->cache->delete('blog');
    }

    public function deleteBlog($blog_id) {
     
        $this->db->query("DELETE FROM `" . DB_PREFIX . "blog` WHERE blog_id = '" . (int) $blog_id . "'");
        $this->db->query("DELETE FROM `" . DB_PREFIX . "blog_description` WHERE blog_id = '" . (int) $blog_id . "'");
        $this->db->query("DELETE FROM `" . DB_PREFIX . "seo_url` WHERE query = 'blog_id=" . (int) $blog_id . "'");

        $this->cache->delete('blog');
    }

    public function getBlog($blog_id) {
        $query = $this->db->query("SELECT DISTINCT * FROM " . DB_PREFIX . "blog WHERE blog_id = '" . (int) $blog_id . "'");

        return $query->row;
    }

    public function getBlogs($data = array()) {
        if ($data) {
            $sql = "SELECT b.*, bd.*, bcd.title as category FROM " . DB_PREFIX . "blog b LEFT JOIN " . DB_PREFIX . "blog_description bd ON (b.blog_id = bd.blog_id) LEFT JOIN " . DB_PREFIX . "blogcat_description bcd ON (b.blogcat_id = bcd.blogcat_id) WHERE bd.language_id = '" . (int) $this->config->get('config_language_id') . "'";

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
            $blog_data = $this->cache->get('blog.' . (int) $this->config->get('config_language_id'));

            if (!$blog_data) {
                $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "blog i LEFT JOIN " . DB_PREFIX . "blog_description bd ON (b.blog_id = bd.blog_id) WHERE bd.language_id = '" . (int) $this->config->get('config_language_id') . "' ORDER BY bd.title");

                $blog_data = $query->rows;

                $this->cache->set('blog.' . (int) $this->config->get('config_language_id'), $blog_data);
            }

            return $blog_data;
        }
    }

    public function getBlogDescriptions($blog_id) {
        $blog_description_data = array();

        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "blog_description WHERE blog_id = '" . (int) $blog_id . "'");

        foreach ($query->rows as $result) {
            $blog_description_data[$result['language_id']] = array(
                'title' => $result['title'],
                'description' => $result['description'],
                'meta_title' => $result['meta_title'],
                'meta_description' => $result['meta_description'],
                'meta_keyword' => $result['meta_keyword']
            );
        }
        $query_seo = $this->db->query("select * from `" . DB_PREFIX . "seo_url` where query = 'blog_id=" . (int) $blog_id . "'");
        foreach ($query_seo->rows as $result) {
            $blog_description_data[$result['language_id']]['keyword'] = $result['keyword'];
        }
        return $blog_description_data;
    }

    public function getTotalBlogs() {
        $query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "blog");

        return $query->row['total'];
    }

    public function getBlogSeoUrls($blog_id) {
        $blog_seo_url_data = array();

        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "seo_url WHERE query = 'blog_id=" . (int) $blog_id . "'");

        foreach ($query->rows as $result) {
            $blog_seo_url_data[$result['store_id']][$result['language_id']] = $result['keyword'];
        }

        return $blog_seo_url_data;
    }

}
