<?php

class ModelTrainingVideo extends Model {

    public function getVideo($training_video_id) {
        $sql = "SELECT v.*, vd.*, tcd.title as category FROM " . DB_PREFIX . "training_video v LEFT JOIN " . DB_PREFIX . "training_video_description vd ON (v.training_video_id = vd.training_video_id) LEFT JOIN " . DB_PREFIX . "training_category_description tcd ON (v.training_category_id = tcd.training_category_id) WHERE v.status='1' AND vd.language_id = '" . (int) $this->config->get('config_language_id') . "' and tcd.language_id = '" . (int) $this->config->get('config_language_id') . "' and v.training_video_id='" . $training_video_id . "'";

        $query = $this->db->query($sql);

        return $query->row;
    }

    public function getVideos($data = array()) {
        if ($data) {
            $sql = "SELECT v.*, vd.*, tcd.title as category FROM " . DB_PREFIX . "training_video v LEFT JOIN " . DB_PREFIX . "training_video_description vd ON (v.training_video_id = vd.training_video_id) LEFT JOIN " . DB_PREFIX . "training_category_description tcd ON (v.training_category_id = tcd.training_category_id) WHERE v.status='1' AND vd.language_id = '" . (int) $this->config->get('config_language_id') . "' and tcd.language_id = '" . (int) $this->config->get('config_language_id') . "'";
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
                $sql .= " ORDER BY v.training_video_id";
            }

            if (isset($data['order']) && ($data['order'] == 'DESC')) {
                $sql .= " DESC";
            } else {
                $sql .= " ASC";
            }
            $sql .= ', v.training_video_id DESC';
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

    public function getliveclasses() {
        $category_description_data = array();

        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "class ORDER BY sort_order");
        

        foreach ($query->rows as $result) {
            
            $category_description_data1[] = array(
                'name'      => $result['name'],
                'description'      => $result['description'],
                'day'      => $result['day'],
                'time'      => $result['time'],
                'euipment'      => $result['euipment'],
                'duaration'      => $result['duaration'],
                'link'      => $result['link'],
            );
        }

        return $category_description_data1;
    }

    public function getCategories($page = '') {
      
        return $this->db->query("SELECT * FROM " . DB_PREFIX . "training_category tc LEFT JOIN " . DB_PREFIX . "training_category_description tcd ON (tc.training_category_id = tcd.training_category_id) WHERE tcd.language_id = '" . (int) $this->config->get('config_language_id') . "' and tc.status='1'
        AND show_on_page LIKE '%".$page."%'
        ORDER BY tc.sort_order ASC,tc.training_category_id DESC")->rows;
    }

}
