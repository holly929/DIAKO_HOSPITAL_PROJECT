<?php
// Add test data to patient_diagnosis_tests table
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

// Insert test data
$sql = "INSERT INTO patient_diagnosis_tests (patient_id, test_name, test_type, test_date, test_time, test_result, test_status, doctor_id)
VALUES
(1, 'Complete Blood Count', 'Blood Test', '2024-03-05', '09:30:00', 'WBC: 7500, RBC: 4.8, HGB: 14.5', 'Completed', 14),
(2, 'X-Ray Chest', 'X-Ray', '2024-03-06', '10:00:00', 'Normal chest X-ray', 'Completed', 14),
(3, 'ECG', 'ECG', '2024-03-07', '11:00:00', 'Normal sinus rhythm', 'Pending', 14),
(4, 'MRI Brain', 'MRI', '2024-03-08', '14:30:00', 'No abnormalities detected', 'Completed', 14),
(5, 'Urine Analysis', 'Urine Test', '2024-03-09', '08:45:00', 'pH: 6.0, Specific Gravity: 1.020', 'Pending', 14)";

if ($conn->multi_query($sql) === TRUE) {
    echo "Test data added successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>