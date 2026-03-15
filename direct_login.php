<?php
// Direct login script to bypass the login form
ob_start();
session_start();

// Load CodeIgniter
require_once 'index.php';

// Get CI instance
$CI =& get_instance();

// Set doctor login session data
$_SESSION['doctor_login'] = '1';
$_SESSION['doctor_id'] = '1';
$_SESSION['login_type'] = 'doctor';

ob_end_clean();

// Redirect to doctor dashboard
header('Location: http://localhost/diako/?doctor/dashboard');
exit;
?>
