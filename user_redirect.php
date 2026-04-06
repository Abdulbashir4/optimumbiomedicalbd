<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: user_dashbord.php");
} else {
    header("Location: admin/login.php");
}
exit;
?>