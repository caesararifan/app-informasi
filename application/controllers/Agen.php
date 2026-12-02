<?php
defined('BASEPATH') or exit('No direct script access allowed');
error_reporting(E_ALL);
ini_set('display_errors', 1);

use PhpOffice\PhpSpreadsheet\IOFactory;
class Agen extends CI_Controller
{
 
    public function __construct()
	{
		parent::__construct();

		if ($this->session->userdata('id_agen') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
			redirect('auth/agen');

        }  
        
        $this->load->helper('string');
        $this->load->model('agen_model');
        
	}

     public function index() {

//         $data = array(
            
//             'agen' => $this->db->get_where('agen', ['id_agen' => $this->session->userdata('id_agen')])->row_array(),
//             'title' => 'Dashboard Agen',
//             'page' => 'dashboard', // penanda halaman aktif
        
//         );

//         $this->load->view('templates/agen_header', $data);
//         $this->load->view('agen/index');
// 		$this->load->view('templates/agen_footer');

redirect('agen/datasales');

    }

    public function datasales(){
    
        $data = array(
            
            'agen' => $this->db->get_where('agen', ['id_agen' => $this->session->userdata('id_agen')])->row_array(),
            'title' => 'Data Sales',
            'datasales' => $this->agen_model->get_datasales()->result(),
            'datasales2' => $this->agen_model->get_sales_with_leads_closing(),
            'page' => 'datasales', // penanda halaman aktif
    
        );
    
        $this->load->view('templates/agen_header', $data);
        $this->load->view('agen/datasales');
		$this->load->view('templates/agen_footer');
    
    }


        public function import_excel()
        {
            $file = $_FILES['file']['tmp_name'];
            $spreadsheet = IOFactory::load($file);
            $sheet = $spreadsheet->getActiveSheet()->toArray();

            $success = 0;
            $skip = 0;
            $agen = $this->input->post('id_agen',TRUE);

            for ($i=1; $i<count($sheet); $i++) {

                $kode    = trim($sheet[$i][0]);
             

                // Skip baris kosong
                if($kode=='') continue;

                $nama   = isset($sheet[$i][1]) ? trim($sheet[$i][1]) : null;
                $hp   = isset($sheet[$i][2]) ? trim($sheet[$i][2]) : null;
                $dom  = isset($sheet[$i][3]) ? trim($sheet[$i][3]) : null;
                $agen = isset($sheet[$i][4]) ? trim($sheet[$i][4]) : null;

                // Cek duplikat
                $cek = $this->db->get_where('sales',[
                    'kode_sales'=>$kode
                ])->row();

                if(!$cek){
                    $this->db->insert('sales',[
                        'kode_sales'=>$kode,
                        'nama_sales'=>$nama,
                        'nohp_sales'=>$hp,
                        'domisili_sales'=>$dom,
                        'id_agen'=>$agen
                    ]);
                    $success++;
                }else{
                    $skip++;
                }
            }

            $this->session->set_flashdata('msg',"Berhasil: $success | Skip: $skip");
            redirect('agen/datasales');
        }
    
      public function sales_detail($id)
{
    $kodeee = $this->db->get_where('sales', ['id_sales' => $id])->row_array();
    $kode = $kodeee['kode_sales'];

    $data = array(
        'agen' => $this->db->get_where(
            'agen', 
            ['id_agen' => $this->session->userdata('id_agen')]
        )->row_array(),

        'title' => 'Detail Sales',
        'detailsales' => $this->agen_model->get_detailsales($id)->row(),
        'datatransaksi' => $this->agen_model->get_datatransaksi2($kode)->result(),
        'page' => 'detailsales',
    );

    $this->load->view('templates/agen_header', $data);
    $this->load->view('agen/detailsales', $data);
    $this->load->view('templates/agen_footer');
}


    function qradd_data()
{
    $id_sales = $this->input->post('id_sales', TRUE);

    $qr = $this->generate_qrcode($id_sales);
    // $qr berisi: content & file

    $this->agen_model->update_qrdata($id_sales, $qr);

    redirect('agen/sales_detail/'.$id_sales);
}

    function generate_qrcode($id_sales)
{
    $this->load->library('ciqrcode');

    $hex  = bin2hex($id_sales);
    $name = $hex.'.png';
    $dir  = 'assets/media/qrcode/';

    if (!file_exists($dir)) mkdir($dir, 0775, true);

    $link = 'https://app.nusaqu.id/katalog/'.$id_sales;

    $params['data']     = $link;
    $params['level']    = 'H';
    $params['size']    = 10;
    $params['savename'] = FCPATH.$dir.$name;

    $this->ciqrcode->generate($params);

    return [
        'content' => $link,          // masuk ke kolom content
        'file'    => $dir.$name      // masuk ke kolom file
    ];
}


     public function transaksi(){
    
        $data = array(
            
            'agen' => $this->db->get_where('agen', ['id_agen' => $this->session->userdata('id_agen')])->row_array(),
            'title' => 'Data transaksi',
            'datatransaksi' => $this->agen_model->get_datatransaksi()->result(),
            'page' => 'datatransaksi', // penanda halaman aktif
    
        );
    
        $this->load->view('templates/agen_header', $data);
        $this->load->view('agen/datatransaksi');
		$this->load->view('templates/agen_footer');
    
    }
    
    
 public function modal_detail_pembayaran()
{
    $no_pembayaran = $this->input->post('no_pembayaran');

    // STEP 1: ambil id_customer
    $cust = $this->agen_model
        ->get_id_customer_by_no_pembayaran($no_pembayaran);

    if (!$cust) {
        echo '<div class="alert alert-danger">Customer tidak ditemukan</div>';
        return;
    }

    // STEP 2: ambil semua pembayaran customer
    $data['pembayaran'] = $this->agen_model
        ->get_all_pembayaran_by_customer($cust->id_customer);

    $this->load->view('agen/modal_detailsales', $data);
}




}

?>