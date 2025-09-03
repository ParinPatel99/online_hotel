<?php
session_start();

// Destroy all user session data
session_unset();
session_destroy();

// Redirect to login page
header("Location: login.php");
exit;
?>
