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

    if (empty($email)) {
        $data['errorMessage'] = "Email is required!";
        echo json_encode($data);
        exit();
    }

    // CHECK IF EMAIL EXISTS
    $chkEmail = $crud->Read("contact", "`email` = '$email'");
    if ($chkEmail) {
        $data['errorMessage'] = "Email already exists!";
        echo json_encode($data);
        exit();
    }

    // CHECK IF PHONE EXISTS
    $chkPhone = $crud->Read("contact", "`phone` = '$phone'");
    if ($chkPhone) {
        $data['errorMessage'] = "Phone number already exists!";
        echo json_encode($data);
        exit();
    }

    $insertData = [
        "email"   => $email,
        "phone"   => $phone,
        "address"   => $address,
        "map_link"=> $map_link,
        "created_at"=> $today

    ];

    $create = $crud->Create($insertData, "contact");

    if ($create) {
        $data["successMessage"] = "Contact Saved Successfully!";
    } else {
        $data["errorMessage"] = "Database Error!";
    }

    echo json_encode($data);
}
?>
