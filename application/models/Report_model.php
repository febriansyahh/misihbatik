<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Report_model extends CI_Model
{
    private $_table = "cart";

    public function index()
    {
        $sql = $this->db->query("SELECT a.*, b.nama, b.thumbnail, b.harga, (b.harga * a.jumlah ) AS jumlahharga, c.nama as customer FROM cart a LEFT JOIN product b ON a.idproduct=b.id LEFT JOIN customer c ON a.idcustomer=c.idcustomer ORDER BY a.idcart DESC")->result();
        return $sql;
    }
    public function indexchoice()
    {
        $post = $this->input->post();
        $idprod = $post['idprod'] != 0 ? " AND b.id = '" . decryption($post['idprod']) . "' " : "";
        $tgla = $post['tglawal'];
        $tglb = $post['tglakhir'];
        $sql = $this->db->query("SELECT a.*, b.nama, b.thumbnail, b.harga, (b.harga * a.jumlah ) AS jumlahharga, c.nama as customer FROM cart a LEFT JOIN product b ON a.idproduct=b.id LEFT JOIN customer c ON a.idcustomer=c.idcustomer 
                                WHERE DATE(a.create_at) BETWEEN '$tgla' AND '$tglb' $idprod
                                ORDER BY a.idcart DESC")->result();
        return $sql;
    }

    public function product()
    {
        return $this->db->get('product')->result();
    }

    public function checkout()
    {
        // $sql = $this->db->query("SELECT b.`id`, b.`nama`, SUM(a.`jumlah`) as jumlahCo FROM cart a LEFT JOIN `product` b ON a.`idproduct`= b.`id` GROUP BY a.`idproduct` ORDER BY jumlahCo DESC")->result();
        $sql = $this->db->query("SELECT b.`id`, b.`nama`, SUM(a.`jumlah`) as jumlahCo,DATE(a.create_at) as tanggal FROM cart a LEFT JOIN `product` b ON a.`idproduct`= b.`id` WHERE a.status =1 GROUP BY a.`idproduct` ORDER BY a.idproduct DESC")->result();
        return $sql;
    }

    public function checkoutchoice()
    {
        $post = $this->input->post();
        $idprod = $post['idprod'] != 0 ? " AND b.id = '" . decryption($post['idprod']) . "' " : "";
        $bulan = $post['bulan'];
        $tahun = $post['tahun'];

        // _prx("SELECT b.`id`, b.`nama`, SUM(a.`jumlah`) AS jumlahCo, a.create_at FROM cart a LEFT JOIN `product` b ON a.`idproduct`= b.`id` WHERE MONTH(a.`create_at`) = '$bulan' AND YEAR(a.`create_at`) = '$tahun' $idprod GROUP BY a.`idproduct`");
        
        // $sql = $this->db->query("SELECT b.`id`, b.`nama`, SUM(a.`jumlah`) AS jumlahCo FROM cart a LEFT JOIN `product` b ON a.`idproduct`= b.`id` WHERE MONTH(a.`create_at`) = '$bulan' AND YEAR(a.`create_at`) = '$tahun' $idprod GROUP BY a.`idproduct` ORDER BY jumlahCo DESC")->result();
        $sql = $this->db->query("SELECT b.`id`, b.`nama`, SUM(a.`jumlah`) AS jumlahCo, DATE(a.create_at) as tanggal FROM cart a LEFT JOIN `product` b ON a.`idproduct`= b.`id` WHERE a.status =1  AND MONTH(a.`create_at`) = '$bulan' AND YEAR(a.`create_at`) = '$tahun' $idprod GROUP BY a.`idproduct` ")->result();
        return $sql;
    }

    public function penjualan()
    {
        $sql = $this->db->query("SELECT a.*,
                                    (SELECT COUNT(*) FROM order_detail b WHERE b.idorder = a.idorder) AS jmlitem,
                                    (SELECT COALESCE(SUM(b.jumlah),0) FROM order_detail b WHERE b.idorder = a.idorder) AS jmlqty
                                FROM orders a ORDER BY a.idorder DESC")->result();
        return $sql;
    }

    public function penjualanchoice()
    {
        $post = $this->input->post();
        $tgla = $post['tglawal'];
        $tglb = $post['tglakhir'];
        $sts = isset($post['status']) && $post['status'] !== '' ? " AND a.status = '" . (int) $post['status'] . "' " : "";

        $sql = $this->db->query("SELECT a.*,
                                    (SELECT COUNT(*) FROM order_detail b WHERE b.idorder = a.idorder) AS jmlitem,
                                    (SELECT COALESCE(SUM(b.jumlah),0) FROM order_detail b WHERE b.idorder = a.idorder) AS jmlqty
                                FROM orders a
                                WHERE DATE(a.create_at) BETWEEN '$tgla' AND '$tglb' $sts
                                ORDER BY a.idorder DESC")->result();
        return $sql;
    }
}
