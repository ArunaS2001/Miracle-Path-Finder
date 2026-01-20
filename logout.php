<?php
session_start();

// Only destroy the session — this does NOT delete user data from the database
session_unset();    // Clear all session variables
session_destroy();  // Destroy the session itself

// Redirect to login page
header('Location: login.php');
exit;
?>