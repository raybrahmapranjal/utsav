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
    $target_path = "";
   

    /* -------------------------------------------
        VALIDATE REQUIRED FIELDS
    ------------------------------------------- */
    if (empty($parallex_title)) {
        $data['errorMessage'] = "Title is required!";
        echo json_encode($data);
        exit();
    }

    /* -------------------------------------------
        UPLOAD THUMBNAIL IMAGE
    ------------------------------------------- */
    if (!empty($_FILES["image"]["name"])) {

        $img_dir = "images/parallex_image/";
    
        // Clean the original file name
        $originalName = trim($_FILES["image"]["name"]);             // remove leading/trailing spaces
        $originalName = preg_replace('/\s+/', '_', $originalName);  // replace internal spaces with underscore
        $originalName = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $originalName); // remove special characters
    
        // Generate unique file name
        $img_name = uniqid() . "_" . basename($originalName);
        $img_file = $img_dir . $img_name;
    
        $ext = strtolower(pathinfo($img_file, PATHINFO_EXTENSION));
        $allowed_img = ["jpg", "jpeg", "png", "gif"];
    
        if (!in_array($ext, $allowed_img)) {
            $data['errorMessage'] = "Image must be JPG, JPEG, PNG or GIF!";
            echo json_encode($data);
            exit();
        }
    
        if (move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $img_file)) {
            $target_path = $img_file;
        }
    }



    /* -------------------------------------------
        INSERT DATA INTO ABOUT TABLE
    ------------------------------------------- */
    $insertData = [
        "title"           => $parallex_title,
        "head"            => $parallex_head,
        "description"     => $description,
       
        "image"       => $target_path,
       
        "created_at"       => $today
    ];

    $create = $crud->Create($insertData, "parallex");

    if ($create) {
        $data["successMessage"] = "Parallax Section Saved Successfully!";
    } else {
        $data["errorMessage"] = "Database Error!";
    }

    echo json_encode($data);
}
?>
