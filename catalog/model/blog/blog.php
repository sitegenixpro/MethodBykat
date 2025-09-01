<?php

class ModelBlogBlog extends Model {

    public function latestBlogs() {
        $query = $this->db->query("select * from `" . DB_PREFIX . "blog` b join " . DB_PREFIX . "blog_description bd on b.blog_id=bd.blog_id where b.status='1' and bd.language_id = '" . (int) $this->config->get('config_language_id') . "' order by b.sort_order ASC,b.blog_id desc  limit 6");
        return $query->rows;
    }


    public function getnutrition() {  
        $category_description_data = array();

        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "nutritions");

        foreach ($query->rows as $result) {
            
            $category_description_data1[] = array(
                'image'      => $this->model_tool_image->resize($result['image'], 350, 337),
                'image1'      => $this->model_tool_image->resize($result['image1'], 350, 337),
            );
        }

        return $category_description_data1;
    }

    public function allBlogs($data) {
        $sql = "select * from `" . DB_PREFIX . "blog` b join " . DB_PREFIX . "blog_description bd on b.blog_id=bd.blog_id where b.status='1' and bd.language_id = '" . (int) $this->config->get('config_language_id') . "'";
        if (!empty((int) $data['category_id'])) {
            $sql .= " and b.blogcat_id='" . (int) $data['category_id'] . "'";
        }
        $sql .= " order by b.sort_order ASC,b.blog_id DESC ";
        if (isset($data['start']) || isset($data['limit'])) {
            if ($data['start'] < 0) {
                $data['start'] = 0;
            }

            if ($data['limit'] < 1) {
                $data['limit'] = 12;
            }

            $sql .= " LIMIT " . (int) $data['start'] . "," . (int) $data['limit'];
        }
        $query = $this->db->query($sql);

        return $query->rows;
    }


     public function allnutritions($data) { 
        $sql = "select * from `" . DB_PREFIX . "nutritions` where status='1' and language_id = '" . (int) $this->config->get('config_language_id') . "'";
        if (!empty((int) $data['category_id'])) {
            $sql .= " and catid='" . (int) $data['category_id'] . "'";
        }
        $sql .= " order by sort_order ASC ";
        if (isset($data['start']) || isset($data['limit'])) {
            if ($data['start'] < 0) {
                $data['start'] = 0;
            }

            if ($data['limit'] < 1) {
                $data['limit'] = 12; 
            }

            $sql .= " LIMIT " . (int) $data['start'] . "," . (int) $data['limit'];
        }
        $query = $this->db->query($sql);

        return $query->rows;
    }

    public function getBlog($block_id) {
        $sql = "select * from `" . DB_PREFIX . "blog` b join " . DB_PREFIX . "blog_description bd on b.blog_id=bd.blog_id where b.status='1' and bd.language_id = '" . (int) $this->config->get('config_language_id') . "' and b.blog_id='" . $block_id . "'";
        $query = $this->db->query($sql);
        return $query->row;
    }

    public function totalBlogs($data) {
        $sql = "select count(*) as total from `" . DB_PREFIX . "blog` where status=1";
        if (!empty((int) $data['category_id'])) {
            $sql .= " and blogcat_id='" . (int) $data['category_id'] . "'";
        }

        $query = $this->db->query($sql);

        return $query->row['total'];
    }


     public function totalNutritions($data) {
        $sql = "select count(*) as total from `" . DB_PREFIX . "nutritions` where status=1";
        if (!empty((int) $data['category_id'])) {
            $sql .= " and catid ='" . (int) $data['category_id'] . "'";
        }

        $query = $this->db->query($sql);

        return $query->row['total'];
    }

    public function blogsByCategory($blogcat_id, $data = '') {
        $sql = "select * from `" . DB_PREFIX . "blog` b join `" . DB_PREFIX . "blog_description` bd on b.blog_id=bd.blog_id where b.status='1' and b.blogcat_id='" . (int) $blogcat_id . "' and bd.language_id = '" . (int) $this->config->get('config_language_id') . "' ";
        if (isset($data['blog_id'])) {
            $sql .= " and b.blog_id!='" . $data['blog_id'] . "' ";
        }
        if (isset($data['order'])) {
            $sql .= "order by " . $data['order'];
        }
        if (isset($data['start']) || isset($data['limit'])) {
            if ($data['start'] < 0) {
                $data['start'] = 0;
            }

            if ($data['limit'] < 1) {
                $data['limit'] = 12;
            }

            $sql .= " LIMIT " . (int) $data['start'] . "," . (int) $data['limit'];
        }

        $query = $this->db->query($sql);
        return $query->rows;
    }

    public function getTotalBlogsByCategory($blogcat_id) {
        $query = $this->db->query("select count(*) as total from `" . DB_PREFIX . "blog` where blogcat_id='" . (int) $blogcat_id . "' and status=1");

        return $query->row['total'];
    }

    public function keyword($blog_id) {

        $query = $this->db->query("select * from `" . DB_PREFIX . "seo_url` where query = 'blog_id=" . (int) $blog_id . "' and language_id = '" . (int) $this->config->get('config_language_id') . "' limit 1");

        return $query->row['keyword'];
    }

}
