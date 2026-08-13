<?php

session_start();

// Clear staff session information

unset($_SESSION['staff_id']);
unset($_SESSION['staff_name']);
unset($_SESSION['staff_email']);
unset($_SESSION['staff_specialization']);
unset($_SESSION['staff_branch_id']);

// Redirect back to staff login

header("Location: staff_login.php");

exit();

?>