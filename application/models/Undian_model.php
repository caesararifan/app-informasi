<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Undian_model extends CI_Model {

    public function get_peserta_undian()
    {
        $this->db->select("CONCAT(p.kode_unik, ' - ', c.nama_customer) AS name", FALSE);
        $this->db->from('item_product ip');
        $this->db->join('product p', 'p.id_product = ip.id_product', 'left');
        $this->db->join('customer c', 'c.id_customer = ip.id_customer', 'left');
        
        $this->db->where('p.kode_unik IS NOT NULL');
        $this->db->where('c.nama_customer IS NOT NULL');
        
        $excluded_customers = [
            'Wapres', 
            'PERSIS', 
            'Pertamina', 
            'Pertamina Bazma',
            'JNE',
            'PT JNE',
            'Kmm - Dd',
            'Human Initiative',
            'PT. Panasonic Industrial Components Indonesia',
            'Gemilang',
            'PT Samudera Shipping Indonesia',
            'PT Samudera Energi Tangguh',
            'PT Mekar Prana Indah/Anwar Bag Pengelolaan Hotel',
            'PT Mekar Prana Indah/Dwitha Bag Sumber Daya Manusia',
            'Samudera Sarana Terminal Indonesia',
            'Samudera Agencies Indonesia',
            'Samudera Pelabuhan Indonesia',
            'Pt Samudera Agencies Indonesia/ssl',
            'PT Tangguh Samudera Jaya',
            'PT KAI',
        ];
        $this->db->where_not_in('c.nama_customer', $excluded_customers);
        
        $this->db->not_like('p.kode_unik', 'Biaya Pengulitan');
        $this->db->not_like('p.kode_unik', 'Ongkos Kirim');
        $this->db->not_like('p.kode_unik', 'Tebar Praktis');
        $this->db->not_like('p.kode_unik', 'Qurban Praktis');
        
        $query = $this->db->get();
        return $query->result_array();
    }
}