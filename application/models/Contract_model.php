<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contract_model extends CI_Model {

    /* Insert contract
    public function insert_contract($data) {
        return $this->db->insert('contracts', $data);
    }*/

    // Get all contracts
    public function get_all_contracts() {
        $query = $this->db->get('contracts');
        return $query->result_array();
    }



    public function insert_contract($data) {
        $this->db->insert('contracts', $data);
        return $this->db->insert_id();
    }
    
    public function get_items_by_contract($id_contract) {
        return $this->db->get_where('item_contracts', 
            ['id_contract' => $id_contract]
        )->result_array();
    }

   public function insert_item_contract($data) {
        if (!empty($data['id_contract'])) {
            $this->db->insert('item_contracts', $data);
        }
    }






public function getDataProduct($search) {

        $this->db->select('*');
        $this->db->from('product');
        $this->db->like('kode_unik', $search);
        return $this->db->get()->result_array();
        
    }

  public function get_all_item_contracts() {
        $this->db->select('product_name, target_bobot, harga');
        $query = $this->db->get('item_contracts');
        return $query->result_array() ?? [];  // Return an empty array if no results
    }

	  public function getDataCs($search) {

         $this->db->select('*');
         $this->db->from('customer');
         $this->db->like('nama_customer', $search);
         $this->db->or_like('kode_mitra', $search);
         return $this->db->get()->result_array();
    }
	
    // Get contract by ID
     public function get_contract_by_id($id) {
        $this->db->where('id_contract', $id);
        $query = $this->db->get('contracts');
        return $query->row_array(); // Ambil satu baris data sebagai array
    }


	 function get_mitra(){

        $query = $this->db->get('customer');
        return $query;
    }


	 function getAll(){
        $this->db->select('pemesanan.*, customer.nama_customer, customer.no_customer');
        $this->db->from('pemesanan');
        $this->db->join('customer','customer.id_customer = pemesanan.id_customer');
        
        $this->db->order_by('pemesanan.invoice', 'DESC'); 
        
        $query = $this->db->get();
        return $query;
    }


	 function get_pembayaran(){

        $this->db->select('*');
        $this->db->from('pembayaran');
        $this->db->join('customer','customer.id_customer = pembayaran.id_customer');
        $this->db->where('pembayaran.status', 1);
        $query = $this->db->get();
            
        return $query;
            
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


	 public function kode_mitra() {

        $sql = "SELECT MAX(MID(kode_mitra,3,3)) AS kode_mitra
                FROM customer
                WHERE MID(kode_mitra,6,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $row = $query->row();
            $n = ((int)$row->kode_mitra) + 1;
            $no = sprintf("%'.03d", $n);
        } else {
            $no = "001";
        }
        
        $kode_mitra = "MR".$no.date('ymd');
        return $kode_mitra;

    }


	function get_mitrabisnis(){

        $query = $this->db->get('mitra_bisnis');
        return $query;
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

    // Update contract
    public function update_contract($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('contracts', $data);
    }

    // Delete contract
    public function delete_contract($id) {
        $this->db->where('id_contract', $id);
        return $this->db->delete('contracts');
    }
}