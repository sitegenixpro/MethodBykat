<?php

class ModelTrainingLive extends Model
{

    public function addVideo($data)
    {
        $this->db->query("INSERT INTO " . DB_PREFIX . "live_video SET "
            . " sort_order = '" . (int) $data['sort_order'] . "', "
            . " image= '" . (string) $data['image'] . "',"
            . " vimeo_id= '" . $data['vimeo_id'] . "',"
            . " direct_link= '" . $this->db->escape($data['direct_link']) . "',"
            . " level= '" . $data['level'] . "',"
            . " duration= '" . $data['duration'] . "',"
            . " vimeo_thumbnail= '" . $data['vimeo_thumbnail'] . "',"
            . " date= '" . date("Y-m-d H:i:s") . "',"
            . " status = '" . (int) $data['status'] . "'");

        $live_video_id = $this->db->getLastId();
        // echo $live_video_id;exit;
        foreach ($data['training_video_description'] as $language_id => $value) {
            // echo $value;exit;
            $this->db->query("INSERT INTO " . DB_PREFIX . "live_video_description SET live_video_id = '" . (int) $live_video_id . "', language_id = '" . (int) $language_id . "', title = '" . $this->db->escape($value['title']) . "', description = '" . $this->db->escape($value['description']) . "' ");
        }
        if ($data['live_class']) {
            $this->addDefaultVideo($live_video_id);
        }
        $this->cache->delete('video');

        return $live_video_id;
    }

    public function editVideo($live_video_id, $data)
    {
        $this->db->query("UPDATE " . DB_PREFIX . "live_video SET "
            . " sort_order = '" . (int) $data['sort_order'] . "', "
            . " image= '" . (string) $data['image'] . "',"
            . " vimeo_id= '" . $data['vimeo_id'] . "',"
            . " direct_link= '" . $this->db->escape($data['direct_link']) . "',"
            . " level= '" . $data['level'] . "',"
            . " duration= '" . $data['duration'] . "',"
            . " vimeo_thumbnail= '" . $data['vimeo_thumbnail'] . "',"
            . "status = '" . (int) $data['status'] . "' WHERE live_video_id = '" . (int) $live_video_id . "'");

        $this->db->query("DELETE FROM " . DB_PREFIX . "live_video_description WHERE live_video_id = '" . (int) $live_video_id . "'");

        foreach ($data['live_video_description'] as $language_id => $value) {
            $this->db->query("INSERT INTO " . DB_PREFIX . "live_video_description SET live_video_id = '" . (int) $live_video_id . "', language_id = '" . (int) $language_id . "', title = '" . $this->db->escape($value['title']) . "', description = '" . $this->db->escape($value['description']) . "' ");
        }


        if ($data['live_class']) {

            $this->addDefaultVideo($live_video_id);
        } elseif ($live_video_id == $this->config->get('default_video')) {

            $this->db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE store_id = '0' AND `code` = 'video' and `key`='default_video'");
        }

        $this->cache->delete('video');
    }

    public function deleteVideo($live_video_id)
    {

        $this->db->query("DELETE FROM `" . DB_PREFIX . "live_video` WHERE live_video_id = '" . (int) $live_video_id . "'");
        $this->db->query("DELETE FROM `" . DB_PREFIX . "live_video_description` WHERE live_video_id = '" . (int) $live_video_id . "'");

        $this->cache->delete('video');
    }

    public function getVideo($live_video_id)
    {
        $query = $this->db->query("SELECT DISTINCT * FROM " . DB_PREFIX . "live_video WHERE live_video_id = '" . (int) $live_video_id . "'");

        return $query->row;
    }

    public function getVideos($data = array())
    {
        if ($data) {
            $sql = "SELECT v.*, vd.* FROM " . DB_PREFIX . "live_video v LEFT JOIN " . DB_PREFIX . "live_video_description vd ON (v.live_video_id = vd.live_video_id) WHERE vd.language_id = '" . (int) $this->config->get('config_language_id') . "'";

            $sort_data = array(
                'vd.title',
                'v.sort_order'
            );

            if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
                $sql .= " ORDER BY " . $data['sort'];
            } else {
                $sql .= " ORDER BY vd.title";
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
            // echo $sql;
            // exit;
            $query = $this->db->query($sql);

            return $query->rows;
        } else {
            $video_data = $this->cache->get('video.' . (int) $this->config->get('config_language_id'));

            if (!$video_data) {
                $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "live_video v LEFT JOIN " . DB_PREFIX . "live_video_description vd ON (v.live_video_id = vd.live_video_id) WHERE vd.language_id = '" . (int) $this->config->get('config_language_id') . "' ORDER BY vd.title");

                $video_data = $query->rows;

                $this->cache->set('video.' . (int) $this->config->get('config_language_id'), $video_data);
            }

            return $video_data;
        }
    }

    public function getVideoDescriptions($live_video_id)
    {
        $video_description_data = array();

        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "live_video_description WHERE live_video_id = '" . (int) $live_video_id . "'");

        foreach ($query->rows as $result) {
            $video_description_data[$result['language_id']] = array(
                'title' => $result['title'],
                'description' => $result['description'],
            );
        }
        $query_seo = $this->db->query("select * from `" . DB_PREFIX . "seo_url` where query = 'live_video_id=" . (int) $live_video_id . "'");
        foreach ($query_seo->rows as $result) {
            $video_description_data[$result['language_id']]['keyword'] = $result['keyword'];
        }
        return $video_description_data;
    }

    public function getTotalVideos()
    {
        $query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "live_video");

        return $query->row['total'];
    }

    public function addDefaultVideo($video_id, $store_id = 0)
    {
        $this->db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE store_id = '" . (int) $store_id . "' AND `code` = 'video' and `key`='default_video'");
        $this->db->query("INSERT INTO " . DB_PREFIX . "setting SET  store_id = '" . (int) $store_id . "', `value` = '$video_id', serialized = '0',`code` = 'video', `key`='default_video' ");
    }
}
