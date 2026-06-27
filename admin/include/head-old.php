<?php 
session_start();

if (empty($_SESSION['this_user_id'])) {
   $_SESSION['errorLogin'] = "Access Denied!";
   header('location: login');
   exit();
} else {
   include '../classes/Crud.php';
   $crud = new Crud();
   date_default_timezone_set("Asia/Kolkata");
   $today = date("Y-m-d");
   $time = date("H:i:s");
   
   $filename=basename($_SERVER['PHP_SELF']);
   $pathinfo=pathinfo($filename);
   $pageName=basename($filename, '.' . $pathinfo['extension']);
   $pageName=ucwords(str_replace("-", " ", $pageName));
   $pageName=ucwords(str_replace("_", " ", $pageName));
   $pageName=ucfirst($pageName);

   $userName =  $_SESSION['this_user_username'];
   $userType = $_SESSION['userType'];
   $userID = $_SESSION['this_user_id'];
   $userMail = $_SESSION['userMail'];
   $userImage = $_SESSION['user_image'];
   $logo =  $crud->Read("details","1")[0]['logo'];


 
}
?>


<!DOCTYPE html>
<html lang="en" data-layout-mode="light_mode">

<head>

		<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Priti-Lagnik Maha Mahotsav 2025, Gossaigaon, Kokrajhar, BTC, Assam">
	<meta name="keywords" content="Priti-Lagnik Maha Mahotsav 2025, Gossaigaon, Kokrajhar, BTC, Assam ">
	<meta name="author" content="Priti-Lagnik Maha Mahotsav 2025, Gossaigaon, Kokrajhar, BTC, Assam">
	<meta name="robots" content="Priti-Lagnik Maha Mahotsav 2025, Gossaigaon, Kokrajhar, BTC, Assam">
	<title>Priti-Lagnik Maha Mahotsav 2025 || ADMIN</title>

	<script src="assets/js/theme-script.js" type="fd2ec28fc599853778009467-text/javascript"></script>	

	<!-- Favicon -->
	<link rel="shortcut icon" type="image/x-icon" href="../assets/img/logo/logo2.png">

	<!-- Apple Touch Icon -->
	<link rel="apple-touch-icon" sizes="180x180" href="../assets/img/logo/logo2.png">
		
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