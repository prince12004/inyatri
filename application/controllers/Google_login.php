<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . '../vendor/autoload.php';

class Google_login extends CI_Controller {

    public function __construct() {
        parent::__construct();
        session_start();
    }

    public function index() {
        $client = new Google_Client();
        $client->setClientId('37843652237-ed40f95uvp6jb7alv56p946vqttsf00c.apps.googleusercontent.com');
        $client->setClientSecret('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');
        $client->setRedirectUri('http://localhost/inyatri/google_login/callback');
        $client->addScope("email");
        $client->addScope("profile");

        $login_url = $client->createAuthUrl();

        redirect($login_url);
    }

    public function callback() {
        $client = new Google_Client();
        $client->setClientId('37843652237-ed40f95uvp6jb7alv56p946vqttsf00c.apps.googleusercontent.com');
        $client->setClientSecret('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');
        $client->setRedirectUri('http://localhost/inyatri/google_login/callback');

        $client->addScope("email");
        $client->addScope("profile");

        if ($this->input->get('code')) {
            $token = $client->fetchAccessTokenWithAuthCode($this->input->get('code'));
            $client->setAccessToken($token['access_token']);
            $google_oauth = new Google_Service_Oauth2($client);
            $google_account_info = $google_oauth->userinfo->get();

            $userData = [
                'firstname'  => $google_account_info->name,
                'email' => $google_account_info->email,
                'picture' => $google_account_info->picture,
                'google_id' => $google_account_info->id,
                'is_google_user' => 1,

            ];
            $this->do_login($userData);
            

        } else {
            $this->session->set_flashdata('error', 'Google login failed. Please try again.');
            redirect('login');
        }
    }

    public function do_login($userData){
            $this->db->where('email', $userData['email']);
            $query = $this->db->get('users');
            if ($query->num_rows() > 0) {
                // User exists, update their data
                $this->db->where('email', $userData['email']);
                $this->db->update('users', $userData);
            } else {
                $this->db->insert('users', $userData);
            }
            
            $user = $this->db->where('email', $userData['email'])->get('users')->row();
            $token = md5($user->id);
            $this->db->where('id', $user->id)->update('users', ['token' => $token]);
            $this->session->set_userdata('user_token', $token);
            $this->session->set_userdata('user_id', $user->id);
            $this->db->insert('login_attempts', [
                'user_id' => $user->id,
                'ip_address' => $this->input->ip_address(),
                'login_time' => date('Y-m-d H:i:s')
            ]);
            $this->session->set_flashdata('success', 'Login successful!');
            // Redirect to last visited URL or default page
            redirect($this->session->userdata('last_url') ?: 'welcome');
        
    }


}
