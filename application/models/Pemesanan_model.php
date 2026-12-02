<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pemesanan_model extends CI_Model{

   
    function get_pemesanan(){
        $query = $this->db->get('pemesanan');
        return $query;
    }

    function getAll(){

        $this->db->select('*');
        $this->db->from('pemesanan');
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

    function ttltb($inv = NULL) {

        $this->db->select_sum('harga_item');
        $this->db->from('item_product');
        $this->db->where('item_product.invoice', $inv);
        $query = $this->db->get();
        
        if($query->num_rows()>0)
        {
            return $query->row()->harga_item;
        }
        else
        {
            return 0;
        }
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
    
     public function getDataProductAlamat($search) {

        $this->db->select('product.*'); // Hanya ambil data dari product
        $this->db->from('product');
        $this->db->join('alamat_produk3', 'alamat_produk3.id_product = product.id_product'); // INNER JOIN
        $this->db->like('product.kode_unik', $search); // filter pencarian

        $this->db->where("product.id_product NOT IN (SELECT id_product FROM item_suratjalan)");
        return $this->db->get()->result_array();
        
    }

    public function getDataProductSold($search) {

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->like('kode_unik', $search);
        return $this->db->get()->result_array();
        
    }
    
    // public function getDataProduk2($id = null) {
    //     $this->db->select('*');
    //     $this->db->from('product');
    //     if ($id = null) {
    //         $this->db->where('id_product', $id);
    //     }
    //     $this->db->order_by('kode_unik', 'asc');
    //     $query = $this->db->get();
    //     return $query;
    // }
    
     function hapusitempemesanan($where){

        $this->db->where($where);
        $this->db->delete('item_product');
 
     }
     
       // Get pemesanan by id
    public function get_pemesanan_by_id($id) {
        return $this->db->get_where('pemesanan', array('id_pemesanan' => $id))->row();
    }
    
    // Get all customers for dropdown
    public function get_all_customers() {
        return $this->db->get('customer')->result();
    }
    
    // Get all resellers for dropdown
    public function get_all_resellers() {
    return $this->db->order_by('nama_reseller', 'ASC')->get('reseller')->result();
}
    
    // Update pemesanan
    public function update_pemesanan($id, $data) {
        $this->db->where('id_pemesanan', $id);
        return $this->db->update('pemesanan', $data);
    }
     
   
}