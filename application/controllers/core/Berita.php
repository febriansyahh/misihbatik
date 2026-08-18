<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Berita extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Berita_model");
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['val'] = $this->Berita_model->index();
        $this->load->view('bo/berita/index', $data);
    }

    public function add()
    {
        $this->load->view('bo/berita/add');
    }

    public function insert()
    {
        $model = $this->Berita_model;
        $validation = $this->form_validation;

        if ($validation) {
            $model->save();
            $this->session->set_flashdata('simpan', 'berhasil simpan');
        } else {
            $this->session->set_flashdata('gglsimpan', 'gagal simpan');
        }

        redirect('core/berita');
    }

    public function edit($id)
    {
        if (!isset($id)) show_404();
        $data['val'] = $this->Berita_model->beritabyid($id);
        $this->load->view('bo/berita/edit', $data);
    }

    public function update()
    {
        $post = $this->input->post();
        $model = $this->Berita_model;
        $validation = $this->form_validation;
        $id = $post['id'];

        if ($validation) {
            $model->update();
            $this->session->set_flashdata('ubah', 'berhasil ubah');
        } else {
            $this->session->set_flashdata('gglubah', 'gagal ubah');
        }

        redirect('core/berita/edit/'. $id);
    }

    public function delete($id)
    {
        if (!isset($id)) show_404();

        if ($this->Berita_model->delete($id)) {
            $this->session->set_flashdata('delete', 'success');
            redirect('core/berita');
        }
    }
}
?>