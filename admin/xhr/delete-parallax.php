<?php
session_start();
if (!isset($_SESSION['userType']) || $_SESSION['userType'] != 'admin') {
  echo json_encode(['errorMessage' => 'Access Denied!']);
  header("location: ../login");
  exit();
}

if (isset($_POST['parallax_Id'])) {
  include '../../classes/Crud.php';
  $crud = new Crud();

  $parallax_Id = $_POST['parallax_Id'];
  
  // Check if exists
  $heroData = $crud->Read("parallex", "`id`='$parallax_Id'");
  if (!$heroData) {
    $data['errorMessage'] = "Data not found.";
    exit();
  }

  // Delete record
  $delete = $crud->Delete("parallex", "`id`='$parallax_Id'");
  if ($delete) {
    $data['successMessage'] = "Data deleted successfully.";
  } else {
    $data['errorMessage'] = "Error deleting data.";
  }
  echo json_encode($data);
}
?>
