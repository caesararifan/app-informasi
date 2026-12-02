<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mbisnis extends CI_Controller
{

    public function __construct()

	{
		parent::__construct();

        if ($this->session->userdata('no_cmbisnis') == null) {   

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/mitrabisnis');

        } 

        $this->load->helper('string');
     
        $this->load->model('Mitrabisnis_model','mitrabisnis_model');
        $this->load->library('form_validation');    
        
	}

    public function index() {
        
        $data['mitrabisnis'] = $this->db->get_where('ceo_mitrabisnis', ['no_cmbisnis' => $this->session->userdata('no_cmbisnis')])->row_array();

        $data['title'] = 'Dashboard Mitra Bisnis';
        
        $data['jmlsmbisnis'] = $this->mitrabisnis_model->jmlsmbisnis();
        $data['proyeksi2'] = $this->mitrabisnis_model->proyeksi2()->result();
        $data['ttlkeluar'] = $this->mitrabisnis_model->ttlkeluar();

        $this->load->view('templates/mbisnis_header', $data);
        $this->load->view('mitrabisnis/index');
        $this->load->view('templates/admin_footer');

    }

    public function sapimitrabisnis() {

        
        $data['mitrabisnis'] = $this->db->get_where('ceo_mitrabisnis', ['no_cmbisnis' => $this->session->userdata('no_cmbisnis')])->row_array();

        $data['title'] = 'Sapi Mitra Bisnis';
        $data['sapimitrabisnis'] = $this->mitrabisnis_model->sapimitrabisnis()->result_array();
        $data['jml_smb'] = $this->mitrabisnis_model->jml_smb();
        $data['jml_smbsold'] = $this->mitrabisnis_model->jml_smbsold();
        $data['jml_smbnosold'] = $this->mitrabisnis_model->jml_smbnosold();
        
        $this->load->view('templates/mbisnis_header', $data);
        $this->load->view('mitrabisnis/sapimitrabisnis');
        $this->load->view('templates/admin_footer');
    }

    public function detailsapimitra($id) {

        $data['mitrabisnis'] = $this->db->get_where('ceo_mitrabisnis', ['no_cmbisnis' => $this->session->userdata('no_cmbisnis')])->row_array();

        $data['title'] = 'Detail Sapi Mitra';
        $data['detailsapimitra'] = $this->mitrabisnis_model->detailsapimitra($id)->row();
        
        $this->load->view('templates/mbisnis_header', $data);
        $this->load->view('mitrabisnis/detailsapimitra');
        $this->load->view('templates/admin_footer');
    }

    public function proyeksi() {

        
        $data['mitrabisnis'] = $this->db->get_where('ceo_mitrabisnis', ['no_cmbisnis' => $this->session->userdata('no_cmbisnis')])->row_array();

        $data['title'] = 'Proyeksi Mitra';
        $data['sapiproyeksi'] = $this->mitrabisnis_model->sapiproyeksi()->result_array();
        $data['jml_smb'] = $this->mitrabisnis_model->jml_smb();
        $data['jml_smbsold'] = $this->mitrabisnis_model->jml_smbsold();
        $data['jml_smbnosold'] = $this->mitrabisnis_model->jml_smbnosold();
        $data['proyeksi2'] = $this->mitrabisnis_model->proyeksi2()->result();
        
        $this->load->view('templates/mbisnis_header', $data);
        $this->load->view('mitrabisnis/proyeksi');
        $this->load->view('templates/admin_footer');
    }

    public function pembangunan() {

        
        $data['mitrabisnis'] = $this->db->get_where('ceo_mitrabisnis', ['no_cmbisnis' => $this->session->userdata('no_cmbisnis')])->row_array();

        $data['title'] = 'Uang Pembangunan';
        $data['uangkeluar'] = $this->mitrabisnis_model->get_uangkeluar()->result();
        $data['ttlkeluar'] = $this->mitrabisnis_model->ttlkeluar();
        
        $this->load->view('templates/mbisnis_header', $data);
        $this->load->view('mitrabisnis/pembangunan');
        $this->load->view('templates/admin_footer');
    }


    

    

    



}