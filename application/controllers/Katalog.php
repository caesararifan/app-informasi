<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Katalog extends CI_Controller {

    public function index() {
        $this->load->model('Admin_model', 'admin_model');
        $this->load->model('Reseller_model', 'reseller_model');
    
        $this->load->library('pagination'); 
    
        // Set base URL without /index
        $config['base_url'] = site_url('katalog/');
        $config['total_rows'] = $this->admin_model->jmlprdk();
        $config['per_page'] = 8;
    
        // Enable query string pagination
        $config['use_page_numbers'] = TRUE;
        $config['page_query_string'] = TRUE; // Use query string for page numbers
        $config['query_string_segment'] = 'page'; // This is the parameter that will hold the page number
    
        // Pagination styling
        $config['full_tag_open'] = '<nav aria-label="Page navigation example"> <ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul></nav>';
        $config['first_link'] = 'First';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_link'] = 'Last';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';
        $config['next_link'] = '&raquo;';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['prev_link'] = '&laquo;';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"> <a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['attributes'] = array('class' => 'page-link');
    
        $this->pagination->initialize($config);
    
        $data['title'] = 'Katalog Sapi';
    
        // Get current page number from query string
        $page = $this->input->get('page'); // Use query string for the page number
        $data['start'] = ($page) ? ($page - 1) * $config['per_page'] : 0; // Calculate the starting index
    
        // Fetch products based on the pagination
        $data['product'] = $this->admin_model->get_dataproduct22($config['per_page'], $data['start'])->result_array();
        $data['mitrabisnis'] = $this->admin_model->mitrabisnis()->result();
    
        $this->load->view('templates/katalog_header', $data);
        $this->load->view('katalog/katalog');
        $this->load->view('templates/katalog_footer');
    }

    public function reseller($id) {
        

        $user = $this->db->get_where('reseller', ['id_reseller' => $id])->row_array();

        if ($user > 0) {

            $this->load->helper('cookie');
            $cookie= array(
                'name'   => 'reseller',
                'value'  => $id,
                'expire' => '2592000',
            );
            $this->input->set_cookie($cookie);
        
        redirect('katalog');
            
        } else {

            redirect('katalog');
            
        }
        

    }

   

    public function search() {
		$this->load->model('Admin_model', 'admin_model');
	
		$data['keyword'] = $this->input->get('keyword');
		$data['kategori'] = $this->input->get('kategori');
		$data['mitra'] = $this->input->get('rating'); // Sesuaikan dengan nama input yang digunakan
		$data['title'] = 'Katalog';
	
		// Definisikan kategori_values
		$data['kategori_values'] = [
			'1' => 'Premium',
			'2' => 'Medium',
			'3' => 'Ekonomis'
		];
	
		$data['product'] = $this->admin_model->search($data['keyword'], $data['kategori'], $data['mitra']);
	
		$this->load->view('templates/katalog_header', $data);
		$this->load->view('katalog/search', $data);
		$this->load->view('templates/katalog_footer');
	}



    public function katalogdetail($id) {
        $this->load->model('Customer_model','customer_model');
    
        $detail = $this->customer_model->detaildata($id)->row();
    
        if ($detail->status_produk == 1) {
            $this->output->set_status_header(404);
            $data['title']   = 'Produk Tidak Tersedia - Katalog nusaQu';
            $data['noindex'] = TRUE;
            $this->load->view('templates/katalog_header', $data);
            $this->load->view('errors/katalog_404');
            $this->load->view('templates/katalog_footer');
            return;
        }
    
        $data['detail']  = $detail;
        $data['title']   = 'Detail Sapi - Katalog nusaQu';
        $data['noindex'] = TRUE;
    
        $this->load->view('templates/katalog_header', $data);
        $this->load->view('katalog/katalogdetail');
        $this->load->view('templates/katalog_footer');
    }
    
    
    public function ksapibali() {
        
		$this->load->model('Admin_model','admin_model');
		$this->load->model('Reseller_model','reseller_model');
		$this->load->library('pagination');
	
		 // Set base URL without /index
    $config['base_url'] = site_url('katalog/k/ksapibali/');
    $config['total_rows'] = $this->admin_model->jmlprdksbs();
    $config['per_page'] = 8;

    // Enable query string pagination
    $config['use_page_numbers'] = TRUE;
    $config['page_query_string'] = TRUE; // Use query string for page numbers
    $config['query_string_segment'] = 'page'; // This is the parameter that will hold the page number

    // Pagination styling
    $config['full_tag_open'] = '<nav aria-label="Page navigation example"> <ul class="pagination justify-content-center">';
    $config['full_tag_close'] = '</ul></nav>';
    $config['first_link'] = 'First';
    $config['first_tag_open'] = '<li class="page-item">';
    $config['first_tag_close'] = '</li>';
    $config['last_link'] = 'Last';
    $config['last_tag_open'] = '<li class="page-item">';
    $config['last_tag_close'] = '</li>';
    $config['next_link'] = '&raquo;';
    $config['next_tag_open'] = '<li class="page-item">';
    $config['next_tag_close'] = '</li>';
    $config['prev_link'] = '&laquo;';
    $config['prev_tag_open'] = '<li class="page-item">';
    $config['prev_tag_close'] = '</li>';
    $config['cur_tag_open'] = '<li class="page-item active"> <a class="page-link" href="#">';
    $config['cur_tag_close'] = '</a></li>';
    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';
    $config['attributes'] = array('class' => 'page-link');

    $this->pagination->initialize($config);
	
		$data['title'] = 'Katalog Sapi Bali';
		
		// Get current page number from query string
        $page = $this->input->get('page'); // Use query string for the page number
        $data['start'] = ($page) ? ($page - 1) * $config['per_page'] : 0; // Calculate the starting index

	
		$data['product'] = $this->admin_model->get_dataproductsapibali($config['per_page'], $data['start'])->result_array();
	
		$this->load->view('templates/katalog_header', $data);
		$this->load->view('katalog/bali');
		$this->load->view('templates/katalog_footer');
	}

    public function katalogmitra($nama_mitra) {
        
            $decoded_str = str_replace('-', ' ', $nama_mitra);
            $mitra =  $this->db->get_where('mitra_bisnis', ['nama_mitra' => $decoded_str])->row_array();
            $id = $mitra['id_mitra'];
        
            $this->load->model('Customer_model','customer_model');
            $this->load->model('Admin_model','admin_model');
            $this->load->model('Reseller_model','reseller_model');
        
            $this->load->library('pagination'); 
            
            $search = $this->input->get('search');
        
            $config['base_url'] = site_url('katalog/katalogmitra/' . url_title($nama_mitra));
            $config['use_page_numbers'] = TRUE;
            $config['page_query_string'] = TRUE;
            $config['query_string_segment'] = 'page';
            $config['reuse_query_string'] = TRUE;
            $config['per_page'] = 8;
        
            if (!empty($search)) {
                $config['total_rows'] = $this->admin_model->count_search_product_mitra($id, $search);
            } else {
                $config['total_rows'] = $this->admin_model->jmlprdkmitra($id);
            }
        
            // Styling Paginasi
            $config['full_tag_open'] = '<nav aria-label="Page navigation example"> <ul class="pagination justify-content-center">';
            $config['full_tag_close'] = '</ul></nav>';
            $config['first_link'] = 'First';
            $config['first_tag_open'] = '<li class="page-item">';
            $config['first_tag_close'] = '</li>';
            $config['last_link'] = 'Last';
            $config['last_tag_open'] = '<li class="page-item">';
            $config['last_tag_close'] = '</li>';
            $config['next_link'] = '&raquo;';
            $config['next_tag_open'] = '<li class="page-item">';
            $config['next_tag_close'] = '</li>';
            $config['prev_link'] = '&laquo;';
            $config['prev_tag_open'] = '<li class="page-item">';
            $config['prev_tag_close'] = '</li>';
            $config['cur_tag_open'] = '<li class="page-item active"> <a class="page-link" href="#">';
            $config['cur_tag_close'] = '</a></li>';
            $config['num_tag_open'] = '<li class="page-item">';
            $config['num_tag_close'] = '</li>';
            $config['attributes'] = array('class' => 'page-link');
        
            $this->pagination->initialize($config);
        
            $page = $this->input->get('page');
            $data['start'] = ($page) ? ($page - 1) * $config['per_page'] : 0;
        
            if (!empty($search)) {
                $data['product'] = $this->admin_model->search_product_mitra($id, $search, $config['per_page'], $data['start'])->result_array();
            } else {
                $data['product'] = $this->admin_model->get_dataproductmitra($config['per_page'], $data['start'], $id)->result_array();
            }
        
            $data['katalogmitra'] = $this->customer_model->katalogmitra($id)->row();
            $data['detailmitra'] = $this->customer_model->detailmitra($id)->row();
            $data['title'] = 'Katalog ' . $data['detailmitra']->nama_mitra;
        
            $this->load->view('templates/katalog_header', $data);
            $this->load->view('katalog/katalogmitra');
            $this->load->view('templates/katalog_footer');
        }

  public function ekonomis() {
    $this->load->model('Admin_model','admin_model');
    $this->load->model('Reseller_model','reseller_model');
    $this->load->library('pagination');

    // Set base URL without /index
    $config['base_url'] = site_url('katalog/k/ekonomis/');
    $config['total_rows'] = $this->admin_model->jmlprdkek();
    $config['per_page'] = 8;

    // Enable query string pagination
    $config['use_page_numbers'] = TRUE;
    $config['page_query_string'] = TRUE; // Use query string for page numbers
    $config['query_string_segment'] = 'page'; // This is the parameter that will hold the page number

    // Pagination styling
    $config['full_tag_open'] = '<nav aria-label="Page navigation example"> <ul class="pagination justify-content-center">';
    $config['full_tag_close'] = '</ul></nav>';
    $config['first_link'] = 'First';
    $config['first_tag_open'] = '<li class="page-item">';
    $config['first_tag_close'] = '</li>';
    $config['last_link'] = 'Last';
    $config['last_tag_open'] = '<li class="page-item">';
    $config['last_tag_close'] = '</li>';
    $config['next_link'] = '&raquo;';
    $config['next_tag_open'] = '<li class="page-item">';
    $config['next_tag_close'] = '</li>';
    $config['prev_link'] = '&laquo;';
    $config['prev_tag_open'] = '<li class="page-item">';
    $config['prev_tag_close'] = '</li>';
    $config['cur_tag_open'] = '<li class="page-item active"> <a class="page-link" href="#">';
    $config['cur_tag_close'] = '</a></li>';
    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';
    $config['attributes'] = array('class' => 'page-link');

    $this->pagination->initialize($config);

    $data['title'] = 'Katalog Sapi';

    // Get current page number from query string
    $page = $this->input->get('page'); // Use query string for the page number
    $data['start'] = ($page) ? ($page - 1) * $config['per_page'] : 0; // Calculate the starting index

    $data['title'] = 'Katalog Sapi Ekonomis';

    // Check if there is a search term
    $searchTerm = $this->input->get('search');
    if ($searchTerm) {
        $data['product'] = $this->admin_model->searchProducts($searchTerm)->result_array();
    } else {
        $data['product'] = $this->admin_model->get_dataproductekonomis($config['per_page'], $data['start'])->result_array();
    }

    $this->load->view('templates/katalog_header', $data);
    $this->load->view('katalog/ekonomis');
    $this->load->view('templates/katalog_footer');
}

    public function medium() {
    $this->load->model('Admin_model', 'admin_model');
    $this->load->model('Reseller_model', 'reseller_model');
    $this->load->library('pagination');

    // Set base URL without /index
    $config['base_url'] = site_url('katalog/k/medium/');
    $config['total_rows'] = $this->admin_model->jmlprdkmd();
    $config['per_page'] = 8;

    // Enable query string pagination
    $config['use_page_numbers'] = TRUE;
    $config['page_query_string'] = TRUE; // Use query string for page numbers
    $config['query_string_segment'] = 'page'; // This is the parameter that will hold the page number

    // Pagination styling
    $config['full_tag_open'] = '<nav aria-label="Page navigation example"> <ul class="pagination justify-content-center">';
    $config['full_tag_close'] = '</ul></nav>';
    $config['first_link'] = 'First';
    $config['first_tag_open'] = '<li class="page-item">';
    $config['first_tag_close'] = '</li>';
    $config['last_link'] = 'Last';
    $config['last_tag_open'] = '<li class="page-item">';
    $config['last_tag_close'] = '</li>';
    $config['next_link'] = '&raquo;';
    $config['next_tag_open'] = '<li class="page-item">';
    $config['next_tag_close'] = '</li>';
    $config['prev_link'] = '&laquo;';
    $config['prev_tag_open'] = '<li class="page-item">';
    $config['prev_tag_close'] = '</li>';
    $config['cur_tag_open'] = '<li class="page-item active"> <a class="page-link" href="#">';
    $config['cur_tag_close'] = '</a></li>';
    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';
    $config['attributes'] = array('class' => 'page-link');

    $this->pagination->initialize($config);

    $data['title'] = 'Katalog Sapi';

    // Get current page number from query string
    $page = $this->input->get('page'); // Use query string for the page number
    $data['start'] = ($page) ? ($page - 1) * $config['per_page'] : 0; // Calculate the starting index

    // Handle search
    $keyword = $this->input->get('keyword');
    if ($keyword) {
        $data['product'] = $this->admin_model->search_product_medium($keyword, $config['per_page'], $data['start'])->result_array();
        $config['total_rows'] = $this->admin_model->count_search_product_medium($keyword);
    } else {
        $data['product'] = $this->admin_model->get_dataproductmedium($config['per_page'], $data['start'])->result_array();
    }

    $this->pagination->initialize($config); // Re-initialize pagination with new total_rows

    $data['title'] = 'Katalog Sapi medium';
    $this->load->view('templates/katalog_header', $data);
    $this->load->view('katalog/medium', $data);
    $this->load->view('templates/katalog_footer');
}

    public function premium() {
    $this->load->model('Admin_model', 'admin_model');
    $this->load->model('Reseller_model', 'reseller_model');
    $this->load->library('pagination');

    // Set base URL without /index
    $config['base_url'] = site_url('katalog/k/premium/');
    $config['total_rows'] = $this->admin_model->jmlprdkpr();
    $config['per_page'] = 8;

    // Enable query string pagination
    $config['use_page_numbers'] = TRUE;
    $config['page_query_string'] = TRUE; // Use query string for page numbers
    $config['query_string_segment'] = 'page'; // This is the parameter that will hold the page number

    // Pagination styling
    $config['full_tag_open'] = '<nav aria-label="Page navigation example"> <ul class="pagination justify-content-center">';
    $config['full_tag_close'] = '</ul></nav>';
    $config['first_link'] = 'First';
    $config['first_tag_open'] = '<li class="page-item">';
    $config['first_tag_close'] = '</li>';
    $config['last_link'] = 'Last';
    $config['last_tag_open'] = '<li class="page-item">';
    $config['last_tag_close'] = '</li>';
    $config['next_link'] = '&raquo;';
    $config['next_tag_open'] = '<li class="page-item">';
    $config['next_tag_close'] = '</li>';
    $config['prev_link'] = '&laquo;';
    $config['prev_tag_open'] = '<li class="page-item">';
    $config['prev_tag_close'] = '</li>';
    $config['cur_tag_open'] = '<li class="page-item active"> <a class="page-link" href="#">';
    $config['cur_tag_close'] = '</a></li>';
    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';
    $config['attributes'] = array('class' => 'page-link');

    $this->pagination->initialize($config);

    $data['title'] = 'Katalog Sapi';

    // Get current page number from query string
    $page = $this->input->get('page'); // Use query string for the page number
    $data['start'] = ($page) ? ($page - 1) * $config['per_page'] : 0; // Calculate the starting index

    // Get search keyword
    $keyword = $this->input->get('keyword');
    
     $keyword = $this->input->get('keyword');
    if ($keyword) {
        $data['product'] = $this->admin_model->search_product_premium($keyword, $config['per_page'], $data['start'])->result_array();
        $config['total_rows'] = $this->admin_model->count_search_product_premium($keyword);
    } else {
        $data['product'] = $this->admin_model->get_dataproductpremium($config['per_page'], $data['start'])->result_array();
    }


    $data['title'] = 'Katalog Sapi premium';
 
    $this->load->view('templates/katalog_header', $data);
    $this->load->view('katalog/premium', $data);
    $this->load->view('templates/katalog_footer');
}

    public function kambingdomba() {

        $this->load->model('Admin_model','admin_model');
        $this->load->model('Reseller_model','reseller_model');
        $this->load->library('pagination');

         $config['base_url'] = site_url('katalog/k/kambingdomba/');
        $config['total_rows'] = $this->admin_model->jmlprdkkd();
        $config['per_page'] = 8;

        // Enable query string pagination
    $config['use_page_numbers'] = TRUE;
    $config['page_query_string'] = TRUE; // Use query string for page numbers
    $config['query_string_segment'] = 'page'; // This is the parameter that will hold the page number

    // Pagination styling
    $config['full_tag_open'] = '<nav aria-label="Page navigation example"> <ul class="pagination justify-content-center">';
    $config['full_tag_close'] = '</ul></nav>';
    $config['first_link'] = 'First';
    $config['first_tag_open'] = '<li class="page-item">';
    $config['first_tag_close'] = '</li>';
    $config['last_link'] = 'Last';
    $config['last_tag_open'] = '<li class="page-item">';
    $config['last_tag_close'] = '</li>';
    $config['next_link'] = '&raquo;';
    $config['next_tag_open'] = '<li class="page-item">';
    $config['next_tag_close'] = '</li>';
    $config['prev_link'] = '&laquo;';
    $config['prev_tag_open'] = '<li class="page-item">';
    $config['prev_tag_close'] = '</li>';
    $config['cur_tag_open'] = '<li class="page-item active"> <a class="page-link" href="#">';
    $config['cur_tag_close'] = '</a></li>';
    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';
    $config['attributes'] = array('class' => 'page-link');

    $this->pagination->initialize($config);

        $data['title'] = 'Katalog kambing/domba';
	// Get current page number from query string
        $page = $this->input->get('page'); // Use query string for the page number
        $data['start'] = ($page) ? ($page - 1) * $config['per_page'] : 0; // Calculate the starting index
        
        $data['product'] = $this->admin_model->get_dataproductkambingdomba($config['per_page'], $data['start'])->result_array();

        $this->load->view('templates/katalog_header', $data);
		$this->load->view('katalog/kambingdomba');
		$this->load->view('templates/katalog_footer');

    }

    public function sapibaliciseeng() {

        $this->load->model('Customer_model','customer_model');

        $data['title'] = 'Faktur Sapi Bali Ciseeng';
        $data['product'] = $this->customer_model->get_dataproduct234()->result_array();

        
		$this->load->view('katalog/sapibali', $data);
		$this->load->view('templates/katalog_footer');

    }

    public function sapibalitajurhalang() {

        $this->load->model('Customer_model','customer_model');

        $data['title'] = 'Faktur Sapi Bali Tajurhalang';
        $data['product'] = $this->customer_model->get_dataproduct2345()->result_array();

        
		$this->load->view('katalog/sapibalidepok', $data);
		$this->load->view('templates/katalog_footer');

    }

 
}

?>