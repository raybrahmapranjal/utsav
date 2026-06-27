<?php
session_start();
require_once "crud.php";

$crud = new Crud();

// Count only once per session
if (!isset($_SESSION['site_visited'])) {

    // Get current value
    $data = $crud->Read("counter", "id=1");
    $current_count = $data[0]['total_visits'];

    // Prepare correct update array
    $updateData = [
        "total_visits" => $current_count + 1
    ];

    // Correct Update call as per  CRUD
    $crud->Update("counter", $updateData, "id=1");

    $_SESSION['site_visited'] = true;
}

// Always fetch updated value for display
$counterData = $crud->Read("counter", "id=1");
$visitor_count = $counterData[0]['total_visits'];
?>