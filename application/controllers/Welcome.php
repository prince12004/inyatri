<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function __construct()
	{
		parent::__construct();
		$this->load->model('data_model');
	}
	
	public function index()
	{
		// print_r($this->session->userdata('user_token'));
		// exit;
		$data['city'] = $this->data_model->get_city();
		$data['page'] = 'index';
		$this->load->view('home',$data);
	}
	public function cars()
	{
		$location = $this->session->userdata('location');
		$pickup_datetime = $this->session->userdata('pickup_datetime');
		$return_datetime = $this->session->userdata('return_datetime');
		if ($location && $pickup_datetime && $return_datetime) {
			$data['cars'] = $this->data_model->get_cars_by_location_and_dates($location, $pickup_datetime, $return_datetime);
		} else {
			$data['cars'] = [];
			$this->session->set_flashdata('error', 'Please search for cars first.');
		}

	$start = new DateTime($pickup_datetime);
    $end = new DateTime($return_datetime);

    $interval = $start->diff($end);

    // Total hours (including days converted to hours)
    $total_hours = ($interval->days * 24) + $interval->h + ($interval->i / 60);
		$data['total_hours'] = $total_hours;	
		// print_r($data['cars']);
		// exit;
		$data['page'] = 'cars';
		$this->load->view('home',$data);
	}
	public function details()
	{
		$data['page'] = 'details';
		$this->load->view('home',$data);
	}

	public function signup()
	{
		if($_POST){
			$firstname = $this->input->post('firstname');
			$lastname = $this->input->post('lastname');
			$mobile = $this->input->post('mobile');
			$email = $this->input->post('email');
			$password = $this->input->post('password');
			$this->load->library('form_validation');
			$this->form_validation->set_rules('firstname', 'First Name', 'required');
			$this->form_validation->set_rules('lastname', 'Last Name', 'required');
			$this->form_validation->set_rules('mobile', 'Mobile Number', 'required|numeric');
			$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
			$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
			if ($this->form_validation->run() == FALSE) {
				$this->session->set_flashdata('error', validation_errors());
				redirect('signup');
			} else {
				// Save user data to the database
				$data = array(
					'firstname' => $firstname,
					'lastname' => $lastname,
					'mobile' => $mobile,
					'email' => $email,
					'password' => password_hash($password, PASSWORD_BCRYPT)
				);
				$this->data_model->insert_user($data);
				$this->session->set_flashdata('success', 'Registration successful!');
				redirect('login');
			}
			
		}
		$data['page'] = 'signup';
		$this->load->view('home',$data);
	}
	public function login()
	{
		$data['page'] = 'login';
		$this->load->view('home',$data);
	}
	public function logout()
	{
		$this->session->unset_userdata('token');
		$this->session->unset_userdata('user_name');
		$this->session->unset_userdata('user_email');
		$this->session->unset_userdata('user_phone');
		$this->session->unset_userdata('user_city');
		$this->session->unset_userdata('user_image');
		$this->session->unset_userdata('user_type');
		$this->session->set_flashdata('success', 'You have successfully logged out.');
		redirect('login');
	}

	public function subscribe(){
		$email = $this->input->post('email');
		if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$this->db->insert('subscriptions', ['email' => $email]);
			// Here you would typically save the email to the database or send it to a mailing list
			$this->session->set_flashdata('message', 'Subscription successful!');
			echo json_encode(['status'=>'success','message'=>'You have successfully subscribed']);
		} else {
			$this->session->set_flashdata('message', 'Invalid email address.');
		}
	}

	public function searchCars()
	{
		$location = $this->input->post('location');
		$pdate = $this->input->post('pdate');
		$rdate = $this->input->post('rdate');
		$ptime = $this->input->post('ptime');
		$dtime = $this->input->post('dtime');
		// print_r($location);
		// print_r($pdate);
		// print_r($rdate);
		// print_r($ptime);
		// print_r($dtime);
		// exit;
		
		if ($location && $pdate && $rdate && $ptime && $dtime) {
			$pickup_datetime = date('Y-m-d H:i:s', strtotime($pdate . ' ' . $ptime));
        	$return_datetime = date('Y-m-d H:i:s', strtotime($rdate . ' ' . $dtime));
			$this->session->set_userdata('pickup_datetime', $pickup_datetime);
			$this->session->set_userdata('return_datetime', $return_datetime);
			$this->session->set_userdata('location', $location);
			$this->session->set_flashdata('success', 'cars found successfully!');
		} else {
			$this->session->set_flashdata('error', 'Please fill in all fields.');
			redirect('cars');
		}
	}
}
