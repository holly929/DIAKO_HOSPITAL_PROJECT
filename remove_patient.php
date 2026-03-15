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

// Set charset
$conn->set_charset("utf8");

// Find patient(s) with name containing 'lgoing' (case-insensitive)
$sql = "SELECT patient_id, name FROM patient WHERE LOWER(name) LIKE LOWER('%lgoing%')";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Store patient IDs to delete
    $patient_ids = [];
    while($row = $result->fetch_assoc()) {
        $patient_ids[] = $row['patient_id'];
        echo "Found patient: ID: " . $row["patient_id"] . " - Name: " . $row["name"] . "<br>";
    }

    // Start transaction
    $conn->begin_transaction();

    try {
        // Tables to clean up (in order to avoid foreign key issues)
        $tables = [
            'appointment',
            'prescription',
            'patient_notes',
            'bed_allotment',
            'opd_visits',
            'ipd_patients',
            'patient_diagnosis_tests',
            'documents',
            'report',
            'odontogram'
        ];

        // Delete from each table for each patient ID
        foreach ($patient_ids as $patient_id) {
            // First, get prescription IDs for this patient to delete diagnosis_report
            $prescription_sql = "SELECT prescription_id FROM prescription WHERE patient_id = ?";
            $prescription_stmt = $conn->prepare($prescription_sql);
            $prescription_stmt->bind_param("i", $patient_id);
            $prescription_stmt->execute();
            $prescription_result = $prescription_stmt->get_result();
            $prescription_ids = [];
            while ($prescription_row = $prescription_result->fetch_assoc()) {
                $prescription_ids[] = $prescription_row['prescription_id'];
            }
            $prescription_stmt->close();

            // Delete diagnosis_report for these prescriptions
            if (!empty($prescription_ids)) {
                $placeholders = implode(',', array_fill(0, count($prescription_ids), '?'));
                $delete_diagnosis_sql = "DELETE FROM diagnosis_report WHERE prescription_id IN ($placeholders)";
                $delete_diagnosis_stmt = $conn->prepare($delete_diagnosis_sql);
                $types = str_repeat('i', count($prescription_ids));
                $delete_diagnosis_stmt->bind_param($types, ...$prescription_ids);
                $delete_diagnosis_stmt->execute();
                $delete_diagnosis_stmt->close();
            }

            // Delete from other tables
            foreach ($tables as $table) {
                // Skip prescription as we already handled it via diagnosis_report? Actually we delete prescription below.
                if ($table == 'prescription') {
                    continue;
                }
                $delete_sql = "DELETE FROM $table WHERE patient_id = ?";
                $delete_stmt = $conn->prepare($delete_sql);
                $delete_stmt->bind_param("i", $patient_id);
                $delete_stmt->execute();
                $delete_stmt->close();
            }

            // Delete prescription
            $delete_prescription_sql = "DELETE FROM prescription WHERE patient_id = ?";
            $delete_prescription_stmt = $conn->prepare($delete_prescription_sql);
            $delete_prescription_stmt->bind_param("i", $patient_id);
            $delete_prescription_stmt->execute();
            $delete_prescription_stmt->close();
        }

        // Finally, delete from patient table
        foreach ($patient_ids as $patient_id) {
            $delete_patient_sql = "DELETE FROM patient WHERE patient_id = ?";
            $delete_patient_stmt = $conn->prepare($delete_patient_sql);
            $delete_patient_stmt->bind_param("i", $patient_id);
            $delete_patient_stmt->execute();
            $delete_patient_stmt->close();
        }

        // Commit transaction
        $conn->commit();
        echo "Successfully removed patient(s) and related data.<br>";
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        echo "Error: " . $e->getMessage() . "<br>";
    }
} else {
    echo "No patient found with name containing 'lgoing'.<br>";
}

$conn->close();
?>