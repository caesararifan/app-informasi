<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product extends CI_Controller 
{
    
    function __construct(){
        parent::__construct();
        
        if ($this->session->userdata('username') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        } 

        $this->load->model('Product_model','product_model');
    }

    function index(){

        $data['user'] = $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array();
        
        $data['title'] = 'Produk';
        $this->load->view('templates/admin_header', $data);
		$this->load->view('admin/product_view');
		$this->load->view('templates/admin_footer');
        
    }

    // Function get product sebelumnya
    // function get_product(){

    //     $data = $this->product_model->get_product()->result();
    //     echo json_encode($data);

    // }
    
    function get_product()
    {
    
        $list = $this->product_model->get_product();
        
        $data=[];
        
        foreach($list as $row){
        
        $status = ($row->status_produk==1) ? "Sold":"Ready";
        
        $posisi = $row->posisi ? $row->posisi : "Belum";
        
        $pembeli = $row->pembeli ? $row->pembeli : "";
        
        $alamat = $row->alamat ?
        "<span class='bg-primary text-light p-1'>Sudah Isi</span>" :
        "<span class='bg-secondary text-light p-1'>Belum Isi</span>";
        
        $surat = $row->surat_jalan ?
        "<span class='bg-success text-light p-1'>Sudah Ada</span>" :
        "<span class='bg-danger text-light p-1'>Belum Ada</span>";
        
        $data[]=[
        
        "kode_unik"=>$row->kode_unik,
        "jenis_produk"=>$row->jenis_produk,
        "status_produk"=>$status,
        "bobot"=>$row->bobot." Kg",
        "posisi"=>$posisi,
        "harga_jual"=>"Rp ".number_format($row->harga_jual,0,",","."),
        "pembeli"=>$pembeli,
        "alamat"=>$alamat,
        "surat_jalan"=>$surat,
        
        "action"=>'
        <a href="'.site_url('admin/product_detail/'.$row->id_product).'" class="btn btn-success btn-sm">Detail</a>
        <a href="'.site_url('admin/edit_product/'.$row->id_product).'" class="btn btn-primary btn-sm">Edit</a>'
        
        ];
        
        }
        
        echo json_encode([
        "data"=>$data
        ]);
    
    }
    
 public function get_product2()
{
    header('Content-Type: application/json');

    $draw     = $this->input->get('draw');
    $start    = $this->input->get('start')  ?? 0;
    $length   = $this->input->get('length') ?? 10;
    $search   = $this->input->get('search');
    $search   = ($search && $search['value'] != '') ? $search['value'] : '';
    $order    = $this->input->get('order');
    $orderCol = $order ? (int)$order[0]['column'] : 1;
    $orderDir = $order ? $order[0]['dir'] : 'asc';

    $columns = [
        1 => 'p.kode_unik',
        2 => 'p.jenis_produk',
        3 => 'p.status_produk',
        4 => 'p.bobot',
        5 => 'm.nama_mitra',
        6 => 'p.harga_jual',
        7 => 'c.nama_customer',
    ];

    $orderByColumn = $columns[$orderCol] ?? 'p.kode_unik';

    // Sekarang cukup 1 fungsi, dapat data + count sekaligus
    $result        = $this->product_model->get_product_dt($start, $length, $search, $orderByColumn, $orderDir);
    $list          = $result['data'];
    $totalData     = $result['total'];
    $totalFiltered = $result['filtered'];

    $data = [];
    foreach ($list as $row) {
        $status  = ($row->status_produk == 1) ? "Sold" : "Ready";
        $posisi  = $row->posisi  ? $row->posisi  : "Belum";
        $pembeli = $row->pembeli ? $row->pembeli : "";

        $alamat = $row->alamat
            ? "<span class='bg-primary text-light p-1'>Sudah Isi</span>"
            : "<span class='bg-secondary text-light p-1'>Belum Isi</span>";

        $surat = $row->surat_jalan
            ? "<span class='bg-success text-light p-1'>Sudah Ada</span>"
            : "<span class='bg-danger text-light p-1'>Belum Ada</span>";

        $data[] = [
            "kode_unik"     => $row->kode_unik,
            "jenis_produk"  => $row->jenis_produk,
            "status_produk" => $status,
            "bobot"         => $row->bobot . " Kg",
            "posisi"        => $posisi,
            "harga_jual"    => "Rp " . number_format($row->harga_jual, 0, ",", "."),
            "pembeli"       => $pembeli,
            "alamat"        => $alamat,
            "surat_jalan"   => $surat,
            "action"        => '
                <a href="' . site_url('admin/product_detail/' . $row->id_product) . '" class="btn btn-success btn-sm">Detail</a>
                <a href="' . site_url('admin/edit_product/' . $row->id_product) . '" class="btn btn-primary btn-sm">Edit</a>
            '
        ];
    }

    echo json_encode([
        "draw"            => intval($draw),
        "recordsTotal"    => intval($totalData),
        "recordsFiltered" => intval($totalFiltered),
        "data"            => $data
    ]);
}

    function create(){

        $this->load->library('form_validation');
		$this->form_validation->set_rules('username', 'Username', 'trim|required');
		$this->form_validation->set_rules('password', 'Password', 'trim|required');

        $kode_unik = $this->input->post('kode_unik',TRUE);
        $nama_produk = $this->input->post('nama_produk',TRUE);
        $jenis_produk = $this->input->post('jenis_produk',TRUE);
        $status_produk = $this->input->post('status_produk',TRUE);
        $target_bobot = $this->input->post('target_bobot',TRUE);
        $harga_beli = $this->input->post('harga_beli',TRUE);
        $harga_jual = $this->input->post('harga_jual',TRUE);

        $this->product_model->insert_product($kode_unik, $nama_produk, $jenis_produk, $status_produk, $target_bobot, $harga_beli, $harga_jual);

		require_once(APPPATH.'views/vendor/autoload.php');

		$options = array(
			'cluster' => 'ap1',
			'useTLS' => true
		);
        
		$pusher = new Pusher\Pusher(
			'b46b31b0bea858c4f3bd', //ganti dengan App_key pusher Anda
			'777d503b715877f35163', //ganti dengan App_secret pusher Anda
			'1492407', //ganti dengan App_key pusher Anda
			$options
		);

		$data['message'] = 'success';
		$pusher->trigger('my-channel', 'my-event', $data);
    }

    function update(){

        $id_product = $this->input->post('id_product',TRUE);
        $kode_unik = $this->input->post('kode_unik',TRUE);
        $nama_produk = $this->input->post('nama_produk',TRUE);
        $jenis_produk = $this->input->post('jenis_produk',TRUE);
        $status_produk = $this->input->post('status_produk',TRUE);
        $target_bobot = $this->input->post('target_bobot',TRUE);
        $harga_beli = $this->input->post('harga_beli',TRUE);
        $harga_jual = $this->input->post('harga_jual',TRUE);

        $this->product_model->update_product($id_product, $kode_unik, $nama_produk, $jenis_produk, $status_produk, $target_bobot, $harga_beli, $harga_jual);

        require_once(APPPATH.'views/vendor/autoload.php');
        $options = array(
            'cluster' => 'ap1',
            'useTLS' => true
        );
        $pusher = new Pusher\Pusher(
            'b46b31b0bea858c4f3bd', //ganti dengan App_key pusher Anda
			'777d503b715877f35163', //ganti dengan App_secret pusher Anda
            '1492407', //ganti dengan App_key pusher Anda
            $options
        );

        $data['message'] = 'success';
        $pusher->trigger('my-channel', 'my-event', $data);
    }

    function delete(){

        $id_product = $this->input->post('id_product',TRUE);

        $this->product_model->delete_product($id_product);

        require_once(APPPATH.'views/vendor/autoload.php');

        $options = array(
            'cluster' => 'ap1',
            'useTLS' => true
        );

        $pusher = new Pusher\Pusher(
            'b46b31b0bea858c4f3bd', //ganti dengan App_key pusher Anda
            '777d503b715877f35163', //ganti dengan App_secret pusher Anda
            '1492407', //ganti dengan App_key pusher Anda
            $options
        );

        $data['message'] = 'success';
        $pusher->trigger('my-channel', 'my-event', $data);
    }
}