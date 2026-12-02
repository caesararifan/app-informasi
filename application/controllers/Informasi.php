<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Informasi extends CI_Controller
{

     public function __construct(){

		parent::__construct();
        
        $this->load->model('Admin_model','admin_model');
        $this->load->model('Customer_model','customer_model');
        $this->load->model('Pemesanan_model','pemesanan_model');
        $this->load->model('Informasi_model','informasi_model');
        $DB2 = $this->load->database('db_kedua', TRUE);

	}

    public function index() {

        $DB2 = $this->load->database('db_kedua', TRUE);

        $data['title'] = 'Informasi NusaQu';
      
        $data['product'] = $this->admin_model->get_dataproduct2()->result_array();
        $data['mitrabisnis'] = $this->admin_model->mitrabisnis()->result();

        $data['invoice'] = $this->pemesanan_model->invoice_no(); 
        
        $data['stok'] = [
            'all'          => $this->informasi_model->getStokKategori(),
            'tajurhalang'  => $this->informasi_model->getStokKategori(2),
            'ciseeng'      => $this->informasi_model->getStokKategori(7),
            'sasak'        => $this->informasi_model->getStokKategori(8),
            'bandung'      => $this->informasi_model->getStokKategori(9),
            'bekasi'       => $this->informasi_model->getStokKategori(10),
            'klaten'       => $this->informasi_model->getStokKategori(11),
            'jampang'      => $this->informasi_model->getStokKategori(12),
        ];
        

        $data['sapi_jenis'] = array_chunk($this->informasi_model->get_sapi_jenis(), 4); // 4 per baris

        $DB2->order_by('created_at', 'DESC');
        $DB2->limit(4);
        $data['artikel'] =  $DB2->get('articles')->result();
        
        $this->db->order_by('tanggal_pesan', 'DESC');
        $this->db->limit(5);
        $this->db->join('customer', 'customer.id_customer = pemesanan.id_customer');
        $data['transaksi'] = $this->db->get('pemesanan')->result();

        $this->load->view('informasi/index', $data);
    }

    public function get_transaksi() {

        $this->db->order_by('tanggal_pesan', 'DESC');
        $this->db->limit(5);
        $this->db->join('customer', 'customer.id_customer = pemesanan.id_customer');
        $data['transaksi'] = $this->db->get('pemesanan')->result();

        $this->load->view('informasi/transaksi_ajax', $data); // hanya return bagian transaksi
    
    }

    public function get_stok_html(){

        $data['stokpremium'] = $this->informasi_model->stokpremium(); 
        $data['stokmedium'] = $this->informasi_model->stokmedium(); 
        $data['stokekonomis'] = $this->informasi_model->stokekonomis(); 
        $data['stokbalis'] = $this->informasi_model->stokbali();

        // bobot sapi per jenis
        $data['sapi_jenis'] = array_chunk($this->informasi_model->get_sapi_jenis(), 4); // 4 per baris
        $data['sapi_bali'] = array_chunk($this->informasi_model->get_sapi_bali(), 4); // 4 per baris

        $this->load->view('informasi/stok_ajax', $data); // return html div
    
    }

    public function get_product_html(){

        $data['product'] = $this->admin_model->get_dataproduct2()->result_array();
        $data['mitrabisnis'] = $this->admin_model->mitrabisnis()->result();

        $this->load->view('informasi/product_ajax', $data); // return html div

    }



}

?>