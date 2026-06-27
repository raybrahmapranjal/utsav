<?php
session_start();
if (!isset($_SESSION['userType']) || $_SESSION['userType'] != 'admin') {
  echo json_encode(['errorMessage' => 'Access Denied!']);
  header("location: ../login");
  exit();
}

if (isset($_POST['Hero_section_Id'])) {
  include '../../classes/Crud.php';
  $crud = new Crud();

  $id = $_POST['Hero_section_Id'];
  
  // Check if exists
  $heroData = $crud->Read("hero_section", "`id`='$id'");
  if (!$heroData) {
    $data['errorMessage'] = "Data not found.";
    exit();
  }

  // Delete record
  $delete = $crud->Delete("hero_section", "`id`='$id'");
  if ($delete) {
    $data['successMessage'] = "Data deleted successfully.";
  } else {
    $data['errorMessage'] = "Error deleting data.";
  }
  echo json_encode($data);
}
?>
