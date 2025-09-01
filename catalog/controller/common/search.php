<?php

class ControllerCommonSearch extends Controller {

    public function index() {
        $this->load->language('common/search');
  $this->load->model('catalog/category');
        $data['text_search'] = $this->language->get('text_search');

        if (isset($this->request->get['search'])) {
            $data['search'] = $this->request->get['search'];
        } else {
            $data['search'] = '';
        }
        if (isset($this->request->get['category_id'])) {
            $data['category_id'] = (int) $this->request->get['category_id'];
                     $category_info=$this->model_catalog_category->getCategory($data['category_id']);
        } else {
            $data['category_id'] = '';
        }

        if($category_info){
            $data['category_name'] = $category_info['name'];
        }
        
      
        $data['categories'] = array();
        $categories = $this->model_catalog_category->getCategories(0);

        foreach ($categories as $category) {
            if ($category['top']) {
                // Level 1
                $data['categories'][] = array(
                    'category_id' => $category['category_id'],
                    'name' => $category['name'],
                    'href' => $this->url->link('product/category', 'path=' . $category['category_id'])
                );
            }
        }
        return $this->load->view('common/search', $data);
    }

    public function mobile() {
        $this->load->language('common/search');
  $this->load->model('catalog/category');
        $data['text_search'] = $this->language->get('text_search');

        if (isset($this->request->get['search'])) {
            $data['search'] = $this->request->get['search'];
        } else {
            $data['search'] = '';
        }
        if (isset($this->request->get['category_id'])) {
            $data['category_id'] = (int) $this->request->get['category_id'];
                     $category_info=$this->model_catalog_category->getCategory($data['category_id']);
        } else {
            $data['category_id'] = '';
        }

        if($category_info){
            $data['category_name'] = $category_info['name'];
        }
        
      
        $data['categories'] = array();
        $categories = $this->model_catalog_category->getCategories(0);

        foreach ($categories as $category) {
            if ($category['top']) {
                // Level 1
                $data['categories'][] = array(
                    'category_id' => $category['category_id'],
                    'name' => $category['name'],
                    'href' => $this->url->link('product/category', 'path=' . $category['category_id'])
                );
            }
        }
        return $this->load->view('common/search_mobile', $data);
    }

    public function products() {

        $this->load->model('catalog/product');
        $this->load->model('catalog/category');
        $this->load->model('tool/image');

        if (isset($this->request->get['search'])) {
            $search = $this->request->get['search'];
        } else {
            $search = '';
        }if (isset($this->request->get['category_id'])) {
            $category_id = $this->request->get['category_id'];
        } else {
            $category_id = '';
        }

        $data['products'] = array();

        if (isset($this->request->get['search'])) {

               $filter_category_data = array(
                'filter_name' => $search,
                'filter_category_id' => $category_id,
                'filter_sub_category' => true,
                'sort' => "name",
                'order' => "ASC",
            );
            $categories = $this->model_catalog_category->searchCategories($filter_category_data);
            $categoryimage = $this->model_tool_image->resize('placeholder.png', 05, 40);
            foreach ($categories as $category) {
                $data['products'][] = array(
                    'product_id' => $category['category_id'],
                    'image' => $categoryimage,
                    'name' => $category['name'],
                    'href' => $this->url->link('product/category', 'path=' . $category['parent_id'] . '_' . $category['category_id'])
                );
            }

            $filter_data = array(
                'filter_name' => $search,
                'filter_category_id' => $category_id,
                'filter_sub_category' => true,
                'sort' => "pd.name",
                'order' => "ASC",
                'start' => 0,
                'limit' => 50
            );
            $results = $this->model_catalog_product->getProducts($filter_data);

            foreach ($results as $result) {
                if ($result['image']) {
                    $image = $this->model_tool_image->resize($result['image'], 50, 40);
                    if (!$image) {
                        $image = $this->model_tool_image->resize('placeholder.png', 05, 40);
                    }
                } else {
                    $image = $this->model_tool_image->resize('placeholder.png', 05, 40);
                }
                $data['products'][] = array(
                    'product_id' => $result['product_id'],
                    'image' => $image,
                    'name' => $result['name'],
                    'href' => $this->url->link('product/product', 'product_id=' . $result['product_id'] . $url)
                );
            }
         
        }
       $data['products']= array_reverse($data['products']);
        $this->response->setOutput(json_encode($data['products']));
    }

}
