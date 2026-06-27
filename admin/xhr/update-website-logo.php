<?php
session_start();

// Only admin can access
if (!isset($_SESSION['userType']) || $_SESSION['userType'] !== "admin") {
    $_SESSION['errorLogin'] = "Access Denied!";
    header("Location: ../login");
    exit();
}

include '../../classes/Crud.php';
$crud = new Crud();

if (isset($_POST['logo_id'])) {

    $logo_id = $_POST['logo_id'];

    // Fetch old image
    $row = $crud->Read("details", "id='$logo_id'");
    $oldImage = $row[0]['logo'];

    $data = [
        'logo' => $oldImage // default: keep old image
    ];

    // If new image uploaded
    if (!empty($_FILES["image"]["name"])) {
        $target_dir = "images/website_logo/";

        // Sanitize file name
        $originalName = trim($_FILES["image"]["name"]);                       // remove leading/trailing spaces
        $originalName = preg_replace('/\s+/', '_', $originalName);             // replace spaces with underscores
        $originalName = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $originalName); // remove unsafe chars

        $target_file = $target_dir . md5(time()) . "_" . $originalName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], "../" . $target_file)) {
            
            // Delete old image if exists
            if (!empty($oldImage) && file_exists("../" . $oldImage)) {
                unlink("../" . $oldImage);
            }

            $data['logo'] = $target_file;
        }
    }

    // Update DB
    $update = $crud->Update("details", $data, "id='$logo_id'");

    if ($update) {
        echo json_encode(["successMessage" => "Logo updated successfully"]);
    } else {
        echo json_encode(["errorMessage" => "Update failed"]);
    }
}
?>
