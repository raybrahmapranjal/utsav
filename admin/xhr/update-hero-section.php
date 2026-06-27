<?php
session_start();

if (isset($_SESSION['userType'])) {
    if($_SESSION['userType'] != "admin") {
        $_SESSION['errorLogin'] = "Access Denied!";
        header('location: ../login');
        exit();
    }
}

if (isset($_POST['Hero_id'])) {
    include '../../classes/Crud.php';
    $crud = new Crud();
    date_default_timezone_set("Asia/Kolkata");
    $today = date("Y-m-d");
    $time = date("H:i:s");
    extract($_POST);

    $countHeroData = $crud->Count("hero_section", "`id`='$Hero_id'");
    
    if ($countHeroData > 0) {
        
        $data = [
            'title' => $title,
            'event_date' => $event_date,
            'description' => $description,
        ];

        if (!empty($_FILES["image"]["name"])) {
            $target_dir = "images/herobanner/";

            // Clean filename: trim, replace spaces, remove unsafe characters
            $originalName = trim($_FILES["image"]["name"]);
            $originalName = preg_replace('/\s+/', '_', $originalName);
            $originalName = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $originalName);

            $unique_name = md5(time()) . "_" . $originalName;
            $target_file = $target_dir . $unique_name;

            if (move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $target_file)) {
                $data['image'] = $target_file;
            }
        }

        // Perform the update
        $update = $crud->Update("hero_section", $data, "`id`='$Hero_id'");

        if ($update) {
            $data['successMessage'] = "Hero Section Updated Successfully!";
        } else {
            $data['errorMessage'] = "Error Updating Hero Section.";
        }
    } else {
        $data['errorMessage'] = "Hero Section Not Found.";
    }

    echo json_encode($data);
}
?>
