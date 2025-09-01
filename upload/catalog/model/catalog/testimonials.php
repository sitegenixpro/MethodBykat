<?php
class ModelCatalogTestimonials extends Model
{
    public function gettestimonialss($data = array())
    {
        $sql = "SELECT t.testimonials_id,t.text, t.author,t.image,t.company, t.designation, t.status, t.date_added FROM " . DB_PREFIX . "testimonials t where 1=1 and t.status=1";
        if (!empty($data['filter_author'])) {
            $sql .= " AND t.author LIKE '" . $this->db->escape($data['filter_author']) . "%'";
        }
        if (!empty($data['filter_date_added'])) {
            $sql .= " AND DATE(t.date_added) = DATE('" . $this->db->escape($data['filter_date_added']) . "')";
        }
        $sort_data = array(
            't.author',
             't.status',
            't.date_added'
        );
        if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
            $sql .= " ORDER BY " . $data['sort'];
        } else {
            $sql .= " ORDER BY t.date_added";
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

            $sql .= " LIMIT " . (int)$data['start'] . "," . (int)$data['limit'];
        }

        $query = $this->db->query($sql);

        return $query->rows;
    }
    
    public function getTotalTestimonials($data = array()) {
        $sql = "SELECT COUNT(*) AS total FROM " . DB_PREFIX . "testimonials t where 1=1 ";


        if (isset($data['filter_status']) && $data['filter_status'] !== '') {
            $sql .= " AND t.status = '" . (int) $data['filter_status'] . "'";
        }

        if (!empty($data['filter_date_added'])) {
            $sql .= " AND DATE(t.date_added) = DATE('" . $this->db->escape($data['filter_date_added']) . "')";
        }

        $query = $this->db->query($sql);

        return $query->row['total'];
    }
    
    
}
