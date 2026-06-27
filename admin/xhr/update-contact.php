<?php
session_start();

if (!isset($_SESSION['userType']) || $_SESSION['userType'] !== "admin") {
    $_SESSION['errorLogin'] = "Access Denied!";
    header("Location: ../login");
    exit();
}

if (isset($_POST['contact_id'])) {

    include '../../classes/Crud.php';
    $crud = new Crud();

    $contact_id = $_POST['contact_id'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $address      = $_POST['address'];
    $map_link   = $_POST['map_link'];

    date_default_timezone_set("Asia/Kolkata");


    // Check if record exists
    $countAbout = $crud->Count("contact", "`id`='$contact_id'");
    if ($countAbout <= 0) {
        echo json_encode(["errorMessage" => "Record not found"]);
        exit();
    }


    // -----------------------------------------
    // CHECK IF EMAIL EXISTS (EXCLUDING THIS ID)
    // -----------------------------------------
    $chkEmail = $crud->Read("contact", "`email`='$email' AND `id` != '$contact_id'");
    if ($chkEmail) {
        echo json_encode(["errorMessage" => "Email already exists!"]);
        exit();
    }


    // -----------------------------------------
    // CHECK IF PHONE EXISTS (EXCLUDING THIS ID)
    // -----------------------------------------
    $chkPhone = $crud->Read("contact", "`phone`='$phone' AND `id` != '$contact_id'");
    if ($chkPhone) {
        echo json_encode(["errorMessage" => "Phone number already exists!"]);
        exit();
    }


    // Prepare update array
    $data = [
        "email"     => $email,
        "phone"     => $phone,
        "address"     => $address,
        "map_link"  => $map_link
    ];


    // Update Database
    $update = $crud->Update("contact", $data, "`id`='$contact_id'");

    if ($update) {
        echo json_encode(["successMessage" => "Contact details updated successfully!"]);
    } else {
        echo json_encode(["errorMessage" => "Failed to update."]);
    }
}
?>
