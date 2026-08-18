<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bji extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Bji_model");
    }

    public function index()
    {
        $sheet = $this->Bji_model->sheet();
        $fifi = $this->Bji_model->data_fifi();
        $so = $this->Bji_model->data_so();

        foreach ($fifi as $key => $value) {
            $id = $value->product;
            $sobyid = $this->Bji_model->data_sobyid($id);
            if($sobyid != null && ($sobyid->cost != 0 || $sobyid->cost != '' || $sobyid->cost == NULL))
            {
                _pr($value);
                _pr("INI SO");
                _pr($sobyid);
                if($value->cost != $sobyid->cost && $sobyid->cost != '')
                {
                    $idfifi = $value->id;
                    $proses = $this->db->query("UPDATE fifi_exist SET `upd_cost` = '$sobyid->cost' WHERE id='$idfifi' ");
                    if($proses)
                    {
                        _pr("BERHASIL");
                    }else{
                        _pr("GAGAL");
                    }
                    // if($sobyid->cost != 0 || $sobyid->cost != '')
                    // {
                    //     _pr($sobyid->cost);
                    // }
                }
            }
        }
        exit;

        foreach ($sheet as $key => $value) {
            $id = $value->internal_reference;
            $fifi = $this->Bji_model->fifi($id);
            _pr($value);
            if($value->update_cost == $fifi->cost)
            {
                _pr("BENAR");
            }else{
                _pr("SALAH");
            }
        }
        exit;
        _prx($so);

        $this->load->view('front/contact', $data);
    }

    public function exportbji()
    {
        $filename = 'Data Fifi ' . date('Y-m-d') . '.xls';
        // Fetch records from database 
        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        // $a = $this->Bji_model->data_fifi();
        // _pr($filename);
        // _prx($a);
        $datas['data'] = $this->Bji_model->data_fifi();
        // _pr($datas);
        // exit;

        $this->load->view('front/expore', $datas);
    }
}
