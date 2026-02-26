<?php
class ControllerExtensionModulePulseFilter extends Controller {

    public function index() {

        if (!$this->config->get('pulse_filter_status')) {
            return;
        }

        if (!isset($this->request->get['path'])) {
            return;
        }

        $this->load->model('extension/module/pulse_filter');

        $category_id = (int)end(explode('_', $this->request->get['path']));

        $data['filters'] = $this->model_extension_module_pulse_filter
            ->getFilterData($category_id);

        if (!$data['filters']) {
            return;
        }

        return $this->load->view(
            'extension/module/pulse_filter',
            $data
        );
    }
}
