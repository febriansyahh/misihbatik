<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Product_model extends CI_Model
{
    private $_table = "product";

    public function index()
    {
        return $this->db->get($this->_table)->result();
    }

    public function save()
    {
        $post = $this->input->post();

        $store = array(
            'nama' => $post['nama'],
            'caption' => $post['caption'],
            'deskripsi' => $post['keterangan'],
            'harga' => $post['harga'],
            'thumbnail' => $this->_uploadGambar('Thumbnail', $post['nama']),
            'status' => 1,
        );

        return $this->db->insert($this->_table, $store);
    }

    private function _uploadGambar($a, $b)
    {
        $cl = str_replace(' ', '', $a);
        $date = date('dmY');
        $c = md5($b . '_' . $cl . '_' . $date);

        $config['upload_path']          = './upload/product/';
        $config['allowed_types']        = 'jpg|png|jpeg';
        $config['file_name']            = $c;
        $config['overwrite']            = true;
        $config['max_size']             = 5120;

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
            'nama' => $post['nama'],
            'caption' => $post['caption'],
            'deskripsi' => $post['keterangan'],
            'harga' => $post['harga'],
            'status' => $post['status'],
        );

        $foto = $_FILES['gambar']['name'];
        if ($foto != '') {
            $check = $this->db->query("SELECT * FROM `product` WHERE `id` = $ids")->row();

            $folder = './upload/product/';
            if (file_exists($folder . $check->image)) {
                unlink($folder . $check->image);
            }

            $data['thumbnail'] = $this->_uploadGambar('Thumbnail', $post['nama']);
        }

        $this->db->where('id', $ids);
        return $this->db->update($this->_table, $data);
    }

    function delete($id)
    {
        $ids = decryption($id);
        $check = $this->db->query("SELECT * FROM `product` WHERE `id` = $ids")->row();
        $folder = './upload/product/';

        if (file_exists($folder . $check->thumbnail)) {
            unlink($folder . $check->thumbnail);
        }

        return $this->db->delete('product', array("id" => $ids));
    }

    function editproduct($id)
    {
        $ids = decryption($id);
        return $this->db->query("SELECT * FROM `product` WHERE `id` = $ids")->row();
    }

    function detail($id)
    {
        $ids = decryption($id);
        return $this->db->query("SELECT * FROM `product` WHERE `id` = $ids")->row();
    }

    function fotoproduct($id)
    {
        $ids = decryption($id);
        return $this->db->query("SELECT * FROM foto_product WHERE idproduct = '$ids'")->result();
    }

    public function fotostore()
    {
        $post = $this->input->post();

        $ids = decryption($post['id']);
        $date = date('dmY');

        // retrieve the number of images uploaded;
        $number_of_files = sizeof($_FILES['foto']['tmp_name']);
        // considering that do_upload() accepts single files, we will have to do a small hack so that we can upload multiple files. For this we will have to keep the data of uploaded files in a variable, and redo the $_FILE.
        $files = $_FILES['foto'];
        $errors = array();

        // first make sure that there is no error in uploading the files
        for ($i = 0; $i < $number_of_files; $i++) {
            if ($_FILES['foto']['error'][$i] != 0) $errors[$i][] = 'Couldn\'t upload file ' . $_FILES['foto']['name'][$i];
        }
        if (sizeof($errors) == 0) {
            // now, taking into account that there can be more than one file, for each file we will have to do the upload
            // we first load the upload library
            $this->load->library('upload');
            // next we pass the upload path for the images
            $config['upload_path'] =  './upload/product/';
            // also, we make sure we allow only certain type of images
            $config['allowed_types'] = 'gif|jpg|png';
            for ($i = 0; $i < $number_of_files; $i++) {
                $c = 'FotoProduct' . $ids . '_' . $i . '_' . $date;
                $config['file_name']            = $c;
                $_FILES['foto']['name'] = $files['name'][$i];
                $_FILES['foto']['type'] = $files['type'][$i];
                $_FILES['foto']['tmp_name'] = $files['tmp_name'][$i];
                $_FILES['foto']['error'] = $files['error'][$i];
                $_FILES['foto']['size'] = $files['size'][$i];
                //now we initialize the upload library
                $this->upload->initialize($config);
                // we retrieve the number of files that were uploaded
                if ($this->upload->do_upload('foto')) {
                    $data['uploads'][$i] = $this->upload->data('file_name');
                } else {
                    $data['upload_errors'][$i] = $this->upload->display_errors();
                }
            }
        } else {
            print_r($errors);
        }

        $count = count($data['uploads']);

        for ($i = 0; $i < $count; $i++) {
            $query = $this->db->query("INSERT INTO `foto_product`(`idproduct`, `gambar`, `status`) VALUES
            (
                '" . $ids . "',
                '" . $data['uploads'][$i] . "',
                '1'
            )");
        }

        if ($query) {
            return true;
        } else {
            return false;
        }
    }

    private function _uploadFile($a)
    {
        $cl = str_replace(' ', '', $a);
        $date = date('dmY');
        $c = 'FotoProduct_' . $cl . '_' . $date;

        $config['upload_path']          = './upload/product/';
        $config['allowed_types']        = 'jpg|png|jpeg';
        $config['file_name']            = $c;
        $config['overwrite']            = true;
        $config['max_size']             = 5120;

        $this->load->library('upload', $config);
        $this->upload->initialize($config);
        // Penambahan validasi size file

        if ($this->upload->do_upload('gambar')) {
            return $this->upload->data("file_name");
        }
    }

    public function updatefoto()
    {
        $post = $this->input->post();

     
        $id = decryption($post['id']);
        $sts = $post['status'];

        $foto = $_FILES['gambar']['name'];
        if ($foto != '') {
            $check = $this->db->query("SELECT * FROM `foto_product` WHERE `id` = $id")->row();

            $folder = './upload/product/';
            if (file_exists($folder . $check->gambar)) {
                unlink($folder . $check->gambar);
            }

            $upd = $this->db->query("UPDATE `foto_product` SET `gambar` = '" . $this->_uploadFile($post['idprod']) . "', `status` = '$sts' WHERE `id` = '$id' ");
        } else {
            $upd = $this->db->query("UPDATE `foto_product` SET `status` = '$sts' WHERE `id` = '$id' ");
        }

        return $upd;
    }

    function deletefoto($id)
    {
        $ids = decryption($id);
        $check = $this->db->query("SELECT * FROM `foto_product` WHERE `id` = $ids")->row();
        $folder = './upload/product/';

        if (file_exists($folder . $check->gambar)) {
            unlink($folder . $check->gambar);
        }

        return $this->db->delete($this->_tablef, array("id" => $ids));
    }
}
?>