<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// Form_model.php
class Form_model extends CI_Model {

     public function getCustomers() {
        return $this->db->distinct()->select('id_customer')->get('customer')->result();
    }

     public function getCustomersReseller() {

        $id_reseller = $this->session->userdata('id_reseller');
        return $this->db->distinct()
                    ->select('id_customer')
                    ->where('id_reseller', $id_reseller)
                    ->get('customer')
                    ->result();
    }

    public function getAlamatByCustomer($id_customer) {
        return $this->db->where('id_customer', $id_customer)->get('alamat')->result();
        
    }

    // public function getProdukByCustomer($id_customer) {
    //     return $this->db->where('id_customer', $id_customer)->get('item_product')->result();
    // }

    public function getProdukByCustomer($id_customer) {
        // Ambil ID produk yang sudah dipakai
        $this->db->select('id_product');
        $used = $this->db->get('alamat_produk3')->result();
        $used_ids = array_column($used, 'id_product');
    
        // Ambil produk milik customer, kecuali yang sudah dipakai
        if (!empty($used_ids)) {
            $this->db->where_not_in('id_product', $used_ids);
        }
    
        return $this->db->where('id_customer', $id_customer)->get('item_product')->result();
    }
}


?>