<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login_model extends CI_Model
{
    public function login($usr, $pw)
    {
        $pass = md5($pw);
        $password = hash('sha256', $pass);

        $query = $this->db->query("SELECT * FROM user WHERE `username` ='$usr' AND `password` = '$password' AND `status` ='1'");
        if ($query->num_rows() == 1) {
            return $query->row();
        } else {
            return false;
        }
    }
}
