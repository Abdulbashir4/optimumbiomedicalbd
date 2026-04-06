<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'server_connection.php';

$compa = $conn->query("SELECT * FROM company_info");
$compan = $compa->fetch_assoc();

$cat = $conn->query("SELECT * FROM categories");

$mainImages = json_decode($compan['slider_image'] ?? '[]', true);
$rightImages = json_decode($compan['right_slider'] ?? '[]', true);


?>