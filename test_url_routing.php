<?php
// Test script to verify URL routing in CodeIgniter
require_once 'index.php';

// Check server configuration
echo "=== Server Configuration ===" . PHP_EOL;
echo "DOCUMENT_ROOT: " . $_SERVER['DOCUMENT_ROOT'] . PHP_EOL;
echo "REQUEST_URI: " . (isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : 'N/A') . PHP_EOL;
echo "QUERY_STRING: " . (isset($_SERVER['QUERY_STRING']) ? $_SERVER['QUERY_STRING'] : 'N/A') . PHP_EOL;
echo "PATH_INFO: " . (isset($_SERVER['PATH_INFO']) ? $_SERVER['PATH_INFO'] : 'N/A') . PHP_EOL;
echo PHP_EOL;

// Test various URL formats
echo "=== Testing URL Routing ===" . PHP_EOL;

// Test 1: Current URI Protocol
echo "1. Current URI Protocol: " . $config['uri_protocol'] . PHP_EOL;

// Try to load URL helper
$CI->load->helper('url');
echo "Base URL: " . base_url() . PHP_EOL;
echo "Site URL: " . site_url() . PHP_EOL;

// Test Doctor controller URL
$doctor_url = base_url() . "index.php?doctor/manage_patient";
echo "Doctor URL: " . $doctor_url . PHP_EOL;
echo PHP_EOL;

// Check if controllers exist
echo "=== Checking Controllers ===" . PHP_EOL;
if (file_exists('application/controllers/doctor.php')) {
    echo "✅ doctor.php exists" . PHP_EOL;
} else {
    echo "❌ doctor.php NOT found" . PHP_EOL;
}

if (file_exists('application/controllers/login.php')) {
    echo "✅ login.php exists" . PHP_EOL;
} else {
    echo "❌ login.php NOT found" . PHP_EOL;
}
echo PHP_EOL;

// Check if views exist
echo "=== Checking Views ===" . PHP_EOL;
if (file_exists('application/views/doctor/manage_patient.php')) {
    echo "✅ manage_patient.php exists" . PHP_EOL;
} else {
    echo "❌ manage_patient.php NOT found" . PHP_EOL;
}

if (file_exists('application/views/doctor/manage_appointment.php')) {
    echo "✅ manage_appointment.php exists" . PHP_EOL;
} else {
    echo "❌ manage_appointment.php NOT found" . PHP_EOL;
}

if (file_exists('application/views/doctor/manage_prescription.php')) {
    echo "✅ manage_prescription.php exists" . PHP_EOL;
} else {
    echo "❌ manage_prescription.php NOT found" . PHP_EOL;
}

if (file_exists('application/views/doctor/manage_bed_allotment.php')) {
    echo "✅ manage_bed_allotment.php exists" . PHP_EOL;
} else {
    echo "❌ manage_bed_allotment.php NOT found" . PHP_EOL;
}
echo PHP_EOL;

// Test URL rewriting
echo "=== Testing .htaccess ===" . PHP_EOL;
if (file_exists('.htaccess')) {
    echo "✅ .htaccess exists" . PHP_EOL;
} else {
    echo "❌ .htaccess NOT found" . PHP_EOL;
}

// Check if mod_rewrite is enabled
echo "=== Checking mod_rewrite ===" . PHP_EOL;
if (in_array('mod_rewrite', apache_get_modules())) {
    echo "✅ mod_rewrite is enabled" . PHP_EOL;
} else {
    echo "⚠️  mod_rewrite is NOT enabled" . PHP_EOL;
}

echo PHP_EOL;
echo "=== Test Complete ===" . PHP_EOL;
?>