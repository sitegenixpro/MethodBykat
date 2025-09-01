<?php

class ControllerStartupSeoUrl extends Controller {

    private $array_routes = array(
        "product_id" => "product/product",
        "category_id" => "product/category",
        "project_id" => "projectreference/projectreference",
        "blog_id" => "blog/blog",
        "career_id" => "career/career",
        "manufacturer_id" => "product/manufacturer/info",
        "information_id" => "information/information",
    );
    private $seo_base_urls = array(
        "testimonials/testimonials",
        "common/home",
        "downloads/downloads",
        "product/shop",
        "product/category",
        "account/account",
        "account/forgotten",
        "account/login",
        "account/order",
        "account/register",
        "account/wishlist",
        "checkout/cart",
        "checkout/checkout",
        "account/edit",
        "account/password",
        "account/payment",
        "account/logout",
        "information/information/agree",
        "training/class/start",
    );

    public function index() {
        // Add rewrite to url class
        if ($this->config->get('config_seo_url')) {
            $this->url->addRewrite($this);
        }

        // Decode URL

        if (isset($this->request->get['_route_'])) {
            $parts = explode('/', $this->request->get['_route_']);

            // remove any empty arrays from trailing
            if (utf8_strlen(end($parts)) == 0) {
                array_pop($parts);
            }

            foreach ($parts as $part) {
                if ($this->config->get('module_301redirect_status')) {
                    $this->redirect301($parts);
                }
                $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "seo_url WHERE keyword = '" . $this->db->escape($part) . "' AND store_id = '" . (int) $this->config->get('config_store_id') . "'");

                if ($query->num_rows) {
                    $url = explode('=', $query->row['query']);

                    if (!empty($this->array_routes[$url[0]])) {

                        $this->request->get[$url[0]] = $url[1];
                        $this->request->get['alter_route'] = $url[0];
                    }

                    if ($url[0] == 'category_id') {
                        if (!isset($this->request->get['path'])) {
                            $this->request->get['path'] = $url[1];
                        } else {
                            $this->request->get['path'] .= '_' . $url[1];
                        }
                    }

                    if ($query->row['query'] && empty($this->array_routes[$url[0]])) {

                        $this->request->get['route'] = $query->row['query'];
                    }
                } else {
                    $this->request->get['route'] = 'error/not_found';

                    break;
                }
            }

            if (!isset($this->request->get['route'])) {
                if (isset($this->request->get[$this->request->get['alter_route']])) {
                    $this->request->get['route'] = $this->array_routes[$this->request->get['alter_route']];
                } elseif (isset($this->request->get['path'])) {
                    $this->request->get['route'] = 'product/category';
                }
            }
        }
    }

    public function rewrite($link) {
        $url_info = parse_url(str_replace('&amp;', '&', $link));

        $url = '';

        $data = array();

        parse_str($url_info['query'], $data);

        foreach ($data as $key => $value) {
            if (isset($data['route'])) {
                if (($this->array_routes[$key] == $data['route'])) {
                    $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "seo_url WHERE `query` = '" . $this->db->escape($key . '=' . (int) $value) . "' AND store_id = '" . (int) $this->config->get('config_store_id') . "' AND language_id = '" . (int) $this->config->get('config_language_id') . "'");

                    if ($query->num_rows && $query->row['keyword']) {
                        $url .= '/' . $query->row['keyword'];

                        unset($data[$key]);
                    }
                } elseif (in_array($data['route'], $this->seo_base_urls)) {
                    $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "seo_url WHERE `query` = '" . $this->db->escape($value) . "' AND store_id = '" . (int) $this->config->get('config_store_id') . "' AND language_id = '" . (int) $this->config->get('config_language_id') . "'");
                    if ($query->num_rows) {
                        $url .= '/' . $query->row['keyword'];
                        unset($data[$key]);
                    }
                } elseif ($key == 'path') {
                    $categories = explode('_', $value);

                    foreach ($categories as $category) {
                        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "seo_url WHERE `query` = 'category_id=" . (int) $category . "' AND store_id = '" . (int) $this->config->get('config_store_id') . "' AND language_id = '" . (int) $this->config->get('config_language_id') . "'");

                        if ($query->num_rows && $query->row['keyword']) {
                            $url .= '/' . $query->row['keyword'];
                        } else {
                            $url = '';

                            break;
                        }
                    }
                    unset($data[$key]);
                }
            }
        }
        if ($url) {

            unset($data['route']);

            $query = '';

            if ($data) {
                foreach ($data as $key => $value) {
                    $query .= '&' . rawurlencode((string) $key) . '=' . rawurlencode((is_array($value) ? http_build_query($value) : (string) $value));
                }

                if ($query) {
                    $query = '?' . str_replace('&', '&amp;', trim($query, '&'));
                }
            }

            return $url_info['scheme'] . '://' . $url_info['host'] . (isset($url_info['port']) ? ':' . $url_info['port'] : '') . str_replace('/index.php', '', $url_info['path']) . $url . $query;
        } else {
            return $link;
        }
    }

    private function redirect301($parts) {
        $boRedirect = false;
        $this->load->model('extension/seo/301redirect');

        foreach ($parts AS $key => $part) {
            $redirect_info = $this->model_extension_seo_301redirect->getRedirectByOrigin($part);
            if ($redirect_info) {
                $boRedirect = true;
                $parts[$key] = $redirect_info['url_to'];
            }
        }
        if ($boRedirect) {
            $link = $this->config->get('config_url');
            $ssl = $this->config->get('config_ssl');

            if ($ssl) {
                $link = $ssl;
            }

            $url_info = parse_url(str_replace('&amp;', '&', $link));

            $port = isset($url_info['port']) ? ':' . $url_info['port'] : '';
            $url = $url_info['scheme'] . '://' . $url_info['host'] . $port . '/' . implode('/', $parts);
            $this->response->redirect($url, 301);
        }
    }

}
