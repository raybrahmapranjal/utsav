<?php
session_start();

if (isset($_SESSION['userType'])) {
    if ($_SESSION['userType'] != "admin") {
        $_SESSION['errorLogin'] = "Access Denied!";
        header('location: ../login');
        exit();
    }
}

if (isset($_POST['hero_title'])) {

    include '../../classes/Crud.php';
    $crud = new Crud();

    date_default_timezone_set("Asia/Kolkata");
    $today = date("Y-m-d");
    $time = date("H:i:s");

    extract($_POST); 

    $data = [];

    $countHero = $crud->Count("hero_section", "`title`='$hero_title'");
    if ($countHero > 0) {
        $data['errorMessage'] = "Country Name Already Exists.";
        echo json_encode($data);
        exit();
    }

    $target_dir = "images/herobanner/";

    // Clean the uploaded file name
    $originalName = trim($_FILES["image"]["name"]);                      // remove leading/trailing spaces
    $originalName = preg_replace('/\s+/', '_', $originalName);           // replace spaces with underscores
    $originalName = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $originalName); // remove special characters

    $unique_name = md5(time()) . "_" . basename($originalName);
    $target_file = $target_dir . $unique_name;
    $uploadOk = 1;

    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if (isset($_FILES["image"]["tmp_name"]) && $_FILES["image"]["tmp_name"] != "") {
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check === false) {
            $uploadOk = 0;
        }
    } else {
        $uploadOk = 0;
    }

    $allowed_types = ["jpg", "jpeg", "png", "gif"];
    if (!in_array($imageFileType, $allowed_types)) {
        $uploadOk = 0;
    }

    if ($uploadOk == 0) {
        $data['errorMessage'] = "Invalid image file. Please upload JPG, JPEG, PNG, or GIF.";
        echo json_encode($data);
        exit();
    }

    if (move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $target_file)) {

        $insertData = [
            'title' => $hero_title,
            'event_date' => $event_date,
            'description' => $Hero_description,
            'image' => $target_file,
            'date_created' => $today,
        ];

        $create = $crud->Create($insertData, "hero_section");

        if ($create) {
            $data['successMessage'] = "Hero Section Created Successfully.";
        } else {
            $data['errorMessage'] = "Database insert failed.";
        }

    } else {
        $data['errorMessage'] = "Error uploading file.";
    }

    echo json_encode($data);
}
?>
