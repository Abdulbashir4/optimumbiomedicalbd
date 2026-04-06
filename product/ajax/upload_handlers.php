<?php
include "../config/db.php";

if ($_POST['ajax'] === 'upload_category_csv') {
    echo json_encode(["status"=>"success"]);
    exit;
}

if ($_POST['ajax'] === 'upload_subcategory_csv') {
    echo json_encode(["status"=>"success"]);
    exit;
}

if ($_POST['ajax'] === 'upload_brand_csv') {
    echo json_encode(["status"=>"success"]);
    exit;
}
?>
