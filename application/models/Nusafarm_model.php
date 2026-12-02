<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Nusafarm_model extends CI_Model{


    // function get_recording(){

    //     $this->db->select('*');
    //     $this->db->from('recording');
    //     $this->db->join('product','product.id_product = recording.id_product');
    //     $this->db->order_by("id_recording", "DESC");   
       
    //     $query = $this->db->get();
        
    //     return $query;
        
    // }

    function get_recording($limit, $start){

        $this->db->select('*');
        $this->db->from('recording');
        $this->db->join('product','product.id_product = recording.id_product');
        $this->db->order_by("id_recording", "DESC");   
        
        $this->db->limit($limit, $start);
        $query = $this->db->get();
            
        return $query;

    }

    function get_stokobat(){

        $this->db->select('*');
        $this->db->from('tb_obat');
      
        $query = $this->db->get();
            
        return $query;

    }

    function get_recordinglprn(){

        $this->db->select('*');
        $this->db->from('recording');
        $this->db->join('product','product.id_product = recording.id_product');
        $this->db->where('recording.kategorihs', 1);
        $this->db->or_where('recording.kategorihs', 2);
        $this->db->or_where('recording.kategorihs', 3);
        $this->db->or_where('recording.kategorihs', 4);
        $this->db->order_by("id_recording", "DESC");
    
        $query = $this->db->get();
        
        return $query;
        
    }

    function get_recordingskt($limit, $start){

        $this->db->select('*');
        $this->db->from('recording');
        $this->db->join('product','product.id_product = recording.id_product');
        $this->db->order_by("id_recording", "DESC");  
        $this->db->where('kategorihs', 1);
        $this->db->or_where('kategorihs', 2);
        $this->db->or_where('kategorihs', 3);
        $this->db->or_where('kategorihs', 4); 
        
        $this->db->limit($limit, $start);
        $query = $this->db->get();
            
        return $query;

    }

    function get_recordingsmb($limit, $start){

        $this->db->select('*');
        $this->db->from('recording');
        $this->db->join('product','product.id_product = recording.id_product');
        $this->db->order_by("id_recording", "DESC");  
        $this->db->where('kategorihs', 5);
        
        $this->db->limit($limit, $start);
        $query = $this->db->get();
            
        return $query;

    }

    function get_recordingvks($limit, $start){

        $this->db->select('*');
        $this->db->from('recording');
        $this->db->join('product','product.id_product = recording.id_product');
        $this->db->order_by("id_recording", "DESC");  
        $this->db->where('kategorihs', 6);
        
        $this->db->limit($limit, $start);
        $query = $this->db->get();
            
        return $query;

    }


    function detailrecording($kode = NULL) {


        $this->db->select('*');
        $this->db->from('recording');
        $this->db->join('product','product.id_product = recording.id_product');
        $this->db->where('recording.kode_recording', $kode);
        $query = $this->db->get();
        
        return $query;
    }

    function evaluasipenanganan($kode = NULL) {


        $this->db->select('*');
        $this->db->from('penanganan');
        $this->db->where('kode_penanganan', $kode);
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

    public function getDataObatReady($search) {

        $this->db->select('*');
        $this->db->from('tb_obat');
        $this->db->where('jumlah_detail >', 0);
        $this->db->like('kode_obat', $search);
        $this->db->or_like('merk', $search);
        $this->db->or_like('kandungan', $search);
        return $this->db->get()->result_array();
        
    }

    function jmlrecording(){

        $this->db->select('*');
        $this->db->from('recording');
        $this->db->join('product','product.id_product = recording.id_product');
        $this->db->order_by("id_recording", "DESC");   
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
        
    }

    function jmlobat(){

        $this->db->select('*');
        $this->db->from('tb_obat');
        
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
        
    }

    function jmlrecordingsakit(){

        $this->db->select('*');
        $this->db->from('recording');
        $this->db->join('product','product.id_product = recording.id_product');
        $this->db->order_by("id_recording", "DESC");  
        $this->db->where('kategorihs', 1);
        $this->db->or_where('kategorihs', 2);
        $this->db->or_where('kategorihs', 3);
        $this->db->or_where('kategorihs', 4);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
        
    }

    function jmlrecordingtrt(){

        $this->db->select('*');
        $this->db->from('recording');
        $this->db->join('product','product.id_product = recording.id_product');
        $this->db->order_by("id_recording", "DESC");  
        $this->db->where('kategorihs', 4);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
        
    }

    function jmlrecordingsembuh(){

        $this->db->select('*');
        $this->db->from('recording');
        $this->db->join('product','product.id_product = recording.id_product');
        $this->db->order_by("id_recording", "DESC");  
        $this->db->where('kategorihs', 5);
      
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
        
    }

    function jmlrecordingvaksin(){

        $this->db->select('*');
        $this->db->from('recording');
        $this->db->join('product','product.id_product = recording.id_product');
        $this->db->order_by("id_recording", "DESC");  
        $this->db->where('kategorihs', 6);
      
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
        
    }

    public function search($keyword) {

        if(!$keyword){
    
            return null;
    
        }
    
        $this->db->select('*');
        $this->db->from('recording');
        $this->db->join('product','product.id_product = recording.id_product');
        $this->db->group_start();
        $this->db->like('kode_recording', $keyword);
        $this->db->or_like('kode_unik', $keyword);
        $this->db->or_like('judul', $keyword);
        $this->db->group_end();
        
        $query = $this->db->get();
            
        return $query->result_array();
    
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
    

    function jmlsapi(){
        $this->db->select('*');
        $this->db->from('pemesanan');
        $this->db->join('reseller','reseller.id_reseller = pemesanan.id_reseller');
        $this->db->join('item_product','item_product.invoice = pemesanan.invoice');
        $this->db->where('pemesanan.id_reseller', $this->session->userdata('id_reseller'));
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
    }

    

    function jmlkomisi() {

        $this->db->select('*');
        $this->db->from('pemesanan');
        $this->db->join('reseller','reseller.id_reseller = pemesanan.id_reseller');
        $this->db->join('item_product','item_product.invoice = pemesanan.invoice');
        $this->db->join('product','product.id_product = item_product.id_product');
        $this->db->where('pemesanan.id_reseller', $this->session->userdata('id_reseller'));
        $query = $this->db->get();
            
        return $query;
    }

    function jmlcust(){
        $this->db->select('*');
        $this->db->from('pemesanan');
        $this->db->join('reseller','reseller.id_reseller = pemesanan.id_reseller');
        $this->db->join('customer','customer.id_customer = pemesanan.id_customer');
        $this->db->where('pemesanan.id_reseller', $this->session->userdata('id_reseller'));
        $this->db->group_by('pemesanan.id_customer');
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
    }

    function jumlah_bayar2($id = NULL) {

        $this->db->select_sum('jumlah');
        $this->db->from('pembayaran');
        $this->db->where('pembayaran.id_customer', $id);
        

        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->jumlah;

        } else  {

            return 0;
            
        }
    }

    function leaderboard_reseller() {
       

        $sql="SELECT u.*, COUNT(uh.id_reseller) AS reseller_jml
        FROM reseller AS u
        LEFT JOIN pemesanan AS uh USING(id_reseller)
        LEFT JOIN item_product AS re USING(invoice)
        where u.nama_reseller != ''
        GROUP BY u.nama_reseller
        HAVING reseller_jml > 0
        order by reseller_jml DESC";
        $query = $this->db->query($sql);
            
        return $query;
    }

    function get_transaksi(){

        $this->db->select('*');
        $this->db->from('pemesanan');
        $this->db->join('reseller','reseller.id_reseller = pemesanan.id_reseller');
        $this->db->join('customer','customer.id_customer = pemesanan.id_customer');
        $this->db->where('pemesanan.id_reseller', $this->session->userdata('id_reseller'));
        $query = $this->db->get();
        
        return $query;
        
    }

    function get_customer(){

        $this->db->select('*');
        $this->db->from('pemesanan');
        $this->db->join('reseller','reseller.id_reseller = pemesanan.id_reseller');
        $this->db->join('customer','customer.id_customer = pemesanan.id_customer');
        $this->db->where('pemesanan.id_reseller', $this->session->userdata('id_reseller'));
        $this->db->group_by('pemesanan.id_customer');
        $query = $this->db->get();
        
        return $query;
        
    }


    function get_stok(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->order_by("kode_unik", "asc");
        $query = $this->db->get();
            
        return $query;

    }

    function get_jmlstok(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function stokpremium(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 1);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function stokmedium(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 2);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function stokekonomis(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 3);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function detailstok($id = NULL) {

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('id_product', $id);
        $query = $this->db->get();
        
        return $query;
    }

    function detailreseller($id = NULL) {

        $this->db->select('*');
        $this->db->from('reseller');
        $this->db->where('id_reseller', $id);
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

    function customer($id = NULL) {

        $this->db->select('*');
        $this->db->from('customer');
        $this->db->where('id_customer', $id);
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

    function ttltb( $id = NULL) {

        $this->db->select_sum('harga_jual');
        $this->db->from('item_product');
        $this->db->join('product','item_product.id_product = product.id_product');
        $this->db->where('item_product.id_customer', $id);
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->harga_jual;

        } else {

            return 0;
        }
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

        $this->db->select_sum('jumlah');
        $this->db->from('pembayaran');
        $this->db->join('pemesanan','pemesanan.id_customer = pembayaran.id_customer');
        $this->db->where('pemesanan.invoice', $id);
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->jumlah;

        } else  {

            return 0;
            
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

    function get_akunreseller(){

        $this->db->select('*');
        $this->db->from('reseller');
        $this->db->where('reseller.id_reseller', $this->session->userdata('id_reseller'));
        $query = $this->db->get();
            
        return $query;
    }

     // Suplier

     function get_kebutuhan(){

        $this->db->select('*');
        $this->db->from('kebutuhan');
        $this->db->where('status', 1);
        $this->db->order_by("id_kebutuhan", "asc");
        $query = $this->db->get();
            
        return $query;

    }

     function jmlkebutuhan(){
        $this->db->select('*');
        $this->db->from('kebutuhan');
        $this->db->where('status', 1);
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
    }

    function get_ssuplier(){

        $this->db->select('*');
        $this->db->from('sapi_suplier');
        $this->db->where('id_suplier', $this->session->userdata('id_suplier'));
        $query = $this->db->get();
            
        return $query;

    }

    function get_keuangan(){

        $this->db->select('*');
        $this->db->from('pembayaran_suplier');
        $this->db->where('id_suplier', $this->session->userdata('id_suplier'));
        $query = $this->db->get();
            
        return $query;

    }

    function jmlssuplier(){
        $this->db->select('*');
        $this->db->from('sapi_suplier');
        $this->db->where('id_suplier', $this->session->userdata('id_suplier'));
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
    }

    function ttlssuplier() {

        $this->db->select_sum('harga_ssuplier');
        $this->db->from('sapi_suplier');
        $this->db->where('id_suplier', $this->session->userdata('id_suplier'));
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->row()->harga_ssuplier;

        } else {

            return 0;
        }
    }

    function ttlbyrsuplier() {

        $this->db->select_sum('jumlah_uang');
        $this->db->from('pembayaran_suplier');
        $this->db->where('id_suplier', $this->session->userdata('id_suplier'));
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->row()->jumlah_uang;

        } else {

            return 0;
        }
    }



    function kebutuhan_detail($kode = NULL) {

        $this->db->select('*');
        $this->db->from('kebutuhan');
        $this->db->where('kode_kebutuhan', $kode);
        $query = $this->db->get();
        
        return $query;
    }

    function ttltagihanlainnya() {

        $this->db->select_sum('jumlah_tagihan');
        $this->db->from('tagihan');
        $this->db->where('id_suplier', $this->session->userdata('id_suplier'));
        $this->db->where('status_tagihan', 2);
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->row()->jumlah_tagihan;

        } else {

            return 0;
        }
    }

    function get_tagihan(){

        $this->db->select('*');
        $this->db->from('tagihan');
        $this->db->where('id_suplier', $this->session->userdata('id_suplier'));
        $query = $this->db->get();
            
        return $query;

    }

    function jmltagihan(){

        $this->db->select('*');
        $this->db->from('tagihan');
        $this->db->where('id_suplier', $this->session->userdata('id_suplier'));
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
        
    }
    function akunsuplier(){

        $this->db->select('*');
        $this->db->from('suplier');
        $this->db->where('suplier.id_suplier', $this->session->userdata('id_suplier'));
        $query = $this->db->get();
            
        return $query;
    }

    function editssuplier($id = NULL) {

        $this->db->select('*');
        $this->db->from('sapi_suplier');
        $this->db->where('id_ssuplier', $id);
        $query = $this->db->get();
          
        return $query;
    }



    
}