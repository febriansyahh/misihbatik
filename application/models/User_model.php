<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{
    private $_table = "user";

    public function index()
    {
        return $this->db->get($this->_table)->result();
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

    public function update()
    {
        $post = $this->input->post();

        $id = decryption($post['id']);
        $nama = $post['nama'];
        $username = $post['username'];
        $status = $post['status'];

        if ($post['password'] != '') {
            $pass = md5($post['password']);
            $password = hash('sha256', $pass);

            $upd = $this->db->query("UPDATE `user` SET `nama` = '$nama', `username` = '$username', `password` = '$password', `status` = '$status' WHERE `id` = '$id' ");
        } else {
            $upd = $this->db->query("UPDATE `user` SET `nama` = '$nama', `username` = '$username', `status` = '$status' WHERE `id` = '$id' ");
        }

        return $upd;
    }

    function delete($id)
    {
        $ids = decryption($id);
        return $this->db->delete($this->_table, array("id" => $ids));
    }
}
