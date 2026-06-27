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

    // Initialize paths (IMPORTANT)
    $thumbnail_path = "";
    $pdf_path = "";

    /* -------------------------------------------
        VALIDATE REQUIRED FIELDS
    ------------------------------------------- */
    if (empty($title)) {
        $data['errorMessage'] = "Title is required!";
        echo json_encode($data);
        exit();
    }

    /* -------------------------------------------
        UPLOAD THUMBNAIL IMAGE
    ------------------------------------------- */
    /* -------------------------------------------
    UPLOAD IMAGE THUMBNAIL
------------------------------------------- */
    if (!empty($_FILES["image"]["name"])) {
        $img_dir = "images/about_thumbnail/";
    
        // Clean filename
        $originalName = trim($_FILES["image"]["name"]);
        $originalName = preg_replace('/\s+/', '_', $originalName);           // replace spaces with underscores
        $originalName = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $originalName); // remove special chars
    
        // Generate unique filename
        $img_name = uniqid() . "_" . basename($originalName);
        $img_file = $img_dir . $img_name;
    
        $ext = strtolower(pathinfo($img_file, PATHINFO_EXTENSION));
        $allowed_img = ["jpg", "jpeg", "png", "gif"];
    
        if (!in_array($ext, $allowed_img)) {
            $data['errorMessage'] = "Thumbnail must be JPG, JPEG, PNG or GIF!";
            echo json_encode($data);
            exit();
        }
    
        if (move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $img_file)) {
            $thumbnail_path = $img_file;
        }
    }

/* -------------------------------------------
    UPLOAD PDF FILE
------------------------------------------- */
    if (!empty($_FILES["pdf"]["name"])) {
        $pdf_dir = "pdfs/about_pdfs/";
    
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
        INSERT DATA INTO ABOUT TABLE
    ------------------------------------------- */
    $insertData = [
        "title"           => $title,
        "head"            => $about_head,
        "description"     => $description,
        "link"            => $video_link,
        "thumbnail"       => $thumbnail_path,
        "event_organiser" => $pdf_path,
        "create_at"       => $today
    ];

    $create = $crud->Create($insertData, "about");

    if ($create) {
        $data["successMessage"] = "About Section Saved Successfully!";
    } else {
        $data["errorMessage"] = "Database Error!";
    }

    echo json_encode($data);
}
?>
