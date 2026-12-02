<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Informasi_model extends CI_Model {

    //  function stokpremium(){

    //     $this->db->select('*');
    //     $this->db->from('product');
    //     $this->db->where('status_produk', 2);
    //     $this->db->where('kategori', 1);

    //     $query = $this->db->get();
            
    //     if($query->num_rows()>0) {

    //         return $query->num_rows();

    //     } else {

    //         return 0;

    //     }

    // }

    // function stokmedium(){

    //     $this->db->select('*');
    //     $this->db->from('product');
    //     $this->db->where('status_produk', 2);
    //     $this->db->where('kategori', 2);

    //     $query = $this->db->get();
            
    //     if($query->num_rows()>0) {

    //         return $query->num_rows();

    //     } else {

    //         return 0;

    //     }

    // }

    // function stokekonomis(){

    //     $this->db->select('*');
    //     $this->db->from('product');
    //     $this->db->where('status_produk', 2);
    //     $this->db->where('kategori', 3);

    //     $query = $this->db->get();
            
    //     if($query->num_rows()>0) {

    //         return $query->num_rows();

    //     } else {

    //         return 0;

    //     }

    // }

    // function stokbali(){

    //     $this->db->select('*');
    //     $this->db->from('product');
    //     $this->db->where('status_produk', 2);
    //     $this->db->where('kategori', 5);

    //     $query = $this->db->get();
            
    //     if($query->num_rows()>0) {

    //         return $query->num_rows();

    //     } else {

    //         return 0;

    //     }

    // }

  public function getStokKategori($posisi_kandang = null)
{
    $this->db->select('kategori, COUNT(*) as total');
    $this->db->from('product');
    $this->db->where('status_produk', 2);

    if ($posisi_kandang != null) {
        $this->db->where('posisi_kandang', $posisi_kandang);
    }

    $this->db->group_by('kategori');

    $query = $this->db->get();

    $result = [
        1 => 0, // Premium
        2 => 0, // Medium
        3 => 0, // Ekonomis
        4 => 0, // Doka
        5 => 0  // Bali
    ];

    foreach ($query->result() as $row) {
        $result[$row->kategori] = $row->total;
    }

    return $result;
}

   public function get_sapi_jenis()
{
    $this->db->select('bobot, COUNT(*) as jumlah');
    $this->db->from('product');
    $this->db->where('status_produk', 2); // hanya stok aktif
    $this->db->where_in('kategori', [1, 2, 3]); // filter kategori 1, 2, 3
    $this->db->group_by('bobot');
    $this->db->order_by('bobot', 'ASC');

    return $this->db->get()->result_array();
}

 public function get_sapi_bali()
{
    $this->db->select('bobot, COUNT(*) as jumlah');
    $this->db->from('product');
    $this->db->where('status_produk', 2); // hanya stok aktif
    $this->db->where_in('kategori', [5]); // filter kategori 5 (Sapi Bali)
    $this->db->group_by('bobot');
    $this->db->order_by('bobot', 'ASC');

    return $this->db->get()->result_array();
}



}
?>