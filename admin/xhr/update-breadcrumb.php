<?php
session_start();

// Only admin can access
if (!isset($_SESSION['userType']) || $_SESSION['userType'] !== "admin") {
    $_SESSION['errorLogin'] = "Access Denied!";
    header("Location: ../login");
    exit();
}

include '../../classes/Crud.php';
$crud = new Crud();

if (isset($_POST['breadcrumb_id'])) {

    $breadcrumb_id = $_POST['breadcrumb_id'];

    // Fetch old image
    $row = $crud->Read("breadcrumb_banner", "id='$breadcrumb_id'");
    $oldImage = $row[0]['img'];

    $data = [
        'img' => $oldImage // default: keep old image
    ];

    // If new image uploaded
    if (!empty($_FILES["image"]["name"])) {
        $target_dir = "images/breadcrumb_image/";
    
        // Clean the original file name
        $originalName = trim($_FILES["image"]["name"]);                // remove leading/trailing spaces
        $originalName = preg_replace('/\s+/', '_', $originalName);     // replace internal spaces with underscores
        $originalName = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $originalName); // remove special chars
    
        // Generate unique file name
        $target_file = $target_dir . md5(time()) . "_" . basename($originalName);
    
        if (move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $target_file)) {
            
            // Delete old image if exists
            if (!empty($oldImage) && file_exists("../" . $oldImage)) {
                unlink("../" . $oldImage);
            }
    
            $data['img'] = $target_file;
        }
    }


    // Update DB
    $update = $crud->Update("breadcrumb_banner", $data, "id='$breadcrumb_id'");

    if ($update) {
        echo json_encode(["successMessage" => "Photo updated successfully"]);
    } else {
        echo json_encode(["errorMessage" => "Update failed"]);
    }
}
