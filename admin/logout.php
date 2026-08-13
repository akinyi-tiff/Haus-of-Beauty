<?php

session_start();


// Destroy all session data

$_SESSION = [];


// Destroy the session

session_destroy();


// Return to admin login

header("Location: admin_login.php");
exit();

?>