<?php
function _pr($id)
{
    echo '<pre>';
    var_dump($id);
    echo '</pre>';
}

function _prx($id)
{
    echo '<pre>';
    var_dump($id);
    echo '</pre>';
    exit;
}

function date_indo($date)
{
    $dates = date('d-m-Y', strtotime($date));
    $exp = explode('-', $dates);
    $month = $exp[1];
    switch ($month) {
        case '01':
            $bulan = 'Januari';
            break;
        case '02':
            $bulan = 'Februari';
            break;
        case '03':
            $bulan = 'Maret';
            break;
        case '04':
            $bulan = 'April';
            break;
        case '05':
            $bulan = 'Mei';
            break;
        case '06':
            $bulan = 'Juni';
            break;
        case '07':
            $bulan = 'Juli';
            break;
        case '08':
            $bulan = 'Agustus';
            break;
        case '09':
            $bulan = 'September';
            break;
        case '10':
            $bulan = 'Oktober';
            break;
        case '11':
            $bulan = 'November';
            break;
        case '12':
            $bulan = 'Desember';
            break;
    }

    $tgl = $exp[0] . ' ' . $bulan . ' ' . $exp[2];
    return $tgl;
}

function rupiah($param)
{
    $hasil_rupiah = "Rp. " . number_format($param, 2, ',', '.');
    return $hasil_rupiah;
}

// Start Use Encrypt Decrypt ID

function skey()
{
    return "supp0rtby_ps1_KkN_U_M_K";
}
function safe_b64encode($string)
{
    $data = base64_encode($string);
    $data = str_replace(array('+', '/', '='), array('-', '_', ''), $data);
    return $data;
}

function safe_b64decode($string)
{
    $data = str_replace(array('-', '_'), array('+', '/'), $string);
    $mod4 = strlen($data) % 4;
    if ($mod4) {
        $data .= substr('====', $mod4);
    }
    return base64_decode($data);
}

function encryption($value)
{
    if (!$value) {
        return false;
    }
    $text = $value;
    $crypttext =  skey() . $text;
    return trim(safe_b64encode($crypttext));
}

function decryption($value)
{
    if (!$value) {
        return false;
    }
    $crypttext = safe_b64decode($value);
    $decrypttext = skey() . $crypttext;
    $res = explode(skey(), $decrypttext);
    $result = $res[2];
    return trim($result);
}
// End Use Encrypt Decrypt ID

function tagline()
{
    $ci = &get_instance();
    $ci->load->database();
    // $ci->load->library('session');

    // $idpeng = $ci->session->userdata('idpengguna');

    $sql = "SELECT * FROM tagline_home WHERE id = '1'";
    $query = $ci->db->query($sql);
    $row = $query->row();
    return $row;
}

function contact()
{
    $ci = &get_instance();
    $ci->load->database();
    // $ci->load->library('session');

    // $idpeng = $ci->session->userdata('idpengguna');

    $sql = "SELECT * FROM contact WHERE `status` = '1'";
    $query = $ci->db->query($sql);
    $row = $query->row();
    return $row;
}

function product_new()
{
    $ci = &get_instance();
    $ci->load->database();
    // $ci->load->library('session');

    // $idpeng = $ci->session->userdata('idpengguna');

    $sql = "SELECT * FROM product WHERE `status` = '1' ORDER BY id DESC LIMIT 3";
    $query = $ci->db->query($sql);
    $row = $query->result();
    return $row;
}

function populer()
{

    $ci = &get_instance();
    $ci->load->database();

    $sql = "SELECT b.*, COUNT(a.`jumlah`) AS co FROM cart a LEFT JOIN product b ON a.`idproduct`= b.`id` GROUP BY a.`idproduct` ORDER BY co DESC LIMIT 3";
    $query = $ci->db->query($sql);
    $row = $query->result();
    return $row;
}

function testimonial()
{
    $ci = &get_instance();
    $ci->load->database();

    $sql = "SELECT * FROM testimoni WHERE `status` = '1' ORDER BY id DESC LIMIT 3";
    $query = $ci->db->query($sql);
    $row = $query->result();
    return $row;
}

function cartcount()
{
    $ci = &get_instance();
    $ci->load->database();

    $ci->load->library('session');

    $idcus = $ci->session->userdata('customer')['idcustomer'];
    $query = $ci->db->query("SELECT a.*, b.nama, b.thumbnail, b.harga, (b.harga * a.jumlah ) AS jumlahharga FROM cart a LEFT JOIN product b ON a.idproduct=b.id WHERE a.`idcustomer` = '$idcus' AND a.`status` = '0' ");
    $row = $query->num_rows();
    return $row;
}

function imagehero()
{
    $ci = &get_instance();
    $ci->load->database();

    $query = $ci->db->query("SELECT * FROM slider_image WHERE `status` = '1' ORDER BY id DESC LIMIT 1 ");
    $row = $query->row();
    return $row;
}

function cartnonclear()
{
    $ci = &get_instance();
    $ci->load->database();

    $query = $ci->db->query("SELECT * FROM cart WHERE `status` = '0' ");
    $row = $query->num_rows();
    return $row;
}

/**
 * Normalisasi nomor telepon ke format WhatsApp (62xxxx)
 */
function wa_number($nomor)
{
    $nomor = preg_replace('/[^0-9]/', '', $nomor);
    if ($nomor == '') {
        return '';
    }

    if (substr($nomor, 0, 1) == '0') {
        $nomor = '62' . substr($nomor, 1);
    } elseif (substr($nomor, 0, 2) != '62') {
        $nomor = '62' . $nomor;
    }

    return $nomor;
}

function sosmed()
{
    $ci = &get_instance();
    $ci->load->database();

    $query = $ci->db->query("SELECT * FROM sosmed WHERE `status` = '1' ");
    $row = $query->result();
    return $row;
}

?>