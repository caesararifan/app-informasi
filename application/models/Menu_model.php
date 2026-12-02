<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class menu_model extends CI_Model{



	public function kode_mitra() {
    $sql = "SELECT MAX(MID(kode_mitra,3,3)) AS kode_mitra
            FROM customer
            WHERE MID(kode_mitra,6,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";

    $query = $this->db->query($sql);

    // Check if query execution was successful
    if ($query && $query->num_rows() > 0) {
        $row = $query->row();
        $n = ((int)$row->kode_mitra) + 1;
        $no = sprintf("%'.03d", $n);
    } else {
        $no = "001";  // Default value if no rows are returned or query fails
    }

    $kode_mitra = "MR" . $no . date('ymd');
    return $kode_mitra;
}


public function get_cardss($search = '') {
    if (!empty($search)) {
        $this->db->like('title', $search);
        $this->db->or_like('description', $search);
    }
    return $this->db->get('sop_panduan')->result();
}

 function get_mitra(){

        $query = $this->db->get('customer');
        return $query;
    }
    
    
    
    public function get_cards_paginated($category, $limit, $start) {
    $this->db->limit($limit, $start);
    return $this->db->get_where('sop_panduan', ['category' => $category])->result();
}


	public function password_mitra() {

        $sql = "SELECT password
                FROM customer";
        
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $row = $query->num_rows();
            $n = $row + 1;
            $no = sprintf("%'.03d", $n);
        } else {
            $no = "001";
        }
        
        $password = "PW".date('ymd').$no;
        return $password;
    }



	function get_mitrabisnis(){

        $query = $this->db->get('mitra_bisnis');
        return $query;
    }


	public function cari_customer1($query)
{
	$this->db->like('nama_customer', $query);
	$this->db->limit(10); // Batasi jumlah hasil pencarian
	return $this->db->get('customer')->result_array();
}

public function invoice_no() {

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
        return $invoice;
    }

public function get_cards2_paginated($category, $limit, $start) {
    $this->db->limit($limit, $start);
    return $this->db->get_where('sop_panduan', ['category' => $category])->result();
}

    function getAll(){

        $this->db->select('*');
        $this->db->from('item_product');
        $this->db->join('product','product.id_product = item_product.id_product');
        $this->db->join('pemesanan','pemesanan.invoice = item_product.invoice');
        $this->db->where('item_product.id_customer', $this->session->userdata('id_customer'));
        $query = $this->db->get();
        
        return $query;
        
    }


 public function delete_card($id) {
        $this->db->where('id', $id);
        $this->db->delete('sop');
    }


	
	


public function add_card($data) {
        $this->db->insert('sop', $data);
    }
	 public function get_cards($category) {
        // Ambil data dari tabel 'cards'
      
		    return $this->db->get_where('sop_panduan', ['category' => $category])->result();

       
    }



	 public function get_cards1() {
        // Ambil data dari tabel 'cards'
        $query = $this->db->get('sop');
        return $query->result(); // Mengembalikan hasil query sebagai array objek
    }



	
	  public function get_cards2($category) {
        // Ambil data dari tabel 'cards'
      
		    return $this->db->get_where('sop_panduan', ['category' => $category])->result();

       
    }
	

public function get_user_by_username($username)
    {
        // Query the database for the user with the given username
        return $this->db->get_where('user', ['username' => $username])->row_array();
    }



	public function getDataByCategory($category) {
    return $this->db->get_where('sop_panduan', ['category' => $category])->result();
}



    function get_dataproduct234(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('jenis_produk', 'Sapi Bali');
        $this->db->where('posisi_kandang', 1);
        $this->db->where('status_produk', 2);
        $this->db->order_by("kode_unik", "ASC");
        $query = $this->db->get();
            
        return $query;

    }

    function get_dataproduct2345(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('jenis_produk', 'Sapi Bali');
        $this->db->where('posisi_kandang', 2);
        $this->db->where('status_produk', 2);
        $this->db->order_by("kode_unik", "ASC");
        $query = $this->db->get();
            
        return $query;

    }

    function gettabqurban(){

        $this->db->select('*');
        $this->db->from('item_product');
        $this->db->join('pemesanan','pemesanan.invoice = item_product.invoice');
        $this->db->join('product','product.id_product = item_product.id_product');
        $this->db->where('item_product.id_customer', $this->session->userdata('id_customer'));
        $query = $this->db->get();
        
        return $query;
        
    }

    function getById($inv = NULL) {

        $this->db->select('*');
        $this->db->from('pemesanan');
        $this->db->join('customer','customer.id_customer = pemesanan.id_customer');
        $this->db->where('pemesanan.invoice', $inv);
        $query = $this->db->get();
        
        return $query;
    }

    function getByIdproduk($inv = NULL) {

        $this->db->select('*');
        $this->db->from('item_product');
        $this->db->join('product','product.id_product = item_product.id_product');
        $this->db->where('item_product.invoice', $inv);
        $query = $this->db->get();
        
        return $query;
        $this->db->where('pemesanan.invoice', $inv);
        $query = $this->db->get();
        
        return $query;
    }

    function ttltbinv($inv = NULL) {

        $this->db->select_sum('harga_jual');
        $this->db->from('item_product');
        $this->db->join('product','item_product.id_product = product.id_product');
        $this->db->where('item_product.invoice', $inv);
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->harga_jual;

        } else {

            return 0;
        }
    }

    function detailtabq($id = NULL) {

        $this->db->select('*');
        $this->db->from('product');
       
        $this->db->where('id_product', $id);
        $query = $this->db->get();
        
        return $query;
    }

    function detrecording($id = NULL) {

        $this->db->select('*');
        $this->db->from('recording');
       
        $this->db->where('id_product', $id);
        $this->db->order_by('id_recording', 'DESC');
        $query = $this->db->get();
        
        return $query;
    }
    function recordingsekarang($id = NULL) {

        $this->db->select('kategorihs');
        $this->db->from('recording');
        $this->db->where('id_product', $id);
        $this->db->order_by('id_recording', 'DESC');
        $query = $this->db->get();
        
        return $query;
    }

    function recording_detail($kode = NULL) {

        $this->db->select('*');
        $this->db->from('recording');
       
        $this->db->where('kode_recording', $kode);
        $query = $this->db->get();
        
        return $query;
    }

    function penanganan($kode = NULL) {

        $this->db->select('*');
        $this->db->from('penanganan');
       
        $this->db->where('kode_recording', $kode);
        $query = $this->db->get();
        
        return $query;
    }

    function sehat($kode = NULL) {

        $this->db->select('*');
        $this->db->from('item_sehat');
       
        $this->db->where('kode_recording', $kode);
        $query = $this->db->get();
        
        return $query;
    }
    

    function detaildata($id = NULL) {

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('product.id_product', $id);
        $query = $this->db->get();
        
        return $query;
    }

 
	

    function bobottabq($id = NULL) {

        $this->db->select('*');
        $this->db->from('timbangan');
        $this->db->join('product','timbangan.id_product = product.id_product');
        $this->db->where('product.id_product', $id);
        $query = $this->db->get();
        
        return $query;
    }
function ttltb($id = NULL) {
		// Check if $id is NULL or empty
		if ($id === NULL || $id === '') {
			return 0; // Return early if no valid ID is provided
		}
		
		$sql = "SELECT customer.id_customer
		FROM pembayaran
		INNER JOIN customer ON customer.id_customer=pembayaran.id_customer 
		WHERE pembayaran.id_pembayaran = $id";
		
		$query = $this->db->query($sql);
		
		// Check if query returned any rows
		if ($query->num_rows() > 0) {
			$row = $query->row();
			$n = ((int)$row->id_customer);
			
			$this->db->select_sum('harga_jual');
			$this->db->from('item_product');
			$this->db->join('product','item_product.id_product = product.id_product');
			$this->db->where('item_product.id_customer', $n);
			$query = $this->db->get();
			
			if($query->num_rows() > 0) {
				return $query->row()->harga_jual;
			}
		}
		
		return 0;
	}
    function ttlinvs() {

        $this->db->select_sum('jumlah_investasi');
        $this->db->from('investasi');
        $this->db->where('investasi.id_customer', $this->session->userdata('id_customer'));
        $this->db->where('investasi.status', 1);
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->row()->jumlah_investasi;

        } else {

            return 0;
        }
    }

    function ttlinvsjual() {

        $this->db->select_sum('harga_jualinves');
        $this->db->from('item_investasi');
        $this->db->join('investasi','investasi.id_investasi = item_investasi.id_investasi');
        // $this->db->join('product','item_investasi.id_product = product.id_product');
        $this->db->where('investasi.id_customer', $this->session->userdata('id_customer'));
        $this->db->where('item_investasi.status', 1);
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->row()->harga_jualinves;

        } else {

            return 0;
        }
    }

    function ttlinvsbeli() {

        $this->db->select_sum('harga_inves');
        $this->db->from('item_investasi');
        $this->db->join('investasi','investasi.id_investasi = item_investasi.id_investasi');
        // $this->db->join('product','item_investasi.id_product = product.id_product');
        $this->db->where('investasi.id_customer', $this->session->userdata('id_customer'));
        $this->db->where('item_investasi.status', 1);
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->row()->harga_inves;

        } else {

            return 0;
        }
    }

    function jmlinvs(){
        $this->db->select('*');
        $this->db->from('investasi');
        $this->db->where('investasi.id_customer', $this->session->userdata('id_customer'));
        $this->db->where('investasi.status', 1);
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
    }

    function sapiinves($id = NULL){
        $this->db->select('*');
        $this->db->from('item_investasi');
        $this->db->where('id_investasi', $id);
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
    }

    function sapiinvessold($id = NULL){

        $this->db->select('*');
        $this->db->from('item_investasi');
        // $this->db->join('product','item_investasi.id_product = product.id_product');
        $this->db->where('id_investasi', $id);
        $this->db->where('status', 1);
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function proyeksiuntungjual($id = NULL) {

        $this->db->select_sum('harga_jualinves');
        $this->db->from('item_investasi');
        // $this->db->join('product','item_investasi.id_product = product.id_product');
        $this->db->where('id_investasi', $id);
        $this->db->where('status', 1);
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->row()->harga_jualinves;

        } else {

            return 0;
        }
    }

    function proyeksiuntungbeli($id = NULL) {

        $this->db->select_sum('harga_inves');
        $this->db->from('item_investasi');
        // $this->db->join('product','item_investasi.id_product = product.id_product');
        $this->db->where('id_investasi', $id);
        $this->db->where('status', 1);
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->row()->harga_inves;

        } else {

            return 0;
        }
    }

    function proyeksifeemarketing($id = NULL) {

        $this->db->select('*');
        $this->db->from('item_investasi');
        $this->db->join('product','item_investasi.id_product = product.id_product');
        $this->db->where('item_investasi.id_investasi', $id);
        $this->db->where('status', 1);
        $query = $this->db->get();
        
        return $query;
        
    }

    function jmltb(){
        $this->db->select('*');
        $this->db->from('item_product');
        $this->db->where('item_product.id_customer', $this->session->userdata('id_customer'));
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
    }

    function getorder(){

        $this->db->select('*');
        $this->db->from('pemesanan');
        $this->db->join('customer','customer.id_customer = pemesanan.id_customer');
        $this->db->where('pemesanan.id_customer', $this->session->userdata('id_customer'));
        $query = $this->db->get();
        
        return $query;
        
    }

    // Pembayaran

    function get_pembayaran(){

        $this->db->select('*');
        $this->db->from('pembayaran');
        $this->db->join('customer','customer.id_customer = pembayaran.id_customer');
        $this->db->where('pembayaran.id_customer', $this->session->userdata('id_customer'));
        $query = $this->db->get();
            
        return $query;
    }

    function jumlah_bayar($id = NULL) {

	$sql = "SELECT customer.id_customer
	FROM pembayaran
	INNER JOIN customer ON customer.id_customer=pembayaran.id_customer 
	WHERE pembayaran.id_pembayaran = $id";
   
	$query = $this->db->query($sql);
	$row = $query->row();
	$n = ((int)$row->id_customer);

	$this->db->select_sum('jumlah');
	$this->db->from('pembayaran');
	$this->db->join('customer','customer.id_customer = pembayaran.id_customer');
	$this->db->where('pembayaran.id_customer', $n);
	$this->db->where('pembayaran.status', 1);
	$query = $this->db->get();

	if($query->num_rows()>0) {

		return $query->row()->jumlah;

	} else  {

		return 0;
		
	}
}


	// Model: Product_model.php
public function get_products_by_status($status) {
    $this->db->where('status_produk', $status);
    $query = $this->db->get('product'); // Assuming your product table is called 'product'
    return $query->result();
}







	

	 public function search_produk($kode_unik) {
        $this->db->like('kode_unik', $kode_unik);
        $this->db->where('status_produk', 1);
        $query = $this->db->get('product');

        // Cek apakah ada hasil yang ditemukankode_mbisnis
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return []; // Jika tidak ada hasil, kembalikan array kosong
        }
    }



    public function pembayaran_no() {

        $sql = "SELECT MAX(MID(no_pembayaran,10,4)) AS no_pembayaran
                FROM pembayaran
                WHERE MID(no_pembayaran,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $row = $query->row();
            $n = ((int)$row->no_pembayaran) + 1;
            $no = sprintf("%'.04d", $n);
        } else {
            $no = "0001";
        }
        
        $no_pembayaran = "BYR".date('ymd').$no;
        return $no_pembayaran;
    }

    // Investasi

    function get_investasi(){

        $this->db->select('*');
        $this->db->from('investasi');
        $this->db->join('customer','customer.id_customer = investasi.id_customer');
        $this->db->where('investasi.id_customer', $this->session->userdata('id_customer'));
        $query = $this->db->get();
            
        return $query;
        
    }

    function bonusinves(){

        $this->db->select('*');
        $this->db->from('bonus_inves');
        $this->db->where('id_customer', $this->session->userdata('id_customer'));
        $query = $this->db->get();
            
        return $query;
        
    }

    function detailinvestasi($id = NULL) {

        $this->db->select('*');
        $this->db->from('investasi');
        $this->db->where('id_investasi', $id);
        $query = $this->db->get();
        
        return $query;
    }

    function produkinves($id = NULL) {

        $this->db->select('*');
        $this->db->from('item_investasi');
        $this->db->join('product','item_investasi.id_product = product.id_product');
        $this->db->where('item_investasi.id_investasi', $id);
        $query = $this->db->get();
        
        return $query;
    }

    function proyeksi2() {

        $this->db->select('*');
        $this->db->from('item_investasi');  
        $this->db->join('investasi','investasi.id_investasi = item_investasi.id_investasi');
        $this->db->join('product','item_investasi.id_product = product.id_product');
        $this->db->where('investasi.id_customer', $this->session->userdata('id_customer'));
        $this->db->where('item_investasi.status', 1);
        $query = $this->db->get();
            
        return $query;
    }

    function bobotinves($id = NULL) {

        $this->db->select('*');
        $this->db->from('item_investasi');
        $this->db->join('product','item_investasi.id_product = product.id_product');
        $this->db->join('timbangan','item_investasi.id_product = timbangan.id_product');
        $this->db->where('item_investasi.id_investasi', $id);
        $query = $this->db->get();
        
        return $query;
    }

    public function investasi_no() {

        $sql = "SELECT MAX(MID(kode_investasi,10,4)) AS kode_investasi
                FROM investasi
                WHERE MID(kode_investasi,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $row = $query->row();
            $n = ((int)$row->kode_investasi) + 1;
            $no = sprintf("%'.04d", $n);
        } else {
            $no = "0001";
        }
        
        $kode_investasi = "NVS".date('ymd').$no;
        return $kode_investasi;
    }

    function detail_dokumen($id = NULL) {

        $this->db->select('*');
          $this->db->from('dokumen');
          $this->db->join('customer','customer.id_customer = dokumen.id_customer');
          $this->db->where('dokumen.id_dokumen', $id);
          $query = $this->db->get();
          
          return $query;
      }

      function get_dokumeninves(){

        $this->db->select('*');
        $this->db->from('dokumen');
        $this->db->join('customer','customer.id_customer = dokumen.id_customer');
        $this->db->where('dokumen.id_customer', $this->session->userdata('id_customer'));
        $this->db->where('dokumen.kategori', 2);
        $query = $this->db->get();
    
        return $query;

       
    }

    function get_dokumentabq(){

        $this->db->select('*');
        $this->db->from('dokumen');
        $this->db->join('customer','customer.id_customer = dokumen.id_customer');
        $this->db->where('dokumen.id_customer', $this->session->userdata('id_customer'));
        $this->db->where('dokumen.kategori', 1);
        $query = $this->db->get();
            
        return $query;
    }


	public function getDataProduct($search) {

        $this->db->select('*');
        $this->db->from('product');
        $this->db->like('kode_unik', $search);
        return $this->db->get()->result_array();
        
    }

    	public function searchCustomerByKeyword($keyword)
    {
        $this->db->like('kode_unik', $keyword);
        $this->db->or_like('jenis_produk', $keyword);
        $query = $this->db->get('pemesanan');
    
        return $query->result_array();
    }
    
    public function insert_pengiriman($data)
    {
        return $this->db->insert('alamat_produk', $data);
    }

   // Pencarian customer berdasarkan keyword
    public function search_customer($keyword) {
        $this->db->like('nama_customer', $keyword);
        $this->db->select('id_customer, kode_mitra, nama_customer, no_customer'); // Tambahkan id_customer
        $query = $this->db->get('customer');
        
        return $query->result(); // Kembalikan hasil pencarian
    }


    public function get_customer_by_id($id_customer) {
        $this->db->where('id_customer', $id_customer);
        $query = $this->db->get('customer');
        
        return $query->row(); // Mengembalikan satu baris hasil
    }





	  public function insert_alamat($data) {
        return $this->db->insert('alamat', $data);
    }

    function pengeluaraninves($id = NULL) {

        $this->db->select_sum('harga_inves');
        $this->db->from('item_investasi');
        $this->db->where('item_investasi.id_investasi', $id);
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->harga_inves;

        } else {

            return 0;

        }
    }

    function pemasukaninves($id = NULL) {

        $this->db->select_sum('jumlah_pemasukan');
        $this->db->from('pemasukan_inves');
        $this->db->where('pemasukan_inves.id_investasi', $id);
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->jumlah_pemasukan;

        } else {

            return 0;

        }
    }

    function get_pemasukaninves($id = NULL){
        
        $this->db->select('*');
        $this->db->from('pemasukan_inves');
        $this->db->join('investasi','investasi.id_investasi = pemasukan_inves.id_investasi');
        $this->db->where('pemasukan_inves.id_investasi', $id);
        $this->db->order_by('pemasukan_inves.tgl_pemasukan', 'ASC');

        $query = $this->db->get();
            
        return $query;
    }

    function get_akun(){

        $this->db->select('*');
        $this->db->from('customer');
        $this->db->where('customer.id_customer', $this->session->userdata('id_customer'));
        $query = $this->db->get();
            
        return $query;
    }

    function detail_pembayaran($id = NULL) {

        $this->db->select('*');
        $this->db->from('pembayaran');
        $this->db->join('customer','customer.id_customer = pembayaran.id_customer');
        $this->db->where('pembayaran.id_pembayaran', $id);
        $query = $this->db->get();
          
        return $query;

    }

    // Asuransi

    function get_insiden(){

        $this->db->select('*');
        $this->db->from('insiden');
        $this->db->join('product','product.id_product = insiden.id_product');
        $query = $this->db->get();
        
        return $query;
        
    }

    function get_asuransi(){

        $this->db->select('*');
        $this->db->from('asuransi');
        $this->db->join('customer','customer.id_customer = asuransi.id_customer');
        $this->db->where('customer.id_customer', $this->session->userdata('id_customer'));
        $query = $this->db->get();
        
        return $query;
        
    }

    function ttlasuransi() {

        $this->db->select_sum('jumlah_asuransi');
        $this->db->from('asuransi');
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->jumlah_asuransi;

        } else {

            return 0;
        }
    }

    function ttlinsiden() {

        $this->db->select_sum('biaya_insiden');
        $this->db->from('insiden');
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->biaya_insiden;

        } else {

            return 0;
        }
    }

    function asuransi_detail($id = NULL) {

        $this->db->select('*');
        $this->db->from('asuransi');
        $this->db->join('customer','customer.id_customer = asuransi.id_customer');
        $this->db->where('asuransi.kode_asuransi', $id);
        $query = $this->db->get();
          
        return $query;

    }

    function sapiasuransi($id = NULL){

        $this->db->select('*');
        $this->db->from('item_asuransi');
        $this->db->where('kode_asuransi', $id);
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
    }

    function listsapiasuransi($id = NULL) {

        $this->db->select('*');
        $this->db->from('item_asuransi');
        $this->db->join('product','item_asuransi.id_product = product.id_product');
        $this->db->where('item_asuransi.kode_asuransi', $id);
        $query = $this->db->get();
        
        return $query;
    }

    function insiden_detail($id = NULL) {

        $this->db->select('*');
        $this->db->from('insiden');
        $this->db->join('product','product.id_product = insiden.id_product');
        $this->db->where('id_insiden', $id);
        $query = $this->db->get();
          
        return $query;

    }
    
     // Tambahan Baru

    function get_formsurvey(){

        $this->db->select('*');
        $this->db->from('form_survey');
        $this->db->join('customer','customer.id_customer = form_survey.id_customer');
        $query = $this->db->get();
          
        return $query;
    }


    
}