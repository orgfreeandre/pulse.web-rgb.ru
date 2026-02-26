<?php
class ControllerExtensionThemePulse extends Controller {

    public function footerEvent(&$route, &$data) {

        $data['pulse_footer_links'] = $this->config->get('theme_pulse_footer_links');

    }

    public function headerEvent(&$route, &$data) {
        if ($this->config->get('theme_pulse_status')) {
            $this->document->addStyle('catalog/view/theme/pulse/stylesheet/stylesheet.css?v=' . time());
            $this->document->addStyle('catalog/view/theme/pulse/stylesheet/minimal.css?v=' . time());
        }
    }
}
