<?php
session_start();
if (!isset($_SESSION['userType']) || $_SESSION['userType'] != 'admin') {
  echo json_encode(['errorMessage' => 'Access Denied!']);
  header("location: ../login");
  exit();
}

if (isset($_POST['social_Id'])) {
  include '../../classes/Crud.php';
  $crud = new Crud();

  $social_Id = $_POST['social_Id'];
  
  // Check if exists
  $heroData = $crud->Read("social_media", "`id`='$social_Id'");
  if (!$heroData) {
    $data['errorMessage'] = "Data not found.";
    exit();
  }

  // Delete record
  $delete = $crud->Delete("social_media", "`id`='$social_Id'");
  if ($delete) {
    $data['successMessage'] = "Data deleted successfully.";
  } else {
    $data['errorMessage'] = "Error deleting data.";
  }
  echo json_encode($data);
}
?>
