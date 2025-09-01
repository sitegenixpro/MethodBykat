<?php

class ControllerBlogBlog extends Controller {

    public function __construct($registery) {

        parent::__construct($registery);
//
        
        $this->load->library('jwt/JWT');
        $registery->set('jwt', new JWT());
        $this->load->library('mapi');
        $this->mapi = new mapi($registery);
        $this->mapi->check();
         $this->load->library('cart/cart');
        if (!$this->customer->isMember()) {
           // return $this->load->controller('error/not_found');
        }
    }

    public function detail() {


    /**
     * @api {post} /mapi/blog/blog/detail Blog Detail
     * @apiVersion 0.1.0
     * @apiName Api Blog Detail
     * @apiGroup Blogs
     *
     * 
     * @apiParam {Int} blog_id Required
     * 
     * * @apiParamExample {array} Request-Example:
     *     [{
     *        "blog_id"	: "39" 
     *     }]
     * 
     * @apiSuccessExample Success-Response:
     *     HTTP/1.1 200 OK
     * {
     *     "data": {
     *         "title": "LOREM IPSUM DOLOR SIT AMET, CONSECTETUR ADIPISCING ELIT. DUIS EX SAPIEN, INTERDUM AC VIVERRA VEL, IMPERDIET ET EROS. 39",
     *         "description": "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis ex sapien, interdum ac viverra vel, imperdiet et eros. In hac habitasse platea dictumst. Aenean gravida, leo id iaculis luctus, sapien lectus gravida lorem, sed iaculis neque enim nec ex. Nulla tempus consectetur ligula vitae luctus. Vestibulum posuere aliquet hendrerit. Vivamus sagittis orci a vehicula semper. Fusce imperdiet neque et mattis elementum. Aliquam placerat purus in nulla vulputate, a malesuada justo lobortis. Suspendisse venenatis posuere magna, in feugiat ex pellentesque vitae. Aenean sit amet rutrum mi, in egestas quam. Etiam justo metus, vulputate ac convallis ac, feugiat in neque.Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Sed sed purus vel ipsum elementum facilisis at in nunc. Mauris efficitur lectus quis dui porta auctor. Fusce vel justo metus. Duis eu gravida enim. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam nec risus porttitor, tincidunt nisi non, blandit nunc. Vestibulum vel tincidunt ligula, eget ultrices diam. Phasellus tempor mauris vitae facilisis varius. Donec bibendum consequat alesuada. Proin in odio tincidunt, euismod tellus in, aliquam eros. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Nullam at dolor tempor, ultricies eros sit amet, vehicula quam.Nam elementum ipsum velit, non consequat leo cursus eget. Quisque aliquam interdum sapien, ac tincidunt sem varius quis. Fusce tristique suscipit elit sed lobortis. Pellentesque eget dictum ex. Donec id nulla fermentum, accumsan sem quis, pulvinar neque. Vestibulum placerat consequat sem sed tincidunt. Etiam sit amet ante aliquet, auctor lorem sed, cursus dolor. Nulla facilisi. Maecenas lacinia sapien suscipit luctus efficitur. Etiam lacinia facilisis diam non ultricies. Quisque non tincidunt urna, sed euismod purus. Proin orci nibh, vestibulum ac aliquam sit amet, facilisis eget lectus. Nullam quis dictum eros, ac sagittis nisi. Vivamus porttitor felis nibh, vel ornare felis congue id. Nam tempus hendrerit magna vitae luctus.",
     *         "author": "",
     *         "date": "12 May 2020",
     *         "banner_image": "http://mbk.lbatechnologies.com/image/catalog/blogs/article-banner.png",
     *         "related_blogs": [
     *             {
     *                 "blog_id": "42",
     *                 "title": "LOREM IPSUM DOLOR SIT AMET, CONSECTETUR ADIPISCING ELIT. DUIS EX SAPIEN, INTERDUM AC VIVERRA VEL, IMPERDIET ET EROS. 42",
     *                 "image": "http://mbk.lbatechnologies.com/image/catalog/blogs/lifestyle-1.png",
     *                 "date": "May 12, 2020",
     *                 "description": "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis ex sapien, interdum ac viverra vel, imperdiet et eros. In hac habitasse platea dictumst. Aenean gravida, leo id iaculis luctus, sapien lectus gravida lorem, sed iaculis neque enim nec ex. Nulla"
     *             }
     *         ],
     *         "share": "http://mbk.lbatechnologies.com/lorem-ipsum-dolor-sit-amet-consectetur-adipiscing-elit-duis-ex-sapien-interdum-ac-viverra-vel-imperdiet-et-eros-39"
     *     },
     *     "success": true
     * }
     * @apiSuccess {Object} data
     * @apiSuccess {Boolean} success
     * 
     *  * @apiErrorExample Error-Response:
     *     HTTP/1.1 404 Not Found
     * {
     * "data": null,
     *  "success": false
     *  }
     * 
     */
        $this->load->model('blog/blog');
        if ($this->request->server['HTTPS']) {
            $server = $this->config->get('config_ssl');
        } else {
            $server = $this->config->get('config_url');
        }
        $blog_id = $this->request->post['blog_id'];
        $blog_info = $this->model_blog_blog->getBlog($blog_id);
        if ($blog_info) {
            $data['title'] = $blog_info['title'];
            $data['description'] = html_entity_decode($blog_info['description'], ENT_QUOTES, 'UTF-8');
            $data['author'] = $blog_info['author'];

            $data['date'] = $blog_info['date'] != '0000-00-00' ? date('d M Y', strtotime($blog_info['date'])) : '';

            if (is_file(DIR_IMAGE . $blog_info['banner_image'])) {
                $data['banner_image'] = $server . UPLOAD_FOLDER . $blog_info['banner_image'];
            } else {
                $data['banner_image'] = false;
            }

            $filter_data = array(
                'blog_id' => $blog_id,
                'order' => 'b.date DESC,b.blog_id DESC',
                'start' => 0,
                'limit' => 6
            );
            $data['related_blogs'] = array();
            $blogs = $this->model_blog_blog->blogsByCategory($blog_info['blogcat_id'], $filter_data);

            if ($blogs) {
                $this->load->model('tool/image');

                foreach ($blogs as $blog) {
                    if (is_file(DIR_IMAGE . html_entity_decode($blog['image'], ENT_QUOTES, 'UTF-8'))) {

                        $blogthumb = $this->model_tool_image->updatedresize(html_entity_decode($blog['image'], ENT_QUOTES, 'UTF-8'), 270, 180);
                    } else {
                        $blogthumb = $this->model_tool_image->updatedresize('no_image.png', 270, 180);
                    }
                    $data['related_blogs'][] = array(
                        'blog_id' => $blog['blog_id'],
                        'title' => $blog['title'],
                        'image' => $blogthumb,
                        'date' => date('M d, Y', strtotime($blog['date'])),
                        'description' => implode(' ', array_slice(explode(' ', strip_tags(html_entity_decode($blog['description'], ENT_QUOTES, 'UTF-8'))), 0, 40)),
                    );
                }
            }
            $data['share'] = $this->url->link('blog/blog', 'blog_id=' . $blog_id);
            $success = true;
        } else {

            $error = "Blog not found!";
            $data = null;
            $this->response->addHeader('HTTP/1.1 404 Not Found');
        }

###### Return Json Response
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(
                json_encode(
                        array(
                            "data" => $data ? $data : null,
                            "success" => $success ? $success : false,
                            "error" => $error ? $error : null
                        )
                )
        );
    }

    /**
     * @api {post} /mapi/blog/blog/all Blogs
     * @apiVersion 0.1.0
     * @apiName Blogs Listing
     * @apiGroup Blogs
     *
     * 
     * @apiParam {Int} category_id Optional
     * @apiParam {Int} page Optional
     * 
     * * @apiParamExample {array} Request-Example:
     *     [{
     *        "category_id"	: "13" 
     *        "page"	: "1" 
     *     }]
     * 
     * @apiSuccessExample Success-Response:
     *     HTTP/1.1 200 OK
     *      {
     *     "data": {
     *         "blogs": [
     *             {
     *                 "blog_id": "24",
     *                 "title": "LOREM IPSUM DOLOR SIT AMET, CONSECTETUR ADIPISCING ELIT. DUIS EX SAPIEN, INTERDUM AC VIVERRA VEL, IMPERDIET ET EROS. 24",
     *                 "description": "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis ex sapien, interdum ac viverra vel, imperdiet et eros. In hac habitasse platea dictumst. Aenean gravida, leo id iaculis luctus, sapien lectus gravida lorem, sed iaculis neque enim nec ex. Nulla",
     *                 "date": "May 12, 2020",
     *                 "image": "http://mbk.lbatechnologies.com/image/catalog/blogs/lifestyle-1.png"
     *             },
     *             {
     *                 "blog_id": "25",
     *                 "title": "LOREM IPSUM DOLOR SIT AMET, CONSECTETUR ADIPISCING ELIT. DUIS EX SAPIEN, INTERDUM AC VIVERRA VEL, IMPERDIET ET EROS. 25",
     *                 "description": "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis ex sapien, interdum ac viverra vel, imperdiet et eros. In hac habitasse platea dictumst. Aenean gravida, leo id iaculis luctus, sapien lectus gravida lorem, sed iaculis neque enim nec ex. Nulla",
     *                 "date": "May 12, 2020",
     *                 "image": "http://mbk.lbatechnologies.com/image/catalog/blogs/lifestyle-1.png"
     *             }
     *             
     *         ],
     *         "categories": [
     *             {
     *                 "category_id": "12",
     *                 "name": "Fitness"
     *             },
     *             {
     *                 "category_id": "13",
     *                 "name": "Fun"
     *             }
     *         ],
     *         "page": 1
     *     },
     *     "success": true
     *      * }
     * @apiSuccess {Object} data
     * @apiSuccess {Boolean} success
     * 
     */
    public function all() {

        $this->load->model('blog/blog');
        $this->load->model('blog/blogcats');
        $this->load->model('tool/image');

        if (isset($this->request->post['page'])) {
            $page = $this->request->post['page'];
        } else {
            $page = 1;
        }
        $limit = $this->config->get('theme_' . $this->config->get('config_theme') . '_product_limit');
        $data['category_id']=0;
        if (!empty((int) $this->request->post['category_id'])) {
            $data['category_id'] = $this->request->post['category_id'];
        }

        $filter_data = array(
            'category_id' => $data['category_id'],
//            'start' => ($page - 1) * $limit,
//            'limit' => -1
        );

        $data['categories'] = $data['blogs'] = null;


        $blogs = $this->model_blog_blog->allBlogs($filter_data);
        if ($this->request->server['HTTPS']) {
            $base = $this->config->get('config_ssl');
        } else {
            $base = $this->config->get('config_url');
        }

        if ($blogs) {
            foreach ($blogs as $blog) {
                if (is_file(DIR_IMAGE . html_entity_decode($blog['image'], ENT_QUOTES, 'UTF-8'))) {
                    $blogthumb = $base . UPLOAD_FOLDER . html_entity_decode($blog['image'], ENT_QUOTES, 'UTF-8');
                } else {
                    $blogthumb = $base . UPLOAD_FOLDER . html_entity_decode('no_image.png', ENT_QUOTES, 'UTF-8');
                }
                $data['blogs'][] = array(
                    'blog_id' => $blog['blog_id'],
                    'title' => $blog['title'],
                    'description' => implode(' ', array_slice(explode(' ', strip_tags(html_entity_decode($blog['description'], ENT_QUOTES, 'UTF-8'))), 0, 40)),
                    'date' => date('M d, Y', strtotime($blog['date'])),
                    'image' => $blogthumb,
                    'repittation' => $blog['repittation'],
                    
                );
            }
        }
        $categories = $this->model_blog_blogcats->getCategories();
        if ($categories) {
            $data['categories'][] = array(
                'category_id' => "0",
                'name' => 'All'
            );
            foreach ($categories as $category) {
                $data['categories'][] = array(
                    'category_id' => $category['blogcat_id'],
                    'name' => $category['title']
                );
            }
        }
        ###### Return Json Response
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(
                json_encode(
                        array(
                            "data" => $data ? $data : null,
                            "success" => true,
                            "error" => null
                        )
                )
        );
    }

}
