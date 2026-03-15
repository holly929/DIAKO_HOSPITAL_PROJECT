<?php
// Auto login script for testing purposes
ob_start();
session_start();

// Connect to database to verify credentials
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

// Doctor login credentials
$email = "doctor@mail.com";
$password = "Password@123";

// Check if doctor exists
$sql = "SELECT * FROM doctor WHERE email = '$email' AND password = '$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    // Set session variables
    $_SESSION['doctor_login'] = true;
    $_SESSION['login_type'] = 'doctor';
    $_SESSION['doctor_id'] = $row['doctor_id'];
    $_SESSION['name'] = $row['name'];
    
    echo "<h2>Auto Login Successful!</h2>";
    echo "<p>Welcome, " . $row['name'] . "!</p>";
    echo "<p><strong>Doctor ID:</strong> " . $row['doctor_id'] . "</p>";
    echo "<h3>Test Navigation</h3>";
    echo "<a href='http://localhost/diako/index.php?doctor/manage_patient#add'>Manage Patients (Add)</a><br>";
    echo "<a href='http://localhost/diako/index.php?doctor/dashboard'>Dashboard</a>";
} else {
    // If doctor doesn't exist, check admin
    $sql = "SELECT * FROM admin WHERE email = 'admin@mail.com' AND password = 'Password@123'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['admin_login'] = true;
        $_SESSION['login_type'] = 'admin';
        $_SESSION['admin_id'] = $row['admin_id'];
        $_SESSION['name'] = $row['name'];
        
        echo "<h2>Auto Login Successful!</h2>";
        echo "<p>Welcome, " . $row['name'] . "!</p>";
        echo "<p><strong>Admin ID:</strong> " . $row['admin_id'] . "</p>";
        echo "<h3>Test Navigation</h3>";
        echo "<a href='http://localhost/diako/index.php?admin/manage_patient#add'>Manage Patients (Add)</a><br>";
        echo "<a href='http://localhost/diako/index.php?admin/dashboard'>Dashboard</a>";
    } else {
        echo "<h2>Login Failed!</h2>";
        echo "<p>No valid login credentials found in the database.</p>";
        echo "<h3>Database Status:</h3>";
        echo "<p>Connected to: $dbname</p>";
        echo "<p>Server: $servername</p>";
    }
}

$conn->close();
ob_end_flush();
?>
