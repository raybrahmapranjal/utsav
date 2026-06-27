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

if (isset($_POST['LogoId'])) {
  $LogoId = $_POST['LogoId'];
  include '../../classes/Crud.php';
  $crud = new Crud();
  $readData =$crud->Read("details","`id`='$LogoId'");
  if ($readData) {
   
    $data['image']=$readData[0]['logo'];
   
    
  } else {
    $data['errorMessage']="data not found.";
  }

  echo json_encode($data);
}
?>