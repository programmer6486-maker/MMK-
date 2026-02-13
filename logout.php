<?php
session_start();

// Destroy all sessions
session_unset();
session_destroy();

// Start a new session for flash message
session_start();
$_SESSION["flash_success"] = "You have been logged out successfully.";

// Redirect to login
header("Location: login.php");
exit();
