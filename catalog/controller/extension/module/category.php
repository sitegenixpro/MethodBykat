<?php
class ControllerExtensionModuleCategory extends Controller
{
    public function index()
    {
        $this->load->language('extension/module/category');
 
        $this->load->model('catalog/category');

        $this->load->model('catalog/product');
        $this->load->model('tool/image');
        $data['categories'] = array();

        $categories = $this->model_catalog_category->getCategories(0);

        foreach ($categories as $category) {
            if ($category['image']) {
                $image = $this->model_tool_image->resize($category['image'], 377, 367);
            } else {
                $image = $this->model_tool_image->resize('placeholder.png', 377, 367);
            }
 
            $data['categories'][] = array(
                
                'category_id' => $category['category_id'],
                'name'        => $category['name'],
                'image'		  => $image,
                'href'        => $this->url->link('product/category', 'path=' . $category['category_id'])
            );
        }

        return $this->load->view('extension/module/category', $data);
    }
}
