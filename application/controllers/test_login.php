<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Test_login extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
    
    public function index()
    {
        // Direct login test
        $this->db->where('email', 'admin@mail.com');
        $this->db->where('password', 'Password@123');
        $query = $this->db->get('admin');
        
        if ($query->num_rows() > 0) {
            $row = $query->row();
            $this->session->set_userdata('login_type', 'admin');
            $this->session->set_userdata('admin_login', '1');
            $this->session->set_userdata('admin_id', $row->admin_id);
            
            echo "Login successful! Redirecting...";
            redirect(base_url() . 'index.php?admin/dashboard', 'refresh');
        } else {
            echo "Login failed!";
            var_dump($this->db->last_query());
        }
    }
}
?>