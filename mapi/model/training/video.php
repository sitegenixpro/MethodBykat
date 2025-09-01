<?php

class ModelTrainingVideo extends Model {

    public function getVideo($training_video_id) {
        $sql = "SELECT v.*, vd.*, tcd.title as category FROM " . DB_PREFIX . "training_video v LEFT JOIN " . DB_PREFIX . "training_video_description vd ON (v.training_video_id = vd.training_video_id) LEFT JOIN " . DB_PREFIX . "training_category_description tcd ON (v.training_category_id = tcd.training_category_id) WHERE v.status='1' AND vd.language_id = '" . (int) $this->config->get('config_language_id') . "' and tcd.language_id = '" . (int) $this->config->get('config_language_id') . "' and v.training_video_id='" . $training_video_id . "'";

        $query = $this->db->query($sql);

        return $query->row;
    }

    public function getVideos($data = array(),$id = '') {
        $where = " WHERE v.status='1' ";
         if($id !=''){
            $where .= " AND v.training_category_id = '".$id."'";
         }
        
        
        if ($data) {
            $sql = "SELECT v.*, vd.*,tc.show_on_app,tc.show_on_app_vl, tcd.title as category FROM " . DB_PREFIX . "training_video v 
            LEFT JOIN " . DB_PREFIX . "training_video_description vd ON (v.training_video_id = vd.training_video_id)
            LEFT JOIN " . DB_PREFIX . "training_category tc ON (v.training_category_id = tc.training_category_id)
            LEFT JOIN " . DB_PREFIX . "training_category_description tcd ON (v.training_category_id = tcd.training_category_id) ". $where . " AND vd.language_id = '" . (int) $this->config->get('config_language_id') . "' and tcd.language_id = '" . (int) $this->config->get('config_language_id') . "'";
         
            //$sql .= $where;
            if ($data['training_category_id']) {
                $sql .= " and v.training_category_id='" . $data['training_category_id'] . "'";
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
                $sql .= " ORDER BY v.sort_order";
            }

            if (isset($data['order']) && ($data['order'] == 'DESC')) {
                $sql .= " DESC";
            } else {
                $sql .= " ASC";
            }
            $sql .= " ,v.training_video_id DESC ";

            if (isset($data['start']) || isset($data['limit'])) {
                if ($data['start'] < 0) {
                    $data['start'] = 0;
                }

                if ($data['limit'] < 1) {
                    $data['limit'] = 20;
                }

                $sql .= " LIMIT " . (int) $data['start'] . "," . (int) $data['limit'];
            } //echo $sql; exit;
            $query = $this->db->query($sql);

            return $query->rows;
        } else {
            $video_data = $this->cache->get('video.' . (int) $this->config->get('config_language_id'));

            if (!$video_data) {
                $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "training_video v LEFT JOIN " . DB_PREFIX . "training_video_description vd ON (v.training_video_id = vd.training_video_id) WHERE vd.language_id = '" . (int) $this->config->get('config_language_id') . "' ORDER BY vd.title");

                $video_data = $query->rows;

                $this->cache->set('video.' . (int) $this->config->get('config_language_id'), $video_data);
            }

            return $video_data;
        }
    }

    public function getTotalVideos($data = array()) {
        $sql = "SELECT COUNT(*) AS total FROM " . DB_PREFIX . "training_video WHERE status='1' ";
        if ($data['training_category_id']) {
            $sql .= " and training_category_id='" . $data['training_category_id'] . "'";
        } elseif ($data['weekly']) {
            $sql .= " and date between date_sub(now(),INTERVAL 2 WEEK) and now()";
        }
        $query = $this->db->query($sql);

        return $query->row['total'];
    }

    public function getCategories() {

        //return $this->db->query("SELECT * FROM " . DB_PREFIX . "training_category tc LEFT JOIN " . DB_PREFIX . "training_category_description tcd ON (tc.training_category_id = tcd.training_category_id) WHERE tcd.language_id = '" . (int) $this->config->get('config_language_id') . "' and tc.status='1' and tc.show_on_app = 1  ORDER BY tc.sort_order ASC,tc.training_category_id DESC")->rows;
        return $this->db->query("SELECT * FROM " . DB_PREFIX . "training_category tc LEFT JOIN " . DB_PREFIX . "training_category_description tcd ON (tc.training_category_id = tcd.training_category_id) WHERE tcd.language_id = '" . (int) $this->config->get('config_language_id') . "' and tc.status='1'  ORDER BY tc.sort_order ASC,tc.training_category_id DESC")->rows;
    }

    public function nextVideo($filter) {
        $next_id = $this->db->query("SELECT training_video_id FROM " . DB_PREFIX . "training_video WHERE sort_order>='" . $filter['sort_order'] . "' and training_video_id!='" . $filter['training_video_id'] . "' ORDER BY sort_order asc, training_video_id DESC LIMIT 1")->row['training_video_id'];

        if ($next_id) {
            $sql = "SELECT v.*, vd.*, tcd.title as category FROM " . DB_PREFIX . "training_video v LEFT JOIN " . DB_PREFIX . "training_video_description vd ON (v.training_video_id = vd.training_video_id) LEFT JOIN " . DB_PREFIX . "training_category_description tcd ON (v.training_category_id = tcd.training_category_id) WHERE v.status='1' AND vd.language_id = '" . (int) $this->config->get('config_language_id') . "' and tcd.language_id = '" . (int) $this->config->get('config_language_id') . "' and v.training_video_id='" . $next_id . "'";
            $query = $this->db->query($sql);
            return $query->row;
        } else {
            return false;
        }
    }

    public function previousVideo($filter) {
        $previous_id = $this->db->query("SELECT training_video_id FROM " . DB_PREFIX . "training_video WHERE sort_order<='" . $filter['sort_order'] . "' and training_video_id!='" . $filter['training_video_id'] . "' ORDER BY sort_order desc, training_video_id DESC LIMIT 1")->row['training_video_id'];

        if ($previous_id) {
            $sql = "SELECT v.*, vd.*, tcd.title as category FROM " . DB_PREFIX . "training_video v LEFT JOIN " . DB_PREFIX . "training_video_description vd ON (v.training_video_id = vd.training_video_id) LEFT JOIN " . DB_PREFIX . "training_category_description tcd ON (v.training_category_id = tcd.training_category_id) WHERE v.status='1' AND vd.language_id = '" . (int) $this->config->get('config_language_id') . "' and tcd.language_id = '" . (int) $this->config->get('config_language_id') . "' and v.training_video_id='" . $previous_id . "'";
            $query = $this->db->query($sql);

            return $query->row;
        } else {
            return false;
        }
    }

}
