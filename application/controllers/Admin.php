<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{
 
    public function __construct()
	{
		parent::__construct();
        $this->load->library('encryption');
		if ($this->session->userdata('username') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/admin');

        } 
        
        $this->load->helper('string');
        $this->load->model('Admin_model','admin_model');
        $this->load->model('Customer_model','customer_model');
        $this->load->model('Payment_model', 'payment_model');
        
	}

    public function index() {
        
            $data['user'] = $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array();
       
            $data['jmlstok'] = $this->admin_model->get_jmlstok();
            $data['jmlsold'] = $this->admin_model->get_jmlsold();
            $data['jmlmitra'] = $this->admin_model->get_jmlmitra();
            $data['jmlreseller'] = $this->admin_model->get_jmlreseller();


            $data['title'] = 'Dashboard Admin';
            $this->load->view('templates/admin_header', $data);
            $this->load->view('admin/index');
			$this->load->view('templates/admin_footer');
    }

    public function rangkuman() {
        
        $data['user'] = $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array();
   
        $data['jmlstokbogor'] = $this->admin_model->get_jmlstokbogor();
        $data['jmlsoldbogor'] = $this->admin_model->get_jmlsoldbogor();
        $data['ttlstokbogor'] = $this->admin_model->get_ttlstokbogor();

        $data['jmlstokbalibogor'] = $this->admin_model->get_jmlstokbalibogor();
        $data['jmlsoldbalibogor'] = $this->admin_model->get_jmlsoldbalibogor();
        $data['ttlstokbalibogor'] = $this->admin_model->get_ttlstokbalibogor();

        $data['jmlstokdepok'] = $this->admin_model->get_jmlstokdepok();
        $data['jmlsolddepok'] = $this->admin_model->get_jmlsolddepok();
        $data['ttlstokdepok'] = $this->admin_model->get_ttlstokdepok();

        $data['jmlstokbalidepok'] = $this->admin_model->get_jmlstokbalidepok();
        $data['jmlsoldbalidepok'] = $this->admin_model->get_jmlsoldbalidepok();
        $data['ttlstokbalidepok'] = $this->admin_model->get_ttlstokbalidepok();

        $data['jmlstok'] = $this->admin_model->get_jmlstok();
        $data['jmlsold'] = $this->admin_model->get_jmlsold();
        $data['ttlstok'] = $this->admin_model->get_ttlstok();

        $data['jmlstokbali'] = $this->admin_model->get_jmlstokbali();
        $data['jmlsoldbali'] = $this->admin_model->get_jmlsoldbali();
        $data['ttlstokbali'] = $this->admin_model->get_ttlstokbali();

        $data['jmlstokk'] = $this->admin_model->get_jmlstokk();
        $data['jmlsoldk'] = $this->admin_model->get_jmlsoldk();
        $data['ttlstokk'] = $this->admin_model->get_ttlstokk();

        $data['jmlstokd'] = $this->admin_model->get_jmlstokd();
        $data['jmlsoldd'] = $this->admin_model->get_jmlsoldd();
        $data['ttlstokd'] = $this->admin_model->get_ttlstokd();

        $data['ttlseluruhuangmasuk'] = $this->admin_model->ttlseluruhuangmasuk();
        $data['ttlseluruhuangmasukblmsold'] = $this->admin_model->ttlseluruhuangmasukblmsold();
        $data['ttlsudahdibayar'] = $this->admin_model->ttlsudahdibayar();

        $data['ttlseluruhhargabeli'] = $this->admin_model->ttlseluruhhargabeli();
        $data['ttlseluruhhargajual'] = $this->admin_model->ttlseluruhhargajual();

        $data['jmlkomisi'] = $this->admin_model->jmlkomisi()->result();

        $data['proyeksi2'] = $this->admin_model->proyeksi2()->result();

        $data['ttlinvsjual'] = $this->admin_model->ttlinvsjual();
        $data['ttlinvsbeli'] = $this->admin_model->ttlinvsbeli();

        $data['ttlinvestasi'] = $this->admin_model->ttlinvestasi();


        $data['title'] = 'Rangkuman nusaQu indonesia';

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/rangkuman');
        $this->load->view('templates/admin_footer');
    }

    // Product

    public function product(){
        
        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Produk',
            'product' => $this->admin_model->get_product()->result_array(),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/product_view');
		$this->load->view('templates/admin_footer');

    }

    public function product_add(){
        
        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tambah Produk',

            'mitrabisnis' => $this->admin_model->mitrabisnis()->result(),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/product_add');
		$this->load->view('templates/admin_footer');

    }

    public function filterpengiriman(){
        
        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Filter Pengiriman',
            'provinsi' => $this->admin_model->provinsi232()->result_array(),
            'kota' => $this->admin_model->kota232()->result_array(),
            'kecamatan' => $this->admin_model->kecamatan232()->result_array(),
            'kelurahan' => $this->admin_model->kelurahan232()->result_array(),
            'tanggal_kirim' => $this->admin_model->tanggal_kirim232()->result_array(),
            'sesikirim' => $this->admin_model->sesikirim232()->result_array(),
              'mitrabisnis' => $this->admin_model->mitrabisnis()->result(),


        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/filterpengiriman');
		$this->load->view('templates/admin_footer');

    }

    
    public function createproduct() {

        $this->load->library("upload");

        $config['upload_path']          = './assets/img/fotoproduct/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->upload->initialize($config);
        $this->upload->do_upload('foto1');
        $foto1 = $this->upload->data();
        $foto1 = $foto1['file_name'];

        $config['upload_path']          = './assets/img/fotoproduct/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG|webp';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->upload->initialize($config);
        $this->upload->do_upload('foto2');
        $foto2 = $this->upload->data();
        $foto2 = $foto2['file_name'];

        $config['upload_path']          = './assets/img/fotoproduct/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG|webp';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->upload->initialize($config);
        $this->upload->do_upload('foto3');
        $foto3 = $this->upload->data();
        $foto3 = $foto3['file_name'];

        $kode_unik = $this->input->post('kode_unik',TRUE);
        $nama_produk = $this->input->post('nama_produk',TRUE);
        $jenis_produk = $this->input->post('jenis_produk',TRUE);
        $deskripsi_produk = $this->input->post('deskripsi_produk',TRUE);
        $status_produk = $this->input->post('status_produk',TRUE);
        $kategori = $this->input->post('kategori',TRUE);
        $harga_beli = $this->input->post('harga_beli',TRUE);
        $harga_jual = $this->input->post('harga_jual',TRUE);
        $link_video = $this->input->post('link_video',TRUE);
        $bobot = $this->input->post('bobot',TRUE);
        $tgl_masuk = $this->input->post('tgl_masuk',TRUE);
        $sumber = $this->input->post('sumber',TRUE);
        $kode_mitra = $this->input->post('kode_mitra',TRUE);
        $no_kandang = $this->input->post('no_kandang',TRUE);
        $posisi_kandang = $this->input->post('posisi_kandang',TRUE);

        $data = array(

            'kode_unik' => $kode_unik,
            'nama_produk' => $nama_produk,
            'jenis_produk' => $jenis_produk,
            'deskripsi_produk' => $deskripsi_produk,
            'status_produk' => $status_produk,
            'kategori' => $kategori,
            'harga_beli' => $harga_beli,
            'harga_jual' => $harga_jual,
            'bobot' => $bobot,
            'tgl_masuk' => $tgl_masuk,
            'foto1' => $foto1,
            'foto2' => $foto2,
            'foto3' => $foto3,
            'link_video' => $link_video,
            'sumber' => $sumber,
            'kode_mitra' => $kode_mitra,
            'no_kandang' => $no_kandang,
            'posisi_kandang' => $posisi_kandang,

                
        );

        $this->db->insert('product', $data);

        redirect('admin/product');
        
    }


    public function edit_product($id) {

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Edit Product',
            'product' => $this->admin_model->editproduct($id)->row(),
        );
       
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/product_edit');
		$this->load->view('templates/admin_footer');

    }

    public function updateproduct() {

        $this->load->library("upload");

        $config['upload_path']          = './assets/img/fotoproduct/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->upload->initialize($config);
        $this->upload->do_upload('foto1');
        $foto1 = $this->upload->data();
        $foto1 = $foto1['file_name'];

        $config['upload_path']          = './assets/img/fotoproduct/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->upload->initialize($config);
        $this->upload->do_upload('foto2');
        $foto2 = $this->upload->data();
        $foto2 = $foto2['file_name'];

        $config['upload_path']          = './assets/img/fotoproduct/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->upload->initialize($config);
        $this->upload->do_upload('foto3');
        $foto3 = $this->upload->data();
        $foto3 = $foto3['file_name'];

        $id_product = $this->input->post('id_product',TRUE);

        $kode_unik = $this->input->post('kode_unik',TRUE);
        $nama_produk = $this->input->post('nama_produk',TRUE);
        $jenis_produk = $this->input->post('jenis_produk',TRUE);
        $deskripsi_produk = $this->input->post('deskripsi_produk',TRUE);
        $status_produk = $this->input->post('status_produk',TRUE);
        $kategori = $this->input->post('kategori',TRUE);
        $harga_beli = $this->input->post('harga_beli',TRUE);
        $harga_jual = $this->input->post('harga_jual',TRUE);
        $link_video = $this->input->post('link_video',TRUE);
        $bobot = $this->input->post('bobot',TRUE);
        $tgl_masuk = $this->input->post('tgl_masuk',TRUE);
        $no_kandang = $this->input->post('no_kandang',TRUE);
        $posisi_kandang = $this->input->post('posisi_kandang',TRUE);


        if (! $this->upload->do_upload('foto1') && ! $this->upload->do_upload('foto2') && ! $this->upload->do_upload('foto3')) {

            $data = array(

                'kode_unik' => $kode_unik,
                'nama_produk' => $nama_produk,
                'jenis_produk' => $jenis_produk,
                'deskripsi_produk' => $deskripsi_produk,
                'status_produk' => $status_produk,
                'kategori' => $kategori,
                'harga_beli' => $harga_beli,
                'harga_jual' => $harga_jual,
                'link_video' => $link_video,
                'bobot' => $bobot,
                'tgl_masuk' => $tgl_masuk,
                'no_kandang' => $no_kandang,
                'posisi_kandang' => $posisi_kandang,
                
            );
            
        } else {

            if (! $this->upload->do_upload('foto1')) {
                
                if (! $this->upload->do_upload('foto2')) {
                    
                    $data = array(

                        'kode_unik' => $kode_unik,
                        'nama_produk' => $nama_produk,
                        'jenis_produk' => $jenis_produk,
                        'deskripsi_produk' => $deskripsi_produk,
                        'status_produk' => $status_produk,
                        'kategori' => $kategori,
                        'harga_beli' => $harga_beli,
                        'harga_jual' => $harga_jual,
                        'link_video' => $link_video,
                        'bobot' => $bobot,
                        'tgl_masuk' => $tgl_masuk,
                        'no_kandang' => $no_kandang,
                        'foto3' => $foto3,
                        'posisi_kandang' => $posisi_kandang,

                    );

                } elseif (! $this->upload->do_upload('foto3')) {

                    $data = array(

                        'kode_unik' => $kode_unik,
                        'nama_produk' => $nama_produk,
                        'jenis_produk' => $jenis_produk,
                        'deskripsi_produk' => $deskripsi_produk,
                        'status_produk' => $status_produk,
                        'kategori' => $kategori,
                        'harga_beli' => $harga_beli,
                        'harga_jual' => $harga_jual,
                        'link_video' => $link_video,
                        'bobot' => $bobot,
                        'tgl_masuk' => $tgl_masuk,
                        'no_kandang' => $no_kandang,
                        'foto2' => $foto2,
                        'posisi_kandang' => $posisi_kandang,

                    );

                } else {
                    
                    $data = array(

                        'kode_unik' => $kode_unik,
                        'nama_produk' => $nama_produk,
                        'jenis_produk' => $jenis_produk,
                        'deskripsi_produk' => $deskripsi_produk,
                        'status_produk' => $status_produk,
                        'kategori' => $kategori,
                        'harga_beli' => $harga_beli,
                        'harga_jual' => $harga_jual,
                        'link_video' => $link_video,
                        'bobot' => $bobot,
                        'tgl_masuk' => $tgl_masuk,
                        'no_kandang' => $no_kandang,
                        'foto3' => $foto3,
                        'foto2' => $foto2,
                        'posisi_kandang' => $posisi_kandang,

                    );

                }

            } elseif (! $this->upload->do_upload('foto2')) {
                
                if (! $this->upload->do_upload('foto1')) {
                    
                    $data = array(

                        'kode_unik' => $kode_unik,
                        'nama_produk' => $nama_produk,
                        'jenis_produk' => $jenis_produk,
                        'deskripsi_produk' => $deskripsi_produk,
                        'status_produk' => $status_produk,
                        'kategori' => $kategori,
                        'harga_beli' => $harga_beli,
                        'harga_jual' => $harga_jual,
                        'link_video' => $link_video,
                        'link_video' => $link_video,
                        'bobot' => $bobot,
                        'tgl_masuk' => $tgl_masuk,
                        'no_kandang' => $no_kandang,
                        'foto3' => $foto3,
                        'posisi_kandang' => $posisi_kandang,

                    );

                } elseif (! $this->upload->do_upload('foto3')) {

                    $data = array(

                        'kode_unik' => $kode_unik,
                        'nama_produk' => $nama_produk,
                        'jenis_produk' => $jenis_produk,
                        'deskripsi_produk' => $deskripsi_produk,
                        'status_produk' => $status_produk,
                        'kategori' => $kategori,
                        'harga_beli' => $harga_beli,
                        'harga_jual' => $harga_jual,
                        'link_video' => $link_video,
                        'bobot' => $bobot,
                        'tgl_masuk' => $tgl_masuk,
                        'no_kandang' => $no_kandang,
                        'foto1' => $foto1,
                        'link_video' => $link_video,
                        'posisi_kandang' => $posisi_kandang,

                    );

                } else {
                    
                    $data = array(

                        'kode_unik' => $kode_unik,
                        'nama_produk' => $nama_produk,
                        'jenis_produk' => $jenis_produk,
                        'deskripsi_produk' => $deskripsi_produk,
                        'status_produk' => $status_produk,
                        'kategori' => $kategori,
                        'harga_beli' => $harga_beli,
                        'harga_jual' => $harga_jual,
                        'link_video' => $link_video,
                        'bobot' => $bobot,
                        'tgl_masuk' => $tgl_masuk,
                        'no_kandang' => $no_kandang,
                        'foto3' => $foto3,
                        'foto1' => $foto1,
                        'link_video' => $link_video,
                        'posisi_kandang' => $posisi_kandang,

                    );

                }

            } elseif (! $this->upload->do_upload('foto3')) {
                
                if (! $this->upload->do_upload('foto1')) {
                    
                    $data = array(

                        'kode_unik' => $kode_unik,
                        'nama_produk' => $nama_produk,
                        'jenis_produk' => $jenis_produk,
                        'deskripsi_produk' => $deskripsi_produk,
                        'status_produk' => $status_produk,
                        'kategori' => $kategori,
                        'harga_beli' => $harga_beli,
                        'harga_jual' => $harga_jual,
                        'link_video' => $link_video,
                        'link_video' => $link_video,
                        'bobot' => $bobot,
                        'tgl_masuk' => $tgl_masuk,
                        'no_kandang' => $no_kandang,
                        'foto2' => $foto2,
                        'posisi_kandang' => $posisi_kandang,

                    );

                } elseif (! $this->upload->do_upload('foto2')) {

                    $data = array(

                        'kode_unik' => $kode_unik,
                        'nama_produk' => $nama_produk,
                        'jenis_produk' => $jenis_produk,
                        'deskripsi_produk' => $deskripsi_produk,
                        'status_produk' => $status_produk,
                        'kategori' => $kategori,
                        'harga_beli' => $harga_beli,
                        'harga_jual' => $harga_jual,
                        'link_video' => $link_video,
                        'link_video' => $link_video,
                        'bobot' => $bobot,
                        'tgl_masuk' => $tgl_masuk,
                        'no_kandang' => $no_kandang,
                        'foto1' => $foto1,
                        'posisi_kandang' => $posisi_kandang,

                    );

                } else {
                    
                    $data = array(

                        'kode_unik' => $kode_unik,
                        'nama_produk' => $nama_produk,
                        'jenis_produk' => $jenis_produk,
                        'deskripsi_produk' => $deskripsi_produk,
                        'status_produk' => $status_produk,
                        'kategori' => $kategori,
                        'harga_beli' => $harga_beli,
                        'harga_jual' => $harga_jual,
                        'link_video' => $link_video,
                        'link_video' => $link_video,
                        'bobot' => $bobot,
                        'tgl_masuk' => $tgl_masuk,
                        'no_kandang' => $no_kandang,
                        'foto2' => $foto2,
                        'foto1' => $foto1,
                        'posisi_kandang' => $posisi_kandang,

                    );

                }

            } else {

                $data = array(

                    'kode_unik' => $kode_unik,
                    'nama_produk' => $nama_produk,
                    'jenis_produk' => $jenis_produk,
                    'deskripsi_produk' => $deskripsi_produk,
                    'status_produk' => $status_produk,
                    'kategori' => $kategori,
                    'harga_beli' => $harga_beli,
                    'harga_jual' => $harga_jual,
                    'link_video' => $link_video,
                    'bobot' => $bobot,
                    'tgl_masuk' => $tgl_masuk,
                    'no_kandang' => $no_kandang,
                    'foto2' => $foto2,
                    'foto1' => $foto1,
                    'foto3' => $foto3,
                    'posisi_kandang' => $posisi_kandang,

                );
            }
        }

        $where = array(
            'id_product' => $id_product
        );

        $this->db->where($where);
        $this->db->update('product',$data);

        redirect('admin/product');
        
    }

    public function product_detail($id) {

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Detail Produk',
            'product' => $this->admin_model->detailproduct($id)->row(),
            'bobotproduct' => $this->admin_model->bobotproduct($id)->result(),
            
        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/product_detail');
        $this->load->view('templates/admin_footer');

    }
    
     public function delete_customer() {
    $konfirmasi = $this->input->post('konfirmasi_hapus');
    $id = $this->input->post('id_customer');
    
    // Validasi konfirmasi text
    if ($konfirmasi !== 'SIAP HAPUS') {
        $response = array(
            'status' => 'error',
            'message' => 'Konfirmasi tidak sesuai! Ketik "SIAP HAPUS" untuk melanjutkan.'
        );
    } else {
        // Check if customer exists
        $customer = $this->admin_model->get_customer_by_id($id);
        
        if (!$customer) {
            $response = array(
                'status' => 'error',
                'message' => 'Data customer tidak ditemukan!'
            );
        } else {
            // Proceed with deletion
            if ($this->admin_model->delete_customer($id)) {
                $response = array(
                    'status' => 'success',
                    'message' => 'Data customer berhasil dihapus!'
                );
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'Gagal menghapus data customer!'
                );
            }
        }
    }
    
    echo json_encode($response);
}

    public function hapusproduct($id) {

        $where = array('id_product' => $id);
        $this->admin_model->hapusproduct($where);
        redirect('admin/product');
		
    }
    
     public function hapus_alamat($kode) {

        $where = array('id_alamat' => $kode);
        $this->admin_model->hapusalamat($where);

        redirect('admin/alamat');
		
    }


    // Data Timbangan

    public function timbangan(){

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Timbangan',
            'timbangan' => $this->admin_model->get_timbangan()->result(),

        );
       
        $data['title'] = 'Penimbangan';
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/penimbangan');
		$this->load->view('templates/admin_footer');

    }

    public function createtimbangan() {

        $id_product = $this->input->post('id_product',TRUE);
        $bulan = $this->input->post('bulan',TRUE);
        $bobot_timbangan = $this->input->post('bobot_timbangan',TRUE);

        $data = array(

            'id_product' => $id_product,
            'bulan' => $bulan,
            'bobot_timbangan' => $bobot_timbangan,
            
        );

        $this->db->insert('timbangan', $data);

        redirect('admin/timbangan');

    }

    public function edit_timbangan($id) {

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Edit Timbangan',
            'timbangan' => $this->admin_model->edittimbangan($id)->row(),
        );
       
        $data['title'] = 'Edit Timbangan';
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/penimbangan_edit');
		$this->load->view('templates/admin_footer');

    }

    public function updatetimbangan() {

        $id_timbangan = $this->input->post('id_timbangan',TRUE);
        $bulan = $this->input->post('bulan',TRUE);
        $bobot_timbangan = $this->input->post('bobot_timbangan',TRUE);

        $data = array(

            'bulan' => $bulan,
            'bobot_timbangan' => $bobot_timbangan,
            
        );

        $where = array(
            'id_timbangan' => $id_timbangan
        );

        $this->db->where($where);
        $this->db->update('timbangan',$data);

        redirect('admin/timbangan');  
    }

    public function hapustimbangan($id) {

        $where = array('id_timbangan' => $id);
        $this->admin_model->hapustimbangan($where);
        redirect('admin/timbangan');
		
    }

    // Data Qr Code

    public function qrcode(){
        
        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'QR Code Produk',
            'qr_list' => $this->admin_model->fetch_datas2(),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/qrcode');
		$this->load->view('templates/admin_footer');

    }

    public function scanqr(){

         $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => ' Scan QR Code Produk',

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/scanqr');
		$this->load->view('templates/admin_footer');

    }

    public function cek_id() {

        $result_code = $this->input->post('id_karyawan');
        $id_product = substr($result_code,34);

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => ' Scan QR Code Produk',

        );

        $user = $this->db->get_where('product', ['id_product' => $id_product])->row_array();

        $data['idproduk'] = $id_product;
        $data['nq'] = $user['kode_unik'];


        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/tambah_recording');
		$this->load->view('templates/admin_footer');

    }

    function qradd_data()
	{
        /* Generate QR Code */
        $data = $this->input->post('content');
        $qr   = $this->generate_qrcode($data);

        /* Add Data */
        if($this->admin_model->insert_qrdata($qr)) {

            redirect('admin/qrcode');

        } else {

            redirect('admin/qrcode');

        }

        redirect('/');

    }

    function generate_qrcode($data)
	{
        /* Load QR Code Library */
        $this->load->library('ciqrcode');
        
        /* Data */
        $hex_data   = bin2hex($data);
        $save_name  = $hex_data.'.png';

        /* QR Code File Directory Initialize */
        $dir = 'assets/media/qrcode/';
        if (!file_exists($dir)) {
            mkdir($dir, 0775, true);
        }

        /* QR Configuration  */
        $config['cacheable']    = true;
        $config['imagedir']     = $dir;
        $config['quality']      = true;
        $config['size']         = '1024';
        $config['black']        = array(255,255,255);
        $config['white']        = array(255,255,255);
        $this->ciqrcode->initialize($config);
  
        $li = 'https://app.nusaqu.id/data/detail/';
        /* QR Data  */
        $params['data']     = $li. $data;
        $params['level']    = 'L';
        $params['size']     = 10;
        $params['savename'] = FCPATH.$config['imagedir']. $save_name;
        
        $this->ciqrcode->generate($params);

        /* Return Data */
        $return = array(

            'id_product' => $data,
            'content' => $li. $data,
            'file'    => $dir. $save_name

        );
        
        return $return;
    }

    // Data Mitra Bisnis

    public function mitra_bisnis(){

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Mitra Bisnis',
            'mitra_bisnis' => $this->admin_model->get_mitrabisnis()->result(),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/mitra_bisnis');
		$this->load->view('templates/admin_footer');

    }

    public function tambah_mitrabisnis() {

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tambah Mitra Bisnis',

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/mitrabisnis_tambah');
		$this->load->view('templates/admin_footer');

    }

    public function createmitrabisnis() {

        date_default_timezone_set('Asia/Jakarta');

        $sql = "SELECT MAX(MID(kode_mitra,10,4)) AS kode_mitra
                FROM mitra_bisnis
                WHERE MID(kode_mitra,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {

            $row = $query->row();
            $n = ((int)$row->kode_mitra) + 1;
            $no = sprintf("%'.04d", $n);

        } else {

            $no = "0001";

        }
        
        $kode_mitra = "BNS".date('ymd').$no;

        $this->load->library("upload");

        $config['upload_path']          = './assets/img/profile/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->upload->initialize($config);
        $this->upload->do_upload('logo_mitra');
        $logo_mitra = $this->upload->data();
        $logo_mitra = $logo_mitra['file_name'];

        $config['upload_path']          = './assets/img/profile/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->upload->initialize($config);
        $this->upload->do_upload('foto_mitra');
        $foto_mitra = $this->upload->data();
        $foto_mitra = $foto_mitra['file_name'];

        $config['upload_path']          = './assets/img/profile/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->upload->initialize($config);
        $this->upload->do_upload('foto_mitra2');
        $foto_mitra2 = $this->upload->data();
        $foto_mitra2 = $foto_mitra2['file_name'];

        $config['upload_path']          = './assets/img/profile/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->upload->initialize($config);
        $this->upload->do_upload('foto_mitra3');
        $foto_mitra3 = $this->upload->data();
        $foto_mitra3 = $foto_mitra3['file_name'];

        $nama_mitra = $this->input->post('nama_mitra',TRUE);
        $alamat_mitra = $this->input->post('alamat_mitra',TRUE);
        $no_mitra = $this->input->post('no_mitra',TRUE);
        $password_mitra = password_hash($this->input->post('password_mitra'),PASSWORD_DEFAULT);

        $data = array(

            'kode_mitra' => $kode_mitra,
            'nama_mitra' => $nama_mitra,
            'alamat_mitra' => $alamat_mitra,
            'no_mitra' => $no_mitra,
            'password_mitra' => $password_mitra,
            'logo_mitra' => $logo_mitra,
            'foto_mitra' => $foto_mitra,
            'foto_mitra2' => $foto_mitra2,
            'foto_mitra3' => $foto_mitra3,
                
        );

        $this->db->insert('mitra_bisnis', $data);

        $role_id = 1;

        $data2 = array(

            'nama' => $nama_mitra,
            'no_auth' => $no_mitra,
            'password' => $password_mitra,
            'role_id' => $role_id,
            'kode_mitra' => $kode_mitra,
                
        );

        $this->db->insert('auth_mitrabisnis', $data2);

        redirect('admin/mitra_bisnis');
        
    }

    // Data Mitra

    public function mitra(){

        $this->load->library('encryption');
        $user = $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array();

        $this->db->select('id_customer, kode_mitra, nama_customer, no_customer, email_customer');
        $this->db->select('CASE WHEN password IS NULL THEN 0 ELSE 1 END AS has_account', FALSE);
        $mitra = $this->db->get('customer')->result();

        $data = array(
            'user' => $user,
            'title' => 'Mitra',
            'mitra' => $mitra,
            'password' => $this->admin_model->password_mitra(),
            'kode_mitra' => $this->admin_model->kode_mitra(),
        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/mitra');
		$this->load->view('templates/admin_footer');

    }
    
    private function _respond_mitra_json($payload, $statusCode = 200)
    {
        set_status_header($statusCode);
        $this->output->set_content_type('application/json');
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        $this->output->set_header('Pragma: no-cache');
        $this->output->set_output(json_encode($payload));
    }

    public function get_customer_initial_password()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            $this->_respond_mitra_json(array(
                'status' => 'error',
                'message' => 'Metode permintaan tidak diizinkan.'
            ), 405);
            return;
        }

        $customerId = $this->input->post('id_customer', TRUE);
        if (!is_scalar($customerId) || !ctype_digit((string) $customerId) || (int) $customerId < 1) {
            $this->_respond_mitra_json(array(
                'status' => 'error',
                'message' => 'Data akun tidak valid.'
            ), 400);
            return;
        }

        $customer = $this->db
            ->select('plain_password')
            ->where('id_customer', (int) $customerId)
            ->where('password IS NOT NULL', NULL, FALSE)
            ->limit(1)
            ->get('customer')
            ->row_array();

        if (!$customer || empty($customer['plain_password'])) {
            $this->_respond_mitra_json(array(
                'status' => 'error',
                'message' => 'Kata sandi awal tidak tersedia untuk akun ini.'
            ), 404);
            return;
        }

        $password = $this->encryption->decrypt($customer['plain_password']);
        if (!is_string($password) || $password === '') {
            log_message('error', 'Unable to decrypt an initial customer password.');
            $this->_respond_mitra_json(array(
                'status' => 'error',
                'message' => 'Kata sandi awal tidak dapat dibuka.'
            ), 500);
            return;
        }

        $this->_respond_mitra_json(array(
            'status' => 'success',
            'password' => $password
        ));
    }

    public function get_editcustomer() {
        $id = $this->input->post('id');
        $data = $this->admin_model->get_customer_by_id($id);
        echo json_encode($data);
    }
    
    // Update customer
    public function update_customer() {
    // Set validation rules
    $this->form_validation->set_rules('nama_customer', 'Nama Customer', 'required|min_length[3]|max_length[100]');
    $this->form_validation->set_rules('no_customer', 'No. Telepon', 'required|numeric|min_length[10]|max_length[15]');
    
    // Password validation - optional (only if filled)
    if (!empty($this->input->post('password_customer'))) {
        $this->form_validation->set_rules('password_customer', 'Password', 'min_length[6]|max_length[50]');
    }
    
    // Set custom error messages
    $this->form_validation->set_message('required', '{field} harus diisi');
    $this->form_validation->set_message('min_length', '{field} minimal {param} karakter');
    $this->form_validation->set_message('max_length', '{field} maksimal {param} karakter');
    $this->form_validation->set_message('numeric', '{field} harus berupa angka');
    
    if ($this->form_validation->run() == FALSE) {
        $response = array(
            'status' => 'error',
            'message' => validation_errors()
        );
    } else {
        $id = $this->input->post('id_customer');
        $phone = $this->input->post('no_customer');
        
        // Check if phone already exists (excluding current customer)
        if ($this->admin_model->check_phone_exists($phone, $id)) {
            $response = array(
                'status' => 'error',
                'message' => 'No. Telepon sudah digunakan oleh customer lain!'
            );
        } else {
            // Prepare base data
            $data = array(
                'nama_customer' => ucwords(strtolower($this->input->post('nama_customer'))),
                'no_customer' => $this->input->post('no_customer'),
                'email_customer' => strtolower($this->input->post('email_customer')),
                'alamat' => $this->input->post('alamat')
            );
            
            // Update password only if provided
            $password = $this->input->post('password_customer');
            if (!empty($password)) {
                $data['password'] = password_hash($password, PASSWORD_DEFAULT);
            }
            
            if ($this->admin_model->update_customer($id, $data)) {
                $response = array(
                    'status' => 'success',
                    'message' => 'Data customer berhasil diupdate!'
                );
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'Gagal update data customer!'
                );
            }
        }
    }
    
    echo json_encode($response);
}

   
	public function soppanduan() {
    $data = array(
        'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
        'title' => 'Sop & Panduan',
        'password' => $this->admin_model->password_mitra(),
        'kode_mitra' => $this->admin_model->kode_mitra(),
        'sop_panduan' => $this->admin_model->get_all_sop_panduan(), // Mengambil semua data sop_panduan
    );

    $this->load->view('templates/admin_header', $data);
    $this->load->view('admin/soppanduan', $data);
    $this->load->view('templates/admin_footer');
}


// Fungsi untuk membuat data sop_panduan baru
public function create_soppanduan() {
    $data = [
        'title' => $this->input->post('title'),
        'description' => $this->input->post('description'),
		'category' => $this->input->post('category'),
        'link' => $this->input->post('link')
    ];

    $this->admin_model->create_sop_panduan($data);
    redirect('admin/soppanduan');
}

// Fungsi untuk memperbarui data sop_panduan
public function update_soppanduan($id) {
    $data = [
        'title' => $this->input->post('title'),
        'description' => $this->input->post('description'),
        'category' => $this->input->post('category'),
		  'link' => $this->input->post('link')
    ];

    $this->admin_model->update_sop_panduan($id, $data);
    redirect('admin/soppanduan');
}

    // Fungsi untuk menghapus data sop_panduan
    public function delete_soppanduan($id) {
        $this->admin_model->delete_sop_panduan($id);
        redirect('admin/soppanduan');
    }

    public function createmitra() {

        $nama_customer = $this->input->post('nama_customer',TRUE);
        $kode_mitra = $this->admin_model->kode_mitra();
        $no_customer = $this->input->post('no_customer',TRUE);
        $email_customer = $this->input->post('email_customer',TRUE);
        $alamat = $this->input->post('alamat',TRUE);
        $password = password_hash($this->input->post('password'),PASSWORD_DEFAULT);

        $no_customervalid = $this->db->get_where('customer', ['no_customer' => $no_customer])->row_array();

		if ($no_customervalid) {

			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Nomor Telfon Sudah Terdaftar </div>');

			redirect('admin/mitra');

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
            redirect('admin/mitra');
        } else {
            $this->db->insert('customer', $data);
            $this->_sendEmail();
            redirect('admin/mitra');
            
        }
    }

    }

    private function _sendEmail() {

		$config = [

			'protocol' => 'smtp',
			'smtp_host' => $this->config->item('smtp_admin_host'),
			'smtp_user' => $this->config->item('smtp_admin_user'),
			'smtp_pass' => $this->config->item('smtp_admin_pass'),
			'smtp_port' => 465,
			'mailtype' => 'html',
			'charset' => 'utf-8',
			'newline' => "\r\n"
		];

		$this->load->library('email', $config);
		$this->email->initialize($config);

		$this->email->from('nusasentosafarmcom@gmail.com', 'Nusa Sentosa Farm');
		$this->email->to($this->input->post('email_customer'));

		$this->email->subject('Daftar Mitra');
		$this->email->message('Selamat Datang Di Nusaqu <br /><br />

        Terima Kasih Sudah Menjadi Mitra Kami<br />
        Silahkan Login Ke Website Member Area Anda<br /><br />
        
        Link Login : https://app.nusaqu.id/<br /><br />
        
        Untuk Login :<br />
        No HP / Email Yang Di Daftarkan<br />
        Password : '. $password = $this->input->post('password') . ' <br /><br />
        
        Terima Kasih');
      

		if ($this->email->send()) {

			return true;
			
		} else {

			echo $this->email->print_debugger();
			die;
		}
	}

    // Pembayaran

    function get_pembayaran(){

        $data = $this->admin_model->get_pembayaran()->result();
        echo json_encode($data);

    }

    public function pembayaran(){

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Pembayaran',
            'pembayaran' => $this->admin_model->get_pembayaran()->result(),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/pembayaran');
		$this->load->view('templates/admin_footer');

    }

    public function rekappembayaran(){

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Rekap Pembayaran',
            'mitra' => $this->admin_model->get_mitra()->result(),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/rekappembayaran');
		$this->load->view('templates/admin_footer');

    }

    public function reqpembayaran(){

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Request Pembayaran',
            'reqpembayaran' => $this->admin_model->get_reqpembayaran()->result(),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/reqpembayaran');
		$this->load->view('templates/admin_footer');

    }

    function pembayaran_add(){

        $data = array(
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tambah Pembayaran',
            // 'nopembayaran' => $this->admin_model->pembayaran_no(),

        );

        $this->load->view('templates/admin_header', $data);
		$this->load->view('admin/pembayaran_add');
		$this->load->view('templates/admin_footer');

    }



    function getDataCs() {

        $search = $this->input->post('search');
        $results = $this->admin_model->getDataCs($search);
        $selectajax = array();
        foreach ($results as $row) {
                $selectajax[] = array(
                    'id' => $row['id_customer'],
                    'text' => "Kode Mitra : " . $row['kode_mitra'] . " | Nama : " . $row['nama_customer'] . " | No Telfon : " . $row['no_customer'],
                );

                $this->output->set_content_type('application/json')->set_output(json_encode($selectajax));
        }
    }

    public function createpembayaran2() {

        date_default_timezone_set('Asia/Jakarta');

        $sql = "SELECT MAX(MID(no_pembayaran,10,4)) AS no_pembayaran
                FROM pembayaran
                WHERE MID(no_pembayaran,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $row = $query->row();
            $n = ((int)$row->no_pembayaran) + 1;
            $no = sprintf("%'.04d", $n);
        } else {
            $no = "0001";
        }
        
        $no_pembayaran2 = "BYR".date('ymd').$no;

        $config['upload_path']          = './assets/img/buktitransfer/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->load->library('upload', $config);

        if ( ! $this->upload->do_upload('bukti_pembayaran')) {

            $no_pembayaran = $no_pembayaran2;
            $id_customer = $this->input->post('id_customer',TRUE);
            $rekening = $this->input->post('rekening',TRUE);
            $banyakuang = $this->input->post('banyakuang',TRUE);
            $jumlah = $this->input->post('jumlah',TRUE);
            $keterangan = $this->input->post('keterangan',TRUE);
            $tgl_pembayaran = $this->input->post('tgl_pembayaran',TRUE);
            $status = $this->input->post('status',TRUE);

            $data = array(

                'no_pembayaran' => $no_pembayaran,
                'id_customer' => $id_customer,
                'rekening' => $rekening,
                'banyakuang' => $banyakuang,
                'jumlah' => $jumlah,
                'keterangan' => $keterangan,
                'tgl_pembayaran' => $tgl_pembayaran,
                'status' => $status,
                
            );

            $this->db->insert('pembayaran', $data);

            redirect('admin/pembayaran');

        } else {

            $bukti_pembayaran = $this->upload->data();
            $bukti_pembayaran = $bukti_pembayaran['file_name'];

            $no_pembayaran = $no_pembayaran2;
            $id_customer = $this->input->post('id_customer',TRUE);
            $rekening = $this->input->post('rekening',TRUE);
            $banyakuang = $this->input->post('banyakuang',TRUE);
            $jumlah = $this->input->post('jumlah',TRUE);
            $keterangan = $this->input->post('keterangan',TRUE);
            $tgl_pembayaran = $this->input->post('tgl_pembayaran',TRUE);
            $status = $this->input->post('status',TRUE);

            $data = array(

                'no_pembayaran' => $no_pembayaran,
                'id_customer' => $id_customer,
                'rekening' => $rekening,
                'banyakuang' => $banyakuang,
                'jumlah' => $jumlah,
                'keterangan' => $keterangan,
                'bukti_pembayaran' => $bukti_pembayaran,
                'tgl_pembayaran' => $tgl_pembayaran,
                'status' => $status,
                
            );

            $this->db->insert('pembayaran', $data);

            redirect('admin/pembayaran');

               
        }

    }

    public function detail_pembayaran($id) {
        $data = array(

            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Detail Pembayaran',
            'pembayaran' => $this->admin_model->detail_pembayaran($id)->row(),
            'jumlah_bayar' => $this->admin_model->jumlah_bayar($id),
            'ttltb' => $this->admin_model->ttltb($id),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/detail_pembayaran');
        $this->load->view('templates/admin_footer');

    }

    public function hapuspembayaran($id) {

        $where = array('id_pembayaran' => $id);
        $this->admin_model->hapuspembayaran($where);
        redirect('admin/pembayaran');
		
    }

    public function edit_pembayaran($id) {

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Edit Pembayaran',
            'pembayaran' => $this->admin_model->editpembayaran($id)->row(),
        );
       
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/pembayaran_edit');
		$this->load->view('templates/admin_footer');

    }

    public function update_pembayaran(){
        
        $config['upload_path']          = './assets/img/buktitransfer/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->load->library('upload', $config);

        if ( ! $this->upload->do_upload('bukti_pembayaran')) {

            $id_pembayaran = $this->input->post('id_pembayaran',TRUE);
            $rekening = $this->input->post('rekening',TRUE);
            $banyakuang = $this->input->post('banyakuang',TRUE);
            $jumlah = $this->input->post('jumlah',TRUE);
            $keterangan = $this->input->post('keterangan',TRUE);
            $tgl_pembayaran = $this->input->post('tgl_pembayaran',TRUE);
            

            $data = array(

        
                'rekening' => $rekening,
                'banyakuang' => $banyakuang,
                'jumlah' => $jumlah,
                'keterangan' => $keterangan,
                'tgl_pembayaran' => $tgl_pembayaran,
                
                
            );

        } else {

            $bukti_pembayaran = $this->upload->data();
            $bukti_pembayaran = $bukti_pembayaran['file_name'];

            $id_pembayaran = $this->input->post('id_pembayaran',TRUE);
            $rekening = $this->input->post('rekening',TRUE);
            $banyakuang = $this->input->post('banyakuang',TRUE);
            $jumlah = $this->input->post('jumlah',TRUE);
            $keterangan = $this->input->post('keterangan',TRUE);
            $tgl_pembayaran = $this->input->post('tgl_pembayaran',TRUE);
            

            $data = array(

        
                'rekening' => $rekening,
                'banyakuang' => $banyakuang,
                'jumlah' => $jumlah,
                'keterangan' => $keterangan,
                'bukti_pembayaran' => $bukti_pembayaran,
                'tgl_pembayaran' => $tgl_pembayaran,
                
                
            );

            
        }

        $where = array(
            'id_pembayaran' => $id_pembayaran
        );

        $this->db->where($where);
        $this->db->update('pembayaran',$data);

        redirect('admin/pembayaran');

    }

    //pembayaran faspay SENC cek
    public function get_status_pembayaran_customer(){
        $customer = $this->input->post('customer',TRUE);

        //ambil data di model get_payment_by_no
        $data = $this->payment_model->get_payment_by_no($customer);

        return $data;
    }

    public function get_status_pembayaran_no(){
        $no_pembayaran = $this->input->post('no_pembayaran',TRUE);

        //ambil data di model get_payment_by_no
        $data = $this->payment_model->get_payment_by_no($no_pembayaran);

        return $data;
    }

    public function faspay(){
        $no_pembayaran = $this->input->post('no_pembayaran',TRUE);

        $mutasi = $this->payment_model->get_all_payments()->result();

        $total = array_reduce($mutasi, function($carry, $row) {
            if ($row->status == 1) {
            $carry['diterima'] += (float)$row->jumlah;
            } elseif ($row->status == 4) {
            $carry['pending'] += (float)$row->jumlah;
            }
            return $carry;
        }, ['diterima' => 0, 'pending' => 0]);

        $data = array(
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Data Mutasi Faspay',
            'pembayaran' => $mutasi,
            'total_dana_diterima' => $total['diterima'],
            'total_dana_pending' => $total['pending'],

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/pembayaran_faspay');
		$this->load->view('templates/admin_footer');
    }

    public function detail_pembayaran_faspay($id) {
        $data = array(

            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Detail Pembayaran',
            'pembayaran' => $this->admin_model->detail_pembayaran($id)->row(),
            'jumlah_bayar' => $this->admin_model->jumlah_bayar($id),
            'ttltb' => $this->admin_model->ttltb($id),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/detail_pembayaran_faspay');
        $this->load->view('templates/admin_footer');

    }


    public function setuju($id) {

        $status = 1;

        $data = array(
            'status' => $status,
        );

        $where = array(
            'id_pembayaran' => $id
        );

        $this->db->where($where);
		$this->db->update('pembayaran',$data);

        redirect('admin/reqpembayaran');
    }

    public function tolak($id) {

        $status = 3;

        $data = array(
            'status' => $status,
        );

        $where = array(
            'id_pembayaran' => $id
        );

        $this->db->where($where);
		$this->db->update('pembayaran',$data);

        redirect('admin/reqpembayaran');
    }

    // Investasi

    public function investasi(){

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Investasi',
            'investasi' => $this->admin_model->get_investasi()->result(),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/investasi');
		$this->load->view('templates/admin_footer');

    }
    
    public function updateinvestasi() {
    date_default_timezone_set('Asia/Jakarta');

        // Konfigurasi upload
        $config['upload_path']          = './assets/img/buktitransfer/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->load->library('upload', $config);

        // Ambil data dari form
       
        $banyakuang_investasi = $this->input->post('banyakuang_investasi', TRUE);
        $jumlah_investasi     = str_replace(['.', ','], '', $this->input->post('jumlah_investasi', TRUE));
        $metode = $this->input->post('metode', TRUE);
        $keterangan = $this->input->post('keterangan', TRUE);
        $tgl_investasi = $this->input->post('tgl_investasi', TRUE);
        $status = $this->input->post('status', TRUE);
        $id_investasi = $this->input->post('id_investasi', TRUE);

        // Jika tidak upload bukti baru
        if (!$this->upload->do_upload('bukti_investasi')) {
            $data = array(
              
                'banyakuang_investasi' => $banyakuang_investasi,
                'jumlah_investasi' => $jumlah_investasi,
                'metode' => $metode,
                'keterangan' => $keterangan,
                'tgl_investasi' => $tgl_investasi,
                'status' => $status,
            );
        } else {
            // Jika ada upload bukti baru
            $bukti_investasi = $this->upload->data('file_name');

            // Hapus bukti lama jika ada
            $old = $this->db->get_where('investasi', ['id_investasi' => $id_investasi])->row();
            if ($old && !empty($old->bukti_investasi) && file_exists('./assets/img/buktitransfer/' . $old->bukti_investasi)) {
                unlink('./assets/img/buktitransfer/' . $old->bukti_investasi);
            }

            $data = array(
              
                'banyakuang_investasi' => $banyakuang_investasi,
                'jumlah_investasi' => $jumlah_investasi,
                'metode' => $metode,
                'keterangan' => $keterangan,
                'tgl_investasi' => $tgl_investasi,
                'bukti_investasi' => $bukti_investasi,
                'status' => $status,
            );
        }

        // Update ke database
        $this->db->where('id_investasi', $id_investasi);
        $this->db->update('investasi', $data);

    redirect('admin/investasi/'.$id_investasi);
    }
    
      public function edit_investasi($id) {

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Edit Investasi',
            'investasi' => $this->admin_model->editinvestasi($id)->row(),
        );
       
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/investasi_edit');
		$this->load->view('templates/admin_footer');

    }

    public function hapusinvestasi($id) {

        $where = array('id_investasi' => $id);
        $this->admin_model->hapusinvestasi($where);

        $where = array('id_investasi' => $id);
        $this->admin_model->hapusiteminvestasi($where);

        redirect('admin/investasi');
		
    }

    public function hapuspemesanan($invoice = null) {
        if (empty($invoice)) {
            show_404();
            return;
        }
    
        $success = $this->admin_model->hapuspemesanan_lengkap($invoice);
    
        if (!$success) {
            $this->session->set_flashdata('error', 'Gagal menghapus pemesanan, silakan coba lagi.');
        }
    
        redirect('pemesanan');
    }

    public function createinvestasi() {

        date_default_timezone_set('Asia/Jakarta');

        $sql = "SELECT MAX(MID(kode_investasi,10,4)) AS kode_investasi
                FROM investasi
                WHERE MID(kode_investasi,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $row = $query->row();
            $n = ((int)$row->kode_investasi) + 1;
            $no = sprintf("%'.04d", $n);
        } else {
            $no = "0001";
        }
        
        $kode_investasi = "NVS".date('ymd').$no;

        $config['upload_path']          = './assets/img/buktitransfer/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->load->library('upload', $config);

        if ( ! $this->upload->do_upload('bukti_investasi')) {

            $kode_investasi = $kode_investasi;
            $id_customer = $this->input->post('id_customer',TRUE);
            $banyakuang_investasi = $this->input->post('banyakuang_investasi',TRUE);
            $jumlah_investasi = $this->input->post('jumlah_investasi',TRUE);
            $metode = $this->input->post('metode',TRUE);
            $keterangan = $this->input->post('keterangan',TRUE);
            $tgl_investasi = $this->input->post('tgl_investasi',TRUE);
            $status = $this->input->post('status',TRUE);

            $data = array(

                'kode_investasi' => $kode_investasi,
                'id_customer' => $id_customer,
                'banyakuang_investasi' => $banyakuang_investasi,
                'jumlah_investasi' => $jumlah_investasi,
                'metode' => $metode,
                'keterangan' => $keterangan,
                'tgl_investasi' => $tgl_investasi,
                'status' => $status,
                
            );

            $this->db->insert('investasi', $data);

            redirect('admin/investasi');
            

        } else {

            $bukti_investasi = $this->upload->data();
            $bukti_investasi = $bukti_investasi['file_name'];

            $kode_investasi = $kode_investasi;
            $id_customer = $this->input->post('id_customer',TRUE);
            $banyakuang_investasi = $this->input->post('banyakuang_investasi',TRUE);
            $jumlah_investasi = $this->input->post('jumlah_investasi',TRUE);
            $metode = $this->input->post('metode',TRUE);
            $keterangan = $this->input->post('keterangan',TRUE);
            $tgl_investasi = $this->input->post('tgl_investasi',TRUE);
            $status = $this->input->post('status',TRUE);

            $data = array(

                'kode_investasi' => $kode_investasi,
                'id_customer' => $id_customer,
                'banyakuang_investasi' => $banyakuang_investasi,
                'jumlah_investasi' => $jumlah_investasi,
                'metode' => $metode,
                'keterangan' => $keterangan,
                'tgl_investasi' => $tgl_investasi,
                'bukti_investasi' => $bukti_investasi,
                'status' => $status,
                
            );

            $this->db->insert('investasi', $data);

            redirect('admin/investasi');

               
        }
    }

    
    function investasi_add() {

        $data = array(
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tambah Investasi',
            // 'noinvestasi' => $this->admin_model->investasi_no(),

        );

        $this->load->view('templates/admin_header', $data);
		$this->load->view('admin/investasi_add');
		$this->load->view('templates/admin_footer');

    }

    function investasi_detail(){

        $data = array(
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tambah Detail Investasi',

        );

        $this->load->view('templates/admin_header', $data);
		$this->load->view('admin/investasi_detail');
		$this->load->view('templates/admin_footer');

    }

    public function createdetinvestasi(){
        
        $i = 0; // untuk loopingnya
        $id_product = $this->input->post('id_product');
        $id_investasi = $this->input->post('id_investasi');
        $harga_jual = $this->input->post('harga_jual');
        $harga_beli = $this->input->post('harga_beli');
        $bobotinv = $this->input->post('bobotinv');
        $kategoriinv = $this->input->post('kategoriinv');
        $status = $this->input->post('status');
        
        if ($id_product[0] !== null) 
        {
          foreach ($id_product as $row) 
          {
            $data = [
              'id_investasi'=>$id_investasi,
              'id_product'=>$row,
              'harga_inves'=>$harga_beli[$i],
              'harga_jualinves'=>$harga_jual[$i],
              'bobotinv'=>$bobotinv[$i],
              'kategoriinv'=>$kategoriinv[$i],
              'status'=>$status[$i],
            ];
    
            $insert = $this->db->insert('item_investasi', $data);

            if ($insert) {

              $i++;

            }
          }
        }

        redirect('admin/investasi');
    }

    public function reqinvestasi(){

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Request Investasi',
            'reqinvestasi' => $this->admin_model->get_reqinvestasi()->result(),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/reqinvestasi');
		$this->load->view('templates/admin_footer');

    }

    public function setujuinves($id) {

        $status = 1;

        $data = array(
            'status' => $status,
        );

        $where = array(
            'id_investasi' => $id
        );

        $this->db->where($where);
		$this->db->update('investasi',$data);

        redirect('admin/reqinvestasi');
    }

    public function tolakinves($id) {

        $status = 3;

        $data = array(
            'status' => $status,
        );

        $where = array(
            'id_investasi' => $id
        );

        $this->db->where($where);
		$this->db->update('investasi',$data);

        redirect('admin/reqinvestasi');
    }

    public function detail_investasi($id) {

        $data = array(

            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Detail Investasi',
            'investasi' => $this->admin_model->detail_investasi($id)->row(),
            'produkinves' => $this->admin_model->produkinves($id)->result(),
            'sapiinves' => $this->customer_model->sapiinves($id),
            'sapiinvessold' => $this->customer_model->sapiinvessold($id),
            'proyeksiuntungjual' => $this->customer_model->proyeksiuntungjual($id),
            'proyeksiuntungbeli' => $this->customer_model->proyeksiuntungbeli($id),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/detail_investasi');
        $this->load->view('templates/admin_footer');

    }

    public function edit_iteminvestasi($id, $id_investasi) {


        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Edit Item Investasi',
            'product' => $this->admin_model->edititeminvestasi($id, $id_investasi)->row(),
        );
       
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/iteminvestasi_edit');
		$this->load->view('templates/admin_footer');

    }
    

     public function updateiteminvestasi() {

        $id_product = $this->input->post('id_product',TRUE);
        $id_investasi = $this->input->post('id_investasi',TRUE);
        $harga_inves = $this->input->post('harga_inves',TRUE);
        $harga_jualinves = $this->input->post('harga_jualinves',TRUE);
        $bobotinv = $this->input->post('bobotinv');
        $kategoriinv = $this->input->post('kategoriinv');
        $namainv = $this->input->post('namainv');
        $status = $this->input->post('status',TRUE);

    
        $data = array(

            'harga_inves' => $harga_inves,
            'harga_jualinves' => $harga_jualinves,
            'bobotinv' => $bobotinv,
            'kategoriinv' => $kategoriinv,
            'namainv' => $namainv,
            'status' => $status,
            
        );

        $where = array(
            'id_product' => $id_product,
            'id_investasi' => $id_investasi,

        );

        $this->db->where($where);
        $this->db->update('item_investasi',$data);

        redirect('admin/detail_investasi/'.$id_investasi);  
    }
    
      public function hapus_iteminvestasi($id, $id_investasi) {

         $where = array(
            'id_product'   => $id,
            'id_investasi' => $id_investasi
        );
        
        $this->admin_model->hapusiteminvestasi($where);
        redirect('admin/detail_investasi/'.$id_investasi);

    }


    public function asuransi(){

        $data = array(
                
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Asuransi',
            'asuransi' => $this->admin_model->get_asuransi()->result(),
            'insiden' => $this->admin_model->get_insiden()->result(),
            'ttlasuransi' => $this->admin_model->ttlasuransi(),
            'ttlinsiden' => $this->admin_model->ttlinsiden(),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/asuransi');
        $this->load->view('templates/admin_footer');

    }

    function asuransi_add(){

        $data = array(

            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tambah Asuransi',

        );

        $this->load->view('templates/admin_header', $data);
		$this->load->view('admin/asuransi_add');
		$this->load->view('templates/admin_footer');

    }

    
    function insiden_add(){

        $data = array(

            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tambah Insiden',

        );

        $this->load->view('templates/admin_header', $data);
		$this->load->view('admin/insiden_add');
		$this->load->view('templates/admin_footer');

    }



    function createasuransi(){

        date_default_timezone_set('Asia/Jakarta');

        $sql = "SELECT MAX(MID(kode_asuransi,10,4)) AS kode_asuransi
                FROM asuransi
                WHERE MID(kode_asuransi,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $row = $query->row();
            $n = ((int)$row->kode_asuransi) + 1;
            $no = sprintf("%'.04d", $n);
        } else {
            $no = "0001";
        }
        
        $kode_asuransi2 = "ASN".date('ymd').$no;

        $config['upload_path']          = './assets/img/buktitransfer/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->load->library('upload', $config);
        $this->upload->do_upload('bukti_asuransi');

        $bukti_asuransi = $this->upload->data();
        $bukti_asuransi = $bukti_asuransi['file_name'];

        $kode_asuransi = $kode_asuransi2;
        $id_customer = $this->input->post('id_customer');
        $jumlah_asuransi = $this->input->post('jumlah_asuransi');
        $tgl_asuransi = $this->input->post('tgl_asuransi');

        $data = array(

            'kode_asuransi' => $kode_asuransi,
            'id_customer' => $id_customer,
            'jumlah_asuransi' => $jumlah_asuransi,
            'tgl_asuransi' => $tgl_asuransi,
            'bukti_asuransi' => $bukti_asuransi,

        );

        $this->db->insert('asuransi', $data);  

        
        $i = 0; // untuk loopingnya
        $id_product = $this->input->post('id_product');

        if ($id_product[0] !== null) 
        {
          foreach ($id_product as $row) 
          {

            $data = [

              'kode_asuransi'=> $kode_asuransi,
              'id_customer' => $id_customer,
              'id_product'=>$row,
              
            ];
    
            $insert = $this->db->insert('item_asuransi', $data);

            if ($insert) {

              $i++;

            }
          }
        }

        redirect('admin/asuransi');
    }

    public function createinsiden() {

        date_default_timezone_set('Asia/Jakarta');

        $sql = "SELECT MAX(MID(kode_insiden,10,4)) AS kode_insiden
                FROM insiden
                WHERE MID(kode_insiden,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $row = $query->row();
            $n = ((int)$row->kode_insiden) + 1;
            $no = sprintf("%'.04d", $n);
        } else {
            $no = "0001";
        }
        
        $kode_insiden2 = "ISD".date('ymd').$no;

        $config['upload_path']          = './assets/dokumen/';
        $config['allowed_types']        = 'pdf';
        $config['max_size']             = 10000;

        $this->load->library('upload', $config);

        if ( ! $this->upload->do_upload('dokumen_insiden')) {

            echo "Upload Gagal";

        } else {

            $dokumen_insiden = $this->upload->data();
            $dokumen_insiden = $dokumen_insiden['file_name'];
            
            $kode_insiden = $kode_insiden2;
            $id_product = $this->input->post('id_product',TRUE);
            $tgl_insiden = $this->input->post('tgl_insiden',TRUE);
            $biaya_insiden = $this->input->post('biaya_insiden',TRUE);

            $data = array(

                'kode_insiden' => $kode_insiden,
                'id_product' => $id_product,
                'tgl_insiden' => $tgl_insiden,
                'biaya_insiden' => $biaya_insiden,
                'dokumen_insiden' => $dokumen_insiden,
                
            );

            $this->db->insert('insiden', $data);

            redirect('admin/asuransi');

        }
    }

    

    // Dokumen

    public function dokumen(){

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Dokumen',
            'dokumen' => $this->admin_model->get_Dokumen()->result(),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/dokumen');
		$this->load->view('templates/admin_footer');

    }

    function dokumen_add(){

        $data = array(
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tambah Dokumen',
        );

        $this->load->view('templates/admin_header', $data);
		$this->load->view('admin/dokumen_add');
		$this->load->view('templates/admin_footer');

    }

    public function createdokumen() {

        $config['upload_path']          = './assets/dokumen/';
        $config['allowed_types']        = 'pdf';
        $config['max_size']             = 10000;

        $this->load->library('upload', $config);

        if ( ! $this->upload->do_upload('file_dokumen')) {

            echo "Upload Gagal";

        } else {

            $file_dokumen = $this->upload->data();
            $file_dokumen = $file_dokumen['file_name'];

            $id_customer = $this->input->post('id_customer',TRUE);
            $nama_dokumen = $this->input->post('nama_dokumen',TRUE);
            $deskripsi = $this->input->post('deskripsi',TRUE);
            $kategori = $this->input->post('kategori',TRUE);

            $data = array(

                'id_customer' => $id_customer,
                'nama_dokumen' => $nama_dokumen,
                'deskripsi' => $deskripsi,
                'file_dokumen' => $file_dokumen,
                'kategori' => $kategori,
                
            );

            $this->db->insert('dokumen', $data);

            redirect('admin/dokumen');

        }
    }

    public function detail_dokumen($id) {

        $data = array(

            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Detail Dokumen',
            'dokumen' => $this->admin_model->detail_dokumen($id)->row(),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/detail_dokumen');
        $this->load->view('templates/admin_footer');

    }

    // Pemasukan

    public function pemasukaninves(){

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Pemasukan Investasi',
            'pemasukaninves' => $this->admin_model->get_pemasukaninves()->result(),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/pemasukan_inves');
		$this->load->view('templates/admin_footer');

    }

    public function createpemasukaninves() {

    $id_investasi = $this->input->post('id_investasi',TRUE);
    $keterangan_pemasukan = $this->input->post('keterangan_pemasukan',TRUE);
    $jumlah_pemasukan = $this->input->post('jumlah_pemasukan',TRUE);
    $tgl_pemasukan = $this->input->post('tgl_pemasukan',TRUE);

    $data = array(

        'id_investasi' => $id_investasi,
        'keterangan_pemasukan' => $keterangan_pemasukan,
        'jumlah_pemasukan' => $jumlah_pemasukan,
        'tgl_pemasukan' => $tgl_pemasukan,
         
    );

    $this->db->insert('pemasukan_inves', $data);

    redirect('admin/pemasukaninves');

    }

    // Reseller

    public function reseller(){
        
        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Reseller',
            'reseller' => $this->admin_model->get_reseller()->result_array(),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/reseller');
		$this->load->view('templates/admin_footer');

    }

    public function reqreseller(){

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Request Reseller',
            'reqreseller' => $this->admin_model->get_reqreseller()->result(),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/reqreseller');
		$this->load->view('templates/admin_footer');

    }

    public function reset_reseller() {

        $id_reseller = $this->input->post('id_reseller',TRUE);
        $pass = $this->input->post('password_reseller',TRUE);
        $password_reseller = password_hash($pass,PASSWORD_DEFAULT);

        $data = array(

            'password_reseller' => $password_reseller,
            
        );

        $where = array(

            'id_reseller' => $id_reseller
        );

        $this->db->where($where);
        $this->db->update('reseller',$data);

        redirect('admin/reseller');  
    }

    public function setujureseller($id) {

        $user = $this->db->get_where('reseller', ['id_reseller' => $id])->row_array();

        $email_reseller = $user['email_reseller'];
        $no_reseller = $user['no_reseller'];

        $status_akun = 2;

        $data = array(
            'status_akun' => $status_akun,
        );

        $where = array(
            'id_reseller' => $id
        );

        $this->db->where($where);
		$this->db->update('reseller',$data);
        $this->_sendEmailReseller('setujureseller',$email_reseller,$no_reseller);

        redirect('admin/reqreseller');
    }

    public function tolakreseller($id) {

        $user = $this->db->get_where('reseller', ['id_reseller' => $id])->row_array();

        $email_reseller = $user['email_reseller'];
        $no_reseller = $user['no_reseller'];

        $status_akun = 3;

        $data = array(
            'status_akun' => $status_akun,
        );

        $where = array(
            'id_reseller' => $id
        );

        $this->db->where($where);
		$this->db->update('reseller',$data);
        $this->_sendEmailReseller('tolakreseller',$email_reseller,$no_reseller);

        redirect('admin/reqreseller');
    }

    private function _sendEmailReseller($type,$email,$nohp) {

		$config = [

			'protocol' => 'smtp',
			'smtp_host' => $this->config->item('smtp_admin_host'),
			'smtp_user' => $this->config->item('smtp_admin_user'),
			'smtp_pass' => $this->config->item('smtp_admin_pass'),
			'smtp_port' => 465,
			'mailtype' => 'html',
			'charset' => 'utf-8',
			'newline' => "\r\n"
		];

		$this->load->library('email', $config);
		$this->email->initialize($config);

		$this->email->from('nusasentosafarmcom@gmail.com', 'Nusa Sentosa Farm');
		$this->email->to($email);

		if ($type == 'setujureseller') {

			$this->email->subject('Info Reseller nusaQu');
			$this->email->message('Selamat Anda Diterima Menjadi Reseller nusaQu <br /><br />

            Terima Kasih Sudah Daftar Menjadi Reseller Kami<br />
            Silahkan Login Ke Website Member Area Reseller<br /><br />
            
            Link Login : https://app.nusaqu.id/reseller<br /><br />
            
            Untuk Login :<br />
            No HP / Email : '.$email.' / '.$nohp.' <br />
            Password : Yang Anda Input Saat Pendaftaran <br /><br />
            
            Terima Kasih');

		} elseif ($type == 'tolakreseller') {
            
            $this->email->subject('Info Reseller nusaQu');
			$this->email->message('Terima Kasih Sudah Daftar Menjadi Reseller Di nusaQu <br /><br />

            Mohon Maaf Anda Belum Bisa Menjadi Reseller nusaQu <br />
             <br /><br />
            
            Terima Kasih');

        }

		if ($this->email->send()) {

			return true;
			
		} else {

			echo $this->email->print_debugger();
			die;
		}
	}

    // Recording

    public function recording(){

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Recording Ternak',
            'recording' => $this->admin_model->get_recording()->result(),
            'recordinglprn' => $this->admin_model->get_recordinglprn()->result(),
            'sktrecording' => $this->admin_model->sktrecording(),


        );
    
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/recording');
        $this->load->view('templates/admin_footer');

    }

public function tambah_recording(){


    $result_code = $this->input->post('id_karyawan');

    if ($result_code) {

        $id_product = substr($result_code,34);

        $user = $this->db->get_where('product', ['id_product' => $id_product])->row_array();

        $data = array(
        
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tambah Recording',
    
        );

        $data['idproduk'] = $id_product;
        $data['nq'] = $user['kode_unik'];
        $data['jns'] = $user['jenis_produk'];


        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/tambah_recording');
		$this->load->view('templates/admin_footer');
       
        
    } else {

        $data = array(
        
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tambah Recording',
            'nq' => '',
            'jns' => '',
            'idproduk' => ''
    
        );
    
        
       
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/tambah_recording');
        $this->load->view('templates/admin_footer');
        
    }

    

}

public function createrecording() {

    $this->load->library("upload");

    $config['upload_path']          = './assets/img/fotoproduct/';
    $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
    $config['max_size']             = 10000;
    $config['max_width']            = 10000;
    $config['max_height']           = 10000;

    $this->upload->initialize($config);
    $this->upload->do_upload('foto1');
    $foto1 = $this->upload->data();
    $foto1 = $foto1['file_name'];

    $config['upload_path']          = './assets/img/fotoproduct/';
    $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
    $config['max_size']             = 10000;
    $config['max_width']            = 10000;
    $config['max_height']           = 10000;

    $this->upload->initialize($config);
    $this->upload->do_upload('foto2');
    $foto2 = $this->upload->data();
    $foto2 = $foto2['file_name'];

    $config['upload_path']          = './assets/img/fotoproduct/';
    $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
    $config['max_size']             = 10000;
    $config['max_width']            = 10000;
    $config['max_height']           = 10000;

    $this->upload->initialize($config);
    $this->upload->do_upload('foto3');
    $foto3 = $this->upload->data();
    $foto3 = $foto3['file_name'];

    date_default_timezone_set('Asia/Jakarta');

    $sql = "SELECT MAX(MID(kode_recording,10,4)) AS kode_recording
            FROM recording
            WHERE MID(kode_recording,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
    
    $query = $this->db->query($sql);

    if ($query->num_rows() > 0) {
        $row = $query->row();
        $n = ((int)$row->kode_recording) + 1;
        $no = sprintf("%'.04d", $n);
    } else {
        $no = "0001";
    }
    
    $kode_recording2 = "SKT".date('ymd').$no;

    $kode_recording = $kode_recording2;

    $id_product = $this->input->post('id_product',TRUE);
    $judul = $this->input->post('judul',TRUE);
    $keterangan = $this->input->post('keterangan',TRUE);
    $tgl_recording = $this->input->post('tgl_recording',TRUE);
    $kategorihs = $this->input->post('kategorihs',TRUE);
    
    
    $data = array(

        'id_product' => $id_product,
        'kode_recording' => $kode_recording,
        'judul' => $judul,
        'keterangan' => $keterangan,
        'tgl_recording' => $tgl_recording,
        'fotohs1' => $foto1,
        'fotohs2' => $foto2,
        'fotohs3' => $foto3,
        'kategorihs' => $kategorihs,
 
            
    );

    $this->db->insert('recording', $data);

    redirect('admin/recording');
    
}

public function detail_recording($kode) {

    $data = array(
        
        'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
        
        'title' => 'Detail Recording',
        'recording' => $this->admin_model->detailrecording($kode)->row(),
        'penanganan' => $this->admin_model->get_penanganan($kode)->result(),
        'sehat' => $this->admin_model->get_sehat($kode)->row(),
        
    );

    $this->load->view('templates/admin_header', $data);
    $this->load->view('admin/recording_detail');
    $this->load->view('templates/admin_footer');

}

public function penanganan($id){

    $data = array(
        
        'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
        
        'title' => 'Laporan Penanganan',
        'recording' => $this->admin_model->detailrecording($id)->row(),
        

    );
   
    $this->load->view('templates/admin_header', $data);
    $this->load->view('admin/laporpenanganan');
    $this->load->view('templates/admin_footer');

}

public function createlaporanpenanganan() {

    $this->load->library("upload");

    $config['upload_path']          = './assets/img/fotoproduct/';
    $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
    $config['max_size']             = 10000;
    $config['max_width']            = 10000;
    $config['max_height']           = 10000;

    $this->upload->initialize($config);
    $this->upload->do_upload('img_penanganan');
    $img_penanganan = $this->upload->data();
    $img_penanganan = $img_penanganan['file_name'];

    $kode_recording = $this->input->post('kode_recording',TRUE);
    $penanganan = $this->input->post('penanganan',TRUE);
    $detail_penanganan = $this->input->post('detail_penanganan',TRUE);
    $tgl_penanganan = $this->input->post('tgl_penanganan',TRUE);
    $kategorihs = $this->input->post('kategorihs',TRUE);
    
    
    $data = array(

        'kode_recording' => $kode_recording,
        'penanganan' => $penanganan,
        'detail_penanganan' => $detail_penanganan,
        'tgl_penanganan' => $tgl_penanganan,
        'img_penanganan' => $img_penanganan,
            
    );

    $this->db->insert('penanganan', $data);

    $kategori = 4;

    $data2 = array(
        'kategorihs' => $kategori,
    );

    $where2 = array(
        'kode_recording' => $kode_recording,
    );

    $this->db->where($where2);
    $this->db->update('recording',$data2);  

    redirect('admin/detail_recording/'.$kode_recording);
    
}

public function konfirmasisehat() {

    $nama_konfirmasi = $this->input->post('nama_konfirmasi',TRUE);
    $tgl_konfirmasi = $this->input->post('tgl_konfirmasi',TRUE);
    $kode_recording = $this->input->post('kode_recording',TRUE);
    
    $data = array(

        'nama_konfirmasi' => $nama_konfirmasi,
        'kode_recording' => $kode_recording,
        'tgl_konfirmasi' => $tgl_konfirmasi,
            
    );

    $this->db->insert('item_sehat', $data);

    $kategori = 5;

    $data2 = array(
        'kategorihs' => $kategori,
    );

    $where2 = array(
        'kode_recording' => $kode_recording,
    );

    $this->db->where($where2);
    $this->db->update('recording',$data2);  

    redirect('admin/detail_recording/'.$kode_recording);
    
}

    // Menu Management

    public function menu() {


        $data = array(

            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Menu Management',
            'menu' => $this->admin_model->get_menu()->result(),

        );

        $this->form_validation->set_rules('menu','Menu','required');

        if($this->form_validation->run() == false) {

            $this->load->view('templates/admin_header', $data);
            $this->load->view('admin/menu');
            $this->load->view('templates/admin_footer');

        } else {

            $data = [

                'menu' => $this->input->post('menu'),
                'icon' => $this->input->post('icon'),

            ];

            $this->db->insert('mitrabisnis_menu', $data);
            
        redirect('admin/menu');

        }

        

    }

    public function submenu() {

        $data = array(

            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            
            'title' => 'Sub Menu Management',
            'subMenu' => $this->admin_model->get_submenu()->result(),
            'menu' => $this->admin_model->get_menu()->result(),

        );

        $this->form_validation->set_rules('title','Title','required');
        $this->form_validation->set_rules('menu_id','Menu','required');
        $this->form_validation->set_rules('url','Url','required'); 

        if($this->form_validation->run() == false) {

            $this->load->view('templates/admin_header', $data);
            $this->load->view('admin/submenu');
            $this->load->view('templates/admin_footer');

        } else {

            $data = [
                'title' => $this->input->post('title'),
                'menu_id' => $this->input->post('menu_id'),
                'url' => $this->input->post('url'),
                'is_active' => $this->input->post('is_active'),
            ];

            $this->db->insert('mitrabisnis_sub_menu', $data);
            
            redirect('admin/submenu');

        }

        

    }

    public function akses(){
        
        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Akses Management',
            'akses' => $this->admin_model->get_akses()->result(),

        );

        $this->form_validation->set_rules('role','Role','required');

        if($this->form_validation->run() == false) {

            $this->load->view('templates/admin_header', $data);
            $this->load->view('admin/akses');
            $this->load->view('templates/admin_footer');

        } else {

            $data = [

                'role' => $this->input->post('role'),

               

            ];
            // var_dump($data);
            // die;

            $this->db->insert('mitrabisnis_role', $data);
            
        redirect('admin/akses');

        }

       

    }



    public function aksesSetting($id){
        
        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Akses Setting',
            'akses' => $this->db->get_where( 'mitrabisnis_role', ['id' => $id ])->row_array(),
            'menu' => $this->db->get('mitrabisnis_menu')->result(),

        );
        

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/akses-setting');
		$this->load->view('templates/admin_footer', $data);

    }

    public function ubahakses() {
        

        $menu_id = $this->input->post('menuId');
        $akses_id = $this->input->post('aksesId');

        $data = [

            'role_id' => $akses_id,
            'menu_id' => $menu_id

        ];

        $result = $this->db->get_where('mitrabisnis_access_menu', $data);
        

        if ($result->num_rows() < 1) {
            
            $this->db->insert('mitrabisnis_access_menu', $data);

        } else {
            
            $this->db->delete('mitrabisnis_access_menu', $data);

        }

        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Akses Berhasil Diubah</div>');

    }

    public function skeuangan(){

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'keuangan Suplier',
            'skeuangan' => $this->admin_model->get_skeuangan()->result(),
    
        );
    
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/skeuangan');
        $this->load->view('templates/admin_footer');
    
    }
    
    function tambahspembayaran(){
    
        $data = array(
    
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tambah Pembayaran Suplier',
           
        );
    
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/tambahspembayaran');
        $this->load->view('templates/admin_footer');
    
    }
    
    function getDataSp() {
    
        $search = $this->input->post('search');
        $results = $this->admin_model->getDataSp($search);
        $selectajax = array();
        foreach ($results as $row) {
    
                $selectajax[] = array(
    
                    'id' => $row['id_suplier'],
                    'text' => "Kode Suplier : " . $row['kode_suplier'] . " | Nama : " . $row['nama_suplier'] . " | No Telfon : " . $row['no_suplier'],
    
                );
    
                $this->output->set_content_type('application/json')->set_output(json_encode($selectajax));
        }
    }
    
    public function createspembayaran() {
    
        date_default_timezone_set('Asia/Jakarta');
    
        $sql = "SELECT MAX(MID(kode_spembayaran,10,4)) AS kode_spembayaran
                FROM pembayaran_suplier
                WHERE MID(kode_spembayaran,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
        $query = $this->db->query($sql);
    
        if ($query->num_rows() > 0) {
            $row = $query->row();
            $n = ((int)$row->kode_spembayaran) + 1;
            $no = sprintf("%'.04d", $n);
        } else {
            $no = "0001";
        }
        
        $kode_spembayaran2 = "PEM".date('ymd').$no;
    
        $config['upload_path']          = './assets/img/buktitransfer/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;
    
        $this->load->library('upload', $config);
    
        $this->upload->do_upload('bukti_stransfer');
    
            $bukti_stransfer = $this->upload->data();
            $bukti_stransfer = $bukti_stransfer['file_name'];
    
            $kode_spembayaran = $kode_spembayaran2;
            $id_suplier = $this->input->post('id_suplier',TRUE);
            $jumlah_uang = $this->input->post('jumlah_uang',TRUE);
            $keterangan = $this->input->post('keterangan',TRUE);
            $tgl_spembayaran = $this->input->post('tgl_spembayaran',TRUE);
    
            $data = array(
    
                'kode_spembayaran' => $kode_spembayaran,
                'id_suplier' => $id_suplier,
                'jumlah_uang' => $jumlah_uang,
                'keterangan' => $keterangan,
                'bukti_stransfer' => $bukti_stransfer,
                'tgl_spembayaran' => $tgl_spembayaran,
       
            );
    
            $this->db->insert('pembayaran_suplier', $data);
    
            redirect('admin/skeuangan');
    
    }

    public function sapi_suplier(){

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Sapi Suplier',
            'sapiSuplier' => $this->admin_model->get_sapiSuplier()->result(),
    
        );
    
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/sapiSuplier');
        $this->load->view('templates/admin_footer');
    
    }
    
    public function sapi_menunggu(){
    
        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Sapi Suplier',
            'sapiMenunggu' => $this->admin_model->get_sapiMenunggu()->result(),
    
        );
    
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/sapiMenunggu');
        $this->load->view('templates/admin_footer');
    
    }
    
    public function terimassuplier($id) {
    
        $kategori_ssuplier = 2;
    
        $data = array(
            'kategori_ssuplier' => $kategori_ssuplier,
        );
    
        $where = array(
            'id_ssuplier' => $id
        );
    
        $this->db->where($where);
        $this->db->update('sapi_suplier',$data);
    
        redirect('admin/sapi_menunggu');
    }
    
    public function kebutuhan(){
    
        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Kebutuhan Sapi  ',
            'kebutuhan' => $this->admin_model->get_kebutuhan()->result(),
    
        );
    
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/kebutuhan');
        $this->load->view('templates/admin_footer');
    
    }
    
    public function suplier(){
    
        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Suplier nusaQu',
            'suplier' => $this->admin_model->get_suplier()->result(),
    
        );
    
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/suplier');
        $this->load->view('templates/admin_footer');
    
    }
    
    function tambahsuplier(){
    
        $data = array(
    
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tambah Suplier',
           
        );
    
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/tambahsuplier');
        $this->load->view('templates/admin_footer');
    
    }
    
    public function createsuplier() {
    
        date_default_timezone_set('Asia/Jakarta');
    
        $sql = "SELECT MAX(MID(kode_suplier,10,4)) AS kode_suplier
                FROM suplier
                WHERE MID(kode_suplier,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
        $query = $this->db->query($sql);
    
        if ($query->num_rows() > 0) {
            $row = $query->row();
            $n = ((int)$row->kode_suplier) + 1;
            $no = sprintf("%'.04d", $n);
        } else {
            $no = "0001";
        }
    
        $kode_suplier2 = "SPL".date('ymd').$no;
        $kode_suplier = $kode_suplier2;
        $nama_suplier = $this->input->post('nama_suplier',TRUE);
        $no_suplier = $this->input->post('no_suplier',TRUE);
        $password_suplier = password_hash($this->input->post('password_suplier'),PASSWORD_DEFAULT);
        $lokasi_suplier = $this->input->post('lokasi_suplier',TRUE);
    
        $data = array(
    
            'kode_suplier' => $kode_suplier,
            'nama_suplier' => $nama_suplier,
            'no_suplier' => $no_suplier,
            'password_suplier' => $password_suplier,
            
            'lokasi_suplier' => $lokasi_suplier,
    
        );
    
        $this->db->insert('suplier', $data);
        redirect('admin/suplier');
    
    }
    
    public function Tagihan(){
    
        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tagihan Lainnya',
            'tagihan' => $this->admin_model->get_tagihan()->result(),
    
        );
    
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/tagihan');
        $this->load->view('templates/admin_footer');
    
    }
    
    public function req_tagihan(){
    
        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Request Tagihan',
            'reqTagihan' => $this->admin_model->get_reqTagihan()->result(),
    
        );
    
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/reqTagihan');
        $this->load->view('templates/admin_footer');
    
    }
    
    public function terimatagihan($id) {
    
        $status_tagihan = 2;
    
        $data = array(
            'status_tagihan' => $status_tagihan,
        );
    
        $where = array(
            'id_tagihan' => $id
        );
    
        $this->db->where($where);
        $this->db->update('tagihan',$data);
    
        redirect('admin/req_tagihan');
    }
    
    public function tolaktagihan($id) {
    
        $status_tagihan = 3;
    
        $data = array(
            'status_tagihan' => $status_tagihan,
        );
    
        $where = array(
            'id_tagihan' => $id
        );
    
        $this->db->where($where);
        $this->db->update('tagihan',$data);
    
        redirect('admin/req_tagihan');
    }
    
    function tambahtagihan(){
    
        $data = array(
    
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tambah Tagihan Lainnya',
           
        );
    
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/tambahtagihan');
        $this->load->view('templates/admin_footer');
    
    }
    
    public function createtagihan() {
    
        $config['upload_path']          = './assets/img/buktitransfer/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;
    
        $this->load->library('upload', $config);
        $this->upload->do_upload('bukti_tagihan');
    
        $bukti_tagihan = $this->upload->data();
        $bukti_tagihan = $bukti_tagihan['file_name'];
    
        $judul_tagihan = $this->input->post('judul_tagihan',TRUE);
        $keterangan_tagihan = $this->input->post('keterangan_tagihan',TRUE);
        $jumlah_tagihan = $this->input->post('jumlah_tagihan',TRUE);
        $tgl_tagihan = $this->input->post('tgl_tagihan',TRUE);
        $id_suplier = $this->session->userdata('id_suplier');
        $status_tagihan = 2;
    
        $data = array(
    
            'judul_tagihan' => $judul_tagihan,
            'keterangan_tagihan' => $keterangan_tagihan,
            'jumlah_tagihan' => $jumlah_tagihan,
            'tgl_tagihan' => $tgl_tagihan,
            'id_suplier' => $id_suplier,
            'bukti_tagihan' => $bukti_tagihan,
            'status_tagihan' => $status_tagihan,
            
        );
    
        $this->db->insert('tagihan', $data);
    
        redirect('admin/tagihan');
    
    }
    
    
    // Pengiriman
    
    
    public function alamat() {

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Data Alamat',
            'alamat' => $this->admin_model->get_alamat()->result_array(),
        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/alamat');
		$this->load->view('templates/admin_footer');


    }

    public function tambah_alamat(){

        $this->load->model('Form_model');
        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tambah Alamat Customer',
    
        );
        $data['customers'] = $this->Form_model->getCustomers();
        $data['provinsi'] = $this->db->get('wilayah_provinsi')->result();
       
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/tambah_alamat');
        $this->load->view('templates/admin_footer');
    
    }

    public function createalamat() {

        $id_customer = $this->input->post('id_customer',TRUE);
        $alamat_lengkap = $this->input->post('alamat_lengkap',TRUE);
        $provinsi = $this->input->post('provinsi',TRUE);
        $kota = $this->input->post('kabupaten',TRUE);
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

            'id_customer' => $id_customer,
            'alamat_lengkap' => $alamat_lengkap,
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
       
        $this->db->insert('alamat', $data);
        redirect('admin/alamat');

    }

    public function edit_alamat($id) {

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Edit Alamat',
            'alamat' => $this->admin_model->edit_alamat($id)->row(),

        );

        $data['provinsi'] = $this->db->get('wilayah_provinsi')->result();
       
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/edit_alamat');
		$this->load->view('templates/admin_footer');

    }

    public function update_alamat() {
        
        $id_alamat = $this->input->post('id_alamat',TRUE);
        $id_customer = $this->input->post('id_customer',TRUE);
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

            'id_customer' => $id_customer,
            'alamat_lengkap' => $alamat,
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


       
            $where = array(
                'id_alamat' => $id_alamat
            );

            $this->db->where($where);
            $this->db->update('alamat',$data);

        

        redirect('admin/alamat/');  

    }

    public function hapusdatasapikirim($id) {

        $where = array('id_alamatproduk' => $id);
        $this->admin_model->hapusdatasapikirim($where);
        redirect('admin/filter');
    }

    public function tambah_alamatkirim(){

        $this->load->model('Form_model');
        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tambah Alamat Kirim',
    
        );
        $data['customers'] = $this->Form_model->getCustomers();
       
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/tambah_alamatkirim');
        $this->load->view('templates/admin_footer');
    
    }

    public function createalamatkirim() {
        $id_alamat = $this->input->post('id_alamat', TRUE);
        $id_customer = $this->input->post('id_customer', TRUE);
        $produkList = $this->input->post('id_product'); // array karena checkbox
    
        if (!empty($produkList)) {
            foreach ($produkList as $id_product) {
                $data = array(
                    'id_alamat' => $id_alamat,
                    'id_product' => $id_product,
                    'id_customer' => $id_customer
                );
                $this->db->insert('alamat_produk3', $data);
            }
        }
    
        redirect('admin/filter');
    }


    

//     public function surat_jalan() {

//         $data = array(
            
//             'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
//             'title' => 'Surat Jalan',
//             'suratjalan1' => $this->admin_model->get_suratjalanbogor()->result_array(),
//             'suratjalan2' => $this->admin_model->get_suratjalandepok()->result_array(),
//             'suratjalan3' => $this->admin_model->get_suratjalankambingdomba()->result_array(),

//         );

//         $this->load->view('templates/admin_header', $data);
//         $this->load->view('admin/suratjalan');
// 		$this->load->view('templates/admin_footer');


//     }

public function surat_jalan($id) {

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Surat Jalan',
            'suratjalan1' => $this->admin_model->psuratjalan($id)->result_array(),
            'id' => $id,
          

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/test_suratjalan');
		$this->load->view('templates/admin_footer');


    }

    public function tambah_suratjalan(){

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tambah Surat jalan',
            'mitrabisnis' => $this->admin_model->mitrabisnis()->result(),
        );
       
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/tambah_suratjalan');
        $this->load->view('templates/admin_footer');
    
    }
    
     public function psuratjalan() {

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Posisi Surat Jalan',
            'suratjalan1' => $this->admin_model->get_suratjalanbogor()->result_array(),
            'suratjalan2' => $this->admin_model->get_suratjalandepok()->result_array(),
            'suratjalan3' => $this->admin_model->get_suratjalankambingdomba()->result_array(),
            'mitrabisnis' => $this->admin_model->mitrabisnis()->result(),
        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/psuratjalan');
		$this->load->view('templates/admin_footer');


    }

    public function updatesuratjalan(){


        $keterangansj = $this->input->post('keterangansj',TRUE);
     
        $no_urut = $this->input->post('no_urut',TRUE);
        $id_suratjalan = $this->input->post('id_suratjalan',TRUE);
        $srtgl_kirim = $this->input->post('srtgl_kirim',TRUE);
        $srsesi_kirim = $this->input->post('srsesi_kirim',TRUE);

        $kodesj = $this->db->get_where('surat_jalan', ['id_suratjalan' => $id_suratjalan])->row_array();

        $kodee = $kodesj['kode_suratjalan'];
       
        $data = array(

            'no_urut' => $no_urut,
           
            'srtgl_kirim' => $srtgl_kirim,
            'srsesi_kirim' => $srsesi_kirim,
            'keterangansj' => $keterangansj,
            
        );

        $where = array(
            'id_suratjalan' => $id_suratjalan
        );

        $this->db->where($where);
        $this->db->update('surat_jalan',$data);

        redirect('admin/detailsj/'.$kodee);  

    }

    public function hapussuratjalan($kode) {

        $where = array('kode_suratjalan' => $kode);
        $this->admin_model->hapussuratjalan($where);

        $where = array('kode_suratjalan' => $kode);
        $this->admin_model->hapusitemsuratjalan($where);

        redirect('admin/surat_jalan');
		
    }

    // public function createsuratjalan() {

    //     date_default_timezone_set('Asia/Jakarta');
    
    //     $sql = "SELECT MAX(MID(kode_suratjalan,10,4)) AS kode_suratjalan
    //             FROM surat_jalan
    //             WHERE MID(kode_suratjalan,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
    //     $query = $this->db->query($sql);
    
    //     if ($query->num_rows() > 0) {

    //         $row = $query->row();
    //         $n = ((int)$row->kode_suratjalan) + 1;
    //         $no = sprintf("%'.04d", $n);

    //     } else {
    //         $no = "0001";
    //     }
    
    //     $kode_suratjalan2 = "SRT".date('ymd').$no;

    //     $srtgl_kirim = $this->input->post('srtgl_kirim',TRUE);
    //     $srsesi_kirim = $this->input->post('srsesi_kirim',TRUE);
    //     $keterangansj = $this->input->post('keterangansj',TRUE);
    //     $no_urut = $this->input->post('no_urut',TRUE);
    //     $posisi_suratjalan = $this->input->post('posisi_suratjalan',TRUE);

    //     $data = array(

    //         'kode_suratjalan' => $kode_suratjalan2,
    //         'srtgl_kirim' => $srtgl_kirim,
    //         'srsesi_kirim' => $srsesi_kirim,
    //         'keterangansj' => $keterangansj,
    //         'no_urut' => $no_urut,
    //         'posisi_suratjalan' => $posisi_suratjalan,
    //     );
       
    //     $this->db->insert('surat_jalan', $data);
    //     redirect('admin/surat_jalan');

    // }
    
     public function createsuratjalan() {

        date_default_timezone_set('Asia/Jakarta');
    
        // $sql = "SELECT MAX(MID(kode_suratjalan,10,4)) AS kode_suratjalan
        //         FROM surat_jalan
        //         WHERE MID(kode_suratjalan,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
        // $query = $this->db->query($sql);
    
        // if ($query->num_rows() > 0) {

        //     $row = $query->row();
        //     $n = ((int)$row->kode_suratjalan) + 1;
        //     $no = sprintf("%'.04d", $n);

        // } else {
        //     $no = "0001";
        // }
    
        // $kode_suratjalan2 = "SRT".date('ymd').$no;

        // Ambil input posisi
        $posisi_suratjalan = $this->input->post('posisi_suratjalan', TRUE);

        // Tentukan kode prefix berdasarkan posisi
        switch ($posisi_suratjalan) {
            case '2':
                $kode_prefix = 'T';
                break;
            case '5':
                $kode_prefix = 'W';
                break;
            case '6':
                $kode_prefix = 'M';
                break;
            case '7':
                $kode_prefix = 'C';
                break;
            case '8':
                $kode_prefix = 'S';
                break;
            default:
                $kode_prefix = 'X'; // fallback default
                break;
        }

        // Ambil angka terakhir untuk posisi tersebut
        $sql = "SELECT MAX(CAST(SUBSTRING(kode_suratjalan, 5) AS UNSIGNED)) AS max_kode
                FROM surat_jalan
                WHERE kode_suratjalan LIKE 'SQ-$kode_prefix%'";

        $query = $this->db->query($sql);

        if ($query->num_rows() > 0 && $query->row()->max_kode != null) {
            $n = ((int)$query->row()->max_kode) + 1;
        } else {
            $n = 1;
        }

        // Format nomor dengan leading zero, misalnya 001
        $no = sprintf("%'.03d", $n);

        // Gabungkan menjadi kode lengkap
        $kode_suratjalan2 = "SQ-" . $kode_prefix . $no;

        


        $srtgl_kirim = $this->input->post('srtgl_kirim',TRUE);
        $srsesi_kirim = $this->input->post('srsesi_kirim',TRUE);
        $keterangansj = $this->input->post('keterangansj',TRUE);
        // $no_urut = $this->input->post('no_urut',TRUE);
        // $posisi_suratjalan = $this->input->post('posisi_suratjalan',TRUE);

        // Ambil no_urut terakhir berdasarkan posisi_suratjalan, tgl_kirim, dan sesi_kirim
        $sql_urut = "SELECT MAX(no_urut) AS max_urut 
        FROM surat_jalan 
        WHERE posisi_suratjalan = ? 
        AND srtgl_kirim = ? 
        AND srsesi_kirim = ?";

        $query_urut = $this->db->query($sql_urut, array($posisi_suratjalan, $srtgl_kirim, $srsesi_kirim));

        if ($query_urut->num_rows() > 0 && $query_urut->row()->max_urut != null) {
        $no_urut = ((int)$query_urut->row()->max_urut) + 1;
        } else {
        $no_urut = 1;
        }


        $data = array(

            'kode_suratjalan' => $kode_suratjalan2,
            'srtgl_kirim' => $srtgl_kirim,
            'srsesi_kirim' => $srsesi_kirim,
            'keterangansj' => $keterangansj,
            'no_urut' => $no_urut,
            'posisi_suratjalan' => $posisi_suratjalan,
        );
       
        $this->db->insert('surat_jalan', $data);
        redirect('admin/psuratjalan');

    }

    public function detail_suratjalan(){

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tambah Detail Surat jalan',
        );
       
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/detail_suratjalan');
        $this->load->view('templates/admin_footer');
    
    }

    function createdetsuratjalan(){

        $kode_suratjalan = $this->input->post('kode_suratjalan');
        $id_product = $this->input->post('id_product');
        $i = 0; // untuk loopingnya

        if ($id_product[0] !== null) 
        {
          foreach ($id_product as $row) 

          {

            $data = [

              'kode_suratjalan'=> $kode_suratjalan,
              'id_product'=>$row,
              
            ];
    
            $insert = $this->db->insert('item_suratjalan', $data);

            if ($insert) {

              $i++;

            }
          }
        }

        redirect('admin/surat_jalan');
    }

    public function detailsj($kode) {

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Detail Surat Jalan',
            'suratjalan' => $this->admin_model->detailsuratjalan($kode)->row(),
            'sapisj' => $this->admin_model->sapisj($kode)->result(),
            
        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/detailsj');
        $this->load->view('templates/admin_footer');

    } 

    public function edit_suratjalan($kode) {

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Edit Product',
            'suratjalan' => $this->admin_model->detailsuratjalan($kode)->row(),
            'sapisj' => $this->admin_model->sapisj($kode)->result(),
        );
       
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/edit_suratjalan');
		$this->load->view('templates/admin_footer');

    }

    public function hapussritem($id) {

        $where = array('id_sritem' => $id);
        $this->admin_model->hapussritem($where);
        redirect('admin/surat_jalan');
		
    }

    public function pengiriman() {

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Pengiriman',
            'pengiriman' => $this->admin_model->get_pengiriman()->result_array(),
            
            // Add drivers data if needed for the dropdown
			'drivers' => $this->admin_model->get_drivers()->result_array(),
        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/pengiriman');
		$this->load->view('templates/admin_footer');


    }

    public function detailpengiriman($kode) {

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Detail Pengiriman',
            'suratjalan' => $this->admin_model->detailsuratjalan($kode)->row(),
            'sapisj' => $this->admin_model->sapisj($kode)->result(),
            'pengiriman' => $this->admin_model->detailpengiriman($kode)->row(),
            
        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/detailpengiriman');
        $this->load->view('templates/admin_footer');

    }

    public function tambah_pengiriman(){

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tambah Pengiriman',
    
        );
       
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/tambah_pengiriman');
        $this->load->view('templates/admin_footer');
    
    }

    public function createpengiriman() {

        $kode_suratjalan = $this->input->post('kode_suratjalan',TRUE);
        $id_driver = $this->input->post('id_driver',TRUE);
        $link_realtime = $this->input->post('link_realtime',TRUE);
       

        $data = array(

            'kode_suratjalan' => $kode_suratjalan,
            'id_driver' => $id_driver,
            'link_realtime' => $link_realtime,
            
        );
       
        $this->db->insert('pengiriman', $data);

        $status = 1;
    
        $data2 = array(
            'statussj' => $status,
        );
    
        $where2 = array(
            'kode_suratjalan' => $kode_suratjalan
        );
    
        $this->db->where($where2);
        $this->db->update('surat_jalan',$data2);

        $status2 = 1;
    
        $data3 = array(

            'status' => $status2,
        );
    
        $where3 = array(

            'kode_suratjalan' => $kode_suratjalan

        );
    
        $this->db->where($where3);
        $this->db->update('item_suratjalan',$data3);

        redirect('admin/pengiriman');

    }

    public function driver() {

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Data Driver',
            'driver' => $this->admin_model->get_driver()->result_array(),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/driver');
		$this->load->view('templates/admin_footer');


    }

    public function tambah_driver(){

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tambah Driver',
    
        );
       
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/tambah_driver');
        $this->load->view('templates/admin_footer');
    
    }

    public function createdriver() {

        $this->load->library("upload");

        $config['upload_path']          = './assets/img/fotoproduct/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->upload->initialize($config);
        $this->upload->do_upload('foto_driver');
        $foto_driver = $this->upload->data();
        $foto_driver = $foto_driver['file_name'];

        $config['upload_path']          = './assets/img/fotoproduct/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->upload->initialize($config);
        $this->upload->do_upload('foto_ktp');
        $foto_ktp = $this->upload->data();
        $foto_ktp = $foto_ktp['file_name'];

      // Ambil angka terakhir dari kode surat jalan yang dimulai dengan 'MQ-'
        $sql = "SELECT MAX(CAST(SUBSTRING(kode_driver, 4) AS UNSIGNED)) AS max_kode
                FROM driver
                WHERE kode_driver LIKE 'MQ-%'";

        $query = $this->db->query($sql);

        if ($query->num_rows() > 0 && $query->row()->max_kode != null) {
            $n = ((int)$query->row()->max_kode) + 1;
        } else {
            $n = 1;
        }

        // Format nomor dengan leading zero, misalnya 001
        $no = sprintf("%'.03d", $n);

        // Gabungkan menjadi kode lengkap
        $kode_driver = "MQ-" . $no;


        $nama_driver = $this->input->post('nama_driver',TRUE);
        $no_driver = $this->input->post('no_driver',TRUE);
        $plat_nomor = $this->input->post('plat_nomor',TRUE);
        $password_driver =  password_hash($this->input->post('password_driver'),PASSWORD_DEFAULT);
       

        $data = array(

            'kode_driver' => $kode_driver,
            'nama_driver' => $nama_driver,
            'no_driver' => $no_driver,
            'plat_nomor' => $plat_nomor,
            'password_driver' => $password_driver,
            'foto_driver' => $foto_driver,
            'foto_ktp' => $foto_ktp,

        );

        $this->db->insert('driver', $data);

        redirect('admin/driver');
    }
    
    public function edit_driver($id){
        $data = array(
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Edit Driver',
            'driver' => $this->admin_model->get_driver_by_id($id)
        );
       
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/edit_driver', $data);
        $this->load->view('templates/admin_footer');
    }

    public function updatedriver() {
        $id_driver = $this->input->post('id_driver', TRUE);
        
        $nama_driver = $this->input->post('nama_driver', TRUE);
        $no_driver = $this->input->post('no_driver', TRUE);
        $plat_nomor = $this->input->post('plat_nomor', TRUE);
        
        // Cek apakah password diisi (jika diisi maka update, jika tidak pakai yang lama)
        $input_password = $this->input->post('password_driver', TRUE);
        
        // Tampung nama file lama
        $foto_driver = $this->input->post('old_foto_driver', TRUE);
        $foto_ktp = $this->input->post('old_foto_ktp', TRUE);

        $this->load->library("upload");
        
        $config['upload_path']   = './assets/img/fotoproduct/';
        $config['allowed_types'] = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']      = 10000;

        // Cek Upload Foto Driver Baru
        if (!empty($_FILES['foto_driver']['name'])) {
            $this->upload->initialize($config);
            if ($this->upload->do_upload('foto_driver')) {
                $gbr = $this->upload->data();
                $foto_driver = $gbr['file_name'];
            }
        }

        // Cek Upload Foto KTP Baru
        if (!empty($_FILES['foto_ktp']['name'])) {
            $this->upload->initialize($config);
            if ($this->upload->do_upload('foto_ktp')) {
                $gbr_ktp = $this->upload->data();
                $foto_ktp = $gbr_ktp['file_name'];
            }
        }

        // Susun data untuk diupdate
        $data = array(
            'nama_driver' => $nama_driver,
            'no_driver'   => $no_driver,
            'plat_nomor'  => $plat_nomor,
            'foto_driver' => $foto_driver,
            'foto_ktp'    => $foto_ktp,
        );

        // Jika password diubah
        if (!empty($input_password)) {
            $data['password_driver'] = password_hash($input_password, PASSWORD_DEFAULT);
        }

        $this->admin_model->update_driver($id_driver, $data);
        redirect('admin/driver');
    }

    public function hapus_driver($id) {
        $this->admin_model->delete_driver($id);
        
        $this->session->set_flashdata('pesan_hapus', 'Data driver berhasil dihapus!');
        redirect('admin/driver');
    }

    public function datasapikirim() {

        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Data Sapi',
            'datasapikirim' => $this->admin_model->get_datasapikirim()->result_array(),

        );

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/datasapikirim');
		$this->load->view('templates/admin_footer');


    }

    public function filter() {

        $this->load->model('Admin_model','admin_model');

		$data['provinsi'] = $this->input->post('provinsi');
        $data['kabupaten'] = $this->input->post('kabupaten');
        $data['kecamatan'] = $this->input->post('kecamatan');
        $data['kelurahan'] = $this->input->post('kelurahan');
        $data['tanggalkirim'] = $this->input->post('tanggalkirim');
        $data['sesikirim'] = $this->input->post('sesikirim');
        $data['posisikandang'] = $this->input->post('posisikandang');

        $data['user'] = $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array();
        $data['title'] = 'Filter data';

		$data['datasapikirim'] = $this->admin_model->filter($data['provinsi'], $data['kabupaten'], $data['kecamatan'], $data['kelurahan'], $data['tanggalkirim'], $data['sesikirim'], $data['posisikandang']);
		
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/datasapikirim');
		$this->load->view('templates/admin_footer');
	}


 public function get_kabupaten() {
        $id = $this->input->post('id');
        $kab = $this->db->get_where('wilayah_kabupaten', ['provinsi_id' => $id])->result();
        echo '<option value="">Pilih Kabupaten</option>';
        foreach ($kab as $row) {
          echo '<option value="'.$row->id.'">'.$row->nama.'</option>';
        }
      }
    
      public function get_kecamatan() {
        $id = $this->input->post('id');
        $kec = $this->db->get_where('wilayah_kecamatan', ['kabupaten_id' => $id])->result();
        echo '<option value="">Pilih Kecamatan</option>';
        foreach ($kec as $row) {
          echo '<option value="'.$row->id.'">'.$row->nama.'</option>';
        }
      }

      public function get_kelurahan() {
        $id = $this->input->post('id');
        $kel = $this->db->get_where('wilayah_desa', ['kecamatan_id' => $id])->result();
        echo '<option value="">Pilih Kelurahan</option>';
        foreach ($kel as $row) {
          echo '<option value="'.$row->id.'">'.$row->nama.'</option>';
        }
      }
      
       public function mulai_kirim() {

        $this->load->helper('url');

        date_default_timezone_set('Asia/Jakarta');

        $config['upload_path']          = './assets/img/buktitransfer/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('img_berangkat')) {

            $img_berangkat = $this->upload->data();
            $img_berangkat = $img_berangkat['file_name'];

            $kode_suratjalan = $this->input->post('kode_suratjalan',TRUE);

            $id_product = $this->input->post('id_product',TRUE);
            $waktu_berangkat = date("Y-m-d H:i:s");

            $status = 2;
            

            $data = array(

                'img_berangkat' => $img_berangkat,
                'waktu_berangkat' => $waktu_berangkat,
                'status' => $status,
                
            );
            
            
            $where = array(

                'id_product' => $id_product

            );
    
            $this->db->where($where);
            $this->db->update('item_suratjalan',$data);

            $statussj = 2;

            $data2 = array(

                'statussj' => $statussj,
                
            );

            $where2 = array(

                'kode_suratjalan' => $kode_suratjalan

            );
    
            $this->db->where($where2);
            $this->db->update('surat_jalan',$data2);

            // $user = $this->db->get_where('alamat_produk', ['id_product' => $id_product])->row_array();

            // $no_driver = $this->session->userdata('no_driver');
            // $driverwa = $this->db->get_where('driver', ['no_driver' => $no_driver])->row_array();

            // $nowacs = $user['no_penerima'];

            // $list = '';

            // $list .= 'Nama : *'.$driverwa['nama_driver'] .'*%0A';
            // $list .= 'Nomor : *'.$driverwa['no_driver'] .'*%0A';
            // $list .= 'Plat No : *'.$driverwa['plat_nomor'] .'*%0A%0A';
            // $list .= 'Surat Jalan Yang Saya Kirim : *'.$kode_suratjalan.'*%0A%0A';
            // $list .= 'Untuk status pengiriman bisa dilihat di member area customer atau di app.nusaqu.id/pengiriman %0A%0A';
            // $list .= 'Berikut Saya Kirim Live Location Whatsapp%0A';
            // $list .= 'Terima Kasih';
            

            // redirect("https://wa.me/$nowacs?text=Hallo *".$user['nama_penerima']."*, saya driver pengiriman hewan qurban nusaQu dengan data diri : %0A%0A" .$list, 'refresh');

            
            redirect('admin/detailpengiriman/'.$kode_suratjalan,'refresh');
            

         
        } else {
            echo $this->upload->display_errors();
        }
    }

    public function sampai_kirim() {

        date_default_timezone_set('Asia/Jakarta');

        $config['upload_path']          = './assets/img/buktitransfer/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;


        $this->load->library('upload', $config);

        if ($this->upload->do_upload('img_sampai')) {

            $img_sampai = $this->upload->data();
            $img_sampai = $img_sampai['file_name'];

            $kode_suratjalan = $this->input->post('kode_suratjalan',TRUE);

            $id_product = $this->input->post('id_product',TRUE);
            $waktu_sampai = date("Y-m-d H:i:s");

            $status = 3;

            $data = array(

                'img_sampai' => $img_sampai,
                'waktu_sampai' => $waktu_sampai,
                'status' => $status,
                
            );
            
            $where = array(

                'id_product' => $id_product

            );
    
            $this->db->where($where);
            $this->db->update('item_suratjalan',$data);

            redirect('admin/detailpengiriman/'.$kode_suratjalan);

         
        } else {

            echo "Salah";

        }
    }

    public function selesai_kirim() {

        $kode_suratjalan = $this->input->post('kode_suratjalan',TRUE);
        $waktu_selesaisj = date("Y-d-m H:i:s");

        $statussj = 3;

        $data = array(
            
            'waktu_selesaisj' => $waktu_selesaisj,
            'statussj' => $statussj,
            
        );
        
        $where = array(

            'kode_suratjalan' => $kode_suratjalan

        );

        $this->db->where($where);
        $this->db->update('surat_jalan',$data);

        redirect('admin/detailpengiriman/'.$kode_suratjalan);

}

    // Data Mitra

         public function belumbayar(){

            $data = array(
                
                'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
                'title' => 'Belum Bayar',
                                                                                                              
                'password' => $this->admin_model->password_mitra(),
                'kode_mitra' => $this->admin_model->kode_mitra(),
                
            );

            $data['mitrabb'] = $this->admin_model->get_mitra_belum_lunas();

            $this->load->view('templates/admin_header', $data);
            $this->load->view('admin/belumbayar');                                                                                              
            $this->load->view('templates/admin_footer');

        }

        // Update Baru 2026
        
        public function generate_akun($id){

            if ($this->input->method(TRUE) !== 'POST') {
                show_error('Metode permintaan tidak diizinkan.', 405);
                return;
            }

            $this->load->library('encryption');

            // Password awal harus acak; kolom password menyimpan hash satu arah.
            try {
                $raw_password = 'PW' . strtoupper(bin2hex(random_bytes(10)));
            } catch (Exception $e) {
                log_message('error', 'Secure initial password generation failed.');
                $this->session->set_flashdata('message', 'Password awal gagal dibuat. Silakan coba kembali.');
                redirect('admin/mitra');
                return;
            }


             // Encrypt untuk kolom 'plain_password'
            $encrypted_password = $this->encryption->encrypt($raw_password);


            // Hash untuk kolom 'password'
            $hashed_password = password_hash($raw_password, PASSWORD_DEFAULT);
            if ($hashed_password === FALSE || $encrypted_password === FALSE) {
                log_message('error', 'Failed to prepare the generated customer password.');
                $this->session->set_flashdata('message', 'Password awal gagal disiapkan. Silakan coba kembali.');
                redirect('admin/mitra');
                return;
            }

            $aktif = 1;

            // Simpan ke DB
            $data = [

                'password' => $hashed_password,
                'plain_password' => $encrypted_password,
                'is_aktif' => $aktif
                // tambahkan field lain seperti 'id_customer', 'nama', dll sesuai struktur tabel kamu

            ];

            $this->db->where('id_customer', $id);
            $this->db->where('password IS NULL', NULL, FALSE);
            $this->db->update('customer', $data);

            if ($this->db->affected_rows() !== 1) {
                $this->session->set_flashdata('message', 'Akun tidak ditemukan atau password sudah pernah dibuat.');
                redirect('admin/mitra');
                return;
            }

            redirect('admin/mitra');  

        }
        
        // ====================================================
        // FUNGSI DETAIL DRIVER & GENERATE QR CODE
        // ====================================================
        public function detaildriver($id) {
            $data = array(
                'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
                'title' => 'Detail Driver',
                // Ambil data driver spesifik berdasarkan ID
                'driver' => $this->db->get_where('driver', ['id_driver' => $id])->row_array()
            );
    
            $this->load->view('templates/admin_header', $data);
            $this->load->view('admin/detaildriver', $data);
            $this->load->view('templates/admin_footer');
        }
    
    
    //Controller fitur data agen 4000baris bejir
    public function data_agen() {
        $data = array(
                'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
                'title' => 'Daftar Agen',
        );
        
        // Pastikan model sudah diload, sesuaikan dengan nama modelmu
        $this->load->model('Admin_model', 'admin_model');
        
        // Ambil data dari model
        $data_agen['referrers'] = $this->admin_model->get_all_referrers();
    
        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/daftar_agen', $data_agen); // Ini view yang akan kita buat
        $this->load->view('templates/admin_footer');
    }
    
    public function detail_agen($id_reseller) {
        $data['title'] = 'Detail Agen';
        
        $this->load->model('Admin_model', 'admin_model');
        $dataHeader = array(
                'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
                'title' => 'Detail Agen',
        );
        
        // 1. Ambil profil si Agen
        $data['agen'] = $this->admin_model->get_agen_by_id($id_reseller);
        
        // Jika ID agen tidak ditemukan di database, kembalikan ke halaman sebelumnya
        if (!$data['agen']) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Data Agen tidak ditemukan!</div>');
            redirect('admin/data_agen');
        }

        // 2. Ambil daftar reseller (downline) yang mendaftar lewat agen ini
        $data['downline'] = $this->admin_model->get_downline_by_agen($id_reseller);

        $this->load->view('templates/admin_header', $dataHeader);
        $this->load->view('admin/detail_agen', $data); // Kita buat view ini selanjutnya
        $this->load->view('templates/admin_footer');
    }
    
    public function delete_agen() {
        // Tangkap ID dari input hidden di Modal
        $id_reseller = $this->input->post('id_reseller');
        
        $this->load->model('Admin_model', 'admin_model');
        $this->admin_model->delete_referrer($id_reseller);
        
        $this->session->set_flashdata('message', '<div class="alert alert-success">Data Upline berhasil dihapus! Downline otomatis dilepas.</div>');
        redirect('admin/data_agen');
    }
}