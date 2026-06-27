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

if (isset($_POST['MemberId'])) {
  $MemberId = $_POST['MemberId'];
  include '../../classes/Crud.php';
  $crud = new Crud();
  $readData =$crud->Read("members","`id`='$MemberId'");
  if ($readData) {
    // $data['questionId']=$id;
    $data['name']=$readData[0]['name'];
    $data['designation']=$readData[0]['designation'];
  
    
    $data['image']=$readData[0]['image'];
    // $data['practical_mark']=$readUsers[0]['created_at'];
    
  } else {
    $data['errorMessage']="data not found.";
  }

  echo json_encode($data);
}
?>