<?php
ob_start();
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set path to CodeIgniter application
define('BASEPATH', 'system/');
define('APPPATH', 'application/');

// Load CodeIgniter core
require_once BASEPATH . 'core/CodeIgniter.php';

// Create a simple CI instance
class QuickLogin extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->database();
    }
    
    public function index() {
        // Set CI session variables
        $this->session->set_userdata('login_type', 'doctor');
        $this->session->set_userdata('doctor_login', '1');
        $this->session->set_userdata('doctor_id', '1');
        
        echo "<h2>CI Session Created</h2>";
        echo "<p>Session data set successfully using CodeIgniter session system.</p>";
        echo "<p><strong>login_type:</strong> " . $this->session->userdata('login_type') . "</p>";
        echo "<p><strong>doctor_login:</strong> " . $this->session->userdata('doctor_login') . "</p>";
        echo "<p><strong>doctor_id:</strong> " . $this->session->userdata('doctor_id') . "</p>";
        
        echo "<h2>Test Navigation</h2>";
        echo "<a href='http://localhost/diako/index.php?doctor/dashboard'>Dashboard</a><br>";
        echo "<a href='http://localhost/diako/index.php?doctor/manage_patient#add'>Manage Patients (Add)</a><br>";
        echo "<a href='http://localhost/diako/index.php?doctor/manage_appointment#add'>Manage Appointments (Add)</a><br>";
        echo "<a href='http://localhost/diako/index.php?doctor/manage_prescription#add'>Manage Prescriptions (Add)</a><br>";
        echo "<a href='http://localhost/diako/index.php?doctor/manage_bed_allotment#add'>Manage Bed Allotment (Add)</a><br>";
        echo "<a href='http://localhost/diako/index.php?doctor/view_blood_bank#list_blood_bank'>View Blood Bank (List)</a><br>";
        echo "<a href='http://localhost/diako/index.php?doctor/manage_patient_diagnosis_tests#add'>Manage Patient Diagnosis Tests (Add)</a><br>";
        echo "<a href='http://localhost/diako/index.php?doctor/manage_documents#add'>Manage Documents (Add)</a><br>";
        echo "<a href='http://localhost/diako/index.php?doctor/manage_report#add'>Manage Reports (Add)</a><br>";
    }
}

// Run the controller
$controller = new QuickLogin();
$controller->index();

ob_end_flush();
?>