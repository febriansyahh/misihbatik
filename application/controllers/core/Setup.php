<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Setup extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Setup_model");
        $this->load->library('form_validation');
    }

    public function frontpage()
    {
        $this->load->view('bo/setfront');
    }

    public function fronttagline()
    {
        $data['val'] = $this->Setup_model->tagline();
        $this->load->view('bo/frontpage/tagline', $data);
    }

    public function updatetagline()
    {
        $model = $this->Setup_model;
        $validation = $this->form_validation;

        if ($validation) {
            $model->updatetagline();
            $this->session->set_flashdata('ubah', 'berhasil ubah');
        } else {
            $this->session->set_flashdata('gglubah', 'gagal ubah');
        }

        redirect('core/setup/fronttagline');
    }

    public function contact()
    {
        $data['val'] = $this->Setup_model->contact();
        $data['sosmed'] = $this->Setup_model->sosmed();
        $this->load->view('bo/frontpage/contact', $data);
    }

    public function sosmed_store()
    {
        $model = $this->Setup_model;
        $validation = $this->form_validation;

        if ($validation) {
            $model->savesosmed();
            $this->session->set_flashdata('simpan', 'berhasil simpan');
        } else {
            $this->session->set_flashdata('gglsimpan', 'gagal simpan');
        }

        redirect('core/setup/contact');
    
    }
    public function sosmed_upd()
    {
        $model = $this->Setup_model;
        $validation = $this->form_validation;

        if ($validation) {
            $model->updatesosmed();
            $this->session->set_flashdata('updates', 'berhasil update');
        } else {
            $this->session->set_flashdata('gglupdates', 'gagal update');
        }

        redirect('core/setup/contact');
    }

    public function deletesosmed($id)
    {
        if (!isset($id)) show_404();

        if ($this->Setup_model->deletesosmed($id)) {
            $this->session->set_flashdata('terhapus', 'success');
            redirect('core/setup/slider');
        }
    }

    public function updatecontact()
    {
        $model = $this->Setup_model;
        $validation = $this->form_validation;

        if ($validation) {
            $proses = $model->updatecontact();
            if($proses) {
                $this->session->set_flashdata('ubah', 'berhasil ubah');
            } else {
                $this->session->set_flashdata('gglubah', 'gagal ubah');
            }
            // $this->session->set_flashdata('ubah', 'berhasil ubah');
        } else {
            $this->session->set_flashdata('gglubah', 'gagal ubah');
        }

        redirect('core/setup/contact');
    }

    public function about()
    {
        $data['val'] = $this->Setup_model->tentang();
        $this->load->view('bo/frontpage/about', $data);
    }

    public function updateabout()
    {
        $model = $this->Setup_model;
        $validation = $this->form_validation;

        if ($validation) {
            $model->updateabout();
            $this->session->set_flashdata('ubah', 'berhasil ubah');
        } else {
            $this->session->set_flashdata('gglubah', 'gagal ubah');
        }

        redirect('core/setup/about');
    }

    public function slider()
    {
        $data['val'] = $this->Setup_model->slider();
        $this->load->view('bo/frontpage/slider', $data);
    }

    public function insertslider()
    {
        $model = $this->Setup_model;
        $validation = $this->form_validation;

        if ($validation) {
            $model->saveslider();
            $this->session->set_flashdata('simpan', 'berhasil simpan');
        } else {
            $this->session->set_flashdata('gglsimpan', 'gagal simpan');
        }

        redirect('core/setup/slider');
    }

    public function updateslider()
    {
        $model = $this->Setup_model;
        $validation = $this->form_validation;

        if ($validation) {
            $model->updateslider();
            $this->session->set_flashdata('ubah', 'berhasil ubah');
        } else {
            $this->session->set_flashdata('gglubah', 'gagal ubah');
        }

        redirect('core/setup/slider');
    }

    public function deleteslider($id)
    {
        if (!isset($id)) show_404();

        if ($this->Setup_model->deleteslider($id)) {
            $this->session->set_flashdata('terhapus', 'success');
            redirect('core/setup/slider');
        }
    }

    public function keuntungan()
    {
        $data['val'] = $this->Setup_model->keuntungan();
        $this->load->view('bo/frontpage/keuntungan', $data);
    }

    public function insertkeuntungan()
    {
        $model = $this->Setup_model;
        $validation = $this->form_validation;

        if ($validation) {
            $model->savekeuntungan();
            $this->session->set_flashdata('simpan', 'berhasil simpan');
        } else {
            $this->session->set_flashdata('gglsimpan', 'gagal simpan');
        }

        redirect('core/setup/keuntungan');
    }

    public function updatekeuntungan()
    {
        $model = $this->Setup_model;
        $validation = $this->form_validation;

        if ($validation) {
            $model->updatekeuntungan();
            $this->session->set_flashdata('ubah', 'berhasil ubah');
        } else {
            $this->session->set_flashdata('gglubah', 'gagal ubah');
        }

        redirect('core/setup/keuntungan');
    }

    public function deletekeuntungan($id)
    {
        if (!isset($id)) show_404();

        if ($this->Setup_model->deletekeuntungan($id)) {
            $this->session->set_flashdata('terhapus', 'success');
            redirect('core/setup/keuntungan');
        }
    }

    public function testimoni()
    {
        $data['val'] = $this->Setup_model->testimoni();
        $this->load->view('bo/frontpage/testimoni', $data);
    }

    public function inserttestimoni()
    {
        $model = $this->Setup_model;
        $validation = $this->form_validation;

        if ($validation) {
            $model->savetestimoni();
            $this->session->set_flashdata('simpan', 'berhasil simpan');
        } else {
            $this->session->set_flashdata('gglsimpan', 'gagal simpan');
        }

        redirect('core/setup/testimoni');
    }

    public function updatetestimoni()
    {
        $model = $this->Setup_model;
        $validation = $this->form_validation;

        if ($validation) {
            $model->updatetestimoni();
            $this->session->set_flashdata('ubah', 'berhasil ubah');
        } else {
            $this->session->set_flashdata('gglubah', 'gagal ubah');
        }

        redirect('core/setup/testimoni');
    }

    public function deletetestimoni($id)
    {
        if (!isset($id)) show_404();

        if ($this->Setup_model->deletetestimoni($id)) {
            $this->session->set_flashdata('terhapus', 'success');
            redirect('core/setup/testimoni');
        }
    }

    public function change_testimoni($id)
    {
        if (!isset($id)) show_404();

        if ($this->Setup_model->change_testimoni($id)) {
            $this->session->set_flashdata('ubah', 'success');
            redirect('core/setup/testimoni');
        }
    }
}
