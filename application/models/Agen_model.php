<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Agen_model extends CI_Model{

    function get_datasales(){
    
        $this->db->select('*');
        $this->db->from('sales');
    
        $query = $this->db->get();
            
        return $query;
            
    }

     function get_detailsales($id = NULL) {

        $this->db->select('*');
        $this->db->from('sales');
        $this->db->where('id_sales', $id);
        $query = $this->db->get();
        
        return $query;

    }

    function get_datatransaksi(){
    
        $this->db->select('*');
        $this->db->from('transaksi_agen');
    
        $query = $this->db->get();
            
        return $query;
            
    }

    function get_datatransaksi2($kode = NULL){
    
        $this->db->select('*');
        $this->db->from('transaksi_agen');
        $this->db->where('kode_sales', $kode);
      
    
        $query = $this->db->get();
            
        return $query;
            
    }

    public function update_qrdata($id_sales, $data)
{
    $this->db->where('id_sales', $id_sales);
    $this->db->update('sales', $data);
    return $this->db->affected_rows();
}

public function get_sales_with_leads_closing()
{
    $this->db->select('
        s.*,
        COUNT(t.id_transaksi) AS total_closing
    ');
    $this->db->from('sales s');
    $this->db->join('transaksi_agen t', 't.kode_sales = s.kode_sales', 'left');
    $this->db->group_by('s.kode_sales');

    return $this->db->get()->result();
}



public function get_all_pembayaran_by_customer($id_customer)
{
    return $this->db
        ->select('
            no_pembayaran,
            jumlah,
            status,
            tgl_pembayaran,
            bukti_pembayaran
        ')
        ->from('pembayaran')
        ->where('id_customer', $id_customer)
        ->order_by('tgl_pembayaran', 'ASC')
        ->get()
        ->result();
}

public function get_id_customer_by_no_pembayaran($no_pembayaran)
{
    return $this->db
        ->select('id_customer')
        ->from('pembayaran')
        ->where('no_pembayaran', $no_pembayaran)
        ->get()
        ->row();
}













}

?>