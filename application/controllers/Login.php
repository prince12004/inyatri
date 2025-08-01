<?php
 class Login extends CI_Controller {
        public function __construct()
        {
            parent::__construct();
            $this->load->model('data_model');
            // Store last visited URL except for login/authenticate routes
            if (!in_array($this->router->fetch_method(), ['index', 'authenticate'])) {
                $this->session->set_userdata('last_url', current_url());
            }
        }
    
        public function index()
        {
            $data['page'] = 'login';
            $this->load->view('home', $data);
        }
    
        public function authenticate()
        {
            $this->load->library('form_validation');
            $email = $this->input->post('email');
            $password = $this->input->post('password');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('error', validation_errors());
                redirect('login');
            } else {
                // Check user credentials
                $user = $this->data_model->get_user_by_email($email);
                if ($user && password_verify($password, $user->password)) {
                    $this->db->insert('login_attempts', [
                        'user_id' => $user->id,
                        'ip_address' => $this->input->ip_address(),
                        'login_time' => date('Y-m-d H:i:s')
                    ]);
                    $token = md5($user->id);
                    $this->db->where('id', $user->id)->update('users', ['token' => $token]);
                    $this->db->insert('users', ['token'=>$token]);
                    $this->session->set_userdata('user_token', $token);
                    $this->session->set_userdata('user_id', $user->id);
                    $this->session->set_flashdata('success', 'Login successful!');
                    // Redirect to last visited URL or default page
                    redirect($this->session->userdata('last_url') ?: 'welcome');
                } else {
                    $this->session->set_flashdata('error', 'Invalid email or password.');
                    redirect('login');
                }
            }

        }

        public function sign() {
            $data = $this->input->post();
            print_r($data);
            exit;
        }
    }


?>