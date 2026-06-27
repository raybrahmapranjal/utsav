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


    // Required fields
    if (empty($whatsapp_link) || empty($insta_link) || empty($facebook_link) || empty($youtube_link)) {
        $data['errorMessage'] = "All links are required!";
        echo json_encode($data);
        exit();
    }

    // 1) Ensure all entered links are different
    $allLinks = [$whatsapp_link, $insta_link, $facebook_link, $youtube_link];

    if (count($allLinks) !== count(array_unique($allLinks))) {
        echo json_encode(["errorMessage" => "Each social media link must be different."]);
        exit();
    }

    // 2) CHECK DUPLICATE IN DATABASE (same as original)
    $chkWhatsapp = $crud->Read("social_media", "`whatsapp_link` = '$whatsapp_link'");
    if ($chkWhatsapp) {
        $data['errorMessage'] = "WhatsApp Link already exists!";
        echo json_encode($data);
        exit();
    }

    $chkInsta = $crud->Read("social_media", "`insta_link` = '$insta_link'");
    if ($chkInsta) {
        $data['errorMessage'] = "Instagram Link already exists!";
        echo json_encode($data);
        exit();
    }

    $chkFacebook = $crud->Read("social_media", "`fb_link` = '$facebook_link'");
    if ($chkFacebook) {
        $data['errorMessage'] = "Facebook Link already exists!";
        echo json_encode($data);
        exit();
    }

    $chkYoutube = $crud->Read("social_media", "`youtube_link` = '$youtube_link'");
    if ($chkYoutube) {
        $data['errorMessage'] = "Youtube Link already exists!";
        echo json_encode($data);
        exit();
    }

    // Insert data
    $insertData = [
        "whatsapp_link" => $whatsapp_link,
        "insta_link"    => $insta_link,
        "fb_link"       => $facebook_link,
        "youtube_link"  => $youtube_link,
        "created_at"    => $today
    ];

    $create = $crud->Create($insertData, "social_media");

    if ($create) {
        $data["successMessage"] = "Contact Saved Successfully!";
    } else {
        $data["errorMessage"] = "Database Error!";
    }

    echo json_encode($data);
}
?>
