<?php
// Test URI routing configuration
ob_start();
require_once 'index.php';
ob_end_clean();

$CI =& get_instance();
echo "=== CodeIgniter Configuration ===\n";
echo "Base URL: " . base_url() . "\n";
echo "Index Page: " . $CI->config->item('index_page') . "\n";
echo "URI Protocol: " . $CI->config->item('uri_protocol') . "\n";
echo "\n=== Test Routes ===\n";

// Test different URL formats
$test_routes = array(
    '?doctor/manage_patient' => 'doctor/manage_patient (query string)',
    '?doctor/manage_patient#add' => 'doctor/manage_patient#add (query string with fragment)',
    'index.php/doctor/manage_patient' => 'index.php/doctor/manage_patient (segment)',
    'index.php/doctor/manage_patient/add' => 'index.php/doctor/manage_patient/add (segment with method)',
);

foreach ($test_routes as $url => $description) {
    $full_url = 'http://localhost/diako/' . $url;
    
    $ch = curl_init($full_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $content_type = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    curl_close($ch);
    
    $headers = substr($response, 0, strpos($response, "\r\n\r\n"));
    $body = substr($response, strpos($response, "\r\n\r\n") + 4);
    
    echo "\n--- Test: $description ---\n";
    echo "URL: $full_url\n";
    echo "HTTP Code: $http_code\n";
    echo "Content-Type: $content_type\n";
    
    if ($http_code == 200) {
        if (strpos($body, '<title>') !== false) {
            $title = substr($body, strpos($body, '<title>') + 7, strpos($body, '</title>') - strpos($body, '<title>') - 7);
            echo "Page Title: " . trim(strip_tags($title)) . "\n";
        }
        if (strpos($body, '404') !== false) {
            echo "❌ Page not found (404)\n";
        }
        if (strpos($body, 'Login Panel') !== false) {
            echo "✅ Redirected to login page\n";
        }
    } elseif ($http_code == 302) {
        // Check for Location header
        preg_match('/Location: (.+)/', $headers, $matches);
        if (isset($matches[1])) {
            echo "Redirect to: " . trim($matches[1]) . "\n";
        }
    }
}
?>