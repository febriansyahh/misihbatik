<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Properti extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Product_model");
    }

    public function index()
    {
        $data = [
            'product' => $this->Product_model->index(),
        ];

        $this->load->view('front/properti', $data);
    }

    public function detailproduct($id)
    {
        $data = [
            'foto' => $this->Product_model->fotoproduct($id),
            'detail' => $this->Product_model->detail($id),
        ];

        $this->load->view('front/detailproduct', $data);
    }
}
