<?php
header('Content-Type: application/json');
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    include '../classes/Crud.php';
    $crud = new Crud();

    $email = trim($_POST['email'] ?? '');
    date_default_timezone_set("Asia/Kolkata");
    $today = date("Y-m-d");
    if (empty($email)) {
        echo json_encode(['errorMessage' => 'Email is required!']);
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['errorMessage' => 'Invalid email address!']);
        exit();
    }

    // Check if already subscribed
    $count = $crud->Count('subscribe', "`email`='$email'");
    if ($count > 0) {
        echo json_encode(['errorMessage' => 'Email already subscribed!']);
        exit();
    }

    $data = [
        'email' => $email,
        'subscribed_on' => $today
    ];

    $insert = $crud->Create($data, 'subscribe');

    if ($insert) {
        echo json_encode(['successMessage' => 'Subscribed successfully!']);
    } else {
        echo json_encode(['errorMessage' => 'Database error, try again.']);
    }
}
?>
