<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Responden extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Responden_model");
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['val'] = $this->Responden_model->index();
        $this->load->view('bo/responden', $data);
    }

    public function insert()
    {
        $model = $this->Responden_model;
        $validation = $this->form_validation;

        if ($validation) {
            $model->save();
            echo '<script language="javascript">';
            echo 'alert("Maaf Saat Ini Laman Sedang Diperbaiki")';
            echo '</script>';
        } else {
            echo '<script language="javascript">';
            echo 'alert("Maaf Saat Ini Laman Sedang Diperbaiki")';
            echo '</script>';
        }

        redirect('contact');
    }

    public function update()
    {
        $model = $this->Responden_model;
        $validation = $this->form_validation;

        
        if ($validation) {
            $model->updatests();
            $this->session->set_flashdata('ubah', 'berhasil ubah');
        } else {
            $this->session->set_flashdata('gglubah', 'gagal ubah');
        }

        redirect('core/responden');
    }

    public function delete($id)
    {
        if (!isset($id)) show_404();

        if ($this->Responden_model->delete($id)) {
            $this->session->set_flashdata('delete', 'success');
            redirect('core/responden');
        }
    }
}