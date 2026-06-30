<?php
include 'config/config.php';

// Destroy all session data
session_unset();
session_destroy();

// Redirect to home page
header("Location: public/index.php");
exit();
?>