<?php
include "server_connection.php";
header('Content-Type: application/json');

$q = trim($_GET['q'] ?? '');

if(strlen($q) < 2){
    echo json_encode([]);
    exit;
}

$like = "%".$q."%";
$start = $q."%";

$stmt = $conn->prepare("
    SELECT product_id, product_name
    FROM products
    WHERE product_name LIKE ?
    ORDER BY
        product_name = ? DESC,
        product_name LIKE ? DESC,
        product_name ASC
    LIMIT 8
");

$stmt->bind_param("sss", $like, $q, $start);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);
exit;
