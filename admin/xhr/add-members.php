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

    $target_path = "";

    /* -------------------------------------------
        VALIDATE REQUIRED FIELDS
    ------------------------------------------- */
    if (empty($member_name)) {
        $data['errorMessage'] = "Title is required!";
        echo json_encode($data);
        exit();
    }

    /* -------------------------------------------
        UPLOAD THUMBNAIL IMAGE
    ------------------------------------------- */
    if (!empty($_FILES["image"]["name"])) {

        $img_dir = "images/members_image/";
    
        // Clean the original filename
        $originalName = trim($_FILES["image"]["name"]);                     // remove leading/trailing spaces
        $originalName = preg_replace('/\s+/', '_', $originalName);           // replace spaces with underscores
        $originalName = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $originalName); // remove unsafe characters
    
        $img_name = uniqid() . "_" . $originalName;
        $img_file = $img_dir . $img_name;
    
        // Ensure extension is lowercase
        $ext = strtolower(pathinfo($img_file, PATHINFO_EXTENSION));
        $allowed_img = ["jpg", "jpeg", "png", "gif"];
    
        if (!in_array($ext, $allowed_img)) {
            $data['errorMessage'] = "Thumbnail must be JPG, JPEG, PNG or GIF!";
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
        "name"  => $member_name,
        "designation"  => $member_designation,
        "image" => $target_path,
      
        "created_at"=> $today
    ];

    $create = $crud->Create($insertData, "members");

    if ($create) {
        $data["successMessage"] = "Members added Successfully!";
    } else {
        $data["errorMessage"] = "Database Error!";
    }

    echo json_encode($data);
}
?>
