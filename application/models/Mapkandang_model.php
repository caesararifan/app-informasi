<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mapkandang_model extends CI_Model{

    function get_dataproduct(){

        $this->db->select('*');
        $this->db->from('product');
        $query = $this->db->get();
            
        return $query;

    }


   	public function get_databogor() {
		// Melakukan SELECT pada tabel product dan kolom kode_suratjalan dari tabel item_suratjalan
		$this->db->select('product.*, item_suratjalan.kode_suratjalan');
		$this->db->from('product');
		$this->db->join('item_suratjalan', 'product.id_product = item_suratjalan.id_product', 'left'); // Melakukan join pada id_product
		$this->db->where('product.posisi_kandang', 2);  // Kondisi untuk posisi_kandang = 2
		$query = $this->db->get();
		
		return $query;
	}
    
    
    
    
   public function get_dataciawi() {
		// Melakukan SELECT pada tabel product dan kolom kode_suratjalan dari tabel item_suratjalan
		$this->db->select('product.*, IFNULL(item_suratjalan.kode_suratjalan, "-") AS kode_suratjalan');
		$this->db->from('product');
		$this->db->join('item_suratjalan', 'product.id_product = item_suratjalan.id_product', 'left'); // Left join untuk memastikan semua produk ditampilkan
		$this->db->where('product.posisi_kandang', 5);  // Kondisi untuk posisi_kandang = 5
		$query = $this->db->get();
		
		return $query;
	}

    	public function get_dataciseeng() {
		// Melakukan SELECT pada tabel product dan kolom kode_suratjalan dari tabel item_suratjalan
		$this->db->select('product.*, IFNULL(item_suratjalan.kode_suratjalan, "-") AS kode_suratjalan');
		$this->db->from('product');
		$this->db->join('item_suratjalan', 'product.id_product = item_suratjalan.id_product', 'left'); // Left join untuk memastikan semua produk ditampilkan
		$this->db->where('product.posisi_kandang', 7);  // Kondisi untuk posisi_kandang = 7
		$query = $this->db->get();
		
		return $query;
	}
    
     public function get_datasasakpanjang() {
		// Melakukan SELECT pada tabel product dan kolom kode_suratjalan dari tabel item_suratjalan
		$this->db->select('product.*, IFNULL(item_suratjalan.kode_suratjalan, "-") AS kode_suratjalan');
		$this->db->from('product');
		$this->db->join('item_suratjalan', 'product.id_product = item_suratjalan.id_product', 'left'); // Left join untuk memastikan semua produk ditampilkan
		$this->db->where('product.posisi_kandang', 8);  // Kondisi untuk posisi_kandang = 8
		$query = $this->db->get();
		
		return $query;
	}
	

    function get_datadomba(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('posisi_kandang', 3);
        $query = $this->db->get();
            
        return $query;

    }


    function edit($kode = NULL) {
		$this->db->select('kode_unik, no_kandang, id_product, posisi_kandang'); // Include posisi_kandang
		$this->db->from('product');
		$this->db->where('kode_unik', $kode);
		$query = $this->db->get();
		
		return $query;
	}
	

}