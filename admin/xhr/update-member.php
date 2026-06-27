<?php
session_start();

if (isset($_SESSION['userType'])) {
    if($_SESSION['userType'] != "admin") {
        $_SESSION['errorLogin'] = "Access Denied!";
        header('location: ../login');
        exit();
    }
}

if (isset($_POST['member_id'])) {
    include '../../classes/Crud.php';
    $crud = new Crud();
    date_default_timezone_set("Asia/Kolkata");
    $today = date("Y-m-d");
    $time = date("H:i:s");
    extract($_POST);

    // $country_id = $_POST['country_id'];


    $countHeroData = $crud->Count("members", "`id`='$member_id'");
    
    if ($countHeroData > 0) {
        
        $data = [
            'name' => $name,
            'designation' => $designation,
          
            
            
        ];

        if (!empty($_FILES["image"]["name"])) {
            $target_dir = "images/members_image/";
        
            // Clean the original filename
            $originalName = trim($_FILES["image"]["name"]);                    // remove leading/trailing spaces
            $originalName = preg_replace('/\s+/', '_', $originalName);          // replace inner spaces with underscores
            $originalName = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $originalName); // remove unsafe characters
        
            $target_file = $target_dir . md5(time()) . "_" . $originalName;
        
            if (move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $target_file)) {
                $data['image'] = $target_file;
            }
        }


       

        // Perform the update
        $update = $crud->Update("members", $data, "`id`='$member_id'");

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
