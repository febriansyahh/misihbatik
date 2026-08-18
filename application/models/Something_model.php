<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Something_model extends CI_Model
{
    public function contact()
    {
        return $this->db->query("SELECT * FROM contact WHERE `status` = '1' ")->row();
    }

    public function tagline()
    {
        return $this->db->query("SELECT * FROM tagline_home WHERE id = '1' ")->row();
    }

    public function imageslider()
    {
        return $this->db->query("SELECT * FROM slider_image WHERE `status` = '1' ORDER BY id ASC ")->result();
    }

    public function berita()
    {
        return $this->db->query("SELECT * FROM berita WHERE `status` = '1' ")->result();
    }

    public function product()
    {
        return $this->db->query("SELECT * FROM product WHERE `status` = '1' ORDER BY id ASC LIMIT 5 ")->result();
    }

    public function about()
    {
        return $this->db->query("SELECT * FROM tentang WHERE `id` = '1' ")->row();
    }

    public function beritaterbaru()
    {
        return $this->db->query("SELECT * FROM berita WHERE `status` = '1' ORDER BY id DESC LIMIT 1 ")->row();
    }

    public function testimoni()
    {
        return $this->db->query("SELECT * FROM testimoni WHERE `status` = '1' ORDER BY id DESC LIMIT 4 ")->result();
    }

    public function keuntungan()
    {
        return $this->db->query("SELECT * FROM keuntungan WHERE `status` = '1' ORDER BY id DESC LIMIT 4 ")->result();
    }

    public function allproduct()
    {
        return $this->db->query("SELECT * FROM product WHERE `status` = '1' ")->result();
    }
    
    public function detailshop($id)
    {
        $ids = decryption($id);
        return $this->db->query("SELECT * FROM product WHERE `id` = '$ids' ")->row();
    }

    public function foto($id)
    {
        $ids = decryption($id);
        return $this->db->query("SELECT * FROM foto_product WHERE `idproduct` = '$ids' ")->result();
    }

    public function checkout()
    {
        $post = $this->input->post();
        if(is_null($this->session->userdata('customer')) || $this->session->userdata('customer')['nohp'] == null)
        {
            $nohp = $post['nowa'];
            $oncheck = $this->db->query("SELECT * FROM customer WHERE nohp = '$nohp' ");
            
            if($oncheck->num_rows() == 0)
            {
                $data = array(
                    'nama' => $post['nama'],
                    'alamat' => $post['alamat'],
                    'nohp' => $post['nowa'],
                    'email' => $post['email'],
                    'create_at' => date('Y-m-d H:i:s'),
                );

                $this->db->insert('customer', $data);
                $insert_id = $this->db->insert_id();
                $session = $data;
                $session['idcustomer'] = $insert_id; 
                $this->session->set_userdata('customer', $session);
            }else{
                $session = $oncheck->row_array();
                $insert_id = $session['idcustomer'];
                $this->session->set_userdata('customer', $session);
            }
        }else{
            $sess = $this->session->userdata('customer');
            $insert_id = $sess['idcustomer'];
        }
   
        $this->db->trans_start();
        
        
        $arr = array(
            'idproduct' => decryption($post['idproduct']),
            'idcustomer' => $insert_id,
            'jumlah' => $post['jumlah'],
            'keterangan' => $post['keterangan'],
            'create_at' => date('Y-m-d H:i:s'),
        );
        $this->db->insert('cart', $arr);
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }
    

    function cartcustomer()
    {
        $idcus = $this->session->userdata('customer')['idcustomer'];
        return $this->db->query("SELECT a.*, b.nama, b.thumbnail, b.harga, (b.harga * a.jumlah ) AS jumlahharga FROM cart a LEFT JOIN product b ON a.idproduct=b.id WHERE a.`idcustomer` = '$idcus' AND a.status = '0' ")->result();
    }

    function updatecart()
    {
        $post = $this->input->post();
        $sess = $this->session->userdata('customer');
        $idcust = $sess['idcustomer'];
        $product = $post['idprod'];
        $updarr = array();
        foreach ($post['idcart'] as $key => $value) {
            $updarr[] = array(
                'idcart' => decryption($value),
                'idproduct' => decryption($product[$key]),
                'jumlah' => $post['jumlah'][$key],
            );
        }
        return $this->db->update_batch('cart', $updarr, 'idcart'); 

    }

    function deletecart($id)
    {
        $ids = decryption($id);
        return $this->db->delete('cart', array("idcart" => $ids));
    }

    public function statistik()
    {
        $produk = $this->db->query("SELECT * FROM product WHERE `status` = '1'")->num_rows();
        $co = $this->db->query("SELECT * FROM cart")->num_rows();
        $cus = $this->db->query("SELECT * FROM customer")->num_rows();

        $arr = [
            'produk' => $produk,
            'co' => $co,
            'cus' => $cus,
        ];
        return $arr;
    }

}
