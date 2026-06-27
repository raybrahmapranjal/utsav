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

if (isset($_POST['AboutId'])) {
  $AboutId = $_POST['AboutId'];
  include '../../classes/Crud.php';
  $crud = new Crud();
  $readData =$crud->Read("about","`id`='$AboutId'");
  if ($readData) {
    // $data['questionId']=$id;
    $data['title']=$readData[0]['title'];
    $data['head']=$readData[0]['head'];
    $data['description']=$readData[0]['description'];
    $data['link']=$readData[0]['link'];
    
    $data['image']=$readData[0]['thumbnail'];
    $data['pdf']=$readData[0]['event_organiser'];
    
  } else {
    $data['errorMessage']="data not found.";
  }

  echo json_encode($data);
}
?>