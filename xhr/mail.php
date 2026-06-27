<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    include '../classes/Crud.php';
    $crud = new Crud();
    date_default_timezone_set("Asia/Kolkata");
    $today = date("Y-m-d");

    extract($_POST); // now you have $name, $email, $phone, $subject, $message
    $data = [];

    // Required field validations
    if (empty($name)) {
        $data['error'] = "Name is required!";
        echo json_encode($data);
        exit();
    }

    if (empty($email)) {
        $data['error'] = "Email is required!";
        echo json_encode($data);
        exit();
    }

    if (empty($phone)) {
        $data['error'] = "Phone is required!";
        echo json_encode($data);
        exit();
    }

    if (empty($subject)) {
        $data['error'] = "Subject is required!";
        echo json_encode($data);
        exit();
    }

    if (empty($message)) {
        $data['error'] = "Message is required!";
        echo json_encode($data);
        exit();
    }

    // Insert Data
    $insertData = [
        "name"     => $name,
        "email"    => $email,
        "phone"    => $phone,
        "subject"  => $subject,
        "message"  => $message,
        "recv_on"  => $today
    ];

    $create = $crud->Create($insertData, "mail");

    if ($create) {
        $data["success"] = "Message Sent Successfully!";
    } else {
        $data["error"] = "Database Error!";
    }

    echo json_encode($data);
}
?>
