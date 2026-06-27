<?php
session_start();

if (!isset($_SESSION['userType']) || $_SESSION['userType'] != "admin") {
    echo json_encode(['errorMessage' => "Access Denied"]);
    exit;
}

include '../../classes/Crud.php';
$crud = new Crud();

if (!empty($_FILES['image']['name'])) {

    $target_dir = "images/photo_gallery/";

    // Clean and sanitize filename
    $originalName = trim($_FILES["image"]["name"]);                       // remove leading/trailing spaces
    $originalName = preg_replace('/\s+/', '_', $originalName);             // replace internal spaces with underscore
    $originalName = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $originalName); // remove unsafe characters

    $target_file = $target_dir . md5(time()) . "_" . $originalName;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $target_file)) {
        
        $data = [
            "img" => $target_file,
            "created_at" => date("Y-m-d")
        ];

        $insert = $crud->Create($data, "photogallery");

        if ($insert) {
            echo json_encode(["successMessage" => "Photo Uploaded Successfully!"]);
        } else {
            echo json_encode(["errorMessage" => "Database Error"]);
        }

    } else {
        echo json_encode(["errorMessage" => "File Upload Failed"]);
    }

} else {
    echo json_encode(["errorMessage" => "No file selected"]);
}
?>
