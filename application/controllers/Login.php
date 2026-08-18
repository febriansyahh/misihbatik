<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model("Login_model");
    }

    public function index()
    {
        $this->load->view('bo/login');
    }

    public function proses()
    {
        $username = $this->input->post('username');
        $pw = $this->input->post('password');
        $proses = $this->Login_model->login($username, $pw);
        if ($proses) {
            $this->session->set_userdata('iduser', $proses->id);
            $this->session->set_userdata('nama', $proses->nama);
            $this->session->set_userdata('username', $proses->username);
            $this->session->set_userdata('level', $proses->level);
            $this->session->set_userdata('time_login', time());
            redirect('home');
        } else {
            redirect('login');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }
}
