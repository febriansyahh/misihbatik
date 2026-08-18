<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Responden_model extends CI_Model
{
    private $_table = "responden";

    public function index()
    {
        return $this->db->get($this->_table)->result();
    }

    public function save()
    {
        $post = $this->input->post();

        $this->nama  = $post['nama'];
        $this->no_wa  = $post['whatsapp'];
        $this->message  = $post['message'];
        $this->inserted_at = date('Y-m-d H:i:s');
        $this->status  = '0';

        return $this->db->insert($this->_table, $this);
    }

    public function updatests()
    {
        $post = $this->input->post();
        $status = $post['status'];
        $id = decryption($post['id']);
        return $this->db->query("UPDATE `responden` SET `status` = '$status' WHERE `id` = '$id' ");
    }

    function delete($id)
    {
        $ids = decryption($id);
       
        return $this->db->delete('responden', array("id" => $ids));
    }
}
