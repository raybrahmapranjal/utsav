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

if (isset($_POST['SocialId'])) {
  $SocialId = $_POST['SocialId'];
  include '../../classes/Crud.php';
  $crud = new Crud();
  $readData =$crud->Read("social_media","`id`='$SocialId'");
  if ($readData) {
    // $data['questionId']=$id;
    $data['whatsapp_link']=$readData[0]['whatsapp_link'];
    $data['fb_link']=$readData[0]['fb_link'];
    $data['insta_link']=$readData[0]['insta_link'];
    $data['youtube_link']=$readData[0]['youtube_link'];

    
  } else {
    $data['errorMessage']="data not found.";
  }

  echo json_encode($data);
}
?>