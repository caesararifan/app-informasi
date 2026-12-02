<?php
defined('BASEPATH') or exit('No direct script access allowed');
// Form.php
class Form extends CI_Controller {

    public function index() {
        $this->load->model('Form_model');
        $data['customers'] = $this->Form_model->getCustomers();
        $this->load->view('view_form', $data);
    }

    public function getAlamat() {
        $id = $this->input->post('id_customer');
        $this->load->model('Form_model');
        $alamat = $this->Form_model->getAlamatByCustomer($id);

        echo '<option value="">Pilih Alamat</option>';
        foreach($alamat as $a) {
            echo '<option value="'.$a->id_alamat.'">'.$a->alamat_lengkap.'</option>';
        }
    }

    public function getProduk() {
        $id = $this->input->post('id_customer');
        $this->load->model('Form_model');
        $produk = $this->Form_model->getProdukByCustomer($id);

        echo '<option value="">Pilih Produk</option>';
        foreach($produk as $p) {
            $hasil2 = $this->db->get_where('product', ['id_product' => $p->id_product])->row_array();
            echo '<option value="'.$p->id_product.'">'.$hasil2['kode_unik'].'</option>';
        }
    }
}


?>