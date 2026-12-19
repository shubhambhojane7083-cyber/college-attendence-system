<?php
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Clear remember me cookies if they exist
if (isset($_COOKIE['remember_user'])) {
    setcookie('remember_user', '', time() - 3600, '/', '', true, true);
}
if (isset($_COOKIE['remember_role'])) {
    setcookie('remember_role', '', time() - 3600, '/', '', true, true);
}

// Redirect to login page
header("Location: ../frontend/login.html");
exit;
?>