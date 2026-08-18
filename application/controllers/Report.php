<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Report extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Report_model");
        $this->load->library('form_validation');
    }

    public function index()
    {
        _prx("MASUK SINI");
        $data['val'] = $this->Report_model->index();
        $this->load->view('bo/cart', $data);
    }

    public function transaksi()
    {
        if ($this->input->server('REQUEST_METHOD') === 'GET') {

            $data = [
                'val' => $this->Report_model->index(),
                'product' => $this->Report_model->product()
            ];
        } elseif ($this->input->server('REQUEST_METHOD') === 'POST') {
            if (isset($_POST['btnCari'])) {
                $data = [
                    'val' => $this->Report_model->indexchoice(),
                    'product' => $this->Report_model->product()
                ];
            }
        }else{
            $data = [
                'val' => [],
                'product' => []
            ];
        }
        
        $this->load->view('report/transaksi', $data);
    }
    public function checkout()
    {
        if ($this->input->server('REQUEST_METHOD') === 'GET') {

            $data = [
                'val' => $this->Report_model->checkout(),
                'product' => $this->Report_model->product()
            ];
        } elseif ($this->input->server('REQUEST_METHOD') === 'POST') {
            if (isset($_POST['btnCari'])) {
                $data = [
                    'val' => $this->Report_model->checkoutchoice(),
                    'product' => $this->Report_model->product()
                ];
            }
        }else{
            $data = [
                'val' => [],
                'product' => []
            ];
        }
        
        $this->load->view('report/checkout', $data);
    }
}
