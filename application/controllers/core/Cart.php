<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cart extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model("Cart_model");
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['val'] = $this->Cart_model->index();
        $this->load->view('bo/cart', $data);
    }

    public function clear($id)
    {
        if (!isset($id)) show_404();

        if ($this->Cart_model->clear($id)) {
            $this->session->set_flashdata('clear', 'berhasil');
        } else {
            $this->session->set_flashdata('gglclear', 'berhasil');
        }
        redirect('core/cart');
    }

    function delete($id)
    {
        if (!isset($id)) show_404();

        if ($this->Cart_model->delete($id)) {
            $this->session->set_flashdata('delete', 'berhasil');
        } else {
            $this->session->set_flashdata('ggldelete', 'berhasil');
        }
        redirect('core/cart');
    }

}
