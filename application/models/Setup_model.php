<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Setup_model extends CI_Model
{
    public function contact()
    {
        return $this->db->query("SELECT * FROM contact WHERE id = '1'")->row();
    }

    public function sosmed()
    {
        return $this->db->query("SELECT * FROM sosmed")->result();
    }

    public function tagline()
    {
        return $this->db->query("SELECT * FROM tagline_home WHERE id = '1'")->row();
    }

    public function tentang()
    {
        return $this->db->query("SELECT * FROM tentang WHERE id = '1'")->row();
    }

    public function updatecontact()
    {
        $post = $this->input->post();

        $id = decryption($post['id']);
        $alamat = $post['alamat'];
        $email = $post['email'];
        $telepon = $post['telepon'];
        $wa = $post['whatsapp'];
        $maps = $post['maps'];

        return $this->db->query("UPDATE `contact` SET `alamat` = '$alamat',  `email` = '$email', `telepon` = '$telepon', `whatsapp` = '$wa', `maps` = '$maps' WHERE `id` = '$id' ");
    }

    public function updatetagline()
    {
        $post = $this->input->post();

        $id = decryption($post['id']);
        $tagline = $post['tagline'];
        $header = $post['header'];
        $caption = $post['caption'];
        $color = $post['favcolor'];

        return $this->db->query("UPDATE `tagline_home` SET `header` = '$header', `tagline` = '$tagline',  `caption` = '$caption', `color` = '$color' WHERE `id` = '$id' ");
    }
    
    public function savesosmed()
    {
        $post = $this->input->post();

        $this->sosmed  = $post['sosmed'];
        $this->link  = $post['link'];
        $this->status  = '1';

        $proses = $this->db->insert('sosmed', $this);
        return $proses == true ? true : false;
    }

    public function updatesosmed()
    {
        $post = $this->input->post();

        $id = decryption($post['id']);
        $sosmed = $post['sosmed'];
        $link = $post['link'];
        $status = $post['status'];

        return $this->db->query("UPDATE `sosmed` SET `sosmed` = '$sosmed', `link` = '$link',  `status` = '$status' WHERE `id` = '$id' ");
    }

    public function deletesosmed($id)
    {
        if (!isset($id)) show_404();

        if ($this->db->delete('sosmed', array("id" => $id))) {
            return true;
        } else {
            return false;
        }
    }

    public function updateabout()
    {
        $post = $this->input->post();

        $id = decryption($post['id']);
        $keterangan = $post['keterangan'];

        return $this->db->query("UPDATE `tentang` SET `keterangan` = '$keterangan' WHERE `id` = '$id' ");
    }

    public function slider()
    {
        return $this->db->query("SELECT * FROM slider_image ORDER BY id DESC")->result();
    }

    public function saveslider()
    {
        $post = $this->input->post();

        $this->keterangan  = $post['keterangan'];
        $this->image  = $this->_uploadSlider($post['keterangan']);
        $this->status  = '1';

        $proses = $this->db->insert('slider_image', $this);
        return $proses == true ? true : false;
    }

    private function _uploadSlider($a)
    {
        $t = $_FILES['gambar'];
        $cl = str_replace(' ', '', $a);
        $date = date('dmY');
        $c = md5('Slider_' . $cl . '_' . $date);

        // _prx($t);

        $config['upload_path']          = './upload/slider/';
        $config['allowed_types']        = 'jpg|png|jpeg';
        $config['file_name']            = $c;
        $config['overwrite']            = true;
        $config['max_size']             = 7168;

        $this->load->library('upload', $config);
        $this->upload->initialize($config);
        // Penambahan validasi size file

        if ($this->upload->do_upload('gambar')) {
            return $this->upload->data("file_name");
        }
    }

    public function updateslider()
    {
        $post = $this->input->post();

        $id = decryption($post['id']);

        $keterangan = $post['keterangan'];
        $status = $post['status'];

        $foto = $_FILES['gambar']['name'];
        if ($foto != '') {
            $check = $this->db->query("SELECT * FROM `slider_image` WHERE `id` = $id")->row();

            $folder = './upload/slider/';
            if (file_exists($folder . $check->image)) {
                unlink($folder . $check->image);
            }

            $gambar = $this->_uploadSlider($keterangan);
            $upd = $this->db->query("UPDATE `slider_image` SET `keterangan` = '$keterangan', `image` = '$gambar', `status` = '$status' WHERE `id` = '$id' ");
        } else {
            $upd = $this->db->query("UPDATE `slider_image` SET `keterangan` = '$keterangan', `status` = '$status' WHERE `id` = '$id' ");
        }


        return $upd;
    }

    function deleteslider($id)
    {
        $ids = decryption($id);
        $check = $this->db->query("SELECT * FROM `slider_image` WHERE `id` = $ids")->row();
        $folder = './upload/slider/';

        if (file_exists($folder . $check->image)) {
            unlink($folder . $check->image);
        }

        return $this->db->delete('slider_image', array("id" => $ids));
    }

    private function _uploadTestimoni($a)
    {
        $t = $_FILES['gambar'];
        $cl = str_replace(' ', '', $a);
        $date = date('dmY');
        $c = md5('Testimoni_' . $cl . '_' . $date);

        $config['upload_path']          = './upload/testimoni/';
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

    private function _uploadkeuntungan($a)
    {
        $t = $_FILES['gambar'];
        $cl = str_replace(' ', '', $a);
        $date = date('dmY');
        $c = md5('Keuntungan_' . $cl . '_' . $date);

        $config['upload_path']          = './upload/keuntungan/';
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

    public function testimoni()
    {
        return $this->db->query("SELECT * FROM testimoni ORDER BY id DESC")->result();
    }

    public function savetestimoni()
    {
        $post = $this->input->post();

        $this->nama  = $post['nama'];
        $this->keterangan  = $post['keterangan'];
        $this->image  = $this->_uploadTestimoni($post['nama']);
        $this->status  = '1';

        return $this->db->insert('testimoni', $this);
    }

    public function updatetestimoni()
    {
        $post = $this->input->post();

        $id = decryption($post['id']);

        $keterangan = $post['keterangan'];
        $status = $post['status'];
        $nama = $post['nama'];

        $foto = $_FILES['gambar']['name'];
        if ($foto != '') {
            $check = $this->db->query("SELECT * FROM `testimoni` WHERE `id` = $id")->row();

            $folder = './upload/testimoni/';
            if (file_exists($folder . $check->image)) {
                unlink($folder . $check->image);
            }

            $gambar = $this->_uploadTestimoni($nama);
            $upd = $this->db->query("UPDATE `testimoni` SET `nama` = '$nama', `keterangan` = '$keterangan', `image` = '$gambar', `status` = '$status' WHERE `id` = '$id' ");
        } else {
            $upd = $this->db->query("UPDATE `testimoni` SET `nama` = '$nama', `keterangan` = '$keterangan', `status` = '$status' WHERE `id` = '$id' ");
        }

        return $upd;
    }

    function deletetestimoni($id)
    {
        $ids = decryption($id);
        $check = $this->db->query("SELECT * FROM `testimoni` WHERE `id` = $ids")->row();
        $folder = './upload/testimoni/';

        if (file_exists($folder . $check->image)) {
            unlink($folder . $check->image);
        }

        return $this->db->delete('testimoni', array("id" => $ids));
    }

    function change_testimoni($id)
    {
        $upd = $this->db->query("UPDATE `tagline_home` SET `testimoni` = '$id' WHERE `id` = '1' ");
        
        return $upd;
    }

    public function keuntungan()
    {
        return $this->db->query("SELECT * FROM keuntungan ORDER BY id DESC")->result();
    }

    public function savekeuntungan()
    {
        $post = $this->input->post();

        $this->keterangan  = $post['keterangan'];
        $this->gambar  = $this->_uploadkeuntungan($post['keterangan']);
        $this->status  = '1';

        return $this->db->insert('keuntungan', $this);
    }

    public function updatekeuntungan()
    {
        $post = $this->input->post();

        $id = decryption($post['id']);

        $keterangan = $post['keterangan'];
        $status = $post['status'];
        $nama = $post['nama'];

        $foto = $_FILES['gambar']['name'];
        if ($foto != '') {
            $check = $this->db->query("SELECT * FROM `keuntungan` WHERE `id` = $id")->row();

            $folder = './upload/keuntungan/';
            if (file_exists($folder . $check->gambar)) {
                unlink($folder . $check->gambar);
            }

            $gambar = $this->_uploadkeuntungan($nama);
            $upd = $this->db->query("UPDATE `keuntungan` SET `keterangan` = '$keterangan', `gambar` = '$gambar', `status` = '$status' WHERE `id` = '$id' ");
        } else {
            $upd = $this->db->query("UPDATE `keuntungan` SET `keterangan` = '$keterangan', `status` = '$status' WHERE `id` = '$id' ");
        }

        return $upd;
    }

    function deletekeuntungan($id)
    {
        $ids = decryption($id);
        $check = $this->db->query("SELECT * FROM `keuntungan` WHERE `id` = $ids")->row();
        $folder = './upload/keuntungan/';

        if (file_exists($folder . $check->gambar)) {
            unlink($folder . $check->gambar);
        }

        return $this->db->delete('keuntungan', array("id" => $ids));
    }

    
}
