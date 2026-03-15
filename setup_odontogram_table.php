<?php
// Database connection details (from application/config/database.php)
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

// SQL to create odontogram table
$sql = "CREATE TABLE IF NOT EXISTS `odontogram` (
  `odontogram_id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `tooth_number` int(11) NOT NULL,
  `surface` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `condition` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `treatment` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `notes` text COLLATE utf8_unicode_ci,
  `timestamp` int(11) NOT NULL,
  PRIMARY KEY (`odontogram_id`),
  KEY `patient_id` (`patient_id`),
  KEY `doctor_id` (`doctor_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1";

if ($conn->query($sql) === TRUE) {
    echo "Table 'odontogram' created successfully";
} else {
    echo "Error creating table: " . $conn->error;
}

// Try to add foreign key constraints (note: MyISAM doesn't support foreign keys)
$sql_fk1 = "ALTER TABLE `odontogram`
  ADD CONSTRAINT `odontogram_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patient` (`patient_id`) ON DELETE CASCADE ON UPDATE CASCADE";

if ($conn->query($sql_fk1) === TRUE) {
    echo "<br>Foreign key constraint 1 added successfully";
} else {
    echo "<br>Warning: " . $conn->error; // This will fail for MyISAM
}

$sql_fk2 = "ALTER TABLE `odontogram`
  ADD CONSTRAINT `odontogram_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctor` (`doctor_id`) ON DELETE CASCADE ON UPDATE CASCADE";

if ($conn->query($sql_fk2) === TRUE) {
    echo "<br>Foreign key constraint 2 added successfully";
} else {
    echo "<br>Warning: " . $conn->error; // This will fail for MyISAM
}

$conn->close();
?>