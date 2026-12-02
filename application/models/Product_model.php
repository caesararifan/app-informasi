<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model{

    // function get product sebelumnya
    // function get_product(){
    //     $query = $this->db->get('product');
    //     return $query;
    // }
    
    function get_product()
    {
    
        $this->db->select('
        p.id_product,
        p.kode_unik,
        p.jenis_produk,
        p.status_produk,
        p.bobot,
        p.harga_jual,
        m.nama_mitra as posisi,
        c.nama_customer as pembeli,
        ap.id_product as alamat,
        sj.id_product as surat_jalan
        ');
        
        $this->db->from('product p');
        
        $this->db->join('mitra_bisnis m','m.id_mitra = p.posisi_kandang','left');
        $this->db->join('item_product ip','ip.id_product = p.id_product','left');
        $this->db->join('customer c','c.id_customer = ip.id_customer','left');
        $this->db->join('alamat_produk ap','ap.id_product = p.id_product','left');
        $this->db->join('item_suratjalan sj','sj.id_product = p.id_product','left');
        
        return $this->db->get()->result();
    
    }

    function insert_product($kode_unik, $nama_produk, $jenis_produk, $status_produk, $target_bobot, $harga_beli, $harga_jual){
        $data = array(
            'kode_unik' => $kode_unik,
            'nama_produk' => $nama_produk,
            'jenis_produk' => $jenis_produk,
            'status_produk' => $status_produk,
            'target_bobot' => $target_bobot,
            'harga_beli' => $harga_beli,
            'harga_jual' => $harga_jual
        );

        $this->db->insert('product', $data);
    }

    function update_product($id_product, $kode_unik, $nama_produk, $jenis_produk, $status_produk, $target_bobot, $harga_beli, $harga_jual){
        $this->db->set('kode_unik', $kode_unik);
        $this->db->set('nama_produk', $nama_produk);
        $this->db->set('jenis_produk', $jenis_produk);
        $this->db->set('status_produk', $status_produk);
        $this->db->set('target_bobot', $target_bobot);
        $this->db->set('harga_beli', $harga_beli);
        $this->db->set('harga_jual', $harga_jual);
        $this->db->where('id_product', $id_product);
        $this->db->update('product');
    }
    
    function delete_product($id_product){
        $this->db->delete('product', array('id_product' => $id_product));
    }
    
    // =============================================
// HELPER: Build base query
    // =============================================
    private function _base_query($search = '')
    {
        $this->db->select('
            p.id_product,
            p.kode_unik,
            p.jenis_produk,
            p.status_produk,
            p.bobot,
            p.harga_jual,
            m.nama_mitra    as posisi,
            c.nama_customer as pembeli,
            ap.id_product   as alamat,
            sj.id_product   as surat_jalan
        ');
    
        $this->db->from('product p');
    
        $this->db->join('mitra_bisnis m',     'm.id_mitra = p.posisi_kandang',      'left');
        $this->db->join('item_product ip',    'ip.id_product = p.id_product',       'left');
        $this->db->join('customer c',         'c.id_customer = ip.id_customer',     'left');
        $this->db->join('alamat_produk ap',   'ap.id_product = p.id_product',       'left');
        $this->db->join('item_suratjalan sj', 'sj.id_product = p.id_product',       'left');
    
        $this->db->group_by('p.id_product');
    
        if ($search != '')
        {
            $this->db->group_start();
            $this->db->like('p.kode_unik',        $search);
            $this->db->or_like('p.jenis_produk',  $search);
            $this->db->or_like('m.nama_mitra',    $search);
            $this->db->or_like('c.nama_customer', $search);
            $this->db->group_end();
        }
    }
    
    public function get_product_dt($start, $length, $search, $orderCol, $orderDir)
    
    {
        // SQL_CALC_FOUND_ROWS = hitung total sekaligus dalam 1 query
        $this->db->select('
            SQL_CALC_FOUND_ROWS
            p.id_product,
            p.kode_unik,
            p.jenis_produk,
            p.status_produk,
            p.bobot,
            p.harga_jual,
            m.nama_mitra    as posisi,
            c.nama_customer as pembeli,
            ap.id_product   as alamat,
            sj.id_product   as surat_jalan
        ', FALSE); // FALSE = jangan escape SQL_CALC_FOUND_ROWS
    
        $this->db->from('product p');
        $this->db->join('mitra_bisnis m',    'm.id_mitra = p.posisi_kandang',  'left');
        $this->db->join('item_product ip',   'ip.id_product = p.id_product',   'left');
        $this->db->join('customer c',        'c.id_customer = ip.id_customer', 'left');
        $this->db->join('alamat_produk ap',  'ap.id_product = p.id_product',   'left');
        $this->db->join('item_suratjalan sj','sj.id_product = p.id_product',   'left');
    
        if ($search != '') {
            $this->db->group_start();
            $this->db->like('p.kode_unik',        $search);
            $this->db->or_like('p.jenis_produk',  $search);
            $this->db->or_like('m.nama_mitra',    $search);
            $this->db->or_like('c.nama_customer', $search);
            $this->db->group_end();
        }
    
        $this->db->group_by('p.id_product');
        $this->db->order_by($orderCol, $orderDir);
        $this->db->limit($length, $start);
    
        $result = $this->db->get()->result();
    
        // Ambil total filtered dari SQL_CALC_FOUND_ROWS
        $filtered = $this->db->query('SELECT FOUND_ROWS() as total')->row()->total;
    
        // Ambil total semua data tanpa filter
        $total = $this->db->query('SELECT COUNT(*) as total FROM product')->row()->total;
    
        return [
            'data'     => $result,
            'total'    => $total,
            'filtered' => $filtered
        ];
    }
    
}