<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Driver extends CI_Controller
{

    public function __construct()
	{
		parent::__construct();

        if ($this->session->userdata('no_driver') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/driver');

        } 



        $this->load->model('Driver_model','driver_model');
        $this->load->model('Suplier_model','suplier_model');
        $this->load->library('form_validation');
        
	}

    public function index() {
        
        $data['driver'] = $this->db->get_where('driver', ['no_driver' => $this->session->userdata('no_driver')])->row_array();

        $data['title'] = 'Dashboard Driver';

        $data['jmlsj'] = $this->driver_model->jmlsj();
        $data['jmlsapisj'] = $this->driver_model->jmlsapisj();
        $data['pengiriman'] = $this->driver_model->pengiriman()->result();

        $this->load->view('templates/driver_header', $data);
        $this->load->view('driver/index');
        $this->load->view('templates/admin_footer');

    }

    public function pengiriman($kode) {

        $data['driver'] = $this->db->get_where('driver', ['no_driver' => $this->session->userdata('no_driver')])->row_array();

        $data['title'] = 'Pengiriman';

        $data['produkkirim'] = $this->driver_model->produkkirim($kode)->result();

        $this->load->view('templates/driver_header', $data);
        $this->load->view('driver/pengiriman');
        $this->load->view('templates/admin_footer');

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
            $waktu_berangkat = date("Y-d-m H:i:s");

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
            $this->db->select('*');
            $this->db->from('alamat_produk3');
            $this->db->join('alamat', 'alamat_produk3.id_alamat = alamat.id_alamat', 'left');
            $this->db->where('alamat_produk3.id_product', $id_product);
            $user = $this->db->get()->row_array();

            $no_driver = $this->session->userdata('no_driver');
            $driverwa = $this->db->get_where('driver', ['no_driver' => $no_driver])->row_array();

            $nowacs = $user['no_penerima'];

            $list = '';

            $list .= 'Nama : *'.$driverwa['nama_driver'] .'*%0A';
            $list .= 'Nomor : *'.$driverwa['no_driver'] .'*%0A';
            $list .= 'Plat No : *'.$driverwa['plat_nomor'] .'*%0A%0A';
            $list .= 'Surat Jalan Yang Saya Kirim : *'.$kode_suratjalan.'*%0A%0A';
            $list .= 'Untuk status pengiriman bisa dilihat di member area customer atau di app.nusaqu.id/pengiriman %0A%0A';
            $list .= 'Berikut Saya Kirim Live Location Whatsapp%0A';
            $list .= 'Terima Kasih';
            

            redirect("https://wa.me/$nowacs?text=Hallo *".$user['nama_penerima']."*, saya driver pengiriman hewan qurban nusaQu dengan data diri : %0A%0A" .$list, 'refresh');

         
        } else {
            echo "Salah";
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
            $waktu_sampai = date("Y-d-m H:i:s");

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

            $data['driver'] = $this->db->get_where('driver', ['no_driver' => $this->session->userdata('no_driver')])->row_array();

            redirect('driver/pengiriman/'.$kode_suratjalan);

         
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

            redirect('driver');

    }

    public function riwayat() {
        
        $data['driver'] = $this->db->get_where('driver', ['no_driver' => $this->session->userdata('no_driver')])->row_array();

        $data['title'] = 'Dashboard Driver';

       
        $data['pengirimanselesai'] = $this->driver_model->pengirimanselesai()->result();

        $this->load->view('templates/driver_header', $data);
        $this->load->view('driver/riwayat');
        $this->load->view('templates/admin_footer');

    }

    public function akun() {
        
        $data['driver'] = $this->db->get_where('driver', ['no_driver' => $this->session->userdata('no_driver')])->row_array();

        $data['title'] = 'Akun Driver';

       
        $data['akundriver'] = $this->driver_model->akundriver()->row();

        $this->load->view('templates/driver_header', $data);
        $this->load->view('driver/akun');
        $this->load->view('templates/admin_footer');

    }
    
    public function detaildriver($id_driver) {
        $data['title'] = 'Detail Driver';
        
        // Ambil data driver berdasarkan ID
        $data['driver'] = $this->db->get_where('driver', ['id_driver' => $id_driver])->row_array();

        $this->load->view('templates/header', $data);
        $this->load->view('admin/detaildriver', $data);
        $this->load->view('templates/footer');
    }


}