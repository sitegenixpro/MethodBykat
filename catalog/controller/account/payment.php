<?php

class ControllerAccountPayment extends Controller {

    public function index() {
        if (!$this->customer->isLogged()) {
            $this->session->data['redirect'] = $this->url->link('account/payment', '', true);

            $this->response->redirect($this->url->link('account/login', '', true));
        }

        $this->load->language('account/order');

        $this->document->setTitle($this->language->get('heading_title'));

        $url = '';

        if (isset($this->request->get['page'])) {
            $url .= '&page=' . $this->request->get['page'];
        }

        if (isset($this->request->get['page'])) {
            $page = $this->request->get['page'];
        } else {
            $page = 1;
        }

        $data['payments'] = array();

        $this->load->model('account/payment');

        $payment_total = $this->model_account_payment->paymentHistoryTotal();

        $results = $this->model_account_payment->paymentHistory(($page - 1) * 10, 10);


        foreach ($results as $result) {
            $data['payments'][] = array(
                'payment_id' => $result['payment_id'],
                'amount' => $result['amount'],
                'currency' => $result['currency'],
                'response' => $result['response'],
                'trial' => $result['trial'],
                'date' => date('d M Y', strtotime($result['date'])),
                'status' => $result['status'] ? "Success" : "Failed"
            );
        }


        $pagination = new Pagination();
        $pagination->total = $payment_total;
        $pagination->page = $page;
        $pagination->limit = 10;
        $pagination->url = $this->url->link('account/payment', 'page={page}', true);

        $data['pagination'] = $pagination->render();

        $data['results'] = sprintf($this->language->get('text_pagination'), ($payment_total) ? (($page - 1) * 10) + 1 : 0, ((($page - 1) * 10) > ($payment_total - 10)) ? $payment_total : ((($page - 1) * 10) + 10), $payment_total, ceil($payment_total / 10));

        $data['continue'] = $this->url->link('account/account', '', true);
        $data['THEME_PATH'] = THEME_PATH;

        $data['column_left'] = $this->load->controller('common/column_left');
        $data['column_right'] = $this->load->controller('common/column_right');
        $data['content_top'] = $this->load->controller('common/content_top');
        $data['content_bottom'] = $this->load->controller('common/content_bottom');
        $data['footer'] = $this->load->controller('common/footer');
        $data['header'] = $this->load->controller('common/header');

        $this->response->setOutput($this->load->view('account/payment_history', $data));
    }

}
