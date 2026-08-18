<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model("User_model");
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['val'] = $this->User_model->index();
        $this->load->view('bo/user', $data);
    }

    public function insert()
    {
        $model = $this->User_model;
        $validation = $this->form_validation;

        if ($validation) {
            $model->save();
            $this->session->set_flashdata('simpan', 'berhasil simpan');
        } else {
            $this->session->set_flashdata('gglsimpan', 'gagal simpan');
        }

        redirect('user');
    }

    public function update()
    {
        $model = $this->User_model;
        $validation = $this->form_validation;

        if ($validation) {
            $model->update();
            $this->session->set_flashdata('ubah', 'berhasil ubah');
        } else {
            $this->session->set_flashdata('gglubah', 'gagal ubah');
        }

        redirect('user');
    }

    public function delete($id)
    {
        if (!isset($id)) show_404();

        if ($this->User_model->delete($id)) {
            $this->session->set_flashdata('terhapus', 'success');
            redirect('user');
        }
    }
}
