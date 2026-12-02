<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{

	// public function __construct()
	// {
	// 	parent::__construct();
	// 	$this->load->library('form_validation');
	// 	$this->load->model('Categories_model');
	// 	$this->load->model('Products_model');
	// 	$this->load->model('Settings_model');
	// 	$this->load->model('Promo_model');

	// 	if ('%BASE_URL%/' == base_url() || '%BASE_URL%' == base_url()) {
	// 		$url = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]/install";
	// 		redirect($url);
	// 		exit;
	// 	}
	// }

	public function index()
	{
		// $data['customer'] = $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array();
        $data['title'] = 'Beranda';
        // $data['ttltb'] = $this->customer_model->ttltb();
        // $data['jmltb'] = $this->customer_model->jmltb();
        // $data['ttlinvs'] = $this->customer_model->ttlinvs();
        // $data['jmlinvs'] = $this->customer_model->jmlinvs();

        $this->load->view('templates/home_header', $data);
        $this->load->view('index');
        $this->load->view('templates/home_footer');
		
	}

	
}
