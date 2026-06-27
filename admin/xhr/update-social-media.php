<?php
session_start();

if (!isset($_SESSION['userType']) || $_SESSION['userType'] !== "admin") {
    $_SESSION['errorLogin'] = "Access Denied!";
    header("Location: ../login");
    exit();
}

if (isset($_POST['social_id'])) {

    include '../../classes/Crud.php';
    $crud = new Crud();

    $social_id      = $_POST['social_id'];
    $whatsapp_link  = $_POST['whatsapp_link'];
    $insta_link     = $_POST['insta_link'];
    $fb_link        = $_POST['fb_link'];
    $youtube_link   = $_POST['youtube_link'];

    date_default_timezone_set("Asia/Kolkata");


    // ---------------------------------------
    // CHECK IF RECORD EXISTS
    // ---------------------------------------
    $countAbout = $crud->Count("social_media", "`id`='$social_id'");
    if ($countAbout <= 0) {
        echo json_encode(["errorMessage" => "Record not found"]);
        exit();
    }

    // ---------------------------------------
    // 1. CHECK IF ALL INPUT LINKS ARE UNIQUE
    // ---------------------------------------
    $allLinks = [$whatsapp_link, $insta_link, $fb_link, $youtube_link];

    if (count($allLinks) !== count(array_unique($allLinks))) {
        echo json_encode(["errorMessage" => "Each social media link must be different!"]);
        exit();
    }

    // ---------------------------------------
    // 2. CHECK DUPLICATES IN DATABASE
    // (EXCLUDING CURRENT RECORD)
    // ---------------------------------------

    // WhatsApp Link
    $chkWhatsapp = $crud->Read(
        "social_media",
        "`whatsapp_link` = '$whatsapp_link' AND id != '$social_id'"
    );
    if ($chkWhatsapp) {
        echo json_encode(["errorMessage" => "WhatsApp link already exists in another record!"]);
        exit();
    }

    // Instagram Link
    $chkInsta = $crud->Read(
        "social_media",
        "`insta_link` = '$insta_link' AND id != '$social_id'"
    );
    if ($chkInsta) {
        echo json_encode(["errorMessage" => "Instagram link already exists in another record!"]);
        exit();
    }

    // Facebook Link
    $chkFb = $crud->Read(
        "social_media",
        "`fb_link` = '$fb_link' AND id != '$social_id'"
    );
    if ($chkFb) {
        echo json_encode(["errorMessage" => "Facebook link already exists in another record!"]);
        exit();
    }

    // Youtube Link
    $chkYoutube = $crud->Read(
        "social_media",
        "`youtube_link` = '$youtube_link' AND id != '$social_id'"
    );
    if ($chkYoutube) {
        echo json_encode(["errorMessage" => "YouTube link already exists in another record!"]);
        exit();
    }

    // ---------------------------------------
    // PREPARE UPDATE DATA
    // ---------------------------------------
    $data = [
        "whatsapp_link" => $whatsapp_link,
        "insta_link"    => $insta_link,
        "fb_link"       => $fb_link,
        "youtube_link"  => $youtube_link
    ];

    // ---------------------------------------
    // UPDATE QUERY
    // ---------------------------------------
    $update = $crud->Update("social_media", $data, "`id`='$social_id'");

    if ($update) {
        echo json_encode(["successMessage" => "Social Media updated successfully!"]);
    } else {
        echo json_encode(["errorMessage" => "Failed to update."]);
    }
}
?>
