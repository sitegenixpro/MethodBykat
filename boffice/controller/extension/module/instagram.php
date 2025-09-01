<?php
class ControllerExtensionModuleInstagram extends Controller {
	private $error = array();

	public function index() {
		  
		$this->load->language('extension/module/instagram');

		$this->document->setTitle($this->language->get('heading_title'));
  
		$this->load->model('setting/setting');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			 
			$this->model_setting_setting->editSetting('module_instagram', $this->request->post);
  
			$this->session->data['success'] = $this->language->get('text_success');
			$this->response->redirect($this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true));

 		}
    

		if(isset($this->session->data['success_instagram'])) {
			$data['text_success_clear'] = $this->session->data['success_instagram'];

			unset($this->session->data['success_instagram']);
		}else{
			$data['text_success_clear'] = '';
		}

		if (isset($this->session->data['error_instagram'])) {
			$data['error_warning'] = $this->session->data['error_instagram'];

			unset($this->session->data['error_instagram']);
		} elseif (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if (isset($this->session->data['success'])) {
			$data['success'] = $this->session->data['success'];

			unset($this->session->data['success']);
		} else {
			$data['success'] = '';
		}

		if (isset($this->error['instagram_access_token'])) {
			$data['error_access_token'] = $this->error['instagram_access_token'];
		} else {
			$data['error_access_token'] = '';
		}

		if (isset($this->error['instagram_photo_amount'])) {
			$data['error_photo_amount'] = $this->error['instagram_photo_amount'];
		} else {
			$data['error_photo_amount'] = '';
		}			
  
		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
			);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_extension'),
			'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true)
			);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('extension/module/instagram', 'user_token=' . $this->session->data['user_token'], true)
			);

		$data['action'] = $this->url->link('extension/module/instagram', 'user_token=' . $this->session->data['user_token'], true);
		$data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true);

		if (isset($this->request->post['module_instagram_access_token'])) {
			$data['module_instagram_access_token'] = $this->request->post['module_instagram_access_token'];
		} else {
			$data['module_instagram_access_token'] = $this->config->get('module_instagram_access_token');
		}		

		if (isset($this->request->post['module_instagram_photo_amount'])) {
			$data['instagram_photo_amount'] = $this->request->post['module_instagram_photo_amount'];
		} elseif ($this->config->get('module_instagram_photo_amount')) {
			$data['module_instagram_photo_amount'] = $this->config->get('module_instagram_photo_amount');
		}else{
			$data['module_instagram_photo_amount'] = 50;
		}		
 
		if (isset($this->request->post['module_instagram_status'])) {
			$data['module_instagram_status'] = $this->request->post['module_instagram_status'];
		} else {
			$data['module_instagram_status'] = $this->config->get('module_instagram_status');
		} 
		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/module/instagram', $data));
	}	

	protected function validate() {
		if (!$this->user->hasPermission('modify', 'extension/module/instagram')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if (!$this->request->post['module_instagram_access_token']) {
			$this->error['instagram_access_token'] = $this->language->get('error_access_token');
		}

		if (!is_numeric($this->request->post['module_instagram_photo_amount'])){
			$this->error['instagram_photo_amount'] = $this->language->get('error_photo_amount');
		}	 
		return !$this->error;
	}
}