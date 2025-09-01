<?php

class ModelCatalogFaq extends Model {

    public function getFAQs() {
        $query = $this->db->query("SELECT * from faqs f join faqs_description fd on f.faq_id=fd.faq_id AND status='1' and fd.language_id='".$this->config->get('config_language_id')."' order by sort_order");
        return $query->rows;
    }

}
