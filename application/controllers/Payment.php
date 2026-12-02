<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Payment extends CI_Controller
{

    public function __construct()
	{
		parent::__construct();
        $this->load->model('Customer_model','customer_model');
        $this->load->library('form_validation');
        
	}


    public function tambah_tabungan() {

        if ($this->session->userdata('no_customer') == null) {

            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Please Login</div>');
			redirect('auth');

        }

        $id_customer = $this->session->userdata('id_customer');
        $customer = $this->db->get_where('customer', ['id_customer' => $id_customer])->row_array();

        // Generate `no_pembayaran` sesuai contoh di fungsi lainnya
        $sql = "SELECT MAX(MID(no_pembayaran,10,4)) AS no_pembayaran
                FROM pembayaran
                WHERE MID(no_pembayaran,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
        $query = $this->db->query($sql);
        $no = $query->num_rows() > 0 ? sprintf("%'.04d", ((int)$query->row()->no_pembayaran) + 1) : "0001";
        $no_pembayaran = "BYR" . date('ymd') . $no;

        $bill_total = $this->input->post('jumlah_tabungan', TRUE);
        $bill_no = $no_pembayaran;
        $bill_date = date('Y-m-d H:i:s');
        $bill_expired = date('Y-m-d H:i:s', strtotime('+1 day'));


        // Load Faspay config
        $this->config->load('faspay');
        $user_id = $this->config->item('faspay_user_id');
        $password = $this->config->item('faspay_password');
        $merchant_id = $this->config->item('faspay_merchant_id');
        $faspay_url = $this->config->item('faspay_url');

        $signature = $this->generateSignature($user_id, $password, $bill_no, $bill_total);

        $payload = [
            "merchant_id" => $merchant_id,
            "bill_no" => $bill_no,
            "bill_date" => $bill_date,
            "bill_expired" => $bill_expired,
            "bill_gross" => "0",
            "bill_miscfee" => "0",
            "bill_total" => $bill_total,
            "bill_desc" => "Pembayaran sesuai no bill",
            "cust_no" => $id_customer,
            "cust_name" => $customer['nama_customer'],
            "return_url" => base_url('payment/callback'),
            "msisdn" => $customer['no_customer'],
            "email" => $customer['email_customer'],
            "billing_address" => $customer['alamat'] ?? '',
            "billing_address_city" => $customer['kota'] ?? '',
            "billing_address_region" => $customer['provinsi'] ?? '',
            "billing_address_state" => "Indonesia",
            "billing_address_poscode" => $customer['kode_pos'] ?? '',
            "billing_address_country_code" => "ID",
            "receiver_name_for_shipping" => $customer['nama_customer'],
            "shipping_address" => $customer['alamat'] ?? '',
            "shipping_address_city" => $customer['kota'] ?? '',
            "shipping_address_region" => $customer['provinsi'] ?? '',
            "shipping_address_state" => "Indonesia",
            "shipping_address_poscode" => $customer['kode_pos'] ?? '',
            "shipping_address_country_code" => "ID",
            "item" => [
                [
                    "product" => "Tabungan Qurban #$bill_no",
                    "qty" => "1",
                    "amount" => $bill_total
                ]
            ],
            "button_color" => "C15C30",
            "background_color" => "FBB600",
            "signature" => $signature
        ];

        $ch = curl_init($faspay_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $response_data = json_decode($response, true);
        if ($httpcode == 200 && isset($response_data['redirect_url'])) {
            $data = [
                'no_pembayaran'    => $bill_no,
                'id_customer'      => $id_customer,
                'rekening'         => 'faspay',
                'banyakuang'       => ucwords($this->terbilang($bill_total) . " rupiah"),
                'jumlah'           => $bill_total,
                'keterangan'       => $response_data['redirect_url'],
                'bukti_pembayaran' => '',
                'tgl_pembayaran'   => date('Y-m-d'),
                'status'           => 4,
                'kode_mbisnis'     => '',
            ];
            $this->db->insert('pembayaran', $data);

            redirect($response_data['redirect_url']);
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Pembayaran gagal, silakan coba lagi.</div>');
            redirect('customer/pembayaran');
        }
    }

    public function generateSignature($user_id, $password, $bill_no, $var4) {
        $combined_data = $user_id . $password . $bill_no . $var4;
        $sha1_hash = sha1(md5($combined_data));
        return $sha1_hash;
    }
    
    public function terbilang($angka) {
        $angka = (int)abs($angka);
        $bilangan = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];
        if ($angka === 0) return 'nol';
        if ($angka < 12) return $bilangan[$angka];
        if ($angka < 20) return $this->terbilang($angka - 10) . ' belas';
        if ($angka < 100) return trim($this->terbilang(intdiv($angka, 10)) . ' puluh ' . $this->terbilang($angka % 10));
        if ($angka < 200) return trim('seratus ' . $this->terbilang($angka - 100));
        if ($angka < 1000) return trim($this->terbilang(intdiv($angka, 100)) . ' ratus ' . $this->terbilang($angka % 100));
        if ($angka < 2000) return trim('seribu ' . $this->terbilang($angka - 1000));
        if ($angka < 1000000) return trim($this->terbilang(intdiv($angka, 1000)) . ' ribu ' . $this->terbilang($angka % 1000));
        if ($angka < 1000000000) return trim($this->terbilang(intdiv($angka, 1000000)) . ' juta ' . $this->terbilang($angka % 1000000));
        if ($angka < 1000000000000) return trim($this->terbilang(intdiv($angka, 1000000000)) . ' miliar ' . $this->terbilang($angka % 1000000000));
        if ($angka < 1000000000000000) return trim($this->terbilang(intdiv($angka, 1000000000000)) . ' triliun ' . $this->terbilang($angka % 1000000000000));
        return 'angka terlalu besar';
    }

    public function callback()
    {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data) || empty($data)) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'No data received']);
            exit;
        }

        // Ambil parameter penting
        $bill_no = isset($data['bill_no']) && is_scalar($data['bill_no']) ? (string) $data['bill_no'] : '';
        $signature = isset($data['signature']) && is_string($data['signature']) ? $data['signature'] : '';
        $payment_status_code = isset($data['payment_status_code']) && is_scalar($data['payment_status_code']) ? (string) $data['payment_status_code'] : '';
        $payment_status_desc = isset($data['payment_status_desc']) && is_scalar($data['payment_status_desc']) ? (string) $data['payment_status_desc'] : '';

        if ($bill_no === '' || $payment_status_code === '' || $signature === '') {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(array('status' => 'error', 'message' => 'Required payment fields are missing.'));
            exit;
        }

        // generate signature untuk validasi
        $this->config->load('faspay');
        $user_id = $this->config->item('faspay_user_id');
        $password = $this->config->item('faspay_password');
        $signature_valid = $this->generateSignature($user_id, $password, $bill_no, $payment_status_code);

        // validasi callback
        if (!is_string($signature_valid) || !is_string($signature) || !hash_equals($signature_valid, $signature)) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'unauthorized',
                'message' => 'Signature mismatch or payment not found.'
            ]);
            exit;
        }

        // Jika status 2 = sukses, update status pembayaran menjadi 1
        if ($payment_status_code == '02') {
            $this->db->where('no_pembayaran', $bill_no);
            $this->db->set('status', 1);
            $this->db->update('pembayaran');
        }

        $response = [
            'response' => 'Payment Notification',
            'trx_id' => isset($data['trx_id']) ? $data['trx_id'] : '',
            'merchant_id' => $this->config->item('faspay_merchant_id'),
            'merchant' => $this->config->item('faspay_merchant_name'),
            'bill_no' => $bill_no,
            'response_code' => '00',
            'response_desc' => 'Success',
            'response_date' => date('Y-m-d H:i:s')
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    public function status()
    {
        $data = [
            'trx_id' => $this->input->get('trx_id'),
            'bill_no' => $this->input->get('bill_no'),
            'bill_total' => $this->input->get('bill_total'),
            'customer_name' => $this->input->get('bank_user_name'),
        ];
        $status = $this->input->get('status');
        $signature = $this->input->get('signature');

        // generate signature untuk validasi
        $this->config->load('faspay');
        $user_id = $this->config->item('faspay_user_id');
        $password = $this->config->item('faspay_password');
        $signature_valid = $this->generateSignature($user_id, $password, $data['bill_no'], $status);

        // validasi callback
        if (!is_string($signature_valid) || !is_string($signature) || !hash_equals($signature_valid, $signature)) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'unauthorized',
                'message' => 'Signature mismatch or payment not found.'
            ]);
            exit;
        }

        // Status: 02 = sukses, 0 = pending, lainnya = gagal
        if ($status == '02' || $status == '2') {
            $data_add = [
                'status' => 'success',
                'message' => 'Terima kasih telah melakukan pembayaran.'
            ];
            $data = array_merge($data, $data_add);
            $message = 'Pembayaran berhasil. Terima kasih telah melakukan pembayaran.';
        } elseif ($status == '0' || $status == '00') {
            $data_add = [
                'status' => 'pending',
                'message' => 'Pembayaran masih pending atau belum selesai dikonfirmasi.'
            ];
            $data = array_merge($data, $data_add);
            $message = 'Pembayaran masih pending atau belum selesai dikonfirmasi.';
        } else {
            $data_add = [
                'status' => 'failed',
                'message' => 'Pembayaran gagal. Silakan coba lagi.'
            ];
            $data = array_merge($data, $data_add);
            $message = 'Pembayaran gagal. Silakan coba lagi.';
        }

        //tampilkan halaman templates/payment_status.php dengan data
		if ($this->form_validation->run() == false) {
			$data['title'] = 'Payment Status';
			$this->load->view('templates/auth_header', $data);
			$this->load->view('templates/payment_status', $data);
			$this->load->view('templates/auth_footer');
		} else {
			$this->_loginbisnis();
		}
    }
}