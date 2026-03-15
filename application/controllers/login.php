<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Load necessary libraries and helpers
        $this->load->database();
        $this->load->helper('cookie');
        $this->load->library(['session', 'form_validation']);

        // Set cache control headers
        $this->output->set_header('Last-Modified: ' . gmdate("D, d M Y H:i:s") . ' GMT');
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
        $this->output->set_header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
    }

    public function index()
    {
        // Redirect if user is already logged in
        $user_types = [
            'admin' => 'admin_login',
            'doctor' => 'doctor_login',
            'patient' => 'patient_login',
            'nurse' => 'nurse_login',
            'pharmacist' => 'pharmacist_login',
            'laboratorist' => 'laboratorist_login',
            'accountant' => 'accountant_login'
        ];

        foreach ($user_types as $type => $session_key) {
            if ($this->session->userdata($session_key) == 1) {
                redirect(base_url() . $type . '/dashboard', 'refresh');
                return;
            }
        }

        // Show login form or process login
        if ($this->input->post()) {
            $this->process_login();
        } else {
            $this->load->view('login');
        }
    }

    private function process_login()
    {
        // Validate inputs
        $this->form_validation->set_rules('login_type', 'Account Type', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if (!$this->form_validation->run()) {
            $this->session->set_flashdata('flash_message_error', validation_errors());
            $this->load->view('login');
            return;
        }

        $login_type = $this->input->post('login_type');
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $valid_types = [
            'admin', 'doctor', 'patient', 'nurse', 'pharmacist', 'laboratorist', 'accountant'
        ];

        if (!in_array($login_type, $valid_types)) {
            $this->session->set_flashdata('flash_message_error', 'Invalid account type selected.');
            $this->load->view('login');
            return;
        }

        // Query user from the appropriate table
        $table = $login_type;
        $user = $this->db->where('email', $email)->get($table)->row();

        if (!$user) {
            $this->session->set_flashdata('flash_message_error', 'Invalid email or password.');
            $this->load->view('login');
            return;
        }

        // Verify password (assuming password is hashed)
         if ($password !== $user->password) {
             $this->session->set_flashdata('flash_message_error', 'Invalid email or password.');
             $this->load->view('login');
             return;
         }

        // Set session data based on user type
        $this->session->set_userdata('login_type', $login_type);
        switch ($login_type) {
            case 'admin':
                $this->session->set_userdata('admin_login', 1);
                $this->session->set_userdata('admin_id', $user->admin_id);
                break;
            case 'doctor':
                $this->session->set_userdata('doctor_login', 1);
                $this->session->set_userdata('doctor_id', $user->doctor_id);
                break;
            case 'patient':
                $this->session->set_userdata('patient_login', 1);
                $this->session->set_userdata('patient_id', $user->patient_id);
                break;
            case 'nurse':
                $this->session->set_userdata('nurse_login', 1);
                $this->session->set_userdata('nurse_id', $user->nurse_id);
                break;
            case 'pharmacist':
                $this->session->set_userdata('pharmacist_login', 1);
                $this->session->set_userdata('pharmacist_id', $user->pharmacist_id);
                break;
            case 'laboratorist':
                $this->session->set_userdata('laboratorist_login', 1);
                $this->session->set_userdata('laboratorist_id', $user->laboratorist_id);
                break;
            case 'accountant':
                $this->session->set_userdata('accountant_login', 1);
                $this->session->set_userdata('accountant_id', $user->accountant_id);
                break;
        }

        // Redirect to respective dashboard
        redirect(base_url() . $login_type . '/dashboard', 'refresh');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect(base_url() . 'login', 'refresh');
    }

    public function reset_password()
    {
        $account_type = $this->input->post('account_type');
        $email = $this->input->post('email');

        if (empty($account_type) || empty($email)) {
            $this->session->set_flashdata('flash_message_error', 'Please fill all required fields.');
            redirect(base_url());
            return;
        }

        $result = $this->email_model->password_reset_email($account_type, $email);

        if ($result) {
            $this->session->set_flashdata('flash_message_success', 'Password reset email sent.');
        } else {
            $this->session->set_flashdata('flash_message_error', 'Account not found.');
        }
        redirect(base_url() . 'login');
    }

    public function login_as($user_type = '', $user_id = '')
    {
        // Allow login as another user (for admin purposes)
        $this->session->set_userdata('login_type', $user_type);
        $this->session->set_userdata($user_type . '_login', 1);
        $this->session->set_userdata($user_type . '_id', $user_id);
        redirect(base_url() . $user_type . '/dashboard', 'refresh');
    }

    public function four_zero_four()
    {
        $this->load->view('four_zero_four');
    }
}
?>