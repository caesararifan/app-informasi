<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pemesanan extends CI_Controller 
{
    
    function __construct(){
        parent::__construct();
        
        if ($this->session->userdata('username') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        $this->load->model('Pemesanan_model','pemesanan_model');
    }

    function index(){

        
        $data = array(
            
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Pemesanan',
            'invoice' => $this->pemesanan_model->invoice_no(),
            'pemesanan' => $this->pemesanan_model->getAll()->result(),

        );

        $this->load->view('templates/admin_header', $data);
		$this->load->view('admin/pemesanan_view');
		$this->load->view('templates/admin_footer');

    }

    function get_pemesanan(){

        $data = $this->pemesanan_model->get_pemesanan()->result();
        echo json_encode($data);

    }

   

    public function invoice($inv)
    
	{
        $this->load->model('Customer_model','customer_model');

        $data['user'] = $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array();
        
		$data['pemesanan'] = $this->customer_model->getById($inv)->row();
        $data['produk'] = $this->customer_model->getByIdproduk($inv)->result();
        
        $data['ttltbinv'] = $this->customer_model->ttltbinv($inv);
        $data['title'] = 'Invoice';
        
        $data['customers'] = $this->pemesanan_model->get_all_customers();
        $data['resellers'] = $this->pemesanan_model->get_all_resellers();
	
        $this->load->view('templates/admin_header', $data);
		$this->load->view('admin/invoice');
		$this->load->view('templates/admin_footer');
	}


    function pemesanan_add(){

        $data = array(
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Tambah Pemesanan',
            // 'invoice' => $this->pemesanan_model->invoice_no(),

        );

        $this->load->view('templates/admin_header', $data);
		$this->load->view('admin/pemesanan_add');
		$this->load->view('templates/admin_footer');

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
    
    function getDataProductAlamat() {

        $search = $this->input->post('search');
        $results = $this->pemesanan_model->getDataProductAlamat($search);
        $selectajax = array();
        foreach ($results as $row) {
                $selectajax[] = array(
                    'id' => $row['id_product'],
                    'text' => "Kode Unik : " . $row['kode_unik'] . " | Jenis Produk : " . $row['jenis_produk'],
                );

                $this->output->set_content_type('application/json')->set_output(json_encode($selectajax));
        }
    }

    function getDataProductSold() {

        $search = $this->input->post('search');
        $results = $this->pemesanan_model->getDataProductSold($search);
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
        
        $invoice = "INV".date('ymd').$no;
        
        // $invoice = $this->input->post('invoice');
        $tanggal_pesan = $this->input->post('tgl_inv');
        $id_customer = $this->input->post('id_customer');
        $id_reseller = $this->input->post('id_reseller');
       

        $data = array(

            'invoice' => $invoice,
            'id_customer' => $id_customer,
            'id_reseller' => $id_reseller,
            'tanggal_pesan' => $tanggal_pesan,
          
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

        redirect('pemesanan');
		
    }
    
     public function hapus_itempemesanan($kode, $kode_unik, $kode_hewan) {

        $status = 2;

        $data2 = array(
                
            'status_produk' => $status,

        );

        $where = array(
            'kode_unik' => $kode_hewan,
        );

        $this->db->where($where);
        $this->db->update('product',$data2);

        $where = array('id_item' => $kode);
        $this->pemesanan_model->hapusitempemesanan($where);

        redirect('pemesanan/invoice/'. $kode_unik);
		
    }

    public function tambah_itempemesanan() {

        $id_product = $this->input->post('id_product',TRUE);
        $invoice = $this->input->post('invoice',TRUE);
        $id_customer = $this->input->post('id_customer',TRUE);
        $harga_item = $this->input->post('harga_item',TRUE);
        $target_bobot = $this->input->post('target_bobot',TRUE);
        $status = 1;

        $data2 = array(
                
            'status_produk' => $status,
            'harga_jual' => $harga_item,
            'bobot' => $target_bobot,
        );

        $where = array(
            'id_product' => $id_product,
        );

        $this->db->where($where);
        $this->db->update('product',$data2);

        $data = array(

            'id_product' => $id_product,
            'invoice' => $invoice,
            'id_customer' => $id_customer,
            'harga_item' => $harga_item,
            'target_bobot' => $target_bobot,
        );

        $this->db->insert('item_product', $data);

        redirect('pemesanan/invoice/'. $invoice);

    }
    
     // Get pemesanan data for edit (AJAX)
    public function get_editpemesanan() {
        $id = $this->input->post('id');
        $data = $this->pemesanan_model->get_pemesanan_by_id($id);
        echo json_encode($data);
    }
    
    // Update pemesanan
    public function update_pemesanan() {
        $this->form_validation->set_rules('id_customer', 'Customer', 'required');
        $this->form_validation->set_rules('tanggal_pesan', 'Tanggal Pesan', 'required');
        $this->form_validation->set_rules('id_reseller', 'Reseller', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $response = array(
                'status' => 'error',
                'message' => validation_errors()
            );
        } else {
            $id = $this->input->post('id_pemesanan');
            $data = array(
                'id_customer' => $this->input->post('id_customer'),
                'tanggal_pesan' => $this->input->post('tanggal_pesan'),
                'id_reseller' => $this->input->post('id_reseller')
            );
            
            if ($this->pemesanan_model->update_pemesanan($id, $data)) {
                $response = array(
                    'status' => 'success',
                    'message' => 'Data pemesanan berhasil diupdate!'
                );
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'Gagal update data pemesanan!'
                );
            }
        }
        
        echo json_encode($response);
    }

}