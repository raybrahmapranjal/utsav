<?php
session_start();

if (!isset($_SESSION['userType']) || $_SESSION['userType'] != "admin") {
    echo json_encode(['errorMessage' => "Access Denied"]);
    header("location: ../login");
    exit;
}

include '../../classes/Crud.php';
$crud = new Crud();

if (!empty($_FILES['image']['name'])) {

    $target_dir = "images/website_logo/";

    // Sanitize file name
    $originalName = trim($_FILES["image"]["name"]);                       // remove leading/trailing spaces
    $originalName = preg_replace('/\s+/', '_', $originalName);             // replace spaces with underscores
    $originalName = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $originalName); // remove unsafe chars

    $target_file = $target_dir . md5(time()) . "_" . $originalName;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $target_file)) {
        
        $data = [
            "app_name"     => "Priti-Lagnik Maha Mahotsav 2025",
            "logo"         => $target_file,
            "created_date" => date("Y-m-d")
        ];

        $insert = $crud->Create($data, "details");

        if ($insert) {
            echo json_encode(["successMessage" => "Logo Uploaded Successfully!"]);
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
