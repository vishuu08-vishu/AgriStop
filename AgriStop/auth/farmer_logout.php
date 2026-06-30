<?php
include '../config/config.php';

// Unset all farmer session variables
unset($_SESSION['farmer_id']);
unset($_SESSION['farmer_name']);
unset($_SESSION['farmer_email']);

// Destroy the session if no admin is logged in
if (!isset($_SESSION['admin_id'])) {
    session_destroy();
}

// Redirect to home page
header("Location: ../public/index.php");
exit();
?>