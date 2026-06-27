<?php
include '../../classes/Crud.php';
$crud = new Crud();

if(isset($_POST['id'])){
    $id = $_POST['id'];

    // Mark email as read
    $update = $crud->Update('mail',['is_read'=>1],  "id=$id");

    // Get updated unread count
    $unread = $crud->Count('mail', "is_read=0");

    if($update){
        echo json_encode(['status'=>'success','unread'=>$unread]);
    } else {
        echo json_encode(['status'=>'error']);
    }
}
?>
