<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bji_model extends CI_Model
{
    public function sheet()
    {
        return $this->db->get('sheet1')->result();
    }

    public function fifi($id)
    {
        return $this->db->query("SELECT * FROM fifi WHERE internal_reff = '$id' ")->row();
    }

    public function data_fifi()
    {
        return $this->db->get('fifi_exist')->result();
    }

    public function data_so()
    {
        return $this->db->get('data_so')->result();
    }

    public function data_sobyid($id)
    {
        return $this->db->query("SELECT * FROM data_so WHERE nama LIKE '%$id%' ")->row();
    }

    public function getberita()
    {
        return $this->db->query("SELECT * FROM berita WHERE `status` = '1' ORDER BY id DESC")->result();
    }
    
    public function getberitabyid($id)
    {
        $ids = decryption($id);
        return $this->db->query("SELECT * FROM berita WHERE `id` = '$ids'")->row();
    }

    public function save()
    {
        $post = $this->input->post();

        $store = array(
            'judul' => $post['judul'],
            'keterangan' => $post['keterangan'],
            'isi_berita' => $post['isiberita'],
            'gambar' => $this->_uploadGambar('Berita', $post['judul']),
            'status' => 1,
            'created_at' => date("Y-m-d"),
        );

        return $this->db->insert($this->_table, $store);
    }

    function beritabyid($id)
    {
        $ids = decryption($id);
        return $this->db->query("SELECT * FROM `berita` WHERE `id` = $ids ")->row();
    }

    private function _uploadGambar($a, $b)
    {
        $cl = str_replace(' ', '', $a);
        $date = date('dmY');
        $c = md5($b . '_' . $cl . '_' . $date);

        $config['upload_path']          = './upload/berita/';
        $config['allowed_types']        = 'jpg|png|jpeg';
        $config['file_name']            = $c;
        $config['overwrite']            = true;
        $config['max_size']             = 2048;

        $this->load->library('upload', $config);
        $this->upload->initialize($config);
        // Penambahan validasi size file

        if ($this->upload->do_upload('gambar')) {
            return $this->upload->data("file_name");
        }
    }

    public function update()
    {
        $post = $this->input->post();
        $id = $post['id'];

        $ids = decryption($id);
        $data = array(
            'judul' => $post['judul'],
            'keterangan' => $post['keterangan'],
            'isi_berita' => $post['isiberita'],
            'status' => $post['status'],
            'created_at' => date("Y-m-d"),
        );

        $foto = $_FILES['gambar']['name'];
        if ($foto != '') {
            $check = $this->db->query("SELECT * FROM `berita` WHERE `id` = $ids")->row();

            $folder = './upload/berita/';
            if (file_exists($folder . $check->image)) {
                unlink($folder . $check->image);
            }

            $data['gambar'] = $this->_uploadGambar('Berita', $post['judul']);
        }

        $this->db->where('id', $ids);
        return $this->db->update($this->_table, $data);
    }

    function delete($id)
    {
        $ids = decryption($id);
        $check = $this->db->query("SELECT * FROM `berita` WHERE `id` = $ids")->row();
        $folder = './upload/berita/';

        if (file_exists($folder . $check->thumbnail)) {
            unlink($folder . $check->thumbnail);
        }

        return $this->db->delete('berita', array("id" => $ids));
    }
}
?>