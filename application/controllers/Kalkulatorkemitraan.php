<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kalkulatorkemitraan extends CI_Controller {

    public function index() {

        $data = array(
            
            'title' => 'Kalkulator Kemitraan Sapi',
           
        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('kalkulatorkemitraan/index');
		$this->load->view('templates/auth_footer');
    } 

    public function penggemukansapi() {

        $data = array(
            
            'title' => 'Kalkulator Kemitraan Sapi',
           
        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('kalkulatorkemitraan/penggemukansapi');
		$this->load->view('templates/auth_footer');
    } 

	public function hitung() {

		$jumlah_investasi = $this->input->post('jumlah_investasi');
	
		$lama_investasi = $this->input->post('lama_investasi');
		$data['lama_investasi'] = $lama_investasi;
		$kategori = $this->input->post('kategori');
		$data['kategori'] = $kategori;

		$jumlah = str_replace(",", "", $jumlah_investasi);
		$data['jumlah'] = $jumlah;

	

		if ($kategori == 1) {

			$kategori2 = 15000000;
			$presentase = 1.75;

			if ($jumlah < $kategori2) {
				
				$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Nominal investasi tidak sesuai dengan kategori hewan</div>');
				redirect('kalkulatorkemitraan');
				
			}

			if (fmod($jumlah, 15000000) == 0) {
				
					$modulus = 1;
					$jumlah2 = ($jumlah/$kategori2)-1;
					$jumlah2 = $jumlah2 + $modulus;

					$data['jumlah2'] = $jumlah2;

					$jumlah2bulat = floor($jumlah2);
					$data['jumlah2bulat'] = $jumlah2bulat;


					

				} else {

					$modulus = 0;
					$jumlah2 = ($jumlah/$kategori2)-1;
					
					$data['jumlah2'] = $jumlah2;

					$jumlah2bulat = floor($jumlah2);
					$data['jumlah2bulat'] = $jumlah2bulat;


				}
 
		} elseif ($kategori == 2) {

			$kategori2 = 25000000;
			$presentase = 1.85;

			if ($jumlah < $kategori2) {
				
				$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Nominal investasi tidak sesuai dengan kategori hewan</div>');
				redirect('kalkulatorkemitraan');
				
			}

			if (fmod($jumlah, 25000000) == 0) {
				
				$modulus = 1;
					$jumlah2 = ($jumlah/$kategori2)-1;
					$jumlah2 = $jumlah2 + $modulus;

					$data['jumlah2'] = $jumlah2;

					$jumlah2bulat = floor($jumlah2);
					$data['jumlah2bulat'] = $jumlah2bulat;


			} else {

				
				$modulus = 0;
				$jumlah2 = ($jumlah/$kategori2)-1;
				
				$data['jumlah2'] = $jumlah2;

				$jumlah2bulat = floor($jumlah2);
				$data['jumlah2bulat'] = $jumlah2bulat;

			}
		
		} elseif ($kategori == 3) {

			$kategori2 = 40000000;
			$presentase = 1.95;

			if ($jumlah < $kategori2) {
				
				$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Nominal investasi tidak sesuai dengan kategori hewan</div>');
				redirect('kalkulatorkemitraan');
				
			}

			if (fmod($jumlah, 40000000) == 0) {
				
				$modulus = 1;
					$jumlah2 = ($jumlah/$kategori2)-1;
					$jumlah2 = $jumlah2 + $modulus;

					$data['jumlah2'] = $jumlah2;

					$jumlah2bulat = floor($jumlah2);
					$data['jumlah2bulat'] = $jumlah2bulat;

			} else {

				
				$modulus = 0;
				$jumlah2 = ($jumlah/$kategori2)-1;
				
				$data['jumlah2'] = $jumlah2;

				$jumlah2bulat = floor($jumlah2);
				$data['jumlah2bulat'] = $jumlah2bulat;

			}

		} 


		$data['kategori2'] = $kategori2;

		
	

		// Jumlah Hewan Yang Di Dapat
		
		

		// Jumlah Sisa Hewan Dari Total Investasi

		$sisajumlah = $jumlah-($jumlah2bulat*$kategori2);
		$data['sisajumlah'] = $sisajumlah;

		


		if ($sisajumlah > 0) {
			$pangkat = pow(1+$presentase/100, $lama_investasi);
			$total1 = $kategori2*$pangkat;
			$total1 = floor($total1);
			
			$data['total1'] = $total1;
	
			// Keuntungan Bersih 
	
			$total2 = $total1 - $kategori2;
			$data['total2'] = $total2;
			
			// Roi Keuntungan
	
			$roi = $total2/$kategori2*100;
			$roi = number_format($roi, 2, '.', '');
	
			$data['roi'] = $roi;
			
	
			// Keutungan + Modal Sisa Hewan
			$pangkat2 = pow(1+$presentase/100, $lama_investasi);
			$total3 = $sisajumlah*$pangkat;
			$total3 = floor($total3);
			
			$data['total3'] = $total3;
	
			// Keutungan Bersih Sisa Hewan
	
			$total4 = $total3 - $sisajumlah;
			$data['total4'] = $total4;
	
			// ROI Keuntungan Sisa Hewan
	
			$roi2 = $total4/$sisajumlah*100;
			$roi2 = number_format($roi2, 2, '.', '');
	
			$data['roi2'] = $roi2;
		

		
		} else {

		$pangkat = pow(1+$presentase/100, $lama_investasi);
		$total1 = $kategori2*$pangkat;
		$total1 = floor($total1);
		
		$data['total1'] = $total1;

		// Keuntungan Bersih 

		$total2 = $total1 - $kategori2;
		$data['total2'] = $total2;
		
		// Roi Keuntungan

		$roi = $total2/$kategori2*100;
		$roi = number_format($roi, 2, '.', '');

		$data['roi'] = $roi;
		

		}
		

		// Keuntungan + Modal

		

		$data['title'] = 'Hasil Kalkulator';
		$this->load->view('templates/auth_header', $data);
		$this->load->view('kalkulatorkemitraan/hasil');
		$this->load->view('templates/auth_footer');


	}

    public function penggemukandomba() {

        $data = array(
            
            'title' => 'Kalkulator Kemitraan Domba/kambing',
           
        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('kalkulatorkemitraan/penggemukandomba');
		$this->load->view('templates/auth_footer');
    } 

    public function pembiakandomba() {

        $data = array(
            
            'title' => 'Kalkulator Pembiakan Domba',
           
        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('kalkulatorkemitraan/pembiakandomba');
		$this->load->view('templates/auth_footer');
    } 

    public function hitungpdomba() {

		$jumlah_investasipdomba = $this->input->post('jumlah_investasipdomba');
	
		$lama_investasipdomba = $this->input->post('lama_investasipdomba');
		$data['lama_investasipdomba'] = $lama_investasipdomba;

		$jumlah = str_replace(",", "", $jumlah_investasipdomba);
		$data['jumlah'] = $jumlah;

		$kategori2 = 2500000;
		$presentase = 1.95;
		if ($jumlah < $kategori2) {
			
			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Nominal investasi tidak sesuai</div>');
			redirect('kalkulatorkemitraan/penggemukandomba');
			
		}
		if (fmod($jumlah, 2500000) == 0) {
			
				$modulus = 1;
				$jumlah2 = ($jumlah/$kategori2)-1;
				$jumlah2 = $jumlah2 + $modulus;
				$data['jumlah2'] = $jumlah2;
				$jumlah2bulat = floor($jumlah2);
				$data['jumlah2bulat'] = $jumlah2bulat;
				
			} else {
				$modulus = 0;
				$jumlah2 = ($jumlah/$kategori2)-1;
				
				$data['jumlah2'] = $jumlah2;
				$jumlah2bulat = floor($jumlah2);
				$data['jumlah2bulat'] = $jumlah2bulat;
			}


		$data['kategori2'] = $kategori2;

		
	

		// Jumlah Hewan Yang Di Dapat
		
		

		// Jumlah Sisa Hewan Dari Total Investasi

		$sisajumlah = $jumlah-($jumlah2bulat*$kategori2);
		$data['sisajumlah'] = $sisajumlah;

		if ($sisajumlah > 0) {
			$pangkat = pow(1+$presentase/100, $lama_investasipdomba);
			$total1 = $kategori2*$pangkat;
			$total1 = floor($total1);
			
			$data['total1'] = $total1;
	
			// Keuntungan Bersih 
	
			$total2 = $total1 - $kategori2;
			$data['total2'] = $total2;
			
			// Roi Keuntungan
	
			$roi = $total2/$kategori2*100;
			$roi = number_format($roi, 2, '.', '');
	
			$data['roi'] = $roi;
			
	
			// Keutungan + Modal Sisa Hewan
			$pangkat2 = pow(1+$presentase/100, $lama_investasipdomba);
			$total3 = $sisajumlah*$pangkat;
			$total3 = floor($total3);
			
			$data['total3'] = $total3;
	
			// Keutungan Bersih Sisa Hewan
	
			$total4 = $total3 - $sisajumlah;
			$data['total4'] = $total4;
	
			// ROI Keuntungan Sisa Hewan
	
			$roi2 = $total4/$sisajumlah*100;
			$roi2 = number_format($roi2, 2, '.', '');
	
			$data['roi2'] = $roi2;
		

		
		} else {

		$pangkat = pow(1+$presentase/100, $lama_investasipdomba);
		$total1 = $kategori2*$pangkat;
		$total1 = floor($total1);
		
		$data['total1'] = $total1;

		// Keuntungan Bersih 

		$total2 = $total1 - $kategori2;
		$data['total2'] = $total2;
		
		// Roi Keuntungan

		$roi = $total2/$kategori2*100;
		$roi = number_format($roi, 2, '.', '');

		$data['roi'] = $roi;
		

		}
		
		// Keuntungan + Modal

		$data['title'] = 'Hasil Kalkulator';
		$this->load->view('templates/auth_header', $data);
		$this->load->view('kalkulatorkemitraan/hasildomba');
		$this->load->view('templates/auth_footer');


	}

    public function hitungbdomba() {

        $jumlah_domba = $this->input->post('jml_domba');
        $nominal_investasi = $jumlah_domba * 2000000;

        $data['jumlah_domba'] = $jumlah_domba;
        $data['nominal_investasi'] = $nominal_investasi;


		$data['title'] = 'Hasil Kalkulator';
		$this->load->view('templates/auth_header', $data);
		$this->load->view('kalkulatorkemitraan/hasilbdomba');
		$this->load->view('templates/auth_footer');


	}

    public function stokbogor() {

        $this->load->model('Data_model','data_model');

        $data = array(
            
            'title' => 'Stok Sapi Bogor',
            'productbogor' => $this->data_model->get_databogor()->result_array(),
            'jmlstokbogor' => $this->data_model->get_jmlstokbogor(),
            'stokpremiumbogor' => $this->data_model->stokpremiumbogor(),
            'stokmediumbogor' => $this->data_model->stokmediumbogor(),
            'stokekonomisbogor' => $this->data_model->stokekonomisbogor(),

        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('data/stokbogor');
		$this->load->view('templates/auth_footer');
    }
    public function stokdepok() {

        $this->load->model('Data_model','data_model');

        $data = array(
            
            'title' => 'Stok Sapi Depok',
            'productdepok' => $this->data_model->get_datadepok()->result_array(),
            'jmlstokdepok' => $this->data_model->get_jmlstokdepok(),
            'stokpremiumdepok' => $this->data_model->stokpremiumdepok(),
            'stokmediumdepok' => $this->data_model->stokmediumdepok(),
            'stokekonomisdepok' => $this->data_model->stokekonomisdepok(),

        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('data/stokdepok');
		$this->load->view('templates/auth_footer');
    }

    public function stokdomba() {

        $this->load->model('Data_model','data_model');

        $data = array(
            
            'title' => 'Stok Domba',
            'productdomba' => $this->data_model->get_datadomba()->result_array(),
            'jmlstokdomba' => $this->data_model->get_jmlstokdomba(),

        );

        $this->load->view('templates/auth_header', $data);
		$this->load->view('data/stokdomba');
		$this->load->view('templates/auth_footer');
    }

    public function detail($id) {

        $this->load->model('Customer_model','customer_model');

        $data['detail'] = $this->customer_model->detaildata($id)->row();
        $data['title'] = 'Detail Sapi';

        $this->load->view('templates/auth_header', $data);
		$this->load->view('data/detail');
		$this->load->view('templates/auth_footer');
    }
 
}

?>