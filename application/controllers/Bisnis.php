<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bisnis extends CI_Controller
{
 
    public function __construct()
	{
		parent::__construct();

		if ($this->session->userdata('no_auth') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/bisnis');

        }  
        
        $this->load->helper('string');
        $this->load->model('Bisnis_model','bisnis_model');
        $this->load->model('Customer_model','customer_model');
        
	}

    public function index() {

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            'title' => 'Dashboard Mitra Bisnis',
            'jmlstok' => $this->bisnis_model->get_jmlstok(),
            'jmlsold' => $this->bisnis_model->get_jmlsold(),
            'proyeksi2' => $this->bisnis_model->proyeksi2()->result(),
            'ttlprodukjual' => $this->bisnis_model->ttlprodukjual(),
            'ttlprodukbeli' => $this->bisnis_model->ttlprodukbeli(),

        );

        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/index');
		$this->load->view('templates/bisnis_footer');

    }

    // Product  

    public function product(){
        
        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),

            'title' => 'Produk',
            'product' => $this->bisnis_model->get_product()->result_array(),

        );

        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/product_view');
		$this->load->view('templates/bisnis_footer');

    }

    public function product_add(){
        
        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),

            'title' => 'Tambah Produk',

        );

        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/product_add');
		$this->load->view('templates/bisnis_footer');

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

        $kode_unik = $this->input->post('kode_unik',TRUE);
        $nama_produk = $this->input->post('nama_produk',TRUE);
        $jenis_produk = $this->input->post('jenis_produk',TRUE);
        $deskripsi_produk = $this->input->post('deskripsi_produk',TRUE);
        $status_produk = $this->input->post('status_produk',TRUE);
        $kategori = $this->input->post('kategori',TRUE);
        $kategori_pakan = $this->input->post('kategori_pakan',TRUE);
        $harga_beli = $this->input->post('harga_beli',TRUE);
        $harga_jual = $this->input->post('harga_jual',TRUE);
        $link_video = $this->input->post('link_video',TRUE);
        $bobot = $this->input->post('bobot',TRUE);
        $tgl_masuk = $this->input->post('tgl_masuk',TRUE);
        $lama_rawatan = $this->input->post('lama_rawatan',TRUE);
        $kode_mitra = $this->input->post('kode_mitra',TRUE);
        $sumber = $this->input->post('sumber',TRUE);

        $data = array(

            'kode_unik' => $kode_unik,
            'nama_produk' => $nama_produk,
            'jenis_produk' => $jenis_produk,
            'deskripsi_produk' => $deskripsi_produk,
            'status_produk' => $status_produk,
            'kategori' => $kategori,
            'kategori_pakan' => $kategori_pakan,
            'harga_beli' => $harga_beli,
            'harga_jual' => $harga_jual,
            'bobot' => $bobot,
            'tgl_masuk' => $tgl_masuk,
            'lama_rawatan' => $lama_rawatan,
            'foto1' => $foto1,
            'foto2' => $foto2,
            'foto3' => $foto3,
            'link_video' => $link_video,
            'kode_mitra' => $kode_mitra,
            'sumber' => $sumber,
                
        );

        $this->db->insert('product', $data);

        redirect('bisnis/product');
        
    }


    public function edit_product($id) {

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),

            'title' => 'Edit Product',
            'product' => $this->bisnis_model->editproduct($id)->row(),
        );
       
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/product_edit');
		$this->load->view('templates/bisnis_footer');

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

        $kode_unik = $this->input->post('kode_unik',TRUE);
        $nama_produk = $this->input->post('nama_produk',TRUE);
        $jenis_produk = $this->input->post('jenis_produk',TRUE);
        $deskripsi_produk = $this->input->post('deskripsi_produk',TRUE);
        $status_produk = $this->input->post('status_produk',TRUE);
        $kategori = $this->input->post('kategori',TRUE);
        $sumber = $this->input->post('sumber',TRUE);
        $harga_beli = $this->input->post('harga_beli',TRUE);
        $harga_jual = $this->input->post('harga_jual',TRUE);
        $link_video = $this->input->post('link_video',TRUE);
        $bobot = $this->input->post('bobot',TRUE);
        $tgl_masuk = $this->input->post('tgl_masuk',TRUE);

        if (! $this->upload->do_upload('foto1') && ! $this->upload->do_upload('foto2') && ! $this->upload->do_upload('foto3')) {

            $data = array(

                'kode_unik' => $kode_unik,
                'nama_produk' => $nama_produk,
                'jenis_produk' => $jenis_produk,
                'deskripsi_produk' => $deskripsi_produk,
                'status_produk' => $status_produk,
                'kategori' => $kategori,
                'sumber' => $sumber,
                'harga_beli' => $harga_beli,
                'harga_jual' => $harga_jual,
                'link_video' => $link_video,
                'bobot' => $bobot,
                'tgl_masuk' => $tgl_masuk,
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
                        'sumber' => $sumber,
                        'harga_beli' => $harga_beli,
                        'harga_jual' => $harga_jual,
                        'link_video' => $link_video,
                        'bobot' => $bobot,
                        'tgl_masuk' => $tgl_masuk,
                        'foto3' => $foto3,

                    );

                } elseif (! $this->upload->do_upload('foto3')) {

                    $data = array(

                        'kode_unik' => $kode_unik,
                        'nama_produk' => $nama_produk,
                        'jenis_produk' => $jenis_produk,
                        'deskripsi_produk' => $deskripsi_produk,
                        'status_produk' => $status_produk,
                        'kategori' => $kategori,
                        'sumber' => $sumber,
                        'harga_beli' => $harga_beli,
                        'harga_jual' => $harga_jual,
                        'link_video' => $link_video,
                        'bobot' => $bobot,
                        'tgl_masuk' => $tgl_masuk,
                        'foto2' => $foto2,

                    );

                } else {
                    
                    $data = array(

                        'kode_unik' => $kode_unik,
                        'nama_produk' => $nama_produk,
                        'jenis_produk' => $jenis_produk,
                        'deskripsi_produk' => $deskripsi_produk,
                        'status_produk' => $status_produk,
                        'kategori' => $kategori,
                        'sumber' => $sumber,
                        'harga_beli' => $harga_beli,
                        'harga_jual' => $harga_jual,
                        'link_video' => $link_video,
                        'bobot' => $bobot,
                        'tgl_masuk' => $tgl_masuk,
                        'foto3' => $foto3,
                        'foto2' => $foto2,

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
                        'sumber' => $sumber,
                        'harga_beli' => $harga_beli,
                        'harga_jual' => $harga_jual,
                        'link_video' => $link_video,
                        'link_video' => $link_video,
                        'bobot' => $bobot,
                        'tgl_masuk' => $tgl_masuk,
                        'foto3' => $foto3,

                    );

                } elseif (! $this->upload->do_upload('foto3')) {

                    $data = array(

                        'kode_unik' => $kode_unik,
                        'nama_produk' => $nama_produk,
                        'jenis_produk' => $jenis_produk,
                        'deskripsi_produk' => $deskripsi_produk,
                        'status_produk' => $status_produk,
                        'kategori' => $kategori,
                        'sumber' => $sumber,
                        'harga_beli' => $harga_beli,
                        'harga_jual' => $harga_jual,
                        'link_video' => $link_video,
                        'bobot' => $bobot,
                        'tgl_masuk' => $tgl_masuk,
                        'foto1' => $foto1,
                        'link_video' => $link_video,

                    );

                } else {
                    
                    $data = array(

                        'kode_unik' => $kode_unik,
                        'nama_produk' => $nama_produk,
                        'jenis_produk' => $jenis_produk,
                        'deskripsi_produk' => $deskripsi_produk,
                        'status_produk' => $status_produk,
                        'kategori' => $kategori,
                        'sumber' => $sumber,
                        'harga_beli' => $harga_beli,
                        'harga_jual' => $harga_jual,
                        'link_video' => $link_video,
                        'bobot' => $bobot,
                        'tgl_masuk' => $tgl_masuk,
                        'foto3' => $foto3,
                        'foto1' => $foto1,
                        'link_video' => $link_video,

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
                        'sumber' => $sumber,
                        'harga_beli' => $harga_beli,
                        'harga_jual' => $harga_jual,
                        'link_video' => $link_video,
                        'link_video' => $link_video,
                        'bobot' => $bobot,
                        'tgl_masuk' => $tgl_masuk,
                        'foto2' => $foto2,

                    );

                } elseif (! $this->upload->do_upload('foto2')) {

                    $data = array(

                        'kode_unik' => $kode_unik,
                        'nama_produk' => $nama_produk,
                        'jenis_produk' => $jenis_produk,
                        'deskripsi_produk' => $deskripsi_produk,
                        'status_produk' => $status_produk,
                        'kategori' => $kategori,
                        'sumber' => $sumber,
                        'harga_beli' => $harga_beli,
                        'harga_jual' => $harga_jual,
                        'link_video' => $link_video,
                        'link_video' => $link_video,
                        'bobot' => $bobot,
                        'tgl_masuk' => $tgl_masuk,
                        'foto1' => $foto1,

                    );

                } else {
                    
                    $data = array(

                        'kode_unik' => $kode_unik,
                        'nama_produk' => $nama_produk,
                        'jenis_produk' => $jenis_produk,
                        'deskripsi_produk' => $deskripsi_produk,
                        'status_produk' => $status_produk,
                        'kategori' => $kategori,
                        'sumber' => $sumber,
                        'harga_beli' => $harga_beli,
                        'harga_jual' => $harga_jual,
                        'link_video' => $link_video,
                        'link_video' => $link_video,
                        'bobot' => $bobot,
                        'tgl_masuk' => $tgl_masuk,
                        'foto2' => $foto2,
                        'foto1' => $foto1,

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
                    'sumber' => $sumber,
                    'harga_beli' => $harga_beli,
                    'harga_jual' => $harga_jual,
                    'link_video' => $link_video,
                    'bobot' => $bobot,
                    'tgl_masuk' => $tgl_masuk,
                    'foto2' => $foto2,
                    'foto1' => $foto1,
                    'foto3' => $foto3,

                );
            }
        }

        

        $where = array(
            'kode_unik' => $kode_unik
        );

        $this->db->where($where);
        $this->db->update('product',$data);

        redirect('bisnis/product');
        
    }

    public function product_detail($id) {

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Detail Produk',
            'product' => $this->bisnis_model->detailproduct($id)->row(),
            'bobotproduct' => $this->bisnis_model->bobotproduct($id)->result(),
            
        );

        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/product_detail');
        $this->load->view('templates/bisnis_footer');

    }

    public function hapusproduct($id) {

        $where = array('id_product' => $id);
        $this->bisnis_model->hapusproduct($where);
        redirect('bisnis/product');
		
    }

    // Data Timbangan

    public function timbangan(){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Timbangan',
            'timbangan' => $this->bisnis_model->get_timbangan()->result(),

        );
       
        $data['title'] = 'Penimbangan';
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/penimbangan');
		$this->load->view('templates/bisnis_footer');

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

        redirect('bisnis/timbangan');

    }

    public function edit_timbangan($id) {

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Edit Timbangan',
            'timbangan' => $this->bisnis_model->edittimbangan($id)->row(),
        );
       
        $data['title'] = 'Edit Timbangan';
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/penimbangan_edit');
		$this->load->view('templates/bisnis_footer');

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

        redirect('bisnis/timbangan');  
    }

    public function hapustimbangan($id) {

        $where = array('id_timbangan' => $id);
        $this->bisnis_model->hapustimbangan($where);
        redirect('bisnis/timbangan');
		
    }

    // Data Qr Code

    public function qrcode(){
        
        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'QR Code Produk',
            'qr_list' => $this->bisnis_model->fetch_datas2(),

        );

        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/qrcode');
		$this->load->view('templates/bisnis_footer');

    }

    function qradd_data()
	{
        /* Generate QR Code */
        $data = $this->input->post('content');
        $qr   = $this->generate_qrcode($data);

        /* Add Data */
        if($this->bisnis_model->insert_qrdata($qr)) {
            redirect('bisnis/qrcode');
        } else {
            redirect('bisnis/qrcode');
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

    // Pemesanan

    function pemesanan(){

        $role_id = $this->session->userdata('role_id');
        $menu = $this->uri->segment(2);

        $this->db->select('*');
		$this->db->from('mitrabisnis_sub_menu');
		$this->db->like('url',$menu);
		$query22 = $this->db->get()->row_array();
        $menu_id = $query22['menu_id'];

        $userAccess = $this->db->get_where('mitrabisnis_access_menu', [

            'role_id' => $role_id, 
            'menu_id' => $menu_id

        ]);

        if ($userAccess->num_rows() < 1 ) {
            
            redirect('auth/blocked');

        }
        
        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            'title' => 'Pemesanan',
            'invoice' => $this->bisnis_model->invoice_no(),
            'pemesanan' => $this->bisnis_model->get_pemesananmbisnis()->result(),

        );

        $this->load->view('templates/bisnis_header', $data);
		$this->load->view('bisnis/pemesanan_view');
		$this->load->view('templates/bisnis_footer');

    }

    function get_pemesanan(){

        $data = $this->bisnis_model->get_pemesanan()->result();
        echo json_encode($data);

    }

    public function invoice($inv)
	{
		$this->load->model('bisnis_model');

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            'title' => 'Invoice',
            'invoice' => $this->bisnis_model->invoice_no(),
            'pemesanan' => $this->bisnis_model->getById($inv)->row(),
            'produk' => $this->bisnis_model->getByIdproduk($inv)->result(),
            'ttltbinv' =>$this->bisnis_model->ttltbinv($inv),

        );
        
		
	
        $this->load->view('templates/bisnis_header', $data);
		$this->load->view('bisnis/invoice');
		$this->load->view('templates/bisnis_footer');
	}


    function pemesanan_add(){

        $data = array(

            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            'title' => 'Tambah Pemesanan',
            // 'invoice' => $this->bisnis_model->invoice_no(),

        );

        $this->load->view('templates/bisnis_header', $data);
		$this->load->view('bisnis/pemesanan_add');
		$this->load->view('templates/bisnis_footer');

    }
    

    function getDataProduct() {

        $search = $this->input->post('search');
        $results = $this->bisnis_model->getDataProduct($search);
        $selectajax = array();
        foreach ($results as $row) {
                $selectajax[] = array(
                    'id' => $row['id_product'],
                    'text' => "Kode Unik : " . $row['kode_unik'] . " | Jenis Produk : " . $row['jenis_produk'],
                );

                $this->output->set_content_type('application/json')->set_output(json_encode($selectajax));
        }
    }

    public function create(){

        date_default_timezone_set('Asia/Jakarta');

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
        
        $invoice2 = "INV".date('ymd').$no;
        
        $invoice = $invoice2;
        $tanggal_pesan = $this->input->post('tgl_inv');
        $id_customer = $this->input->post('id_customer');
        $id_reseller = $this->input->post('id_reseller');
        
        $kode_mitra = $this->session->userdata('kode_mitra');

        $data = array(

            'invoice' => $invoice,
            'id_customer' => $id_customer,
            'id_reseller' => $id_reseller,
            
            'tanggal_pesan' => $tanggal_pesan,
          
            'kode_mitra' => $kode_mitra,

        );

        $this->db->insert('pemesanan', $data);  


        $i = 0; // untuk loopingnya
        $id_product = $this->input->post('id_product');
        $harga_item = $this->input->post('harga_item');
        $target_bobot = $this->input->post('target_bobot');

        if ($id_product[0] !== null) 
        {
          foreach ($id_product as $row) 
          {
            // Update Status
            $status = 1;

            $data2 = array(
                'status_produk' => $status,
                'harga_jual' => $harga_item[$i],
                'bobot' => $target_bobot[$i],
            );

            $where = array(
                'id_product' => $row,
            );

            $this->db->where($where);
            $this->db->update('product',$data2);
            

            // Insert Data Item Product

            $data = [
              'invoice'=>$invoice,
              'id_customer' => $id_customer,
              'id_product'=>$row,
              'harga_item'=>$harga_item[$i],
              'target_bobot'=>$target_bobot[$i],
            ];
    
            $insert = $this->db->insert('item_product', $data);

            if ($insert) {

              $i++;

            }
          }
        }

        redirect('bisnis/pemesanan');
		
    }

    // Data mitra

    public function mitra(){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'mitra',
            'mitra' => $this->bisnis_model->get_mitra()->result(),
            // 'password' => $this->bisnis_model->password_mitra(),
            // 'kode_mitra' => $this->bisnis_model->kode_mitra(),

        );

        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/mitra');
		$this->load->view('templates/bisnis_footer');

    }

    public function createmitra() {

        date_default_timezone_set('Asia/Jakarta');

        $sql = "SELECT MAX(MID(kode_mitra,3,3)) AS kode_mitra
                FROM customer
                WHERE MID(kode_mitra,6,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $row = $query->row();
            $n = ((int)$row->kode_mitra) + 1;
            $no = sprintf("%'.03d", $n);
        } else {
            $no = "001";
        }
        
        $kode_mitra2 = "MR".$no.date('ymd');

        $sql = "SELECT password
                FROM customer";
        
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $row = $query->num_rows();
            $n = $row + 1;
            $no = sprintf("%'.03d", $n);
        } else {
            $no = "001";
        }
        
        $password2 = "PW".date('ymd').$no;
        $password3 = "12rahasia";
        

        $kode_mitra = $kode_mitra2;
        $nama_customer = $this->input->post('nama_customer',TRUE);
        $no_customer = $this->input->post('no_customer',TRUE);
        $email_customer = $this->input->post('email_customer',TRUE);
        $alamat = $this->input->post('alamat',TRUE);
        $password = password_hash($password2,PASSWORD_DEFAULT);
        //  var_dump($password2);
        //  die;
        $kode_mbisnis = $this->session->userdata('kode_mitra');

        $data = array(
            'nama_customer' => $nama_customer,
            'kode_mitra' => $kode_mitra,
            'no_customer' => $no_customer,
            'email_customer' => $email_customer,
            'alamat' => $alamat,
            'kode_mbisnis' => $kode_mbisnis,
            'password' => $password

        );

        
        if ($email_customer == null) {

            $this->db->insert('customer', $data);
            redirect('bisnis/mitra');

        } else {

            $this->db->insert('customer', $data);
            $this->_sendEmail($password2);
            redirect('bisnis/mitra');
            
        }

    }

    private function _sendEmail($password2) {

		$config = [

			'protocol' => 'smtp',
			'smtp_host' => $this->config->item('smtp_bisnis_host'),
			'smtp_user' => $this->config->item('smtp_bisnis_user'),
			'smtp_pass' => $this->config->item('smtp_bisnis_pass'),
			'smtp_port' => 465,
			'mailtype' => 'html',
			'charset' => 'utf-8',
			'newline' => "\r\n"
		];

		$this->load->library('email', $config);
		$this->email->initialize($config);

		$this->email->from('admin@app.nusaqu.id', 'nusaQu Indonesia');
		$this->email->to($this->input->post('email_customer'));

		$this->email->subject('Daftar mitra');
		$this->email->message('Selamat Datang Di Nusaqu <br /><br />

        Terima Kasih Sudah Menjadi mitra Kami<br />
        Silahkan Login Ke Website Member Area Anda<br /><br />
        
        Link Login : https://app.nusaqu.id/<br /><br />
        
        Untuk Login :<br />
        No HP : '. $no_customer = $this->input->post('no_customer',TRUE) .'  <br />
        Password : '. $password2 . ' <br /><br />
        
        Terima Kasih');
      

		if ($this->email->send()) {

			return true;
			
		} else {

			echo $this->email->print_debugger();
			die;
		}
	}

    // Pembayaran

    // function get_pembayaran(){

    //     $data = $this->bisnis_model->get_pembayaran()->result();
    //     echo json_encode($data);

    // }

    public function pembayaran(){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Pembayaran',
            'pembayaran' => $this->bisnis_model->get_pembayaran()->result(),
            

        );

        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/pembayaran');
		$this->load->view('templates/bisnis_footer');

    }

    public function reqpembayaran(){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Request Pembayaran',
            'reqpembayaran' => $this->bisnis_model->get_reqpembayaran()->result(),

        );

        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/reqpembayaran');
		$this->load->view('templates/bisnis_footer');

    }

    function pembayaran_add(){

        $data = array(
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Tambah Pembayaran',
            // 'nopembayaran' => $this->bisnis_model->pembayaran_no(),

        );

        $this->load->view('templates/bisnis_header', $data);
		$this->load->view('bisnis/pembayaran_add');
		$this->load->view('templates/bisnis_footer');

    }



    function getDataCs() {

        $search = $this->input->post('search');
        $results = $this->bisnis_model->getDataCs($search);
        $selectajax = array();
        foreach ($results as $row) {
                $selectajax[] = array(
                    'id' => $row['id_customer'],
                    'text' => "Kode mitra : " . $row['kode_mitra'] . " | Nama : " . $row['nama_customer'] . " | No Telfon : " . $row['no_customer'],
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
            $kode_mbisnis = $this->session->userdata('kode_mitra');

            $data = array(

                'no_pembayaran' => $no_pembayaran,
                'id_customer' => $id_customer,
                'rekening' => $rekening,
                'banyakuang' => $banyakuang,
                'jumlah' => $jumlah,
                'keterangan' => $keterangan,
                'tgl_pembayaran' => $tgl_pembayaran,
                'status' => $status,
                'kode_mbisnis' => $kode_mbisnis,
                
            );

            $this->db->insert('pembayaran', $data);

            redirect('bisnis/pembayaran');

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
            $kode_mbisnis = $this->session->userdata('kode_mitra');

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
                'kode_mbisnis' => $kode_mbisnis,
                
            );

            $this->db->insert('pembayaran', $data);

            redirect('bisnis/pembayaran');

               
        }

    }

    public function detail_pembayaran($id) {

        
       
        $data = array(

            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Detail Pembayaran',
            'pembayaran' => $this->bisnis_model->detail_pembayaran($id)->row(),
            'jumlah_bayar' => $this->bisnis_model->jumlah_bayar($id),
            'ttltb' => $this->bisnis_model->ttltb($id),

        );

        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/detail_pembayaran');
        $this->load->view('templates/bisnis_footer');

    }

    public function hapuspembayaran($id) {

        $where = array('id_pembayaran' => $id);
        $this->bisnis_model->hapuspembayaran($where);
        redirect('bisnis/pembayaran');
		
    }

    public function edit_pembayaran($id) {

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Edit Pembayaran',
            'pembayaran' => $this->bisnis_model->editpembayaran($id)->row(),
        );
       
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/pembayaran_edit');
		$this->load->view('templates/bisnis_footer');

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

        redirect('bisnis/pembayaran');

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

        redirect('bisnis/reqpembayaran');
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

        redirect('bisnis/reqpembayaran');
    }

    // Dokumen

    public function dokumen(){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Dokumen',
            'dokumen' => $this->bisnis_model->get_Dokumen()->result(),

        );

        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/dokumen');
		$this->load->view('templates/bisnis_footer');

    }

    function dokumen_add(){

        $data = array(
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Tambah Dokumen',
        );

        $this->load->view('templates/bisnis_header', $data);
		$this->load->view('bisnis/dokumen_add');
		$this->load->view('templates/bisnis_footer');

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
            $kode_mbisnis = $this->session->userdata('kode_mitra');


            $data = array(

                'id_customer' => $id_customer,
                'nama_dokumen' => $nama_dokumen,
                'deskripsi' => $deskripsi,
                'file_dokumen' => $file_dokumen,
                'kategori' => $kategori,
                'kode_mbisnis' => $kode_mbisnis,
                
            );

            $this->db->insert('dokumen', $data);

            redirect('bisnis/dokumen');

        }
    }

    public function detail_dokumen($id) {

        $data = array(

            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Detail Dokumen',
            'dokumen' => $this->bisnis_model->detail_dokumen($id)->row(),

        );

        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/detail_dokumen');
        $this->load->view('templates/bisnis_footer');

    }

    // Pemasukan

    public function pemasukaninves(){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Pemasukan Investasi',
            'pemasukaninves' => $this->bisnis_model->get_pemasukaninves()->result(),

        );

        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/pemasukan_inves');
		$this->load->view('templates/bisnis_footer');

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

    redirect('bisnis/pemasukaninves');

    }

    // Pegawai

    public function pegawai(){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Pegawai',
            'pegawai' => $this->bisnis_model->get_pegawai()->result_array(),

        );
       
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/pegawai');
		$this->load->view('templates/bisnis_footer');

    }

    public function createpegawai() {

        $nama = $this->input->post('nama',TRUE);
        $kode_mitra = $this->input->post('kode_mitra',TRUE);
        $no_auth = $this->input->post('no_auth',TRUE);
        $role_id = $this->input->post('role_id',TRUE);
        $password = password_hash($this->input->post('password'),PASSWORD_DEFAULT);
        


        $data = array(

            'nama' => $nama,
            'kode_mitra' => $kode_mitra,
            'no_auth' => $no_auth,
            'role_id' => $role_id,
            'password' => $password,
            
        );

        $this->db->insert('auth_mitrabisnis', $data);

        redirect('bisnis/pegawai');

    }
    
    // Recording

    public function recording(){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Recording Ternak',
            'recording' => $this->bisnis_model->get_recording()->result(),

        );
       
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/recording');
		$this->load->view('templates/bisnis_footer');
    
    }

    // 'recording' => $this->admin_model->get_recording()->result(),

    // public function kesehatan(){

    //     $data = array(
            
    //         'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
    //         'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
    //         'title' => 'Kesehatan',
    //         'kesehatan' => $this->bisnis_model->get_kesehatan()->result(),

    //     );
       
    //     $this->load->view('templates/bisnis_header', $data);
    //     $this->load->view('bisnis/kesehatan');
	// 	$this->load->view('templates/bisnis_footer');

    // }

    public function tambah_recording(){

        $data = array(
            
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Tambah Recording',
    
        );
       
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/tambah_recording');
        $this->load->view('templates/bisnis_footer');
    
    }

    // public function laporhewansakit(){

    //     $data = array(
            
    //         'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
    //         'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
    //         'title' => 'Lapor Hewan Sakit',

    //     );
       
    //     $this->load->view('templates/bisnis_header', $data);
    //     $this->load->view('bisnis/laporhewansakit');
	// 	$this->load->view('templates/bisnis_footer');

    // }

    public function createlaporansakit() {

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

        $sql = "SELECT MAX(MID(kode_laporan,10,4)) AS kode_laporan
                FROM kesehatan
                WHERE MID(kode_laporan,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $row = $query->row();
            $n = ((int)$row->kode_laporan) + 1;
            $no = sprintf("%'.04d", $n);
        } else {
            $no = "0001";
        }
        
        $kode_laporan2 = "SKT".date('ymd').$no;

        $kode_laporan = $kode_laporan2;

        $id_product = $this->input->post('id_product',TRUE);
        $gejala = $this->input->post('gejala',TRUE);
        $keterangan = $this->input->post('keterangan',TRUE);
        $tgl_laporan = $this->input->post('tgl_laporan',TRUE);
        $kategorihs = $this->input->post('kategorihs',TRUE);
        $kode_mitra = $this->session->userdata('kode_mitra');
        
        $data = array(

            'id_product' => $id_product,
            'kode_laporan' => $kode_laporan,
            'gejala' => $gejala,
            'keterangan' => $keterangan,
            'tgl_laporan' => $tgl_laporan,
            'kode_mitra' => $kode_mitra,
            'fotohs1' => $foto1,
            'fotohs2' => $foto2,
            'fotohs3' => $foto3,
            'kategorihs' => $kategorihs,
     
                
        );

        $this->db->insert('kesehatan', $data);

        redirect('bisnis/kesehatan');
        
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
        $kode_mitra = $this->session->userdata('kode_mitra');
        
        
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
            'kode_mitra' => $kode_mitra,
     
                
        );
    
        $this->db->insert('recording', $data);
    
        redirect('bisnis/recording');
        
    }

    public function detail_laporan($kode) {

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Detail Laporan Hewan Sakit',
            'kesehatan' => $this->bisnis_model->detaillaporan($kode)->row(),
            'penanganan' => $this->bisnis_model->get_penanganan($kode)->result(),
            'sehat' => $this->bisnis_model->get_sehat($kode)->row(),
            
        );

        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/kesehatan_detail');
        $this->load->view('templates/bisnis_footer');

    }

    public function detail_recording($kode) {

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Detail Recording',
            'recording' => $this->bisnis_model->detailrecording($kode)->row(),
            'penanganan' => $this->bisnis_model->get_penanganan($kode)->result(),
            'sehat' => $this->bisnis_model->get_sehat($kode)->row(),
            
        );
    
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/recording_detail');
        $this->load->view('templates/bisnis_footer');
    
    }

    public function penanganan($id){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Laporan Penanganan',
            'recording' => $this->bisnis_model->detailrecording($id)->row(),
            

        );
       
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/laporpenanganan');
		$this->load->view('templates/bisnis_footer');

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
        $kode_mitra = $this->session->userdata('kode_mitra');
        
        $data = array(

            'kode_recording' => $kode_recording,
            'penanganan' => $penanganan,
            'detail_penanganan' => $detail_penanganan,
            'tgl_penanganan' => $tgl_penanganan,
            'img_penanganan' => $img_penanganan,
            'kode_mitra' => $kode_mitra,
                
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

        redirect('bisnis/detail_recording/'.$kode_recording);
        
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

        redirect('bisnis/detail_recording/'.$kode_recording);
        
    }

    // keuangan

    public function keuangan(){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Keuangan',
            'ttlmasuk' => $this->bisnis_model->ttlmasuk(),
            'ttlkeluar' => $this->bisnis_model->ttlkeluar(),
            'ttlceo' => $this->bisnis_model->ttlceo(),

            'ttljmlkeluar' => $this->bisnis_model->ttljmlkeluar()->result_array(),

            
        );
       
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/keuangan');
		$this->load->view('templates/bisnis_footer');

    }

    public function uangmasuk(){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Uang Masuk',
            'uangmasuk' => $this->bisnis_model->get_uangmasuk()->result(),
            
            
        );
       
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/uangmasuk');
		$this->load->view('templates/bisnis_footer');

    }

    public function tambahuangmasuk(){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
             
            'title' => 'Tambah Uang Masuk',
        );
       
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/tambahuangmasuk');
		$this->load->view('templates/bisnis_footer');

    }

    
    public function createuangmasuk() {

        $this->load->library("upload");

        $config['upload_path']          = './assets/img/buktitransfer/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->upload->initialize($config);
        $this->upload->do_upload('img_pemasukan');
        $img_pemasukan = $this->upload->data();
        $img_pemasukan = $img_pemasukan['file_name'];

        $keterangan = $this->input->post('keterangan',TRUE);
        $jenis_pemasukan = $this->input->post('jenis_pemasukan',TRUE);
        $jumlah_pemasukan = $this->input->post('jumlah_pemasukan',TRUE);
        $tgl_pemasukan = $this->input->post('tgl_pemasukan',TRUE);
        $kode_mitra = $this->session->userdata('kode_mitra');

        //membuang titik dengan menggunakan fungsi replace
        $jumlah= str_replace(",", "", $jumlah_pemasukan);
  
        $data = array(

            'keterangan' => $keterangan,
            'jenis_pemasukan' => $jenis_pemasukan,
            'jumlah_pemasukan' => $jumlah,
            'tgl_pemasukan' => $tgl_pemasukan,
            'kode_mitra' => $kode_mitra,
            'img_pemasukan' => $img_pemasukan,
                
        );

        $this->db->insert('uang_masuk', $data);

        redirect('bisnis/uangmasuk');
        
    }

    public function uangkeluar(){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Uang Keluar',
            'uangkeluar' => $this->bisnis_model->get_uangkeluar()->result(),
            
        );
       
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/uangkeluar');
		$this->load->view('templates/bisnis_footer');

    }

    public function tambahuangkeluar(){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
             
            'title' => 'Tambah Uang Keluar',
        );
       
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/tambahuangkeluar');
		$this->load->view('templates/bisnis_footer');

    }

    public function createuangkeluar() {

        $this->load->library("upload");

        $config['upload_path']          = './assets/img/buktitransfer/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->upload->initialize($config);
        $this->upload->do_upload('img_pengeluaran');
        $img_pengeluaran = $this->upload->data();
        $img_pengeluaran = $img_pengeluaran['file_name'];

        $keterangan = $this->input->post('keterangan',TRUE);
        // $peruntukan = $this->input->post('peruntukan',TRUE);
        $jenis_pengeluaran = $this->input->post('jenis_pengeluaran',TRUE);
        $jumlah_pengeluaran = $this->input->post('jumlah_pengeluaran',TRUE);
        $tgl_pengeluaran = $this->input->post('tgl_pengeluaran',TRUE);
        $kode_mitra = $this->session->userdata('kode_mitra');

        //membuang titik dengan menggunakan fungsi replace
        $jumlah= str_replace(",", "", $jumlah_pengeluaran);
  
        $data = array(

            'keterangan' => $keterangan,
            // 'peruntukan' => $peruntukan,
            'jenis_pengeluaran' => $jenis_pengeluaran,
            'jumlah_pengeluaran' => $jumlah,
            'tgl_pengeluaran' => $tgl_pengeluaran,
            'kode_mitra' => $kode_mitra,
            'img_pengeluaran' => $img_pengeluaran,
                
        );

        $this->db->insert('uang_keluar', $data);

        redirect('bisnis/uangkeluar');
        
    }

    // Pakan

    public function pakan(){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Data pakan',
            'ttlmasuk' => $this->bisnis_model->ttlmasuk(),
            'ttlkeluar' => $this->bisnis_model->ttlkeluar(),
            'ttlceo' => $this->bisnis_model->ttlceo(),

            'datapakan' => $this->bisnis_model->datapakan()->result_array(),
            'pakanmasuk' => $this->bisnis_model->pakanmasuk(),

            
        );
       
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/pakan');
		$this->load->view('templates/bisnis_footer');

    }

    public function pakankeluar(){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Data pakan Keluar',

            'pakankeluar' => $this->bisnis_model->pakankeluar()->result_array(),
            'pakanharian' => $this->bisnis_model->pakanharian()->result(),
            'pakanmasuk' => $this->bisnis_model->pakanmasuk(),
            
        );
       
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/pakankeluar');
		$this->load->view('templates/bisnis_footer');

    }

    public function pakanmasuk(){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Data pakan Masuk',

            'getpakanmasuk' => $this->bisnis_model->getpakanmasuk()->result_array(),
            'datapakan2' => $this->bisnis_model->datapakan2()->result(),
          
        );
       
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/pakanmasuk');
		$this->load->view('templates/bisnis_footer');

    }

    public function tambahrumus(){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Tambah Rumus',

            'datapakan2' => $this->bisnis_model->datapakan2()->result(),
          
        );
       
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/tambahrumus');
		$this->load->view('templates/bisnis_footer');

    }

    public function tambahpakanharian(){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Tambah Pakan Harian',

            'datapakan2' => $this->bisnis_model->datapakan2()->result(),
          
        );
       
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/tambahpakanharian');
		$this->load->view('templates/bisnis_footer');

    }

    public function detailrumus($id){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Detail Rumus',

            'detailrumus' => $this->bisnis_model->detailrumus($id)->row_array(),
            'datapakan2' => $this->bisnis_model->datapakan2()->result(),
          
        );
       
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/detailrumus');
		$this->load->view('templates/bisnis_footer');

    }

    public function detailpakanharian($id){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Detail Pakan Harian',

            'detailpakanharian' => $this->bisnis_model->detailpakanharian($id)->row_array(),
            'datapakan2' => $this->bisnis_model->datapakan2()->result(),
          
        );
       
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/detailpakanharian');
		$this->load->view('templates/bisnis_footer');

    }

    public function hapuspakanrumus($id) {

        $detailrumus = $this->db->get_where('item_rumuspakan', ['id_itemrumus' => $id ])->row_array();

        $id_detail = $detailrumus['id_rumuspakan'];

        $where = array('id_itemrumus' => $id);
        $this->bisnis_model->hapuspakanrumus($where);
        redirect('bisnis/detailrumus/'.$id_detail);
		
    }

    public function hapusdetailharian($id) {

        $detailpakanharian = $this->db->get_where('item_pakanharian', ['id_itempakanharian' => $id ])->row_array();

        $id_detail = $detailpakanharian['id_pakanharian'];

        $where = array('id_itempakanharian' => $id);
        $this->bisnis_model->hapusdetailharian($where);
        redirect('bisnis/detailpakanharian/'.$id_detail);
		
    }

    public function createpakanrumus() {

        $id_pakan = $this->input->post('id_pakan',TRUE);
        $jml_penggunaan = $this->input->post('jml_penggunaan',TRUE);
        $id_rumuspakan = $this->input->post('id_rumuspakan',TRUE);


        $data = array(

            'id_pakan' => $id_pakan,
            'id_rumuspakan' => $id_rumuspakan,
            'jml_penggunaan' => $jml_penggunaan,
            
        );

        $this->db->insert('item_rumuspakan', $data);

        redirect('bisnis/detailrumus/'.$id_rumuspakan);

    }

    public function createdetailharian() {

        $id_pakan = $this->input->post('id_pakan',TRUE);
        $jml_harian = $this->input->post('jml_harian',TRUE);
        $id_pakanharian = $this->input->post('id_pakanharian',TRUE);


        $data = array(

            'id_pakan' => $id_pakan,
            'id_pakanharian' => $id_pakanharian,
            'jml_harian' => $jml_harian,
            
        );

        $this->db->insert('item_pakanharian', $data);

        redirect('bisnis/detailpakanharian/'.$id_pakanharian);

    }

    public function createpakan() {

        $nama_pakan = $this->input->post('nama_pakan',TRUE);
        $harga_pakan = $this->input->post('harga_pakan',TRUE);
        $kode_mitra = $this->input->post('kode_mitra',TRUE);


        $data = array(

            'nama_pakan' => $nama_pakan,
            'kode_mitra' => $kode_mitra,
            'harga_pakan' => $harga_pakan,
            
        );

        $this->db->insert('tb_pakan', $data);

        redirect('bisnis/pakan');

    }

    public function createpakankeluar() {
        // Ambil data dari input
        $pakanharian = $this->input->post('pakanharian', TRUE);
        $tgl_keluar = $this->input->post('tgl_keluar', TRUE);
        $kode_mitra = $this->input->post('kode_mitra', TRUE);
        
        // Ambil data dari tabel item_pakanharian berdasarkan id_pakanharian
        $this->db->select('*');
        $this->db->from('item_pakanharian');
        $this->db->where('id_pakanharian', $pakanharian);
        $query10 = $this->db->get()->result_array();
    
        // Persiapkan array untuk insert
        $data = [];
        foreach ($query10 as $rows10) {
            // Siapkan data untuk setiap item yang ingin diinsert
            $data[] = array(
                'id_pakanharian' => $pakanharian,
                'id_pakan' => $rows10['id_pakan'], // Ambil id_pakan dari hasil query
                'jml_pakankeluar' => $rows10['jml_harian'], // Menggunakan jml_harian dari item
                'kode_mitra' => $kode_mitra,
                'tgl_keluar' => $tgl_keluar,
            );
        }
    
        // Lakukan insert batch jika data tidak kosong
        if (!empty($data)) {
            $this->db->insert_batch('tb_pakankeluar', $data);
        }
    
        // Redirect setelah insert
        redirect('bisnis/pakankeluar');
    }

    public function createpakanmasuk() {

        $id_pakan = $this->input->post('id_pakan',TRUE);
        $jml_masuk = $this->input->post('jml_masuk',TRUE);
        $tgl_masuk = $this->input->post('tgl_masuk',TRUE);
        $kode_mitra = $this->input->post('kode_mitra',TRUE);


        $data = array(

            'id_pakan' => $id_pakan,
            'jml_pakanmasuk' => $jml_masuk,
            'kode_mitra' => $kode_mitra,
            'tgl_masuk' => $tgl_masuk,
            
        );

        $this->db->insert('tb_pakanmasuk', $data);

        redirect('bisnis/pakanmasuk');

    }

    public function createrumuspakan() {

        $this->db->trans_start();

        $nama_rumus = $this->input->post('nama_rumus');
        $jumlah_hewan = $this->input->post('jumlah_hewan');
        $kode_mitra = $this->input->post('kode_mitra');

        $rumus = array(

            'nama_rumus' => $nama_rumus,
            'jumlah_hewan' => $jumlah_hewan,
            'kode_mitra' => $kode_mitra,
            
        );

        $this->db->insert('rumus_pakan', $rumus);
        $id_rumus = $this->db->insert_id();

        
        $i = 0; // untuk loopingnya
        $id_pakan = $this->input->post('id_pakan');
        $jml_penggunaan = $this->input->post('jml_penggunaan');

        if ($id_pakan[0] !== null) 
        {
          foreach ($id_pakan as $row) 
          {
            // Insert Data Item Product

            $data = [
              'id_rumuspakan'=>$id_rumus,
              'id_pakan'=>$row,
              'jml_penggunaan'=>$jml_penggunaan[$i],
            ];
    
            $insert = $this->db->insert('item_rumuspakan', $data);

            if ($insert) {

              $i++;

            }

           
           
          }
         
        }


        $this->db->trans_complete();

        redirect('bisnis/kalkulatorpakan');
		

        // $id_pakan = $this->input->post('id_pakan');
        // $jml_penggunaan = $this->input->post('jml_penggunaan');

        // $data = [];

        // foreach ($id_pakan as $key => $nama) {
        //     if (!empty($nama) && !empty($jml_penggunaan[$key])) {
        //         $data[] = [
        //             'id_rumuspakan'=> $id_rumus,
        //             'id_pakan' => $nama,
        //             'jml_penggunaan' => $jml_penggunaan[$key]
        //         ];
        //     }
        // }

        // var_dump($data);
        // die;


        // if (!empty($data)) {

        //     $this->bisnis_model->insert_multiple($data);

        // } else {


        // }

        // $this->db->trans_complete();

        // redirect('bisnis/kalkulatorpakan');
    }

    public function createpakanharian() {

        $this->db->trans_start();

        $nama_pakanharian = $this->input->post('nama_pakanharian');
        $kode_mitra = $this->input->post('kode_mitra');

        $rumus = array(

            'nama_pakanharian' => $nama_pakanharian,
            'kode_mitra' => $kode_mitra,
            
        );

        $this->db->insert('pakan_harian', $rumus);
        $id_rumus = $this->db->insert_id();

        
        $i = 0; // untuk loopingnya
        $id_pakan = $this->input->post('id_pakan');
        $jml_harian = $this->input->post('jml_harian');

        if ($id_pakan[0] !== null) 
        {
          foreach ($id_pakan as $row) 
          {
            // Insert Data Item Product

            $data = [
              'id_pakanharian'=>$id_rumus,
              'id_pakan'=>$row,
              'jml_harian'=>$jml_harian[$i],
            ];
    
            $insert = $this->db->insert('item_pakanharian', $data);

            if ($insert) {

              $i++;

            }

           
           
          }
         
        }


        $this->db->trans_complete();

        redirect('bisnis/pakanharian');
		
    }

    public function kalkulatorpakan(){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Data pakan',
            'ttlmasuk' => $this->bisnis_model->ttlmasuk(),
            'ttlkeluar' => $this->bisnis_model->ttlkeluar(),
            'ttlceo' => $this->bisnis_model->ttlceo(),
            'jmlhewanrumus' => $this->bisnis_model->jmlhewanrumus(),

            'rumuspakan' => $this->bisnis_model->rumuspakan()->result_array(),
           
            'pakanmasuk' => $this->bisnis_model->pakanmasuk(),

            
        );
       
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/kalkulatorpakan');
		$this->load->view('templates/bisnis_footer');

    }

    public function pakanharian(){

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Data pakan',
            'ttlmasuk' => $this->bisnis_model->ttlmasuk(),
            'ttlkeluar' => $this->bisnis_model->ttlkeluar(),
            'ttlceo' => $this->bisnis_model->ttlceo(),
            'jmlhewanrumus' => $this->bisnis_model->jmlhewanrumus(),

            'rumuspakan' => $this->bisnis_model->rumuspakan()->result_array(),
            'pakanharian' => $this->bisnis_model->pakanharian()->result_array(),
           
            'pakanmasuk' => $this->bisnis_model->pakanmasuk(),

            
        );
       
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/pakanharian');
		$this->load->view('templates/bisnis_footer');

    }



    // Rangkuman

    function getPdBymitra() {

        $search = $this->input->post('search');
        $results = $this->bisnis_model->getPdBymitra($search);
        $selectajax = array();
        foreach ($results as $row) {
                $selectajax[] = array(
                    'id' => $row['id_product'],
                    'text' => "Kode Unik : " . $row['kode_unik'] . " | Jenis Produk : " . $row['jenis_produk'],
                );

                $this->output->set_content_type('application/json')->set_output(json_encode($selectajax));
        }
    }

    function hpp() {

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Rekapan HPP',
            'product' => $this->bisnis_model->get_product()->result_array(),
            
        );
        
        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/hpp');
		$this->load->view('templates/bisnis_footer');

    }

    public function detail_hpp($id) {

        $data = array(
            
            'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
            'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
            'title' => 'Detail HPP',
            'product' => $this->bisnis_model->detailproduct($id)->row(),

        );

        $this->load->view('templates/bisnis_header', $data);
        $this->load->view('bisnis/detail_hpp');
        $this->load->view('templates/bisnis_footer');

    }

    
}