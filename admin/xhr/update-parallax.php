<?php
session_start();

if (!isset($_SESSION['userType']) || $_SESSION['userType'] !== "admin") {
    $_SESSION['errorLogin'] = "Access Denied!";
    header("Location: ../login");
    exit();
}

if (isset($_POST['parallax_id'])) {

    include '../../classes/Crud.php';
    $crud = new Crud();

    $parallax_id   = $_POST['parallax_id'];
    $title      = $_POST['title'];
    $head       = $_POST['head'];
   
    $description = $_POST['description'];

    date_default_timezone_set("Asia/Kolkata");

    // Check if about data exists
    $countAbout = $crud->Count("parallex", "`id`='$parallax_id'");

    if ($countAbout <= 0) {
        echo json_encode(["errorMessage" => "Record not found"]);
        exit();
    }

    // Fetch Old Data (for deleting old image/pdf)
    $oldData = $crud->Read("parallex", "`id`='$parallax_id'");
    $oldImage = $oldData[0]['image'];


    // Prepare update array
    $data = [
        "title"       => $title,
        "head"        => $head,
     
        "description" => $description
    ];

    /* --------------------------
        IMAGE UPLOAD (thumbnail)
    ---------------------------*/
    if (!empty($_FILES["image"]["name"])) {

        $target_dir = "images/parallex_image/";
    
        // Remove leading/trailing spaces and replace multiple spaces with single underscore
        $originalName = trim($_FILES["image"]["name"]);
        $originalName = preg_replace('/\s+/', '_', $originalName);
    
        // Generate new unique name
        $newImage = md5(time()) . "_" . basename($originalName);
    
        $target_file = $target_dir . $newImage;
    
        if (move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $target_file)) {
            $data["image"] = $target_file;
    
            // Delete old image if exists
            if (!empty($oldImage) && file_exists("../" . $oldImage)) {
                unlink("../" . $oldImage);
            }
        }
    }

   

    // Update Database
    $update = $crud->Update("parallex", $data, "`id`='$parallax_id'");

    if ($update) {
        echo json_encode(["successMessage" => "Parallax section updated successfully!"]);
    } else {
        echo json_encode(["errorMessage" => "Failed to update."]);
    }
}
?>
