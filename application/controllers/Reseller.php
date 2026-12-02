<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Reseller extends CI_Controller
{

    public function __construct()
	{
		parent::__construct();

      
        
	}

    public function index() {

        $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array();

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('form_validation');
        

        $data['title'] = 'Dashboard Reseller';
        $data['jmlsapi'] = $this->reseller_model->jmlsapi();
        $data['jmlcust'] = $this->reseller_model->jmlcust();
        $data['jmlkomisi'] = $this->reseller_model->jmlkomisi()->result();
        $data['mitrabisnis'] = $this->reseller_model->mitrabisnis()->result();
        

        $this->load->view('templates/reseller_header', $data);
        $this->load->view('reseller/index');
        $this->load->view('templates/admin_footer');
    }
    
    public function daftar_reseller() {
        if (!$this->session->userdata('no_reseller')) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Akses Ditolak! Silakan login terlebih dahulu.</div>');
            redirect('auth');
        } 
    
        $this->load->model('Reseller_model','reseller_model');
        
        $data['title'] = 'Daftar Reseller Saya';
        
        $no_reseller = $this->session->userdata('no_reseller');
        $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $no_reseller])->row_array();
        
        $id_reseller_login = $data['reseller']['id_reseller'];
        
        $data['daftar_reseller'] = $this->reseller_model->get_reseller_by_reference($id_reseller_login)->result_array();
    
        $this->load->view('templates/reseller_header', $data);
        $this->load->view('reseller/data_reseller', $data);
        $this->load->view('templates/admin_footer');
    }

    public function komisi() {

        
        $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array();

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('form_validation');

        $data['title'] = 'Komisi';
        $data['jmlsapi'] = $this->reseller_model->jmlsapi();
        $data['jmlkomisi'] = $this->reseller_model->jmlkomisi()->result();
        

        $this->load->view('templates/reseller_header', $data);
        $this->load->view('reseller/komisi');
        $this->load->view('templates/admin_footer');

    }

    public function transaksi() {

        
        $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array();

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('form_validation');

        $data['title'] = 'transaksi';
        $data['transaksi'] = $this->reseller_model->get_transaksi()->result();
        

        $this->load->view('templates/reseller_header', $data);
        $this->load->view('reseller/transaksi');
        $this->load->view('templates/admin_footer');

    }

    public function customer() {

        
        $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array();

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('form_validation');

        $data['title'] = 'customer';
        $data['customer'] = $this->reseller_model->get_customer()->result();
        

        $this->load->view('templates/reseller_header', $data);
        $this->load->view('reseller/customer');
        $this->load->view('templates/admin_footer');

    }

    public function webreplika($nohp,$nama_reseller) {
   

        $data['title'] = 'Web Replika '.str_replace('-', ' ', $nama_reseller);

        $data['nohp'] = $nohp;
        
        
        $this->load->view('reseller/webreplika', $data);


    }
    
     public function webreplikaqurban($nohp,$nama_reseller) {
   

        $data['title'] = 'Web Replika '.str_replace('-', ' ', $nama_reseller);

        $data['nohp'] = $nohp;
        
        
        $this->load->view('reseller/webreplikaqurban', $data);


    }

    public function customer_detail($id)
	{

		$this->load->model('reseller_model');

        $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array();

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('form_validation');
        
        $data['customer'] = $this->reseller_model->customer($id)->row();
        $data['jumlah_bayar2'] = $this->reseller_model->jumlah_bayar2($id);
        $data['ttltb'] = $this->reseller_model->ttltb($id);
        $data['title'] = 'Customer Detail';
	
        $this->load->view('templates/reseller_header', $data);
		$this->load->view('reseller/customer_detail.php');
		$this->load->view('templates/admin_footer');
	}

    public function invoice($inv)
	{

		$this->load->model('reseller_model');

        $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array();

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('form_validation');

		$data['pemesanan'] = $this->reseller_model->getById($inv)->row();
        $data['jumlah_bayar'] = $this->reseller_model->jumlah_bayar($inv);
        $data['produk'] = $this->reseller_model->getByIdproduk($inv)->result();
        $data['ttltbinv'] = $this->reseller_model->ttltbinv($inv);
        $data['title'] = 'Invoice';
	
        $this->load->view('templates/reseller_header', $data);
		$this->load->view('reseller/invoice');
		$this->load->view('templates/admin_footer');
	}

    public function stok($id = NULL) {

        if ($id == FALSE) {

            redirect('reseller');
            
        } else {

            $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array();

            if ($this->session->userdata('no_reseller') == null) {

                $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
                redirect('auth/reseller');
    
            } 
    
            $this->load->model('Reseller_model','reseller_model');
            $this->load->library('form_validation');

            $data['title'] = 'Stok Sapi';
            $data['stok'] = $this->reseller_model->stokreseller($id)->result_array();

            $data['jmlstok'] = $this->reseller_model->get_jmlstok($id);
            $data['stokpremium'] = $this->reseller_model->stokpremium($id);
            $data['stokmedium'] = $this->reseller_model->stokmedium($id);
            $data['stokekonomis'] = $this->reseller_model->stokekonomis($id);
            
            $this->load->view('templates/reseller_header', $data);
            $this->load->view('reseller/stok');
            $this->load->view('templates/admin_footer');
        }

        
    }

    public function stokbogor() {

        $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array();

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('form_validation');

        $data['title'] = 'Stok Bogor';
        $data['stok'] = $this->reseller_model->get_stokbogor()->result_array();
        $data['jmlstok'] = $this->reseller_model->get_jmlstokbogor();
        $data['stokpremium'] = $this->reseller_model->stokpremiumbogor();
        $data['stokmedium'] = $this->reseller_model->stokmediumbogor();
        $data['stokekonomis'] = $this->reseller_model->stokekonomisbogor();
        
        $this->load->view('templates/reseller_header', $data);
        $this->load->view('reseller/stokbogor');
        $this->load->view('templates/admin_footer');
    }

    public function stokdepok() {

        $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array();

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('form_validation');

        $data['title'] = 'Stok Depok';
        $data['stok'] = $this->reseller_model->get_stokdepok()->result_array();
        $data['jmlstok'] = $this->reseller_model->get_jmlstokdepok();
        $data['stokpremium'] = $this->reseller_model->stokpremiumdepok();
        $data['stokmedium'] = $this->reseller_model->stokmediumdepok();
        $data['stokekonomis'] = $this->reseller_model->stokekonomisdepok();
        
        $this->load->view('templates/reseller_header', $data);
        $this->load->view('reseller/stokdepok');
        $this->load->view('templates/admin_footer');
    }

    public function stokkambingdomba() {

        $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array();

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('form_validation');

        $data['title'] = 'Stok Kambing Tajur Halang';
        $data['stok'] = $this->reseller_model->get_stokkambingdomba()->result_array();
        $data['jmlstok'] = $this->reseller_model->get_jmlstokkambingdomba();
        
        $this->load->view('templates/reseller_header', $data);
        $this->load->view('reseller/stokkambingdomba');
        $this->load->view('templates/admin_footer');
    }
    
    public function stokkambingdombassp() {

        $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array();

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('form_validation');

        $data['title'] = 'Stok Kambing & Domba Sasakpanjang';
        $data['stok'] = $this->reseller_model->get_stokkambingdombassp()->result_array();
        $data['jmlstok'] = $this->reseller_model->get_jmlstokkambingdombassp();
        
        $this->load->view('templates/reseller_header', $data);
        $this->load->view('reseller/stokkambingdombassp');
        $this->load->view('templates/admin_footer');
    }

    public function detailstok($id) {

        
        $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array();

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('form_validation');

        $data['title'] = 'Detail Stok Sapi';
        $data['detailstok'] = $this->reseller_model->detailstok($id)->row();
        
        $this->load->view('templates/reseller_header', $data);
        $this->load->view('reseller/detailstok');
        $this->load->view('templates/admin_footer');
    }

    public function tabqurban($id) {


        $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array();

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('form_validation');

        $data['title'] = 'Tabungan Qurban';
        $data['detailreseller'] = $this->reseller_model->detailreseller($id)->row();
        
        $this->load->view('templates/reseller_header', $data);
        $this->load->view('reseller/tabqurban' );
        $this->load->view('templates/admin_footer');

    }

    public function video_pembelajaran() {
        
        $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array();

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('form_validation');

        $data['title'] = 'Video Pembelajaran';

        $this->load->view('templates/reseller_header', $data);
        $this->load->view('reseller/videopembelajaran');
        $this->load->view('templates/admin_footer');

    }

    public function video_fbads() {
        
        $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array();
        $data['title'] = 'Video FB Ads';

        $this->load->view('templates/reseller_header', $data);
        $this->load->view('reseller/videofbads');
        $this->load->view('templates/admin_footer');

    }

    public function faq() {

        $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array();
        $data['title'] = 'FAQ Reseller';

        $this->load->view('templates/reseller_header', $data);
        $this->load->view('reseller/faq');
		$this->load->view('templates/admin_footer');

    }
    


    public function leaderboard() {

        $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller'), 'email_reseller' => $this->session->userdata('email_reseller')])->row_array();

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('form_validation');

        $data['title'] = 'Leaderboard Reseller';
        $data['leaderboard'] = $this->reseller_model->leaderboard_reseller()->result_array();
        
        $this->load->view('templates/reseller_header', $data);
        $this->load->view('reseller/leaderboard');
        $this->load->view('templates/admin_footer');
    }

    public function akun(){

        $this->load->model('Reseller_model','reseller_model');

        $data = array(
            
            'reseller' => $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array(),
            'title' => 'Akun',
            'akunreseller' => $this->reseller_model->get_akunreseller()->row(),

        );

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('form_validation');

        $this->load->view('templates/reseller_header', $data);
        $this->load->view('reseller/akun');
		$this->load->view('templates/admin_footer');
    }

    public function edit_akunreseller(){
        $this->load->model('Reseller_model','reseller_model');

        $data = array(
            
            'reseller' => $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array(),
            'title' => 'Edit Akun',
            'akunreseller' => $this->reseller_model->get_akunreseller()->row(),

        );

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('form_validation');

        $this->load->view('templates/reseller_header', $data);
        $this->load->view('reseller/edit_akunreseller');
		$this->load->view('templates/admin_footer');
    }

    public function update_akunreseller(){

        $kode_reseller = $this->input->post('kode_reseller',TRUE);
        $nama_reseller = $this->input->post('nama_reseller',TRUE);
        $no_reseller = $this->input->post('no_reseller',TRUE);
        $email_reseller = $this->input->post('email_reseller',TRUE);
        $alamat_reseller = $this->input->post('alamat_reseller',TRUE);
        $profesi = $this->input->post('profesi',TRUE);
        $rencana = $this->input->post('rencana',TRUE);
        $kandang = $this->input->post('kandang',TRUE);
        $mitrabisnis = $this->input->post('mitrabisnis',TRUE);
        $no_rekening = $this->input->post('no_rekening',TRUE);
        $nama_rekening = $this->input->post('nama_rekening',TRUE);
        $bank_reseller = $this->input->post('bank_reseller',TRUE);

        $data = array(

            'nama_reseller' => $nama_reseller,
            'kode_reseller' => $kode_reseller,
            'no_reseller' => $no_reseller,
            'email_reseller' => $email_reseller,
            'alamat_reseller' => $alamat_reseller,
            'profesi' => $profesi,
            'rencana' => $rencana,
            'kandang' => $kandang,
            'mitrabisnis' => $mitrabisnis,
            'no_rekening' => $no_rekening,
            'nama_rekening' => $nama_rekening,
            'bank_reseller' => $bank_reseller,
            
        );

        $where = array(
            'kode_reseller' => $kode_reseller
        );

        $this->db->where($where);
        $this->db->update('reseller',$data);

        $this->session->unset_userdata('no_reseller');
        $this->session->unset_userdata('id_reseller');

        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Berhasil Update Data Profil </div>');

        redirect('auth/reseller');
        
    }

    public function edit_password(){


        $data = array(
            
            'reseller' => $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array(),
            'title' => 'Edit Password',
            'akunreseller' => $this->reseller_model->get_akunreseller()->row(),

        );

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('form_validation');

        $this->form_validation->set_rules('password_lama', 'Password Lama', 'required|trim');
        $this->form_validation->set_rules('password_baru', 'Password Baru', 'required|trim|min_length[3]|matches[password_baru2]');
        $this->form_validation->set_rules('password_baru2', 'Konfirmasi Password Baru', 'required|trim|min_length[3]|matches[password_baru]');

        if ($this->form_validation->run() == false) {

            $this->load->view('templates/reseller_header', $data);
            $this->load->view('reseller/edit_password');
            $this->load->view('templates/admin_footer');

        } else {

            $password_lama = $this->input->post('password_lama');
            $password_baru = $this->input->post('password_baru');

            if (!password_verify($password_lama, $data['reseller']['password_reseller'])) {

                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Password Lama Salah </div>');

				redirect('reseller/edit_password');

            } else {

                if ($password_lama == $password_baru) {

                    $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Password Tidak Boleh Sama Dengan Password Lama </div>');

                    redirect('reseller/edit_password');

                } else {

                    $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);

                    $this->db->set('password_reseller', $password_hash);
                    $this->db->where('no_reseller', $this->session->userdata('no_reseller'));
                    $this->db->update('reseller');

                    $this->session->unset_userdata('no_reseller');
                    $this->session->unset_userdata('id_reseller');

                    $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Berhasil Mengganti Password </div>');
                    redirect('auth/reseller');

                }
            }
        }

        
    }

    public function foto_profile(){
        
        $this->load->model('Reseller_model','reseller_model');

        $data = array(
            
            'reseller' => $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array(),
            'title' => 'Edit Foto Profile',
            'akunreseller' => $this->reseller_model->get_akunreseller()->row(),

        );

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        
        $this->load->library('form_validation');

        $this->load->view('templates/reseller_header', $data);
        $this->load->view('reseller/edit_profil');
		$this->load->view('templates/admin_footer');
    }

    public function update_profil(){

        $config['upload_path']          = './assets/img/profile/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->load->library('upload', $config);

        if ( ! $this->upload->do_upload('img_reseller')) {

            echo "Upload Gagal";

        } else {

            $img_reseller = $this->upload->data();
            $img_reseller = $img_reseller['file_name'];

            $kode_reseller = $this->input->post('kode_reseller',TRUE);

            $data = array(

                'img_reseller' => $img_reseller
            );

            $where = array(

                'kode_reseller' => $kode_reseller
            );

            $this->db->where($where);
            $this->db->update('reseller',$data);

            redirect('reseller/akun');  

        }
    }

    public function inforeseller() {
   

        $data['title'] = 'Info Reseller';
        
        $this->load->view('templates/auth_header', $data);
	    $this->load->view('reseller/inforeseller');
		$this->load->view('templates/auth_footer');
    

    }
    
     // Update Baru Priode 2025 - 2026 ------------------------------------------------------------------------------------------------------------------------------------


    public function datacustomer() {

        $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array();

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('form_validation');

        $data['title'] = 'customer';
        $data['customer'] = $this->reseller_model->get_datacustomer()->result_array();
        
        $this->load->view('templates/reseller_header', $data);
        $this->load->view('reseller/datacustomer');
		$this->load->view('templates/admin_footer');

    }

    public function formsurvey() {

        $this->load->model('Form_model');

        $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array();

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('form_validation');

        $data['customers'] = $this->Form_model->getCustomersReseller();

        $data['title'] = 'Form Survey';
        $data['formsurvey'] = $this->reseller_model->get_formsurvey()->result_array();
        
        $this->load->view('templates/reseller_header', $data);
        $this->load->view('reseller/formsurvey');
		$this->load->view('templates/admin_footer');

    }

    public function createcustomer() {

        // $sql = "SELECT password
        //         FROM customer";
        
        // $query = $this->db->query($sql);

        // if ($query->num_rows() > 0) {

        //     $row = $query->num_rows();
        //     $n = $row + 1;
        //     $no = sprintf("%'.03d", $n);

        // } else {
            
        //     $no = "001";
        // }
        
        // $plain_password = "PW".date('ymd').$no;
        // $password = password_hash($plain_password, PASSWORD_DEFAULT);

        $sql = "SELECT MAX(CAST(SUBSTRING(kode_mitra, 4) AS UNSIGNED)) AS max_kode
                FROM customer
                WHERE kode_mitra LIKE 'MR-%'";

        $query = $this->db->query($sql);

        if ($query->num_rows() > 0 && $query->row()->max_kode != null) {
            $n = ((int)$query->row()->max_kode) + 1;
        } else {
            $n = 1;
        }

        // Format nomor dengan leading zero, misalnya 001
        $no = sprintf("%'.04d", $n);

        // Gabungkan menjadi kode lengkap
        $kode_mitra = "MR-" . $no;


        $nama_customer = $this->input->post('nama_customer',TRUE);
        // $kode_mitra = $this->input->post('kode_mitra',TRUE);
        $no_customer = $this->input->post('no_customer',TRUE);
        $email_customer = $this->input->post('email_customer',TRUE);

        // $alamat = $this->input->post('alamat',TRUE);
        // $password = password_hash($this->input->post('password'),PASSWORD_DEFAULT);

        $no_customervalid = $this->db->get_where('customer', ['no_customer' => $no_customer])->row_array();

		if ($no_customervalid) {

			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Nomor Telfon Sudah Terdaftar </div>');

			redirect('reseller/datacustomer');

		} else {

        $data = array(
            'nama_customer' => $nama_customer,
            'kode_mitra' => $kode_mitra,
            'no_customer' => $no_customer,
            'email_customer' => $email_customer,
            'is_aktif' => 0,
            'id_reseller' => $this->session->userdata('id_reseller')
            // 'alamat' => $alamat,
            // 'password' => $password
        );

        
        if ($email_customer == null) {

            $this->db->insert('customer', $data);
            redirect('reseller/datacustomer');

        } 
        
        else {

            $this->db->insert('customer', $data);
            // $this->_sendEmail();
            redirect('reseller/datacustomer');
            
        }
    }

    }

    public function createformsurvey() {

         $this->load->model('Reseller_model','reseller_model');

           $sql = "SELECT MAX(CAST(SUBSTRING(kode_fs, 4) AS UNSIGNED)) AS max_kode
                    FROM form_survey
                    WHERE kode_fs LIKE 'SV-%'";

            $query = $this->db->query($sql);

            if ($query->num_rows() > 0 && $query->row()->max_kode != null) {
                $n = ((int)$query->row()->max_kode) + 1;
            } else {
                $n = 1;
            }

            // Format nomor dengan leading zero, misalnya 001
            $no = sprintf("%'.04d", $n);

            // Gabungkan menjadi kode lengkap
            $kode_fs = "SV-" . $no;


        if (empty($kode_fs)) {
            $this->session->set_flashdata('error', 'Data tidak boleh kosong!');
            redirect('reseller/formsurvey');
        }

        $qr = $this->generate_qrcode($kode_fs);

      

        if ($this->reseller_model->insert_qrdata($qr)) {

            $this->session->set_flashdata('success', 'Form Survey Berhasil Di Buat.');

        } else {

            $this->session->set_flashdata('error', 'Gagal Membuat Form Survey.');

        }

        redirect('reseller/formsurvey');

        }

        public function generate_qrcode($kode_fs) {

            date_default_timezone_set('Asia/Jakarta');

            $id_customer  = $this->input->post('id_customer');
            $id_reseller  = $this->session->userdata('id_reseller');
            $tanggal_fs   = $this->input->post('tanggal_fs');
            $jam_fs       = $this->input->post('jam_fs');
            $domisili_fs  = $this->input->post('domisili_fs');
            $perihal_fs   = $this->input->post('perihal_fs');
            $kandang_fs   = $this->input->post('kandang_fs');
            $catatan_fs   = $this->input->post('catatan_fs');
            $created_at   = date('Y-m-d H:i:s');

            // === Load Library QR Code
            $this->load->library('ciqrcode');

            // === Setup Direktori & Nama File
            $hex_data  = bin2hex($kode_fs);
            $save_name = time() . '_' . $hex_data . '.png';
            $dir       = 'assets/media/qrcode/';

            if (!file_exists($dir)) {
                mkdir($dir, 0775, true);
            }

            // === Konfigurasi QR Code (besar dan tajam)
            $config['cacheable'] = true;
            $config['imagedir']  = $dir;
            $config['quality']   = true;
            $config['size']      = 1024;
            $config['black']     = [0, 0, 0];
            $config['white']     = [255, 255, 255];
            $this->ciqrcode->initialize($config);

            // === Data yang akan di-encode
            $link = $kode_fs;

            $params['data']     = $link;
            $params['level']    = 'H'; // High error correction
            $params['size']     = 10;
            $params['savename'] = FCPATH . $dir . $save_name;

            // === Generate QR Code PNG
            $this->ciqrcode->generate($params);

            // === Load QR & hilangkan transparansi
            $QR = imagecreatefrompng($params['savename']);
            imagealphablending($QR, true);
            imagesavealpha($QR, false);

            // Resize ke ukuran besar (misal 800x800 px)
            $target_size = 800;
            $resized_qr = imagecreatetruecolor($target_size, $target_size);
            $white = imagecolorallocate($resized_qr, 255, 255, 255);
            imagefill($resized_qr, 0, 0, $white);

            imagecopyresampled(
                $resized_qr, $QR,
                0, 0, 0, 0,
                $target_size, $target_size,
                imagesx($QR), imagesy($QR)
            );

            imagedestroy($QR);
            $QR = $resized_qr;

            // === Background oranye
            $bg_image = imagecreatetruecolor($target_size, $target_size);
            $orange = imagecolorallocate($bg_image, 255, 165, 0); // #FFA500
            imagefill($bg_image, 0, 0, $orange);

            // Tempelkan QR ke atas background oranye
            imagecopy($bg_image, $QR, 0, 0, 0, 0, $target_size, $target_size);

            // === Tambahkan Logo di Tengah
            $logo_path = FCPATH . 'assets/img/logo.png';

            if (file_exists($logo_path)) {
                $logo = imagecreatefrompng($logo_path);
                $logo_width  = imagesx($logo);
                $logo_height = imagesy($logo);

                // Ukuran logo = 1/4 dari QR
                $logo_target_width  = $target_size / 4;
                $scale              = $logo_width / $logo_target_width;
                $logo_target_height = $logo_height / $scale;

                // Posisi tengah
                $logo_x = ($target_size - $logo_target_width) / 2;
                $logo_y = ($target_size - $logo_target_height) / 2;

                imagecopyresampled(
                    $bg_image, $logo,
                    $logo_x, $logo_y,
                    0, 0,
                    $logo_target_width, $logo_target_height,
                    $logo_width, $logo_height
                );

                imagedestroy($logo);
            }

            // === Simpan hasil akhir ke file
            imagepng($bg_image, $params['savename']);

            // Bersihkan memori
            imagedestroy($QR);
            imagedestroy($bg_image);

            // === Return ke Controller
            return [
                'kode_fs'     => $kode_fs,
                'id_customer' => $id_customer,
                'id_reseller' => $id_reseller,
                'tanggal_fs'  => $tanggal_fs,
                'jam_fs'      => $jam_fs,
                'domisili_fs' => $domisili_fs,
                'perihal_fs'  => $perihal_fs,
                'kandang_fs'  => $kandang_fs,
                'catatan_fs'  => $catatan_fs,
                'content_fs'  => $link,
                'created_at'  => $created_at,
                'file_fs'     => $dir . $save_name
            ];
        }

    public function detail_formsurvey($kode)
	{

		$this->load->model('reseller_model');

        $data['reseller'] = $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array();

        if ($this->session->userdata('no_reseller') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/reseller');

        } 

        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('form_validation');

        $data['formsurvey'] = $this->reseller_model->detail_formsurvey($kode)->row();
        $data['title'] = 'Detail Form Survey';
	
        $this->load->view('templates/reseller_header', $data);
		$this->load->view('reseller/detail_formsurvey');
		$this->load->view('templates/admin_footer');
	}
	
	public function updatedatacs()
    {
        $id_customer = $this->input->post('id_customer');

        $data = [
            'nama_customer' => $this->input->post('nama_customer'),
            'no_customer' => $this->input->post('no_customer'),
            'email_customer' => $this->input->post('email_customer')
        ];

        $this->db->where('id_customer', $id_customer);
        $this->db->update('customer', $data);

        redirect('reseller/datacustomer'); // kembali ke halaman user
    }


}