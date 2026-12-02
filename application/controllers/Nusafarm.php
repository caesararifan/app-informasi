<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Nusafarm extends CI_Controller
{

    public function __construct()
	{
		parent::__construct();

        if ($this->session->userdata('no_pegawai') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/nusafarm');

        } 

        $this->load->model('Nusafarm_model','nusafarm_model');
        $this->load->model('Suplier_model','suplier_model');
        $this->load->library('form_validation');
        
	}

    public function index() {
        
        $data['nusafarm'] = $this->db->get_where('auth_nusafarm', ['no_pegawai' => $this->session->userdata('no_pegawai')])->row_array();

        $data['title'] = 'Dashboard Nusa Farm';
        $data['jmlrecordingsakit'] = $this->nusafarm_model->jmlrecordingsakit();
        $data['jmlobat'] = $this->nusafarm_model->jmlobat();
    
        $this->load->view('templates/nusafarm_header', $data);
        $this->load->view('nusafarm/index');
        $this->load->view('templates/admin_footer');

    }

    public function recording() {

        $this->load->library('pagination');
        $config['base_url'] = 'https://app.nusaqu.id/nusafarm/recording/';
        $config['total_rows'] = $this->nusafarm_model->jmlrecording();
        $config['per_page'] = 5;

        $config['full_tag_open'] = '<nav aria-label="Page navigation example"> <ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul></nav>';

        $config['first_link'] = 'First';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';

        $config['last_link'] = 'Last';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';

        $config['next_link'] = '&raquo';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';

        $config['prev_link'] = '&laquo';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';

       
        $config['cur_tag_open'] = '<li class="page-item active"> <a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';

        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';

        $config['attributes'] = array('class' => 'page-link');

        $this->pagination->initialize($config);
        
        $data['nusafarm'] = $this->db->get_where('auth_nusafarm', ['no_pegawai' => $this->session->userdata('no_pegawai')])->row_array();

        $data['title'] = 'Data Recording';
        $data['start'] = $this->uri->segment(3);
        $data['recording'] = $this->nusafarm_model->get_recording($config['per_page'], $data['start'])->result();
        $data['recordinglprn'] = $this->nusafarm_model->get_recordinglprn()->result();
        $data['jmlrecording'] = $this->nusafarm_model->jmlrecording();
        $data['jmlrecordingsakit'] = $this->nusafarm_model->jmlrecordingsakit();
        $data['jmlrecordingtrt'] = $this->nusafarm_model->jmlrecordingtrt();
        $data['jmlrecordingsembuh'] = $this->nusafarm_model->jmlrecordingsembuh();
        $data['jmlrecordingvaksin'] = $this->nusafarm_model->jmlrecordingvaksin();
 
        
        
        

        $this->load->view('templates/nusafarm_header', $data);
        $this->load->view('nusafarm/recording');
        $this->load->view('templates/admin_footer');

    }

    public function editrecording($kode) {

        $data = array(
        
            'nusafarm' => $this->db->get_where('auth_nusafarm', ['no_pegawai' => $this->session->userdata('no_pegawai')])->row_array(),
            'title' => 'Edit Recording',
            'recording' => $this->nusafarm_model->detailrecording($kode)->row(),
            
        );    
       
        $this->load->view('templates/nusafarm_header', $data);
        $this->load->view('nusafarm/edit_recording');
        $this->load->view('templates/admin_footer');

    }

    
    public function sakit() {

        $this->load->library('pagination');
        $config['base_url'] = 'https://app.nusaqu.id/nusafarm/sakit/';
        $config['total_rows'] = $this->nusafarm_model->jmlrecordingsakit();
        $config['per_page'] = 5;

        $config['full_tag_open'] = '<nav aria-label="Page navigation example"> <ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul></nav>';

        $config['first_link'] = 'First';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';

        $config['last_link'] = 'Last';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';

        $config['next_link'] = '&raquo';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';

        $config['prev_link'] = '&laquo';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';

       
        $config['cur_tag_open'] = '<li class="page-item active"> <a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';

        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';

        $config['attributes'] = array('class' => 'page-link');

        $this->pagination->initialize($config);
        
        $data['nusafarm'] = $this->db->get_where('auth_nusafarm', ['no_pegawai' => $this->session->userdata('no_pegawai')])->row_array();

        $data['title'] = 'Data Recording';
        $data['start'] = $this->uri->segment(3);
        $data['recording'] = $this->nusafarm_model->get_recordingskt($config['per_page'], $data['start'])->result();
        $data['jmlrecordingsakit'] = $this->nusafarm_model->jmlrecordingsakit();
        $data['jmlrecordingtrt'] = $this->nusafarm_model->jmlrecordingtrt();
        

        $this->load->view('templates/nusafarm_header', $data);
        $this->load->view('nusafarm/recordingskt');
        $this->load->view('templates/admin_footer');

    }

    public function sembuh() {

        $this->load->library('pagination');
        $config['base_url'] = 'https://app.nusaqu.id/nusafarm/sembuh/';
        $config['total_rows'] = $this->nusafarm_model->jmlrecordingsembuh();
        $config['per_page'] = 5;

        $config['full_tag_open'] = '<nav aria-label="Page navigation example"> <ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul></nav>';

        $config['first_link'] = 'First';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';

        $config['last_link'] = 'Last';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';

        $config['next_link'] = '&raquo';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';

        $config['prev_link'] = '&laquo';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';

       
        $config['cur_tag_open'] = '<li class="page-item active"> <a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';

        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';

        $config['attributes'] = array('class' => 'page-link');

        $this->pagination->initialize($config);
        
        $data['nusafarm'] = $this->db->get_where('auth_nusafarm', ['no_pegawai' => $this->session->userdata('no_pegawai')])->row_array();

        $data['title'] = 'Data Recording';
        $data['start'] = $this->uri->segment(3);
        $data['recording'] = $this->nusafarm_model->get_recordingsmb($config['per_page'], $data['start'])->result();
        // $data['recording'] = $this->nusafarm_model->get_recording()->result();
        $data['jmlrecordingsakit'] = $this->nusafarm_model->jmlrecordingsakit();
        $data['jmlrecordingsembuh'] = $this->nusafarm_model->jmlrecordingsembuh();
        

        $this->load->view('templates/nusafarm_header', $data);
        $this->load->view('nusafarm/recordingsmb');
        $this->load->view('templates/admin_footer');

    }

    public function vaksin() {

        $this->load->library('pagination');
        $config['base_url'] = 'https://app.nusaqu.id/nusafarm/vaksin/';
        $config['total_rows'] = $this->nusafarm_model->jmlrecordingvaksin();
        $config['per_page'] = 5;

        $config['full_tag_open'] = '<nav aria-label="Page navigation example"> <ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul></nav>';

        $config['first_link'] = 'First';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';

        $config['last_link'] = 'Last';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';

        $config['next_link'] = '&raquo';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';

        $config['prev_link'] = '&laquo';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';

       
        $config['cur_tag_open'] = '<li class="page-item active"> <a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';

        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';

        $config['attributes'] = array('class' => 'page-link');

        $this->pagination->initialize($config);
        
        $data['nusafarm'] = $this->db->get_where('auth_nusafarm', ['no_pegawai' => $this->session->userdata('no_pegawai')])->row_array();

        $data['title'] = 'Data Recording';
        $data['start'] = $this->uri->segment(3);
        $data['recording'] = $this->nusafarm_model->get_recordingvks($config['per_page'], $data['start'])->result();
        // $data['recording'] = $this->nusafarm_model->get_recording()->result();
        $data['jmlrecordingsakit'] = $this->nusafarm_model->jmlrecordingsakit();
        $data['jmlrecordingvaksin'] = $this->nusafarm_model->jmlrecordingvaksin();
        

        $this->load->view('templates/nusafarm_header', $data);
        $this->load->view('nusafarm/recordingvks');
        $this->load->view('templates/admin_footer');

    }

    public function tambah_recording(){


        $result_code = $this->input->post('id_karyawan');
    
        if ($result_code) {
    
            $id_product = substr($result_code,34);
    
            $user = $this->db->get_where('product', ['id_product' => $id_product])->row_array();
    
            $data['nusafarm'] = $this->db->get_where('auth_nusafarm', ['no_pegawai' => $this->session->userdata('no_pegawai')])->row_array();
            $data['title'] = 'Tambah Recording';
            $data['idproduk'] = $id_product;
            $data['nq'] = $user['kode_unik'];
            $data['jns'] = $user['jenis_produk'];
            $data['foto1'] = $user['foto1'];
            $data['foto2'] = $user['foto2'];
            $data['foto3'] = $user['foto3'];
            $data['bobot'] = $user['bobot'];
    
    
            $this->load->view('templates/nusafarm_header', $data);
            $this->load->view('nusafarm/tambah_recording');
            $this->load->view('templates/admin_footer');
           
            
        } else {
    
        
            $data['nusafarm'] = $this->db->get_where('auth_nusafarm', ['no_pegawai' => $this->session->userdata('no_pegawai')])->row_array();
            $data['title'] = 'Tambah Recording';
            $data['idproduk'] = '';
            $data['nq'] = '';
            $data['jns'] = '';
            $data['foto1'] = '';
            $data['foto2'] = '';
            $data['foto3'] = '';
            $data['bobot'] = '';
           
            $this->load->view('templates/nusafarm_header', $data);
            $this->load->view('nusafarm/tambah_recording');
            $this->load->view('templates/admin_footer');
            
        }
    
        
    
    }

    public function scanqr(){
      
       $data['nusafarm'] = $this->db->get_where('auth_nusafarm', ['no_pegawai' => $this->session->userdata('no_pegawai')])->row_array();
        
       $data['title'] = 'Scan QR code hewan';

       $this->load->view('templates/nusafarm_header', $data);
       $this->load->view('nusafarm/scanqr');
       $this->load->view('templates/admin_footer');

   }

   public function stokobat(){
      
    $data['nusafarm'] = $this->db->get_where('auth_nusafarm', ['no_pegawai' => $this->session->userdata('no_pegawai')])->row_array();
     
    $data['title'] = 'Stok Obat Nusa Farm';

    $data['stokobat'] = $this->nusafarm_model->get_stokobat()->result();

    $this->load->view('templates/nusafarm_header', $data);
    $this->load->view('nusafarm/stokobat');
    $this->load->view('templates/admin_footer');

   }

   public function tambah_obat() {

        
    $data['nusafarm'] = $this->db->get_where('auth_nusafarm', ['no_pegawai' => $this->session->userdata('no_pegawai')])->row_array();

    $data['title'] = 'Tambah Obat';
    
    $this->load->view('templates/nusafarm_header', $data);
    $this->load->view('nusafarm/tambah_obat');
    $this->load->view('templates/admin_footer');

   }

   public function createobat() {

    date_default_timezone_set('Asia/Jakarta');

    $sql = "SELECT MAX(MID(kode_obat,10,4)) AS kode_obat
            FROM tb_obat
            WHERE MID(kode_obat,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
    
    $query = $this->db->query($sql);

    if ($query->num_rows() > 0) {

        $row = $query->row();
        $n = ((int)$row->kode_obat) + 1;
        $no = sprintf("%'.04d", $n);

    } else {

        $no = "0001";

    }
    
    $kode_obat2 = "OBT".date('ymd').$no;

    $kode_obat = $kode_obat2;

    $merk = $this->input->post('merk',TRUE);
    $kandungan = $this->input->post('kandungan',TRUE);
    $satuan = $this->input->post('satuan',TRUE);
    $jumlah_detail = $this->input->post('jumlah_detail',TRUE);
    $keterangan = $this->input->post('keterangan',TRUE);
    $harga_obat = $this->input->post('harga_obat',TRUE);
    $definisi = $this->input->post('definisi',TRUE);

        
    $data = array(

        'kode_obat' => $kode_obat,
        'merk' => $merk,
        'kandungan' => $kandungan,
        'jumlah_detail' => $jumlah_detail,
        'satuan' => $satuan,
        'keterangan' => $keterangan,
        'harga_obat' => $harga_obat,
        'definisi' => $definisi,
            
    );

    $this->db->insert('tb_obat', $data);

    redirect('nusafarm/stokobat/');

   }

   public function tambah_stok() {

        
        $id_obat = $this->input->post('id_obat',TRUE);
        $tambah_stok = $this->input->post('tambah_stok',TRUE);

        $obat = $this->db->get_where('tb_obat', ['id_obat' => $id_obat])->row_array();

        $jumlah_detail = $obat['jumlah_detail'];

        $hasil = $jumlah_detail + $tambah_stok;

        $data = array(

            'jumlah_detail' => $hasil,
        );

        $where = array(

            'id_obat' => $id_obat
        );

        $this->db->where($where);
        $this->db->update('tb_obat',$data);

        redirect('nusafarm/stokobat');

   }


   public function scandetail(){
      
    $data['nusafarm'] = $this->db->get_where('auth_nusafarm', ['no_pegawai' => $this->session->userdata('no_pegawai')])->row_array();
     
    $data['title'] = 'Scan QR code hewan';

    $this->load->view('templates/nusafarm_header', $data);
    $this->load->view('nusafarm/scandetail');
    $this->load->view('templates/admin_footer');

}

public function detailhewan() {

    $this->load->model('Customer_model','customer_model');

    $result_code = $this->input->post('id_product');
    $id_product = substr($result_code,34);

    $data['hewan'] = $this->db->get_where('product', ['id_product' => $id_product])->row();
    $data['bobottabq'] = $this->customer_model->bobottabq($id_product)->result();
    $data['detrecording'] = $this->customer_model->detrecording($id_product)->result();
    $data['recordingsekarang'] = $this->customer_model->recordingsekarang($id_product)->row();

    $data['nusafarm'] = $this->db->get_where('auth_nusafarm', ['no_pegawai' => $this->session->userdata('no_pegawai')])->row_array();
    $data['title'] = 'Detail Hewan';
  

    $this->load->view('templates/nusafarm_header', $data);
    $this->load->view('nusafarm/detailhewan');
    $this->load->view('templates/admin_footer');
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

    redirect('nusafarm/recording');
    
}


public function updaterecording($kode_recording)
{
    $this->load->library("upload");

    $config['upload_path']   = './assets/img/fotoproduct/';
    $config['allowed_types'] = 'gif|jpg|jpeg|png|PNG';
    $config['max_size']      = 10000;
    $config['max_width']     = 10000;
    $config['max_height']    = 10000;

    // ambil data lama
    $record = $this->db->get_where('recording', ['kode_recording' => $kode_recording])->row();

    // FOTO 1
    $this->upload->initialize($config);
    if ($this->upload->do_upload('foto1')) {
        $foto1 = $this->upload->data('file_name');
    } else {
        $foto1 = $record->fotohs1;
    }

    // FOTO 2
    $this->upload->initialize($config);
    if ($this->upload->do_upload('foto2')) {
        $foto2 = $this->upload->data('file_name');
    } else {
        $foto2 = $record->fotohs2;
    }

    // FOTO 3
    $this->upload->initialize($config);
    if ($this->upload->do_upload('foto3')) {
        $foto3 = $this->upload->data('file_name');
    } else {
        $foto3 = $record->fotohs3;
    }

    $data = array(
        
        'judul'          => $this->input->post('judul', TRUE),
        'keterangan'     => $this->input->post('keterangan', TRUE),
        'tgl_recording'  => $this->input->post('tgl_recording', TRUE),
        'fotohs1'        => $foto1,
        'fotohs2'        => $foto2,
        'fotohs3'        => $foto3,
        'kategorihs'     => $this->input->post('kategorihs', TRUE),
    );

    $this->db->where('kode_recording', $kode_recording);
    $this->db->update('recording', $data);

    redirect('nusafarm/detail_recording/'.$kode_recording);
}

public function detail_recording($kode) {

    $data = array(
        
        'nusafarm' => $this->db->get_where('auth_nusafarm', ['no_pegawai' => $this->session->userdata('no_pegawai')])->row_array(),
        'title' => 'Detail Recording',
        'recording' => $this->nusafarm_model->detailrecording($kode)->row(),
        'penanganan' => $this->nusafarm_model->get_penanganan($kode)->result(),
        'sehat' => $this->nusafarm_model->get_sehat($kode)->row(),
        
    );

       $this->load->view('templates/nusafarm_header', $data);
       $this->load->view('nusafarm/detail_recording');
       $this->load->view('templates/admin_footer');

}

public function penanganan($id){

    $data = array(
        
        'nusafarm' => $this->db->get_where('auth_nusafarm', ['no_pegawai' => $this->session->userdata('no_pegawai')])->row_array(),
        
        'title' => 'Tambah Treatment',
        'recording' => $this->nusafarm_model->detailrecording($id)->row(),
        

    );
   
    $this->load->view('templates/nusafarm_header', $data);
    $this->load->view('nusafarm/tambah_penanganan');
    $this->load->view('templates/admin_footer');

}

function getDataObatReady() {

    $search = $this->input->post('search');
    $results = $this->nusafarm_model->getDataObatReady($search);
    $selectajax = array();
    foreach ($results as $row) {
            $selectajax[] = array(
                'id' => $row['id_obat'],
                'text' => $row['merk'] ." | ". $row['kandungan'] ." | ". $row['kode_obat'],
            );

            $this->output->set_content_type('application/json')->set_output(json_encode($selectajax));
    }
}

public function createpenanganan() {

    $this->load->library("upload");

    $config['upload_path']          = './assets/img/fotoproduct/';
    $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
    $config['max_size']             = 10000;
    $config['max_width']            = 10000;
    $config['max_height']           = 10000;

    $this->upload->initialize($config);
    $this->upload->do_upload('imgpenanganan');
    $imgpenanganan = $this->upload->data();
    $imgpenanganan = $imgpenanganan['file_name'];

    $config['upload_path']          = './assets/img/fotoproduct/';
    $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
    $config['max_size']             = 10000;
    $config['max_width']            = 10000;
    $config['max_height']           = 10000;

    $this->upload->initialize($config);
    $this->upload->do_upload('imgpenanganan2');
    $imgpenanganan2 = $this->upload->data();
    $imgpenanganan2 = $imgpenanganan2['file_name'];

    $config['upload_path']          = './assets/img/fotoproduct/';
    $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
    $config['max_size']             = 10000;
    $config['max_width']            = 10000;
    $config['max_height']           = 10000;

    $this->upload->initialize($config);
    $this->upload->do_upload('imgpenanganan3');
    $imgpenanganan3 = $this->upload->data();
    $imgpenanganan3 = $imgpenanganan3['file_name'];

    date_default_timezone_set('Asia/Jakarta');

    $sql = "SELECT MAX(MID(kode_penanganan,10,4)) AS kode_penanganan
            FROM penanganan
            WHERE MID(kode_penanganan,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
    
    $query = $this->db->query($sql);

    if ($query->num_rows() > 0) {
        $row = $query->row();
        $n = ((int)$row->kode_penanganan) + 1;
        $no = sprintf("%'.04d", $n);
    } else {
        $no = "0001";
    }
    
    $kode_penanganan2 = "TRE".date('ymd').$no;

    $kode_penanganan = $kode_penanganan2;

    $kode_recording = $this->input->post('kode_recording',TRUE);
    $penanganan = $this->input->post('penanganan',TRUE);
    $detail_penanganan = $this->input->post('detail_penanganan',TRUE);
    $tgl_penanganan = $this->input->post('tgl_penanganan',TRUE);
        
    $data = array(

        'kode_penanganan' => $kode_penanganan,
        'kode_recording' => $kode_recording,
        'penanganan' => $penanganan,
        'detail_penanganan' => $detail_penanganan,
        'tgl_penanganan' => $tgl_penanganan,
        'img_penanganan' => $imgpenanganan,
        'img_penanganan2' => $imgpenanganan2,
        'img_penanganan3' => $imgpenanganan3,
            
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

    $i = 0; // untuk loopingnya
    $id_obat = $this->input->post('id_obat');
    $dosis = $this->input->post('dosis');
 
    

        if ($id_obat[0] !== null) 
        {
          foreach ($id_obat as $row) 
          {
            $user = $this->db->get_where('tb_obat', ['id_obat' => $row])->result_array();

            foreach ($user as $rows) {

                $stok = $rows['jumlah_detail'];
                $hasil = $stok - $dosis[$i];
            
                $data2 = array(
                    
                    'jumlah_detail' => $hasil,
                );

                $where = array(
                    'id_obat' => $row,
                );

                $this->db->where($where);
                $this->db->update('tb_obat',$data2);


            }
            

            // Insert Data Item Product

            $data = [

              'kode_penanganan'=> $kode_penanganan,
              'id_obat'=> $row,
              'dosis'=> $dosis[$i]

            ];
    
            $insert = $this->db->insert('item_penanganan', $data);

            if ($insert) {

              $i++;

            }

            
          }
        }
        

    redirect('nusafarm/detail_recording/'.$kode_recording);
    
}

public function evaluasi($kode){

    $data = array(
        
        'nusafarm' => $this->db->get_where('auth_nusafarm', ['no_pegawai' => $this->session->userdata('no_pegawai')])->row_array(),
        
        'title' => 'Evaluasi Treatment',
        'evaluasi' => $this->nusafarm_model->evaluasipenanganan($kode)->row(),
        

    );
   
    $this->load->view('templates/nusafarm_header', $data);
    $this->load->view('nusafarm/tambah_evaluasi');
    $this->load->view('templates/admin_footer');

}

public function createevaluasi() {

    $this->load->library("upload");

    $config['upload_path']          = './assets/img/fotoproduct/';
    $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
    $config['max_size']             = 10000;
    $config['max_width']            = 10000;
    $config['max_height']           = 10000;

    $this->upload->initialize($config);
    $this->upload->do_upload('fotoeval1');
    $fotoeval1 = $this->upload->data();
    $fotoeval1 = $fotoeval1['file_name'];

    $config['upload_path']          = './assets/img/fotoproduct/';
    $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
    $config['max_size']             = 10000;
    $config['max_width']            = 10000;
    $config['max_height']           = 10000;

    $this->upload->initialize($config);
    $this->upload->do_upload('fotoeval2');
    $fotoeval2 = $this->upload->data();
    $fotoeval2 = $fotoeval2['file_name'];

    $config['upload_path']          = './assets/img/fotoproduct/';
    $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
    $config['max_size']             = 10000;
    $config['max_width']            = 10000;
    $config['max_height']           = 10000;

    $this->upload->initialize($config);
    $this->upload->do_upload('fotoeval3');
    $fotoeval3 = $this->upload->data();
    $fotoeval3 = $fotoeval3['file_name'];

    $kode_penanganan = $this->input->post('kode_penanganan',TRUE);
    $judul_evaluasi = $this->input->post('judul_evaluasi',TRUE);
    $keterangan_evaluasi = $this->input->post('keterangan_evaluasi',TRUE);
    $tgl_evaluasi = $this->input->post('tgl_evaluasi',TRUE);
        
    $data = array(

        'kode_penanganan' => $kode_penanganan,
        'judul_evaluasi' => $judul_evaluasi,
        'keterangan_evaluasi' => $keterangan_evaluasi,
        'tgl_evaluasi' => $tgl_evaluasi,
        'fotoeval1' => $fotoeval1,
        'fotoeval2' => $fotoeval2,
        'fotoeval3' => $fotoeval3,
            
    );

    $this->db->insert('evaluasi_penanganan', $data);

    $user = $this->db->get_where('penanganan', ['kode_penanganan' => $kode_penanganan])->row_array();

    redirect('nusafarm/detail_recording/'.$user['kode_recording']);
    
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

    redirect('nusafarm/detail_recording/'.$kode_recording);
    
}

public function search() {

    $data['keyword'] = $this->input->get('keyword');
    $data['title'] = 'Recording';

    $data['recording'] = $this->nusafarm_model->search($data['keyword']);
    
    $this->load->view('templates/nusafarm_header', $data);
    $this->load->view('nusafarm/search');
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