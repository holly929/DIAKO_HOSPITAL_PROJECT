<?php
// Quick login test script
session_start();
$_SESSION['doctor_login'] = '1';
$_SESSION['doctor_id'] = '1';
$_SESSION['login_type'] = 'doctor';

echo "<h2>Session Created</h2>";
echo "<p>Session data set successfully.</p>";
echo "<p><strong>doctor_login:</strong> " . $_SESSION['doctor_login'] . "</p>";
echo "<p><strong>doctor_id:</strong> " . $_SESSION['doctor_id'] . "</p>";
echo "<p><strong>login_type:</strong> " . $_SESSION['login_type'] . "</p>";

echo "<h2>Test Navigation</h2>";
echo "<a href='http://localhost/diako/?doctor/dashboard'>Dashboard</a><br>";
echo "<a href='http://localhost/diako/?doctor/manage_patient#add'>Manage Patients (Add)</a><br>";
echo "<a href='http://localhost/diako/?doctor/manage_appointment#add'>Manage Appointments (Add)</a><br>";
echo "<a href='http://localhost/diako/?doctor/manage_prescription#add'>Manage Prescriptions (Add)</a><br>";
echo "<a href='http://localhost/diako/?doctor/manage_bed_allotment#add'>Manage Bed Allotment (Add)</a><br>";
?>
