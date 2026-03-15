<?php

if (!defined('BASEPATH'))

	exit('No direct script access allowed');




class Doctor extends CI_Controller

{

	

	

	function __construct()

	{

		parent::__construct();

		$this->load->database();

		/*cache control*/

		$this->output->set_header('Last-Modified: ' . gmdate("D, d M Y H:i:s") . ' GMT');

		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');

		$this->output->set_header('Pragma: no-cache');

		$this->output->set_header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");

	}

	

	/***Default function, redirects to login page if no admin logged in yet***/

	public function index()

	{

	if ($this->session->userdata('doctor_login') != 1)
			redirect(base_url() . 'login', 'refresh');
		if ($this->session->userdata('doctor_login') == 1)
			redirect(base_url() . 'doctor/dashboard', 'refresh');

	}

	

	/***DOCTOR DASHBOARD***/

	function dashboard()
	{
		if ($this->session->userdata('doctor_login') != 1)
			redirect(base_url() . 'index.php?login', 'refresh');
			
		$page_data['page_name']  = 'dashboard';
		$page_data['page_title'] = ('Doctor Dashboard');
		$this->load->view('index', $page_data);
	}

	/***Check notifications**/
	function check_notifications()
	{
		if ($this->session->userdata('doctor_login') != 1)
			redirect(base_url() . 'index.php?login', 'refresh');

		$notifications = array();
		
		// Check for new appointments in the next 24 hours
		$tomorrow = date('Y-m-d H:i:s', strtotime('+1 day'));
		$new_appointments = $this->db->get_where('appointment', array(
			'doctor_id' => $this->session->userdata('doctor_id'),
			'appointment_timestamp >' => time(),
			'appointment_timestamp <' => strtotime($tomorrow)
		))->result_array();
		
		if (count($new_appointments) > 0) {
			$notifications[] = array(
				'type' => 'appointment',
				'count' => count($new_appointments),
				'message' => count($new_appointments) . ' new appointment(s) tomorrow'
			);
		}

		// Check for lab results ready
		$lab_results = $this->db->get_where('patient_diagnosis_tests', array(
			'doctor_id' => $this->session->userdata('doctor_id'),
			'test_result' => ''
		))->result_array();
		
		if (count($lab_results) > 0) {
			$notifications[] = array(
				'type' => 'lab_results',
				'count' => count($lab_results),
				'message' => count($lab_results) . ' lab result(s) pending'
			);
		}

		// Check for new patient notes
		$new_notes = $this->db->get_where('patient_notes', array(
			'doctor_id' => $this->session->userdata('doctor_id'),
			'note_date' => date('Y-m-d')
		))->result_array();
		
		if (count($new_notes) > 0) {
			$notifications[] = array(
				'type' => 'patient_notes',
				'count' => count($new_notes),
				'message' => count($new_notes) . ' new patient note(s)'
			);
		}

		echo json_encode($notifications);
	}

	/***Search patients**/
	function search_patients()
	{
		if ($this->session->userdata('doctor_login') != 1)
			redirect(base_url() . 'index.php?login', 'refresh');

		$name = $this->input->post('name');
		$email = $this->input->post('email');
		$phone = $this->input->post('phone');
		$blood_group = $this->input->post('blood_group');

		$this->db->select('*');
		$this->db->from('patient');

		if (!empty($name)) {
			$this->db->like('LOWER(name)', strtolower($name), 'both');
		}

		if (!empty($email)) {
			$this->db->like('LOWER(email)', strtolower($email), 'both');
		}

		if (!empty($phone)) {
			$this->db->like('phone', $phone, 'both');
		}

		if (!empty($blood_group)) {
			$this->db->where('blood_group', $blood_group);
		}

		$patients = $this->db->get()->result_array();
		$count = 1;
		$html = '';

		foreach ($patients as $row) {
			// Get last visit
			$last_visit = $this->db->select('appointment_timestamp')
				->from('appointment')
				->where('patient_id', $row['patient_id'])
				->order_by('appointment_timestamp', 'desc')
				->limit(1)
				->get()
				->row();

			$html .= '<tr>';
			$html .= '<td>' . $count++ . '</td>';
			$html .= '<td>' . $row['name'] . '</td>';
			$html .= '<td>' . $row['email'] . '</td>';
			$html .= '<td>' . $row['phone'] . '</td>';
			$html .= '<td>' . $row['age'] . '</td>';
			$html .= '<td>' . $row['sex'] . '</td>';
			$html .= '<td>' . $row['blood_group'] . '</td>';
			$html .= '<td>' . $row['birth_date'] . '</td>';
			$html .= '<td>' . ($last_visit ? date('d M Y', $last_visit->appointment_timestamp) : '-') . '</td>';
			$html .= '<td align="center">';
			$html .= '<a href="' . base_url() . 'index.php?doctor/manage_patient/edit/' . $row['patient_id'] . '" rel="tooltip" data-placement="top" data-original-title="' . ('Edit') . '" class="btn btn-primary"><i class="icon-wrench"></i></a> ';
			$html .= '<a href="' . base_url() . 'index.php?doctor/view_patient_history/' . $row['patient_id'] . '" rel="tooltip" data-placement="top" data-original-title="' . ('View History') . '" class="btn btn-info"><i class="icon-eye-open"></i></a> ';
			$html .= '<a href="' . base_url() . 'index.php?doctor/manage_patient/delete/' . $row['patient_id'] . '" onclick="return confirm(\'delete?\')" rel="tooltip" data-placement="top" data-original-title="' . ('Delete') . '" class="btn btn-danger"><i class="icon-trash"></i></a>';
			$html .= '</td>';
			$html .= '</tr>';
		}

		echo $html;
	}

	/***Manage patients**/

	function manage_patient($param1 = '', $param2 = '', $param3 = '')

	{

		if ($this->session->userdata('doctor_login') != 1)

			redirect(base_url() . 'index.php?login', 'refresh');

			

	if ($param1 == 'create') {

		$data['name']                      = $this->input->post('name');

		$data['email']                     = $this->input->post('email');

		$data['address']                   = $this->input->post('address');

		$data['phone']                     = $this->input->post('phone');

		$data['sex']                       = $this->input->post('sex');

		$data['birth_date']                = $this->input->post('birth_date');

		$data['age']                       = $this->input->post('age');

		$data['blood_group']               = $this->input->post('blood_group');

		$data['account_opening_timestamp'] = strtotime(date('Y-m-d') . ' ' . date('H:i:s'));

		$this->db->insert('patient', $data);

		$this->email_model->account_opening_email('patient', $data['email']); //SEND EMAIL ACCOUNT OPENING EMAIL

		$this->session->set_flashdata('flash_message', ('Account Opened'));

		

		redirect(base_url() . 'index.php?doctor/manage_patient', 'refresh');

	}

	if ($param1 == 'edit' && $param2 == 'do_update') {

		$data['name']        = $this->input->post('name');

		$data['email']       = $this->input->post('email');

		$data['address']     = $this->input->post('address');

		$data['phone']       = $this->input->post('phone');

		$data['sex']         = $this->input->post('sex');

		$data['birth_date']  = $this->input->post('birth_date');

		$data['age']         = $this->input->post('age');

		$data['blood_group'] = $this->input->post('blood_group');

		

		$this->crud_model->update('patient', $data, array('patient_id' => $param3));

		$this->session->set_flashdata('flash_message', ('Account Updated'));

		

		redirect(base_url() . 'index.php?doctor/manage_patient', 'refresh');

	} else if ($param1 == 'edit') {

			$page_data['edit_profile'] = $this->db->get_where('patient', array(

				'patient_id' => $param2

			))->result_array();

		}

		if ($param1 == 'delete') {

			$this->db->where('patient_id', $param2);

			$this->db->delete('patient');

			

			$this->session->set_flashdata('flash_message', ('Account Deleted'));

			redirect(base_url() . 'index.php?doctor/manage_patient', 'refresh');

		}

		$page_data['page_name']  = 'manage_patient';

		$page_data['page_title'] = ('Manage Patient');

		$page_data['patients']   = $this->db->get('patient')->result_array();

		$this->load->view('index', $page_data);

	}

	

	/***MANAGE APPOINTMENTS******/

	function manage_appointment($param1 = '', $param2 = '', $param3 = '')

	{

		if ($this->session->userdata('doctor_login') != 1)

			redirect(base_url() . 'index.php?login', 'refresh');

		

		if ($param1 == 'create') {

			$data['doctor_id']             = $this->input->post('doctor_id');

			$data['patient_id']            = $this->input->post('patient_id');

			$data['appointment_timestamp'] = strtotime($this->input->post('appointment_timestamp'));

			$this->db->insert('appointment', $data);

			$this->session->set_flashdata('flash_message', ('Appointment Created'));

			redirect(base_url() . 'index.php?doctor/manage_appointment', 'refresh');

		}

	if ($param1 == 'edit' && $param2 == 'do_update') {

		$data['doctor_id']             = $this->input->post('doctor_id');

		$data['patient_id']            = $this->input->post('patient_id');

		$data['appointment_timestamp'] = strtotime($this->input->post('appointment_timestamp'));

		$this->crud_model->update('appointment', $data, array('appointment_id' => $param3));

		$this->session->set_flashdata('flash_message', ('Appointment Updated'));

		redirect(base_url() . 'index.php?doctor/manage_appointment', 'refresh');

			

		} else if ($param1 == 'edit') {

			$page_data['edit_profile'] = $this->db->get_where('appointment', array(

				'appointment_id' => $param2

			))->result_array();

		}

		if ($param1 == 'delete') {

			$this->db->where('appointment_id', $param2);

			$this->db->delete('appointment');

			$this->session->set_flashdata('flash_message', ('Appointment Deleted'));

			redirect(base_url() . 'index.php?doctor/manage_appointment', 'refresh');

		}

		$page_data['page_name']    = 'manage_appointment';

		$page_data['page_title']   = ('Manage Appointment');

		$page_data['appointments'] = $this->db->get_where('appointment', array(

			'doctor_id' => $this->session->userdata('doctor_id')

		))->result_array();

		$this->load->view('index', $page_data);

	}

	

	/***MANAGE PRESCRIPTIONS******/

	function manage_prescription($param1 = '', $param2 = '', $param3 = '')

	{

		if ($this->session->userdata('doctor_login') != 1)

			redirect(base_url() . 'index.php?login', 'refresh');

			

		

		if ($param1 == 'create') {

			$data['doctor_id']                  = $this->input->post('doctor_id');

			$data['patient_id']                 = $this->input->post('patient_id');

			$data['creation_timestamp']         = strtotime(date('Y-m-d') . ' ' . date('H:i:s'));

			$data['case_history']               = $this->input->post('case_history');

			$data['medication']                 = $this->input->post('medication');

			$data['medication_from_pharmacist'] = $this->input->post('medication_from_pharmacist');

			$data['description']                = $this->input->post('description');

			

			$this->db->insert('prescription', $data);

			$this->session->set_flashdata('flash_message', ('Prescription Created'));

			

			redirect(base_url() . 'index.php?doctor/manage_prescription', 'refresh');

		}

	if ($param1 == 'edit' && $param2 == 'do_update') {

		$data['doctor_id']                  = $this->input->post('doctor_id');

		$data['patient_id']                 = $this->input->post('patient_id');

		$data['case_history']               = $this->input->post('case_history');

		$data['medication']                 = $this->input->post('medication');

		$data['medication_from_pharmacist'] = $this->input->post('medication_from_pharmacist');

		$data['description']                = $this->input->post('description');

		

		$this->crud_model->update('prescription', $data, array('prescription_id' => $param3));

		$this->session->set_flashdata('flash_message', ('Prescription Updated'));

		redirect(base_url() . 'index.php?doctor/manage_prescription', 'refresh');

		} else if ($param1 == 'edit') {

			$page_data['edit_profile'] = $this->db->get_where('prescription', array(

				'prescription_id' => $param2

			))->result_array();

		}

		if ($param1 == 'delete') {
			$this->db->where('prescription_id', $param2);
			$this->db->delete('prescription');
			$this->session->set_flashdata('flash_message', ('Prescription Deleted'));
			redirect(base_url() . 'index.php?doctor/manage_prescription', 'refresh');
		}

		if ($param1 == 'view') {
			$page_data['view_profile'] = $this->db->get_where('prescription', array(
				'prescription_id' => $param2
			))->result_array();
		}

		$page_data['page_name']     = 'manage_prescription';
		$page_data['page_title']    = ('Manage Prescription');
		$page_data['prescriptions'] = $this->db->get('prescription')->result_array();
		$this->load->view('index', $page_data);

	}

	

	

	/*******VIEW BLOOD BANK	********/

	function view_blood_bank($param1 = '', $param2 = '', $param3 = '')

	{

		if ($this->session->userdata('doctor_login') != 1)

			redirect(base_url() . 'index.php?login', 'refresh');

			

		$page_data['page_name']    = 'view_blood_bank';

		$page_data['page_title']   = ('View Blood Bank');

		$page_data['blood_donors'] = $this->db->get('blood_donor')->result_array();

		$page_data['blood_bank']   = $this->db->get('blood_bank')->result_array();

		$this->load->view('index', $page_data);

	}

	

	

	/******ALLOT / DISCHARGE BED TO PATIENTS*****/

	function manage_bed_allotment($param1 = '', $param2 = '', $param3 = '')

	{

		if ($this->session->userdata('doctor_login') != 1)

			redirect(base_url() . 'index.php?login', 'refresh');

		

		//create a new allotment only in available / unalloted beds. beds can be ward,cabin,icu,other types

		if ($param1 == 'create') {

			$data['bed_id']              = $this->input->post('bed_id');

			$data['patient_id']          = $this->input->post('patient_id');

			$data['allotment_timestamp'] = $this->input->post('allotment_timestamp');

			$data['discharge_timestamp'] = $this->input->post('discharge_timestamp');

			$this->db->insert('bed_allotment', $data);

			$this->session->set_flashdata('flash_message', ('Bed Alloted'));

			redirect(base_url() . 'index.php?doctor/manage_bed_allotment', 'refresh');

		}

	if ($param1 == 'edit' && $param2 == 'do_update') {

		$data['bed_id']              = $this->input->post('bed_id');

		$data['patient_id']          = $this->input->post('patient_id');

		$data['allotment_timestamp'] = $this->input->post('allotment_timestamp');

		$data['discharge_timestamp'] = $this->input->post('discharge_timestamp');

		$this->crud_model->update('bed_allotment', $data, array('bed_allotment_id' => $param3));

		$this->session->set_flashdata('flash_message', ('Bed Allotment Updated'));

		redirect(base_url() . 'index.php?doctor/manage_bed_allotment', 'refresh');

			

		} else if ($param1 == 'edit') {

			$page_data['edit_profile'] = $this->db->get_where('bed_allotment', array(

				'bed_allotment_id' => $param2

			))->result_array();

		}

		if ($param1 == 'delete') {

			$this->db->where('bed_allotment_id', $param2);

			$this->db->delete('bed_allotment');

			$this->session->set_flashdata('flash_message', ('Bed Allotment Deleted'));

			redirect(base_url() . 'index.php?doctor/manage_bed_allotment', 'refresh');

		}

		$page_data['page_name']     = 'manage_bed_allotment';

		$page_data['page_title']    = ('Manage Bed Allotment');

		$page_data['bed_allotment'] = $this->db->get('bed_allotment')->result_array();

		$this->load->view('index', $page_data);

	}

	

	

	/***CREATE REPORT BIRTH,DEATH,OPERATION**/

 	/***VIEW LAB RESULTS (DIAGNOSIS REPORTS)*****/
 	function view_lab_results($param1 = '', $param2 = '', $param3 = '')
 	{
 		if ($this->session->userdata('doctor_login') != 1)
 			redirect(base_url() . 'index.php?login', 'refresh');
 			
 		if ($param1 == 'create_diagnosis_report') {
 			$data['report_type']     = $this->input->post('report_type');
 			$data['document_type']   = $this->input->post('document_type');
 			$data['prescription_id'] = $this->input->post('prescription_id');
 			$data['description']     = $this->input->post('description');
 			$data['timestamp']       = strtotime(date('Y-m-d') . ' ' . date('H:i:s'));
 			$data['doctor_id']       = $this->session->userdata('doctor_id');
 			
 			$config['upload_path']   = 'uploads/diagnosis_report/';
 			$config['allowed_types'] = 'gif|jpg|png|pdf|doc|docx';
 			$config['max_size']      = 1024 * 8;
 			$config['encrypt_name']  = TRUE;
 			
 			$this->load->library('upload', $config);
 			
 			if (!$this->upload->do_upload('userfile')) {
 				$this->session->set_flashdata('flash_message', $this->upload->display_errors());
 				redirect(base_url() . 'index.php?doctor/view_lab_results/view/prescription/' . $this->input->post('prescription_id'), 'refresh');
 			} else {
 				$upload_data       = $this->upload->data();
 				$data['file_name'] = $upload_data['file_name'];
 				$this->db->insert('diagnosis_report', $data);
 				$this->session->set_flashdata('flash_message', ('Diagnosis Report Created'));
 				redirect(base_url() . 'index.php?doctor/view_lab_results/view/prescription/' . $this->input->post('prescription_id'), 'refresh');
 			}
 		}
 		
 		if ($param1 == 'delete_diagnosis_report') {
 			$this->db->where('diagnosis_report_id', $param2);
 			$this->db->delete('diagnosis_report');
 			$this->session->set_flashdata('flash_message', ('Diagnosis Report Deleted'));
 			redirect(base_url() . 'index.php?doctor/view_lab_results/view/prescription/' . $param3, 'refresh');
 		}
 		
 		if ($param1 == 'view' && $param2 == 'prescription') {
 			$page_data['prescription_detail'] = $this->db->get_where('prescription', array(
 				'prescription_id' => $param3
 			))->result_array();
 			$page_data['diagnosis_reports'] = $this->db->get_where('diagnosis_report', array(
 				'prescription_id' => $param3
 			))->result_array();
 		}
 		
 		$page_data['page_name']     = 'view_lab_results';
 		$page_data['page_title']    = ('View Lab Results');
 		$page_data['prescriptions'] = $this->db->get('prescription')->result_array();
 		$this->load->view('index', $page_data);
 	}
 	
 	/***OPD (Out-Patient Department) MANAGEMENT*****/
 	function manage_opd($param1 = '', $param2 = '', $param3 = '')
 	{
 		if ($this->session->userdata('doctor_login') != 1)
 			redirect(base_url() . 'index.php?login', 'refresh');
 			
 		if ($param1 == 'create') {
 			$data['patient_id'] = $this->input->post('patient_id');
 			$data['visit_date'] = $this->input->post('visit_date');
 			$data['doctor_id'] = $this->session->userdata('doctor_id');
 			$data['complaint'] = $this->input->post('complaint');
 			$data['diagnosis'] = $this->input->post('diagnosis');
 			$data['treatment'] = $this->input->post('treatment');
 			$data['prescription'] = $this->input->post('prescription');
 			$data['next_appointment'] = $this->input->post('next_appointment');
 			$data['status'] = $this->input->post('status');
 			
 			$this->db->insert('opd_visits', $data);
 			$this->session->set_flashdata('flash_message', ('OPD Visit Created'));
 			redirect(base_url() . 'index.php?doctor/manage_opd', 'refresh');
 		}
 		
  		if ($param1 == 'edit' && $param2 == 'do_update') {
  			$data['patient_id'] = $this->input->post('patient_id');
  			$data['visit_date'] = $this->input->post('visit_date');
  			$data['complaint'] = $this->input->post('complaint');
  			$data['diagnosis'] = $this->input->post('diagnosis');
  			$data['treatment'] = $this->input->post('treatment');
  			$data['prescription'] = $this->input->post('prescription');
  			$data['next_appointment'] = $this->input->post('next_appointment');
  			$data['status'] = $this->input->post('status');
  			
  			$this->crud_model->update('opd_visits', $data, array('opd_id' => $param3));
  			$this->session->set_flashdata('flash_message', ('OPD Visit Updated'));
  			redirect(base_url() . 'index.php?doctor/manage_opd', 'refresh');
  		} else if ($param1 == 'edit') {
  			$page_data['edit_profile'] = $this->db->get_where('opd_visits', array(
  				'opd_id' => $param2
  			))->result_array();
  		}
 		
 		if ($param1 == 'delete') {
 			$this->db->where('opd_id', $param2);
 			$this->db->delete('opd_visits');
 			$this->session->set_flashdata('flash_message', ('OPD Visit Deleted'));
 			redirect(base_url() . 'index.php?doctor/manage_opd', 'refresh');
 		}
 		
 		$page_data['page_name'] = 'manage_opd';
 		$page_data['page_title'] = ('Manage OPD');
 		$page_data['opd_visits'] = $this->db->get_where('opd_visits', array(
 			'doctor_id' => $this->session->userdata('doctor_id')
 		))->result_array();
 		$page_data['patients'] = $this->db->get('patient')->result_array();
 		$this->load->view('index', $page_data);
 	}
 	
 	/***IPD (In-Patient Department) MANAGEMENT*****/
 	function manage_ipd($param1 = '', $param2 = '', $param3 = '')
 	{
 		if ($this->session->userdata('doctor_login') != 1)
 			redirect(base_url() . 'index.php?login', 'refresh');
 			
 		if ($param1 == 'create') {
 			$data['patient_id'] = $this->input->post('patient_id');
 			$data['admission_date'] = $this->input->post('admission_date');
 			$data['discharge_date'] = $this->input->post('discharge_date');
 			$data['bed_id'] = $this->input->post('bed_id');
 			$data['doctor_id'] = $this->session->userdata('doctor_id');
 			$data['diagnosis'] = $this->input->post('diagnosis');
 			$data['treatment'] = $this->input->post('treatment');
 			$data['status'] = $this->input->post('status');
 			
 			$this->db->insert('ipd_patients', $data);
 			$this->session->set_flashdata('flash_message', ('IPD Patient Admitted'));
 			redirect(base_url() . 'index.php?doctor/manage_ipd', 'refresh');
 		}
 		
  		if ($param1 == 'edit' && $param2 == 'do_update') {
  			$data['patient_id'] = $this->input->post('patient_id');
  			$data['admission_date'] = $this->input->post('admission_date');
  			$data['discharge_date'] = $this->input->post('discharge_date');
  			$data['bed_id'] = $this->input->post('bed_id');
  			$data['diagnosis'] = $this->input->post('diagnosis');
  			$data['treatment'] = $this->input->post('treatment');
  			$data['status'] = $this->input->post('status');
  			
  			$this->crud_model->update('ipd_patients', $data, array('ipd_id' => $param3));
  			$this->session->set_flashdata('flash_message', ('IPD Patient Updated'));
  			redirect(base_url() . 'index.php?doctor/manage_ipd', 'refresh');
  		} else if ($param1 == 'edit') {
  			$page_data['edit_profile'] = $this->db->get_where('ipd_patients', array(
  				'ipd_id' => $param2
  			))->result_array();
  		}
 		
 		if ($param1 == 'delete') {
 			$this->db->where('ipd_id', $param2);
 			$this->db->delete('ipd_patients');
 			$this->session->set_flashdata('flash_message', ('IPD Patient Record Deleted'));
 			redirect(base_url() . 'index.php?doctor/manage_ipd', 'refresh');
 		}
 		
 		$page_data['page_name'] = 'manage_ipd';
 		$page_data['page_title'] = ('Manage IPD');
 		$page_data['ipd_patients'] = $this->db->get_where('ipd_patients', array(
 			'doctor_id' => $this->session->userdata('doctor_id')
 		))->result_array();
 		$page_data['patients'] = $this->db->get('patient')->result_array();
 		$page_data['beds'] = $this->db->get('bed')->result_array();
 		$this->load->view('index', $page_data);
 	}
 	
	/***ODONTOGRAM MANAGEMENT*****/
	function odontogram($param1 = '', $param2 = '', $param3 = '')
	{
		if ($this->session->userdata('doctor_login') != 1)
			redirect(base_url() . 'index.php?login', 'refresh');
		
		if ($param1 == 'save') {
			$patient_id = $this->input->post('patient_id');
			$odontogram_data = $this->input->post('odontogram_data');
			
			// Delete existing odontogram data for this patient
			$this->db->where('patient_id', $patient_id);
			$this->db->where('doctor_id', $this->session->userdata('doctor_id'));
			$this->db->delete('odontogram');
			
			// Save new odontogram data
			if (!empty($odontogram_data)) {
				$odontogram_data = json_decode($odontogram_data, true);
				foreach ($odontogram_data as $tooth_data) {
					$data = array(
						'patient_id' => $patient_id,
						'doctor_id' => $this->session->userdata('doctor_id'),
						'tooth_number' => $tooth_data['tooth_number'],
						'surface' => $tooth_data['surface'],
						'condition' => $tooth_data['condition'],
						'treatment' => $tooth_data['treatment'],
						'notes' => $tooth_data['notes'],
						'timestamp' => time()
					);
					$this->db->insert('odontogram', $data);
				}
			}
			
			$this->session->set_flashdata('flash_message', ('Odontogram Saved'));
			redirect(base_url() . 'index.php?doctor/odontogram', 'refresh');
		}
		
		$page_data['page_name'] = 'odontogram';
		$page_data['page_title'] = ('Odontogram');
		$page_data['patients'] = $this->db->get('patient')->result_array();
		
		// Get existing odontogram data
		$page_data['odontogram_data'] = array();
		if ($param1 == 'view' && !empty($param2)) {
			$page_data['selected_patient'] = $param2;
			$page_data['patient_detail'] = $this->db->get_where('patient', array('patient_id' => $param2))->result_array();
			
			$odontogram_records = $this->db->get_where('odontogram', array(
				'patient_id' => $param2,
				'doctor_id' => $this->session->userdata('doctor_id')
			))->result_array();
			
			$page_data['odontogram_data'] = array();
			foreach ($odontogram_records as $record) {
				$page_data['odontogram_data'][] = array(
					'tooth_number' => $record['tooth_number'],
					'surface' => $record['surface'],
					'condition' => $record['condition'],
					'treatment' => $record['treatment'],
					'notes' => $record['notes']
				);
			}
		}
		
		$this->load->view('index', $page_data);
	}
	
	/***PATIENT DIAGNOSIS TESTS MANAGEMENT*****/
	function manage_patient_diagnosis_tests($param1 = '', $param2 = '', $param3 = '')
	{
		if ($this->session->userdata('doctor_login') != 1)
			redirect(base_url() . 'index.php?login', 'refresh');
		
		if ($param1 == 'create') {
			$data['patient_id'] = $this->input->post('patient_id');
			$data['test_name'] = $this->input->post('test_name');
			$data['test_type'] = $this->input->post('test_type');
			$data['test_date'] = $this->input->post('test_date');
			$data['test_time'] = $this->input->post('test_time');
			$data['test_result'] = $this->input->post('test_result');
			$data['test_status'] = $this->input->post('test_status');
			$data['doctor_id'] = $this->session->userdata('doctor_id');
			
			$this->db->insert('patient_diagnosis_tests', $data);
			$this->session->set_flashdata('flash_message', ('Patient Diagnosis Test Created'));
			redirect(base_url() . 'index.php?doctor/manage_patient_diagnosis_tests', 'refresh');
		}
		
	if ($param1 == 'edit' && $param2 == 'do_update') {
		$data['patient_id'] = $this->input->post('patient_id');
		$data['test_name'] = $this->input->post('test_name');
		$data['test_type'] = $this->input->post('test_type');
		$data['test_date'] = $this->input->post('test_date');
		$data['test_time'] = $this->input->post('test_time');
		$data['test_result'] = $this->input->post('test_result');
		$data['test_status'] = $this->input->post('test_status');
		
		$this->crud_model->update('patient_diagnosis_tests', $data, array('id' => $param3));
		$this->session->set_flashdata('flash_message', ('Patient Diagnosis Test Updated'));
		redirect(base_url() . 'index.php?doctor/manage_patient_diagnosis_tests', 'refresh');
	} else if ($param1 == 'edit') {
		$page_data['edit_profile'] = $this->db->get_where('patient_diagnosis_tests', array(
			'id' => $param2
		))->result_array();
	}
		
		if ($param1 == 'delete') {
			$this->db->where('id', $param2);
			$this->db->delete('patient_diagnosis_tests');
			$this->session->set_flashdata('flash_message', ('Patient Diagnosis Test Deleted'));
			redirect(base_url() . 'index.php?doctor/manage_patient_diagnosis_tests', 'refresh');
		}
		
		$page_data['page_name'] = 'manage_patient_diagnosis_tests';
		$page_data['page_title'] = ('Manage Patient Diagnosis Tests');
		$page_data['diagnosis_tests'] = $this->db->get_where('patient_diagnosis_tests', array(
			'doctor_id' => $this->session->userdata('doctor_id')
		))->result_array();
		$page_data['patients'] = $this->db->get('patient')->result_array();
		$this->load->view('index', $page_data);
	}
	
	/***DOCUMENTS MANAGEMENT*****/
	function manage_documents($param1 = '', $param2 = '', $param3 = '')
	{
 		if ($this->session->userdata('doctor_login') != 1)
 			redirect(base_url() . 'index.php?login', 'refresh');
 			
		if ($param1 == 'create') {
			$data['patient_id'] = $this->input->post('patient_id');
			$data['title'] = $this->input->post('title');
			$data['description'] = $this->input->post('description');
			$data['document_type'] = $this->input->post('document_type');
			$data['uploaded_by'] = $this->session->userdata('doctor_id');
 			
 			$config['upload_path']   = 'uploads/documents/';
 			$config['allowed_types'] = 'gif|jpg|png|pdf|doc|docx|txt|zip';
 			$config['max_size']      = 1024 * 10; // 10MB
 			$config['encrypt_name']  = TRUE;
 			
 			$this->load->library('upload', $config);
 			
 			if (!$this->upload->do_upload('userfile')) {
 				$this->session->set_flashdata('flash_message', $this->upload->display_errors());
 				redirect(base_url() . 'index.php?doctor/manage_documents', 'refresh');
 			} else {
 				$upload_data = $this->upload->data();
 				$data['file_path'] = $upload_data['file_name'];
 				$data['file_type'] = $upload_data['file_ext'];
 				$this->db->insert('documents', $data);
 				$this->session->set_flashdata('flash_message', ('Document Uploaded'));
 				redirect(base_url() . 'index.php?doctor/manage_documents', 'refresh');
 			}
 		}
 		
 		if ($param1 == 'delete') {
 			$document = $this->db->get_where('documents', array('document_id' => $param2))->row();
 			if ($document && file_exists('uploads/documents/' . $document->file_path)) {
 				unlink('uploads/documents/' . $document->file_path);
 			}
 			$this->db->where('document_id', $param2);
 			$this->db->delete('documents');
 			$this->session->set_flashdata('flash_message', ('Document Deleted'));
 			redirect(base_url() . 'index.php?doctor/manage_documents', 'refresh');
 		}
 		
 		$page_data['page_name'] = 'manage_documents';
 		$page_data['page_title'] = ('Manage Documents');
 		$page_data['documents'] = $this->db->get_where('documents', array(
 			'uploaded_by' => $this->session->userdata('doctor_id')
 		))->result_array();
 		$page_data['patients'] = $this->db->get('patient')->result_array();
 		$this->load->view('index', $page_data);
 	}

 	/***ADD NOTES TO PATIENTS*****/
 	function add_notes($param1 = '', $param2 = '', $param3 = '')
 	{
 		if ($this->session->userdata('doctor_login') != 1)
 			redirect(base_url() . 'index.php?login', 'refresh');
 			
 		if ($param1 == 'create') {
 			$data['patient_id'] = $this->input->post('patient_id');
 			$data['doctor_id'] = $this->session->userdata('doctor_id');
 			$data['note'] = $this->input->post('note');
 			$data['timestamp'] = strtotime(date('Y-m-d') . ' ' . date('H:i:s'));
 			$this->db->insert('patient_notes', $data);
 			$this->session->set_flashdata('flash_message', ('Note Added'));
 			redirect(base_url() . 'index.php?doctor/add_notes', 'refresh');
 		}
 		
 		if ($param1 == 'delete') {
 			$this->db->where('note_id', $param2);
 			$this->db->delete('patient_notes');
 			$this->session->set_flashdata('flash_message', ('Note Deleted'));
 			redirect(base_url() . 'index.php?doctor/add_notes', 'refresh');
 		}
 		
 		$page_data['page_name']     = 'add_notes';
 		$page_data['page_title']    = ('Add Notes');
 		$page_data['patients'] = $this->db->get('patient')->result_array();
 		$page_data['notes'] = $this->db->get_where('patient_notes', array(
 			'doctor_id' => $this->session->userdata('doctor_id')
 		))->result_array();
 		$this->load->view('index', $page_data);
 	}

 	/***VIEW PATIENT HISTORY*****/
 	function view_patient_history($param1 = '', $param2 = '', $param3 = '')
 	{
 		if ($this->session->userdata('doctor_login') != 1)
 			redirect(base_url() . 'index.php?login', 'refresh');
 			
 		if ($param1 == 'view' && $param2 == 'patient') {
 			$page_data['patient_detail'] = $this->db->get_where('patient', array(
 				'patient_id' => $param3
 			))->result_array();
 			$page_data['prescriptions'] = $this->db->get_where('prescription', array(
 				'patient_id' => $param3
 			))->result_array();
 			$page_data['appointments'] = $this->db->get_where('appointment', array(
 				'patient_id' => $param3
 			))->result_array();
 			$page_data['bed_allotments'] = $this->db->get_where('bed_allotment', array(
 				'patient_id' => $param3
 			))->result_array();
 			$page_data['notes'] = $this->db->get_where('patient_notes', array(
 				'patient_id' => $param3
 			))->result_array();
 			
 			// Get diagnosis reports for all prescriptions of this patient
 			$prescriptions = $this->db->get_where('prescription', array('patient_id' => $param3))->result_array();
 			$diagnosis_reports = array();
 			foreach ($prescriptions as $prescription) {
 				$reports = $this->db->get_where('diagnosis_report', array('prescription_id' => $prescription['prescription_id']))->result_array();
 				$diagnosis_reports = array_merge($diagnosis_reports, $reports);
 			}
 			$page_data['diagnosis_reports'] = $diagnosis_reports;
 		}
 		
 		$page_data['page_name']     = 'view_patient_history';
 		$page_data['page_title']    = ('View Patient History');
 		$page_data['patients'] = $this->db->get('patient')->result_array();
 		$this->load->view('index', $page_data);
 	}

 	/***CREATE REPORT BIRTH,DEATH,OPERATION**/
 	function manage_report($param1 = '', $param2 = '', $param3 = '')

	{

		if ($this->session->userdata('doctor_login') != 1)

			redirect(base_url() . 'index.php?login', 'refresh');

		

		//create a new report baby birth,patient death, operation , other types

		if ($param1 == 'create') {

			$data['type']        = $this->input->post('type');

			$data['description'] = $this->input->post('description');

			$data['timestamp']   = strtotime(date('Y-m-d') . ' ' . date('H:i:s'));

			$data['doctor_id']   = $this->input->post('doctor_id');

			$data['patient_id']  = $this->input->post('patient_id');

			$this->db->insert('report', $data);

			$this->session->set_flashdata('flash_message', ('Report Created'));

			redirect(base_url() . 'index.php?doctor/manage_report', 'refresh');

		}

		if ($param1 == 'edit' && $param2 == 'do_update') {
			
			$data['type']        = $this->input->post('type');
			$data['description'] = $this->input->post('description');
			$data['timestamp']   = strtotime($this->input->post('timestamp'));
			$data['doctor_id']   = $this->input->post('doctor_id');
			$data['patient_id']  = $this->input->post('patient_id');
			
			$this->db->where('report_id', $param3);
			$this->db->update('report', $data);
			
			$this->session->set_flashdata('flash_message', ('Report Updated'));
			redirect(base_url() . 'index.php?doctor/manage_report', 'refresh');
			
		} else if ($param1 == 'edit') {
			
			$page_data['edit_profile'] = $this->db->get_where('report', array(
				'report_id' => $param2
			))->result_array();
		}
		
		if ($param1 == 'delete') {
			$this->db->where('report_id', $param2);
			$this->db->delete('report');
			$this->session->set_flashdata('flash_message', ('Report Deleted'));
			redirect(base_url() . 'index.php?doctor/manage_report', 'refresh');
		}

		$page_data['page_name']  = 'manage_report';

		$page_data['page_title'] = ('Manage Report');

		$page_data['reports']    = $this->db->get('report')->result_array();

		$this->load->view('index', $page_data);

	}

	

	

	/******MANAGE OWN PROFILE AND CHANGE PASSWORD***/

	function manage_profile($param1 = '', $param2 = '', $param3 = '')

	{

		if ($this->session->userdata('doctor_login') != 1)

			redirect(base_url() . 'index.php?login', 'refresh');

		if ($param1 == 'update_profile_info') {

			$data['name']    = $this->input->post('name');

			$data['email']   = $this->input->post('email');

			$data['address'] = $this->input->post('address');

			$data['phone']   = $this->input->post('phone');

			$data['profile'] = $this->input->post('profile');

			

			$this->db->where('doctor_id', $this->session->userdata('doctor_id'));

			$this->db->update('doctor', $data);

			$this->session->set_flashdata('flash_message', ('Profile Updated'));

			redirect(base_url() . base_url() . 'index.php?doctor/manage_profile/', 'refresh');

		}

		if ($param1 == 'change_password') {

			$data['password']             = $this->input->post('password');

			$data['new_password']         = $this->input->post('new_password');

			$data['confirm_new_password'] = $this->input->post('confirm_new_password');

			

			$current_password = $this->db->get_where('doctor', array(

				'doctor_id' => $this->session->userdata('doctor_id')

			))->row()->password;

			if ($current_password == $data['password'] && $data['new_password'] == $data['confirm_new_password']) {

				$this->db->where('doctor_id', $this->session->userdata('doctor_id'));

				$this->db->update('doctor', array(

					'password' => $data['new_password']

				));

				$this->session->set_flashdata('flash_message', ('Password Updated'));

			} else {

				$this->session->set_flashdata('flash_message', ('Password Mismatch'));

			}

			redirect(base_url() . base_url() . 'index.php?doctor/manage_profile/', 'refresh');

		}

		$page_data['page_name']    = 'manage_profile';

		$page_data['page_title']   = ('Manage Profile');

		$page_data['edit_profile'] = $this->db->get_where('doctor', array(

			'doctor_id' => $this->session->userdata('doctor_id')

		))->result_array();

		$this->load->view('index', $page_data);

	}

}