<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bisnis_model extends CI_Model{

    // Product
    
    function get_product(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
        $this->db->order_by("kode_unik", "asc");
        $query = $this->db->get();
            
        return $query;

    }

    function get_dataproduct(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $query = $this->db->get();
            
        return $query;

    }

    function update_product($id_product, $kode_unik, $nama_produk, $jenis_produk, $status_produk, $target_bobot, $harga_beli, $harga_jual){

        $this->db->set('kode_unik', $kode_unik);
        $this->db->set('nama_produk', $nama_produk);
        $this->db->set('jenis_produk', $jenis_produk);
        $this->db->set('status_produk', $status_produk);
        $this->db->set('target_bobot', $target_bobot);
        $this->db->set('harga_beli', $harga_beli);
        $this->db->set('harga_jual', $harga_jual);
        $this->db->where('id_product', $id_product);
        $this->db->update('product');
        
    }
    
    function delete_product($id_product){

        $this->db->delete('product', array('id_product' => $id_product));
    }

    function editproduct($id = NULL) {

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('id_product', $id);
        $query = $this->db->get();
          
        return $query;
    }

    function detailproduct($id = NULL) {

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('id_product', $id);
        $query = $this->db->get();
        
        return $query;


    }

    function detailrumus($id = NULL) {

        $this->db->select('*');
        $this->db->from('rumus_pakan');
        $this->db->where('id_rumuspakan', $id);
        $query = $this->db->get();
        
        return $query;

        
    }

    function detailpakanharian($id = NULL) {

        $this->db->select('*');
        $this->db->from('pakan_harian');
        $this->db->where('id_pakanharian', $id);
        $query = $this->db->get();
        
        return $query;

        
    }

    function bobotproduct($id = NULL) {

        $this->db->select('*');
        $this->db->from('timbangan');
        $this->db->join('product','timbangan.id_product = product.id_product');
        $this->db->where('product.id_product', $id);
        $query = $this->db->get();
        
        return $query;
    }

    function hapusproduct($where){

        $this->db->where($where);
        $this->db->delete('product');
 
     }

     function hapuspakanrumus($where){

        $this->db->where($where);
        $this->db->delete('item_rumuspakan');
 
     }
     function hapusdetailharian($where){

        $this->db->where($where);
        $this->db->delete('item_pakanharian');
 
     }

    // Timbangan

    function get_timbangan(){

        $this->db->select('*');
        $this->db->from('timbangan');
        $this->db->join('product','timbangan.id_product = product.id_product');
        $this->db->where('product.kode_mitra', $this->session->userdata('kode_mitra'));
        
        $query = $this->db->get();
        
        return $query;

    }

    function insert_timbangan($id_product, $bulan, $bobot_timbangan){

        $data = array(

            'id_product' => $id_product,
            'bulan' => $bulan,
            'bobot_timbangan' => $bobot_timbangan

        );

        $this->db->insert('timbangan', $data);
    }

    function hapustimbangan($where){

       $this->db->where($where);
       $this->db->delete('timbangan');

    }

    function edittimbangan($id = NULL) {

        $this->db->select('*');
        $this->db->from('timbangan');
        $this->db->join('product','timbangan.id_product = product.id_product');
        $this->db->where('timbangan.id_timbangan', $id);
        $query = $this->db->get();
          
        return $query;
      }


    // Pemesanan 

    function get_pemesanan(){
        $query = $this->db->get('pemesanan');
        return $query;
    }

    function getAll(){

        $this->db->select('*');
        $this->db->from('pemesanan');
        $this->db->join('customer','customer.id_customer = pemesanan.id_customer');
        $query = $this->db->get();
        
        return $query;
        
    }

    function get_pemesananmbisnis() {
        $this->db->select('*');
        $this->db->from('pemesanan');
        $this->db->join('customer','customer.id_customer = pemesanan.id_customer');
        $this->db->where('pemesanan.kode_mitra', $this->session->userdata('kode_mitra'));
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

    // function ttltb($inv = NULL) {

    //     $this->db->select_sum('harga_item');
    //     $this->db->from('item_product');
    //     $this->db->where('item_product.invoice', $inv);
    //     $query = $this->db->get();
        
    //     if($query->num_rows()>0)
    //     {
    //         return $query->row()->harga_item;
    //     }
    //     else
    //     {
    //         return 0;
    //     }
    // }

    public function invoice_no() {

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

    // public function getDataCustomer($search) {

    //     $this->db->select('*');
    //     $this->db->from('customer');
    //     $this->db->like('nama_customer', $search);
    //     return $this->db->get()->result_array();
    // }

    public function getDataProduct($search) {

        $this->db->select('*');
        $this->db->from('product');
        $this->db->like('kode_unik', $search);
        return $this->db->get()->result_array();
        
    }


    // mitra

    function get_mitra(){

        // $query = $this->db->get('customer');
        // $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
        // return $query;

        $this->db->select('*');
        $this->db->from('customer');
        $this->db->where('kode_mbisnis', $this->session->userdata('kode_mitra'));
        $query = $this->db->get();

        return $query;
    }

    // public function password_mitra() {

    //     $sql = "SELECT password
    //             FROM customer";
        
    //     $query = $this->db->query($sql);

    //     if ($query->num_rows() > 0) {
    //         $row = $query->num_rows();
    //         $n = $row + 1;
    //         $no = sprintf("%'.03d", $n);
    //     } else {
    //         $no = "001";
    //     }
        
    //     $password = "PW".date('ymd').$no;
    //     return $password;
    // }

    
    function insert_mitra($nama_customer,$kode_mitra, $no_customer,$alamat,$password){
        
        $data = array(
            'nama_customer' => $nama_customer,
            'kode_mitra' => $kode_mitra,
            'no_customer' => $no_customer,
            'alamat' => $alamat,
            'password' => $password
        );

        $this->db->insert('customer', $data);

    }


    // Pembayaran

    function get_pembayaran(){

        $this->db->select('*');
        $this->db->from('pembayaran');
        $this->db->join('customer','customer.id_customer = pembayaran.id_customer');
        $this->db->where('pembayaran.status', 1);
        $this->db->where('pembayaran.kode_mbisnis', $this->session->userdata('kode_mitra'));
        $query = $this->db->get();
            
        return $query;
            
    }

    function hapuspembayaran($where){

        $this->db->where($where);
        $this->db->delete('pembayaran');
 
    }

    function editpembayaran($id = NULL) {

        $this->db->select('*');
        $this->db->from('pembayaran');
        $this->db->join('customer','customer.id_customer = pembayaran.id_customer');
        $this->db->where('pembayaran.id_pembayaran', $id);
        $query = $this->db->get();
          
        return $query;
    }

    function get_reqpembayaran(){

        $this->db->select('*');
        $this->db->from('pembayaran');
        $this->db->join('customer','customer.id_customer = pembayaran.id_customer');
        $this->db->where('pembayaran.status', 2);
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

    function ttltb($id = NULL) {

        $sql = "SELECT customer.id_customer
        FROM pembayaran
        INNER JOIN customer ON customer.id_customer=pembayaran.id_customer 
        WHERE pembayaran.id_pembayaran = $id";

        $query = $this->db->query($sql);
        $row = $query->row();
        $n = ((int)$row->id_customer);

        $this->db->select_sum('harga_jual');
        $this->db->from('item_product');
        $this->db->join('product','item_product.id_product = product.id_product');
        $this->db->where('item_product.id_customer', $n);
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->harga_jual;

        } else {

            return 0;
        }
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

    // public function pembayaran_no() {

    //     date_default_timezone_set('Asia/Jakarta');
    //     $sql = "SELECT MAX(MID(no_pembayaran,10,4)) AS no_pembayaran
    //             FROM pembayaran
    //             WHERE MID(no_pembayaran,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
    //     $query = $this->db->query($sql);

    //     if ($query->num_rows() > 0) {
    //         $row = $query->row();
    //         $n = ((int)$row->no_pembayaran) + 1;
    //         $no = sprintf("%'.04d", $n);
    //     } else {
    //         $no = "0001";
    //     }
        
    //     $no_pembayaran = "BYR".date('ymd').$no;
    //     return $no_pembayaran;
    // }

    public function getDataCs($search) {

         $this->db->select('*');
         $this->db->from('customer');
         
         $this->db->like('nama_customer', $search);
         $this->db->or_like('kode_mitra', $search);
         return $this->db->get()->result_array();
    }

    function status($id = NULL) {

        $data = array(
            'status' => $status,
        );

        $this->db->where($id);
		$this->db->update('pembayaran',$data);
        $this->db->select('*');
          $this->db->from('pembayaran');
          $this->db->join('customer','customer.id_customer = pembayaran.id_customer');
          $this->db->where('pembayaran.id_pembayaran', $id);
          $query = $this->db->get();
          
          return $query;
      }

    //   Investasi

    function get_investasi(){

        $this->db->select('*');
        $this->db->from('investasi');
        $this->db->join('customer','customer.id_customer = investasi.id_customer');
        $this->db->where('investasi.status', 1);
        $query = $this->db->get();
            
        return $query;
    }


    function get_reqinvestasi(){

        $this->db->select('*');
        $this->db->from('investasi');
        $this->db->join('customer','customer.id_customer = investasi.id_customer');
        $this->db->where('investasi.status', 2);
        $query = $this->db->get();
            
        return $query;
            
    }

    function detail_investasi($id = NULL) {

        $this->db->select('*');
          $this->db->from('investasi');
          $this->db->join('customer','customer.id_customer = investasi.id_customer');
          $this->db->where('investasi.id_investasi', $id);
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

    // Asuransi

    function get_asuransi(){

        $this->db->select('*');
        $this->db->from('asuransi');
        $this->db->join('customer','customer.id_customer = asuransi.id_customer');
        $query = $this->db->get();
        
        return $query;
        
    }

    function get_insiden(){

        $this->db->select('*');
        $this->db->from('insiden');
        $this->db->join('product','product.id_product = insiden.id_product');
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


    // DOkumen
    function get_dokumen(){

        $this->db->select('*');
        $this->db->from('dokumen');
        $this->db->join('customer','customer.id_customer = dokumen.id_customer');
        $this->db->where('dokumen.kode_mbisnis', $this->session->userdata('kode_mitra'));
        $query = $this->db->get();
            
        return $query;
    }

    function detail_dokumen($id = NULL) {

        $this->db->select('*');
        $this->db->from('dokumen');
        $this->db->join('customer','customer.id_customer = dokumen.id_customer');
        $this->db->where('dokumen.id_dokumen', $id);
        
        $query = $this->db->get();
        return $query;

      }

      function get_pemasukaninves(){
        
       
        $this->db->select('*');
        $this->db->from('pemasukan_inves');
        $this->db->join('investasi','investasi.id_investasi = pemasukan_inves.id_investasi');
        $query = $this->db->get();
            
        return $query;
    }

    // QR Code
    var $tbl_qr = 'qr_product';
    
    function fetch_datas()
    {
        $query = $this->db->get($this->tbl_qr);
        return $query->result_array();
    }

    function fetch_datas2() {

        $this->db->select('*');
        $this->db->from('qr_product');
        $this->db->join('product','qr_product.id_product = product.id_product');
        $query = $this->db->get();
        
        return $query->result_array();
    }

    function insert_qrdata($qr)
    {
        $this->db->insert($this->tbl_qr, $qr);
        return ($this->db->affected_rows());
    }

    // Reseller

    function get_reseller(){

        $query = $this->db->get('reseller');
        return $query;

    }

    function get_reqreseller(){

        $this->db->select('*');
        $this->db->from('reseller');
        $this->db->where('status_akun', 1);
        $query = $this->db->get();
            
        return $query;
            
    }
    
    // Pegawai

    function get_pegawai(){

        $this->db->select('*');
        $this->db->from('auth_mitrabisnis');
        $this->db->join('mitra_bisnis','mitra_bisnis.kode_mitra = auth_mitrabisnis.kode_mitra');
        $this->db->where('auth_mitrabisnis.kode_mitra', $this->session->userdata('kode_mitra'));
        $query = $this->db->get();
        
        return $query;
        
    }

    // Dashboard

    function get_jmlstok(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function get_jmlsold(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 1);
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    // Recording

    function get_recording(){

        $this->db->select('*');
        $this->db->from('recording');
        $this->db->join('product','product.id_product = recording.id_product');
        $this->db->where('product.kode_mitra', $this->session->userdata('kode_mitra'));
        $this->db->order_by("id_recording", "DESC");
    
        $query = $this->db->get();
        
        return $query;
        
    }
    
    

    // function get_kesehatan(){

    //     $this->db->select('*');
    //     $this->db->from('kesehatan');
    //     $this->db->join('product','product.id_product = kesehatan.id_product');
    //     $this->db->where('kesehatan.kode_mitra', $this->session->userdata('kode_mitra'));
    //     $this->db->order_by("id_kesehatan", "DESC");

    //     $query = $this->db->get();
        
    //     return $query;
        
    // }

    // function detaillaporan($kode = NULL) {


    //     $this->db->select('*');
    //     $this->db->from('kesehatan');
    //     $this->db->join('product','product.id_product = kesehatan.id_product');
    //     $this->db->where('kesehatan.kode_laporan', $kode);
    //     $query = $this->db->get();
        
    //     return $query;
    // }

    function detailrecording($kode = NULL) {


        $this->db->select('*');
        $this->db->from('recording');
        $this->db->join('product','product.id_product = recording.id_product');
        $this->db->where('recording.kode_recording', $kode);
        $query = $this->db->get();
        
        return $query;
    }

    function get_penanganan($kode = NULL){

        $this->db->select('*');
        $this->db->from('penanganan');
        $this->db->where('kode_recording', $kode);
        $this->db->order_by("id_penanganan", "ASC");   

        $query = $this->db->get();
        
        return $query;
        
    }

    function get_sehat($kode = NULL){

        $this->db->select('*');
        $this->db->from('item_sehat');
        $this->db->where('kode_recording', $kode);

        $query = $this->db->get();
        
        return $query;
        
    }

    function get_uangmasuk(){

        $this->db->select('*');
        $this->db->from('uang_masuk');
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
        $this->db->order_by("id_uangmasuk", "ASC");

        $query = $this->db->get();
        
        return $query;
        
    }

    function get_uangkeluar(){

        $this->db->select('*');
        $this->db->from('uang_keluar');
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
        $this->db->order_by("id_uangkeluar", "ASC");

        $query = $this->db->get();
        
        return $query;
        
    }

    function ttlmasuk() {

        $this->db->select_sum('jumlah_pemasukan');
        $this->db->from('uang_masuk');
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->jumlah_pemasukan;

        } else {

            return 0;
        }
    }

    function ttlkeluar() {

        $this->db->select_sum('jumlah_pengeluaran');
        $this->db->from('uang_keluar');
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));

        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->jumlah_pengeluaran;

        } else {

            return 0;
        }
    }

    function ttlceo() {

        $this->db->select_sum('jumlah_pengeluaran');
        $this->db->from('uang_keluar');
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
        $this->db->where('jenis_pengeluaran', 'Tunai Langsung CEO');
        $this->db->or_where('jenis_pengeluaran', 'Transfer Langsung CEO');

        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->jumlah_pengeluaran;

        } else {

            return 0;
        }
    }

    function datapakan(){

        $this->db->select('*');
        $this->db->from('tb_pakan');
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
     
        $query = $this->db->get();
            
        return $query;

    }

    function pakankeluar(){

        $this->db->select('*');
        $this->db->from('tb_pakankeluar');
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
     
        $query = $this->db->get();
            
        return $query;

    }

    function getpakanmasuk(){

        $this->db->select('*');
        $this->db->from('tb_pakanmasuk');
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
     
        $query = $this->db->get();
            
        return $query;

    }

    function pakanharian(){

        $this->db->select('*');
        $this->db->from('pakan_harian');
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
     
        $query = $this->db->get();
            
        return $query;

    }

    public function insert_multiple($data) {
        return $this->db->insert_batch('item_rumuspakan', $data);
    }

    function datapakan2(){

        $this->db->select('*');
        $this->db->from('tb_pakan');
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
     
        $query = $this->db->get();
            
        return $query;

    }

    function rumuspakan(){

        $this->db->select('*');
        $this->db->from('rumus_pakan');
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
     
        $query = $this->db->get();
            
        return $query;

    }


    function pakanmasuk(){

        $this->db->select_sum('jml_pakanmasuk');
        $this->db->from('tb_pakanmasuk');
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->jml_pakanmasuk;

        } else {

            return 0;
        }

    }

    function jmlhewanrumus(){

        $this->db->select_sum('jumlah_hewan');
        $this->db->from('rumus_pakan');
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->jumlah_hewan;

        } else {

            return 0;
        }

    }

    // function ttltransport() {

    //     $this->db->select_sum('jumlah_pengeluaran');
    //     $this->db->from('uang_keluar');
    //     $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
    //     $this->db->where('peruntukan', 'Transport');

    //     $query = $this->db->get();

    //     if($query->num_rows()>0) {

    //         return $query->row()->jumlah_pengeluaran;

    //     } else {

    //         return 0;
    //     }
    // }

    // function ttlkonsumsi() {

    //     $this->db->select_sum('jumlah_pengeluaran');
    //     $this->db->from('uang_keluar');
    //     $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
    //     $this->db->where('peruntukan', 'Konsumsi');

    //     $query = $this->db->get();

    //     if($query->num_rows()>0) {

    //         return $query->row()->jumlah_pengeluaran;

    //     } else {

    //         return 0;
    //     }
    // }

    // function ttlgaji() {

    //     $this->db->select_sum('jumlah_pengeluaran');
    //     $this->db->from('uang_keluar');
    //     $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
    //     $this->db->where('peruntukan', 'Gaji');

    //     $query = $this->db->get();

    //     if($query->num_rows()>0) {

    //         return $query->row()->jumlah_pengeluaran;

    //     } else {

    //         return 0;
    //     }
    // }

    

    // function ttlpakansapi() {

    //     $this->db->select_sum('jumlah_pengeluaran');
    //     $this->db->from('uang_keluar');
    //     $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
    //     $this->db->where('peruntukan', 'Pakan Sapi');

    //     $query = $this->db->get();

    //     if($query->num_rows()>0) {

    //         return $query->row()->jumlah_pengeluaran;

    //     } else {

    //         return 0;
    //     }
    // }

    // function ttlkeperluansapi() {

    //     $this->db->select_sum('jumlah_pengeluaran');
    //     $this->db->from('uang_keluar');
    //     $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
    //     $this->db->where('peruntukan', 'Keperluan Sapi Lainnya');

    //     $query = $this->db->get();

    //     if($query->num_rows()>0) {

    //         return $query->row()->jumlah_pengeluaran;

    //     } else {

    //         return 0;
    //     }
    // }

    // function ttlpembangunan() {

    //     $this->db->select_sum('jumlah_pengeluaran');
    //     $this->db->from('uang_keluar');
    //     $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
    //     $this->db->where('peruntukan', 'Pembangunan');

    //     $query = $this->db->get();

    //     if($query->num_rows()>0) {

    //         return $query->row()->jumlah_pengeluaran;

    //     } else {

    //         return 0;
    //     }
    // }

    // function ttlkantor() {

    //     $this->db->select_sum('jumlah_pengeluaran');
    //     $this->db->from('uang_keluar');
    //     $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
    //     $this->db->where('peruntukan', 'Kantor');

    //     $query = $this->db->get();

    //     if($query->num_rows()>0) {

    //         return $query->row()->jumlah_pengeluaran;

    //     } else {

    //         return 0;
    //     }
    // }

    // function ttllainnya() {

    //     $this->db->select_sum('jumlah_pengeluaran');
    //     $this->db->from('uang_keluar');
    //     $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
    //     $this->db->where('peruntukan', 'Lainnya');

    //     $query = $this->db->get();

    //     if($query->num_rows()>0) {

    //         return $query->row()->jumlah_pengeluaran;

    //     } else {

    //         return 0;
    //     }
    // }

    function ttljmlkeluar() {
       
        $sql="SELECT u.*, SUM(uh.jumlah_pengeluaran) AS peruntukan_jml
        FROM item_peruntukan AS u
        LEFT JOIN uang_keluar AS uh USING(id_peruntukan)
        where u.nama_peruntukan != ''
        GROUP BY u.id_peruntukan
        HAVING peruntukan_jml > 0 ";

        $query = $this->db->query($sql);
            
        return $query;
    }

    function proyeksi2() {

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
        $this->db->where('status_produk', 1);
       
        $query = $this->db->get();
            
        return $query;
    }

    function ttlprodukbeli(){

        $this->db->select_sum('harga_beli');
        $this->db->from('product');
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->row()->harga_beli;

        } else {

            return 0;
        }

    }

    function ttlprodukjual(){

        $this->db->select_sum('harga_jual');
        $this->db->from('product');
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->row()->harga_jual;

        } else {

            return 0;
        }
        
    }

    public function getPdBymitra($search) {

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('kode_mitra', $this->session->userdata('kode_mitra'));
        $this->db->like('kode_unik', $search);
        return $this->db->get()->result_array();
        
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

}