<?php

class ModelExtensionTotalRegionTaxes extends Model {

    public function addTax($data) {
        $this->db->query("INSERT INTO " . DB_PREFIX . "region_taxes SET "
                . " rate = '" . $data['rate'] . "', "
                . " country_id = '" . (int) $data['country_id'] . "'");

        $faq_id = $this->db->getLastId();

        return $faq_id;
    }

    public function editTax($tax_id, $data) {
        $this->db->query("UPDATE " . DB_PREFIX . "region_taxes SET "
                . " rate = '" . $data['rate'] . "', "
                . "country_id = '" . (int) $data['country_id'] . "' WHERE tax_id = '" . (int) $tax_id . "'");
    }

    public function getTax($tax_id) {
        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "region_taxes where tax_id='" . $tax_id . "'");
        return $query->row;
    }

    public function getTaxes($data = array()) {
        $sql = "SELECT * FROM " . DB_PREFIX . "region_taxes rt left join " . DB_PREFIX . "country c on rt.country_id=c.country_id ";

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

    public function getTotalTaxes() {
        $query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "region_taxes ");

        return $query->row['total'];
    }
    public function deleteTax($tax_id) {
           $this->db->query("delete FROM " . DB_PREFIX . "region_taxes WHERE tax_id = '" . (int) $tax_id . "'");
           return true;
    }
    public function getCountries() {
        $sql = "SELECT * FROM " . DB_PREFIX . "country where status=1";
        $query = $this->db->query($sql);
        return $query->rows;
    }

}
