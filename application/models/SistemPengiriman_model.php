<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SistemPengiriman_model extends CI_Model {
    
    public function get_user_by_username($username) {
        return $this->db->get_where('user', ['username' => $username])->row_array();
    }

    // --- GET DATA UNTUK FORM DROPDOWN ---
    public function get_all_customers() {
        $this->db->order_by('nama_customer', 'ASC'); return $this->db->get('customer')->result();
    }
    
    // ==========================================
    // DATATABLES SERVER SIDE: ALAMAT CUSTOMER
    // ==========================================
    var $column_order = array(null, 'customer.nama_customer', 'alamat.no_penerima', 'alamat.sertifikat', 'alamat.alamat_lengkap', 'wp.nama', 'wk.nama', 'wc.nama', 'wd.nama', 'alamat.kode_pos', 'alamat.tanggal_kirim', 'alamat.sesi_kirim', null); 
    var $column_search = array('customer.nama_customer', 'alamat.nama_penerima', 'alamat.no_penerima', 'customer.no_customer');
    var $order = array('alamat.id_alamat' => 'desc');

    private function _get_datatables_query() {
        // PERBAIKAN 1: $this->db->select() DIKELUARKAN DARI SINI
        $this->db->from('alamat');
        $this->db->join('customer', 'alamat.id_customer = customer.id_customer', 'left');
        $this->db->join('wilayah_provinsi wp', 'alamat.provinsi = wp.id', 'left');
        $this->db->join('wilayah_kabupaten wk', 'alamat.kota = wk.id', 'left');
        $this->db->join('wilayah_kecamatan wc', 'alamat.kecamatan = wc.id', 'left');
        $this->db->join('wilayah_desa wd', 'alamat.kelurahan = wd.id', 'left');

        $i = 0;
        if(isset($_POST['search']['value']) && !empty($_POST['search']['value'])) {
            foreach ($this->column_search as $item) {
                if($i===0) {
                    $this->db->group_start(); 
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if(count($this->column_search) - 1 == $i) $this->db->group_end(); 
                $i++;
            }
        }
        
        if(isset($_POST['order'])) {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if(isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }
    
    public function get_datatables_alamat() {
        // PERBAIKAN 2: $this->db->select() DIPINDAHKAN KE SINI (Hanya dipanggil saat mengambil data, BUKAN saat menghitung)
        $this->db->select('alamat.id_alamat, alamat.alamat_lengkap, alamat.nama_penerima, alamat.no_penerima, alamat.sertifikat, alamat.kode_pos, alamat.tanggal_kirim, alamat.sesi_kirim, customer.nama_customer, customer.no_customer, wp.nama as nama_provinsi, wk.nama as nama_kota, wc.nama as nama_kecamatan, wd.nama as nama_kelurahan');
        
        $this->_get_datatables_query();
        if(isset($_POST['length']) && $_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        return $this->db->get()->result();
    }

    public function count_filtered_alamat() {
        if(empty($_POST['search']['value'])) {
            return $this->count_all_alamat();
        }
        $this->_get_datatables_query();
        // PERBAIKAN 3: GANTI get()->num_rows() MENJADI count_all_results()
        // Ini akan dieksekusi di database server murni sebagai "SELECT COUNT(*)", sangat kilat dan tidak makan RAM PHP.
        return $this->db->count_all_results(); 
    }

    public function count_all_alamat() {
        $this->db->from('alamat');
        return $this->db->count_all_results();
    }
    
    // ==========================================
    // DATATABLES SERVER SIDE: ALAMAT KIRIM (PASANGAN)
    // ==========================================
    var $column_order_psg = array(null, null, 'product.kode_unik', 'mb.nama_mitra', 'product.bobot', 'customer.nama_customer', 'alamat.no_penerima', 'alamat.sertifikat', 'alamat.alamat_lengkap', 'wp.nama', 'wk.nama', 'wc.nama', 'wd.nama', 'alamat.kode_pos', 'alamat.tanggal_kirim', 'alamat.sesi_kirim', null); 
    // OPTIMASI: HANYA CARI KODE UNIK SAPI & NAMA CUSTOMER
    var $column_search_psg = array('product.kode_unik', 'customer.nama_customer', 'alamat.nama_penerima');
    var $order_psg = array('alamat_produk3.id_alamatproduk' => 'desc');

    private function _get_datatables_query_pasangan() {
        $this->db->from('alamat_produk3');
        
        $this->db->where("NOT EXISTS (SELECT 1 FROM item_suratjalan isj WHERE isj.id_product = alamat_produk3.id_product)", NULL, FALSE);
        
        $this->db->join('product', 'alamat_produk3.id_product = product.id_product', 'left');
        $this->db->join('mitra_bisnis mb', 'product.posisi_kandang = mb.id_mitra', 'left');
        $this->db->join('customer', 'alamat_produk3.id_customer = customer.id_customer', 'left');
        $this->db->join('alamat', 'alamat_produk3.id_alamat = alamat.id_alamat', 'left');
        $this->db->join('wilayah_provinsi wp', 'alamat.provinsi = wp.id', 'left');
        $this->db->join('wilayah_kabupaten wk', 'alamat.kota = wk.id', 'left');
        $this->db->join('wilayah_kecamatan wc', 'alamat.kecamatan = wc.id', 'left');
        $this->db->join('wilayah_desa wd', 'alamat.kelurahan = wd.id', 'left');

        // Eksekusi Filter Dropdown
        if($this->input->post('id_mitra')) { $this->db->where('product.posisi_kandang', $this->input->post('id_mitra')); }
        if($this->input->post('provinsi')) { $this->db->where('alamat.provinsi', $this->input->post('provinsi')); }
        if($this->input->post('kabupaten')) { $this->db->where('alamat.kota', $this->input->post('kabupaten')); }
        if($this->input->post('kecamatan')) { $this->db->where('alamat.kecamatan', $this->input->post('kecamatan')); }
        if($this->input->post('kelurahan')) { $this->db->where('alamat.kelurahan', $this->input->post('kelurahan')); }
        if($this->input->post('tanggal_kirim')) { $this->db->where('alamat.tanggal_kirim', $this->input->post('tanggal_kirim')); }
        if($this->input->post('sesi_kirim')) { $this->db->where('alamat.sesi_kirim', $this->input->post('sesi_kirim')); }

        $i = 0;
        if(isset($_POST['search']['value']) && !empty($_POST['search']['value'])) { 
            foreach ($this->column_search_psg as $item) {
                if($i===0) {
                    $this->db->group_start(); 
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if(count($this->column_search_psg) - 1 == $i) $this->db->group_end(); 
                $i++;
            }
        }
            
        if(isset($_POST['order'])) {
            $col_idx = $_POST['order']['0']['column'];
            if(isset($this->column_order_psg[$col_idx]) && $this->column_order_psg[$col_idx] != null) {
                $this->db->order_by($this->column_order_psg[$col_idx], $_POST['order']['0']['dir']);
            }
        } else if(isset($this->order_psg)) {
            $order = $this->order_psg;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }
    
    public function get_datatables_pasangan() {
        $this->db->select('alamat_produk3.id_alamatproduk, alamat_produk3.id_product, product.kode_unik, product.jenis_produk, product.bobot, customer.nama_customer, alamat.nama_penerima, alamat.no_penerima, alamat.alamat_lengkap, alamat.gmap, alamat.kode_pos, alamat.tanggal_kirim, alamat.sesi_kirim, wp.nama as nama_provinsi, wk.nama as nama_kota, wc.nama as nama_kecamatan, wd.nama as nama_kelurahan, mb.nama_mitra as nama_kandang');
        
        $this->_get_datatables_query_pasangan();
        if(isset($_POST['length']) && $_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        return $this->db->get()->result();
    }

    public function count_filtered_pasangan() {
        $has_filter = !empty($_POST['search']['value']) || !empty($_POST['id_mitra']) || !empty($_POST['provinsi']) || !empty($_POST['kabupaten']) || !empty($_POST['kecamatan']) || !empty($_POST['kelurahan']) || !empty($_POST['tanggal_kirim']) || !empty($_POST['sesi_kirim']);
        
        if(!$has_filter) {
            return $this->count_all_pasangan();
        }

        $this->_get_datatables_query_pasangan();
        return $this->db->count_all_results(); 
    }

    public function count_all_pasangan() {
        $this->db->from('alamat_produk3');
        $this->db->where("NOT EXISTS (SELECT 1 FROM item_suratjalan isj WHERE isj.id_product = alamat_produk3.id_product)", NULL, FALSE);
        return $this->db->count_all_results();
    }
    
    // ==========================================
    // DATATABLES SERVER SIDE: SURAT JALAN
    // ==========================================
    var $column_order_sj = array('surat_jalan.kode_suratjalan', 'surat_jalan.srtgl_kirim', 'surat_jalan.keterangansj', 'surat_jalan.statussj', null);
    var $column_search_sj = array('surat_jalan.kode_suratjalan'); // Hanya cari kode SJ agar kilat
    var $order_sj = array('surat_jalan.id_suratjalan' => 'desc');

    private function _get_datatables_query_sj() {
        $this->db->from('surat_jalan');
        
        // Cek filter mitra dari dropdown modal
        if($this->input->post('id_mitra')) {
            $this->db->where('surat_jalan.posisi_suratjalan', $this->input->post('id_mitra'));
        }

        $i = 0;
        if(isset($_POST['search']['value']) && !empty($_POST['search']['value'])) {
            foreach ($this->column_search_sj as $item) {
                if($i===0) { $this->db->group_start(); $this->db->like($item, $_POST['search']['value']); } 
                else { $this->db->or_like($item, $_POST['search']['value']); }
                if(count($this->column_search_sj) - 1 == $i) $this->db->group_end(); 
                $i++;
            }
        }
        
        if(isset($_POST['order'])) { $this->db->order_by($this->column_order_sj[$_POST['order']['0']['column']], $_POST['order']['0']['dir']); } 
        else if(isset($this->order_sj)) { $order = $this->order_sj; $this->db->order_by(key($order), $order[key($order)]); }
    }

    public function get_datatables_sj() {
        $this->_get_datatables_query_sj();
        if($_POST['length'] != -1) $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }
    public function count_filtered_sj() { $this->_get_datatables_query_sj(); return $this->db->count_all_results(); }
    public function count_all_sj() { $this->db->from('surat_jalan'); return $this->db->count_all_results(); }
    
    // ==========================================
    // SELECT2 AJAX: CARI CUSTOMER
    // ==========================================
    public function search_customers($keyword) {
        // Format query langsung disesuaikan dengan kebutuhan format JSON Select2 (id dan text)
        $this->db->select('id_customer as id, CONCAT(nama_customer, " (", no_customer, ")") as text');
        $this->db->from('customer');
        $this->db->like('nama_customer', $keyword);
        $this->db->or_like('no_customer', $keyword);
        $this->db->limit(30); // Batasi hasil maksimal 30 agar ringan
        return $this->db->get()->result_array();
    }
    
    // ==========================================
    // SELECT2 AJAX: CARI SURAT JALAN
    // ==========================================
    public function search_suratjalan($keyword) {
        $this->db->select('kode_suratjalan as id, CONCAT(kode_suratjalan, " (", IFNULL(keterangansj, "-"), ")") as text');
        $this->db->from('surat_jalan');
        $this->db->like('kode_suratjalan', $keyword);
        $this->db->limit(30); 
        return $this->db->get()->result_array();
    }
    
    // ==========================================
    // ENDPOINT DATATABLES: DATA PENGIRIMAN
    // ==========================================
    var $column_order_pg = array('pengiriman.kode_suratjalan', 'driver.nama_driver', 'surat_jalan.srtgl_kirim', null);
    
    var $column_search_pg = array('pengiriman.kode_suratjalan', 'driver.nama_driver', 'driver.plat_nomor', 'p.kode_unik'); 
    var $order_pg = array('pengiriman.id_pengiriman' => 'desc');

    private function _get_datatables_query_pengiriman() {
        $this->db->select('pengiriman.*, driver.nama_driver, driver.plat_nomor, surat_jalan.srtgl_kirim, surat_jalan.srsesi_kirim');
        $this->db->from('pengiriman');
        $this->db->join('driver', 'pengiriman.id_driver = driver.id_driver', 'left');
        $this->db->join('surat_jalan', 'pengiriman.kode_suratjalan = surat_jalan.kode_suratjalan', 'left');

        $this->db->join('item_suratjalan isj', 'surat_jalan.kode_suratjalan = isj.kode_suratjalan', 'left');
        $this->db->join('product p', 'isj.id_product = p.id_product', 'left');

        $i = 0;
        foreach ($this->column_search_pg as $item) {
            if(isset($_POST['search']['value']) && $_POST['search']['value'] != '') {
                if($i===0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if(count($this->column_search_pg) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        $this->db->group_by('pengiriman.id_pengiriman');

        if(isset($_POST['order'])) {
            $this->db->order_by($this->column_order_pg[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if(isset($this->order_pg)) {
            $order = $this->order_pg;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    public function get_datatables_pengiriman() {
        $this->_get_datatables_query_pengiriman();
        if($_POST['length'] != -1) $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    // --- OPTIMASI PENGHITUNG PENGIRIMAN ---
    public function count_filtered_pengiriman() {
        $this->_get_datatables_query_pengiriman();
        return $this->db->count_all_results(); // Jauh lebih cepat dari num_rows()
    }

    public function count_all_pengiriman() {
        $this->db->from('pengiriman');
        return $this->db->count_all_results();
    }

    
    public function get_provinsi() {
        $this->db->order_by('nama', 'ASC'); return $this->db->get('wilayah_provinsi')->result();
    }
    public function get_mitrabisnis() {
        return $this->db->get('mitra_bisnis')->result();
    }
    public function get_surat_jalan() {
        $this->db->order_by('id_suratjalan', 'DESC'); return $this->db->get('surat_jalan')->result();
    }
    public function get_drivers() {
        return $this->db->get('driver')->result();
    }
    public function get_hewan_siap_kirim() {
        $this->db->select('product.id_product, product.kode_unik, product.jenis_produk, customer.nama_customer');
        $this->db->from('alamat_produk3');
        $this->db->join('product', 'alamat_produk3.id_product = product.id_product');
        $this->db->join('customer', 'alamat_produk3.id_customer = customer.id_customer');
        $this->db->join('item_suratjalan', 'alamat_produk3.id_product = item_suratjalan.id_product', 'left');
        $this->db->where('item_suratjalan.id_product IS NULL'); 
        return $this->db->get()->result();
    }
    
    
    public function get_list_alamat() {
        $this->db->select('alamat.*, customer.nama_customer, customer.no_customer');
        $this->db->from('alamat');
        $this->db->join('customer', 'alamat.id_customer = customer.id_customer', 'left');
        $this->db->order_by('alamat.id_alamat', 'DESC');
        $results = $this->db->get()->result();
        
        // 1. Kumpulkan semua ID wilayah secara unik
        $prov_ids = []; $kota_ids = []; $kec_ids = []; $kel_ids = [];
        foreach($results as $r) {
            if($r->provinsi) $prov_ids[$r->provinsi] = $r->provinsi;
            if($r->kota) $kota_ids[$r->kota] = $r->kota;
            if($r->kecamatan) $kec_ids[$r->kecamatan] = $r->kecamatan;
            if($r->kelurahan) $kel_ids[$r->kelurahan] = $r->kelurahan;
        }
        
        // 2. Tarik data wilayah HANYA untuk ID yang dipakai (Query Sekaligus)
        $map_prov = []; $map_kota = []; $map_kec = []; $map_kel = [];
        if(!empty($prov_ids)) {
            foreach($this->db->where_in('id', $prov_ids)->get('wilayah_provinsi')->result() as $x) $map_prov[$x->id] = $x->nama;
        }
        if(!empty($kota_ids)) {
            foreach($this->db->where_in('id', $kota_ids)->get('wilayah_kabupaten')->result() as $x) $map_kota[$x->id] = $x->nama;
        }
        if(!empty($kec_ids)) {
            foreach($this->db->where_in('id', $kec_ids)->get('wilayah_kecamatan')->result() as $x) $map_kec[$x->id] = $x->nama;
        }
        if(!empty($kel_ids)) {
            foreach($this->db->where_in('id', $kel_ids)->get('wilayah_desa')->result() as $x) $map_kel[$x->id] = $x->nama;
        }
        
        // 3. Pasangkan kembali datanya di RAM (Kilat)
        foreach ($results as $row) {
            $row->nama_provinsi  = isset($map_prov[$row->provinsi]) ? $map_prov[$row->provinsi] : 'Belum Ada';
            $row->nama_kota      = isset($map_kota[$row->kota]) ? $map_kota[$row->kota] : 'Belum Ada';
            $row->nama_kecamatan = isset($map_kec[$row->kecamatan]) ? $map_kec[$row->kecamatan] : 'Belum Ada';
            $row->nama_kelurahan = isset($map_kel[$row->kelurahan]) ? $map_kel[$row->kelurahan] : 'Belum Ada';
        }
        return $results;
    }
    
    public function edit_alamat($id) {
        $this->db->select('*');
        $this->db->from('alamat');
        $this->db->where('id_alamat', $id);
        return $this->db->get();
    }

    public function update_alamat($id_alamat, $data) {
        $this->db->where('id_alamat', $id_alamat);
        return $this->db->update('alamat', $data);
    }
    
    public function delete_alamat($id_alamat) {
        $this->db->where('id_alamat', $id_alamat);
        return $this->db->delete('alamat');
    }
    
    public function delete_alamatkirim($id_alamatproduk) {
        $this->db->where('id_alamatproduk', $id_alamatproduk);
        return $this->db->delete('alamat_produk3');
    }
    
    public function get_list_alamat_kirim() {
        $this->db->select('alamat_produk3.id_alamatproduk, alamat_produk3.id_product, product.kode_unik, product.jenis_produk, product.bobot, mb.nama_mitra as nama_kandang, customer.nama_customer, alamat.*');
        $this->db->from('alamat_produk3');
        $this->db->join('product', 'alamat_produk3.id_product = product.id_product', 'left');
        $this->db->join('mitra_bisnis mb', 'product.posisi_kandang = mb.id_mitra', 'left'); 
        $this->db->join('customer', 'alamat_produk3.id_customer = customer.id_customer', 'left');
        $this->db->join('alamat', 'alamat_produk3.id_alamat = alamat.id_alamat', 'left');

        // --- TAMBAHKAN RULE INI ---
        // Filter: Hanya ambil produk yang BELUM ada di item_suratjalan
        $this->db->where("NOT EXISTS (SELECT 1 FROM item_suratjalan isj WHERE isj.id_product = alamat_produk3.id_product)", NULL, FALSE);
        // --------------------------

        $this->db->order_by('alamat_produk3.id_alamatproduk', 'DESC');
        $results = $this->db->get()->result();

        $prov_ids = []; $kota_ids = []; $kec_ids = []; $kel_ids = [];
        foreach($results as $r) {
            if(isset($r->provinsi) && $r->provinsi) $prov_ids[$r->provinsi] = $r->provinsi;
            if(isset($r->kota) && $r->kota) $kota_ids[$r->kota] = $r->kota;
            if(isset($r->kecamatan) && $r->kecamatan) $kec_ids[$r->kecamatan] = $r->kecamatan;
            if(isset($r->kelurahan) && $r->kelurahan) $kel_ids[$r->kelurahan] = $r->kelurahan;
        }

        $map_prov = []; $map_kota = []; $map_kec = []; $map_kel = [];
        if(!empty($prov_ids)) {
            foreach($this->db->where_in('id', $prov_ids)->get('wilayah_provinsi')->result() as $x) $map_prov[$x->id] = $x->nama;
        }
        if(!empty($kota_ids)) {
            foreach($this->db->where_in('id', $kota_ids)->get('wilayah_kabupaten')->result() as $x) $map_kota[$x->id] = $x->nama;
        }
        if(!empty($kec_ids)) {
            foreach($this->db->where_in('id', $kec_ids)->get('wilayah_kecamatan')->result() as $x) $map_kec[$x->id] = $x->nama;
        }
        if(!empty($kel_ids)) {
            foreach($this->db->where_in('id', $kel_ids)->get('wilayah_desa')->result() as $x) $map_kel[$x->id] = $x->nama;
        }

        foreach ($results as $row) {
            $row->nama_provinsi  = isset($row->provinsi, $map_prov[$row->provinsi]) ? $map_prov[$row->provinsi] : 'Belum Ada';
            $row->nama_kota      = isset($row->kota, $map_kota[$row->kota]) ? $map_kota[$row->kota] : 'Belum Ada';
            $row->nama_kecamatan = isset($row->kecamatan, $map_kec[$row->kecamatan]) ? $map_kec[$row->kecamatan] : 'Belum Ada';
            $row->nama_kelurahan = isset($row->kelurahan, $map_kel[$row->kelurahan]) ? $map_kel[$row->kelurahan] : 'Belum Ada';
            if(!isset($row->gmap)) { $row->gmap = '-'; }
        }
        return $results;
    }

    public function get_list_alamat_kirim_filtered($filters = array()) {
        $this->db->select('alamat_produk3.id_alamatproduk, alamat_produk3.id_product, product.kode_unik, product.jenis_produk, customer.nama_customer, alamat.*, wp.nama as nama_provinsi, wk.nama as nama_kota, wc.nama as nama_kecamatan, wd.nama as nama_kelurahan');
        $this->db->from('alamat_produk3');
        $this->db->join('product', 'alamat_produk3.id_product = product.id_product', 'left');
        $this->db->join('customer', 'alamat_produk3.id_customer = customer.id_customer', 'left');
        $this->db->join('alamat', 'alamat_produk3.id_alamat = alamat.id_alamat', 'left');
        $this->db->join('wilayah_provinsi wp', 'alamat.provinsi = wp.id', 'left');
        $this->db->join('wilayah_kabupaten wk', 'alamat.kota = wk.id', 'left');
        $this->db->join('wilayah_kecamatan wc', 'alamat.kecamatan = wc.id', 'left');
        $this->db->join('wilayah_desa wd', 'alamat.kelurahan = wd.id', 'left');

        // Eksekusi Filter
        if (!empty($filters['provinsi'])) { $this->db->where('alamat.provinsi', $filters['provinsi']); }
        if (!empty($filters['kabupaten'])) { $this->db->where('alamat.kota', $filters['kabupaten']); }
        if (!empty($filters['kecamatan'])) { $this->db->where('alamat.kecamatan', $filters['kecamatan']); }
        if (!empty($filters['kelurahan'])) { $this->db->where('alamat.kelurahan', $filters['kelurahan']); }
        if (!empty($filters['tanggal_kirim'])) { $this->db->where('alamat.tanggal_kirim', $filters['tanggal_kirim']); }
        if (!empty($filters['sesi_kirim'])) { $this->db->where('alamat.sesi_kirim', $filters['sesi_kirim']); }

        $this->db->order_by('alamat_produk3.id_alamatproduk', 'DESC');
        return $this->db->get()->result();
    }
    
    // ==========================================
    // FILTER WILAYAH MENYESUAIKAN ALAMAT KIRIM & KANDANG
    // ==========================================
    public function get_provinsi_used($mitra_id = null) {
        $this->db->select('a.provinsi as id');
        $this->db->from('alamat_produk3 ap');
        $this->db->join('alamat a', 'ap.id_alamat = a.id_alamat');
        $this->db->join('product p', 'ap.id_product = p.id_product'); 
        $this->db->where("NOT EXISTS (SELECT 1 FROM item_suratjalan isj WHERE isj.id_product = ap.id_product)", NULL, FALSE);
        $this->db->where('a.provinsi IS NOT NULL');
        if(!empty($mitra_id)) { $this->db->where('p.posisi_kandang', $mitra_id); }
        $this->db->group_by('a.provinsi');
        
        $ids_array = $this->db->get()->result_array();
        if(empty($ids_array)) return [];
        $ids = array_column($ids_array, 'id');
        
        return $this->db->select('id, nama')->where_in('id', $ids)->order_by('nama', 'ASC')->get('wilayah_provinsi')->result();
    }

    public function get_kabupaten_used($prov_id = null, $mitra_id = null) {
        $this->db->select('DISTINCT(a.kota) as id, wk.nama');
        $this->db->from('alamat_produk3 ap');
        $this->db->join('alamat a', 'ap.id_alamat = a.id_alamat');
        $this->db->join('product p', 'ap.id_product = p.id_product');
        $this->db->join('wilayah_kabupaten wk', 'a.kota = wk.id');
        
        $this->db->where("NOT EXISTS (SELECT 1 FROM item_suratjalan isj WHERE isj.id_product = ap.id_product)", NULL, FALSE);
        
        if(!empty($prov_id)) { $this->db->where('a.provinsi', $prov_id); }
        if(!empty($mitra_id)) { $this->db->where('p.posisi_kandang', $mitra_id); }
        
        return $this->db->order_by('wk.nama', 'ASC')->get()->result();
    }

    public function get_kecamatan_used($kab_id = null, $mitra_id = null) {
        $this->db->select('a.kecamatan as id');
        $this->db->from('alamat_produk3 ap');
        $this->db->join('alamat a', 'ap.id_alamat = a.id_alamat');
        $this->db->join('product p', 'ap.id_product = p.id_product'); 
        $this->db->where("NOT EXISTS (SELECT 1 FROM item_suratjalan isj WHERE isj.id_product = ap.id_product)", NULL, FALSE);
        $this->db->where('a.kecamatan IS NOT NULL');
        if(!empty($kab_id)) { $this->db->where('a.kota', $kab_id); }
        if(!empty($mitra_id)) { $this->db->where('p.posisi_kandang', $mitra_id); }
        $this->db->group_by('a.kecamatan');
        
        $ids_array = $this->db->get()->result_array();
        if(empty($ids_array)) return [];
        $ids = array_column($ids_array, 'id');
        
        return $this->db->select('id, nama')->where_in('id', $ids)->order_by('nama', 'ASC')->get('wilayah_kecamatan')->result();
    }

    public function get_kelurahan_used($kec_id = null, $mitra_id = null) {
        $this->db->select('a.kelurahan as id');
        $this->db->from('alamat_produk3 ap');
        $this->db->join('alamat a', 'ap.id_alamat = a.id_alamat');
        $this->db->join('product p', 'ap.id_product = p.id_product'); 
        $this->db->where("NOT EXISTS (SELECT 1 FROM item_suratjalan isj WHERE isj.id_product = ap.id_product)", NULL, FALSE);
        $this->db->where('a.kelurahan IS NOT NULL');
        if(!empty($kec_id)) { $this->db->where('a.kecamatan', $kec_id); }
        if(!empty($mitra_id)) { $this->db->where('p.posisi_kandang', $mitra_id); }
        $this->db->group_by('a.kelurahan');
        
        $ids_array = $this->db->get()->result_array();
        if(empty($ids_array)) return [];
        $ids = array_column($ids_array, 'id');
        
        return $this->db->select('id, nama')->where_in('id', $ids)->order_by('nama', 'ASC')->get('wilayah_desa')->result();
    }
    
    public function get_list_pengiriman() {
        $this->db->select('pengiriman.*, 
                           driver.nama_driver, 
                           driver.plat_nomor, 
                           surat_jalan.srtgl_kirim, 
                           surat_jalan.srsesi_kirim, 
                           surat_jalan.statussj, 
                           mitra_bisnis.nama_mitra,
                           MIN(isj.waktu_berangkat) as waktu_berangkat, 
                           MAX(isj.waktu_sampai) as waktu_sampai');
        
        $this->db->from('pengiriman');
        $this->db->join('driver', 'pengiriman.id_driver = driver.id_driver', 'left');
        $this->db->join('surat_jalan', 'pengiriman.kode_suratjalan = surat_jalan.kode_suratjalan', 'left');
        $this->db->join('mitra_bisnis', 'surat_jalan.posisi_suratjalan = mitra_bisnis.id_mitra', 'left');
        
        // JOIN ke item_suratjalan untuk mengambil waktu
        $this->db->join('item_suratjalan isj', 'surat_jalan.kode_suratjalan = isj.kode_suratjalan', 'left');
        
        $this->db->group_by('pengiriman.id_pengiriman'); // Wajib group_by karena ada fungsi MIN/MAX
        $this->db->order_by('pengiriman.id_pengiriman', 'DESC');
        
        return $this->db->get()->result();
    }

    public function insert_alamat($data) { 
        $this->db->insert('alamat', $data); 
        return $this->db->insert_id(); 
    }
    public function insert_alamatkirim($data) { return $this->db->insert('alamat_produk3', $data); }
    public function insert_suratjalan($data) { return $this->db->insert('surat_jalan', $data); }
    public function insert_pengiriman($data) { $this->db->insert('pengiriman', $data); return $this->db->insert_id(); }
    public function insert_item_suratjalan($data) { return $this->db->insert('item_suratjalan', $data); }

    public function get_detail_sj($kode) { return $this->db->get_where('surat_jalan', ['kode_suratjalan' => $kode])->row(); }
    public function get_detail_pengiriman($kode) {
        $this->db->select('*'); $this->db->from('pengiriman');
        $this->db->join('driver', 'pengiriman.id_driver = driver.id_driver');
        $this->db->where('kode_suratjalan', $kode);
        return $this->db->get()->row();
    }
    public function get_sapi_sj($kode) {
        // PERBAIKAN: Menambahkan customer.no_customer ke dalam list select
        $this->db->select('item_suratjalan.*, product.kode_unik, product.jenis_produk, alamat_produk3.id_customer, alamat.alamat_lengkap, alamat.kelurahan, alamat.kecamatan, alamat.kota, alamat.provinsi, alamat.nama_penerima, alamat.no_penerima, customer.nama_customer, customer.no_customer');
        $this->db->from('item_suratjalan');
        $this->db->join('product', 'item_suratjalan.id_product = product.id_product');
        $this->db->join('alamat_produk3', 'product.id_product = alamat_produk3.id_product', 'left');
        $this->db->join('alamat', 'alamat_produk3.id_alamat = alamat.id_alamat', 'left');
        $this->db->join('customer', 'alamat_produk3.id_customer = customer.id_customer', 'left');
        $this->db->where('item_suratjalan.kode_suratjalan', $kode);
        return $this->db->get()->result();
    }
    public function update_item_sj($id_product, $data) {
        $this->db->where('id_product', $id_product); return $this->db->update('item_suratjalan', $data);
    }
    public function update_status_surat_jalan($kode_suratjalan, $data) {
        $this->db->where('kode_suratjalan', $kode_suratjalan); return $this->db->update('surat_jalan', $data);
    }
    public function update_status_item_suratjalan($kode_suratjalan, $data) {
        $this->db->where('kode_suratjalan', $kode_suratjalan); return $this->db->update('item_suratjalan', $data);
    }
    
    // ==========================================
    // FITUR UPDATE & DELETE SURAT JALAN
    // ==========================================
    public function delete_suratjalan($kode) {
        $this->db->where('kode_suratjalan', $kode);
        $this->db->delete('item_suratjalan');
        
        $this->db->where('kode_suratjalan', $kode);
        $this->db->delete('pengiriman');
        
        $this->db->where('kode_suratjalan', $kode);
        return $this->db->delete('surat_jalan');
    }

    public function get_sj_with_items($kode) {
        $sj = $this->db->get_where('surat_jalan', ['kode_suratjalan' => $kode])->row();
        if($sj) {
            $items = $this->db->select('id_product')->get_where('item_suratjalan', ['kode_suratjalan' => $kode])->result_array();
            $sj->items = array_column($items, 'id_product');
        }
        return $sj;
    }
    
    public function get_hewan_for_edit_sj($kode_sj) 
    {
        // 1. Cari dulu daftar ID Customer yang ada di dalam SJ ini
        $this->db->select('DISTINCT(ap.id_customer)');
        $this->db->from('item_suratjalan isj');
        $this->db->join('alamat_produk3 ap', 'isj.id_product = ap.id_product');
        $this->db->where('isj.kode_suratjalan', $kode_sj);
        $customer_ids_query = $this->db->get_compiled_select();
    
        // 2. Query Utama: Ambil semua produk dari Customer-customer tersebut
        $this->db->select('p.id_product, p.kode_unik, p.jenis_produk, c.nama_customer');
        $this->db->from('product p');
        $this->db->join('alamat_produk3 ap', 'p.id_product = ap.id_product');
        $this->db->join('customer c', 'ap.id_customer = c.id_customer');
        $this->db->join('item_suratjalan isj', 'p.id_product = isj.id_product', 'left');
        
        // Filter: Hanya produk milik customer yang sudah ada di SJ ini
        $this->db->where("ap.id_customer IN ($customer_ids_query)", NULL, FALSE);
        
        // Filter Ketersediaan: 
        // Tampilkan yang belum punya SJ (isj.id_product IS NULL) 
        // ATAU yang memang sedang berada di SJ ini (agar tidak hilang saat mau dipertahankan)
        $this->db->group_start();
            $this->db->where('isj.id_product', NULL);
            $this->db->or_where('isj.kode_suratjalan', $kode_sj);
        $this->db->group_end();
    
        return $this->db->get()->result();
    }
    
    // ==========================================
    // OPTIMASI DATA PENGIRIMAN FULL (CLIENT-SIDE)
    // ==========================================
    public function get_list_pengiriman_full() {
        $pengiriman = $this->get_list_pengiriman(); 
        
        // Tarik semua sapi yang punya SJ sekaligus
        $sapi_list = $this->db->select('isj.kode_suratjalan, p.kode_unik, c.nama_customer')
                              ->from('item_suratjalan isj')
                              ->join('product p', 'isj.id_product = p.id_product', 'left')
                              ->join('alamat_produk3 ap', 'p.id_product = ap.id_product', 'left')
                              ->join('customer c', 'ap.id_customer = c.id_customer', 'left')
                              ->get()->result();
        
        // Kelompokkan data sapi berdasarkan Kode SJ
        $map_sapi = [];
        foreach($sapi_list as $s) {
            if(!isset($map_sapi[$s->kode_suratjalan])) {
                $map_sapi[$s->kode_suratjalan] = ['hewan' => '', 'customer' => ''];
            }
            $nama_cust = !empty($s->nama_customer) ? $s->nama_customer : '-';
            $map_sapi[$s->kode_suratjalan]['hewan'] .= '<span class="badge bg-light border text-primary mb-1 d-block text-start">'.$s->kode_unik.'</span>';
            $map_sapi[$s->kode_suratjalan]['customer'] .= '<span class="badge bg-light border text-dark mb-1 d-block text-start"><i class="fas fa-user me-1 text-muted"></i>'.$nama_cust.'</span>';
        }

        // Pasangkan ke data pengiriman
        foreach($pengiriman as $pg) {
            $pg->list_hewan = isset($map_sapi[$pg->kode_suratjalan]) ? $map_sapi[$pg->kode_suratjalan]['hewan'] : '<span class="text-muted small"><i>Kosong</i></span>';
            $pg->list_customer = isset($map_sapi[$pg->kode_suratjalan]) ? $map_sapi[$pg->kode_suratjalan]['customer'] : '<span class="text-muted small"><i>Kosong</i></span>';
        }
        
        return $pengiriman;
    }
}