<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mapkandang extends CI_Controller {

    public function index() {

        $data = array(

            'mapkandang' => $this->db->get_where('auth_mapkandang', ['no_hp' => $this->session->userdata('no_hp')])->row_array(),
            'title' => 'Map Kandang',

        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('mapkandang/index');
		$this->load->view('templates/auth_footer');
    }
    
    public function bogor() {

        $this->load->model('Mapkandang_model','mapkandang_model');

        $data = array(

            'mapkandang' => $this->db->get_where('auth_mapkandang', ['no_hp' => $this->session->userdata('no_hp')])->row_array(),
            'title' => 'Map Kandang',
            'bogor' => $this->mapkandang_model->get_databogor()->result_array(),

        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('mapkandang/bogor');
		$this->load->view('templates/auth_footer');
    }
    
    
    
    public function ciawi() {

        $this->load->model('Mapkandang_model','mapkandang_model');

        $data = array(

            'mapkandang' => $this->db->get_where('auth_mapkandang', ['no_hp' => $this->session->userdata('no_hp')])->row_array(),
            'title' => 'Map Kandang',
            'ciawi' => $this->mapkandang_model->get_dataciawi()->result_array(),

        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('mapkandang/ciawi');
		$this->load->view('templates/auth_footer');
    }

    public function ciseeng() {

        $this->load->model('Mapkandang_model','mapkandang_model');

        $data = array(

            'mapkandang' => $this->db->get_where('auth_mapkandang', ['no_hp' => $this->session->userdata('no_hp')])->row_array(),
            'title' => 'Map Kandang',
            'ciseeng' => $this->mapkandang_model->get_dataciseeng()->result_array(),

        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('mapkandang/ciseeng');
		$this->load->view('templates/auth_footer');
    }
    
     public function sasakpanjang() {

        $this->load->model('Mapkandang_model','mapkandang_model');

        $data = array(

            'mapkandang' => $this->db->get_where('auth_mapkandang', ['no_hp' => $this->session->userdata('no_hp')])->row_array(),
            'title' => 'Map Kandang',
            'sasakpanjang' => $this->mapkandang_model->get_datasasakpanjang()->result_array(),

        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('mapkandang/sasakpanjang');
		$this->load->view('templates/auth_footer');
    }


    public function domba() {

        $this->load->model('Mapkandang_model','mapkandang_model');

        $data = array(

            'mapkandang' => $this->db->get_where('auth_mapkandang', ['no_hp' => $this->session->userdata('no_hp')])->row_array(),
            'title' => 'Map Kandang',
            
            'domba' => $this->mapkandang_model->get_datadomba()->result_array(),

        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('mapkandang/domba');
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
		// Sanitize input data
		$id_product = $this->input->post('id_product', TRUE);
		$no_kandang = $this->input->post('no_kandang', TRUE);
		$posisi_kandang = $this->input->post('posisi_kandang', TRUE);
	
		// Begin database transaction
		$this->db->trans_start();
	
		try {
			// Find other products with the same no_kandang and posisi_kandang
			$duplicate_products = $this->db->select('id_product')
				->from('product')
				->where('no_kandang', $no_kandang)
				->where('posisi_kandang', $posisi_kandang)
				->where('id_product !=', $id_product)
				->get()
				->result_array();
	
			// If duplicate products exist
			if (!empty($duplicate_products)) {
				// Update all matching products to have no_kandang as 0
				$this->db->where('no_kandang', $no_kandang)
						 ->where('posisi_kandang', $posisi_kandang)
						 ->update('product', ['no_kandang' => '0']);
			}
	
			// Prepare data for current product update
			$update_data = [
				'no_kandang' => $no_kandang,
				'posisi_kandang' => $posisi_kandang
			];
	
			// Update the current product
			$this->db->where('id_product', $id_product)
					 ->update('product', $update_data);
	
			// Complete the transaction
			$this->db->trans_complete();
	
			// Check if the transaction was successful
			if ($this->db->trans_status() === FALSE) {
				// Log error or handle transaction failure
				log_message('error', 'Product update transaction failed');
				$this->session->set_flashdata('error', 'Failed to update product');
			} else {
				// Set success message
				$this->session->set_flashdata('success', 'Product updated successfully');
			}
		} catch (Exception $e) {
			// Handle any unexpected errors
			$this->db->trans_rollback();
			log_message('error', 'Product update error: ' . $e->getMessage());
			$this->session->set_flashdata('error', 'An unexpected error occurred');
		}
	
		// Redirect after update
		redirect('mapkandang');
	}
	

    
 
}

?>