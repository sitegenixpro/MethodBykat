<?php

class ModelExtensionShippingCountry extends Model {

    public function getQuote($address) {
        $this->load->language('extension/shipping/country');

        $quote_data = array();

        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "zone_to_geo_zone WHERE country_id = '" . (int) $address['country_id'] . "' AND (zone_id = '" . (int) $address['zone_id'] . "' OR zone_id = '0') Order By zone_id DESC Limit 1");

        if ($query->num_rows && $this->config->get('shipping_country_status')) {

            $status = true;
        } else {
            $status = false;
        }

        if ($status) {   
            $cost = 0;
            $cost_array = array();
            $array_sort_cost = array();
            $order_sub_total = $this->cart->getSubTotal();

            $rates = explode('|', $this->config->get('shipping_country_' . $query->row['geo_zone_id'] . '_rate'));

            foreach ($rates as $rate) {
                $data = explode(':', $rate);
// uncomment this condition if you want to apply free shipping after a specific subtotal of order
//                if ($order_sub_total <= $data[0]) {

                    if (isset($data[1])) {

                        $cost_array[$data[0]] = $data[1];
                        $array_sort_cost[] = $data[0];
                    }
                }
//            }
            if (!empty($cost_array)) {
                asort($array_sort_cost);
                $cost = $cost_array[$array_sort_cost[0]];
            } 

            $quote_data['country_' . $query->row['geo_zone_id']] = array(
                'code' => 'country.country_' . $query->row['geo_zone_id'],
                'title' => "Shipping Charges",
                'cost' => $cost,
                'text' => $this->currency->format($cost, $this->config->get('config_currency'))
            );
        } else {
            $cost = $this->config->get('shipping_country_default_charges');
             $quote_data['country_' . $address['country_id']] = array(
                'code' => 'country.country_' . $address['country_id'],
                'title' => "Shipping Charges",
                'cost' => $cost,
                'text' => $this->currency->format($cost, $this->config->get('config_currency'))
            );
        }

        $method_data = array();

        if ($quote_data) {
            $method_data = array(
                'code' => 'country',
                'title' => $this->language->get('text_title'),
                'quote' => $quote_data,
                'sort_order' => $this->config->get('shipping_country_sort_order'),
                'error' => false
            );
        }

        return $method_data;
    }

}
