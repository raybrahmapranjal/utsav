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

if (isset($_POST['ParallaxId'])) {
  $Id = $_POST['ParallaxId'];
  include '../../classes/Crud.php';
  $crud = new Crud();
  $readData =$crud->Read("parallex","`id`='$Id'");
  if ($readData) {
    // $data['questionId']=$id;
    $data['title']=$readData[0]['title'];
    $data['head']=$readData[0]['head'];
    $data['description']=$readData[0]['description'];
   
    $data['image']=$readData[0]['image'];
  
    
  } else {
    $data['errorMessage']="data not found.";
  }

  echo json_encode($data);
}
?>