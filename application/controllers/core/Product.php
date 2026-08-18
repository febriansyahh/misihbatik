<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Product extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Product_model");
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['val'] = $this->Product_model->index();
        $this->load->view('bo/product/index', $data);
    }

    public function insert()
    {
        $model = $this->Product_model;
        $validation = $this->form_validation;

        if ($validation) {
            $model->save();
            $this->session->set_flashdata('simpan', 'berhasil simpan');
        } else {
            $this->session->set_flashdata('gglsimpan', 'gagal simpan');
        }

        redirect('core/product');
    }

    public function edit($id)
    {
        if (!isset($id)) show_404();
        $data['val'] = $this->Product_model->editproduct($id);
        $this->load->view('bo/product/edit', $data);
    }

    public function update()
    {
        $post = $this->input->post();
        $model = $this->Product_model;
        $validation = $this->form_validation;
        $id = $post['id'];

        if ($validation) {
            $model->update();
            $this->session->set_flashdata('ubah', 'berhasil ubah');
        } else {
            $this->session->set_flashdata('gglubah', 'gagal ubah');
        }

        redirect('core/product/edit/'. $id);
    }

    public function delete($id)
    {
        if (!isset($id)) show_404();

        if ($this->Product_model->delete($id)) {
            $this->session->set_flashdata('terhapus', 'success');
            redirect('core/product');
        }
    }

    public function detail($id)
    {
        if (!isset($id)) show_404();
        $data = [
            'val' => $this->Product_model->editproduct($id),
            'foto' => $this->Product_model->fotoproduct($id)
        ];
        $this->load->view('bo/product/detail', $data);
    }

    function insertfoto()
    {
        $id = $_POST['id'];
        $model = $this->Product_model->fotostore();

        if ($model == true) {
            $this->session->set_flashdata('simpan', 'berhasil simpan');
        } else {
            $this->session->set_flashdata('gglsimpan', 'gagal simpan');
        }

        redirect('core/product/detail/' . $id);
    }

    function updatefoto()
    {
        $id = $_POST['idprod'];

        $model = $this->Product_model->updatefoto();

        if ($model == true) {
            $this->session->set_flashdata('ubah', 'berhasil update');
        } else {
            $this->session->set_flashdata('gglubah', 'gagal update');
        }

        redirect('core/product/detail/' . $id);
    }


    public function deletefoto($id)
    {
        if (!isset($id)) show_404();
        $exp = explode('~', $id);

        if ($this->Product_model->delete($exp[0])) {
            $this->session->set_flashdata('terhapus', 'success');
            redirect('core/product/detail/' . $exp[1]);
        }
    }
}
?>