<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../classes/Crud.php'; // adjust path if needed

$crud = new Crud();

// Fetch the latest or first about-us entry
$data = $crud->Read('aboutus', '1 ORDER BY id DESC LIMIT 1');

if ($data && count($data) > 0) {
    echo json_encode([
        "success" => true,
        "data" => $data
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "No About Us data found"
    ]);
}
?>
