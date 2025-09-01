<?php

class ControllerTestimonialsTestimonials extends Controller {

    public function index() {

        $this->load->model('catalog/testimonials');
        $this->load->language('testimonials/testimonials');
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
        $limit = 8;
        $data['testimonials'] = array();

        $filter_data = array(
            'filter_status' => '1',
            'sort' => $sort,
            'order' => $order,
            'start' => ($page - 1) * $limit,
            'limit' => $limit
        );

        $product_total = $this->model_catalog_testimonials->getTotalTestimonials($filter_data);
        $this->load->model('tool/image');
        $results = $this->model_catalog_testimonials->gettestimonialss($filter_data);
        if (count($results)) {
            foreach ($results as $result) {
                if (is_file(DIR_IMAGE . $result['image'])) {
                    $image = $this->model_tool_image->resize($result['image'], 100, 100);
                } else {
                    $image = $this->model_tool_image->resize('dummy_user.png', 100, 100);
                }
                $data['testimonials'][] = array(
                    'id' => $result['testimonials_id'],
                    'date_added' => $result['date_added'],
                    'text' => html_entity_decode($result['text'], ENT_QUOTES, 'UTF-8'),
                    'image' => $image,
                    'designation' => $result['designation'],
                    'company' => $result['company'],
                    'author' => $result['author']
                );
            }
  
            $url = '';

            $pagination = new Pagination();
            $pagination->total = $product_total;
            $pagination->page = $page;
            $pagination->limit = $limit;
            $pagination->url = $this->url->link('testimonials/testimonials', 'page={page}');

            $data['pagination'] = $pagination->renderUpdate();

            $data['results'] = sprintf($this->language->get('text_pagination'), ($product_total) ? (($page - 1) * $limit) + 1 : 0, ((($page - 1) * $limit) > ($product_total - $limit)) ? $product_total : ((($page - 1) * $limit) + $limit), $product_total, ceil($product_total / $limit));


            $data['column_left'] = $this->load->controller('common/column_left/updated');
            $data['column_right'] = $this->load->controller('common/column_right');
            $data['content_top'] = $this->load->controller('common/content_top');
            $data['content_bottom'] = $this->load->controller('common/content_bottom');
            $data['footer'] = $this->load->controller('common/footer');
            $data['header'] = $this->load->controller('common/header');

            $this->response->setOutput($this->load->view('testimonials/testimonials', $data));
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

}
