<?php

class ModelTrainingLive extends Model {

    public function getVideo($live_id) {
        $sql = "SELECT v.*, vd.*, tcd.title as category FROM " . DB_PREFIX . "live_video v LEFT JOIN " . DB_PREFIX . "live_video_description vd ON (v.live_video_id = vd.live_video_id) LEFT JOIN " . DB_PREFIX . "training_category_description tcd ON (v.training_category_id = tcd.training_category_id) WHERE v.status='1' AND vd.language_id = '" . (int) $this->config->get('config_language_id') . "' and tcd.language_id = '" . (int) $this->config->get('config_language_id') . "' and v.live_video_id='" . $training_video_id . "'";

        $query = $this->db->query($sql);

        return $query->row;
    }

    public function getVideos($data = array()) {
        if ($data) {
            $sql = "SELECT v.*, vd.*, tcd.title as category FROM " . DB_PREFIX . "live_video v LEFT JOIN " . DB_PREFIX . "live_video_description vd ON (v.live_video_id = vd.live_video_id) LEFT JOIN " . DB_PREFIX . "live_category_description tcd ON (v.live_category_id = tcd.live_category_id) WHERE v.status='1' AND vd.language_id = '" . (int) $this->config->get('config_language_id') . "' and tcd.language_id = '" . (int) $this->config->get('config_language_id') . "'";
            if ($data['live_category_id']) {
                $sql .= " and v.live_category_id='" . $data['live_category_id'] . "'";
            } elseif ($data['weekly']) {
                $sql .= " and v.date between date_sub(now(),INTERVAL 2 WEEK) and now()";
            }
            
            $sort_data = array(
                'vd.title',
                'v.sort_order',
                'v.date'
            );

            if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
                $sql .= " ORDER BY " . $data['sort'];
            } else {
                $sql .= " ORDER BY v.live_video_id";
            }

            if (isset($data['order']) && ($data['order'] == 'DESC')) {
                $sql .= " DESC";
            } else {
                $sql .= " ASC";
            }
            $sql .= ', v.live_video_id DESC';
            if (isset($data['start']) || isset($data['limit'])) {
                if ($data['start'] < 0) {
                    $data['start'] = 0;
                }

                if ($data['limit'] < 1) {
                    $data['limit'] = 20;
                }

                $sql .= " LIMIT " . (int) $data['start'] . "," . (int) $data['limit'];
            }
            //echo $sql;

            $query = $this->db->query($sql);

            return $query->rows;
        } else {
            $live_data = $this->cache->get('live.' . (int) $this->config->get('config_language_id'));

            if (!$live_data) {
                $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "live_video v LEFT JOIN " . DB_PREFIX . "live_video_description vd ON (v.live_video_id = vd.live_video_id) WHERE vd.language_id = '" . (int) $this->config->get('config_language_id') . "' ORDER BY vd.title");

                $live_data = $query->rows;

                $this->cache->set('live.' . (int) $this->config->get('config_language_id'), $live_data);
            }

            return $live_data;
        }
    }

    public function getTotalVideos() {

        $sql = "SELECT COUNT(*) AS total FROM " . DB_PREFIX . "live_video WHERE status='1'";
        $query = $this->db->query($sql);

        return $query->row['total'];
    }

    // public function getCategories($page = '') {
      
    //     return $this->db->query("SELECT * FROM " . DB_PREFIX . "live_category tc LEFT JOIN " . DB_PREFIX . "live_category_description tcd ON (tc.live_category_id = tcd.live_category_id) WHERE tcd.language_id = '" . (int) $this->config->get('config_language_id') . "' and tc.status='1'
    //     AND show_on_page LIKE '%".$page."%'
    //     ORDER BY tc.sort_order ASC,tc.live_category_id DESC")->rows;
    // }

}
