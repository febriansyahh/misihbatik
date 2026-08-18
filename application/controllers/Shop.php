<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Shop extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Something_model");
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data = [
            'val' => $this->Something_model->allproduct(),
        ];
        
        $this->load->view('front/shop', $data);
    }

    public function detail($id)
    {
        $data = [
            'detail' => $this->Something_model->detailshop($id),
            'foto' => $this->Something_model->foto($id),
        ];
        
        $this->load->view('front/detailshop', $data);
    }

    public function checkout()
    {
        $model = $this->Something_model;
        $validation = $this->form_validation;

        $id = $_POST['idproduct'];
        if ($validation) {
            $model->checkout();
            $this->session->set_flashdata('flash', 'Ditambahkan');
        } else {
            $this->session->set_flashdata('flash', 'gagal');
        }

        redirect('shop/detail/' . $id);
    }

    public function cart()
    {
        if($this->session->userdata('customer') != null)
        {
            $val = $this->Something_model->cartcustomer();
        }else{
            $val = [];
        }

        $data = [
            'val' => $val,
        ];

        $this->load->view('front/cart', $data);
    }

    function updatecart()
    {
        $model = $this->Something_model;
        $validation = $this->form_validation;

        if ($validation) {
            $model->updatecart();
            $this->session->set_flashdata('flash', 'update');
        } else {
            $this->session->set_flashdata('flash', 'updategagal');
        }

        redirect('shop/cart');
    }

    function deletecart($id)
    {
        if (!isset($id)) show_404();

        if ($this->Something_model->deletecart($id)) {
            $this->session->set_flashdata('flash', 'berhasil');
        }else{
            $this->session->set_flashdata('flash', 'hapusgagal');
        }
        redirect('shop/cart');
    }

    /**
     * Proses order langsung di website (bukan via WhatsApp)
     */
    public function order()
    {
        $this->load->model('Order_model');

        $idorder = $this->Order_model->create();
        if (!$idorder) {
            $this->session->set_flashdata('flash', 'ordergagal');
            redirect('shop/cart');
        }

        redirect('shop/ordersukses/' . encryption($idorder));
    }

    /**
     * Halaman invoice / konfirmasi pesanan
     */
    public function ordersukses($id = null)
    {
        if (!isset($id)) show_404();

        $this->load->model('Order_model');

        $order = $this->Order_model->detail($id);
        if (!$order) show_404();

        $data = [
            'order' => $order,
            'item' => $this->Order_model->detailbyid($order->idorder),
        ];

        $this->load->view('front/ordersukses', $data);
    }

    /**
     * Halaman invoice siap cetak (sisi customer)
     */
    public function invoice($id = null)
    {
        if (!isset($id)) show_404();

        $this->load->model('Order_model');

        $order = $this->Order_model->detail($id);
        if (!$order) show_404();

        $data = [
            'order' => $order,
            'item' => $this->Order_model->detailbyid($order->idorder),
            'status' => $this->Order_model->status_list(),
            'back' => site_url('shop/ordersukses/' . $id),
        ];

        $this->load->view('front/invoice', $data);
    }

    function hubungi()
    {
        // _prx("SEDANG PROSES APLIKASI SERVICES");
        $session = $this->session->userdata('customer');
        $nocustomer = $session['nohp'];
        $filnocus = str_replace('+', '', $nocustomer); // whatsApp customer
        if(substr($filnocus, 0, 1) == 0)
        {
            $whatsappcust = preg_replace('/^0/', '62', $filnocus);
        }elseif(substr($filnocus, 0, 2) == '62'){
            $whatsappcust = preg_replace('/^0/', '62', $filnocus);
        }

        $me_whatsapp = contact()->whatsapp;
        // _prx($me_whatsapp);
        $filmewhats = str_replace('+', '', $me_whatsapp); // whatsApp umkm

        $cart = $this->Something_model->cartcustomer();
        $barang = '';
        $line_break = count($cart) > 1 ? '%0A%0A' : '%0A';
        foreach ($cart as $key => $value) {
            // _pr($value);
            $barang .= '*Produk : '.$value->nama. '*%0A Jumlah : ' . $value->jumlah . '%0A Total : ' . rupiah($value->jumlahharga) .$line_break;
        }
        $barang_exec = str_replace(' ', '%20', $barang);
       
        $narasicus = 'Terimakasih telah melakukan checkout pada keranjang belanja pada website kami. Pastikan barang yang telah dipilih dibawah ini sudah sesuai : %0A'.
                        $barang_exec . 'Mohon tunggu beberapa waktu untuk kami melakukan kontak dengan anda';
                        
        $identitas_cus = '*NAMA : ' . $session['nama'] . '*%0A*WHATSAPP : ' . $nocustomer . '*%0A%0A Dengan rincian barang dibawah ini :%0A';

        $narasiumkm = 'Halo Admin Misih Batik, pesanan masuk dengan rincian : %0A'. $identitas_cus .
                        $barang_exec;
        $url = 'https://api.whatsapp.com/send?phone=' . $filmewhats . '&text=' . $narasiumkm;
        redirect($url);

    }
}
