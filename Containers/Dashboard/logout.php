<?php
// user_logout.php
session_start();

// Unset only the user-related session variables
unset($_SESSION['ration_number']);


// Optional: If you want to fully clear all session data, uncomment below
// session_unset(); 
// session_destroy();

// Redirect to login page (or home page)
header("Location: login.php?msg=logged_out");
exit;
?>
