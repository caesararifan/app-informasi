<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Driver_model extends CI_Model{

    function jmlsj(){
        $this->db->select('*');
        $this->db->from('surat_jalan');
        $this->db->join('pengiriman','surat_jalan.kode_suratjalan = pengiriman.kode_suratjalan');
        $this->db->where('pengiriman.id_driver', $this->session->userdata('id_driver'));
        $this->db->where('surat_jalan.statussj', 3);
        
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
    }

    function jmlsapisj(){
        $this->db->select('*');
        $this->db->from('item_suratjalan');
        $this->db->join('pengiriman','item_suratjalan.kode_suratjalan = pengiriman.kode_suratjalan');
        $this->db->where('pengiriman.id_driver', $this->session->userdata('id_driver'));
        $this->db->where('item_suratjalan.status', 3);
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
    }

    function pengiriman(){

        $this->db->select('*');
        $this->db->from('surat_jalan');
        $this->db->join('pengiriman','surat_jalan.kode_suratjalan = pengiriman.kode_suratjalan');
        $this->db->where('pengiriman.id_driver', $this->session->userdata('id_driver'));
        $this->db->where_not_in('surat_jalan.statussj', 3);
        $query = $this->db->get();
        
        return $query;
        
    }

    function pengirimanselesai(){

        $this->db->select('*');
        $this->db->from('surat_jalan');
        $this->db->join('pengiriman','surat_jalan.kode_suratjalan = pengiriman.kode_suratjalan');
        $this->db->where('pengiriman.id_driver', $this->session->userdata('id_driver'));
        $this->db->where('surat_jalan.statussj', 3);
        $query = $this->db->get();
        
        return $query;
        
    }

    function produkkirim($kode){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->join('item_suratjalan','product.id_product = item_suratjalan.id_product');
        $this->db->join('alamat_produk3','product.id_product = alamat_produk3.id_product');
        
        //menggunakan left jika ada table alamat kosong maka halaman tidak blank
        $this->db->join('alamat','alamat_produk3.id_alamat = alamat.id_alamat', 'left'); 

        $this->db->where('item_suratjalan.kode_suratjalan', $kode);
        $query = $this->db->get();
        
        return $query;
        
    }

    function akundriver(){

        $this->db->select('*');
        $this->db->from('driver');
        $this->db->where('driver.id_driver', $this->session->userdata('id_driver'));
        $query = $this->db->get();
            
        return $query;

    }
    
}