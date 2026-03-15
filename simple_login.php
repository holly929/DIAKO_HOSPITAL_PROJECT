<?php
ob_start();
define('BASEPATH', 'system/');
define('APPPATH', 'application/');
define('ENVIRONMENT', 'development');

// Load CI core files
require_once BASEPATH . 'core/CodeIgniter.php';

// Create a minimal CI instance
class SimpleLogin extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->database();
    }
    
    public function index() {
        // Set CI session
        $this->session->set_userdata('login_type', 'doctor');
        $this->session->set_userdata('doctor_login', '1');
        $this->session->set_userdata('doctor_id', '1');
        
        echo "<h2>CI Session Created</h2>";
        echo "<p>Session data set successfully using CodeIgniter session system.</p>";
        echo "<p><strong>login_type:</strong> " . $this->session->userdata('login_type') . "</p>";
        echo "<p><strong>doctor_login:</strong> " . $this->session->userdata('doctor_login') . "</p>";
        echo "<p><strong>doctor_id:</strong> " . $this->session->userdata('doctor_id') . "</p>";
        
        echo "<h2>Test Navigation</h2>";
        echo "<a href='http://localhost/diako/index.php?doctor/manage_patient#add'>Manage Patients (Add)</a><br>";
    }
}

// Run
$controller = new SimpleLogin();
$controller->index();
ob_end_flush();
?>