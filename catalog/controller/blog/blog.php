<?php

class ControllerBlogBlog extends Controller {

    public function __construct($registery) {

        parent::__construct($registery);

        $this->load->library('member');

        $route = new Member($registery);
        if ($this->customer->isMember() && !$route->membersRoute('blog/blog/blogs', '')) {
            $this->response->redirect($this->url->link('common/home'));
        } else if (!$this->customer->isMember() && !$route->nonMembersRoute('blog/blog/blogs', '')) {
            $this->response->redirect($this->url->link('common/home'));
        }
    }

    public function blogs() {
        $this->load->language('blog/blogcats');

        $this->load->language('blog/blog');

        $this->load->model('blog/blog');
        $this->load->model('blog/blogcats');
        $this->load->model('tool/image');

        if ($this->request->server['HTTPS']) {
            $server = $this->config->get('config_ssl');
        } else {
            $server = $this->config->get('config_url');
        }
        $this->document->setTitle($this->language->get('heading_title'));

        if (isset($this->request->get['page'])) {
            $page = $this->request->get['page'];
        } else {
            $page = 1;
        }
        $limit = $this->config->get('theme_' . $this->config->get('config_theme') . '_product_limit');

        $data['slug'] = str_replace("/", "-", $this->request->get['_route_']);
        $data['heading_title'] = "Blogs";
        $data['category_id'] = 0;

        if (!empty((int) $this->request->get['category_id'])) {
            $data['category_id'] = $this->request->get['category_id'];
        }

        $filter_data = array(
            'category_id' => $data['category_id'],
            'start' => ($page - 1) * $limit,
            'limit' => $limit
        );
        $blogs_total = $this->model_blog_blog->totalBlogs($filter_data);
        // Category Blogs

        $data['blogs'] = $data['categories'] = array();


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
                    'href' => $this->url->link('blog/blog', 'blog_id=' . $blog['blog_id'])
                );
            }
        }
        $categories = $this->model_blog_blogcats->getCategories();
        if ($categories) {
            $data['categories'][] = array(
                'category_id' => 0,
                'name' => 'All',
                'href' => $server . $this->request->get['_route_']
            );
            foreach ($categories as $category) {
                $data['categories'][] = array(
                    'category_id' => $category['blogcat_id'],
                    'name' => $category['title'],
                    'href' => $server . $this->request->get['_route_'] . '?category_id=' . $category['blogcat_id']);
            }
        }

        $url = !empty((int) $data['category_id']) ? 'category_id=' . $data['category_id'] . '&' : '';
        $pagination = new Pagination();
        $pagination->total = $blogs_total;
        $pagination->page = $page;
        $pagination->limit = $limit;
        $pagination->url = $server . $this->request->get['_route_'] . '?' . $url . 'page={page}';
        $data['pagination'] = $pagination->renderUpdate();
        if (!empty($this->request->server['HTTP_X_REQUESTED_WITH']) && strtolower($this->request->server['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' && isset($this->request->get) && $this->request->get['ajax_data'] == 'true') {
            $this->response->setOutput($this->load->view('blog/blogs', $data));
        } else {
            $data['column_left'] = $this->load->controller('common/column_left');
            $data['column_right'] = $this->load->controller('common/column_right');
            $data['content_top'] = $this->load->controller('common/content_top');

            $data['content_bottom'] = $this->load->controller('common/content_bottom');
            $data['footer'] = $this->load->controller('common/footer');
            $data['header'] = $this->load->controller('common/header');

            $this->response->setOutput($this->load->view('blog/blogs', $data));
        }
    }

    public function index() {

        $this->load->language('blog/blogcats');

        $this->load->model('blog/blog');
        if ($this->request->server['HTTPS']) {
            $server = $this->config->get('config_ssl');
        } else {
            $server = $this->config->get('config_url');
        }
        $blog_id = $this->request->get['blog_id']; 
        $blog_info = $this->model_blog_blog->getBlog($blog_id);
        if (isset($this->request->get['_route_'])) {
            $data['slug'] = str_replace("/", "-", $this->request->get['_route_']);
        } else {
            $data['slug'] = str_replace("/", "-", $this->request->get['route']);
        }
        $data['heading_title'] = $blog_info['title'];
        $data['description'] = html_entity_decode($blog_info['description']);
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
            'limit' => 3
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
                    'description' => html_entity_decode($blog['description'], ENT_QUOTES, 'UTF-8'),
                    'href' => $this->url->link('blog/blog', 'blog_id=' . $blog['blog_id'])
                );
            }
        }

        $data['THEME_PATH'] = THEME_PATH;
        $data['share'] = $this->url->link('blog/blog', 'blog_id=' . $blog_id);

        $this->document->setTitle($blog_info['meta_title']);
        $this->document->setDescription($blog_info['meta_description']);
        $this->document->setKeywords($blog_info['meta_keyword']);
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['column_right'] = $this->load->controller('common/column_right');
        $data['content_top'] = $this->load->controller('common/content_top');
        $data['content_bottom'] = $this->load->controller('common/content_bottom');
        $data['footer'] = $this->load->controller('common/footer');
        $data['header'] = $this->load->controller('common/header');

        $this->response->setOutput($this->load->view('blog/detail', $data));
    }

}
