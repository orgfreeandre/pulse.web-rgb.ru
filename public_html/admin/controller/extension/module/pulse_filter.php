<?php
class ControllerExtensionModulePulseFilter extends Controller {

    private $error = [];

    public function index() {

        $this->load->language('extension/module/pulse_filter');
        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('setting/setting');
        $this->load->model('catalog/option');
        $this->load->model('catalog/attribute');

        if ($this->request->server['REQUEST_METHOD'] == 'POST') {

            $this->model_setting_setting->editSetting(
                'pulse_filter',
                $this->request->post
            );

            $this->session->data['success'] =
                $this->language->get('text_success');

            $this->response->redirect(
                $this->url->link(
                    'extension/module/pulse_filter',
                    'user_token=' . $this->session->data['user_token'],
                    true
                )
            );
        }

        $data['heading_title'] = $this->language->get('heading_title');
        $data['text_success']  = $this->language->get('text_success');

        $data['pulse_filter_status'] =
            $this->config->get('pulse_filter_status');

        $data['pulse_logic_options'] =
            $this->config->get('pulse_logic_options') ?: 'OR';

        $data['pulse_logic_attributes'] =
            $this->config->get('pulse_logic_attributes') ?: 'AND';

        $data['pulse_filter_options'] =
            $this->config->get('pulse_filter_options') ?: [];

        $data['pulse_filter_attributes'] =
            $this->config->get('pulse_filter_attributes') ?: [];

        $data['options'] = $this->model_catalog_option->getOptions();
        $data['attributes'] = $this->model_catalog_attribute->getAttributes();

        $data['action'] = $this->url->link(
            'extension/module/pulse_filter',
            'user_token=' . $this->session->data['user_token'],
            true
        );

        $data['cancel'] = $this->url->link(
            'marketplace/extension',
            'user_token=' . $this->session->data['user_token'],
            true
        );

        $data['user_token'] = $this->session->data['user_token'];

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput(
            $this->load->view('extension/module/pulse_filter', $data)
        );
    }
}
