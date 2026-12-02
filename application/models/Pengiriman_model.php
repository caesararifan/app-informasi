<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengiriman_model extends CI_Model{

    function get_dataproduct(){

        $this->db->select('*');
        $this->db->from('product');
        $query = $this->db->get();
            
        return $query;

    }

    function get_databogor(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('posisi_kandang', 1);
        $query = $this->db->get();
            
        return $query;

    }

    function suratjalanbogor1($hari){

        $this->db->select('*');
        $this->db->from('surat_jalan');
        $this->db->where('posisi_suratjalan', 1);
        $this->db->where('srtgl_kirim', $hari);
        $this->db->where('srsesi_kirim', 1);
        $this->db->order_by('no_urut', 'ASC');
        $query = $this->db->get();
            
        return $query;

    }

    function suratjalanbogor2($hari){

        $this->db->select('*');
        $this->db->from('surat_jalan');
        $this->db->where('posisi_suratjalan', 1);
        $this->db->where('srtgl_kirim', $hari);
        $this->db->where('srsesi_kirim', 2);
        $this->db->order_by('no_urut', 'ASC');
        $query = $this->db->get();
            
        return $query;

    }

    function suratjalandepok1($hari){

        $this->db->select('*');
        $this->db->from('surat_jalan');
        $this->db->where('posisi_suratjalan', 2);
        $this->db->where('srtgl_kirim', $hari);
        $this->db->where('srsesi_kirim', 1);
        $this->db->order_by('no_urut', 'ASC');
        $query = $this->db->get();
            
        return $query;

    }

    function suratjalandepok2($hari){

        $this->db->select('*');
        $this->db->from('surat_jalan');
        $this->db->where('posisi_suratjalan', 2);
        $this->db->where('srtgl_kirim', $hari);
        $this->db->where('srsesi_kirim', 2);
        $this->db->order_by('no_urut', 'ASC');
        $query = $this->db->get();
            
        return $query;

    }

    function suratjalandomba1($hari){

        $this->db->select('*');
        $this->db->from('surat_jalan');
        $this->db->where('posisi_suratjalan', 3);
        $this->db->where('srtgl_kirim', $hari);
        $this->db->where('srsesi_kirim', 1);
        $this->db->order_by('no_urut', 'ASC');
        $query = $this->db->get();
            
        return $query;

    }

    function suratjalandomba2($hari){

        $this->db->select('*');
        $this->db->from('surat_jalan');
        $this->db->where('posisi_suratjalan', 3);
        $this->db->where('srtgl_kirim', $hari);
        $this->db->where('srsesi_kirim', 2);
        $this->db->order_by('no_urut', 'ASC');
        $query = $this->db->get();
            
        return $query;

    }

    function get_datadepok(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('posisi_kandang', 2);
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

        $this->db->select('kode_unik,no_kandang,id_product');
        $this->db->from('product');
        $this->db->where('kode_unik', $kode);
        $query = $this->db->get();
          
        return $query;
    }

    public function search($keyword)
    {
        if(!$keyword){
            return null;
        }
        
        $this->db->select('surat_jalan.*, item_suratjalan.*, product.kode_unik, product.bobot, mitra_bisnis.nama_mitra');
        $this->db->from('surat_jalan');
        $this->db->join('item_suratjalan','surat_jalan.kode_suratjalan = item_suratjalan.kode_suratjalan', 'left');
        $this->db->join('product','item_suratjalan.id_product = product.id_product', 'left');
        
        $this->db->join('mitra_bisnis', 'surat_jalan.posisi_suratjalan = mitra_bisnis.id_mitra', 'left');
        
        $this->db->group_start();
        $this->db->like('surat_jalan.kode_suratjalan', $keyword);
        $this->db->or_like('product.kode_unik', $keyword);
        $this->db->group_end();
            
        $query = $this->db->get();
        return $query->result();
    }

}