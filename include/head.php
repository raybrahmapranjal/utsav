<?php 
    session_start();
    include 'classes/Crud.php';
    $crud = new Crud();
    $logo =  $crud->Read("details","1")[0]['logo'];
    $page = basename($_SERVER['PHP_SELF'], ".php");

    $pageTitle = ucwords(str_replace("-", " ", $page));
    
    if (!isset($_SESSION['site_visited'])) {
    
        // Get current value
        $data = $crud->Read("counter", "id=1");
        $current_count = $data[0]['total_visits'];
    
        // Prepare correct update array
        $updateData = [
            "total_visits" => $current_count + 1
        ];
    
        $crud->Update("counter", $updateData, "id=1");
    
        $_SESSION['site_visited'] = true;
    }
    
    $counterData = $crud->Read("counter", "id=1");
    $visitor_count = $counterData[0]['total_visits'];
?>


<!doctype html>
<html class="no-js" lang="en">


<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Priti-Lagnik Maha Mahotsav</title>
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <meta name="description" content="The Holy 138th Birth Anniversary Celebration of Yoga-Purushottam Parama Pramamaya Sree Sree Thakur Anukulchandra">

    <meta property="og:title" content="Priti-Lagnik Maha Mahotsav">
    <meta property="og:description" content="The Holy 138th Birth Anniversary Celebration of Yoga-Purushottam Parama Pramamaya Sree Sree Thakur Anukulchandra">
    <meta property="og:image" content="https://pritilagnikmahamahotsav.in/logo.png">
    <meta property="og:url" content="https://pritilagnikmahamahotsav.in">
    <meta property="og:type" content="website">
    
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Priti-Lagnik Maha Mahotsav">
    <meta name="twitter:description" content="The Holy 138th Birth Anniversary Celebration of Yoga-Purushottam Parama Pramamaya Sree Sree Thakur Anukulchandra">
    <meta name="twitter:image" content="https://pritilagnikmahamahotsav.in/logo.png">
    
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--<link rel="shortcut icon" href="assets/img/p.png" type="image/x-icon">-->
   
    <link rel="icon" href="assets/img/p.png">


    <!-- CSS here -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/flaticon_mycollection.css">
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="assets/css/odometer.css">
    <link rel="stylesheet" href="assets/css/default.css">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/custom.css">
   

</head>