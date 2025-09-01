<?php
class ControllerErrorNotFound extends Controller {
	public function index() {
		  header("HTTP/1.0 404 Not Found");
        header("Content-type:application/json");

        $data['success'] = false;
        $data['error'] = 'Permissions Denied! Invalid call to api.';
        $data['data'] = null;
        echo json_encode($data);
        exit;

	}
}