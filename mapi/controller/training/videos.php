<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of videos
 * This Controller Holds the operations of Training Videos and Weekly Training videos
 * 
 * @author Umer
 */
class ControllerTrainingvideos extends Controller {

    private $error = array();

    public function __construct($registery) {

        parent::__construct($registery);

        $this->load->library('jwt/JWT');
        $registery->set('jwt', new JWT());
        $this->load->library('mapi');
        $this->mapi = new mapi($registery);
        $this->mapi->check();

        if (!$this->customer->isMember()) {
           // return $this->load->controller('error/not_found');
        }
    }

    public function index() {
// return new Action('mapi/error/not_found');   
        /**
         * @api {post} /mapi/training/videos Videos Library
         * @apiVersion 0.1.0
         * @apiName Videos Library
         * @apiGroup Training Videos
         *
         * @apiParam {Int} body.training_category_id Optional
         * @apiParam {Int} body.page Optional
         * 
         * * @apiParamExample {array} Request-Example:
         *     [{
         *        "training_category_id"	: "13" 
         *        "page"	: "1" 
         *     }]
         * 
         * @apiSuccessExample Success-Response:
         *     HTTP/1.1 200 OK
         *         {
          "data": {
          "videos": [
          {
          "training_video_id": "38",
          "title": "lorem Ispum 1 - 38",
          "vimeo_id": "238573128",
          "duration": null,
          "date": "Nov 30, -0001",
          "image": "http://mbk.lbatechnologies.com/image/catalog/videos/video-library-1.png"
          }

          ],
          "categories": [
          {
          "training_category_id": 0,
          "name": "All"
          }
          ]
          },
          "success": true
          }
         * 
         * @apiSuccess {Object} data
         * @apiSuccess {Boolean} success
         * 
         */
        $this->load->model('training/video');
        $this->load->model('tool/image');

        $this->document->setTitle("Video Library");

        if (isset($this->request->post['page'])) {
            $page = $this->request->post['page'];
        } else {
            $page = 1;
        }

        $training_category_id = 0;
        if (!empty((int) $this->request->post['training_category_id'])) {
            $training_category_id = $this->request->post['training_category_id'];
        }

        $filter_data = array(
            'training_category_id' => $training_category_id,
        );

        $data['categories'] = $data['videos'] = array();


        $videos = $this->model_training_video->getVideos($filter_data);
        //echo '<pre>'; print_r($videos); exit;
        if ($this->request->server['HTTPS']) {
            $base = $this->config->get('config_ssl');
        } else {
            $base = $this->config->get('config_url');
        }

        if ($videos) {
            foreach ($videos as $video) {
                if ($video['direct_link']) {

                    if (is_file(DIR_IMAGE . html_entity_decode($video['image'], ENT_QUOTES, 'UTF-8'))) {
                        $thumb = $base . UPLOAD_FOLDER . html_entity_decode($video['image'], ENT_QUOTES, 'UTF-8');
                    } else {
                        $thumb = $video['vimeo_thumbnail'] ? $video['vimeo_thumbnail'] : $base . UPLOAD_FOLDER . html_entity_decode('no_image.png', ENT_QUOTES, 'UTF-8');
                    }
                    $video_id = $video['training_video_id'];
                    $video_info = $this->model_training_video->getVideo($video_id);
                    

                    $data['videos'][] = array(
                        'training_video_id' => $video['training_video_id'],
                        'title' => $video['title'],
                        'description'=> html_entity_decode($video_info['description'], ENT_QUOTES, 'UTF-8'),
                        'vimeo_id' => $video['vimeo_id'],
                        'direct_link' => $video['direct_link'],
                        'duration' => $video['duration'],
                        'date' => date('M d, Y', strtotime($video['date'])),
                        'image' => $thumb,
                        'repittation' => $video['repittation'],
                        'show_on_app' => $video['show_on_app'],
                        'show_on_app_vl' => $video['show_on_app_vl']
                    );
                }
            }
        } else {
            $data['videos'] = null;
        }
// Categories

        $categories = $this->model_training_video->getCategories();
        if ($categories) {
            $data['categories'][] = array(
                'training_category_id' => "0",
                'name' => 'All',
                'show_on_app_vl' => "1",
            );

            foreach ($categories as $category) {
                $data['categories'][] = array(
                    'training_category_id' => $category['training_category_id'],
                    'name' => $category['title'],
                    'show_on_app_vl' => $category['show_on_app_vl'],
                );
            }
        } else {
            $data['categories'] = null;
        }
        $success = true;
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

    public function getTrainingCategory(){
        $this->load->model('training/video');  
        $traing_category = $this->model_training_video->getCategories();
        $success = true;
        $error = null;
        //echo '<pre>'; print_r($traing_category);exit;

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(
                json_encode(
                        array(
                            "data" => $traing_category ? $traing_category : null,
                            "success" => $success ? $success : false,
                            "error" => $error ? $error : null
                        )
                )
        );

       // echo '<pre>'; print_r($traing_category); exit;
    }

    public function weekly() {
        
        /**
         * @api {post} /mapi/training/videos/weekly Weekly Training Videos
         * @apiVersion 0.1.0
         * @apiName Weekly Videos
         * @apiGroup Training Videos
         * 
         * @apiParam {Int} body.page Optional
         * 
         * * @apiParamExample {array} Request-Example:
         *     [{
         *       
         *        "page"	: "1" 
         *     }]
         * 
         * @apiSuccessExample Success-Response:
         *     HTTP/1.1 200 OK
         * {
         *   "data": {
         *       "videos": [
         *          {
         *          "training_video_id": "42",
         *          "title": "Test Video Live Class Page",
         *          "vimeo_id": "2057107",
         *          "level": "0",
         *          "date": "Sep 09, 2020",
         *          "image": "https://i.vimeocdn.com/video/86729167_295x166.jpg",
         *          "duration": "6"
         *          }
         *          ],
         *      "latest_videos": [
         *           {
         *                "training_video_id": "43",
         *                "title": "testtesttesttesttes",
         *                "vimeo_id": "24417531",
         *                "date": "Sep 20, 2020",
         *                "image": "https://i.vimeocdn.com/video/159962564_295x166.jpg",
         *                "duration": "61"
         *            }
         *           ]
         *          },
         *      "success": true,
         *      "error": null
         * }
         * @apiSuccess {Object} data
         * @apiSuccess {Boolean} success
         * 
         */
        $this->load->model('training/video');
        $this->load->model('tool/image');
        $traing_category = $this->model_training_video->getCategories();
        //echo '<pre>'; print_r($traing_category); exit;
        if (isset($this->request->post['page'])) {
            $page = $this->request->post['page'];
        } else {
            $page = 1;
        }
        $limit = $this->config->get('theme_' . $this->config->get('config_theme') . '_product_limit');

        $filter_data = array(
            'weekly' => false,
            'sort' => 'v.date',
            'order' => 'DESC',
//            'start' => ($page - 1) * $limit,
//            'limit' => $limit
        );

       //$data['beginner_videos'] = null;
        $data['advance_videos'] = null;
        $training_category_id = $this->request->post['training_category_id'];
        $videos = $this->model_training_video->getVideos($filter_data,$training_category_id);
        //echo '<pre>'; print_r($videos); exit;  
        if ($this->request->server['HTTPS']) {
            $base = $this->config->get('config_ssl');
        } else {
            $base = $this->config->get('config_url');
        }

        if ($videos) {
            foreach ($videos as $key => $video) {
                if ($video['direct_link']) {
                    if (is_file(DIR_IMAGE . html_entity_decode($video['image'], ENT_QUOTES, 'UTF-8'))) {
                        $thumb = $base . UPLOAD_FOLDER . html_entity_decode($video['image'], ENT_QUOTES, 'UTF-8');
                    } else {
                        $thumb = $video['vimeo_thumbnail'] ? $video['vimeo_thumbnail'] : $base . UPLOAD_FOLDER . html_entity_decode('no_image.png', ENT_QUOTES, 'UTF-8');
                    }
                      $video_info = $this->model_training_video->getVideo($video['training_video_id']);
                    $_video = array(
                        'training_video_id' => $video['training_video_id'],
                        'title' => $video['title'],
                        'vimeo_id' => $video['vimeo_id'],
                        'direct_link' => $video['direct_link'],
                        'level' => $video['level'],
                        'date' => date('M d, Y', strtotime($video['date'])),
                        'image' => $thumb,
//                        'next_video'=>$videos[$key+1][],
                        'duration' => $video['duration'],
                         'repittation' => $video['repittation'],
                         'description'=> html_entity_decode($video_info['description'], ENT_QUOTES, 'UTF-8'),
                        
                    );
                    // if ($video['level']) {
                    //     $data['advance_videos'][] = $_video;
                    // } else {
                    //     $data['beginner_videos'][] = $_video;
                    // }

                    $data['advance_videos'][] = $_video;
                }
            }
        }
        $filter_data_latest = array(
            'sort' => 'v.sort_order',
            'order' => 'ASC',
            'start' => 0,
            'limit' => 10
        );

        $data['webinar_videos'] = array();

        $latest_videos = $this->model_training_video->getVideos($filter_data_latest);
        // echo "<pre>".print_r($latest_videos, true)."</pre>";

        if ($latest_videos) {
            if ($video['direct_link']) {
                foreach ($latest_videos as $video) {

                    if (is_file(DIR_IMAGE . html_entity_decode($video['image'], ENT_QUOTES, 'UTF-8'))) {
                        $thumb = $base . UPLOAD_FOLDER . html_entity_decode($video['image'], ENT_QUOTES, 'UTF-8');
                    } else {
                        $thumb = $video['vimeo_thumbnail'] ? $video['vimeo_thumbnail'] : $base . UPLOAD_FOLDER . html_entity_decode('no_image.png', ENT_QUOTES, 'UTF-8');
                    }
                     $video_info = $this->model_training_video->getVideo($video['training_video_id']);
                    $data['webinar_videos'][] = array(
                        'training_category_id'=>$video['training_category_id'],
                        'training_video_id' => $video['training_video_id'],
                        'title' => $video['title'],
                        'vimeo_id' => $video['vimeo_id'],
                        'date' => date('M d, Y', strtotime($video['date'])),
                        'direct_link' => $video['direct_link'],
                        'image' => $thumb,
                        'duration' => $video['duration'],
                         'repittation' => $video['repittation'],
                         'description'=> html_entity_decode($video_info['description'], ENT_QUOTES, 'UTF-8'),
                    );
                }
            }
        }

        $success = true;
        $error = null;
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

    public function detail() {

        /**
         * @api {post} /mapi/training/videos/detail Video Detail (Get Next & Previous Videos)
         * @apiVersion 0.1.0
         * @apiName Next Previous Videos
         * @apiGroup Training Videos
         * 
         * @apiParam {Int} training_video_id  Required
         * @apiParam {Int} virtual_classes = 1 (Optional)
         * 

         * @apiSuccessExample Success-Response:
         *     HTTP/1.1 200 OK
         * {
         *   "data": {
         *       "videos": [
         *          {
         *          "training_video_id": "42",
         *          "title": "Test Video Live Class Page",
         *          "vimeo_id": "2057107",
         *          "level": "0",
         *          "date": "Sep 09, 2020",
         *          "image": "https://i.vimeocdn.com/video/86729167_295x166.jpg",
         *          "duration": "6"
         *          }
         *          ],
         *      "latest_videos": [
         *           {
         *                "training_video_id": "43",
         *                "title": "testtesttesttesttes",
         *                "vimeo_id": "24417531",
         *                "date": "Sep 20, 2020",
         *                "image": "https://i.vimeocdn.com/video/159962564_295x166.jpg",
         *                "duration": "61"
         *            }
         *           ]
         *          },
         *      "success": true,
         *      "error": null
         * }
         * @apiSuccess {Object} data
         * @apiSuccess {Boolean} success
         * 
         */
        if (isset($this->request->post['training_video_id']) && !empty((int) $this->request->post['training_video_id'])) {
            $this->load->model('training/video');
            $this->load->model('tool/image');

            $filter['weekly'] = false;
            $curr_video = $this->model_training_video->getVideo($this->request->post['training_video_id']);

            $filter['training_video_id'] = $this->request->post['training_video_id'];
            $filter['sort_order'] = $curr_video['sort_order'];

            if (isset($this->request->post['virtual_classes']) && $this->request->post['virtual_classes'] == 1) {
                $filter['weekly'] = true;
                $filter['level'] = $curr_video['level'];
            }
            $data['next'] = null;
            $data['previous'] = null;
            if ($this->request->server['HTTPS']) {
                $base = $this->config->get('config_ssl');
            } else {
                $base = $this->config->get('config_url');
            }
            $next = $this->model_training_video->nextVideo($filter);

            if ($next) {
                if (is_file(DIR_IMAGE . html_entity_decode($next['image'], ENT_QUOTES, 'UTF-8'))) {
                    $nextthumb = $base . UPLOAD_FOLDER . html_entity_decode($next['image'], ENT_QUOTES, 'UTF-8');
                } else {
                    $nextthumb = $next['vimeo_thumbnail'] ? $next['vimeo_thumbnail'] : $base . UPLOAD_FOLDER . html_entity_decode('no_image.png', ENT_QUOTES, 'UTF-8');
                }

                $data['next'] = array(
                    "training_video_id" => $next['training_video_id'],
                    "title" => $next['title'],
                    'vimeo_id' => $next['vimeo_id'],
                    'direct_link' => $next['direct_link'],
                    'level' => $next['level'],
                    'date' => date('M d, Y', strtotime($next['date'])),
                    'image' => $nextthumb,
                    'duration' => $next['duration'],
                );
            }

            $previous = $this->model_training_video->previousVideo($filter);
            if ($previous) {
                if (is_file(DIR_IMAGE . html_entity_decode($previous['image'], ENT_QUOTES, 'UTF-8'))) {
                    $previousthumb = $base . UPLOAD_FOLDER . html_entity_decode($previous['image'], ENT_QUOTES, 'UTF-8');
                } else {
                    $previousthumb = $previous['vimeo_thumbnail'] ? $previous['vimeo_thumbnail'] : $base . UPLOAD_FOLDER . html_entity_decode('no_image.png', ENT_QUOTES, 'UTF-8');
                }

                $data['previous'] = array(
                    "training_video_id" => $previous['training_video_id'],
                    "title" => $previous['title'],
                    'vimeo_id' => $previous['vimeo_id'],
                    'direct_link' => $previous['direct_link'],
                    'level' => $previous['level'],
                    'date' => date('M d, Y', strtotime($previous['date'])),
                    'image' => $previousthumb,
                    'duration' => $previous['duration'],
                );
            }


            $success = true;
            $error = null;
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
        } else {
            return $this->load->controller('error/not_found');
        }
    }

}
