<?php
session_start();

if (!isset($_SESSION['userType']) || $_SESSION['userType'] !== "admin") {
    $_SESSION['errorLogin'] = "Access Denied!";
    header("Location: ../login");
    exit();
}

if (isset($_POST['event_id'])) {

    include '../../classes/Crud.php';
    $crud = new Crud();

    $event_id = $_POST['event_id'];

    date_default_timezone_set("Asia/Kolkata");

    // Check record exists
    $count = $crud->Count("event_details", "`id`='$event_id'");

    if ($count <= 0) {
        echo json_encode(["errorMessage" => "Record not found"]);
        exit();
    }

    // Fetch old PDF
    $oldData = $crud->Read("event_details", "`id`='$event_id'");
    $oldPdf = $oldData[0]['event_pdf'];

    // Data array
    $data = [];

    /* ------------------------------
        HANDLE PDF UPLOAD
    -------------------------------*/
      if (!empty($_FILES["pdf"]["name"])) {
        $target_dir_pdf = "pdfs/event_details_pdfs/";
    
        // Clean the filename
        $originalPdf = trim($_FILES["pdf"]["name"]);
        $originalPdf = preg_replace('/\s+/', '_', $originalPdf);
        $originalPdf = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $originalPdf);
    
        $newPdf = md5(time() + 1) . "_" . basename($originalPdf);
        $target_file_pdf = $target_dir_pdf . $newPdf;
    
        if (move_uploaded_file($_FILES["pdf"]["tmp_name"], "../" . $target_file_pdf)) {
            $data["event_pdf"] = $target_file_pdf;
    
            // Delete old PDF
            if (!empty($oldPdf) && file_exists("../" . $oldPdf)) {
                unlink("../" . $oldPdf);
            }
        }
    }

    // Update row
    $update = $crud->Update("event_details", $data, "`id`='$event_id'");

    if ($update) {
        echo json_encode(["successMessage" => "Event details updated successfully!"]);
    } else {
        echo json_encode(["errorMessage" => "Failed to update."]);
    }
}
?>
