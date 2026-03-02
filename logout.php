<?php
session_start();    
// Clear all session data
$_SESSION = [] ;
// Destroy the session
session_destroy();
// Clear the session cookie
setcookie("PHPSESSID", "", time() - 3600, "/"); 
// Redirect to login page
header("location: login.php");
exit();
?>