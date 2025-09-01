<?php

class ControllerDownloadsDownloads extends Controller {

    private $error = array();

    public function index() {

        $this->load->model('catalog/downloads');
        $this->load->language('downloads/downloads');

        $this->document->setTitle($this->language->get('heading_title'));
        if (isset($this->request->get['sort'])) {
            $sort = $this->request->get['sort'];
        } else {
            $sort = 'r.date_added';
        }

        if (isset($this->request->get['order'])) {
            $order = $this->request->get['order'];
        } else {
            $order = 'DESC';
        }

        if (isset($this->request->get['page'])) {
            $page = $this->request->get['page'];
        } else {
            $page = 1;
        }

        if (isset($this->request->get['limit'])) {
            $limit = (int) $this->request->get['limit'];
        } else {
            $limit = $this->config->get('theme_' . $this->config->get('config_theme') . '_product_limit');
        }

        $limit = 12;

        $data['downloads'] = array();

        $filter_data = array(
            'filter_status' => '1',
            'sort' => $sort,
            'order' => $order,
            'start' => ($page - 1) * $limit,
            'limit' => $limit
        );

        $product_total = $this->model_catalog_downloads->getTotalDownloads($filter_data);
        $results = $this->model_catalog_downloads->getDownloads($filter_data);

        if (count($results)) {
            foreach ($results as $result) {
                $ext = explode('.', $result['mask']);
                $data['downloads'][] = array(
                    'download_id' => $result['download_id'],
                    'name' => $result['name'],
                    'mask' => $result['mask'],
                    'filename' => $result['filename'],
                    'url' => $this->url->link('downloads/downloads/download', 'id=' . $result['download_id']),
                    'image' => $this->getIcon(array_pop($ext))
                );
            }

            $url = '';

            $pagination = new Pagination();
            $pagination->total = $product_total;
            $pagination->page = $page;
            $pagination->limit = $limit;
            $pagination->url = $this->url->link('downloads/downloads', 'page={page}');

            $data['pagination'] = $pagination->renderUpdate();

            $data['results'] = sprintf($this->language->get('text_pagination'), ($product_total) ? (($page - 1) * $limit) + 1 : 0, ((($page - 1) * $limit) > ($product_total - $limit)) ? $product_total : ((($page - 1) * $limit) + $limit), $product_total, ceil($product_total / $limit));


            $data['column_left'] = $this->load->controller('common/column_left/updated');
            $data['column_right'] = $this->load->controller('common/column_right');
            $data['content_top'] = $this->load->controller('common/content_top');
            $data['content_bottom'] = $this->load->controller('common/content_bottom');
            $data['footer'] = $this->load->controller('common/footer');
            $data['header'] = $this->load->controller('common/header');
            $this->response->setOutput($this->load->view('downloads/downloads', $data));
        } else {

            $this->document->setTitle($this->language->get('text_error'));

            $data['continue'] = $this->url->link('common/home');

            $this->response->addHeader($this->request->server['SERVER_PROTOCOL'] . ' 404 Not Found');

            $data['column_left'] = $this->load->controller('common/column_left');
            $data['column_right'] = $this->load->controller('common/column_right');
            $data['content_top'] = $this->load->controller('common/content_top');
            $data['content_bottom'] = $this->load->controller('common/content_bottom');
            $data['footer'] = $this->load->controller('common/footer');
            $data['header'] = $this->load->controller('common/header');
            $this->response->setOutput($this->load->view('error/not_found', $data));
        }
    }

    public function add_download() {
        $this->load->model('catalog/downloads');
        $this->load->language('downloads/downloads');

        if ($this->request->server['REQUEST_METHOD'] == "POST" && $this->validate()) {
            $this->model_catalog_downloads->addDownlodRequest($this->request->post);

            $mail = new Mail($this->config->get('config_mail_engine'));
            $mail->parameter = $this->config->get('config_mail_parameter');
            $mail->smtp_hostname = $this->config->get('config_mail_smtp_hostname');
            $mail->smtp_username = $this->config->get('config_mail_smtp_username');
            $mail->smtp_password = html_entity_decode($this->config->get('config_mail_smtp_password'), ENT_QUOTES, 'UTF-8');
            $mail->smtp_port = $this->config->get('config_mail_smtp_port');
            $mail->smtp_timeout = $this->config->get('config_mail_smtp_timeout');

            $msg = "<p>Email: " . $this->request->post['email'] . "<br>";
            $msg .= "Phone: " . $this->request->post['phone'] . "<br>";
            $msg .= "Company: " . $this->request->post['company'] . "<br>";
            $msg .= '</p>';
            
            $mail->setTo($this->config->get('config_email'));
            $mail->setFrom($this->config->get('config_email'));
            $mail->setSender(html_entity_decode($this->config->get('config_name'), ENT_QUOTES, 'UTF-8'));
            $mail->setSubject(html_entity_decode($this->config->get('config_name') . ' "Datasheet Download"', ENT_QUOTES, 'UTF-8'));
            $mail->setHtml($msg);
            $mail->send();

            $json['success'] = true;

            $json['redirect'] = html_entity_decode($this->url->link('downloads/downloads/download', 'download_id=' . $this->request->post['download_id']));
            $this->response->setOutput(json_encode($json));
        } else {

            $json['error'] = array();
            if (isset($this->error['email'])) {
                $json['error']['email'] = $this->error['email'];
            }
            if (isset($this->error['phone'])) {
                $json['error']['phone'] = $this->error['phone'];
            }
            if (isset($this->error['company'])) {
                $json['error']['company'] = $this->error['company'];
            }
            $this->response->setOutput(json_encode($json));
        }
    }

    public function download() {
        $this->load->model('catalog/downloads');


        if (!empty($this->request->get['download_id'])) {
            $id = $this->request->get['download_id'];
        } else {
            $id = 0;
        }

        $download_info = $this->model_catalog_downloads->getDownloadUpdated($id);

        if ($download_info) {
            $file = DIR_DOWNLOAD . $download_info['filename'];
            $mask = basename($download_info['mask']);
            if (!headers_sent()) {
                if (file_exists($file)) {
                    header('Content-Type: application/octet-stream');
                    header('Content-Disposition: attachment; filename="' . ($mask ? $mask : basename($file)) . '"');
                    header('Expires: 0');
                    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
                    header('Pragma: public');
                    header('Content-Length: ' . filesize($file));
                    if (ob_get_level()) {
                        ob_end_clean();
                    }
                    readfile($file, 'rb');

                    exit();
                } else {
                    exit('Error: Could not find file ' . $file . '!');
                }
            } else {
                exit('Error: Headers already sent out!');
            }
        }
    }

    private function getIcon($ext) {
        $ext = strtolower($ext);
        $extensions = array(
            'pdf' => THEME_PATH . 'image/icons/pdf-icon.png',
            'png' => THEME_PATH . 'image/icons/img.png',
            'jpg' => THEME_PATH . 'image/icons/img.png',
            'jpeg' => THEME_PATH . 'image/icons/img.png',
            'doc' => THEME_PATH . 'image/icons/doc.png',
            'docx' => THEME_PATH . 'image/icons/doc.png',
            'pptx' => THEME_PATH . 'image/icons/ppt.png',
            'xls' => THEME_PATH . 'image/icons/xls.png',
            'xlsx' => THEME_PATH . 'image/icons/xls.png',
            'zip' => THEME_PATH . 'image/icons/zip.png'
        );
        if (array_key_exists($ext, $extensions)) {
            return $extensions[$ext];
        }
    }

    private function validate() {
        if ((utf8_strlen($this->request->post['email']) > 96) || !filter_var($this->request->post['email'], FILTER_VALIDATE_EMAIL)) {
            $this->error['email'] = $this->language->get('error_email');
        }
        if ((utf8_strlen($this->request->post['phone']) < 6) || (utf8_strlen($this->request->post['phone']) > 32)) {
            $this->error['phone'] = $this->language->get('error_telephone');
        }
        if ((utf8_strlen($this->request->post['company']) < 3) || (utf8_strlen($this->request->post['company']) > 32)) {
            $this->error['company'] = $this->language->get('error_company');
        }

        return !$this->error;
    }

}
