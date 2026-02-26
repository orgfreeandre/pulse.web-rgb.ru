<?php
class ControllerProductPulseFilter extends Controller {

    public function index() {

        $json = [];

        $input = json_decode(file_get_contents('php://input'), true);

        if (!$input) {
            $input = [];
        }

        $this->load->model('catalog/pulse_filter');

        $json['products'] = $this->model_catalog_pulse_filter
            ->getFilteredProducts($input);

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }
}
