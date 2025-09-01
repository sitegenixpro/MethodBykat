<?php

class ModelCmsFaq extends Model {

    public function addFaq($data) {
        $this->db->query("INSERT INTO " . DB_PREFIX . "faqs SET "
                . " sort_order = '" . (int) $data['sort_order'] . "', "
                . " status = '" . (int) $data['status'] . "'");

        $faq_id = $this->db->getLastId();

        foreach ($data['faq_description'] as $language_id => $value) {
            $this->db->query("INSERT INTO " . DB_PREFIX . "faqs_description SET faq_id = '" . (int) $faq_id . "', language_id = '" . (int) $language_id . "', question = '" . $this->db->escape($value['question']) . "', answer = '" . $this->db->escape($value['answer']) . "'");
        }
        $this->cache->delete('faq');

        return $faq_id;
    }

    public function editFaq($faq_id, $data) {
        $this->db->query("UPDATE " . DB_PREFIX . "faqs SET "
                . " sort_order = '" . (int) $data['sort_order'] . "', "
                . "status = '" . (int) $data['status'] . "' WHERE faq_id = '" . (int) $faq_id . "'");

        $this->db->query("DELETE FROM " . DB_PREFIX . "faqs_description WHERE faq_id = '" . (int) $faq_id . "'");

        foreach ($data['faq_description'] as $language_id => $value) {
            $this->db->query("INSERT INTO " . DB_PREFIX . "faqs_description SET faq_id = '" . (int) $faq_id . "', language_id = '" . (int) $language_id . "', question = '" . $this->db->escape($value['question']) . "', answer = '" . $this->db->escape($value['answer']) . "'");
        }

        $this->cache->delete('faq');
    }

    public function deleteFaq($faq_id) {
        $this->db->query("DELETE FROM `" . DB_PREFIX . "faqs` WHERE faq_id = '" . (int) $faq_id . "'");
        $this->db->query("DELETE FROM `" . DB_PREFIX . "faqs_description` WHERE faq_id = '" . (int) $faq_id . "'");
        $this->cache->delete('faq');
    }

    public function getFaq($faq_id) {
        $query = $this->db->query("SELECT DISTINCT * FROM " . DB_PREFIX . "faqs WHERE faq_id = '" . (int) $faq_id . "'");

        return $query->row;
    }

    public function getFaqs($data = array()) {
        if ($data) {
            $sql = "SELECT * FROM " . DB_PREFIX . "faqs f LEFT JOIN " . DB_PREFIX . "faqs_description fd ON (f.faq_id = fd.faq_id) WHERE fd.language_id = '" . (int) $this->config->get('config_language_id') . "'";

            $sort_data = array(
                'fd.question',
                'f.sort_order'
            );

            if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
                $sql .= " ORDER BY " . $data['sort'];
            } else {
                $sql .= " ORDER BY fd.question";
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
        } else {
            $faq_data = $this->cache->get('faq.' . (int) $this->config->get('config_language_id'));

            if (!$faq_data) {
                $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "faq f LEFT JOIN " . DB_PREFIX . "faq_description fd ON (f.faq_id = fd.faq_id) WHERE fd.language_id = '" . (int) $this->config->get('config_language_id') . "' ORDER BY fd.question");

                $faq_data = $query->rows;

                $this->cache->set('faq.' . (int) $this->config->get('config_language_id'), $faq_data);
            }

            return $faq_data;
        }
    }

    public function getFaqDescriptions($faq_id) {
        $faq_description_data = array();

        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "faqs_description WHERE faq_id = '" . (int) $faq_id . "'");

        foreach ($query->rows as $result) {
            $faq_description_data[$result['language_id']] = array(
                'question' => $result['question'],
                'answer' => $result['answer']
            );
        }
        return $faq_description_data;
    }

    public function getTotalFaqs() {
        $query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "faqs");

        return $query->row['total'];
    }

}
