<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Data_model extends CI_Model{


    function get_all_mitra_bisnis(){
        $this->db->select('kode_mitra,nama_mitra');
        $query = $this->db->get('mitra_bisnis');
        return $query->result();
    }
    
    // 1. Ambil nama mitra berdasarkan kode_mitra untuk judul halaman
    function get_mitra_by_kode($kode_mitra) {
        $this->db->where('kode_mitra', $kode_mitra);
        return $this->db->get('mitra_bisnis')->row();
    }

    function get_products_by_mitra($kode_mitra) {
        $this->db->select('product.*');
        $this->db->from('product');
        // Hubungkan posisi_kandang dengan id_mitra
        $this->db->join('mitra_bisnis', 'mitra_bisnis.id_mitra = product.posisi_kandang', 'left');
        
        $this->db->where('product.status_produk', 2);
        
        $this->db->group_start();
            $this->db->where('product.kode_mitra', $kode_mitra);
            $this->db->or_where('mitra_bisnis.kode_mitra', $kode_mitra);
        $this->db->group_end();
        
        $this->db->order_by("product.bobot", "ASC");
        return $this->db->get()->result_array();
    }

    function get_jmlstok_by_mitra($kode_mitra) {
        $this->db->from('product');
        $this->db->join('mitra_bisnis', 'mitra_bisnis.id_mitra = product.posisi_kandang', 'left');
        $this->db->where('product.status_produk', 2);
        
        $this->db->group_start();
            $this->db->where('product.kode_mitra', $kode_mitra);
            $this->db->or_where('mitra_bisnis.kode_mitra', $kode_mitra);
        $this->db->group_end();
        
        return $this->db->get()->num_rows();
    }

    function get_stok_by_kategori($kode_mitra, $kategori) {
        $this->db->from('product');
        $this->db->join('mitra_bisnis', 'mitra_bisnis.id_mitra = product.posisi_kandang', 'left');
        $this->db->where('product.status_produk', 2);
        $this->db->where('product.kategori', $kategori); // Filter kategorinya
        
        $this->db->group_start();
            $this->db->where('product.kode_mitra', $kode_mitra);
            $this->db->or_where('mitra_bisnis.kode_mitra', $kode_mitra);
        $this->db->group_end();
        
        return $this->db->get()->num_rows();
    }


    // Data model sebelumnya
    function get_databogor(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('posisi_kandang', 2);
        $this->db->where_not_in('Kategori', '5');
        $this->db->where_not_in('Kategori', '4');
        $this->db->order_by("bobot", "ASC");
        $query = $this->db->get();
            
        return $query;

    }

    function get_jmlstokbogor(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('posisi_kandang',2);
        $this->db->where_not_in('Kategori', '5');
        $this->db->where_not_in('Kategori', '4');
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function stokpremiumbogor(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 1);
        $this->db->where('posisi_kandang', 2);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function stokmediumbogor(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 2);
        $this->db->where('posisi_kandang', 2);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function stokekonomisbogor(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 3);
        $this->db->where('posisi_kandang', 2);
        $this->db->where_not_in('jenis_produk', 'Sapi Bali');
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function get_datadepok(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('posisi_kandang', 3);
        $this->db->where_not_in('jenis_produk', 'Sapi Bali');
        $this->db->order_by("bobot", "ASC");
        $query = $this->db->get();
            
        return $query;

    }

    function get_jmlstokdepok(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('posisi_kandang', 3);
        $this->db->where_not_in('jenis_produk', 'Sapi Bali');
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function stokpremiumdepok(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 1);
        $this->db->where('posisi_kandang', 3);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function stokmediumdepok(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 2);
        $this->db->where('posisi_kandang', 3);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function stokekonomisdepok(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 3);
        $this->db->where('posisi_kandang', 3);
        $this->db->where_not_in('jenis_produk', 'Sapi Bali');
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }
    
    function get_datassp(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('posisi_kandang', 8);
           $this->db->where_not_in('Kategori', '5');
        $this->db->where_not_in('Kategori', '4');
        $this->db->order_by("bobot", "ASC");
        $query = $this->db->get();
            
        return $query;

    }

    function get_jmlstokssp(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('posisi_kandang', 8);
          $this->db->where_not_in('Kategori', '5');
        $this->db->where_not_in('Kategori', '4');
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function stokpremiumssp(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 1);
        $this->db->where('posisi_kandang', 8);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function stokmediumssp(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 2);
        $this->db->where('posisi_kandang', 8);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function stokekonomisssp(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 3);
        $this->db->where('posisi_kandang', 8);
        $this->db->where_not_in('kategori', 5);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }
    
     function get_datajmbr(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('posisi_kandang', 6);
            $this->db->where_not_in('kategori', 5);
        $this->db->order_by("bobot", "ASC");
        $query = $this->db->get();
            
        return $query;

    }

    function get_jmlstokjmbr(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('posisi_kandang', 6);
          $this->db->where_not_in('kategori', 5);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function stokpremiumjmbr(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 1);
        $this->db->where('posisi_kandang', 6);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function stokmediumjmbr(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 2);
        $this->db->where('posisi_kandang', 6);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function stokekonomisjmbr(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 3);
        $this->db->where('posisi_kandang', 6);
        $this->db->where_not_in('kategori', 5);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }
    

    function get_dataciawi(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('posisi_kandang', 5);
        $this->db->where_not_in('jenis_produk', 'Sapi Bali');
        $this->db->order_by("bobot", "ASC");
        $query = $this->db->get();
            
        return $query;

    }

    function get_jmlstokciawi(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('posisi_kandang', 5);
        $this->db->where_not_in('jenis_produk', 'Sapi Bali');
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function stokpremiumciawi(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 1);
        $this->db->where('posisi_kandang', 5);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function stokmediumciawi(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 2);
        $this->db->where('posisi_kandang', 5);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function stokekonomisciawi(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 3);
        $this->db->where('posisi_kandang', 5);
        $this->db->where_not_in('jenis_produk', 'Sapi Bali');
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }

    function get_datakambing(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('posisi_kandang', 2);
        $this->db->where('kategori', 4);
        $this->db->order_by("bobot", "ASC");
        $query = $this->db->get();
            
        return $query;

    }

    function get_jmlstokkambing(){

        $this->db->select('*');
        $this->db->from('product');
       $this->db->where('status_produk', 2);
        $this->db->where('posisi_kandang', 2);
        $this->db->where('kategori', 4);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }
    
    function get_datakambingdomba(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('posisi_kandang', 8);
        $this->db->where('kategori', 4);
        $this->db->order_by("bobot", "ASC");
        $query = $this->db->get();
            
        return $query;

    }

    function get_jmlstokkambingdomba(){

        $this->db->select('*');
        $this->db->from('product');
       $this->db->where('status_produk', 2);
        $this->db->where('posisi_kandang', 8);
        $this->db->where('kategori', 4);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

    }



    function edit($kode = NULL) {

        $this->db->select('kode_unik,no_kandang,id_product');
        $this->db->from('product');
        $this->db->where('kode_unik', $kode);
        $query = $this->db->get();
          
        return $query;
    }

}