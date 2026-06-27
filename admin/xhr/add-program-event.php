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

    // Default empty
    $pdf_path = "";

    /* -------------------------------------------
        UPLOAD PDF FILE
    ------------------------------------------- */
    if (!empty($_FILES["pdf"]["name"])) {
        $pdf_dir = "pdfs/event_details_pdfs/";
    
        // Clean filename
        $originalName = trim($_FILES["pdf"]["name"]);
        $originalName = preg_replace('/\s+/', '_', $originalName);
        $originalName = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $originalName);
    
        // Generate unique filename
        $pdf_name = uniqid() . "_" . basename($originalName);
        $pdf_file = $pdf_dir . $pdf_name;
    
        $ext = strtolower(pathinfo($pdf_file, PATHINFO_EXTENSION));
    
        if ($ext !== "pdf") {
            $data['errorMessage'] = "Only PDF files are allowed!";
            echo json_encode($data);
            exit();
        }
    
        if (move_uploaded_file($_FILES["pdf"]["tmp_name"], "../" . $pdf_file)) {
            $pdf_path = $pdf_file;
        }
    }

    /* -------------------------------------------
        NOW VALIDATE REQUIRED FIELD  
    ------------------------------------------- */
    if (empty($pdf_path)) {
        $data['errorMessage'] = "PDF is required!";
        echo json_encode($data);
        exit();
    }

    /* -------------------------------------------
        INSERT INTO DATABASE
    ------------------------------------------- */
    $insertData = [
        "event_pdf" => $pdf_path,
        "created_at" => $today
    ];

    $create = $crud->Create($insertData, "event_details");

    if ($create) {
        $data["successMessage"] = "Events PDF Saved Successfully!";
    } else {
        $data["errorMessage"] = "Database Error!";
    }

    echo json_encode($data);
}
?>
