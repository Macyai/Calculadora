<?php
// blocks/calculator/process_op.php
require_once('../../config.php');
require_login();

// Recibimos los datos del botón "="
$operation = required_param('operation', PARAM_TEXT);
$result    = required_param('result', PARAM_TEXT);

global $DB, $USER;

$record = new stdClass();
$record->userid      = $USER->id;
$record->operation   = $operation;
$record->result      = $result;
$record->timecreated = time();

// Insertamos en la base de datos de Moodle
$DB->insert_record('block_calculator_hist', $record);

echo json_encode(['status' => 'success']);