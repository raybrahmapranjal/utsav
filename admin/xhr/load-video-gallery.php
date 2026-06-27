<?php
require_once '../../classes/Crud.php';
$crud = new Crud();

$offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
$limit = 3;

$videos = $crud->Read("videogallery", "1 ORDER BY id DESC LIMIT $offset, $limit");

echo json_encode($videos);
