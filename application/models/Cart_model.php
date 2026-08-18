<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cart_model extends CI_Model
{
    private $_table = "cart";

    public function index()
    {
        $sql = $this->db->query("SELECT a.*, b.nama, b.thumbnail, b.harga, (b.harga * a.jumlah ) AS jumlahharga, c.nama as customer FROM cart a LEFT JOIN product b ON a.idproduct=b.id LEFT JOIN customer c ON a.idcustomer=c.idcustomer ORDER BY a.idcart DESC")->result();
        return $sql;
    }

    public function save()
    {
        $post = $this->input->post();

        $pass = md5($post['password']);
        $password = hash('sha256', $pass);

        $this->nama  = $post['nama'];
        $this->username  = $post['username'];
        $this->password  = $password;
        $this->level  = '1';
        $this->status  = '1';
        $this->created_at = date('Y-m-d H:i:s');

        return $this->db->insert($this->_table, $this);
    }

    public function clear($id)
    {
        $ids = decryption($id);
        $upd = $this->db->query("UPDATE `cart` SET `status` = '1' WHERE `idcart` = '$ids' ");
        return $upd;
    }

    function delete($id)
    {
        $ids = decryption($id);
        return $this->db->delete($this->_table, array("id" => $ids));
    }
    
    function customer()
    {
        return $this->db->query("SELECT * FROM customer ORDER BY idcustomer DESC")->result();
    }

    function deletecustomer($id)
    {
        $ids = decryption($id);
        return $this->db->delete('customer', array("id" => $ids));
    }
}
