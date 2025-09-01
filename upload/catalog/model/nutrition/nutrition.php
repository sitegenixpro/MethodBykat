<?php

class ModelNutritionNutrition extends Model {

    public function latestNutritions() {
        $query = $this->db->query("select * from `" . DB_PREFIX . "nutrition` b join " . DB_PREFIX . "nutrition_description bd on b.nutrition_id=bd.nutrition_id where b.status='1' and bd.language_id = '" . (int) $this->config->get('config_language_id') . "' order by b.sort_order ASC,b.nutrition_id desc  limit 6");
        return $query->rows;
    }

    public function allNutritions($data) {
        $sql = "select * from `" . DB_PREFIX . "nutrition` b join " . DB_PREFIX . "nutrition_description bd on b.nutrition_id=bd.nutrition_id where b.status='1' and bd.language_id = '" . (int) $this->config->get('config_language_id') . "'";
        if (!empty((int) $data['category_id'])) {
            $sql .= " and b.nutritioncat_id='" . (int) $data['category_id'] . "'";
        }
        $sql .= " order by b.sort_order ASC,b.nutrition_id DESC ";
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

    public function getNutrition($block_id) {
        $sql = "select * from `" . DB_PREFIX . "nutrition` b join " . DB_PREFIX . "nutrition_description bd on b.nutrition_id=bd.nutrition_id where b.status='1' and bd.language_id = '" . (int) $this->config->get('config_language_id') . "' and b.nutrition_id='" . $block_id . "'";
        $query = $this->db->query($sql);
        return $query->row;
    }

    public function totalNutritions($data) {
        $sql = "select count(*) as total from `" . DB_PREFIX . "nutrition` where status=1";
        if (!empty((int) $data['category_id'])) {
            $sql .= " and nutritioncat_id='" . (int) $data['category_id'] . "'";
        }

        $query = $this->db->query($sql);

        return $query->row['total'];
    }

    public function nutritionsByCategory($nutritioncat_id, $data = '') {
        $sql = "select * from `" . DB_PREFIX . "nutrition` b join `" . DB_PREFIX . "nutrition_description` bd on b.nutrition_id=bd.nutrition_id where b.status='1' and b.nutritioncat_id='" . (int) $nutritioncat_id . "' and bd.language_id = '" . (int) $this->config->get('config_language_id') . "' ";
        if (isset($data['nutrition_id'])) {
            $sql .= " and b.nutrition_id!='" . $data['nutrition_id'] . "' ";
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

    public function getTotalNutritionsByCategory($nutritioncat_id) {
        $query = $this->db->query("select count(*) as total from `" . DB_PREFIX . "nutrition` where nutritioncat_id='" . (int) $nutritioncat_id . "' and status=1");

        return $query->row['total'];
    }

    public function keyword($nutrition_id) {

        $query = $this->db->query("select * from `" . DB_PREFIX . "seo_url` where query = 'nutrition_id=" . (int) $nutrition_id . "' and language_id = '" . (int) $this->config->get('config_language_id') . "' limit 1");

        return $query->row['keyword'];
    }

}
