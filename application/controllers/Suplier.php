<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Suplier extends CI_Controller
{

    public function __construct()
	{
		parent::__construct();

        if ($this->session->userdata('no_suplier') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/suplier');

        } 

        $this->load->model('Suplier_model','suplier_model');
        $this->load->library('form_validation');
        
	}

    public function index() {
        
        $data['suplier'] = $this->db->get_where('suplier', ['no_suplier' => $this->session->userdata('no_suplier')])->row_array();

        $data['title'] = 'Dashboard suplier';
        $data['jmlkebutuhan'] = $this->suplier_model->jmlkebutuhan();
        $data['ttlbelanja'] = $this->suplier_model->ttlbelanja();
        $data['ttlbyrsuplier'] = $this->suplier_model->ttlbyrsuplier();
        $data['ttlssuplier'] = $this->suplier_model->ttlssuplier();
        $data['jmlcust'] = $this->suplier_model->jmlcust();
        $data['jmlkomisi'] = $this->suplier_model->jmlkomisi()->result();
        $data['ttltagihanlainnya'] = $this->suplier_model->ttltagihanlainnya();
        $data['jmltagihan'] = $this->suplier_model->jmltagihan();
        
        

        $this->load->view('templates/suplier_header', $data);
        $this->load->view('suplier/index');
        $this->load->view('templates/admin_footer');

    }


    public function kebutuhan() {

        
        $data['suplier'] = $this->db->get_where('suplier', ['no_suplier' => $this->session->userdata('no_suplier')])->row_array();

        $data['title'] = 'kebutuhan';
        $data['kebutuhan'] = $this->suplier_model->get_kebutuhan()->result();
        

        $this->load->view('templates/suplier_header', $data);
        $this->load->view('suplier/kebutuhan');
        $this->load->view('templates/admin_footer');

    }

    public function ssuplier() {

        
        $data['suplier'] = $this->db->get_where('suplier', ['no_suplier' => $this->session->userdata('no_suplier')])->row_array();

        $data['title'] = 'Sapi Suplier';
        $data['ssuplier'] = $this->suplier_model->get_ssuplier()->result();
        $data['jmlssuplier'] = $this->suplier_model->jmlssuplier();
        $data['ttlssuplier'] = $this->suplier_model->ttlssuplier();
        
        

        $this->load->view('templates/suplier_header', $data);
        $this->load->view('suplier/ssuplier');
        $this->load->view('templates/admin_footer');

    }

    public function keuangan() {

        
        $data['suplier'] = $this->db->get_where('suplier', ['no_suplier' => $this->session->userdata('no_suplier')])->row_array();

        $data['title'] = 'Keuangan Suplier';
        $data['keuangan'] = $this->suplier_model->get_keuangan()->result();
        $data['ttlbelanja'] = $this->suplier_model->ttlbelanja();
        $data['jmlssuplier'] = $this->suplier_model->jmlssuplier();
        $data['ttlssuplier'] = $this->suplier_model->ttlssuplier();
        $data['ttlbyrsuplier'] = $this->suplier_model->ttlbyrsuplier();
        $data['ttltagihanlainnya'] = $this->suplier_model->ttltagihanlainnya();
        

        $this->load->view('templates/suplier_header', $data);
        $this->load->view('suplier/keuangan');
        $this->load->view('templates/admin_footer');

    }

    public function tagihanlainnya() {

        
        $data['suplier'] = $this->db->get_where('suplier', ['no_suplier' => $this->session->userdata('no_suplier')])->row_array();

        $data['title'] = 'Tagihan Lainnya';
        $data['tagihan'] = $this->suplier_model->get_tagihan()->result();
        $data['jmltagihan'] = $this->suplier_model->jmltagihan();
        $data['ttltagihanlainnya'] = $this->suplier_model->ttltagihanlainnya();
        
        $this->load->view('templates/suplier_header', $data);
        $this->load->view('suplier/tagihanlainnya');
        $this->load->view('templates/admin_footer');

    }

    public function belanjasuplier() {

        
        $data['suplier'] = $this->db->get_where('suplier', ['no_suplier' => $this->session->userdata('no_suplier')])->row_array();

        $data['title'] = 'Sapi Di Supply';
        $data['belanjasuplier'] = $this->suplier_model->get_belanjasuplier()->result();
        $data['ttlhewanbelanja'] = $this->suplier_model->ttlhewanbelanja();
        $data['ttlbelanja'] = $this->suplier_model->ttlbelanja();
        
        $this->load->view('templates/suplier_header', $data);
        $this->load->view('suplier/belanjasuplier');
        $this->load->view('templates/admin_footer');

    }

    public function tambahbelanja() {


        $data['suplier'] = $this->db->get_where('suplier', ['no_suplier' => $this->session->userdata('no_suplier')])->row_array();

        $data['title'] = 'Tambah Belanja';

        $this->load->view('templates/suplier_header', $data);
        $this->load->view('suplier/tambahbelanja');
        $this->load->view('templates/admin_footer');

    }


    public function createbelanja() {

        $config['upload_path']          = './assets/img/buktitransfer/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->load->library('upload', $config);
        $this->upload->do_upload('bukti_belanja');

        $bukti_belanja = $this->upload->data();
        $bukti_belanja = $bukti_belanja['file_name'];

        $judul_belanja = $this->input->post('judul_belanja',TRUE);
        $keterangan = $this->input->post('keterangan',TRUE);
        $jumlah_hewan = $this->input->post('jumlah_hewan',TRUE);
        $total_belanja2 = $this->input->post('total_belanja',TRUE);
        $total_belanja = str_replace(",", "", $total_belanja2);
        $tgl_belanja = $this->input->post('tgl_belanja',TRUE);
        $id_suplier = $this->session->userdata('id_suplier');

        $data = array(

            'judul_belanja' => $judul_belanja,
            'keterangan' => $keterangan,
            'jumlah_hewan' => $jumlah_hewan,
            'total_belanja' => $total_belanja,
            'tgl_belanja' => $tgl_belanja,
            'id_suplier' => $id_suplier,
            'bukti_belanja' => $bukti_belanja,
            
        );

        $this->db->insert('belanja_suplier', $data);

        redirect('suplier/belanjasuplier');

    }

    public function tambahssapi() {

        
        $data['suplier'] = $this->db->get_where('suplier', ['no_suplier' => $this->session->userdata('no_suplier')])->row_array();

        $data['title'] = 'Sapi Suplier';

        $this->load->view('templates/suplier_header', $data);
        $this->load->view('suplier/tambahssapi');
        $this->load->view('templates/admin_footer');

    }

    public function createssapi() {

        $config['upload_path']          = './assets/img/fotoproduct/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->load->library('upload', $config);
        $this->upload->do_upload('img_ssuplier');

        $img_ssuplier = $this->upload->data();
        $img_ssuplier = $img_ssuplier['file_name'];

        $config['upload_path']          = './assets/img/fotoproduct/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->load->library('upload', $config);
        $this->upload->do_upload('img_ssuplier2');

        $img_ssuplier2 = $this->upload->data();
        $img_ssuplier2 = $img_ssuplier2['file_name'];

        $config['upload_path']          = './assets/img/fotoproduct/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->load->library('upload', $config);
        $this->upload->do_upload('img_ssuplier3');

        $img_ssuplier3 = $this->upload->data();
        $img_ssuplier3 = $img_ssuplier3['file_name'];

        $kode_ssuplier = $this->input->post('kode_ssuplier',TRUE);
        $jenis_ssuplier = $this->input->post('jenis_ssuplier',TRUE);
        $bobot_ssuplier = $this->input->post('bobot_ssuplier',TRUE);
        $harga_ssuplier = $this->input->post('harga_ssuplier',TRUE);
        $kategori_ssuplier = $this->input->post('kategori_ssuplier',TRUE);
        $tgl_ssuplier = $this->input->post('tgl_ssuplier',TRUE);
        $id_suplier = $this->session->userdata('id_suplier');

        $data = array(

            'kode_ssuplier' => $kode_ssuplier,
            'jenis_ssuplier' => $jenis_ssuplier,
            'bobot_ssuplier' => $bobot_ssuplier,
            'harga_ssuplier' => $harga_ssuplier,
            'kategori_ssuplier' => $kategori_ssuplier,
            'img_ssuplier' => $img_ssuplier,
            'img_ssuplier2' => $img_ssuplier2,
            'img_ssuplier3' => $img_ssuplier3,
            'tgl_ssuplier' => $tgl_ssuplier,
            'id_suplier' => $id_suplier,
            
        );

        $this->db->insert('sapi_suplier', $data);

        redirect('suplier/ssuplier');

    }

    public function updatessuplier() {

        $config['upload_path']          = './assets/img/fotoproduct/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->load->library('upload', $config);
        $this->upload->do_upload('img_ssuplier');

        $img_ssuplier = $this->upload->data();
        $img_ssuplier = $img_ssuplier['file_name'];

        $id_ssuplier = $this->input->post('id_ssuplier',TRUE);
        $kode_ssuplier = $this->input->post('kode_ssuplier',TRUE);
        $jenis_ssuplier = $this->input->post('jenis_ssuplier',TRUE);
        $bobot_ssuplier = $this->input->post('bobot_ssuplier',TRUE);
        $harga_ssuplier = $this->input->post('harga_ssuplier',TRUE);
        $tgl_ssuplier = $this->input->post('tgl_ssuplier',TRUE);
        
        if (! $this->upload->do_upload('img_ssuplier')) {

            $data = array(

                'kode_ssuplier' => $kode_ssuplier,
                'jenis_ssuplier' => $jenis_ssuplier,
                'bobot_ssuplier' => $bobot_ssuplier,
                'harga_ssuplier' => $harga_ssuplier,
                'tgl_ssuplier' => $tgl_ssuplier,
                
            );
    

        } else {

            $data = array(

                'kode_ssuplier' => $kode_ssuplier,
                'jenis_ssuplier' => $jenis_ssuplier,
                'bobot_ssuplier' => $bobot_ssuplier,
                'harga_ssuplier' => $harga_ssuplier,
                'img_ssuplier' => $img_ssuplier,
                'tgl_ssuplier' => $tgl_ssuplier,
                
            );
        }
     
        $where = array(
            'id_ssuplier' => $id_ssuplier
        );

        $this->db->where($where);
        $this->db->update('sapi_suplier',$data);

        redirect('suplier/ssuplier');

    }

    public function tambahtagihan() {


        $data['suplier'] = $this->db->get_where('suplier', ['no_suplier' => $this->session->userdata('no_suplier')])->row_array();

        $data['title'] = 'Tambah Tagihan';

        $this->load->view('templates/suplier_header', $data);
        $this->load->view('suplier/tambahtagihan');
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
        $status_tagihan = 1;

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

        redirect('suplier/tagihanlainnya');

    }

    

    public function kebutuhan_detail($kode) {

        
        $data['suplier'] = $this->db->get_where('suplier', ['no_suplier' => $this->session->userdata('no_suplier')])->row_array();

        $data['title'] = 'Detail Kebutuhan';
        $data['kebutuhan_detail'] = $this->suplier_model->kebutuhan_detail($kode)->row();
        
        $this->load->view('templates/suplier_header', $data);
        $this->load->view('suplier/kebutuhan_detail');
        $this->load->view('templates/admin_footer');
    }

    public function tambah_pengajuan($kode) {

        
        $data['suplier'] = $this->db->get_where('suplier', ['no_suplier' => $this->session->userdata('no_suplier')])->row_array();

        $data['title'] = 'Tambah Kebutuhan';
        
        $this->load->view('templates/suplier_header', $data);
        $this->load->view('suplier/tambah_pengajuan');
        $this->load->view('templates/admin_footer');

    }

    
    public function akun(){

        $data['suplier'] = $this->db->get_where('suplier', ['no_suplier' => $this->session->userdata('no_suplier')])->row_array();

        $data['title'] = 'Akun Suplier';
        $data['akunsuplier'] = $this->suplier_model->akunsuplier()->row();
        
        $this->load->view('templates/suplier_header', $data);
        $this->load->view('suplier/akun');
        $this->load->view('templates/admin_footer');
    }

    public function akunedit(){

        $data['suplier'] = $this->db->get_where('suplier', ['no_suplier' => $this->session->userdata('no_suplier')])->row_array();

        $data['title'] = 'Edit Akun Suplier';
        $data['akunsuplier'] = $this->suplier_model->akunsuplier()->row();

        $this->load->view('templates/suplier_header', $data);
        $this->load->view('suplier/akunedit');
        $this->load->view('templates/admin_footer');
    }

    public function update_akunsuplier(){

        $kode_suplier = $this->input->post('kode_suplier',TRUE);
        $nama_suplier = $this->input->post('nama_suplier',TRUE);
        $no_suplier = $this->input->post('no_suplier',TRUE);
        $lokasi_suplier = $this->input->post('lokasi_suplier',TRUE);
        

        $data = array(

            'nama_suplier' => $nama_suplier,
            'kode_suplier' => $kode_suplier,
            'no_suplier' => $no_suplier,
            'lokasi_suplier' => $lokasi_suplier,
            
        );

        $where = array(
            'kode_suplier' => $kode_suplier
        );

        $this->db->where($where);
        $this->db->update('suplier',$data);

        redirect('suplier/akun');  
    }

    public function hapus_ssuplier($id)
   {
       $this->db->delete('sapi_suplier', array('id_ssuplier' => $id));
       redirect('suplier/ssuplier');
   }

   public function edit_ssuplier($id){

    $data['suplier'] = $this->db->get_where('suplier', ['no_suplier' => $this->session->userdata('no_suplier')])->row_array();

    $data['title'] = 'Edit Sapi Suplier';
    $data['editssuplier'] = $this->suplier_model->editssuplier($id)->row();

    $this->load->view('templates/suplier_header', $data);
    $this->load->view('suplier/edit_ssuplier');
    $this->load->view('templates/admin_footer');
}

    public function edit_password(){

        
        $data = array(
            
            'suplier' => $this->db->get_where('suplier', ['no_suplier' => $this->session->userdata('no_suplier')])->row_array(),
            'title' => 'Edit Password Suplier',
            'akunsuplier' => $this->suplier_model->akunsuplier()->row(),

        );

        $this->form_validation->set_rules('password_lama', 'Password Lama', 'required|trim');
        $this->form_validation->set_rules('password_baru', 'Password Baru', 'required|trim|min_length[3]|matches[password_baru2]');
        $this->form_validation->set_rules('password_baru2', 'Konfirmasi Password Baru', 'required|trim|min_length[3]|matches[password_baru]');

        if ($this->form_validation->run() == false) {

            $this->load->view('templates/suplier_header', $data);
            $this->load->view('suplier/edit_password');
            $this->load->view('templates/admin_footer');

        } else {

            $password_lama = $this->input->post('password_lama');
            $password_baru = $this->input->post('password_baru');

            if (!password_verify($password_lama, $data['suplier']['password_suplier'])) {

                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Password Lama Salah </div>');

				redirect('suplier/edit_password');

            } else {

                if ($password_lama == $password_baru) {

                    $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Password Tidak Boleh Sama Dengan Password Lama </div>');

                    redirect('suplier/edit_password');

                } else {

                    $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);

                    $this->db->set('password_suplier', $password_hash);
                    $this->db->where('no_suplier', $this->session->userdata('no_suplier'));
                    $this->db->update('suplier');

                    $this->session->unset_userdata('no_suplier');
                    $this->session->unset_userdata('id_suplier');

                    $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Berhasil Mengganti Password </div>');
                    redirect('auth/suplier');

                }
            }
        }

        
    }

    public function foto_profile(){

        $data = array(
            
            'reseller' => $this->db->get_where('reseller', ['no_reseller' => $this->session->userdata('no_reseller')])->row_array(),
            'title' => 'Edit Foto Profile',
            'akunreseller' => $this->reseller_model->get_akunreseller()->row(),

        );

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

    

    



}