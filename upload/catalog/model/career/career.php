<?php
class ModelCareerCareer extends Model
{
    public function getcareer($careers_id) {
        $query = $this->db->query("SELECT DISTINCT * FROM " . DB_PREFIX . "careers r WHERE r.id = '" . (int) $careers_id . "'");

        return $query->row;
    }

    public function getcareers($data = array()) {
        $sql = "SELECT r.* FROM " . DB_PREFIX . "careers r where 1=1 ";

         

        if (isset($data['filter_status']) && $data['filter_status'] !== '') {
            $sql .= " AND r.status = '" . (int) $data['filter_status'] . "'";
        }

       if (isset($data['exclude']) && $data['exclude'] !== '') {
            $sql .= " AND r.id != '" . (int) $data['exclude'] . "'";
        }

        $sort_data = array(
            'r.status',
            'r.date_added'
        );

        if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
            $sql .= " ORDER BY " . $data['sort'];
        } else {
            $sql .= " ORDER BY r.date_added";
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
    }

    public function getTotalCareers($data = array()) {
        $sql = "SELECT COUNT(*) AS total FROM " . DB_PREFIX . "careers r where 1=1 ";


        if (isset($data['filter_status']) && $data['filter_status'] !== '') {
            $sql .= " AND r.status = '" . (int) $data['filter_status'] . "'";
        }

        if (!empty($data['filter_date_added'])) {
            $sql .= " AND DATE(r.date_added) = DATE('" . $this->db->escape($data['filter_date_added']) . "')";
        }

        $query = $this->db->query($sql);

        return $query->row['total'];
    }

    public function getCareerSeoUrls($information_id) {
        $information_seo_url_data = array();
        $sql="SELECT * FROM " . DB_PREFIX . "seo_url WHERE query = 'career_id=" . (int) $information_id . "'";
        
        $query = $this->db->query($sql);

        foreach ($query->rows as $result) {
            $information_seo_url_data[$result['store_id']][$result['language_id']] = $result['keyword'];
        }

        return $information_seo_url_data;
    }

}
