<?php
session_start();

if (!isset($_SESSION['userType']) || $_SESSION['userType'] != "admin") {
    echo json_encode(['errorMessage' => "Access Denied"]);
    header("location: ../login");
    exit();
}

include '../../classes/Crud.php';
$crud = new Crud();

if (!empty($_FILES['image']['name'])) {

    $target_dir = "images/breadcrumb_image/";

    // Clean the original file name
    $originalName = trim($_FILES["image"]["name"]);                // remove leading/trailing spaces
    $originalName = preg_replace('/\s+/', '_', $originalName);     // replace spaces with underscores
    $originalName = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $originalName); // remove special characters

    // Generate unique file name
    $file_name = md5(time()) . "_" . basename($originalName);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $target_file)) {
        
        $data = [
            "img" => $target_file,
            "created_at" => date("Y-m-d")
        ];

        $insert = $crud->Create($data,"breadcrumb_banner");

        if ($insert) {
            echo json_encode(["successMessage" => "Photo Uploaded Successfully!"]);
        } else {
            echo json_encode(["errorMessage" => "Database Error"]);
        }
    } else {
        echo json_encode(["errorMessage" => "File Upload Failed"]);
    }
}

else {
    echo json_encode(["errorMessage" => "No file selected"]);
}
?>
