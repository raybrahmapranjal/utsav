<?php
session_start();
if (!isset($_SESSION['userType']) || $_SESSION['userType'] != 'admin') {
  echo json_encode(['errorMessage' => 'Access Denied!']);
  header("location: ../login");
  exit();
}

if (isset($_POST['MemberId'])) {
  include '../../classes/Crud.php';
  $crud = new Crud();

  $MemberId = $_POST['MemberId'];
  
  // Check if exists
  $heroData = $crud->Read("members", "`id`='$MemberId'");
  if (!$heroData) {
    $data['errorMessage'] = "Data not found.";
    exit();
  }

  // Delete record
  $delete = $crud->Delete("members", "`id`='$MemberId'");
  if ($delete) {
    $data['successMessage'] = "Data deleted successfully.";
  } else {
    $data['errorMessage'] = "Error deleting data.";
  }
  echo json_encode($data);
}
?>
