<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load CodeIgniter framework
require_once 'index.php';

// Create a test script to debug login
class Test_Login extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('crud_model');
        $this->load->library('session');
        $this->load->database();
    }
    
    public function index() {
        echo "<h1>Login Debug</h1>";
        
        // Test 1: Check if database connection is working
        echo "<h2>1. Database Connection</h2>";
        if ($this->db->conn_id) {
            echo "<p style='color: green;'>✓ Database connection successful</p>";
        } else {
            echo "<p style='color: red;'>✗ Database connection failed</p>";
            die();
        }
        
        // Test 2: Check admin table exists
        echo "<h2>2. Admin Table</h2>";
        $query = $this->db->query("SHOW TABLES LIKE 'admin'");
        if ($query->num_rows() > 0) {
            echo "<p style='color: green;'>✓ Admin table exists</p>";
        } else {
            echo "<p style='color: red;'>✗ Admin table does NOT exist</p>";
        }
        
        // Test 3: Check admin credentials
        echo "<h2>3. Admin Credentials</h2>";
        $admin = $this->db->get_where('admin', array('email' => 'admin@mail.com'))->row();
        if ($admin) {
            echo "<p style='color: green;'>✓ Admin found with email: " . $admin->email . "</p>";
            echo "<p>Password: " . $admin->password . "</p>";
        } else {
            echo "<p style='color: red;'>✗ Admin with email admin@mail.com NOT found</p>";
        }
        
        // Test 4: Check if form validation is working
        echo "<h2>4. Form Validation</h2>";
        $this->load->library('form_validation');
        
        $config = array(
            array(
                'field' => 'login_type',
                'label' => 'Account Type',
                'rules' => 'required'
            ),
            array(
                'field' => 'email',
                'label' => 'Email',
                'rules' => 'required|valid_email'
            ),
            array(
                'field' => 'password',
                'label' => 'Password',
                'rules' => 'required'
            )
        );
        
        $this->form_validation->set_rules($config);
        
        echo "<h2>Testing Login Function</h2>";
        $this->test_login();
        
        echo "<h2>Session Data</h2>";
        echo "<pre>";
        print_r($this->session->all_userdata());
        echo "</pre>";
    }
    
    public function test_login() {
        // Simulate login form data
        $this->input->post = array(
            'login_type' => 'admin',
            'email' => 'admin@mail.com',
            'password' => 'Password@123'
        );
        
        $query = $this->db->get_where('admin', array(
            'email' => 'admin@mail.com',
            'password' => 'Password@123'
        ));
        
        echo "<p>Query: " . $this->db->last_query() . "</p>";
        
        if ($query->num_rows() > 0) {
            $row = $query->row();
            $this->session->set_userdata('login_type', 'admin');
            $this->session->set_userdata('admin_login', '1');
            $this->session->set_userdata('admin_id', $row->admin_id);
            echo "<p style='color: green;'>✓ Login successful! Admin ID: " . $row->admin_id . "</p>";
        } else {
            echo "<p style='color: red;'>✗ Login failed!</p>";
        }
    }
}

// Run the test
$test = new Test_Login();
$test->index();
?>
