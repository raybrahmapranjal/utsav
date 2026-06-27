<?php
session_start();

include '../classes/Crud.php';
$crud = new Crud();

// -----------------------------
//  CHECK IF USER IS LOGGED IN
// -----------------------------
if (empty($_SESSION['this_user_id']) || empty($_SESSION['session_token'])) {
    $_SESSION['errorLogin'] = "Access Denied!";
    header('location: login');
    exit();
}

$userID = $_SESSION['this_user_id'];
$sessionToken = $_SESSION['session_token'];

// -----------------------------
//  VALIDATE SESSION TOKEN
// -----------------------------
$user = $crud->Read("users", "user_id='$userID'");
if (empty($user)) {
    // User does not exist
    session_destroy();
    $_SESSION['errorLogin'] = "Invalid session!";
    header('location: login');
    exit();
}

$user = $user[0];

if ($sessionToken !== $user['session_token']) {
    // Session token mismatch → force logout
    session_destroy();
    $_SESSION['errorLogin'] = "Your session has expired or you are logged in from another device!";
    header('location: login');
    exit();
}

// -----------------------------
//  VALID SESSION → SET VARIABLES
// -----------------------------
date_default_timezone_set("Asia/Kolkata");
$today = date("Y-m-d");
$time = date("H:i:s");

// Current page name
$filename = basename($_SERVER['PHP_SELF']);
$pathinfo = pathinfo($filename);
$pageName = basename($filename, '.' . $pathinfo['extension']);
$pageName = ucwords(str_replace("-", " ", $pageName));
$pageName = ucwords(str_replace("_", " ", $pageName));
$pageName = ucfirst($pageName);

// User session variables
$userName  = $_SESSION['this_user_username'];
$userType  = $_SESSION['userType'];
$userID    = $_SESSION['this_user_id'];
$userMail  = $_SESSION['userMail'];
$userPhone  = $_SESSION['userPhone'];
$userImage = $user['user_image'] ?: 'assets/img/profiles/user.png';

// Logo from details table
$logo = $crud->Read("details", "1")[0]['logo'];
?>


<!DOCTYPE html>
<html lang="en" data-layout-mode="light_mode">

<head>

		<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	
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
	
	<title>Priti-Lagnik Maha Mahotsav</title>

	<script src="assets/js/theme-script.js" type="fd2ec28fc599853778009467-text/javascript"></script>	

	<!-- Favicon -->
	<link rel="shortcut icon" type="image/x-icon" href="https://pritilagnikmahamahotsav.in/favicon.png">

	<!-- Apple Touch Icon -->
	<link rel="apple-touch-icon" sizes="180x180" href="https://pritilagnikmahamahotsav.in/favicon.png">
		
		<!-- Bootstrap CSS -->
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">

		<!-- Datetimepicker CSS -->
		<link rel="stylesheet" href="assets/css/bootstrap-datetimepicker.min.css">
		
		<!-- animation CSS -->
        <link rel="stylesheet" href="assets/css/animate.css">

		<!-- Select2 CSS -->
		<link rel="stylesheet" href="assets/plugins/select2/css/select2.min.css">

		<!-- Quill CSS -->
    	<link rel="stylesheet" href="assets/plugins/quill/quill.snow.css">

		<!-- Datatable CSS -->
		<link rel="stylesheet" href="assets/css/dataTables.bootstrap5.min.css">

		<!-- Daterangepikcer CSS -->
		<link rel="stylesheet" href="assets/plugins/daterangepicker/daterangepicker.css">

        <!-- Owl Carousel -->
        <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
		
        <!-- Fontawesome CSS -->
		<link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
		<link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

		<!-- Tabler Icon CSS -->
		<link rel="stylesheet" href="assets/plugins/tabler-icons/tabler-icons.min.css">
		
		<!-- Color Picker Css -->
		<link rel="stylesheet" href="assets/plugins/%40simonwep/pickr/themes/nano.min.css">
		<!-- toast -->
		<link rel="stylesheet" href="assets/plugins/toastr/toatr.css">

	    <!-- Main CSS -->
        <link rel="stylesheet" href="assets/css/style.css">
        <link rel="stylesheet" href="assets/css/custom.css">
		
	</head>