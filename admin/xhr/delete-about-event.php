<?php
session_start();
if (!isset($_SESSION['userType']) || $_SESSION['userType'] != 'admin') {
  echo json_encode(['errorMessage' => 'Access Denied!']);
  header("location: ../login");
  exit();
}

if (isset($_POST['about_Id'])) {
  include '../../classes/Crud.php';
  $crud = new Crud();

  $about_Id = $_POST['about_Id'];
  
  // Check if exists
  $heroData = $crud->Read("about", "`id`='$about_Id'");
  if (!$heroData) {
    $data['errorMessage'] = "Data not found.";
    exit();
  }

  // Delete record
  $delete = $crud->Delete("about", "`id`='$about_Id'");
  if ($delete) {
    $data['successMessage'] = "Data deleted successfully.";
  } else {
    $data['errorMessage'] = "Error deleting data.";
  }
  echo json_encode($data);
}
?>
