<?php
defined('MOODLE_INTERNAL') || die();

function block_calculator_save_history($operation, $result) {
    global $DB, $USER;
   
    $record = new stdClass();
    $record->userid = $USER->id;
    $record->operation = $operation;
    $record->result = $result;
    $record->timecreated = time();
   
    return $DB->insert_record('block_calculator_hist', $record);
}