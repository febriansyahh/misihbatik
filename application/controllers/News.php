<?php
defined('BASEPATH') or exit('No direct script access allowed');

class News extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Berita_model");
    }

    public function index()
    {
        $data = [
            'berita' => $this->Berita_model->getberita(),
        ];

        $this->load->view('front/berita', $data);
    }

    public function detail($id)
    {
        $data = [
            'detail' => $this->Berita_model->getberitabyid($id),
        ];

        $this->load->view('front/detailberita', $data);
    }

}
