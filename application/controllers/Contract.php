<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contract extends CI_Controller {

    public function __construct() {
        parent::__construct();
      $this->load->model('Contract_model');

    }

	


    // Create
     public function create() {
        // Contract data to be inserted into `contracts` table
        $contractData = array(
            'hari' => $this->input->post('hari'),
            'tanggal' => $this->input->post('tanggal'),
            'bulan' => $this->input->post('bulan'),
            'tahun' => $this->input->post('tahun'),
            'nama' => $this->input->post('nama'),
            'nik' => $this->input->post('nik'),
            'alamat' => $this->input->post('alamat'),
            'jumlah_hewan' => $this->input->post('jumlah_hewan'),
            'pilihan_hewan' => $this->input->post('pilihan_hewan')
        );

        // Insert contract and get id_contract
        $contract_id = $this->Contract_model->insert_contract($contractData);

        // Check if contract was created successfully
    
            // Ensure contract ID exists before inserting items
        if ($contract_id) {
            $product_ids = $this->input->post('product_id') ?? [];
            $product_names = $this->input->post('product_name') ?? [];
			$target_bobot = $this->input->post('target_bobot') ?? [];
			$harga = $this->input->post('harga') ?? [];



            // Force insertion even if product data might be missing
            foreach ($product_ids as $index => $product_id) {
                $itemData = array(
                    'id_contract' => $contract_id,
                    'product_id' => $product_id ,// Default to 0 if missing
                    'product_name' => $product_names[$index],
					 'target_bobot' => $target_bobot[$index],
					  'harga' => $harga[$index],
					 
                );

                // Insert item data
                $this->Contract_model->insert_item_contract($itemData);
            }

            // Set success message
            $this->session->set_flashdata('success', 'Kontrak dan item berhasil dibuat.');
        } else {
            // Set error message
            $this->session->set_flashdata('error', 'Gagal membuat kontrak.');
        }

        // Redirect to the contract index page
        redirect('contract/index');
    }
public function show_item_contracts() {
    $this->load->model('Contract_model');
    $data['items'] = $this->Contract_model->get_all_item_contracts();
    $this->load->view('menu/get_kontrak', $data);
}




    // Read
   public function index() {
        // Prepare the $data array
        $data = [
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'mitra' => $this->Contract_model->get_mitra()->result(),
            'password' => $this->Contract_model->password_mitra(),
            'kode_mitra' => $this->Contract_model->kode_mitra(), // Retrieve from model
            'title' => 'Mitra Bisnis',
            'mitra_bisnis' => $this->Contract_model->get_mitrabisnis()->result(),
            'invoice' => $this->Contract_model->invoice_no(),
            'contracts' => $this->Contract_model->get_all_contracts(),
			 'invoice' => $this->Contract_model->invoice_no(),
            'pemesanan' => $this->Contract_model->getAll()->result(),
			'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
          
            'pembayaran' => $this->Contract_model->get_pembayaran()->result(),
        ];

        // Load the views
        $this->load->view('templates/customer_header1', $data);
        $this->load->view('menu/app', $data);
        $this->load->view('templates/admin_footer1');
    }



	
  public function view($id) {
        $this->load->model('Contract_model'); // Load model
        $contract = $this->Contract_model->get_contract_by_id($id); // Ambil data

        if (!$contract) {
            show_404(); // Tampilkan halaman 404 jika data tidak ditemukan
        } else {
            $this->load->view('menu/get_kontrak', ['contract' => $contract]); // Kirim data ke view
        }
    }
    // Update


	   public function get_data($id)
    {
        $contract = $this->Contract_model->get_contract_by_id($id); // Ambil data dari model
        echo json_encode($contract); // Kirim data sebagai JSON
    }


    public function update($id) {
        $data = array(
            'hari' => $this->input->post('hari'),
            'tanggal' => $this->input->post('tanggal'),
            'bulan' => $this->input->post('bulan'),
            'tahun' => $this->input->post('tahun'),
            'nama' => $this->input->post('nama'),
            'nik' => $this->input->post('nik'),
            'alamat' => $this->input->post('alamat'),
            'jumlah_hewan' => $this->input->post('jumlah_hewan'),
            'pilihan_hewan' => $this->input->post('pilihan_hewan')
        );

        $this->Contract_model->update_contract($id, $data);
        redirect('contract/index');
    }

    // Delete
    public function delete($id) {
        $this->Contract_model->delete_contract($id);
		  $this->session->set_flashdata('success', 'Kontrak di hapus.');
        redirect('contract/index');
    }



	function getDataProduct() {

        $search = $this->input->post('search');
        $results = $this->pemesanan_model->getDataProduct($search);
        $selectajax = array();
        foreach ($results as $row) {
                $selectajax[] = array(
                    'id' => $row['id_product'],
                    'text' => "Kode Unik : " . $row['kode_unik'] . " | Jenis Produk : " . $row['jenis_produk'],
                );

                $this->output->set_content_type('application/json')->set_output(json_encode($selectajax));
        }
    }
}