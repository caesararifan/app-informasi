<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Customer extends CI_Controller
{

    public function __construct()
	{
		parent::__construct();
		// if ($this->session->userdata('no_customer') == null) {

        //     $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
		// 	redirect('auth');

        // } 

        $this->load->model('Customer_model','customer_model');
        $this->load->library('form_validation');
        
	}

    public function index() {
        
        $data['customer'] = $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array();
        $data['title'] = 'Dashboard Customer';
        $data['ttltb'] = $this->customer_model->ttltb();
        $data['jmltb'] = $this->customer_model->jmltb();
        $data['ttlinvs'] = $this->customer_model->ttlinvs();
        $data['jmlinvs'] = $this->customer_model->jmlinvs();
        $this->load->helper('tanggal');

        $this->load->view('templates/customer_header', $data);
        $this->load->view('customer/index');
        $this->load->view('templates/admin_footer');

    }

    public function detailtabq($id) {

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        $data['customer'] = $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array();
        $data['detailtabq'] = $this->customer_model->detailtabq($id)->row();
        $data['bobottabq'] = $this->customer_model->bobottabq($id)->result();
        $data['detrecording'] = $this->customer_model->detrecording($id)->result();
        $data['recordingsekarang'] = $this->customer_model->recordingsekarang($id)->row();
        $data['title'] = 'Detail Sapi';

        $this->load->view('templates/customer_header', $data);
        $this->load->view('customer/detail');
        $this->load->view('templates/admin_footer');

    }

    public function recording_detail($kode) {

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        $data['customer'] = $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array();

        $data['recording_detail'] = $this->customer_model->recording_detail($kode)->row();
        $data['penanganan'] = $this->customer_model->penanganan($kode)->result();
        $data['sehat'] = $this->customer_model->sehat($kode)->row();
        $data['title'] = 'Detail Recording';

        $this->load->view('templates/customer_header', $data);
        $this->load->view('customer/recording_detail');
        $this->load->view('templates/admin_footer');

    }

    public function tabqurban() {

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Silahkan Login Terlebih Dahulu </div>');
			redirect('auth');

        } 

        $data['customer'] = $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array();
        $data['tabqurban'] = $this->customer_model->getAll()->result();
        $data['ttltb'] = $this->customer_model->ttltb();
        $data['jmltb'] = $this->customer_model->jmltb();
        $data['title'] = 'Tabungan Qurban';
        
        $this->load->view('templates/customer_header', $data);
        $this->load->view('customer/tabqurban');
        $this->load->view('templates/admin_footer');

    }

    public function pengiriman() {

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Silahkan Login Terlebih Dahulu </div>');
			redirect('auth');

        } 

        $data['customer'] = $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array();
        $data['tabqurban'] = $this->customer_model->gettabqurban()->result();
 
        $data['title'] = 'Pengiriman';
        
        $this->load->view('templates/customer_header', $data);
        $this->load->view('customer/pengiriman');
        $this->load->view('templates/admin_footer');

    }

    public function detail_pengiriman($id) {

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        }

        $data['customer'] = $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array();
        
        $data['detailtabq'] = $this->customer_model->detailtabq($id)->row();
        $data['bobottabq'] = $this->customer_model->bobottabq($id)->result();
        $data['detrecording'] = $this->customer_model->detrecording($id)->result();
        $data['recordingsekarang'] = $this->customer_model->recordingsekarang($id)->row();
        $data['title'] = 'Detail Pengiriman';

        $this->load->view('templates/customer_header', $data);
        $this->load->view('customer/detailpengiriman');
        $this->load->view('templates/admin_footer');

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
        $this->load->view('customer/edit_alamat');
		$this->load->view('templates/admin_footer');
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

        redirect('customer/detail_pengiriman/'.$id_product);  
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
        $data['order'] = $this->customer_model->getorder()->result();
        $data['title'] = 'Transaksi';

        $this->load->view('templates/customer_header', $data);
		$this->load->view('customer/order');
		$this->load->view('templates/admin_footer');

    }

    public function invoice($inv)
	{
        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

		$this->load->model('customer_model');
        $data['customer'] = $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array();
		$data['pemesanan'] = $this->customer_model->getById($inv)->row();
        $data['produk'] = $this->customer_model->getByIdproduk($inv)->result();
        
        $data['ttltbinv'] = $this->customer_model->ttltbinv($inv);
        $data['title'] = 'Invoice';
	
        $this->load->view('templates/customer_header', $data);
		$this->load->view('customer/invoice');
		$this->load->view('templates/admin_footer');
	}

    // Pembayaran
    public function pembayaran(){

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        
        $data['customer'] = $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array();
        $data['pembayaran'] = $this->customer_model->get_pembayaran()->result();
        $data['jumlah_bayar'] = $this->customer_model->jumlah_bayar();
        $data['ttltb'] = $this->customer_model->ttltb();
        $data['nopembayaran'] = $this->customer_model->pembayaran_no();
        $data['title'] = 'Pembayaran Tabungan Qurban';

        $this->load->view('templates/customer_header', $data);
		$this->load->view('customer/pembayaran');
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
            redirect('customer/pembayaran');
     
        }

    }

    public function detail_pembayaran($id) {

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        $data = array(

            'customer' => $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array(),
            'title' => 'Detail Pembayaran',
            'pembayaran' => $this->customer_model->detail_pembayaran($id)->row(),

        );

        $this->load->view('templates/customer_header', $data);
        $this->load->view('customer/detail_pembayaran');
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
            'investasi' => $this->customer_model->get_investasi()->result(),
            'title' =>  'Kemitraan Ternak',
            'noinvestasi' => $this->customer_model->investasi_no(),
            'ttlinvs' => $this->customer_model->ttlinvs(),
            'jmlinvs' => $this->customer_model->jmlinvs(),
            'ttlinvsjual' => $this->customer_model->ttlinvsjual(),
            'ttlinvsbeli' => $this->customer_model->ttlinvsbeli(),
            'proyeksi2' => $this->customer_model->proyeksi2()->result(),
            'bonusinves' => $this->customer_model->bonusinves()->row(),

        );

        $this->load->view('templates/customer_header', $data);
		$this->load->view('customer/investasi');
		$this->load->view('templates/admin_footer');

    }

    public function detailinvestasi($id) {

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        $data['customer'] = $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array();
        $data['detailinvestasi'] = $this->customer_model->detailinvestasi($id)->row();
        $data['produkinves'] = $this->customer_model->produkinves($id)->result();
        $data['bobotinves'] = $this->customer_model->bobotinves($id)->result();
        $data['pengeluaran'] = $this->customer_model->pengeluaraninves($id);
        $data['pemasukan'] = $this->customer_model->pemasukaninves($id);
        $data['pemasukaninves'] = $this->customer_model->get_pemasukaninves($id)->result();
        $data['sapiinves'] = $this->customer_model->sapiinves($id);
        $data['sapiinvessold'] = $this->customer_model->sapiinvessold($id);
        $data['proyeksiuntungjual'] = $this->customer_model->proyeksiuntungjual($id);
        $data['proyeksiuntungbeli'] = $this->customer_model->proyeksiuntungbeli($id);
        // $data['proyeksifeemarketing'] = $this->customer_model->proyeksifeemarketing($id)->result();
        $data['title'] = 'Detail Investasi';

        $this->load->view('templates/customer_header', $data);
        $this->load->view('customer/detail_investasi');
        $this->load->view('templates/admin_footer');

    }

    public function createinvestasi() {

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

            redirect('customer/investasi'); 
        } 
    }

    // Asuransi

    public function asuransi() {

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Silahkan Login Terlebih Dahulu </div>');
			redirect('auth');

        } 

        $data = array(

            'customer' => $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array(),
            'title' => 'Asuransi',
            'insiden' => $this->customer_model->get_insiden()->result(),
            'asuransi' => $this->customer_model->get_asuransi()->result(),
            'ttlasuransi' => $this->customer_model->ttlasuransi(),
            'ttlinsiden' => $this->customer_model->ttlinsiden(),

        );
        
        $this->load->view('templates/customer_header', $data);
        $this->load->view('customer/asuransi');
        $this->load->view('templates/admin_footer');

    }

    public function asuransi_detail($id) {

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Silahkan Login Terlebih Dahulu </div>');
			redirect('auth');

        } 

        $data = array(

            'customer' => $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array(),
            'title' => 'Detail Asuransi',
            'asuransi_detail' => $this->customer_model->asuransi_detail($id)->row(),
            'sapiasuransi' => $this->customer_model->sapiasuransi($id),
            'listsapiasuransi' => $this->customer_model->listsapiasuransi($id)->result(),

        );
        
        $this->load->view('templates/customer_header', $data);
        $this->load->view('customer/asuransi_detail');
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
            'insiden_detail' => $this->customer_model->insiden_detail($id)->row(),

        );
        
        $this->load->view('templates/customer_header', $data);
        $this->load->view('customer/insiden_detail');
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
            'dokumen' => $this->customer_model->detail_dokumen($id)->row(),

        );

        $this->load->view('templates/customer_header', $data);
        $this->load->view('customer/detail_dokumen');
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
            'dokumen' => $this->customer_model->get_dokumeninves()->result(),

        );

        $this->load->view('templates/customer_header', $data);
        $this->load->view('customer/dokumen_investasi');
		$this->load->view('templates/admin_footer');

    }

    public function dokumen_tabq(){

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        $data = array(
            
            'customer' => $this->db->get_where('customer', ['no_customer' => $this->session->userdata('no_customer')])->row_array(),
            'title' => 'Dokumen Tabungan Qurban',
            'dokumen' => $this->customer_model->get_dokumentabq()->result(),

        );

        $this->load->view('templates/customer_header', $data);
        $this->load->view('customer/dokumen_tabungan');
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
            'akun' => $this->customer_model->get_akun()->row(),

        );

        $this->load->view('templates/customer_header', $data);
        $this->load->view('customer/akun');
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
            'akun' => $this->customer_model->get_akun()->row(),

        );

        $this->load->view('templates/customer_header', $data);
        $this->load->view('customer/edit_akun');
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
            'akun' => $this->customer_model->get_akun()->row(),

        );

        $this->form_validation->set_rules('password_lama', 'Password Lama', 'required|trim');
        $this->form_validation->set_rules('password_baru', 'Password Baru', 'required|trim|min_length[3]|matches[password_baru2]');
        $this->form_validation->set_rules('password_baru2', 'Konfirmasi Password Baru', 'required|trim|min_length[3]|matches[password_baru]');

        if ($this->form_validation->run() == false) {

            $this->load->view('templates/customer_header', $data);
            $this->load->view('customer/edit_password');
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
            'akun' => $this->customer_model->get_akun()->row(),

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


}