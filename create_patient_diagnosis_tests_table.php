<?php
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

// sql to create table
$sql = "CREATE TABLE patient_diagnosis_tests (
  id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  patient_id INT(11) NOT NULL,
  test_name VARCHAR(255) NOT NULL,
  test_type VARCHAR(255) NOT NULL,
  test_date DATE NOT NULL,
  test_time TIME NOT NULL,
  test_result TEXT NOT NULL,
  test_status VARCHAR(255) NOT NULL,
  doctor_id INT(11) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=utf8";

if ($conn->query($sql) === TRUE) {
    echo "Table patient_diagnosis_tests created successfully";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?>