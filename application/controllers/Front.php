<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Front extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model("Product_model");
	}

	public function index()
	{
		$this->load->view('front/index');
	}

	public function detailproduct($id)
	{
		$data = [
			'foto' => $this->Product_model->fotoproduct($id),
			'detail' => $this->Product_model->detail($id),
		];

		$this->load->view('front/detailproduct', $data);
	}
}
