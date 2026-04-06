<?php
include "../../server_connection.php";
$data=json_decode(file_get_contents("php://input"),true);

if(!empty($data['ids'])){
    $ids=array_map('intval',$data['ids']);
    $in=implode(',', $ids);
    $conn->query("DELETE FROM products WHERE product_id IN ($in)");
    echo json_encode(['status'=>'success']);
}else{
    echo json_encode(['status'=>'error']);
}
