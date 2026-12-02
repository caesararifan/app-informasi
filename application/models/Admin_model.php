<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_model extends CI_Model{

    // Product
    
    function get_product(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->order_by("kode_unik", "asc");
        $query = $this->db->get();
            
        return $query;

    }

    function get_dataproduct(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $query = $this->db->get();
            
        return $query;

    }

    function get_dataproductbogor(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('posisi_kandang', 1);
        $this->db->where('status_produk', 2);
        $query = $this->db->get();
            
        return $query;

    }

    function provinsi232(){

        $this->db->select('*');
        $this->db->from('alamat_produk');
        $this->db->group_by('provinsi');
      
        $query = $this->db->get();
            
        return $query;

    }
    
    //PENCARIAN EKONOMIS 
   public function searchProducts($searchTerm) {
    $this->db->group_start();
    $this->db->like('jenis_produk', $searchTerm);
    $this->db->or_like('kode_unik', $searchTerm);
    $this->db->or_like('bobot', $searchTerm);
    $this->db->or_like('harga_jual', $searchTerm);
    $this->db->group_end();
    $this->db->where('status_produk', 2);
    return $this->db->get('product');
}

    
 
     //PENCARIAN PREMIUM
    public function search_product_premium($keyword, $limit, $start) {
    $this->db->group_start();
    $this->db->like('jenis_produk', $keyword);
    $this->db->or_like('kode_unik', $keyword);
    $this->db->or_like('bobot', $keyword);
    $this->db->group_end();

    $this->db->where('status_produk', 2);
    $this->db->limit($limit, $start);

    return $this->db->get('product'); // Ganti 'product' jika tabelnya beda
}

public function count_search_product_premium($keyword) {
    $this->db->group_start();
    $this->db->like('jenis_produk', $keyword);
    $this->db->or_like('kode_unik', $keyword);
    $this->db->or_like('bobot', $keyword);
    $this->db->group_end();

    $this->db->where('status_produk', 2);
    return $this->db->count_all_results('product'); // Ganti 'product' jika perlu
}

    
    //PENCARIAN MEDIUM
   public function search_product_medium($keyword, $limit, $start) {
    $this->db->group_start();
    $this->db->like('jenis_produk', $keyword);
    $this->db->or_like('kode_unik', $keyword);
    $this->db->or_like('bobot', $keyword);
    $this->db->group_end();

    $this->db->where('status_produk', 2);
    $this->db->limit($limit, $start);
    
    return $this->db->get('product'); // Ganti 'product' jika nama tabel berbeda
}


public function count_search_product_medium($keyword) {
    $this->db->group_start();
    $this->db->like('jenis_produk', $keyword);
    $this->db->or_like('kode_unik', $keyword);
    $this->db->or_like('bobot', $keyword);
    $this->db->group_end();

    $this->db->where('status_produk', 2);
    return $this->db->count_all_results('product'); // Ganti 'product' jika perlu
}

    //Update function search di mitra bisnis
    public function count_search_product_mitra($id_mitra, $keyword) {
        $this->db->where('posisi_kandang', $id_mitra);
        $this->db->where('status_produk', 2);
        $this->db->group_start();
        $this->db->like('jenis_produk', $keyword);
        $this->db->or_like('kode_unik', $keyword);
        $this->db->or_like('bobot', $keyword);
        $this->db->group_end();
        return $this->db->get('product')->num_rows(); 
    }
    
    public function search_product_mitra($id_mitra, $keyword, $limit, $start) {
        $this->db->where('posisi_kandang', $id_mitra);
        $this->db->where('status_produk', 2);
        $this->db->group_start();
        $this->db->like('jenis_produk', $keyword);
        $this->db->or_like('kode_unik', $keyword);
        $this->db->or_like('bobot', $keyword);
        $this->db->group_end();
        
        $this->db->order_by('id_product', 'DESC');
        return $this->db->get('product', $limit, $start);
    }

	 // Fungsi untuk mengambil semua data sop_panduan
    public function get_all_sop_panduan() {
    $this->db->select('id, title, description, category, link');
    $query = $this->db->get('sop_panduan');
    return $query->result();
}


    // Fungsi untuk menambahkan data sop_panduan baru
    public function create_sop_panduan($data) {
        return $this->db->insert('sop_panduan', $data);
    }

    // Fungsi untuk mengambil satu data sop_panduan berdasarkan ID
    public function get_sop_panduan_by_id($id) {
        return $this->db->get_where('sop_panduan', ['id' => $id])->row_array();
    }

    // Fungsi untuk memperbarui data sop_panduan berdasarkan ID
    public function update_sop_panduan($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('sop_panduan', $data);
    }

    // Fungsi untuk menghapus data sop_panduan berdasarkan ID
    public function delete_sop_panduan($id) {
        $this->db->where('id', $id);
        return $this->db->delete('sop_panduan');
    }
    
    public function delete_customer($id) {
        return $this->db->delete('customer', array('id_customer' => $id));
    }

    function kota232(){

        $this->db->select('*');
        $this->db->from('alamat_produk');
        $this->db->group_by('kota');
      
        $query = $this->db->get();
            
        return $query;

    }

    function kecamatan232(){

        $this->db->select('*');
        $this->db->from('alamat_produk');
        $this->db->group_by('kecamatan');
      
        $query = $this->db->get();
            
        return $query;

    }

    function kelurahan232(){

        $this->db->select('*');
        $this->db->from('alamat_produk');
        $this->db->group_by('kelurahan');
      
        $query = $this->db->get();
            
        return $query;

    }

    function tanggal_kirim232(){

        $this->db->select('*');
        $this->db->from('alamat_produk');
        $this->db->group_by('tanggal_kirim');
      
        $query = $this->db->get();
            
        return $query;

    }

    function sesikirim232(){

        $this->db->select('*');
        $this->db->from('alamat_produk');
        $this->db->group_by('sesi_kirim');
      
        $query = $this->db->get();
            
        return $query;

    }

    function get_dataproduct2(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->order_by("bobot", "ASC");
        $query = $this->db->get();
            
        return $query;

    }

   public function search($keyword = null, $kategori = null, $mitra = null) {
		$this->db->select('*');
		$this->db->from('product');
		$this->db->where('status_produk', 2);
	
		if ($keyword) {
			$this->db->group_start();
			$this->db->like('jenis_produk', $keyword);
			$this->db->or_like('kode_unik', $keyword);
			$this->db->or_like('bobot', $keyword);
			$this->db->or_like('harga_jual', $keyword);
			$this->db->group_end();
		}
	
		if ($kategori) {
			$this->db->where('kategori', $kategori);
		}
	
		if ($mitra) {
			$this->db->where('posisi_kandang', $mitra);
		}
	
		$query = $this->db->get();
		return $query->result_array();
	}


    // public function filter($provinsi, $kabupaten, $kecamatan, $kelurahan, $tanggalkirim, $sesikirim, $posisikandang) {

    //     if (!empty($kelurahan) && !empty($tanggalkirim) && !empty($sesikirim) && !empty($posisikandang)) {

    //         $this->db->select('*');
    //         $this->db->from('product');
    //         $this->db->join('alamat_produk','product.id_product = alamat_produk.id_product');
    //         $this->db->where('kelurahan', $kelurahan);
    //         $this->db->where('tanggal_kirim', $tanggalkirim);
    //         $this->db->where('sesi_kirim', $sesikirim);
    //         $this->db->where('posisi_kandang', $posisikandang);
            
    //     } else {

    //         if (!empty($kelurahan) && !empty($tanggalkirim) && !empty($sesikirim)) {

    //             $this->db->select('*');
    //             $this->db->from('product');
    //             $this->db->join('alamat_produk','product.id_product = alamat_produk.id_product');
    //             $this->db->where('kelurahan', $kelurahan);
    //             $this->db->where('tanggal_kirim', $tanggalkirim);
    //             $this->db->where('sesi_kirim', $sesikirim);
                
    //         } else if(!empty($kelurahan) && !empty($tanggalkirim) && !empty($posisikandang)) {

    //             $this->db->select('*');
    //             $this->db->from('product');
    //             $this->db->join('alamat_produk','product.id_product = alamat_produk.id_product');
    //             $this->db->where('kelurahan', $kelurahan);
    //             $this->db->where('tanggal_kirim', $tanggalkirim);
    //             $this->db->where('posisi_kandang', $posisikandang);

    //         } else if(!empty($kelurahan) && !empty($sesikirim) && !empty($posisikandang)) {

    //             $this->db->select('*');
    //             $this->db->from('product');
    //             $this->db->join('alamat_produk','product.id_product = alamat_produk.id_product');
    //             $this->db->where('kelurahan', $kelurahan);
    //             $this->db->where('sesi_kirim', $sesikirim);
    //             $this->db->where('posisi_kandang', $posisikandang);

    //         } else if(!empty($tanggalkirim) && !empty($sesikirim) && !empty($posisikandang)) {

    //             $this->db->select('*');
    //             $this->db->from('product');
    //             $this->db->join('alamat_produk','product.id_product = alamat_produk.id_product');
    //             $this->db->where('tanggal_kirim', $tanggalkirim);
    //             $this->db->where('sesi_kirim', $sesikirim);
    //             $this->db->where('posisi_kandang', $posisikandang);

    //         } else {

    //             if (!empty($kelurahan) && !empty($tanggalkirim)) {
            
    //                 $this->db->select('*');
    //                 $this->db->from('product');
    //                 $this->db->join('alamat_produk','product.id_product = alamat_produk.id_product');
    //                 $this->db->where('kelurahan', $kelurahan);
    //                 $this->db->where('tanggal_kirim', $tanggalkirim);
                    
    //             } else if (!empty($kelurahan) && !empty($sesikirim)) {
    
    //                 $this->db->select('*');
    //                 $this->db->from('product');
    //                 $this->db->join('alamat_produk','product.id_product = alamat_produk.id_product');
    //                 $this->db->where('kelurahan', $kelurahan);
    //                 $this->db->where('sesi_kirim', $sesikirim);

    //             } else if (!empty($kelurahan) && !empty($posisikandang)) {
    
    //                 $this->db->select('*');
    //                 $this->db->from('product');
    //                 $this->db->join('alamat_produk','product.id_product = alamat_produk.id_product');
    //                 $this->db->where('kelurahan', $kelurahan);
    //                 $this->db->where('posisi_kandang', $posisikandang);
    
    //             } else if (!empty($tanggalkirim) && !empty($sesikirim)) {
    
    //                 $this->db->select('*');
    //                 $this->db->from('product');
    //                 $this->db->join('alamat_produk','product.id_product = alamat_produk.id_product');
    //                 $this->db->where('tanggal_kirim', $tanggalkirim);
    //                 $this->db->where('sesi_kirim', $sesikirim);  
        
    //             } else if (!empty($tanggalkirim) && !empty($posisikandang)) {
    
    //                 $this->db->select('*');
    //                 $this->db->from('product');
    //                 $this->db->join('alamat_produk','product.id_product = alamat_produk.id_product');
    //                 $this->db->where('tanggal_kirim', $tanggalkirim);
    //                 $this->db->where('posisi_kandang', $posisikandang);
                   
    //             } else if (!empty($sesikirim) && !empty($posisikandang)) {
    
    //                 $this->db->select('*');
    //                 $this->db->from('product');
    //                 $this->db->join('alamat_produk','product.id_product = alamat_produk.id_product');
    //                 $this->db->where('sesi_kirim', $sesikirim);
    //                 $this->db->where('posisi_kandang', $posisikandang);
                   
    //             } else {
    
    //                 if (!empty($kelurahan)) {
    
    //                     $this->db->select('*');
    //                     $this->db->from('product');
    //                     $this->db->join('alamat_produk','product.id_product = alamat_produk.id_product');
    //                     $this->db->where('kelurahan', $kelurahan);
                       
    
    //                 } else if (!empty($tanggalkirim)) {
    
    //                     $this->db->select('*');
    //                     $this->db->from('product');
    //                     $this->db->join('alamat_produk','product.id_product = alamat_produk.id_product');
    //                     $this->db->where('tanggal_kirim', $tanggalkirim);
                       
            
    //                 } else if (!empty($sesikirim)) {
    
    //                     $this->db->select('*');
    //                     $this->db->from('product');
    //                     $this->db->join('alamat_produk','product.id_product = alamat_produk.id_product');
    //                     $this->db->where('sesi_kirim', $sesikirim);
                       
                    
    //                 } else if (!empty($posisikandang)) {
    
    //                     $this->db->select('*');
    //                     $this->db->from('product');
    //                     $this->db->join('alamat_produk','product.id_product = alamat_produk.id_product');
    //                     $this->db->where('posisi_kandang', $posisikandang);
                       
                    
    //                 } else {
    //                     $this->db->select('*');
    //                     $this->db->from('product');
    //                     $this->db->join('alamat_produk','product.id_product = alamat_produk.id_product');   
    //                 }
                
    //             }



    //         }
            
            
    //     }

    //     $query = $this->db->get();
    //     return $query->result_array();

    
    // }

  public function filter($provinsi, $kabupaten, $kecamatan, $kelurahan, $tanggalkirim, $sesikirim, $posisikandang) {
        $this->db->select('alamat_produk3.*, alamat.*, customer.*, product.*');
        $this->db->from('alamat_produk3');
        $this->db->join('alamat', 'alamat_produk3.id_alamat = alamat.id_alamat');
        $this->db->join('customer', 'alamat_produk3.id_customer = customer.id_customer');
        $this->db->join('product', 'alamat_produk3.id_product = product.id_product');
        $this->db->join('item_suratjalan', 'alamat_produk3.id_product = item_suratjalan.id_product', 'left'); // Relasi asumsinya pakai id_product
        $this->db->where('item_suratjalan.id_product IS NULL'); // Belum ada surat jalan
    
        // Filter tambahan
        if (!empty($kelurahan)) {
            $this->db->where('kelurahan', $kelurahan);
        }
        if (!empty($tanggalkirim)) {
            $this->db->where('tanggal_kirim', $tanggalkirim);
        }
        if (!empty($sesikirim)) {
            $this->db->where('sesi_kirim', $sesikirim);
        }
        if (!empty($posisikandang)) {
            $this->db->where('posisi_kandang', $posisikandang);
        }
    
        $query = $this->db->get();
        return $query->result_array();
    }


    function get_dataproduct22($limit, $start){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        
        $this->db->limit($limit, $start);
        $query = $this->db->get();
            
        return $query;

    }

    function get_dataproductmitra($limit, $start, $id){

        $mitra_bisnis = $this->db->get_where('mitra_bisnis', ['id_mitra' => $id])->row_array();
        $kode_mitra = $mitra_bisnis['kode_mitra'];

        

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('posisi_kandang', $id);
        $this->db->limit($limit, $start);

        $query = $this->db->get();
            
        return $query;

    }

    function jmlprdkmitra($id){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('posisi_kandang', $id);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
        
    }

    function jmlprdk(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
        
    }

    function get_dataproductekonomis($limit, $start){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 3);
        $this->db->order_by("bobot", "ASC");
        $this->db->limit($limit, $start);
        $query = $this->db->get();
            
        return $query;

    }

    function jmlprdkek(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 3);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
        
    }

    function get_dataproductmedium($limit, $start){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 2);
        $this->db->order_by("bobot", "ASC");
        $this->db->limit($limit, $start);
        $query = $this->db->get();
            
        return $query;

    }

    function jmlprdkmd(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 2);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
        
    }

    function get_dataproductpremium($limit, $start){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 1);
        $this->db->order_by("bobot", "ASC");
        $this->db->limit($limit, $start);
        $query = $this->db->get();
            
        return $query;

    }
    
    

    function jmlprdkpr(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 1);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
        
    }
    
    function jmlprdksbs(){
    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('status_produk', 2);
    $this->db->where('kategori', 5);  // Assuming 5 is the category ID for Sapi Bali
    $query = $this->db->get();
        
    if($query->num_rows()>0) {
        return $query->num_rows();
    } else {
        return 0;
    }
}
    
    
    

    function get_dataproductkambingdomba($limit, $start){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 4);
        $this->db->order_by("bobot", "ASC");
        $this->db->limit($limit, $start);
        $query = $this->db->get();
            
        return $query;

    }
    
    
    
     function get_dataproductsapibali($limit, $start){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 5);
        $this->db->order_by("bobot", "ASC");
        $this->db->limit($limit, $start);
        $query = $this->db->get();
            
        return $query;

    }

    function jmlprdkkd(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('kategori', 4);
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
        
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

    function editproduct($id = NULL) {

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('id_product', $id);
        $query = $this->db->get();
          
        return $query;
    }
    
     function editinvestasi($id = NULL) {

        $this->db->select('*');
        $this->db->from('investasi');
        $this->db->where('id_investasi', $id);
        $query = $this->db->get();
          
        return $query;
    }
    
    function edititeminvestasi($id = NULL, $id_investasi = NULL) {

        $this->db->select('*');
        $this->db->from('item_investasi');
        $this->db->where('id_product', $id);
        $this->db->where('id_investasi', $id_investasi);
        $query = $this->db->get();
        
        return $query;
    }


    function detailproduct($id = NULL) {

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('id_product', $id);
        $query = $this->db->get();
        
        return $query;
    }

    function bobotproduct($id = NULL) {

        $this->db->select('*');
        $this->db->from('timbangan');
        $this->db->join('product','timbangan.id_product = product.id_product');
        $this->db->where('product.id_product', $id);
        $query = $this->db->get();
        
        return $query;
    }

    function hapusproduct($where){

        $this->db->where($where);
        $this->db->delete('product');
 
     }
     function hapusalamat($where){

        $this->db->where($where);
        $this->db->delete('alamat');
 
     }

     function hapusdatasapikirim($where){

        $this->db->where($where);
        $this->db->delete('alamat_produk3');
 
     }

     function hapussritem($where){

        $this->db->where($where);
        $this->db->delete('item_suratjalan');
 
     }
     
      function hapusiteminvestasi($where){

        $this->db->where($where);
        $this->db->delete('item_investasi');

      }

    // Timbangan

    function get_timbangan(){

        $this->db->select('*');
        $this->db->from('timbangan');
        $this->db->join('product','timbangan.id_product = product.id_product');
        
        $query = $this->db->get();
        
        return $query;
    }

    function insert_timbangan($id_product, $bulan, $bobot_timbangan){

        $data = array(

            'id_product' => $id_product,
            'bulan' => $bulan,
            'bobot_timbangan' => $bobot_timbangan

        );

        $this->db->insert('timbangan', $data);
    }

    function hapustimbangan($where){

       $this->db->where($where);
       $this->db->delete('timbangan');

    }

    function hapusinvestasi($where){

        $this->db->where($where);
        $this->db->delete('investasi');
 
     }

     function hapussuratjalan($where){

        $this->db->where($where);
        $this->db->delete('surat_jalan');
 
     }

     function hapusitemsuratjalan($where){

        $this->db->where($where);
        $this->db->delete('item_suratjalan');
 
     }

     function hapuspemesanan($where){
        $this->db->where($where);
        $this->db->delete('pemesanan');
    }
    
    function hapusitempemesanan($where){
        $this->db->where($where);
        $this->db->delete('item_product');
    }
    
    function hapuspemesanan_lengkap($invoice){
        $this->db->trans_start();
    
        $this->db->where('invoice', $invoice);
        $this->db->delete('item_product');
    
        $this->db->where('invoice', $invoice);
        $this->db->delete('pemesanan');
    
        $this->db->trans_complete();
    
        return $this->db->trans_status(); // TRUE kalau sukses, FALSE kalau gagal/rollback
    }


    function edittimbangan($id = NULL) {

        $this->db->select('*');
        $this->db->from('timbangan');
        $this->db->join('product','timbangan.id_product = product.id_product');
        $this->db->where('timbangan.id_timbangan', $id);
        $query = $this->db->get();
          
        return $query;
      }

    // Mitra Bisnis
    
    function get_mitrabisnis(){

        $query = $this->db->get('mitra_bisnis');
        return $query;
    }

    // mitra

    function mitrabisnis(){

        $this->db->select('*');
        $this->db->from('mitra_bisnis');

        $query = $this->db->get();
            
        return $query;

    }

    function get_mitra(){

        $query = $this->db->get('customer');
        return $query;
    }
    
    public function get_mitra_belum_lunas()
{
    $sql = "
        SELECT
    c.id_customer,
    c.nama_customer,
    COALESCE(t.total_tagihan,0) AS total_tagihan,
    COALESCE(p.total_pembayaran,0) AS total_pembayaran,
    COALESCE(t.total_tagihan,0) - COALESCE(p.total_pembayaran,0) AS sisa_tagihan
FROM customer c

LEFT JOIN (
    SELECT
        ip.id_customer,
        SUM(pr.harga_jual) AS total_tagihan
    FROM item_product ip
    JOIN product pr ON pr.id_product = ip.id_product
    GROUP BY ip.id_customer
) t ON t.id_customer = c.id_customer

LEFT JOIN (
    SELECT
        id_customer,
        SUM(jumlah) AS total_pembayaran
    FROM pembayaran
    GROUP BY id_customer
) p ON p.id_customer = c.id_customer

WHERE COALESCE(t.total_tagihan,0) > COALESCE(p.total_pembayaran,0)

ORDER BY sisa_tagihan DESC;
    ";

    return $this->db->query($sql)->result();
}
    
//       public function get_mitra_belum_lunas()
// {
//     $sql = "
//         SELECT 
//             c.id_customer,
//             c.nama_customer,
//             COALESCE(tagihan.total_tagihan, 0) AS total_tagihan,
//             COALESCE(pembayaran.total_pembayaran, 0) AS total_pembayaran,
//             (COALESCE(tagihan.total_tagihan, 0) - COALESCE(pembayaran.total_pembayaran, 0)) AS sisa_tagihan
//         FROM customer c
//         LEFT JOIN (
//             SELECT 
//                 p.id_customer,
//                 SUM(item_total.total_per_invoice) AS total_tagihan
//             FROM pemesanan p
//             JOIN (
//                 SELECT 
//                     ip.invoice,
//                     SUM(pr.harga_jual) AS total_per_invoice
//                 FROM item_product ip
//                 JOIN product pr ON pr.id_product = ip.id_product
//                 GROUP BY ip.invoice
//             ) AS item_total ON item_total.invoice = p.invoice
//             GROUP BY p.id_customer
//         ) AS tagihan ON tagihan.id_customer = c.id_customer
//         LEFT JOIN (
//             SELECT 
//                 id_customer,
//                 SUM(jumlah) AS total_pembayaran
//             FROM pembayaran
//             GROUP BY id_customer
//         ) AS pembayaran ON pembayaran.id_customer = c.id_customer
//         WHERE COALESCE(tagihan.total_tagihan, 0) > COALESCE(pembayaran.total_pembayaran, 0)
//     ";

//     return $this->db->query($sql)->result();

// }


    public function password_mitra() {

        $sql = "SELECT password
                FROM customer";
        
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $row = $query->num_rows();
            $n = $row + 1;
            $no = sprintf("%'.03d", $n);
        } else {
            $no = "001";
        }
        
        $password = "PW".date('ymd').$no;
        return $password;
    }

    public function kode_mitra() {

        $sql = "SELECT MAX(MID(kode_mitra,3,3)) AS kode_mitra
                FROM customer
                WHERE MID(kode_mitra,6,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $row = $query->row();
            $n = ((int)$row->kode_mitra) + 1;
            $no = sprintf("%'.03d", $n);
        } else {
            $no = "001";
        }
        
        $kode_mitra = "MR".$no.date('ymd');
        return $kode_mitra;

    }

    
    function insert_mitra($nama_customer,$kode_mitra, $no_customer,$alamat,$password){
        
        $data = array(

            'nama_customer' => $nama_customer,
            'kode_mitra' => $kode_mitra,
            'no_customer' => $no_customer,
            'alamat' => $alamat,
            'password' => $password
            
        );

        $this->db->insert('customer', $data);

    }


    // Pembayaran

    function get_pembayaran(){

        $this->db->select('*');
        $this->db->from('pembayaran');
        $this->db->join('customer','customer.id_customer = pembayaran.id_customer');
        $this->db->where('pembayaran.status', 1);
        $query = $this->db->get();
            
        return $query;
            
    }

    function hapuspembayaran($where){

        $this->db->where($where);
        $this->db->delete('pembayaran');
 
    }

    function editpembayaran($id = NULL) {

        $this->db->select('*');
        $this->db->from('pembayaran');
        $this->db->join('customer','customer.id_customer = pembayaran.id_customer');
        $this->db->where('pembayaran.id_pembayaran', $id);
        $query = $this->db->get();
          
        return $query;
    }

    function get_reqpembayaran(){

        $this->db->select('*');
        $this->db->from('pembayaran');
        $this->db->join('customer','customer.id_customer = pembayaran.id_customer');
        $this->db->where('pembayaran.status', 2);
        $query = $this->db->get();
            
        return $query;
            
    }

    function detail_pembayaran($id = NULL) {

      $this->db->select('*');
        $this->db->from('pembayaran');
        $this->db->join('customer','customer.id_customer = pembayaran.id_customer');
        $this->db->where('pembayaran.id_pembayaran', $id);
        $query = $this->db->get();
        
        return $query;
    }

    function ttltb($id = NULL) {

        $sql = "SELECT customer.id_customer
        FROM pembayaran
        INNER JOIN customer ON customer.id_customer=pembayaran.id_customer 
        WHERE pembayaran.id_pembayaran = $id";

        $query = $this->db->query($sql);
        $row = $query->row();
        $n = ((int)$row->id_customer);

        $this->db->select_sum('harga_jual');
        $this->db->from('item_product');
        $this->db->join('product','item_product.id_product = product.id_product');
        $this->db->where('item_product.id_customer', $n);
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->harga_jual;

        } else {

            return 0;
        }
    }

    function jumlah_bayar($id = NULL) {

        $sql = "SELECT customer.id_customer
        FROM pembayaran
        INNER JOIN customer ON customer.id_customer=pembayaran.id_customer 
        WHERE pembayaran.id_pembayaran = $id";
       
        $query = $this->db->query($sql);
        $row = $query->row();
        $n = ((int)$row->id_customer);

        $this->db->select_sum('jumlah');
        $this->db->from('pembayaran');
        $this->db->join('customer','customer.id_customer = pembayaran.id_customer');
        $this->db->where('pembayaran.id_customer', $n);
        $this->db->where('pembayaran.status', 1);
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->jumlah;

        } else  {

            return 0;
            
        }
    }

    // public function pembayaran_no() {

    //     date_default_timezone_set('Asia/Jakarta');
    //     $sql = "SELECT MAX(MID(no_pembayaran,10,4)) AS no_pembayaran
    //             FROM pembayaran
    //             WHERE MID(no_pembayaran,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
    //     $query = $this->db->query($sql);

    //     if ($query->num_rows() > 0) {
    //         $row = $query->row();
    //         $n = ((int)$row->no_pembayaran) + 1;
    //         $no = sprintf("%'.04d", $n);
    //     } else {
    //         $no = "0001";
    //     }
        
    //     $no_pembayaran = "BYR".date('ymd').$no;
    //     return $no_pembayaran;
    // }

    public function getDataCs($search) {

         $this->db->select('*');
         $this->db->from('customer');
         $this->db->like('nama_customer', $search);
         $this->db->or_like('kode_mitra', $search);
         return $this->db->get()->result_array();
    }

    public function getDataSp($search) {

        $this->db->select('*'); 
        $this->db->from('suplier');
        $this->db->like('nama_suplier', $search);
        $this->db->or_like('kode_suplier', $search);
        return $this->db->get()->result_array();
   }

    function status($id = NULL) {

        $data = array(
            'status' => $status,
        );

        $this->db->where($id);
		$this->db->update('pembayaran',$data);
        $this->db->select('*');
          $this->db->from('pembayaran');
          $this->db->join('customer','customer.id_customer = pembayaran.id_customer');
          $this->db->where('pembayaran.id_pembayaran', $id);
          $query = $this->db->get();
          
          return $query;
      }

    //   Investasi

    function get_investasi(){

        $this->db->select('*');
        $this->db->from('investasi');
        $this->db->join('customer','customer.id_customer = investasi.id_customer');
        $this->db->where('investasi.status', 1);
        $query = $this->db->get();
            
        return $query;
    }

    // public function investasi_no() {

    //     $sql = "SELECT MAX(MID(kode_investasi,10,4)) AS kode_investasi
    //             FROM investasi
    //             WHERE MID(kode_investasi,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
    //     $query = $this->db->query($sql);

    //     if ($query->num_rows() > 0) {
    //         $row = $query->row();
    //         $n = ((int)$row->kode_investasi) + 1;
    //         $no = sprintf("%'.04d", $n);
    //     } else {
    //         $no = "0001";
    //     }
        
    //     $kode_investasi = "NVS".date('ymd').$no;
    //     return $kode_investasi;
    // }

    function get_reqinvestasi(){

        $this->db->select('*');
        $this->db->from('investasi');
        $this->db->join('customer','customer.id_customer = investasi.id_customer');
        $this->db->where('investasi.status', 2);
        $query = $this->db->get();
            
        return $query;
            
    }

    function detail_investasi($id = NULL) {

        $this->db->select('*');
          $this->db->from('investasi');
          $this->db->join('customer','customer.id_customer = investasi.id_customer');
          $this->db->where('investasi.id_investasi', $id);
          $query = $this->db->get();
          
          return $query;
      }

      function produkinves($id = NULL) {

        $this->db->select('*');
        $this->db->from('item_investasi');
        $this->db->join('product','item_investasi.id_product = product.id_product');
        $this->db->where('item_investasi.id_investasi', $id);
        $query = $this->db->get();
        
        return $query;
    }

    // Asuransi

    function get_asuransi(){

        $this->db->select('*');
        $this->db->from('asuransi');
        $this->db->join('customer','customer.id_customer = asuransi.id_customer');
        $query = $this->db->get();
        
        return $query;
        
    }

    function get_insiden(){

        $this->db->select('*');
        $this->db->from('insiden');
        $this->db->join('product','product.id_product = insiden.id_product');
        $query = $this->db->get();
        
        return $query;
        
    }

    function ttlasuransi() {

        $this->db->select_sum('jumlah_asuransi');
        $this->db->from('asuransi');
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->jumlah_asuransi;

        } else {

            return 0;
        }
    }

    function ttlinsiden() {

        $this->db->select_sum('biaya_insiden');
        $this->db->from('insiden');
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->biaya_insiden;

        } else {

            return 0;
        }
    }


    // DOkumen
    function get_dokumen(){

        $this->db->select('*');
        $this->db->from('dokumen');
        $this->db->join('customer','customer.id_customer = dokumen.id_customer');
        $query = $this->db->get();
            
        return $query;
    }

    function detail_dokumen($id = NULL) {

        $this->db->select('*');
        $this->db->from('dokumen');
        $this->db->join('customer','customer.id_customer = dokumen.id_customer');
        $this->db->where('dokumen.id_dokumen', $id);
        $query = $this->db->get();
        return $query;

      }

      function get_pemasukaninves(){
        
       
        $this->db->select('*');
        $this->db->from('pemasukan_inves');
        $this->db->join('investasi','investasi.id_investasi = pemasukan_inves.id_investasi');
        $query = $this->db->get();
            
        return $query;
    }

    // QR Code
    var $tbl_qr = 'qr_product';
    
    function fetch_datas()
    {
        $query = $this->db->get($this->tbl_qr);
        return $query->result_array();
    }

    function fetch_datas2() {

        $this->db->select('*');
        $this->db->from('qr_product');
        $this->db->join('product','qr_product.id_product = product.id_product');
        $query = $this->db->get();
        
        return $query->result_array();
    }

    function insert_qrdata($qr)
    {
        $this->db->insert($this->tbl_qr, $qr);
        return ($this->db->affected_rows());
    }

    // Reseller

    function get_reseller(){

        $query = $this->db->get('reseller');
        return $query;

    }

    function get_reqreseller(){

        $this->db->select('*');
        $this->db->from('reseller');
        $this->db->where('status_akun', 1);
        $query = $this->db->get();
            
        return $query;
            
    }

    function get_menu(){
        $query = $this->db->get('mitrabisnis_menu');
        return $query;
    }

    // Recording

function get_recording(){

    $this->db->select('*');
    $this->db->from('recording');
    $this->db->join('product','product.id_product = recording.id_product');
    
   
    $query = $this->db->get();
    
    return $query;
    
}

function get_recordinglprn(){

    $this->db->select('*');
    $this->db->from('recording');
    $this->db->join('product','product.id_product = recording.id_product');
    $this->db->where('recording.kategorihs', 1);
    $this->db->or_where('recording.kategorihs', 2);
    $this->db->or_where('recording.kategorihs', 3);
    $this->db->or_where('recording.kategorihs', 4);
    $this->db->or_where('recording.kategorihs', 7);
    $this->db->order_by("id_recording", "DESC");

    $query = $this->db->get();
    
    return $query;
    
}

function detailrecording($kode = NULL) {


    $this->db->select('*');
    $this->db->from('recording');
    $this->db->join('product','product.id_product = recording.id_product');
    $this->db->where('recording.kode_recording', $kode);
    $query = $this->db->get();
    
    return $query;
}

function get_penanganan($kode = NULL){

    $this->db->select('*');
    $this->db->from('penanganan');
    $this->db->where('kode_recording', $kode);
    $this->db->order_by("id_penanganan", "ASC");   

    $query = $this->db->get();
    
    return $query;
    
}

function get_sehat($kode = NULL){

    $this->db->select('*');
    $this->db->from('item_sehat');
    $this->db->where('kode_recording', $kode);

    $query = $this->db->get();
    
    return $query;
    
}

    function get_submenu(){

        $this->db->select('*');
        $this->db->from('mitrabisnis_sub_menu');
        $this->db->join('mitrabisnis_menu','mitrabisnis_menu.id = mitrabisnis_sub_menu.menu_id');
        
        $query = $this->db->get();
        
        return $query;
        
    }

    function get_akses(){
        $query = $this->db->get('mitrabisnis_role');
        return $query;
    }

    function get_skeuangan(){

        $this->db->select('*');
        $this->db->from('pembayaran_suplier');
        $this->db->join('suplier','suplier.id_suplier = pembayaran_suplier.id_suplier');
    
        $query = $this->db->get();
            
        return $query;
            
    }
    
    function get_sapiSuplier(){
    
        $this->db->select('*');
        $this->db->from('sapi_suplier');
        $this->db->join('suplier','suplier.id_suplier = sapi_suplier.id_suplier');
        $this->db->where('sapi_suplier.kategori_ssuplier', 2);
        
        $query = $this->db->get();
            
        return $query;
            
    }
    
    function get_sapiMenunggu(){
    
        $this->db->select('*');
        $this->db->from('sapi_suplier');
        $this->db->join('suplier','suplier.id_suplier = sapi_suplier.id_suplier');
        $this->db->where('sapi_suplier.kategori_ssuplier', 1);
    
    
        $query = $this->db->get();
            
        return $query;
            
    }
    
    function get_kebutuhan(){
    
        $this->db->select('*');
        $this->db->from('kebutuhan');
    
        $query = $this->db->get();
            
        return $query;
            
    }
    
    function get_suplier(){
    
        $this->db->select('*');
        $this->db->from('suplier');
    
        $query = $this->db->get();
            
        return $query;
            
    }
        

    function get_jmlstok(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where_not_in('posisi_kandang', 3);
        $this->db->where_not_in('jenis_produk', 'Sapi Bali');
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
 }

 function get_jmlstokk(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('posisi_kandang', 3);
        $this->db->where('jenis_produk', 'Kambing');
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }
 }

 function get_jmlstokd(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('status_produk', 2);
    $this->db->where('posisi_kandang', 3);
    $this->db->where('jenis_produk', 'Domba');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }
}

 function get_jmlstokbogor(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $this->db->where('posisi_kandang', 1);
        $this->db->where_not_in('jenis_produk', 'Sapi Bali');
        $query = $this->db->get();
            
        if($query->num_rows()>0) {

            return $query->num_rows();

        } else {

            return 0;

        }

}

function get_jmlstokdepok(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('status_produk', 2);
    $this->db->where('posisi_kandang', 2);
    $this->db->where_not_in('jenis_produk', 'Sapi Bali');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

function get_jmlstokbalibogor(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('status_produk', 2);
    $this->db->where('posisi_kandang', 1);
    $this->db->where('jenis_produk', 'Sapi Bali');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

function get_jmlstokbali(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('status_produk', 2);
    $this->db->where('jenis_produk', 'Sapi Bali');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

function get_jmlsoldbali(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('status_produk', 1);
    $this->db->where('jenis_produk', 'Sapi Bali');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

function get_jmlsoldk(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('status_produk', 1);
    $this->db->where('jenis_produk', 'Kambing');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

function get_jmlsoldd(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('status_produk', 1);
    $this->db->where('jenis_produk', 'Domba');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

function get_jmlstokbalidepok(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('status_produk', 2);
    $this->db->where('posisi_kandang', 2);
    $this->db->where('jenis_produk', 'Sapi Bali');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

function get_jmlsoldbalibogor(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('status_produk', 1);
    $this->db->where('posisi_kandang', 1);
    $this->db->where('jenis_produk', 'Sapi Bali');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

function get_jmlsoldbalidepok(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('status_produk', 1);
    $this->db->where('posisi_kandang', 2);
    $this->db->where('jenis_produk', 'Sapi Bali');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

function get_jmlsoldbogor(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('status_produk', 1);
    $this->db->where('posisi_kandang', 1);
    $this->db->where_not_in('jenis_produk', 'Sapi Bali');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

function get_jmlsolddepok(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('status_produk', 1);
    $this->db->where('posisi_kandang', 2);
    $this->db->where_not_in('jenis_produk', 'Sapi Bali');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

function get_ttlstokbogor(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('posisi_kandang', 1);
    $this->db->where_not_in('jenis_produk', 'Sapi Bali');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

function get_ttlstokk(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('posisi_kandang', 3);
    $this->db->where('jenis_produk', 'Kambing');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

function get_ttlstokd(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('posisi_kandang', 3);
    $this->db->where('jenis_produk', 'Domba');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

function get_ttlstok(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where_not_in('posisi_kandang', 3);
    $this->db->where_not_in('jenis_produk', 'Sapi Bali');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

function get_ttlstokdepok(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('posisi_kandang', 2);
    $this->db->where_not_in('jenis_produk', 'Sapi Bali');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

function get_ttlstokbalibogor(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('posisi_kandang', 1);
    $this->db->where('jenis_produk', 'Sapi Bali');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

function get_ttlstokbali(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('jenis_produk', 'Sapi Bali');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

function get_ttlstokbalidepok(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('posisi_kandang', 2);
    $this->db->where('jenis_produk', 'Sapi Bali');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}


 

 function get_jmlsold(){

    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('status_produk', 1);
    $this->db->where_not_in('posisi_kandang', 3);
    $this->db->where_not_in('jenis_produk', 'Sapi Bali');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

function get_jmlmitra(){

    $this->db->select('*');
    $this->db->from('customer');
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

function get_jmlreseller(){

    $this->db->select('*');
    $this->db->from('reseller');
    $this->db->where('status_akun', 2);
    $query = $this->db->get();
        
    if($query->num_rows()>0) {

        return $query->num_rows();

    } else {

        return 0;

    }

}

    
    function get_tagihan(){
    
        $this->db->select('*');
        $this->db->from('tagihan');
        $this->db->join('suplier','suplier.id_suplier = tagihan.id_suplier');
       
        $query = $this->db->get();
            
        return $query;
            
    }
    
    function get_reqTagihan(){
    
        $this->db->select('*');
        $this->db->from('tagihan');
        $this->db->join('suplier','suplier.id_suplier = tagihan.id_suplier');
        $this->db->where('tagihan.status_tagihan', 1);
        $query = $this->db->get();
            
        return $query;
            
    }

    function sktrecording(){

        $this->db->select('*');
        $this->db->from('recording');
        $this->db->where('recording.kategorihs', 1);
        $this->db->or_where('recording.kategorihs', 2);
        $this->db->or_where('recording.kategorihs', 3);
        $this->db->or_where('recording.kategorihs', 4);
       
        $query = $this->db->get();
            
        if($query->num_rows()>0) {
    
            return $query->num_rows();
    
        } else {
    
            return 0;
    
        }
    }

    function get_datasapikirim(){

        $this->db->select('*');
        $this->db->from('product');
        $this->db->join('alamat_produk','product.id_product = alamat_produk.id_product');
        $this->db->order_by("kode_unik", "asc");
        $query = $this->db->get();
            
        return $query;

    }

    function get_suratjalan(){

        $this->db->select('*');
        $this->db->from('surat_jalan');
        $query = $this->db->get();
            
        return $query;

    }
    
     function psuratjalan($id = NULL){

        $this->db->select('*');
        $this->db->from('surat_jalan');
        $this->db->where('posisi_suratjalan', $id);
        $query = $this->db->get();
        
            
        return $query;

    }

    function get_suratjalanbogor(){

        $this->db->select('*');
        $this->db->from('surat_jalan');
        $this->db->where('posisi_suratjalan', 1);
        $query = $this->db->get();
            
        return $query;

    }

    function get_suratjalandepok(){

        $this->db->select('*');
        $this->db->from('surat_jalan');
        $this->db->where('posisi_suratjalan', 2);
        $query = $this->db->get();
            
        return $query;

    }

    function get_suratjalankambingdomba(){

        $this->db->select('*');
        $this->db->from('surat_jalan');
        $this->db->where('posisi_suratjalan', 3);
        $query = $this->db->get();
            
        return $query;

    }

    function detailsuratjalan($kode = NULL) {

        $this->db->select('*');
        $this->db->from('surat_jalan');
        $this->db->where('kode_suratjalan', $kode);
        $query = $this->db->get();
        
        return $query;
    }

    function sapisj($kode){

        $this->db->select('*');
        $this->db->from('item_suratjalan');
        $this->db->join('product','item_suratjalan.id_product = product.id_product');
        $this->db->where('kode_suratjalan', $kode);
        $query = $this->db->get();
            
        return $query;

    }

   function get_pengiriman() {
		$this->db->select('pengiriman.*, driver.nama_driver,driver.kode_driver, surat_jalan.*');
		$this->db->from('pengiriman');
		$this->db->join('driver', 'pengiriman.id_driver = driver.id_driver', 'left');
		$this->db->join('surat_jalan', 'pengiriman.kode_suratjalan = surat_jalan.kode_suratjalan', 'left');
		$query = $this->db->get();
		
		return $query;
	}
    
    function get_drivers() {
		$this->db->select('*');
		$this->db->from('driver');
		$query = $this->db->get();
		
		return $query;
	}

    function detailpengiriman($kode = NULL) {

        $this->db->select('*');
        $this->db->from('pengiriman');
        $this->db->join('driver','pengiriman.id_driver = driver.id_driver');
        $this->db->where('kode_suratjalan', $kode);
        $query = $this->db->get();
        
        return $query;
    }

    function get_driver(){

        $this->db->select('*');
        $this->db->from('driver');
        $query = $this->db->get();
            
        return $query;

    }

    function ttlseluruhuangmasuk() {

        $this->db->select_sum('harga_jual');
        $this->db->from('product');
        $this->db->where('status_produk', 1);
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->harga_jual;

        } else {

            return 0;
        }
    }

    function ttlseluruhuangmasukblmsold() {

        $this->db->select_sum('harga_jual');
        $this->db->from('product');
        $this->db->where('status_produk', 2);
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->harga_jual;

        } else {

            return 0;
        }
    }

    function ttlseluruhhargabeli() {

        $this->db->select_sum('harga_beli');
        $this->db->from('product');
        $this->db->where('status_produk', 1);
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->harga_beli;

        } else {

            return 0;
        }
    }

    function ttlseluruhhargajual() {

        $this->db->select_sum('harga_jual');
        $this->db->from('product');
        $this->db->where('status_produk', 1);
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->harga_jual;

        } else {

            return 0;
        }
    }

    function ttlsudahdibayar() {

        $this->db->select_sum('jumlah');
        $this->db->from('pembayaran');
       
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->jumlah;

        } else {

            return 0;
        }
    }

    function jmlkomisi() {

        $this->db->select('*');
        $this->db->from('pemesanan');
        $this->db->join('reseller','reseller.id_reseller = pemesanan.id_reseller');
        $this->db->join('item_product','item_product.invoice = pemesanan.invoice');
        $this->db->join('product','product.id_product = item_product.id_product');
        
        $query = $this->db->get();
            
        return $query;
    }

    function proyeksi2() {

        $this->db->select('*');
        $this->db->from('item_investasi');  
        $this->db->join('investasi','investasi.id_investasi = item_investasi.id_investasi');
        $this->db->join('product','item_investasi.id_product = product.id_product');
        $query = $this->db->get();
            
        return $query;
    }

    function ttlinvsbeli() {

        $this->db->select_sum('harga_inves');
        $this->db->from('item_investasi');
        $this->db->join('investasi','investasi.id_investasi = item_investasi.id_investasi');
       
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->row()->harga_inves;

        } else {

            return 0;
        }
    }

    function ttlinvsjual() {

        $this->db->select_sum('harga_jualinves');
        $this->db->from('item_investasi');
        $this->db->join('investasi','investasi.id_investasi = item_investasi.id_investasi');
       
        $query = $this->db->get();
        
        if($query->num_rows()>0) {

            return $query->row()->harga_jualinves;

        } else {

            return 0;
        }
    }

    function ttlinvestasi() {

        $this->db->select_sum('jumlah_investasi');
        $this->db->from('investasi');
        
        $query = $this->db->get();

        if($query->num_rows()>0) {

            return $query->row()->jumlah_investasi;

        } else {

            return 0;
        }
    }
    
    // Alamat
    
     function get_alamat(){

        $this->db->select('*');
        $this->db->from('alamat');
        $query = $this->db->get();
            
        return $query;

    }

    function edit_alamat($id = NULL){

        $this->db->select('*');
        $this->db->from('alamat');
        $this->db->where('id_alamat', $id);
        $query = $this->db->get();
            
        return $query;

    }
    
    
     // Get all customer data
    public function get_all_customers() {
        $this->db->order_by('nama_customer', 'ASC');
        return $this->db->get('customer')->result();
    }
    
    // Get customer by id
    public function get_customer_by_id($id) {
        return $this->db->get_where('customer', array('id_customer' => $id))->row();
    }
    
    // Update customer
    public function update_customer($id, $data) {
        $this->db->where('id_customer', $id);
        return $this->db->update('customer', $data);
    }
    
    // Check if email exists (for validation, excluding current customer)
    public function check_email_exists($email, $exclude_id = null) {
        $this->db->where('email_customer', $email);
        if ($exclude_id) {
            $this->db->where('id_customer !=', $exclude_id);
        }
        return $this->db->get('customer')->num_rows() > 0;
    }
    
    // Check if phone exists (for validation, excluding current customer)
    public function check_phone_exists($phone, $exclude_id = null) {
        $this->db->where('no_customer', $phone);
        if ($exclude_id) {
            $this->db->where('id_customer !=', $exclude_id);
        }
        return $this->db->get('customer')->num_rows() > 0;
    }
    
    public function get_all_referrers() {
        // Select data upline (r1) dan hitung jumlah downline (r2)
        $this->db->select('r1.*, COUNT(r2.id_reseller) as total_downline');
        $this->db->from('reseller r1');
        // Join ke tabel reseller lagi untuk mencocokkan reference_reseller dengan id upline
        $this->db->join('reseller r2', 'r1.id_reseller = r2.reference_reseller', 'inner');
        $this->db->group_by('r1.id_reseller');
        $this->db->order_by('total_downline', 'DESC'); // Urutkan dari yang downline-nya paling banyak
        
        return $this->db->get()->result();
    }
    
    public function delete_referrer($id_reseller) {
        // AMAN: Set downline agar tidak lagi menginduk ke ID yang mau dihapus
        $this->db->update('reseller', ['reference_reseller' => NULL], ['reference_reseller' => $id_reseller]);
        
        // Hapus data referrer-nya
        $this->db->where('id_reseller', $id_reseller);
        $this->db->delete('reseller');
    }
    // Mengambil data lengkap 1 Agen berdasarkan ID
    public function get_agen_by_id($id_reseller) {
        $this->db->where('id_reseller', $id_reseller);
        return $this->db->get('reseller')->row(); 
    }

    // Mengambil daftar Reseller yang direkrut oleh Agen ini
    public function get_downline_by_agen($id_agen) {
        $this->db->where('reference_reseller', $id_agen);
        $this->db->order_by('tgl_gabung', 'DESC');
        return $this->db->get('reseller')->result();
    }
    
    // Mengambil 1 data driver berdasarkan ID
    public function get_driver_by_id($id) {
        return $this->db->get_where('driver', ['id_driver' => $id])->row_array();
    }

    // Mengupdate data driver
    public function update_driver($id, $data) {
        $this->db->where('id_driver', $id);
        return $this->db->update('driver', $data);
    }

    // Menghapus data driver
    public function delete_driver($id) {
        $this->db->where('id_driver', $id);
        return $this->db->delete('driver');
    }
}