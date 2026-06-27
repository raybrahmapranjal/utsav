<?php
session_start();

if (!isset($_SESSION['userType']) || $_SESSION['userType'] !== "admin") {
    $_SESSION['errorLogin'] = "Access Denied!";
    header("Location: ../login");
    exit();
}

if (isset($_POST['video_id'])) {

    include '../../classes/Crud.php';
    $crud = new Crud();

    $video_id   = $_POST['video_id'];
    $video_link = $_POST['video_link'];

    date_default_timezone_set("Asia/Kolkata");

    // Check if video exists
    $countVideo = $crud->Count("videogallery", "`id`='$video_id'");
    if ($countVideo <= 0) {
        echo json_encode(["errorMessage" => "Record not found"]);
        exit();
    }

    // Fetch old data
    $oldData = $crud->Read("videogallery", "`id`='$video_id'");
    $oldImage = $oldData[0]['thumbnail'];

    // Prepare update array
    $data = ["video_link" => $video_link];

    /* --------------------------
        IMAGE UPLOAD (thumbnail)
    ---------------------------*/
    if (!empty($_FILES["image"]["name"])) {

        $target_dir = "images/video_thumbnail/";

        // Clean and sanitize filename
        $originalName = trim($_FILES["image"]["name"]);                       // remove leading/trailing spaces
        $originalName = preg_replace('/\s+/', '_', $originalName);             // replace spaces with underscore
        $originalName = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $originalName); // remove unsafe chars

        $target_file = $target_dir . md5(time()) . "_" . $originalName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $target_file)) {
            $data["thumbnail"] = $target_file;

            // Delete old image
            if (!empty($oldImage) && file_exists("../" . $oldImage)) {
                unlink("../" . $oldImage);
            }
        } else {
            echo json_encode(["errorMessage" => "Failed to upload new thumbnail."]);
            exit();
        }
    }

    // Update Database
    $update = $crud->Update("videogallery", $data, "`id`='$video_id'");

    if ($update) {
        echo json_encode(["successMessage" => "Video Gallery updated successfully!"]);
    } else {
        echo json_encode(["errorMessage" => "Failed to update."]);
    }
}
?>
