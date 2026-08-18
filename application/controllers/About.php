<?php
defined('BASEPATH') or exit('No direct script access allowed');

class About extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Setup_model");
    }

    public function index()
    {
        $data = [
            'val' => $this->Setup_model->tentang(),
        ];

        $this->load->view('front/about', $data);
    }

}
