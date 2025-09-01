<?php

class ModelLocalisationCountry extends Model {

    public function getCountry($country_id) {
        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "country WHERE country_id = '" . (int) $country_id . "' AND status = '1'");

        return $query->row;
    }

    public function getCountries($default_country = '') {
        $default = '';
        if (!empty((int) $default_country)) {
            $default = " and country_id = '" . (int) $default_country . "'";
        }
        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "country WHERE status = '1' $default ORDER BY name ASC");

        $country_data = $query->rows;

        $this->cache->set('country.catalog', $country_data);

        return $country_data;
    }

}
