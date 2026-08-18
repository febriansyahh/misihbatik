<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Order extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model("Order_model");
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['val'] = $this->Order_model->index();
        $data['status'] = $this->Order_model->status_list();
        $this->load->view('bo/order/index', $data);
    }

    public function detail($id = null)
    {
        if (!isset($id)) show_404();

        $order = $this->Order_model->detail($id);
        if (!$order) show_404();

        $data = [
            'val' => $order,
            'item' => $this->Order_model->detailbyid($order->idorder),
            'status' => $this->Order_model->status_list(),
        ];

        $this->load->view('bo/order/detail', $data);
    }

    /**
     * Halaman invoice siap cetak (sisi admin).
     * Guard login ditulis manual karena view invoice sengaja tidak memuat
     * template/header.php yang biasanya menangani proteksi back office.
     */
    public function invoice($id = null)
    {
        if ($this->session->userdata('iduser') == NULL) redirect('login');

        if (!isset($id)) show_404();

        $order = $this->Order_model->detail($id);
        if (!$order) show_404();

        $data = [
            'order' => $order,
            'item' => $this->Order_model->detailbyid($order->idorder),
            'status' => $this->Order_model->status_list(),
            'back' => site_url('core/order/detail/' . $id),
        ];

        $this->load->view('front/invoice', $data);
    }

    public function updatestatus()
    {
        $id = $this->input->post('id');
        $status = $this->input->post('status');

        if (!$id) show_404();

        if ($this->Order_model->updatestatus($id, $status)) {
            $this->session->set_flashdata('update', 'berhasil');
        } else {
            $this->session->set_flashdata('gglupdate', 'berhasil');
        }

        redirect('core/order/detail/' . $id);
    }

    public function delete($id = null)
    {
        if (!isset($id)) show_404();

        if ($this->Order_model->delete($id)) {
            $this->session->set_flashdata('delete', 'berhasil');
        } else {
            $this->session->set_flashdata('ggldelete', 'berhasil');
        }

        redirect('core/order');
    }
}
