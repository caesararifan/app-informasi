<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Data extends CI_Controller {


    public function __construct() {
        parent::__construct();
        // Load modelnya terlebih dahulu
        $this->load->model('Data_model'); 
    }
    

    public function index() {
        $mitra = $this->Data_model->get_all_mitra_bisnis();

        $data = array(
            'title'      => 'Data Stok Sapi',
            'list_mitra' => $mitra // Data mitra bisnis masuk ke sini
        );

        $this->load->view('templates/auth_header', $data);
        $this->load->view('data/index', $data); 
        $this->load->view('templates/auth_footer');
    }
    
    public function detail_mitra($kode_mitra = NULL) {
        if ($kode_mitra == NULL) {
            redirect('data');
        }

        $info_mitra = $this->Data_model->get_mitra_by_kode($kode_mitra);
        if (!$info_mitra) {
            show_404();
        }

        $data = array(
            'title'        => 'Stok ' . $info_mitra->nama_mitra,
            'mitra'        => $info_mitra,
            'products'     => $this->Data_model->get_products_by_mitra($kode_mitra),
            'jmlstok'      => $this->Data_model->get_jmlstok_by_mitra($kode_mitra),
            
            // Kategori: 1 (Premium), 2 (Medium), 3 (Ekonomis)
            'stokpremium'  => $this->Data_model->get_stok_by_kategori($kode_mitra, 1),
            'stokmedium'   => $this->Data_model->get_stok_by_kategori($kode_mitra, 2),
            'stokekonomis' => $this->Data_model->get_stok_by_kategori($kode_mitra, 3)
        );

        $this->load->view('templates/auth_header', $data);
        // Kita buat satu file view baru bernama 'detail_mitra.php'
        $this->load->view('data/detail_mitra', $data); 
        $this->load->view('templates/auth_footer');
    }

    public function stokbogor() {

        $this->load->model('Data_model','data_model');

        $data = array(
            
            'title' => 'Stok Sapi Bogor',
            'productbogor' => $this->data_model->get_databogor()->result_array(),
            'jmlstokbogor' => $this->data_model->get_jmlstokbogor(),
            'stokpremiumbogor' => $this->data_model->stokpremiumbogor(),
            'stokmediumbogor' => $this->data_model->stokmediumbogor(),
            'stokekonomisbogor' => $this->data_model->stokekonomisbogor(),

        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('data/stokbogor');
		$this->load->view('templates/auth_footer');
    }
    public function stokdepok() {

        $this->load->model('Data_model','data_model');

        $data = array(
            
            'title' => 'Stok Sapi Depok',
            'productdepok' => $this->data_model->get_datadepok()->result_array(),
            'jmlstokdepok' => $this->data_model->get_jmlstokdepok(),
            'stokpremiumdepok' => $this->data_model->stokpremiumdepok(),
            'stokmediumdepok' => $this->data_model->stokmediumdepok(),
            'stokekonomisdepok' => $this->data_model->stokekonomisdepok(),

        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('data/stokdepok');
		$this->load->view('templates/auth_footer');
    }
    
     public function stokssp() {

        $this->load->model('Data_model','data_model');

        $data = array(
            
            'title' => 'Stok Sapi Sasak Panjang',
            'productssp' => $this->data_model->get_datassp()->result_array(),
            'jmlstokssp' => $this->data_model->get_jmlstokssp(),
            'stokpremiumssp' => $this->data_model->stokpremiumssp(),
            'stokmediumssp' => $this->data_model->stokmediumssp(),
            'stokekonomisssp' => $this->data_model->stokekonomisssp(),

        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('data/stokssp');
		$this->load->view('templates/auth_footer');
    }
    
    public function stokjmbr() {

        $this->load->model('Data_model','data_model');

        $data = array(
            
            'title' => 'Stok Sapi Mumbul Sari Jember',
            'productjmbr' => $this->data_model->get_datajmbr()->result_array(),
            'jmlstokjmbr' => $this->data_model->get_jmlstokjmbr(),
            'stokpremiumjmbr' => $this->data_model->stokpremiumjmbr(),
            'stokmediumjmbr' => $this->data_model->stokmediumjmbr(),
            'stokekonomisjmbr' => $this->data_model->stokekonomisjmbr(),

        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('data/stokjmbr');
		$this->load->view('templates/auth_footer');
    }

    public function stokciawi() {

        $this->load->model('Data_model','data_model');

        $data = array(
            
            'title' => 'Stok Sapi Ciawi',
            'productciawi' => $this->data_model->get_dataciawi()->result_array(),
            'jmlstokciawi' => $this->data_model->get_jmlstokciawi(),
            'stokpremiumciawi' => $this->data_model->stokpremiumciawi(),
            'stokmediumciawi' => $this->data_model->stokmediumciawi(),
            'stokekonomisciawi' => $this->data_model->stokekonomisciawi(),

        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('data/stokciawi');
		$this->load->view('templates/auth_footer');
    }

    public function stokkambing() {

        $this->load->model('Data_model','data_model');

        $data = array(
            
            'title' => 'Stok Kambing Tajurhalang',
            'productkambing' => $this->data_model->get_datakambing()->result_array(),
            'jmlstokkambing' => $this->data_model->get_jmlstokkambing(),

        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('data/stokkambing');
		$this->load->view('templates/auth_footer');
    }
     public function stokkambingdomba() {

        $this->load->model('Data_model','data_model');

        $data = array(
            
            'title' => 'Stok Kambing Domba Sasakpanjang',
            'productkambingdomba' => $this->data_model->get_datakambingdomba()->result_array(),
            'jmlstokkambingdomba' => $this->data_model->get_jmlstokkambingdomba(),

        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('data/stokkambingdomba');
		$this->load->view('templates/auth_footer');
    }

    public function detail($id) {

        $this->load->model('Customer_model','customer_model');

        $data['detail'] = $this->customer_model->detaildata($id)->row();
        $data['title'] = 'Detail Sapi';

        $this->load->view('templates/auth_header', $data);
		$this->load->view('data/detail');
		$this->load->view('templates/auth_footer');
    }
    
     public function scanar() {


        $data = array(
            
            'title' => 'scan ar',
           

        );

		$this->load->view('data/scanar', $data);
		
    }

     // API detail sapi
    public function detailar($kode = null) {

        if ($kode == null) {
            show_404();
        }

        $query = $this->db->get_where('product', ['id_product' => $kode]);
        $sapi = $query->row();

        if ($sapi) {
            echo json_encode([
                "kode_unik" => $sapi->kode_unik,
                "nama_produk" => $sapi->nama_produk,
                "jenis_produk" => $sapi->jenis_produk,
                "kategori" => $sapi->kategori,
                "bobot" => $sapi->bobot
            ]);
        } else {
            echo json_encode(["error" => "Data sapi tidak ditemukan"]);
        }
    }
 
}

?>