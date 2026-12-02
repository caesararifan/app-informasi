<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengiriman extends CI_Controller {

    public function index() {

        $this->load->model('pengiriman_model');


        $data = array(

            'mapkandang' => $this->db->get_where('auth_mapkandang', ['no_hp' => $this->session->userdata('no_hp')])->row_array(),
            'title' => 'Pengiriman',
            'keyword' => $this->input->get('keyword'),
            

        );

        $data['search_result'] = $this->pengiriman_model->search($data['keyword']);

        $this->load->view('templates/auth_header', $data);
		$this->load->view('pengiriman/index');
		$this->load->view('templates/auth_footer');
    }
    
    public function nusaqubogor($hari) {

        $this->load->model('Pengiriman_model','pengiriman_model');

        $data = array(

            'mapkandang' => $this->db->get_where('auth_mapkandang', ['no_hp' => $this->session->userdata('no_hp')])->row_array(),
            'title' => 'Surat jalan',
            'suratjalan1' => $this->pengiriman_model->suratjalanbogor1($hari)->result_array(),
            'suratjalan2' => $this->pengiriman_model->suratjalanbogor2($hari)->result_array(),

        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('pengiriman/nusaqubogor');
		$this->load->view('templates/auth_footer');
    }

    public function nusaqudepok($hari) {

        $this->load->model('Pengiriman_model','pengiriman_model');

        $data = array(

            'mapkandang' => $this->db->get_where('auth_mapkandang', ['no_hp' => $this->session->userdata('no_hp')])->row_array(),
            'title' => 'Surat jalan',
            'suratjalan1' => $this->pengiriman_model->suratjalandepok1($hari)->result_array(),
            'suratjalan2' => $this->pengiriman_model->suratjalandepok2($hari)->result_array(),

        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('pengiriman/nusaqudepok');
		$this->load->view('templates/auth_footer');
    }

    public function kambingdomba($hari) {

        $this->load->model('Pengiriman_model','pengiriman_model');

        $data = array(

            'mapkandang' => $this->db->get_where('auth_mapkandang', ['no_hp' => $this->session->userdata('no_hp')])->row_array(),
            'title' => 'Surat jalan',
            'suratjalan1' => $this->pengiriman_model->suratjalandomba1($hari)->result_array(),
            'suratjalan2' => $this->pengiriman_model->suratjalandomba2($hari)->result_array(),

        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('pengiriman/kambingdomba');
		$this->load->view('templates/auth_footer');
    }

    public function edit($kode) {

        if ($this->session->userdata('no_hp') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('mapkandang');

        } 

        $this->load->model('Mapkandang_model','mapkandang_model');

        $data = array(
            
            'mapkandang' => $this->db->get_where('auth_mapkandang', ['no_hp' => $this->session->userdata('no_hp')])->row_array(),
            'title' => 'Edit Map Kandang',
            'product' => $this->mapkandang_model->edit($kode)->row(),

        );
       
        $this->load->view('templates/auth_header', $data);
		$this->load->view('mapkandang/edit');
		$this->load->view('templates/auth_footer');

    }

    public function update() {

        $id_product = $this->input->post('id_product',TRUE);
        $no_kandang = $this->input->post('no_kandang',TRUE);

        $data = array(

            'no_kandang' => $no_kandang,
            
        );

        $where = array(
            'id_product' => $id_product
        );

        $this->db->where($where);
        $this->db->update('product',$data);

        redirect('mapkandang');
    }

    public function search()
	{
		$data['keyword'] = $this->input->get('keyword');
		$this->load->model('pengiriman_model');
        $data['title'] = 'Pengiriman';

		$data['search_result'] = $this->pengiriman_model->search($data['keyword']);
		
		$this->load->view('templates/auth_header', $data);
		$this->load->view('pengiriman/index');
		$this->load->view('templates/auth_footer');
	}

    
 
}

?>