<?php
// Check if admin user exists in the database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hmsci";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if admin table exists
$check_table = "SHOW TABLES LIKE 'admin'";
$result = $conn->query($check_table);

if ($result->num_rows > 0) {
    echo "✓ Admin table exists\n";
    
    // Check if admin user exists
    $check_admin = "SELECT * FROM admin WHERE email = 'admin@mail.com'";
    $admin_result = $conn->query($check_admin);
    
    if ($admin_result->num_rows > 0) {
        echo "✓ Admin user exists\n";
        $admin = $admin_result->fetch_assoc();
        echo "Email: " . $admin['email'] . "\n";
        echo "Password: " . $admin['password'] . "\n";
    } else {
        echo "❌ Admin user does NOT exist\n";
        
        // Show all admin users
        $all_admins = "SELECT * FROM admin";
        $all_result = $conn->query($all_admins);
        if ($all_result->num_rows > 0) {
            echo "Other admin users in database:\n";
            while ($row = $all_result->fetch_assoc()) {
                echo "- " . $row['email'] . " (" . $row['name'] . ")\n";
            }
        } else {
            echo "No admin users in database\n";
        }
    }
} else {
    echo "❌ Admin table does NOT exist\n";
}

$conn->close();
?>