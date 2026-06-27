<?php
include '../../classes/Crud.php';
$crud = new Crud();

$limit = 8; // how many images per load
$offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;

$photos = $crud->Read("photogallery", "1 ORDER BY id DESC LIMIT $limit OFFSET $offset");

echo json_encode($photos);
