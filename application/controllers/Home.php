<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Something_model");
    }

    public function index()
    {
        $data = [
            'val' => $this->Something_model->statistik(),
        ];

        $this->load->view('bo/dashboard', $data);
    }
}
