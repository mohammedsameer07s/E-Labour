<?php
session_start(); // Ensure session is started

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to landing page
header("Location: index.php");
exit;
?>