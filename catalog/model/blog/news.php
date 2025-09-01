<?php

class ModelCmsNews extends Model {

    public function latestNews() {
        $query = $this->db->query("select * from `" . DB_PREFIX . "news` n join news_description nd on n.news_id=nd.news_id where nd.language_id = '" . (int) $this->config->get('config_language_id') . "' limit 6");
        return $query->rows;
    }

    public function allNews($data) {
        $sql = "select * from `" . DB_PREFIX . "news` n join news_description nd on n.news_id=nd.news_id where nd.language_id = '" . (int) $this->config->get('config_language_id') . "' ";
       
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

    public function getNews($news_id) {
        $sql = "select * from `" . DB_PREFIX . "news` n join news_description nd on n.news_id=nd.news_id where nd.language_id = '" . (int) $this->config->get('config_language_id') . "' and n.news_id='" . $news_id . "'";
        $query = $this->db->query($sql);
        return $query->row;
    }

    public function totalNews() {
        $query = $this->db->query("select count(*) as total from `" . DB_PREFIX . "news` where status=1");

        return $query->row['total'];
    }

    public function keyword($news_id) {

        $query = $this->db->query("select * from `" . DB_PREFIX . "seo_url` where query = 'news_id=" . (int) $news_id . "' and language_id = '" . (int) $this->config->get('config_language_id') . "' limit 1");

        return $query->row['keyword'];
    }

}
