<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Formtabqur extends CI_Controller
{
 
    public function __construct()
	{
		parent::__construct();
	}

    public function index()
	{
		$data['title'] = 'Tabungan Qurban';

		$this->load->view('templates/auth_header', $data);
		$this->load->view('agen/indexform');
		$this->load->view('templates/auth_footer');
		
	}

	 public function form()
	{
		$data['title'] = 'Daftar Tabungan Qurban';

		$this->load->view('templates/auth_header', $data);
		$this->load->view('auth/daftar_tabungan');
		$this->load->view('templates/auth_footer');
		
	}

    public function createtabungan() {
        $nama_konsumen = $this->input->post('nama_konsumen',TRUE);
        $no_konsumen = $this->input->post('no_konsumen',TRUE);
        $email_konsumen = $this->input->post('email_konsumen',TRUE);
        $jenis_pembelian = $this->input->post('jenis_pembelian',TRUE);
		$estimasi = $this->input->post('estimasi',TRUE);
		$jumlah_dp = $this->input->post('jumlah_dp',TRUE);
		$kode_sales = $this->input->post('kode_sales',TRUE);


			if ($this->input->post('checkbox') == "Yes" ) {
				$jumlah_dp_clean = str_replace('.', '', $jumlah_dp);
				$jumlah_dp_clean = preg_replace('/[^0-9]/', '', $jumlah_dp_clean);
				
                $id_customer = null;
				$existing_customer = $this->db->get_where('customer', ['no_customer' => $no_konsumen])->row_array();

				
				if ($existing_customer) {
					$id_customer = $existing_customer['id_customer'];
					$this->db->where('id_customer', $id_customer);
				} else {
                    $plain_password = $this->generateRandomPassword();
                    $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

                    // Generate kode_mitra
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

					$customer_data = [
						'nama_customer' => $nama_konsumen,
						'no_customer' => $no_konsumen,
						'email_customer' => $email_konsumen,
						'kode_mitra' => $kode_mitra,
						'alamat' => '',
						'password' => $hashed_password,
					];
					$this->db->insert('customer', $customer_data);
					$id_customer = $this->db->insert_id();
				}
				
				if (!empty($jumlah_dp_clean) && $jumlah_dp_clean > 0) {
					$data_pembayaran = $this->createTransaction($nama_konsumen, $no_konsumen, $email_konsumen, $jumlah_dp_clean, $id_customer);
                    if ($data_pembayaran) {
                        $payment_url = $data_pembayaran['keterangan'];
                    } else {
                        echo json_encode([
                            'status' => 'error',
                            'message' => 'Gagal membuat payment URL. Silakan coba lagi.'
                        ]);
                        return;
                    }
				}

				$data = array(
					'nama_konsumen' => $nama_konsumen,
					'no_konsumen' => $no_konsumen,	
					'email_konsumen' => $email_konsumen,
					'estimasi' => $estimasi,
					'jenis_pembelian' => $jenis_pembelian,
					'no_pembayaran' => $data_pembayaran['no_pembayaran'],
					'kode_sales' => $kode_sales,
				);
				
				$cekSales = $this->db->get_where('sales', [
    'kode_sales' => $kode_sales
])->row();

if (!$cekSales) {
    $this->db->insert('sales', [
        'kode_sales' => $kode_sales
    ]);
}
				
				$this->db->insert('transaksi_agen', $data);
				$id_transaksi = $this->db->insert_id();
                
                if ($existing_customer) {
                    echo json_encode([
                        'status' => 'success',
                        'id_transaksi' => $id_transaksi,
                        'nama_customer' => $nama_konsumen,
                        'kode_bayar' => $data_pembayaran['no_pembayaran'],
                        'no_customer' => $no_konsumen,
                        'payment_url' => $payment_url,
                        'password' => 'Gunakan password lama Anda'
                    ]);
                }else{
                    echo json_encode([
                        'status' => 'success',
                        'id_transaksi' => $id_transaksi,
                        'nama_customer' => $nama_konsumen,
                        'kode_bayar' => $data_pembayaran['no_pembayaran'],
                        'no_customer' => $no_konsumen,
                        'payment_url' => $payment_url,
                        'password' => $plain_password
                    ]);
                }

				return;
	
			} else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Ceklis Syarat Dan Ketentuan'
                ]);
                return;
			}
        
    }

    private function generateRandomPassword($length = 8) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $password = '';
        $max = strlen($characters) - 1;
        
        for ($i = 0; $i < $length; $i++) {
            $password .= $characters[random_int(0, $max)];
        }
        
        return $password;
    }

    private function createTransaction($nama_konsumen, $no_konsumen, $email_konsumen, $jumlah_dp, $id_customer = null) {
        // Generate no_pembayaran
        $sql = "SELECT MAX(MID(no_pembayaran,10,4)) AS no_pembayaran
                FROM pembayaran
                WHERE MID(no_pembayaran,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
        $query = $this->db->query($sql);
        $no = $query->num_rows() > 0 ? sprintf("%'.04d", ((int)$query->row()->no_pembayaran) + 1) : "0001";
        $no_pembayaran = "BYR" . date('ymd') . $no;

        $bill_total = (string)$jumlah_dp;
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
            "bill_total" => (string)$bill_total,
            "bill_desc" => "Pembayaran DP Tabungan Qurban",
            "cust_no" => $no_konsumen,
            "cust_name" => $nama_konsumen,
            "return_url" => base_url('payment/callback'),
            "msisdn" => $no_konsumen,
            "email" => $email_konsumen,
            "billing_address" => '',
            "billing_address_city" => '',
            "billing_address_region" => '',
            "billing_address_state" => "Indonesia",
            "billing_address_poscode" => '',
            "billing_address_country_code" => "ID",
            "receiver_name_for_shipping" => $nama_konsumen,
            "shipping_address" => '',
            "shipping_address_city" => '',
            "shipping_address_region" => '',
            "shipping_address_state" => "Indonesia",
            "shipping_address_poscode" => '',
            "shipping_address_country_code" => "ID",
            "item" => [
                [
                    "product" => "DP Tabungan Qurban #$bill_no",
                    "qty" => "1",
                    "amount" => (string)$bill_total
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
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, TRUE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response = curl_exec($ch);
        $curl_error = curl_error($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // Log error jika ada
        if ($curl_error) {
            log_message('error', 'Faspay CURL Error: ' . $curl_error);
            return false;
        }

        $response_data = json_decode($response, true);

        if ($httpcode == 200 && isset($response_data['redirect_url'])) {
            $data_pembayaran = [
                'no_pembayaran'    => $bill_no,
                'id_customer'      => $id_customer,
                'rekening'         => 'faspay',
                'banyakuang'       => $this->terbilang($bill_total),
                'jumlah'           => $bill_total,
                'keterangan'       => $response_data['redirect_url'],
                'bukti_pembayaran' => '',
                'tgl_pembayaran'   => date('Y-m-d'),
                'status'           => 4,
                'kode_mbisnis'     => '',
            ];
            $this->db->insert('pembayaran', $data_pembayaran);

            return $data_pembayaran;
        }

        return false;
    }

    private function generateSignature($user_id, $password, $bill_no, $var4) {
        $combined_data = $user_id . $password . $bill_no . $var4;
        $sha1_hash = sha1(md5($combined_data));
        return $sha1_hash;
    }

    private function terbilang($angka)
    {
        $angka = abs($angka);
        $bilangan = array('', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas');
        
        if ($angka < 12) {
            return $bilangan[$angka];
        } elseif ($angka < 20) {
            return $bilangan[$angka - 10] . ' belas';
        } elseif ($angka < 100) {
            return $bilangan[floor($angka / 10)] . ' puluh ' . $bilangan[$angka % 10];
        } elseif ($angka < 200) {
            return 'seratus ' . $this->terbilang($angka - 100);
        } elseif ($angka < 1000) {
            return $bilangan[floor($angka / 100)] . ' ratus ' . $this->terbilang($angka % 100);
        } elseif ($angka < 2000) {
            return 'seribu ' . $this->terbilang($angka - 1000);
        } elseif ($angka < 1000000) {
            return $this->terbilang(floor($angka / 1000)) . ' ribu ' . $this->terbilang($angka % 1000);
        } elseif ($angka < 1000000000) {
            return $this->terbilang(floor($angka / 1000000)) . ' juta ' . $this->terbilang($angka % 1000000);
        } else {
            return $this->terbilang(floor($angka / 1000000000)) . ' milyar ' . $this->terbilang($angka % 1000000000);
        }
    }


	public function cek_sales()
	{
		$kode = $this->input->post('kode_sales', true);

		$agen = $this->db
			->where('kode_sales', $kode)
			->or_where('nama_sales', $kode)
			->get('sales')
			->row();

		if ($agen) {
			echo json_encode([
				'status' => 'ada',
				'nama'   => $agen->nama_sales
			]);
		} else {
			echo json_encode([
				'status' => 'tidak'
			]);
		}
	}

}

?>