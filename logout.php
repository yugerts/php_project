<?php
// logout.php — safe logout and redirect
session_start();

// Unset all session variables
$_SESSION = [];

// If session cookie exists, delete it
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}

// Destroy the session
session_destroy();

// Redirect to login with a message
header('Location: login.php?msg=loggedout');
exit;
