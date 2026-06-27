<?php
session_start();
include '../../classes/Crud.php';
$crud = new Crud();

// -------------------------
// Check if user is logged in
// -------------------------
if (empty($_SESSION['this_user_id']) || empty($_SESSION['session_token'])) {
    echo json_encode(["errorMessage" => "Access Denied!"]);
    exit();
}

$userID = $_SESSION['this_user_id'];
$sessionToken = $_SESSION['session_token'];

// -------------------------
// Validate session token
// -------------------------
$user = $crud->Read("users", "user_id='$userID'");
if (empty($user)) {
    session_destroy();
    echo json_encode(["errorMessage" => "Invalid session!"]);
    exit();
}
$user = $user[0];

if ($sessionToken !== $user['session_token']) {
    session_destroy();
    echo json_encode(["errorMessage" => "Your session has expired or you are logged in from another device!"]);
    exit();
}

// -------------------------
// Handle form submission
// -------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');

    // -------------------------
    // Validate inputs
    // -------------------------
    if (!$username || !$email || !$phone) {
        echo json_encode(["errorMessage" => "Fill all required fields!"]);
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["errorMessage" => "Invalid email format!"]);
        exit();
    }

    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        echo json_encode(["errorMessage" => "Phone number must be 10 digits!"]);
        exit();
    }

    // -------------------------
    // Check duplicate email or phone
    // -------------------------
    $existingEmail = $crud->Read("users", "user_email='$email' AND user_id != '$userID'");
    if (!empty($existingEmail)) {
        echo json_encode(["errorMessage" => "Email already exists!"]);
        exit();
    }

    $existingPhone = $crud->Read("users", "user_phone='$phone' AND user_id != '$userID'");
    if (!empty($existingPhone)) {
        echo json_encode(["errorMessage" => "Phone number already exists!"]);
        exit();
    }

    // -------------------------
    // Handle profile image upload
    // -------------------------
    $currentImage = $user['user_image'];

    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['profile_image']['tmp_name'];
        $fileName    = $_FILES['profile_image']['name'];
        $fileSize    = $_FILES['profile_image']['size'];
        $fileExt     = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExt  = ['jpg','jpeg','png','gif'];

        if (in_array($fileExt, $allowedExt) && $fileSize <= 2 * 1024 * 1024) {
            $target_dir  = "images/user_images/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);
            $file_name   = md5(time()) . "_" . basename($fileName);
            $target_file = $target_dir . $file_name;

            if (move_uploaded_file($fileTmpPath, "../" . $target_file)) {
                $currentImage = $target_file;
            } else {
                echo json_encode(["errorMessage" => "Failed to upload image!"]);
                exit();
            }
        } else {
            echo json_encode(["errorMessage" => "Invalid image file or size exceeds 2MB!"]);
            exit();
        }
    }

    // -------------------------
    // Update user in DB
    // -------------------------
    $update = $crud->Update("users", [
        "username"   => $username,
        "user_email" => $email,
        "user_phone" => $phone,
        "user_image" => $currentImage
    ], "user_id='$userID'");

    if ($update) {
        // Update session variables
        $_SESSION['this_user_username'] = $username;
        $_SESSION['userMail']       = $email;
        $_SESSION['userPhone']       = $phone;
        $_SESSION['user_image']     = $currentImage;

        echo json_encode(["successMessage" => "Profile updated successfully!"]);
    } else {
        echo json_encode(["errorMessage" => "Failed to update profile!"]);
    }

    exit();
}
?>
