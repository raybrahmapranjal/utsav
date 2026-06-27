<?php 
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if (isset($_SESSION['userType'])) {
  if ($_SESSION['userType'] != "admin")  {
    $_SESSION['errorLogin'] = "Access Denied!";
    header('location: ../login');
    exit();
  }
   
}

if (isset($_POST['BreadcrumbId'])) {
  $BreadcrumbId = $_POST['BreadcrumbId'];
  include '../../classes/Crud.php';
  $crud = new Crud();
  $readData =$crud->Read("breadcrumb_banner","`id`='$BreadcrumbId'");
  if ($readData) {
   
    $data['image']=$readData[0]['img'];
   
    
  } else {
    $data['errorMessage']="data not found.";
  }

  echo json_encode($data);
}
?>