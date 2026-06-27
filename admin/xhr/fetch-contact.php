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

if (isset($_POST['ContactId'])) {
  $ContactId = $_POST['ContactId'];
  include '../../classes/Crud.php';
  $crud = new Crud();
  $readData =$crud->Read("contact","`id`='$ContactId'");
  if ($readData) {
    // $data['questionId']=$id;
    $data['email']=$readData[0]['email'];
    $data['phone']=$readData[0]['phone'];
    $data['address']=$readData[0]['address'];
    $data['link']=$readData[0]['map_link'];
    
    
  } else {
    $data['errorMessage']="data not found.";
  }

  echo json_encode($data);
}
?>