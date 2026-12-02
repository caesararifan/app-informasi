<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class payment_model extends CI_Model{
    public function create_payment($data) {
        return $this->db->insert('pembayaran', $data);
    }

    public function update_payment_status($no_pembayaran, $status) {
        $this->db->where('no_pembayaran', $no_pembayaran);
        $this->db->set('status', $status);
        return $this->db->update('pembayaran');
    }

    public function get_payment_by_no($no_pembayaran) {
        return $this->db->get_where('pembayaran', ['no_pembayaran' => $no_pembayaran])->result();
    }

    public function get_all_payments() {
        $this->db->select('*');
        $this->db->from('pembayaran');
        $this->db->join('customer','customer.id_customer = pembayaran.id_customer');
        $this->db->where('pembayaran.rekening', 'faspay');
        $query = $this->db->get();
            
        return $query;
    }

    public function get_payments_by_customer($id_customer) {
        return $this->db->get_where('pembayaran', ['id_customer' => $id_customer, 'rekening' => 'faspay'])->result();
    }
}