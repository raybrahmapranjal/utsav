<?php
session_start();

if (!isset($_SESSION['userType']) || $_SESSION['userType'] != "admin") {
    $_SESSION['errorLogin'] = "Access Denied!";
    header("location: ../login");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    include '../../classes/Crud.php';
    $crud = new Crud();

    date_default_timezone_set("Asia/Kolkata");
    $today = date("Y-m-d");

    extract($_POST);
    $data = [];

    // Validate required field
    if (empty($video_link)) {
        echo json_encode(['errorMessage' => "Video link is required!"]);
        exit();
    }

    $thumbnail_path = ""; // default

    /* -------------------------------------------
        UPLOAD THUMBNAIL IMAGE
    ------------------------------------------- */
    if (!empty($_FILES["image"]["name"])) {

        $img_dir = "images/video_thumbnail/";

        // Clean and sanitize filename
        $originalName = trim($_FILES["image"]["name"]);                     // remove leading/trailing spaces
        $originalName = preg_replace('/\s+/', '_', $originalName);           // replace spaces with underscore
        $originalName = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $originalName); // remove unsafe chars

        $img_file = $img_dir . uniqid() . "_" . $originalName;

        $ext = strtolower(pathinfo($img_file, PATHINFO_EXTENSION));
        $allowed_img = ["jpg", "jpeg", "png", "gif"];

        if (!in_array($ext, $allowed_img)) {
            echo json_encode(['errorMessage' => "Thumbnail must be JPG, JPEG, PNG or GIF!"]);
            exit();
        }

        if (move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $img_file)) {
            $thumbnail_path = $img_file;
        } else {
            echo json_encode(['errorMessage' => "Failed to upload thumbnail!"]);
            exit();
        }
    }

    // Insert into database
    $insertData = [
        "video_link" => $video_link,
        "thumbnail"  => $thumbnail_path,
        "created_at" => $today
    ];

    $create = $crud->Create($insertData, "videogallery");

    if ($create) {
        echo json_encode(['successMessage' => "Video saved successfully!"]);
    } else {
        echo json_encode(['errorMessage' => "Database Error!"]);
    }
}
?>
