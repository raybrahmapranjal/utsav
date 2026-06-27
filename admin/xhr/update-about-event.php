<?php
session_start();

if (!isset($_SESSION['userType']) || $_SESSION['userType'] !== "admin") {
    $_SESSION['errorLogin'] = "Access Denied!";
    header("Location: ../login");
    exit();
}

if (isset($_POST['about_id'])) {

    include '../../classes/Crud.php';
    $crud = new Crud();

    $about_id   = $_POST['about_id'];
    $title      = $_POST['title'];
    $head       = $_POST['head'];
    $video_link = $_POST['video_link'];
    $description = $_POST['description'];

    date_default_timezone_set("Asia/Kolkata");

    // Check if about data exists
    $countAbout = $crud->Count("about", "`id`='$about_id'");

    if ($countAbout <= 0) {
        echo json_encode(["errorMessage" => "Record not found"]);
        exit();
    }

    // Fetch Old Data (for deleting old image/pdf)
    $oldData = $crud->Read("about", "`id`='$about_id'");
    $oldImage = $oldData[0]['thumbnail'];
    $oldPdf   = $oldData[0]['event_organiser'];

    // Prepare update array
    $data = [
        "title"       => $title,
        "head"        => $head,
        "link"  => $video_link,
        "description" => $description
    ];

    /* --------------------------
        IMAGE UPLOAD (thumbnail)
    ---------------------------*/
    /* --------------------------
    IMAGE UPLOAD
---------------------------*/
    if (!empty($_FILES["image"]["name"])) {
        $target_dir = "images/about_thumbnail/";
    
        // Clean the filename
        $originalName = trim($_FILES["image"]["name"]);                       // remove leading/trailing spaces
        $originalName = preg_replace('/\s+/', '_', $originalName);            // replace spaces with underscores
        $originalName = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $originalName); // remove special characters
    
        $newImage = md5(time()) . "_" . basename($originalName);
        $target_file = $target_dir . $newImage;
    
        if (move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $target_file)) {
            $data["thumbnail"] = $target_file;
    
            // Delete old image
            if (!empty($oldImage) && file_exists("../" . $oldImage)) {
                unlink("../" . $oldImage);
            }
        }
    }

/* --------------------------
    PDF UPLOAD
---------------------------*/
   if (!empty($_FILES["pdf"]["name"])) {
        $target_dir_pdf = "pdfs/about_pdf/";
    
        // Ensure directory exists
        if (!is_dir("../" . $target_dir_pdf)) {
            mkdir("../" . $target_dir_pdf, 0777, true);
        }
    
        $originalPdf = trim($_FILES["pdf"]["name"]);
        $originalPdf = preg_replace('/\s+/', '_', $originalPdf);
        $originalPdf = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $originalPdf);
    
        $newPdf = md5(time() + 1) . "_" . basename($originalPdf);
        $target_file_pdf = $target_dir_pdf . $newPdf;
    
        if (move_uploaded_file($_FILES["pdf"]["tmp_name"], "../" . $target_file_pdf)) {
            $data["event_organiser"] = $target_file_pdf;
    
            // Delete old PDF
            if (!empty($oldPdf) && file_exists("../" . $oldPdf)) {
                unlink("../" . $oldPdf);
            }
        } else {
            echo json_encode(["errorMessage" => "PDF upload failed: " . $_FILES["pdf"]["error"]]);
            exit();
        }
    }


    // Update Database
    $update = $crud->Update("about", $data, "`id`='$about_id'");

    if ($update) {
        echo json_encode(["successMessage" => "About section updated successfully!"]);
    } else {
        echo json_encode(["errorMessage" => "Failed to update."]);
    }
}
?>
