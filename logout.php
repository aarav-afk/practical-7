<?php
require_once 'config.php';

// Key Question 1: Securely start and terminate the session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Unset all of the session variables
$_SESSION = array();

// 2. Destroy the session
session_destroy();

// Key Question 2: Clear the "Remember Me" cookie
if (isset($_COOKIE[COOKIE_NAME])) {
    // Set the cookie expiration time to a time in the past
    setcookie(COOKIE_NAME, '', time() - 3600, "/");
}

// Key Question 3: Redirection
// Redirect to the login page
header('Location: login.php?logged_out=true');
exit;
?>
