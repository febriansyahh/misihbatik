<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Customer extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model("Cart_model");
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['val'] = $this->Cart_model->customer();
        $this->load->view('bo/customer', $data);
    }

    function delete($id)
    {
        if (!isset($id)) show_404();

        if ($this->Cart_model->deletecustomer($id)) {
            $this->session->set_flashdata('delete', 'berhasil');
        } else {
            $this->session->set_flashdata('ggldelete', 'berhasil');
        }
        redirect('core/customer');
    }

}
