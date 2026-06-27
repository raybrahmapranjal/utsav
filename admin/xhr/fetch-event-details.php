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

if (isset($_POST['eventId'])) {
  $eventId = $_POST['eventId'];
  include '../../classes/Crud.php';
  $crud = new Crud();
  $readData =$crud->Read("event_details","`id`='$eventId'");
  if ($readData) {
   
    $data['pdf']=$readData[0]['event_pdf'];
    
  } else {
    $data['errorMessage']="data not found.";
  }

  echo json_encode($data);
}
?>