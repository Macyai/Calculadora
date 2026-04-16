<?php
// blocks/calculator/block_calculator.php
defined('MOODLE_INTERNAL') || die();

class block_calculator extends block_base {

    public function init() {
        $this->title = 'Calculadora';
    }

    public function get_content() {
        global $DB, $USER;

        if ($this->content !== null) {
            return $this->content;
        }

        $this->content = new stdClass();

        // Obtener historial de la DB
        $history = [];
        try {
            $history = $DB->get_records('block_calculator_hist', ['userid' => $USER->id], 'timecreated DESC', '*', 0, 5);
        } catch (Exception $e) {
            // Tabla no lista todavía
        }

        $this->content->text = $this->page->get_renderer('core')->render_from_template(
            'block_calculator/calculator',
            [
                'displayid' => 'calc_' . $this->instance->id,
                'history'   => array_values($history)
            ]
        );

        return $this->content;
    }
}