<?php
session_start();
ini_set('session.cookie_samesite', 'None');
ini_set('session.cookie_secure', true);

// Destroy all session data
session_destroy();

// Redirect to login page
header('Location: login.php');
exit();
?>