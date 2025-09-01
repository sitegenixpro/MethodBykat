<?php

class ModelExtensionTotalRegionTaxes extends Model {

    public function getTotal($total) {
        if ($this->cart->hasShipping() && isset($this->session->data['shipping_method'])) {

            $delivery_country = $this->session->data['shipping_address']['country_id'];
            $query = $this->db->query("select * FROM " . DB_PREFIX . "region_taxes WHERE country_id = '" . (int) $delivery_country . "'");
            $total_bill = '';
            
            foreach ($total['totals'] as $tot) {
                if ($tot['code'] == 'sub_total') {
                    $total_bill = $tot['value'];
                }
            }
            if (!empty($query->row)) {
                $total['totals'][] = array(
                    'code' => 'region_taxes',
                    'title' => "VAT " . $query->row['rate'] . "% Charges",
                    'value' => ($query->row['rate'] * $total_bill) / 100,
                    'sort_order' => $this->config->get('total_region_taxes_sort_order')
                );
         
                $total['total'] += ($query->row['rate'] * $total_bill) / 100;
            }
        }
    }

}
