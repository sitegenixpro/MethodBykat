<?php
class ModelCatalogTestimonials extends Model
{
    public function addtestimonials($data)
    {
        $this->db->query("INSERT INTO " . DB_PREFIX . "testimonials 
		SET author = '" . $this->db->escape($data['author']) . "', 
		 image = '" . $this->db->escape($data['image']) . "', 
		 designation = '" . $this->db->escape($data['designation']) . "', 
		 company = '" . $this->db->escape($data['company']) . "', 
 		text = '" . $this->db->escape(strip_tags($data['text'])) . "',status = '" . (int)$data['status'] . "', date_added = '" . $this->db->escape($data['date_added']) . "'");

        $testimonials_id = $this->db->getLastId();
 
        return $testimonials_id;
    }

    public function edittestimonials($testimonials_id, $data)
    {
        $this->db->query("UPDATE " . DB_PREFIX . "testimonials 
		SET author = '" . $this->db->escape($data['author']) . "', 
                    image = '" . $this->db->escape($data['image']) . "', 
		 designation = '" . $this->db->escape($data['designation']) . "', 
		 company = '" . $this->db->escape($data['company']) . "', 
		  text = '" . $this->db->escape(strip_tags($data['text'])) . "', 
		    status = '" . (int)$data['status'] . "', date_added = '" . $this->db->escape($data['date_added']) . "', date_modified = NOW() WHERE testimonials_id = '" . (int)$testimonials_id . "'");
    }

    public function deletetestimonials($testimonials_id)
    {
        $this->db->query("DELETE FROM " . DB_PREFIX . "testimonials WHERE testimonials_id = '" . (int)$testimonials_id . "'");
    }

    public function gettestimonials($testimonials_id)
    {
        $query = $this->db->query("SELECT DISTINCT * FROM " . DB_PREFIX . "testimonials r WHERE r.testimonials_id = '" . (int)$testimonials_id . "'");

        return $query->row;
    }

    public function gettestimonialss($data = array())
    {
        $sql = "SELECT r.testimonials_id, r.author,r.image,r.designation, r.status, r.date_added FROM " . DB_PREFIX . "testimonials r where 1=1 ";

        if (!empty($data['filter_author'])) {
            $sql .= " AND r.author LIKE '%" . $this->db->escape($data['filter_author']) . "%'";
        }

        if (isset($data['filter_status']) && $data['filter_status'] !== '') {
            $sql .= " AND r.status = '" . (int)$data['filter_status'] . "'";
        }

        if (!empty($data['filter_date_added'])) {
            $sql .= " AND DATE(r.date_added) = DATE('" . $this->db->escape($data['filter_date_added']) . "')";
        }

        $sort_data = array(
            'r.author',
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

            $sql .= " LIMIT " . (int)$data['start'] . "," . (int)$data['limit'];
        }
        $query = $this->db->query($sql);

        return $query->rows;
    }

    public function getTotaltestimonialss($data = array())
    {
        $sql = "SELECT COUNT(*) AS total FROM " . DB_PREFIX . "testimonials r where 1=1 ";
  
        if (!empty($data['filter_author'])) {
            $sql .= " AND r.author LIKE '" . $this->db->escape($data['filter_author']) . "%'";
        }

        if (isset($data['filter_status']) && $data['filter_status'] !== '') {
            $sql .= " AND r.status = '" . (int)$data['filter_status'] . "'";
        }

        if (!empty($data['filter_date_added'])) {
            $sql .= " AND DATE(r.date_added) = DATE('" . $this->db->escape($data['filter_date_added']) . "')";
        }

        $query = $this->db->query($sql);

        return $query->row['total'];
    }

    public function getTotaltestimonialssAwaitingApproval()
    {
        $query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "testimonials WHERE status = '0'");

        return $query->row['total'];
    }
}
