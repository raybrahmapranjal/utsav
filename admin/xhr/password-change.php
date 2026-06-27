<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json");

session_start();
require_once '../../classes/Crud.php';
$crud = new Crud();

// -----------------------------
// CHECK LOGIN SESSION
// -----------------------------
if (empty($_SESSION['this_user_id']) || empty($_SESSION['session_token'])) {
    echo json_encode(["errorMessage" => "Unauthorized access"]);
    exit;
}

$user_id = $_SESSION['this_user_id'];
$current_token = $_SESSION['session_token'];

// Fetch user
$user = $crud->Read("users", "user_id='$user_id'");
if (!$user) {
    echo json_encode(["errorMessage" => "User not found"]);
    exit;
}

$user = $user[0];

// -----------------------------
// VALIDATE TOKEN
// -----------------------------
if ($current_token !== $user['session_token']) {
    session_destroy();
    echo json_encode(["errorMessage" => "Session expired, please login again"]);
    exit;
}

// -----------------------------
// METHOD CHECK
// -----------------------------
if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    echo json_encode(["errorMessage" => "Invalid request"]);
    exit;
}

// -----------------------------
// NEW PASSWORD CHECK
// -----------------------------
if (empty($_POST['new_password'])) {
    echo json_encode(["errorMessage" => "New password is required"]);
    exit;
}

$newPassword = trim($_POST['new_password']);

// -----------------------------
// HASH PASSWORD
// -----------------------------
$salt = '}#f4ga~g%7hjg4&j(7mk?/!bj30ab-wi=6^7-$^R9F|GK5J#E6WT;IO[JN';
$newHash = hash("sha512", $newPassword . $salt);

// -----------------------------
// CHECK DUPLICATE PASSWORD
// -----------------------------
$allUsers = $crud->Read("users", "1");
foreach ($allUsers as $u) {
    if ($u['password'] === $newHash) {
        echo json_encode(["errorMessage" => "This password already exists. Choose a different password."]);
        exit;
    }
}

// -----------------------------
// UPDATE PASSWORD
// -----------------------------
$update = $crud->Update("users", ["password" => $newHash], "user_id='$user_id'");

if ($update) {

    // -----------------------------
    // GENERATE NEW UNIQUE TOKEN
    // -----------------------------
    $newToken = bin2hex(random_bytes(32));

    // Update token in DB
    $crud->Update(
        "users",
        ["session_token" => $newToken],
        "user_id='$user_id'"
    );

    // Update session so user stays logged in
    // $_SESSION['session_token'] = $newToken;

    echo json_encode([
        "successMessage" => "Password updated successfully! You have been logged out from all other devices."
    ]);
    exit;
}

echo json_encode(["errorMessage" => "Failed to update password"]);
exit;

?>
