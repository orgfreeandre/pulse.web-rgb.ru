<?php
class ModelExtensionModulePulseFilter extends Model {

    public function getFilterData($category_id) {

        $allowed_options = $this->config->get('pulse_filter_options') ?: [];
        $allowed_attributes = $this->config->get('pulse_filter_attributes') ?: [];

        if (!$allowed_options && !$allowed_attributes) {
            return [];
        }

        $filters = [];

        /* ---------- OPTIONS ---------- */

        if ($allowed_options) {

            $query = $this->db->query("
                SELECT pov.option_id, od.name as option_name,
                       pov.option_value_id, ovd.name as value_name
                FROM " . DB_PREFIX . "product_option_value pov
                LEFT JOIN " . DB_PREFIX . "option_description od
                    ON (pov.option_id = od.option_id)
                LEFT JOIN " . DB_PREFIX . "option_value_description ovd
                    ON (pov.option_value_id = ovd.option_value_id)
                LEFT JOIN " . DB_PREFIX . "product_to_category p2c
                    ON (pov.product_id = p2c.product_id)
                WHERE p2c.category_id = '" . (int)$category_id . "'
                AND pov.option_id IN (" . implode(',', array_map('intval',$allowed_options)) . ")
                AND od.language_id = '" . (int)$this->config->get('config_language_id') . "'
                AND ovd.language_id = '" . (int)$this->config->get('config_language_id') . "'
                GROUP BY pov.option_value_id
            ");

            foreach ($query->rows as $row) {

                $filters['options'][$row['option_id']]['name'] = $row['option_name'];

                $filters['options'][$row['option_id']]['values'][] = [
                    'id'   => $row['option_value_id'],
                    'name' => $row['value_name']
                ];
            }
        }

        /* ---------- ATTRIBUTES ---------- */

        if ($allowed_attributes) {

            $query = $this->db->query("
                SELECT pa.attribute_id, ad.name, pa.text
                FROM " . DB_PREFIX . "product_attribute pa
                LEFT JOIN " . DB_PREFIX . "attribute_description ad
                    ON (pa.attribute_id = ad.attribute_id)
                LEFT JOIN " . DB_PREFIX . "product_to_category p2c
                    ON (pa.product_id = p2c.product_id)
                WHERE p2c.category_id = '" . (int)$category_id . "'
                AND pa.attribute_id IN (" . implode(',', array_map('intval',$allowed_attributes)) . ")
                AND ad.language_id = '" . (int)$this->config->get('config_language_id') . "'
                GROUP BY pa.text
            ");

            foreach ($query->rows as $row) {

                $filters['attributes'][$row['attribute_id']]['name'] = $row['name'];

                $filters['attributes'][$row['attribute_id']]['values'][] = [
                    'text' => $row['text']
                ];
            }
        }

        return $filters;
    }
}
