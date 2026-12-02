<?php
defined('BASEPATH') or exit('No direct script access allowed');

use CodeIgniter\HTTP\ResponseInterface;

class menu extends CI_Controller
{

    public function __construct()
	{
		parent::__construct();
		// if ($this->session->userdata('no_customer') == null) {

        //     $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
		// 	redirect('auth');

        // } 
  $this->load->model('Contract_model');
        $this->load->model('Menu_model');
        $this->load->library('form_validation');
		 $this->load->helper('url');
		      
        
	}
  private function _require_staff_login()
  {
      if ($this->session->userdata('username')) {
          return TRUE;
      }

      $this->session->set_flashdata('message', 'Silakan login sebagai staf terlebih dahulu.');
      redirect('auth/admin');
      return FALSE;
  }

  private function _require_staff_or_reseller_login()
  {
      if ($this->session->userdata('username') || $this->session->userdata('no_reseller')) {
          return TRUE;
      }

      $this->session->set_flashdata('message', 'Silakan login terlebih dahulu.');
      redirect('auth');
      return FALSE;
  }

  private function _require_nusafarm_login()
  {
      if ($this->session->userdata('no_pegawai') && $this->session->userdata('id_pegawai')) {
          return TRUE;
      }

      $this->session->set_flashdata('message', 'Silakan login sebagai pegawai NusaFarm terlebih dahulu.');
      redirect('auth/nusafarm');
      return FALSE;
  }

  public function get_provinces() {
        // Use file_get_contents to get data from API
        $url = 'https://emsifa.github.io/api-wilayah-indonesia/api/provinces.json';
        $response = file_get_contents($url);
        echo $response;
    }

    public function get_cities($province_id) {
        $url = "https://emsifa.github.io/api-wilayah-indonesia/api/regencies/{$province_id}.json";
        $response = file_get_contents($url);
        echo $response;
    }

    public function get_regencies($city_id) {
        $url = "https://emsifa.github.io/api-wilayah-indonesia/api/districts/{$city_id}.json";
        $response = file_get_contents($url);
        echo $response;
    }

    public function get_subdistricts($regency_id) {
        $url = "https://emsifa.github.io/api-wilayah-indonesia/api/villages/{$regency_id}.json";
        $response = file_get_contents($url);
        echo $response;
    }

    

    public function index() {
        
        $data['customer'] = $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array();
        $data['title'] = 'Dashboard Customer';
        $data['ttltb'] = $this->Menu_model->ttltb();
        $data['jmltb'] = $this->Menu_model->jmltb();
        $data['ttlinvs'] = $this->Menu_model->ttlinvs();
        $data['jmlinvs'] = $this->Menu_model->jmlinvs();

        $this->load->view('templates/customer_header1', $data);
        $this->load->view('menu/landing');
        $this->load->view('templates/admin_footer1');

    }



	  public function view() {
    // Load the pagination library
    $this->load->library('pagination');

    // Configure pagination
    $config['base_url'] = base_url('menu/view');
    $config['total_rows'] = count($this->Menu_model->get_cards(1)); // Total number of cards
    $config['per_page'] = 6; // Number of items per page
    $config['uri_segment'] = 3; // URI segment for pagination

    // Bootstrap pagination styling
    $config['full_tag_open'] = '<nav aria-label="Page navigation example"><ul class="pagination justify-content-center">';
    $config['full_tag_close'] = '</ul></nav>';

    $config['first_link'] = 'First';
    $config['first_tag_open'] = '<li class="page-item">';
    $config['first_tag_close'] = '</li>';

    $config['last_link'] = 'Last';
    $config['last_tag_open'] = '<li class="page-item">';
    $config['last_tag_close'] = '</li>';

    $config['next_link'] = 'Selanjutnya';
    $config['next_tag_open'] = '<li class="page-item">';
    $config['next_tag_close'] = '</li>';

    $config['prev_link'] = 'Sebelumnya';
    $config['prev_tag_open'] = '<li class="page-item">';
    $config['prev_tag_close'] = '</li>';

    $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
    $config['cur_tag_close'] = '</a></li>';

    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';

    $config['attributes'] = ['class' => 'page-link'];

    // Initialize pagination
    $this->pagination->initialize($config);

    // Get the current page number
    $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

    // Fetch the cards for the current page
    $data['cards'] = $this->Menu_model->get_cards_paginated(1, $config['per_page'], $page);

    // Pass the pagination links to the view
    $data['pagination'] = $this->pagination->create_links();

    // Load the header, the content view with cards, and the footer
    $this->load->view('templates/customer_header1', $data);
    $this->load->view('menu/index', $data);
    $this->load->view('templates/admin_footer1');
}


public function search_cards() {
    $search = $this->input->post('search'); // Get the search keyword from the AJAX request
    $cards = $this->Menu_model->get_cardss($search); // Fetch the filtered cards

    // Return the results as JSON
    echo json_encode($cards);
}







	public function panduan() {
    // Load the pagination library
    $this->load->library('pagination');

    // Configure pagination
    $config['base_url'] = base_url('menu/panduan');
    $config['total_rows'] = count($this->Menu_model->get_cards2(2)); // Total number of cards for category 2
    $config['per_page'] = 6; // Number of items per page
    $config['uri_segment'] = 3; // URI segment for pagination

    // Bootstrap pagination styling
    $config['full_tag_open'] = '<nav aria-label="Page navigation example"><ul class="pagination justify-content-center">';
    $config['full_tag_close'] = '</ul></nav>';
    $config['first_link'] = 'First';
    $config['first_tag_open'] = '<li class="page-item">';
    $config['first_tag_close'] = '</li>';
    $config['last_link'] = 'Last';
    $config['last_tag_open'] = '<li class="page-item">';
    $config['last_tag_close'] = '</li>';
    $config['next_link'] = 'Selanjutnya';
    $config['next_tag_open'] = '<li class="page-item">';
    $config['next_tag_close'] = '</li>';
    $config['prev_link'] = 'Sebelumnya';
    $config['prev_tag_open'] = '<li class="page-item">';
    $config['prev_tag_close'] = '</li>';
    $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
    $config['cur_tag_close'] = '</a></li>';
    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';
    $config['attributes'] = ['class' => 'page-link'];

    // Initialize pagination
    $this->pagination->initialize($config);

    // Get the current page number
    $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

    // Fetch the cards for the current page
    $data['cards'] = $this->Menu_model->get_cards2_paginated(2, $config['per_page'], $page);

    // Pass the pagination links to the view
    $data['pagination'] = $this->pagination->create_links();

    // Load the views
    $this->load->view('templates/customer_header1', $data);
    $this->load->view('menu/panduan', $data);
    $this->load->view('templates/admin_footer1');
}

    public function detailtabq($id) {

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        $data['customer'] = $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array();
        $data['detailtabq'] = $this->Menu_model->detailtabq($id)->row();
        $data['bobottabq'] = $this->Menu_model->bobottabq($id)->result();
        $data['detrecording'] = $this->Menu_model->detrecording($id)->result();
        $data['recordingsekarang'] = $this->Menu_model->recordingsekarang($id)->row();
        $data['title'] = 'Detail Sapi';

        $this->load->view('templates/customer_header1', $data);
        $this->load->view('menu/detail');
        $this->load->view('templates/admin_footer1');

    }



	   public function detail() {
        if (!$this->_require_staff_login()) {
            return;
        }

        // Load data untuk list (jika ada)
        $this->load->model('Menu_model');
        $data['formsurvey'] = $this->Menu_model->get_formsurvey()->result(); // Misalnya mengambil list card dari model

        // Load view list
		$this->load->view('templates/customer_header1', $data);
  
        $this->load->view('templates/admin_footer1');
        $this->load->view('menu/detail', $data); // Mengarahkan ke view 'list'
    }

    public function recording_detail($kode) {

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        $data['customer'] = $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array();

        $data['recording_detail'] = $this->Menu_model->recording_detail($kode)->row();
        $data['penanganan'] = $this->Menu_model->penanganan($kode)->result();
        $data['sehat'] = $this->Menu_model->sehat($kode)->row();
        $data['title'] = 'Detail Recording';

        $this->load->view('templates/customer_header', $data);
        $this->load->view('customer/recording_detail');
        $this->load->view('templates/admin_footer');

    }



	public function delete($id) {
    if (!$this->_require_staff_login()) {
        return;
    }

    if ($this->input->method(TRUE) !== 'POST') {
        show_error('Metode permintaan tidak diizinkan.', 405);
        return;
    }

    // Load model
    $this->load->model('Menu_model');

    // Hapus data berdasarkan ID
    $this->Menu_model->delete_card($id);

    // Redirect ke halaman list setelah menghapus
    redirect('menu/detail');
}
	public function add() {
    if (!$this->_require_staff_or_reseller_login()) {
        return;
    }

    if ($this->input->method(TRUE) !== 'POST') {
        show_error('Metode permintaan tidak diizinkan.', 405);
        return;
    }

    // Load model
    $this->load->model('Menu_model');

    // Ambil data dari form
    $data = array(
        'nama' => $this->input->post('nama'),
        'telepon' => $this->input->post('telepon'),
		'alamat' => $this->input->post('alamat'),
		'sumber' => $this->input->post('sumber'),
		'penerima' => $this->input->post('penerima'),
		'perihal' => $this->input->post('perihal')
		
    );

    // Simpan data ke database
    $this->Menu_model->add_card($data);

    // Redirect ke halaman list
    redirect('menu/detail');
}




	public function cari_customer1()
    {
        $this->load->model('menu_model');
        $query = $this->input->get('query');
        $results = $this->menu_model->cari_customer1($query);
        echo json_encode($results);
    }

    public function tabqurban() {

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Silahkan Login Terlebih Dahulu </div>');
			redirect('auth');

        } 

        $data['customer'] = $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array();
        $data['tabqurban'] = $this->Menu_model->getAll()->result();
        $data['ttltb'] = $this->Menu_model->ttltb();
        $data['jmltb'] = $this->Menu_model->jmltb();
        $data['title'] = 'Tabungan Qurban';
        
        $this->load->view('templates/customer_header', $data);
        $this->load->view('customer/tabqurban');
        $this->load->view('templates/admin_footer');

    }

public function search_ajax() {
        $kode_unik = $this->input->get('kode_unik');
        
        // Pastikan ada nilai di input
        if ($kode_unik) {
            $produk = $this->Menu_model->search_produk($kode_unik);

            // Cek apakah hasil query mengembalikan data
            if (!empty($produk)) {
                echo json_encode($produk); // Kirim hasil dalam format JSON
            } else {
                echo json_encode([]); // Jika tidak ada hasil, kirim array kosong
            }
        } else {
            echo json_encode(['error' => 'No kode_unik provided']); // Error jika kode_unik kosong
        }
    }







   public function create_pengiriman() {
        $this->load->model('Menu_model');  // Load the model

        $data = array(
            'id_customer' => $this->input->post('id_customer', TRUE),
            'alamat_lengkap' => $this->input->post('alamat_lengkap', TRUE),
            'provinsi' => $this->input->post('provinsi', TRUE), 
            'kota' => $this->input->post('kota', TRUE), 
            'kecamatan' => $this->input->post('kecamatan', TRUE), 
            'kelurahan' => $this->input->post('kelurahan', TRUE), 
            'kode_pos' => $this->input->post('kode_pos', TRUE),
            'gmap' => $this->input->post('gmap', TRUE),
            'nama_penerima' => $this->input->post('nama_penerima', TRUE),
            'nama_penerima2' => $this->input->post('nama_penerima2', TRUE),
            'nama_penerima3' => $this->input->post('nama_penerima3', TRUE),
            'no_penerima' => $this->input->post('no_penerima', TRUE),
            'no_penerima2' => $this->input->post('no_penerima2', TRUE),
            'no_penerima3' => $this->input->post('no_penerima3', TRUE),
            'tanggal_kirim' => $this->input->post('tanggal_kirim', TRUE),
            'sesi_kirim' => $this->input->post('sesi_kirim', TRUE),
            'sertifikat' => $this->input->post('sertifikat', TRUE),
            'catatan' => $this->input->post('catatan', TRUE),
            'keadaan' => $this->input->post('keadaan', TRUE)
        );

        // Insert the data
        $insert = $this->Menu_model->insert_alamat($data);

        if ($insert) {
            $this->session->set_flashdata('success', 'Data pengiriman berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan data pengiriman.');
        }

        redirect('menu/app');
    }

    public function detail_pengiriman($id) {

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        }

        $data['customer'] = $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array();
        
        $data['detailtabq'] = $this->Menu_model->detailtabq($id)->row();
        $data['bobottabq'] = $this->Menu_model->bobottabq($id)->result();
        $data['detrecording'] = $this->Menu_model->detrecording($id)->result();
        $data['recordingsekarang'] = $this->Menu_model->recordingsekarang($id)->row();
        $data['title'] = 'Detail Pengiriman';

        $this->load->view('templates/customer_header1', $data);
        $this->load->view('menu/detailpengiriman');
        $this->load->view('templates/admin_footer1');

    }

public function getDataByCategory($category) {
    $this->load->model('Menu_model'); // Sesuaikan nama model jika berbeda
    $data = $this->Menu_model->getDataByCategory($category);
    echo json_encode($data); // Mengembalikan data dalam format JSON
}


	public function create(){
        if (!$this->_require_staff_login()) {
            return;
        }

        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode permintaan tidak diizinkan.', 405);
            return;
        }
	    
	$sql = "SELECT MAX(MID(invoice,10,4)) AS invoice_no
                FROM item_product
                WHERE MID(invoice,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
    $query = $this->db->query($sql);

    if ($query->num_rows() > 0) {
        $row = $query->row();
        $n = ((int)$row->invoice_no) + 1;
        $no = sprintf("%'.04d", $n);
    } else {
            $no = "0001";
    }
        
    $invoice = "INV".date('ymd').$no;
    $tanggal_pesan = $this->input->post('tgl_inv');
    $id_customer = $this->input->post('id_customer');
	 $id_customer = $this->input->post('id_customer');
    if (!$id_customer) {
        log_message('debug', 'ID Customer kosong');
    } else {
        log_message('debug', 'ID Customer terisi: ' . $id_customer);
    }
    // Lanjutkan dengan operasi lainnya
    $id_reseller = $this->input->post('id_reseller');



    // Insert data into 'pemesanan' table
    $data = array (
        'invoice' => $invoice,
        'id_customer' => $id_customer,
        'id_reseller' => $id_reseller,
        'tanggal_pesan' => $tanggal_pesan,
	);
    $this->db->insert('pemesanan', $data);

    // Now handle the product data
    $id_product = $this->input->post('product_id'); // Make sure this matches your input name
    $harga_item = $this->input->post('harga');
    $target_bobot = $this->input->post('target_bobot');

    if (!empty($id_product) && $id_product[0] !== null) {
        foreach ($id_product as $i => $row) {
            // Update status in 'product' table
            $status = 1;
            $data2 = array(
                'status_produk' => $status,
                'harga_jual' => $harga_item[$i],
                'bobot' => $target_bobot[$i],
            );
            $where = array('id_product' => $row);
            $this->db->where($where);
            $this->db->update('product', $data2);

            // Insert data into 'item_product' table
            $item_data = array(
                'invoice' => $invoice,
                'id_customer' => $id_customer,
                'id_product' => $row,
                'harga_item' => $harga_item[$i],
                'target_bobot' => $target_bobot[$i],
            );
            $this->db->insert('item_product', $item_data);
        }
    }

    redirect('menu/app');
}


    public function edit_alamatproduk(){

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        $get_prov = $this->db->select('*')->from('wilayah_provinsi')->get();

        $data = array(
            
            'customer' => $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array(),

            'title' => 'Update Alamat',
            'provinsi' => $get_prov->result(),

        );

        $this->load->view('templates/customer_header', $data);
        $this->load->view('menu/edit_alamat');
		$this->load->view('templates/admin_footer');
    }



	public function form_alamat($id_product) {
    $data['id_product'] = $id_product;
    $this->load->view('menu/app', $data);
}


    public function update_alamat(){

        $id_product = $this->input->post('id_product',TRUE);
        $alamat = $this->input->post('alamat',TRUE);
        $provinsi = $this->input->post('provinsi',TRUE);
        $kota = $this->input->post('kota',TRUE);
        $kecamatan = $this->input->post('kecamatan',TRUE);
        $kelurahan = $this->input->post('kelurahan',TRUE);
        $kode_pos = $this->input->post('kode_pos',TRUE);
        $gmap = $this->input->post('gmap',TRUE);
        $nama_penerima = $this->input->post('nama_penerima',TRUE);
        $nama_penerima2 = $this->input->post('nama_penerima2',TRUE);
        $nama_penerima3 = $this->input->post('nama_penerima3',TRUE);
        $no_penerima = $this->input->post('no_penerima',TRUE);
        $no_penerima2 = $this->input->post('no_penerima2',TRUE);
        $no_penerima3 = $this->input->post('no_penerima3',TRUE);
        $tanggal_kirim = $this->input->post('tanggal_kirim',TRUE);
        $sesi_kirim = $this->input->post('sesi_kirim',TRUE);
        $sertifikat = $this->input->post('sertifikat',TRUE);
        $catatan = $this->input->post('catatan',TRUE);
        $keadaan = $this->input->post('keadaan',TRUE);

        $data = array(

            'id_product' => $id_product,
            'alamat' => $alamat,
            'provinsi' => $provinsi,
            'kota' => $kota,
            'kecamatan' => $kecamatan,
            'kelurahan' => $kelurahan,
            'kode_pos' => $kode_pos,
            'gmap' => $gmap,
            'nama_penerima' => $nama_penerima,
            'nama_penerima2' => $nama_penerima2,
            'nama_penerima3' => $nama_penerima3,
            'no_penerima' => $no_penerima,
            'no_penerima2' => $no_penerima2,
            'no_penerima3' => $no_penerima3,
            'tanggal_kirim' => $tanggal_kirim,
            'sesi_kirim' => $sesi_kirim,
            'sertifikat' => $sertifikat,
            'catatan' => $catatan,
            'keadaan' => $keadaan,
            
        );


        $query = $this->db->get_where('alamat_produk',array('id_product'=>$id_product))->row_array();

        if ($query == null) {

            $this->db->insert('alamat_produk', $data);

        } else {

            $where = array(
                'id_product' => $id_product
            );

            $this->db->where($where);
            $this->db->update('alamat_produk',$data);

        }

        redirect('menu/detail_pengiriman/'.$id_product);  
    }


    function add_ajax_kab($id_prov)
	{
    	$query = $this->db->get_where('wilayah_kabupaten',array('provinsi_id'=>$id_prov));
    	$data = "<option value=''>- Select Kabupaten -</option>";
    	foreach ($query->result() as $value) {
        	$data .= "<option value='".$value->id."'>".$value->nama."</option>";
    	}
    	echo $data;
	}
  
	function add_ajax_kec($id_kab)
	{
    	$query = $this->db->get_where('wilayah_kecamatan',array('kabupaten_id'=>$id_kab));
    	$data = "<option value=''> - Pilih Kecamatan - </option>";
    	foreach ($query->result() as $value) {
        	$data .= "<option value='".$value->id."'>".$value->nama."</option>";
    	}
    	echo $data;
	}
  
	function add_ajax_des($id_kec)
	{
    	$query = $this->db->get_where('wilayah_desa',array('kecamatan_id'=>$id_kec));
    	$data = "<option value=''> - Pilih Desa - </option>";
    	foreach ($query->result() as $value) {
        	$data .= "<option value='".$value->id."'>".$value->nama."</option>";
    	}
    	echo $data;
	}

    public function order(){

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        $data['customer'] = $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array();
        $data['order'] = $this->Menu_model->getorder()->result();
        $data['title'] = 'Transaksi';

        $this->load->view('templates/customer_header', $data);
		$this->load->view('menu/order');
		$this->load->view('templates/admin_footer');

    }



	public function getCustomerOptions()
{
    $keyword = $this->input->get('keyword'); // ambil kata kunci dari Ajax

    $this->load->model('Menu_model');
    $results = $this->Menu_model->searchCustomerByKeyword($keyword);

    $data = [];
    foreach ($results as $row) {
        $data[] = [
            'id_customer' => $row['id_customer'],
            'kode_unik' => $row['kode_unik'],
            'jenis_produk' => $row['jenis_produk']
        ];
    }

    echo json_encode($data); // kirim data dalam format JSON
}


    public function invoice($inv)
    {
        $this->load->model('Menu_model');
        

        $data['pemesanan'] = $this->Menu_model->getById($inv)->row();
        
        if (!$data['pemesanan']) {
            show_404();
        }
    
        $data['produk'] = $this->Menu_model->getByIdproduk($inv)->result();
        $data['ttltbinv'] = $this->Menu_model->ttltbinv($inv);
        $data['title'] = 'Invoice ' . $inv;
        $this->load->view('menu/invoice', $data);
    }

public function createpembayaran2() {
    date_default_timezone_set('Asia/Jakarta');

    // Generate `no_pembayaran`
    $sql = "SELECT MAX(MID(no_pembayaran,10,4)) AS no_pembayaran
            FROM pembayaran
            WHERE MID(no_pembayaran,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
    
    $query = $this->db->query($sql);
    $no = $query->num_rows() > 0 ? sprintf("%'.04d", ((int)$query->row()->no_pembayaran) + 1) : "0001";
    $no_pembayaran2 = "BYR" . date('ymd') . $no;

    // Upload file config
    $config['upload_path'] = './assets/img/buktitransfer/';
    $config['allowed_types'] = 'gif|jpg|jpeg|png|PNG';
    $config['max_size'] = 10000;

    $this->load->library('upload', $config);

    if (!$this->upload->do_upload('bukti_pembayaran')) {
        $data = array(
            'no_pembayaran' => $no_pembayaran2,
            'id_customer' => $this->input->post('id_customer', TRUE), // Capture id_customer
            'rekening' => $this->input->post('rekening', TRUE),
            'banyakuang' => $this->input->post('banyakuang', TRUE),
            'jumlah' => $this->input->post('jumlah', TRUE),
            'keterangan' => $this->input->post('keterangan', TRUE),
            'tgl_pembayaran' => $this->input->post('tgl_pembayaran', TRUE),
            'status' => $this->input->post('status', TRUE),
        );
        $this->db->insert('pembayaran', $data);
        redirect('menu/app');
    } else {
        $bukti_pembayaran = $this->upload->data()['file_name'];
        $data = array(
            'no_pembayaran' => $no_pembayaran2,
            'id_customer' => $this->input->post('id_customer', TRUE), // Capture id_customer
            'rekening' => $this->input->post('rekening', TRUE),
            'banyakuang' => $this->input->post('banyakuang', TRUE),
            'jumlah' => $this->input->post('jumlah', TRUE),
            'keterangan' => $this->input->post('keterangan', TRUE),
            'bukti_pembayaran' => $bukti_pembayaran,
            'tgl_pembayaran' => $this->input->post('tgl_pembayaran', TRUE),
            'status' => $this->input->post('status', TRUE),
        );
        $this->db->insert('pembayaran', $data);
        redirect('menu/app');
    }
}


	   // Fungsi untuk menampilkan view pencarian
   // Fungsi untuk menampilkan view pencarian
   

    // Fungsi untuk meng-handle request pencarian
          // Method untuk pencarian
  public function search() {
    $keyword = $this->input->get('query');
    $this->load->model('menu_model');
    $result = $this->menu_model->search_customer($keyword);

    if ($result) {
        echo json_encode($result);
    } else {
        echo json_encode([]); // Kirim array kosong jika tidak ada hasil
    }
}


    // Method untuk mendapatkan detail customer berdasarkan ID
    public function get_customer_details() {
        $id_customer = $this->input->post('id_customer'); // Ambil ID customer dari AJAX POST
        $this->load->model('Menu_model');
        $customer = $this->Menu_model->get_customer_by_id($id_customer); // Dapatkan detail customer

        // Kembalikan detail customer dalam format JSON
        echo json_encode([
            'kode_mitra' => $customer->kode_mitra,
            'nama_customer' => $customer->nama_customer,
            'no_customer' => $customer->no_customer
        ]);
    }


	public function save_customer() {
    $id_customer = $this->input->post('id_customer'); // Ambil ID customer dari AJAX POST

    if ($id_customer) {
        // Misalnya, simpan data customer ke tabel lain atau lakukan operasi lain
        // Anda bisa memodifikasi logika ini untuk menyimpan ke database

        // Contoh sederhana untuk menyimpan customer ID ke tabel tertentu
        $data = array(
            'id_customer' => $id_customer,
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->db->insert('customer', $data); // Simpan ID customer ke tabel `customer_selections`

        echo 'Customer berhasil disimpan!';
    } else {
        echo 'ID customer tidak ditemukan.';
    }
}

    public function createmitra() {
        if (!$this->_require_staff_login()) {
            return;
        }

        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode permintaan tidak diizinkan.', 405);
            return;
        }
        
        $this->load->model('admin_model');
        $nama_customer = $this->input->post('nama_customer',TRUE);
        $kode_mitra = $this->admin_model->kode_mitra();
        $no_customer = $this->input->post('no_customer',TRUE);
        $email_customer = $this->input->post('email_customer',TRUE);
        $alamat = $this->input->post('alamat',TRUE);
        $password = password_hash($this->input->post('password'),PASSWORD_DEFAULT);

        $no_customervalid = $this->db->get_where('customer', ['no_customer' => $no_customer])->row_array();

		if ($no_customervalid) {

			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Nomor Telfon Sudah Terdaftar </div>');

			redirect('menu/app');

		} else {

        $data = array(
            'nama_customer' => $nama_customer,
            'kode_mitra' => $kode_mitra,
            'no_customer' => $no_customer,
            'email_customer' => $email_customer,
            'alamat' => $alamat,
            'password' => $password
        );

        
        if ($email_customer == null) {

            $this->db->insert('customer', $data);
            redirect('menu/app');

        } else {

            $this->db->insert('customer', $data);
          
            redirect('menu/app');
            }
        }
    }





	public function password_mitra() {
        $sql = "SELECT password FROM customer";
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $row = $query->num_rows();
            $n = $row + 1;
            $no = sprintf("%'.03d", $n);
        } else {
            $no = "001";
        }

        $password = "PW".date('ymd').$no;
        return $password;
    }

    // Pembayaran
    public function pembayaran(){

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        
        $data['customer'] = $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array();
        $data['pembayaran'] = $this->Menu_model->get_pembayaran()->result();
        $data['jumlah_bayar'] = $this->Menu_model->jumlah_bayar();
        $data['ttltb'] = $this->Menu_model->ttltb();
        $data['nopembayaran'] = $this->Menu_model->pembayaran_no();
        $data['title'] = 'Pembayaran Tabungan Qurban';

        $this->load->view('templates/customer_header', $data);
		$this->load->view('menu/pembayaran');
		$this->load->view('templates/admin_footer');

    }

    public function createpembayaran() {

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        $config['upload_path']          = './assets/img/buktitransfer/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->load->library('upload', $config);

        if ( ! $this->upload->do_upload('bukti_pembayaran')) {

            echo "Upload Gagal";

        } else {

            $bukti_pembayaran = $this->upload->data();
            $bukti_pembayaran = $bukti_pembayaran['file_name'];

            $no_pembayaran = $this->input->post('no_pembayaran',TRUE);
            $id_customer = $this->input->post('id_customer',TRUE);
            $rekening = $this->input->post('rekening',TRUE);
            $jumlah = $this->input->post('jumlah',TRUE);
            $keterangan = $this->input->post('keterangan',TRUE);
            $tgl_pembayaran = $this->input->post('tgl_pembayaran',TRUE);
            $status = $this->input->post('status',TRUE);

            $data = array(

                'no_pembayaran' => $no_pembayaran,
                'id_customer' => $id_customer,
                'rekening' => $rekening,
                'jumlah' => $jumlah,
                'keterangan' => $keterangan,
                'bukti_pembayaran' => $bukti_pembayaran,
                'tgl_pembayaran' => $tgl_pembayaran,
                'status' => $status,
                
            );

            $this->db->insert('pembayaran', $data);
            redirect('menu/pembayaran');
     
        }

    }


	public function detail_pembayaran($id) {
        if (!$this->_require_staff_login()) {
            return;
        }

        $data = array(

            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Detail Pembayaran',
            'pembayaran' => $this->Menu_model->detail_pembayaran($id)->row(),
            'jumlah_bayar' => $this->Menu_model->jumlah_bayar($id),
            'ttltb' => $this->Menu_model->ttltb($id),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('menu/detail_pembayaran');
        $this->load->view('templates/admin_footer');

    }

   

    // Investasi

    public function investasi(){

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 
        
        $data = array(

            'customer' => $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array(),
            'investasi' => $this->Menu_model->get_investasi()->result(),
            'title' =>  'Investasi',
            'noinvestasi' => $this->Menu_model->investasi_no(),
            'ttlinvs' => $this->Menu_model->ttlinvs(),
            'jmlinvs' => $this->Menu_model->jmlinvs(),
            'ttlinvsjual' => $this->Menu_model->ttlinvsjual(),
            'ttlinvsbeli' => $this->Menu_model->ttlinvsbeli(),
            'proyeksi2' => $this->Menu_model->proyeksi2()->result(),
            'bonusinves' => $this->Menu_model->bonusinves()->row(),

        );

        $this->load->view('templates/customer_header', $data);
		$this->load->view('menu/investasi');
		$this->load->view('templates/admin_footer');

    }

    public function detailinvestasi($id) {

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        $data['customer'] = $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array();
        $data['detailinvestasi'] = $this->Menu_model->detailinvestasi($id)->row();
        $data['produkinves'] = $this->Menu_model->produkinves($id)->result();
        $data['bobotinves'] = $this->Menu_model->bobotinves($id)->result();
        $data['pengeluaran'] = $this->Menu_model->pengeluaraninves($id);
        $data['pemasukan'] = $this->Menu_model->pemasukaninves($id);
        $data['pemasukaninves'] = $this->Menu_model->get_pemasukaninves($id)->result();
        $data['sapiinves'] = $this->Menu_model->sapiinves($id);
        $data['sapiinvessold'] = $this->Menu_model->sapiinvessold($id);
        $data['proyeksiuntungjual'] = $this->Menu_model->proyeksiuntungjual($id);
        $data['proyeksiuntungbeli'] = $this->Menu_model->proyeksiuntungbeli($id);
        // $data['proyeksifeemarketing'] = $this->menu_model->proyeksifeemarketing($id)->result();
        $data['title'] = 'Detail Investasi';

        $this->load->view('templates/customer_header', $data);
        $this->load->view('menu/detail_investasi');
        $this->load->view('templates/admin_footer');

    }

    public function createinvestasi() {

        if ($this->session->userdata('no_customer') == null) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
            redirect('auth');
            return;
        }

        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode permintaan tidak diizinkan.', 405);
            return;
        }

        $config['upload_path']          = './assets/img/buktitransfer/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->load->library('upload', $config);

        if ( ! $this->upload->do_upload('bukti_investasi')) {

            echo "Upload Gagal";

        } else {

            $bukti_investasi = $this->upload->data();
            $bukti_investasi = $bukti_investasi['file_name'];

            $kode_investasi = $this->input->post('kode_investasi',TRUE);
            $id_customer = $this->input->post('id_customer',TRUE);
            $jumlah_investasi = $this->input->post('jumlah_investasi',TRUE);
            $metode = $this->input->post('metode',TRUE);
            $keterangan = $this->input->post('keterangan',TRUE);
            $tgl_investasi = $this->input->post('tgl_investasi',TRUE);
            $status = $this->input->post('status',TRUE);

            $data = array(

                'kode_investasi' => $kode_investasi,
                'id_customer' => $id_customer,
                'jumlah_investasi' => $jumlah_investasi,
                'metode' => $metode,
                'keterangan' => $keterangan,
                'tgl_investasi' => $tgl_investasi,
                'bukti_investasi' => $bukti_investasi,
                'status' => $status,
                
            );

            $this->db->insert('investasi', $data);

            redirect('menu/investasi'); 
        } 
    }

    // Asuransi

    //   public function app() {
    //     if ($this->session->userdata('username') == null) {
    
    //             $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Silahkan Login Terlebih Dahulu </div>');
    // 			redirect('menu');
    
    //         } 
    
    
    //     // Collect all the necessary data into $data array
    //     $data = array(
    		 
    
    		
    //         'customer' => $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array(),
    //         'title' => 'Asuransi',
    //         'insiden' => $this->Menu_model->get_insiden()->result(),
    //         'asuransi' => $this->Menu_model->get_asuransi()->result(),
    //         'ttlasuransi' => $this->Menu_model->ttlasuransi(),
    //         'ttlinsiden' => $this->Menu_model->ttlinsiden(),
    //         'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
    //         'mitra' => $this->Menu_model->get_mitra()->result(),
    //         'password' => $this->Menu_model->password_mitra(),
    //         'kode_mitra' => $this->Menu_model->kode_mitra(), // Retrieve from model
    // 		 'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
               
    //             'mitra_bisnis' => $this->Menu_model->get_mitrabisnis()->result(),
    
              
    
    // 			 'invoice' => $this->Contract_model->invoice_no(),
    //             'pemesanan' => $this->Contract_model->getAll()->result(),
              
    //             'pembayaran' => $this->Contract_model->get_pembayaran()->result(),
    //     );
    
        
    
    //     // Load the view with the collected data
    //     $this->load->view('templates/customer_header1', $data);
    //     $this->load->view('menu/app', $data);
    //     $this->load->view('templates/admin_footer1');
    // }
    
    
    public function app() {
        if ($this->session->userdata('username') == null) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Silahkan Login Terlebih Dahulu </div>');
            redirect('menu');
        } 
    
        $data = array(
            'customer'     => $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array(),
            'title'        => 'Dashboard Pelayanan',
            'insiden'      => $this->Menu_model->get_insiden()->result(),
            'asuransi'     => $this->Menu_model->get_asuransi()->result(),
            'ttlasuransi'  => $this->Menu_model->ttlasuransi(),
            'ttlinsiden'   => $this->Menu_model->ttlinsiden(),
            'user'         => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'mitra'        => $this->Menu_model->get_mitra()->result(),
            'password'     => $this->Menu_model->password_mitra(),
            'kode_mitra'   => $this->Menu_model->kode_mitra(),
            'mitra_bisnis' => $this->Menu_model->get_mitrabisnis()->result(),
            'invoice'      => $this->Contract_model->invoice_no(),
            'pemesanan'    => $this->Contract_model->getAll()->result(),
            'pembayaran'   => $this->Contract_model->get_pembayaran()->result(),
            'provinsi'     => $this->db->get('wilayah_provinsi')->result(),
            'contracts'    => $this->Contract_model->get_all_contracts(),
        );
    
        $this->load->view('templates/customer_header1', $data);
        $this->load->view('menu/app', $data);
        $this->load->view('templates/admin_footer1');
    }

	public function lihat_kontrak() {

        if ($this->session->userdata('username') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Silahkan Login Terlebih Dahulu </div>');
			redirect('auth');

        } 

        $data['contracts'] = $this->Contract_model->get_all_contracts();
        
        $this->load->view('templates/customer_header1', $data);
        $this->load->view('menu/lihat_kontrak');
        $this->load->view('templates/admin_footer1');

    }



	 public function detail_contract($id) {
        if (!$this->_require_staff_login()) {
            return;
        }

        $this->load->model('Contract_model');
    
        $data['contract'] = $this->Contract_model->get_contract_by_id($id);
    
        if (!$data['contract']) {
            show_404();
        }
    
        $data['items'] = $this->Contract_model->get_items_by_contract($id);
    
        $this->load->view('menu/get_kontrak', $data);
    }

    public function asuransi_detail($id) {

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Silahkan Login Terlebih Dahulu </div>');
			redirect('auth');

        } 

        $data = array(

            'customer' => $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array(),
            'title' => 'Detail Asuransi',
            'asuransi_detail' => $this->Menu_model->asuransi_detail($id)->row(),
            'sapiasuransi' => $this->Menu_model->sapiasuransi($id),
            'listsapiasuransi' => $this->Menu_model->listsapiasuransi($id)->result(),

        );
        
        $this->load->view('templates/customer_header', $data);
        $this->load->view('menu/app_detail');
        $this->load->view('templates/admin_footer');
    }

    public function insiden_detail($id) {

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Silahkan Login Terlebih Dahulu </div>');
			redirect('auth');

        } 

        $data = array(

            'customer' => $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array(),
            'title' => 'Detail Insiden',
            'insiden_detail' => $this->Menu_model->insiden_detail($id)->row(),

        );
        
        $this->load->view('templates/customer_header', $data);
        $this->load->view('menu/insiden_detail');
        $this->load->view('templates/admin_footer');
    }

    

    public function detail_dokumen($id) {

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        $data = array(

            'customer' => $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array(),
            'title' => 'Detail Dokumen',
            'dokumen' => $this->Menu_model->detail_dokumen($id)->row(),

        );

        $this->load->view('templates/customer_header', $data);
        $this->load->view('menu/detail_dokumen');
        $this->load->view('templates/admin_footer');

    }

    public function dokumen_investasi(){

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        $data = array(
            
            'customer' => $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array(),
            'title' => 'Dokumen Investasi',
            'dokumen' => $this->Menu_model->get_dokumeninves()->result(),

        );

        $this->load->view('templates/customer_header', $data);
        $this->load->view('menu/dokumen_investasi');
		$this->load->view('templates/admin_footer');

    }

    




    public function akun(){

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        $data = array(
            
            'customer' => $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array(),
            'title' => 'Akun',
            'akun' => $this->Menu_model->get_akun()->row(),

        );
 		$this->load->model('Menu_model');

        // Ambil data dari model
        $data['cards'] = $this->Menu_model->get_cards();

        // Pastikan data dikirim ke view
        $this->load->view('menu/akun', $data);
        $this->load->view('templates/customer_header', $data);

		$this->load->view('templates/admin_footer');
    }

    public function edit_akun(){

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        $data = array(
            
            'customer' => $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array(),
            'title' => 'Edit Akun',
            'akun' => $this->Menu_model->get_akun()->row(),

        );

        $this->load->view('templates/customer_header', $data);
        $this->load->view('menu/edit_akun');
		$this->load->view('templates/admin_footer');
    }

    public function edit_password(){

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        $data = array(
            
            'customer' => $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array(),
            'title' => 'Edit Password',
            'akun' => $this->Menu_model->get_akun()->row(),

        );

        $this->form_validation->set_rules('password_lama', 'Password Lama', 'required|trim');
        $this->form_validation->set_rules('password_baru', 'Password Baru', 'required|trim|min_length[3]|matches[password_baru2]');
        $this->form_validation->set_rules('password_baru2', 'Konfirmasi Password Baru', 'required|trim|min_length[3]|matches[password_baru]');

        if ($this->form_validation->run() == false) {

            $this->load->view('templates/customer_header', $data);
            $this->load->view('menu/edit_password');
            $this->load->view('templates/admin_footer');

        } else {

            $password_lama = $this->input->post('password_lama');
            $password_baru = $this->input->post('password_baru');

            if (!password_verify($password_lama, $data['customer']['password'])) {

                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Password Lama Salah </div>');

				redirect('customer/edit_password');

            } else {
                
                if ($password_lama == $password_baru) {

                    $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Password Tidak Boleh Sama Dengan Password Lama </div>');

                    redirect('customer/edit_password');

                } else {

                    $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);

                    $this->db->set('password', $password_hash);
                    $this->db->where('no_customer', $this->session->userdata('no_customer'));
                    $this->db->update('customer');

                    $this->session->unset_userdata('no_customer');
                    $this->session->unset_userdata('id_customer');

                    $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Berhasil Mengganti Password </div>');
                    redirect('auth');

                }
            }
        }

        
    }

    public function foto_profile(){

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        $data = array(
            
            'customer' => $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array(),
            'title' => 'Edit Foto Profile',
            'akun' => $this->Menu_model->get_akun()->row(),

        );

        $this->load->view('templates/customer_header', $data);
        $this->load->view('customer/edit_profil');
		$this->load->view('templates/admin_footer');
    }

    public function update_akun(){

        $kode_mitra = $this->input->post('kode_mitra',TRUE);
        $nama_customer = $this->input->post('nama_customer',TRUE);
        $kode_mitra = $this->input->post('kode_mitra',TRUE);
        $no_customer = $this->input->post('no_customer',TRUE);
        $email_customer = $this->input->post('email_customer',TRUE);
        $alamat = $this->input->post('alamat',TRUE);

        $data = array(

            'nama_customer' => $nama_customer,
            'kode_mitra' => $kode_mitra,
            'no_customer' => $no_customer,
            'email_customer' => $email_customer,
            'alamat' => $alamat
            
        );

        $where = array(
            'kode_mitra' => $kode_mitra
        );

        $this->db->where($where);
        $this->db->update('customer',$data);

        redirect('customer/akun');  
    }

    public function update_password(){

        $kode_mitra = $this->input->post('kode_mitra',TRUE);
        $nama_customer = $this->input->post('nama_customer',TRUE);
        $kode_mitra = $this->input->post('kode_mitra',TRUE);
        $no_customer = $this->input->post('no_customer',TRUE);
        $email_customer = $this->input->post('email_customer',TRUE);
        $alamat = $this->input->post('alamat',TRUE);

        $data = array(

            'nama_customer' => $nama_customer,
            'kode_mitra' => $kode_mitra,
            'no_customer' => $no_customer,
            'email_customer' => $email_customer,
            'alamat' => $alamat
            
        );

        $where = array(

            'kode_mitra' => $kode_mitra

        );

        $this->db->where($where);
        $this->db->update('customer',$data);

        redirect('customer/akun');  
        
    }

    public function update_profil(){

        $config['upload_path']          = './assets/img/profile/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->load->library('upload', $config);

        if ( ! $this->upload->do_upload('img')) {

            echo "Upload Gagal";

        } else {

            $img = $this->upload->data();
            $img = $img['file_name'];

            $kode_mitra = $this->input->post('kode_mitra',TRUE);

            $data = array(

                'img' => $img
            );

            $where = array(

                'kode_mitra' => $kode_mitra
            );

            $this->db->where($where);
            $this->db->update('customer',$data);

            redirect('customer/akun');  

        }
    }

    public function faq() {


        $data = array(
            
            'customer' => $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array(),
            'title' => 'FAQ',

        );

        $this->load->view('templates/customer_header', $data);
        $this->load->view('customer/faq');
		$this->load->view('templates/admin_footer');

    }
    
    public function tambah_tamu(){
        if (!$this->_require_nusafarm_login()) {
            return;
        }

        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode permintaan tidak diizinkan.', 405);
            return;
        }

        $result_code = $this->input->post('id_tamu');

  
    
        if ($result_code) {
    
    
            $user = $this->db->get_where('form_survey', ['kode_fs' => $result_code])->row_array();

            $this->db->select('*'); // sesuaikan kolom yang dibutuhkan
            $this->db->from('form_survey');
            $this->db->join('customer', 'customer.id_customer = form_survey.id_customer');
            $this->db->where('form_survey.kode_fs', $result_code);
            $user = $this->db->get()->row_array();

    
            $data['nusafarm'] = $this->db->get_where('auth_nusafarm', ['no_pegawai' => $this->session->userdata('no_pegawai')])->row_array();
            $data['title'] = 'Tambah Tamu';
            $data['kode_fs'] = $result_code;
            $data['kandang_fs'] = $user['kandang_fs'];
            $data['nama_fs'] = $user['nama_customer'];
            $data['no_fs'] = $user['no_customer'];
            $data['tanggal_fs'] = $user['tanggal_fs'];
            $data['jam_fs'] = $user['jam_fs'];
            $data['domisili_fs'] = $user['domisili_fs'];
            $data['perihal_fs'] = $user['perihal_fs'];
            $data['catatan_fs'] = $user['catatan_fs'];
            $data['reseller'] = $user['id_reseller'];
    
            $this->load->view('templates/nusafarm_header', $data);
            $this->load->view('menu/tambah_tamu');
            $this->load->view('templates/admin_footer');
           
            
        } else {
    
        
            $data['nusafarm'] = $this->db->get_where('auth_nusafarm', ['no_pegawai' => $this->session->userdata('no_pegawai')])->row_array();
            $data['title'] = 'Tambah Tamu';
            $data['kode_fs'] = '';
            $data['kandang_fs'] = '';
            $data['nama_fs'] = '';
            $data['no_fs'] = '';
            $data['tanggal_fs'] = '';
            $data['jam_fs'] = '';
            $data['domisili_fs'] = '';
            $data['perihal_fs'] = '';
            $data['catatan_fs'] = '';
            $data['reseller'] = '';
           
            $this->load->view('templates/nusafarm_header2', $data);
            $this->load->view('menu/tambah_tamu');
            $this->load->view('templates/admin_footer');
            
        }
    
        
    
    }

     public function scanqr_tamu(){
       if (!$this->_require_nusafarm_login()) {
           return;
       }

       $data['nusafarm'] = $this->db->get_where('auth_nusafarm', ['no_pegawai' => $this->session->userdata('no_pegawai')])->row_array();
        
       $data['title'] = 'Scan QR code Tamu';

       $this->load->view('templates/nusafarm_header', $data);
       $this->load->view('menu/scanqr_tamu');
       $this->load->view('templates/admin_footer');

   }

   public function createtamu(){
    if (!$this->_require_nusafarm_login()) {
        return;
    }

    if ($this->input->method(TRUE) !== 'POST') {
        show_error('Metode permintaan tidak diizinkan.', 405);
        return;
    }

    date_default_timezone_set('Asia/Jakarta');


        $config['upload_path']          = './assets/img/profile/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->load->library('upload', $config);

        if ( ! $this->upload->do_upload('foto_fs')) {
            echo $this->upload->display_errors();
            return;
        }
        else {

            $img = $this->upload->data();
            $img = $img['file_name'];

            $kode_fs = $this->input->post('kode_fs',TRUE);
            $penerima_tamu = $this->input->post('penerima_tamu',TRUE);
            $keterangan_fs = $this->input->post('keterangan_fs',TRUE);
            $update_at = date('Y-m-d H:i:s');
            $status = 1;


            $data = array(

                'foto_fs' => $img,
                'keterangan_fs' => $keterangan_fs,
                'penerima_tamu' => $penerima_tamu,
                'update_at' => $update_at,
                'status_fs' => $status
                
            );

            $where = array(

                'kode_fs' => $kode_fs
             
            );

            $this->db->where($where);
            $this->db->update('form_survey',$data);

            redirect('menu/detail');  

        }
    }

    public function updateformsurvey(){
        if (!$this->_require_staff_login()) {
            return;
        }

        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode permintaan tidak diizinkan.', 405);
            return;
        }
        
        $config['upload_path']   = './assets/img/profile/';
        $config['allowed_types'] = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']      = 10000;
        $config['max_width']     = 10000;
        $config['max_height']    = 10000;

        $this->load->library('upload', $config);

        $kode_fs = $this->input->post('kode_fs', TRUE);
        $status = $this->input->post('status_fs', TRUE);
        $catatan_updatefs = $this->input->post('catatan_updatefs', TRUE);

        $data = array(
            'catatan_updatefs' => $catatan_updatefs,
            'status_fs' => $status
        );

        // Cek apakah ada file yang diupload
        if (!empty($_FILES['fotobeli_fs']['name'])) {
            if ($this->upload->do_upload('fotobeli_fs')) {
                $img = $this->upload->data('file_name');
                $data['fotobeli_fs'] = $img;
            } else {
                echo $this->upload->display_errors();
                return;
            }
        }

        // Update data
        $this->db->where('kode_fs', $kode_fs);
        $this->db->update('form_survey', $data);

        redirect('menu/detail');
    }
    
    //create contract function
    public function create_contract() {
        if (!$this->_require_staff_login()) {
            return;
        }

        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode permintaan tidak diizinkan.', 405);
            return;
        }

        $type_document  = $this->input->post('type_document', TRUE);
        $hari           = $this->input->post('hari', TRUE);
        $tanggal        = $this->input->post('tanggal', TRUE);
        $bulan          = $this->input->post('bulan', TRUE);
        $tahun          = $this->input->post('tahun', TRUE);
        $nama           = $this->input->post('nama', TRUE);
        $nik            = $this->input->post('nik', TRUE);
        $alamat         = $this->input->post('alamat', TRUE);
        $jumlah_hewan   = $this->input->post('jumlah_hewan', TRUE);
    
        // Insert kontrak utama
        $dataKontrak = array(
            'type_document' => $type_document,
            'hari'          => $hari,
            'tanggal'       => $tanggal,
            'bulan'         => $bulan,
            'tahun'         => $tahun,
            'nama'          => $nama,
            'nik'           => $nik,
            'alamat'        => $alamat,
            'jumlah_hewan'  => $jumlah_hewan,
        );
    
        $id_contract = $this->Contract_model->insert_contract($dataKontrak);
    
        // Insert item lampiran
        $keterangan_arr   = $this->input->post('keterangan');
        $target_bobot_arr = $this->input->post('target_bobot');
        $qty_arr          = $this->input->post('qty');
        $harga_arr        = $this->input->post('harga');
    
        if (!empty($keterangan_arr)) {
            foreach ($keterangan_arr as $i => $ket) {
                if (empty($ket)) continue;
                $dataItem = array(
                    'id_contract'  => $id_contract,
                    'keterangan'   => $ket,
                    'target_bobot' => isset($target_bobot_arr[$i]) ? $target_bobot_arr[$i] : null,
                    'qty'          => isset($qty_arr[$i]) ? $qty_arr[$i] : 1,
                    'harga'        => isset($harga_arr[$i]) ? $harga_arr[$i] : 0,
                );
                $this->db->insert('item_contracts', $dataItem);
            }
        }
    
        $this->session->set_flashdata('success', 'Kontrak berhasil dibuat!');
        redirect('menu/app');
    }
    
    public function debug_items($id) {
        $items = $this->Contract_model->get_items_by_contract($id);
        $contract = $this->Contract_model->get_contract_by_id($id);
        header('Content-Type: application/json');
        echo json_encode([
            'id_dicari'  => $id,
            'contract'   => $contract,
            'items'      => $items,
            'jumlah'     => count($items)
        ]);
        die();
    }
}
