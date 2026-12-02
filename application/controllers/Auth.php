<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->library('form_validation');
	}

	private function _set_authenticated_session($data)
	{
		$this->session->sess_regenerate(TRUE);
		$this->session->set_userdata($data);
	}

	private function _verify_user_password($username, $provided_password, $stored_password)
	{
		$stored_password = (string) $stored_password;
		$provided_password = (string) $provided_password;

		if (password_verify($provided_password, $stored_password)) {
			return TRUE;
		}

		$hash_info = password_get_info($stored_password);
		if (!empty($hash_info['algo']) || $stored_password === '' || $provided_password === '' || !hash_equals($stored_password, $provided_password)) {
			return FALSE;
		}

		$new_hash = password_hash($provided_password, PASSWORD_DEFAULT);
		if ($new_hash === FALSE) {
			return FALSE;
		}

		$this->db->where('username', $username);
		$this->db->where('password', $stored_password);
		$updated = $this->db->update('user', array('password' => $new_hash));

		if (!$updated) {
			log_message('error', 'Failed to upgrade a legacy user password hash.');
			return FALSE;
		}

		if ($this->db->affected_rows() === 1) {
			return TRUE;
		}

		$current_user = $this->db->get_where('user', array('username' => $username))->row_array();
		return isset($current_user['password']) && password_verify($provided_password, $current_user['password']);
	}

	public function index()
	{
		
        if ($this->session->userdata('no_customer')) {

            redirect('customer');

        }

		$this->load->library('form_validation');
		$this->form_validation->set_rules('no_customer', 'Email / No Hp', 'trim|required');
		$this->form_validation->set_rules('password', 'Password', 'trim|required');

		if ($this->form_validation->run() == false) {

			$data['title'] = 'Nusaqu Login';
			$this->load->view('templates/auth_header', $data);
			$this->load->view('auth/login');
			$this->load->view('templates/auth_footer');

		} else {

			$this->_login();
		}
		
	}
	
	
    public function login(){
        $username = $this->input->post('username');
        $password = $this->input->post('password');
    
        $this->load->model('Menu_model');
    
        $user = $this->Menu_model->get_user_by_username($username);
    
            if ($user) {
                if ($this->_verify_user_password($username, $password, $user['password'])) {
                    $session_data = [
                        'username' => $user['username'],
                        'name' => $user['name'],
                        'logged_in' => true
                    ];
                    $this->_set_authenticated_session($session_data);
        
                    if ($this->session->userdata('logged_in')) {
                        redirect('menu/app');
                    } else {
                        echo "Session not set properly";
                }
            } 
        }
    }
    
    public function login_pengiriman() {
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password', TRUE);
    
        $user = $this->db->get_where('user', ['username' => $username])->row_array();
    
        if ($user) {
            if ($this->_verify_user_password($username, $password, $user['password'])) {
                
                $data_session = [
                    'username' => $user['username'],
                    'pengiriman_logged_in' => TRUE
                ];
                $this->_set_authenticated_session($data_session);
                
                redirect('sistem-pengiriman/index');
    
            } else {
                $this->session->set_flashdata('error', 'Password yang Anda masukkan salah!');
                redirect('sistem-pengiriman/landing');
            }
        } else {
            $this->session->set_flashdata('error', 'Username tidak ditemukan di database.');
            redirect('sistem-pengiriman/landing');
        }
    }

    public function logout_pengiriman() {
        $this->session->unset_userdata('username');
        $this->session->unset_userdata('name');
        $this->session->unset_userdata('pengiriman_logged_in');
        
        $this->session->set_flashdata('success', 'Anda telah berhasil Log Out.');
        redirect('sistem-pengiriman/landing');
    }

	public function bisnis()
	{
		if ($this->session->userdata('no_auth')) {

            redirect('bisnis');
			
        }

		$this->load->library('form_validation');
		$this->form_validation->set_rules('no_auth', 'trim|required');
		$this->form_validation->set_rules('password', 'Password', 'trim|required');

		if ($this->form_validation->run() == false) {

			$data['title'] = 'Mitra Bisnis Login';
			$this->load->view('templates/auth_header', $data);
			$this->load->view('bisnis/login');
			$this->load->view('templates/auth_footer');

		} else {
			$this->_loginbisnis();
		}
	}

	public function admin()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('username', 'Username', 'trim|required');
		$this->form_validation->set_rules('password', 'Password', 'trim|required');

		if ($this->form_validation->run() == false) {

			$data['title'] = 'Nusaqu admin Login';
			$this->load->view('templates/auth_header', $data);
			$this->load->view('admin/login');
			$this->load->view('templates/auth_footer');

		} else {

			$this->_loginadmin();

		}
	}


	public function reseller()
	{
		if ($this->session->userdata('no_reseller')) {
            redirect('reseller');

        }

		$this->load->library('form_validation');
		$this->form_validation->set_rules('no_reseller', 'Email / No Hp', 'trim|required');
		$this->form_validation->set_rules('password_reseller', 'Password_reseller', 'trim|required');

		if ($this->form_validation->run() == false) {

			$data['title'] = 'Reseller Nusaqu Login';
			$this->load->view('templates/auth_header', $data);
			$this->load->view('reseller/login');
			$this->load->view('templates/auth_footer');

		} else {

			$this->_loginreseller();
		}
	}

	public function suplier()

	{
		if ($this->session->userdata('no_suplier')) {
            redirect('suplier');

        }

		$this->load->library('form_validation');
		$this->form_validation->set_rules('no_suplier', 'Email / No Hp', 'trim|required');
		$this->form_validation->set_rules('password_suplier', 'Password_suplier', 'trim|required');

		if ($this->form_validation->run() == false) {

			$data['title'] = 'suplier Nusaqu Login';
			$this->load->view('templates/auth_header', $data);
			$this->load->view('suplier/login');
			$this->load->view('templates/auth_footer');

		} else {

			$this->_loginsuplier();
		}
	}

	public function nusafarm()

	{
		if ($this->session->userdata('no_pegawai')) {
            redirect('nusafarm');
        }

		$this->load->library('form_validation');
		$this->form_validation->set_rules('no_pegawai', 'Email / No Hp', 'trim|required');
		$this->form_validation->set_rules('password_pegawai', 'Password_pegawai', 'trim|required');

		if ($this->form_validation->run() == false) {

			$data['title'] = 'Nusa Farm Login';
			$this->load->view('templates/auth_header', $data);
			$this->load->view('nusafarm/login');
			$this->load->view('templates/auth_footer');

		} else {

			$this->_loginnusafarm();
		}
	}

	public function mitrabisnis()

	{
		if ($this->session->userdata('no_cmbisnis')) {
            redirect('mbisnis');

        }

		$this->load->library('form_validation');
		$this->form_validation->set_rules('no_cmbisnis', 'Email / No Hp', 'trim|required');
		$this->form_validation->set_rules('password_cmbisnis', 'Password_cmbisnis', 'trim|required');

		if ($this->form_validation->run() == false) {

			$data['title'] = 'Mitra Bisnis Login';
			$this->load->view('templates/auth_header', $data);
			$this->load->view('mitrabisnis/login');
			$this->load->view('templates/auth_footer');

		} else {

			$this->_logincmbisnis();
		}
	}

	public function mapkandang()

	{

		if ($this->session->userdata('no_hp')) {
            redirect('mapkandang');

        }

		$this->load->library('form_validation');
		$this->form_validation->set_rules('no_hp', 'No_hp', 'trim|required');
		$this->form_validation->set_rules('password', 'Password', 'trim|required');

		if ($this->form_validation->run() == false) {

			$data['title'] = 'Map Kandang Login';
			$this->load->view('templates/auth_header', $data);
			$this->load->view('mapkandang/login');
			$this->load->view('templates/auth_footer');

		} else {

			$this->_loginmapkandang();
		}

	}

	public function driver()

	{
		if ($this->session->userdata('no_driver')) {
			
            redirect('driver');

        }

		$this->load->library('form_validation');
		$this->form_validation->set_rules('no_driver', 'Email / No Hp', 'trim|required');
		$this->form_validation->set_rules('password_driver', 'Password_driver', 'trim|required');

		if ($this->form_validation->run() == false) {

			$data['title'] = 'driver Nusaqu Login';
			$this->load->view('templates/auth_header', $data);
			$this->load->view('driver/login');
			$this->load->view('templates/auth_footer');

		} else {

			$this->_logindriver();
		}
	}
	
	public function agen()

	{
		if ($this->session->userdata('username_agen')) {
            redirect('agen');
        }

		$this->load->library('form_validation');
		$this->form_validation->set_rules('username_agen', 'Username', 'trim|required');
		$this->form_validation->set_rules('password_agen', 'Password', 'trim|required');

		if ($this->form_validation->run() == false) { 

			$data['title'] = 'Agen Nusaqu Login';
			$this->load->view('templates/auth_header', $data);
			$this->load->view('agen/login');
			$this->load->view('templates/auth_footer');

		} else {

			$this->_loginagen();
		}
	}

	private function _login()
	{
		$no_customer = $this->input->post('no_customer');
		$password = $this->input->post('password');

		$this->db->select('*');
        $this->db->from('customer');
		$this->db->where('no_customer', $no_customer);
		$this->db->or_where('email_customer', $no_customer);

        $user = $this->db->get()->row_array();
		
		if ($user) {
			
			if (password_verify($password, $user['password'])) {
				
				$data = [
					'no_customer' => $user['no_customer'],
					'id_customer' => $user['id_customer']
				];

				$this->_set_authenticated_session($data);
				redirect('customer');


			} else {

				$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Wrong Password </div>');
				redirect('auth');
			}

		} else {
			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Username Is Not Registered </div>');
			redirect('auth');
		}
		
	}
	
	private function _loginagen()
	
	{
		$username_agen = $this->input->post('username_agen');
		$password_agen = $this->input->post('password_agen');

		$this->db->select('*');
        $this->db->from('agen');
		$this->db->where('username_agen', $username_agen);

        $agen = $this->db->get()->row_array();

		
		if ($agen) {
		
				if (password_verify($password_agen, $agen['password_agen'])) {
					
					$data = [

						'username_agen' => $agen['username_agen'],
						'id_agen' => $agen['id_agen']

					];

					$this->_set_authenticated_session($data);
					redirect('agen/index');


				} else {

					$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Wrong Password </div>');
					redirect('auth/agen');
				}

		} else {

			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Username Is Not Registered </div>');
			redirect('auth/agen');

		}
		
	}


	private function _loginbisnis()
	{
		$no_auth = $this->input->post('no_auth');
		$password = $this->input->post('password');

		$user = $this->db->get_where('auth_mitrabisnis', ['no_auth' => $no_auth])->row_array();
		
		if ($user) {
			
			if (password_verify($password, $user['password'])) {
				
				$data = [

					'no_auth' => $user['no_auth'],
					'kode_mitra' => $user['kode_mitra'],
					'role_id' => $user['role_id']

				];

				$this->_set_authenticated_session($data);
				redirect('bisnis');


			} else {

				$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Wrong Password </div>');
				redirect('auth/bisnis');
			}

		} else {

			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Username Is Not Registered </div>');
			redirect('auth/bisnis');

		}
		
	}

	private function _loginadmin()
	{
		$username = $this->input->post('username');
		$password = $this->input->post('password');

		$user = $this->db->get_where('user', ['username' => $username])->row_array();
		
		if ($user) {
			
			if ($this->_verify_user_password($username, $password, $user['password'])) {
				
				$data = [
					'username' => $user['username']
				];

				$this->_set_authenticated_session($data);
				redirect('admin');


			} else {

				$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Wrong Password </div>');
				redirect('auth/admin');
			}

		} else {
			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Username Is Not Registered </div>');
			redirect('auth/admin');
		}
		
	}

	private function _loginreseller()
	{
		$no_reseller = $this->input->post('no_reseller');
		$password_reseller = $this->input->post('password_reseller');

		$this->db->select('*');
        $this->db->from('reseller');
		$this->db->where('no_reseller', $no_reseller);
		$this->db->or_where('email_reseller', $no_reseller);

        $reseller = $this->db->get()->row_array();

		
		if ($reseller) {

			if ($reseller['status_akun'] == 2) {
			
			
				if (password_verify($password_reseller, $reseller['password_reseller'])) {
					
					
					$data = [

						'no_reseller' => $reseller['no_reseller'],
						'id_reseller' => $reseller['id_reseller']

					];

					$this->_set_authenticated_session($data);
					redirect('reseller');


				} else {

					$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Wrong Password </div>');
					redirect('auth/reseller');
				}
		
			} elseif ($reseller['status_akun'] == 3) {

				$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Akun Di Tolak </div>');
				redirect('auth/reseller');

			} else {

				$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Akun Belum Aktif </div>');
				redirect('auth/reseller');

			}

		} else {

			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Username Is Not Registered </div>');
			redirect('auth/reseller');

		}
		
	}

	private function _loginsuplier()
	
	{
		$no_suplier = $this->input->post('no_suplier');
		$password_suplier = $this->input->post('password_suplier');

		$this->db->select('*');
        $this->db->from('suplier');
		$this->db->where('no_suplier', $no_suplier);

        $suplier = $this->db->get()->row_array();

		
		if ($suplier) {
		
				if (password_verify($password_suplier, $suplier['password_suplier'])) {
					
					
					$data = [

						'no_suplier' => $suplier['no_suplier'],
						'id_suplier' => $suplier['id_suplier']

					];

					$this->_set_authenticated_session($data);
					redirect('suplier');


				} else {

					$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Wrong Password </div>');
					redirect('auth/suplier');
				}

		} else {

			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Username Is Not Registered </div>');
			redirect('auth/suplier');

		}
		
	}

	private function _loginnusafarm()
	
	{
		$no_pegawai = $this->input->post('no_pegawai');
		$password_pegawai = $this->input->post('password_pegawai');

		$this->db->select('*');
        $this->db->from('auth_nusafarm');
		$this->db->where('no_pegawai', $no_pegawai);

        $nusafarm = $this->db->get()->row_array();

		
		if ($nusafarm) {
		
				if (password_verify($password_pegawai, $nusafarm['password_pegawai'])) {
					
					
					$data = [

						'no_pegawai' => $nusafarm['no_pegawai'],
						'id_pegawai' => $nusafarm['id_pegawai']

					];

					$this->_set_authenticated_session($data);
					redirect('nusafarm');


				} else {

					$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Wrong Password </div>');
					redirect('auth/nusafarm');
				}

		} else {

			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Username Is Not Registered </div>');
			redirect('auth/nusafarm');

		}
		
	}

	private function _logincmbisnis()
	
	{
		$no_cmbisnis = $this->input->post('no_cmbisnis');
		$password_cmbisnis = $this->input->post('password_cmbisnis');

		$this->db->select('*');
        $this->db->from('ceo_mitrabisnis');
		$this->db->where('no_cmbisnis', $no_cmbisnis);

        $cmbisnis = $this->db->get()->row_array();

		
		if ($cmbisnis) {
		
				if (password_verify($password_cmbisnis, $cmbisnis['password_cmbisnis'])) {
					
					
					$data = [

						'no_cmbisnis' => $cmbisnis['no_cmbisnis'],
						'kode_mitra' => $cmbisnis['kode_mitra'],
						'id_cmbisnis' => $cmbisnis['id_cmbisnis']

					];

					$this->_set_authenticated_session($data);
					redirect('mbisnis');


				} else {

					$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Wrong Password </div>');
					redirect('auth/mitrabisnis');
				}

		} else {

			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Username Is Not Registered </div>');
			redirect('auth/mitrabisnis');

		}
		
	}

	private function _loginmapkandang()
	
	{
		$no_hp = $this->input->post('no_hp');
		$password = $this->input->post('password');

		$this->db->select('*');
        $this->db->from('auth_mapkandang');
		$this->db->where('no_hp', $no_hp);

        $cmbisnis = $this->db->get()->row_array();

		
		if ($cmbisnis) {
		
				if (password_verify($password, $cmbisnis['password'])) {
					
					
					$data = [

						'no_hp' => $cmbisnis['no_hp'],
						'id' => $cmbisnis['id']

					];

					$this->_set_authenticated_session($data);
					redirect('mapkandang');


				} else {

					$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Wrong Password </div>');
					redirect('auth/mapkandang');
				}

		} else {

			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Username Is Not Registered </div>');
			redirect('auth/mapkandang');

		}
		
	}

	private function _logindriver()
	
	{
		$no_driver = $this->input->post('no_driver');
		$password_driver = $this->input->post('password_driver');

		$this->db->select('*');
        $this->db->from('driver');
		$this->db->where('no_driver', $no_driver);

        $driver = $this->db->get()->row_array();

		
		if ($driver) {
		
				if (password_verify($password_driver, $driver['password_driver'])) {
					
					
					$data = [

						'no_driver' => $driver['no_driver'],
						'id_driver' => $driver['id_driver']

					];

					$this->_set_authenticated_session($data);
					redirect('driver');


				} else {

					$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Wrong Password </div>');
					redirect('auth/driver');
				}

		} else {

			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Username Is Not Registered </div>');
			redirect('auth/driver');

		}
		
	}

	public function daftar_reseller($id_reseller = null)
	{
		
        if ($this->session->userdata('no_reseller')) {
            redirect('reseller');

        }
        

		$data['title'] = 'Reseller Nusaqu Daftar';
		$data['id_reseller'] = $id_reseller;

		$this->load->view('templates/auth_header', $data);
		$this->load->view('auth/daftar_reseller');
		$this->load->view('templates/auth_footer');
	}

	public function daftar_driver()
	{
		
        if ($this->session->userdata('no_driver')) {
            redirect('driver');

        }

		$data['title'] = 'Driver Nusaqu';

		$this->load->view('templates/auth_header', $data);
		$this->load->view('auth/daftar_driver');
		$this->load->view('templates/auth_footer');
		
	}

	public function sembelihhalal()
	{
		
        if ($this->session->userdata('no_driver')) {

            redirect('driver');

        }

		$data['title'] = 'Pelatihan Sembelih Halal Nusaqu';

		$this->load->view('templates/auth_header', $data);
		$this->load->view('auth/daftarsembelihhalal');
		$this->load->view('templates/auth_footer');
		
	}

	public function sembelihhalalsukses()
	{
		
        if ($this->session->userdata('no_driver')) {

            redirect('driver');

        }

		$data['title'] = 'Pelatihan Sembelih Halal Nusaqu';

		$this->load->view('templates/auth_header', $data);
		$this->load->view('auth/sembelihhalalsukses');
		$this->load->view('templates/auth_footer');
		
	}


	public function createreseller()
    {
        date_default_timezone_set('Asia/Jakarta');
        
        // $id_agen = $this->input->post('id_agen');
        // if (!empty($id_agen)) {
        //     $cekAgen = $this->db->get_where('agen', ['id_agen' => $id_agen])->row();
        //     if (!$cekAgen) {
        //         $id_agen = null;
        //     }
        // } else {
        //     $id_agen = null;
        // }
    
        $reference_reseller = $this->input->post('reference_reseller');
        if (!empty($reference_reseller)) {
            $cekReseller = $this->db->get_where('reseller', ['id_reseller' => $reference_reseller])->row();
            if (!$cekReseller) {
                $reference_reseller = null; // Kalau ID tidak valid, set null
            }
        } else {
            $reference_reseller = null;
        }
    
        // Generate Nomor Reseller
        $sql = "SELECT MAX(MID(kode_reseller,10,4)) AS kode_reseller
                FROM reseller
                WHERE MID(kode_reseller,4,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        
        $query = $this->db->query($sql);
    
        if ($query->num_rows() > 0) {
            $row = $query->row();
            $n = ((int)$row->kode_reseller) + 1;
            $no = sprintf("%'.04d", $n);
        } else {
            $no = "0001";
        }
        
        $kode_reseller2 = "RSL".date('ymd').$no;
    
        $nama_reseller   = $this->input->post('nama_reseller',TRUE);
        $no_reseller     = $this->input->post('no_reseller',TRUE);
        $email_reseller  = $this->input->post('email_reseller',TRUE);
        $alamat_reseller = $this->input->post('alamat_reseller',TRUE);
        $rencana         = $this->input->post('rencana',TRUE);
        $profesi         = $this->input->post('profesi',TRUE);
        $kandang         = $this->input->post('kandang',TRUE);
        $mitrabisnis     = $this->input->post('mitrabisnis',TRUE);
        $no_rekening     = $this->input->post('no_rekening',TRUE);
        $nama_rekening   = $this->input->post('nama_rekening',TRUE);
        $bank_reseller   = $this->input->post('bank_reseller',TRUE);
    
        $password_reseller = password_hash($kode_reseller2,PASSWORD_DEFAULT);
        $status_akun = 2;
    
        $no_resellervalid = $this->db->get_where('reseller', ['no_reseller' => $no_reseller])->row_array();
        $email_resellervalid = $this->db->get_where('reseller', ['email_reseller' => $email_reseller])->row_array();
    
        if ($no_resellervalid) {
            $this->session->set_flashdata('message',
                '<div class="alert alert-danger"> Nomor Telfon Anda Sudah Terdaftar </div>');
            redirect('auth/daftar_reseller/'.$reference_reseller); //
    
        } elseif ($email_resellervalid) {
            $this->session->set_flashdata('message',
                '<div class="alert alert-danger"> Email Anda Sudah Terdaftar </div>');
            redirect('auth/daftar_reseller/'.$reference_reseller); //
    
        } else {
    
            $data = array(
                'kode_reseller'     => $kode_reseller2,
                'nama_reseller'     => $nama_reseller,
                'no_reseller'       => $no_reseller,
                'email_reseller'    => $email_reseller,
                'rencana'           => $rencana,
                'kandang'           => $kandang,
                'mitrabisnis'       => $mitrabisnis,
                'alamat_reseller'   => $alamat_reseller,
                'status_akun'       => $status_akun,
                'profesi'           => $profesi,
                'no_rekening'       => $no_rekening,
                'nama_rekening'     => $nama_rekening,
                'bank_reseller'     => $bank_reseller,
                'password_reseller' => $password_reseller,
                // 'id_agen'           => $id_agen,
                'reference_reseller'=> $reference_reseller
            );
    
            if ($this->input->post('checkbox') == "Yes") {
                $this->db->insert('reseller', $data);
                $this->_sendEmailReseller('setujureseller',$email_reseller,$no_reseller,$kode_reseller2);
                $this->session->set_flashdata('message',
                    '<div class="alert alert-success"> Cek Email Anda Untuk Lihat Password Akun </div>');
                redirect('auth/reseller');
    
            } else {
                $this->session->set_flashdata('message',
                    '<div class="alert alert-danger"> Ceklis Syarat Dan Ketentuan </div>');
                redirect('auth/daftar_reseller/'.$reference_reseller);
            }
        }
    }

	public function createdriver() {
        $this->load->library("upload");
    
        $config['upload_path']          = './assets/img/profile/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']             = 10000;
        
        $this->upload->initialize($config);
    
        $foto_driver = ''; 
        if ($this->upload->do_upload('foto_driver')) {
            $uploadData = $this->upload->data();
            $foto_driver = $uploadData['file_name'];
        }
    
        $foto_ktp = '';
        if ($this->upload->do_upload('foto_ktp')) {
            $uploadData = $this->upload->data();
            $foto_ktp = $uploadData['file_name'];
        }
    
        $nama_driver = $this->input->post('nama_driver',TRUE);
        $no_driver = $this->input->post('no_driver',TRUE);
        $plat_nomor = $this->input->post('plat_nomor',TRUE);
        $pass = $this->input->post('password_driver',TRUE);
        $password_driver = password_hash($pass,PASSWORD_DEFAULT);
        $jenis_k = $this->input->post('jenis_k',TRUE);
            
        $this->db->select_max('kode_driver');
        $query = $this->db->get('driver');
        $row = $query->row();
    
        if ($row->kode_driver) {
            $kode_terakhir = $row->kode_driver;
            $urutan = (int) substr($kode_terakhir, 3); 
            $urutan++; 
        } else {
            $urutan = 301; // Jika data kosong, mulai dari 301
        }
    
        $kode_driver = 'MQ-' . sprintf("%03s", $urutan); 
    
        $data = array(
            'kode_driver'     => $kode_driver, 
            'nama_driver'     => $nama_driver,
            'no_driver'       => $no_driver,
            'plat_nomor'      => $plat_nomor,
            'password_driver' => $password_driver,
            'foto_driver'     => $foto_driver,
            'foto_ktp'        => $foto_ktp,    
            'jenis_k'         => $jenis_k,
        );
    
        $this->db->insert('driver', $data);
    
        redirect('driver');
    }

	public function createsembelihhalal() {

		$this->load->library("upload");

        $config['upload_path']          = './assets/img/fotoproduct/';
        $config['allowed_types']        = 'gif|jpg|jpeg|png|PNG|PDF';
        $config['max_size']             = 10000;
        $config['max_width']            = 10000;
        $config['max_height']           = 10000;

        $this->upload->initialize($config);
        $this->upload->do_upload('file_pendukung');
        $file_pendukung = $this->upload->data();
        $file_pendukung = $file_pendukung['file_name'];

        $nama_lengkap = $this->input->post('nama_lengkap',TRUE);
        $no_wa = $this->input->post('no_wa',TRUE);
        $jenis_k = $this->input->post('jenis_k',TRUE);
		$alamat_lengkap = $this->input->post('alamat_lengkap',TRUE);
       	
		$pernah_pelatihan = $this->input->post('pernah_pelatihan',TRUE);
       

        $data = array(

            'nama_lengkap' => $nama_lengkap,
            'no_wa' => $no_wa,
            'pernah_pelatihan' => $pernah_pelatihan,
            'alamat_lengkap' => $alamat_lengkap,
            'file_pendukung' => $file_pendukung,
			'jenis_k' => $jenis_k,

        );

        $this->db->insert('sembelihhalal', $data);

        redirect('auth/sembelihhalalsukses');
        
    }

        


	private function _sendEmailReseller($type,$email,$nohp,$password) {

		$config = [

			'protocol' => 'smtp',
			'smtp_host' => $this->config->item('smtp_auth_host'),
			'smtp_user' => $this->config->item('smtp_auth_user'),
			'smtp_pass' => $this->config->item('smtp_auth_pass'),
			'smtp_port' => 465,
			'mailtype' => 'html',
			'charset' => 'utf-8',
			'newline' => "\r\n"
		];

		$this->load->library('email', $config);
		$this->email->initialize($config);

		$this->email->from('admin@app.nusaqu.id', 'nusaQu Indonesia');
		$this->email->to($email);

		if ($type == 'setujureseller') {

			$this->email->subject('Info Reseller nusaQu');
			$this->email->message('Selamat Anda Diterima Menjadi Reseller nusaQu <br /><br />

            Terima Kasih Sudah Daftar Menjadi Reseller Kami<br />
            Silahkan Login Ke Website Member Area Reseller<br /><br />
            
            Link Login : https://app.nusaqu.id/reseller <br /><br />
            
            Untuk Login :<br />
            No HP / Email : '.$email.' / '.$nohp.' <br />
            Password : '.$password.' <br /><br />
            
            Terima Kasih');

		} elseif ($type == 'tolakreseller') {
            
            $this->email->subject('Info Reseller nusaQu');
			$this->email->message('Terima Kasih Sudah Daftar Menjadi Reseller Di nusaQu <br /><br />

            Mohon Maaf Anda Belum Bisa Menjadi Reseller nusaQu <br />
             <br /><br />
            
            Terima Kasih');

        }

		if ($this->email->send()) {

			return true;
			
		} else {

			echo $this->email->print_debugger();
			die;
		}
	}


	public function syaratketentuan($id_reseller = null)
	{
    
        $data = array(
            'title' => 'Syarat & Ketentuan',
            'id_reseller' => $id_reseller
        );
    
        $this->load->view('templates/auth_header', $data);
        $this->load->view('auth/syaratketentuan', $data);
        $this->load->view('templates/auth_footer');
    }

	public function registration() {

		$data['title'] = 'Nusaqu Registration';
		$this->load->view('templates/auth_header', $data);
		$this->load->view('auth/registration');
		$this->load->view('templates/auth_footer');
	}

	public function logout() {

		$this->session->unset_userdata('no_customer');
		$this->session->unset_userdata('id_customer');

		$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> You Has been Logout </div>');
		redirect('auth');

	}
	
	
	
	
		public function logout1() {

		$this->session->unset_userdata('username');
		$this->session->unset_userdata('id_customer');

		$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> You Has been Logout </div>');
		redirect('menu');

	}

	public function logoutbisnis() {

		$this->session->unset_userdata('no_auth');
		$this->session->unset_userdata('kode_mitra');
		$this->session->unset_userdata('role_id');

		$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> You Has been Logout </div>');
		redirect('auth/bisnis');

	}
	
	public function logoutagen() {

		$this->session->unset_userdata('username_agen');
		$this->session->unset_userdata('id_agen');

		$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> You Has been Logout </div>');
		redirect('auth/agen');

	}

	public function logoutadmin() {

		$this->session->unset_userdata('username');

		$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> You Has been Logout </div>');
		redirect('auth/admin');

	}

	public function logoutreseller() {

		$this->session->unset_userdata('no_reseller');
		$this->session->unset_userdata('id_reseller');

		$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> You Has been Logout </div>');
		redirect('auth/reseller');

	}

	public function logoutsuplier() {

		$this->session->unset_userdata('no_suplier');
		$this->session->unset_userdata('id_suplier');

		$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> You Has been Logout </div>');
		redirect('auth/suplier');

	}

	public function logoutnusafarm() {

		$this->session->unset_userdata('no_pegawai');
		$this->session->unset_userdata('id_pegawai');

		$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> You Has been Logout </div>');
		redirect('auth/nusafarm');

	}

	public function logoutdriver() {

		$this->session->unset_userdata('no_driver');
		$this->session->unset_userdata('id_driver');

		$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> You Has been Logout </div>');
		redirect('auth/driver');

	}

	public function logoutmitrabisnis() {

		$this->session->unset_userdata('no_cmbisnis');
		$this->session->unset_userdata('id_cmbisnis');

		$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> You Has been Logout </div>');
		redirect('auth/mitrabisnis');

	}

	public function logoutmapkandang() {

		$this->session->unset_userdata('no_hp');
		$this->session->unset_userdata('id');

		$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> You Has been Logout </div>');
		redirect('mapkandang');

	}

	public function forgotpassword() {

		$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');

		if ($this->form_validation->run() == false) {
			$data['title'] = 'Reset Password';
			$this->load->view('templates/auth_header', $data);
			$this->load->view('auth/forgotpassword');
			$this->load->view('templates/auth_footer');
		} else {

			$email_customer = $this->input->post('email');
			$user = $this->db->get_where('customer', ['email_customer' => $email_customer])->row_array();

			if ($user) {

				$token = base64_encode(random_bytes(32));
				$user_token = [
					'email_customer' => $email_customer,
					'token' => $token,
					'date_created' => time()
				];

				$this->db->insert('user_token', $user_token);
				$this->_sendEmail($token, 'forgot');

				$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Cek Email Anda Untuk Reset Password </div>');
				redirect('auth/forgotpassword');
				
			} else {

				$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Email Tidak Terdaftar </div>');
				redirect('auth/forgotpassword');

			}
		}

	}

	private function _sendEmail($token, $type) {

		$config = [

			'protocol' => 'smtp',
			'smtp_host' => $this->config->item('smtp_admin_host'),
			'smtp_user' => $this->config->item('smtp_admin_user'),
			'smtp_pass' => $this->config->item('smtp_admin_pass'),
			'smtp_port' => 465,
			'mailtype' => 'html',
			'charset' => 'utf-8',
			'newline' => "\r\n"
		];

		$this->load->library('email', $config);
		$this->email->initialize($config);

		$this->email->from('nusasentosafarmcom@gmail.com', 'Nusa Sentosa Farm');
		$this->email->to($this->input->post('email'));

		if ($type == 'forgot') {

			$this->email->subject('Reset Password');
			$this->email->message('Klik Link Ini Untuk Reset password : <a href="' . base_url() . 'auth/resetpassword?email=' . $this->input->post('email') . '&token=' . urlencode($token) . '"> Reset Password</a>');
		}

		if ($this->email->send()) {

			return true;
			
		} else {

			echo $this->email->print_debugger();
			die;
		}
	}

	public function resetpassword() {

		$email = $this->input->get('email');
		$token = $this->input->get('token');

		$user = $this->db->get_where('customer', ['email_customer' => $email])->row_array();

		if ($user) {

			$user_token = $this->db->get_where('user_token', ['token' => $token])->row_array();

			if ($user_token) {

				$this->session->set_userdata('reset_email', $email);
				$this->changepassword();
				
			} else {
				$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Reset Password Gagal </div>');
				redirect('auth/forgotpassword');
			}

		} else {
			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Reset Password Gagal</div>');
			redirect('auth/forgotpassword');
		}

	}

	public function changepassword() {

		if (!$this->session->userdata('reset_email')) {
			redirect('auth');
		}

		$this->form_validation->set_rules('password1', 'Password', 'trim|required|min_length[3]|matches[password2]');
		$this->form_validation->set_rules('password2', 'Ulang Password', 'trim|required|min_length[3]|matches[password1]');

		if ($this->form_validation->run() == false) {

		$data['title'] = 'Reset Password';
		$this->load->view('templates/auth_header', $data);
		$this->load->view('auth/changepassword');
		$this->load->view('templates/auth_footer');

		} else {

			$password = password_hash($this->input->post('password1'), PASSWORD_DEFAULT);
			$email = $this->session->userdata('reset_email');

			$this->db->set('password', $password);
			$this->db->where('email_customer', $email);
			$this->db->update('customer');

			$this->session->unset_userdata('reset_email');

			$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Password Berhasil Di Ubah</div>');
			redirect('auth');
			
		}

	}

	public function blocked() {

		$this->load->view('auth/blocked');

	}

	public function hitung() {

		$jumlah_investasi = $this->input->post('jumlah_investasi');
	
		$lama_investasi = $this->input->post('lama_investasi');
		$data['lama_investasi'] = $lama_investasi;
		$kategori = $this->input->post('kategori');
		$data['kategori'] = $kategori;

		$jumlah = str_replace(",", "", $jumlah_investasi);
		$data['jumlah'] = $jumlah;

	

		if ($kategori == 1) {

			$kategori2 = 15000000;
			$presentase = 1.75;

			if ($jumlah < $kategori2) {
				
				$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Nominal investasi tidak sesuai dengan kategori hewan</div>');
				redirect('kalkulatorkemitraan');
				
			}

			if (fmod($jumlah, 15000000) == 0) {
				
					$modulus = 1;
					$jumlah2 = ($jumlah/$kategori2)-1;
					$jumlah2 = $jumlah2 + $modulus;

					$data['jumlah2'] = $jumlah2;

					$jumlah2bulat = floor($jumlah2);
					$data['jumlah2bulat'] = $jumlah2bulat;


					

				} else {

					$modulus = 0;
					$jumlah2 = ($jumlah/$kategori2)-1;
					
					$data['jumlah2'] = $jumlah2;

					$jumlah2bulat = floor($jumlah2);
					$data['jumlah2bulat'] = $jumlah2bulat;


				}
 
		} elseif ($kategori == 2) {

			$kategori2 = 25000000;
			$presentase = 1.85;

			if ($jumlah < $kategori2) {
				
				$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Nominal investasi tidak sesuai dengan kategori hewan</div>');
				redirect('kalkulatorkemitraan');
				
			}

			if (fmod($jumlah, 25000000) == 0) {
				
				$modulus = 1;
					$jumlah2 = ($jumlah/$kategori2)-1;
					$jumlah2 = $jumlah2 + $modulus;

					$data['jumlah2'] = $jumlah2;

					$jumlah2bulat = floor($jumlah2);
					$data['jumlah2bulat'] = $jumlah2bulat;


			} else {

				
				$modulus = 0;
				$jumlah2 = ($jumlah/$kategori2)-1;
				
				$data['jumlah2'] = $jumlah2;

				$jumlah2bulat = floor($jumlah2);
				$data['jumlah2bulat'] = $jumlah2bulat;

			}
		
		} elseif ($kategori == 3) {

			$kategori2 = 40000000;
			$presentase = 1.95;

			if ($jumlah < $kategori2) {
				
				$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> Nominal investasi tidak sesuai dengan kategori hewan</div>');
				redirect('kalkulatorkemitraan');
				
			}

			if (fmod($jumlah, 40000000) == 0) {
				
				$modulus = 1;
					$jumlah2 = ($jumlah/$kategori2)-1;
					$jumlah2 = $jumlah2 + $modulus;

					$data['jumlah2'] = $jumlah2;

					$jumlah2bulat = floor($jumlah2);
					$data['jumlah2bulat'] = $jumlah2bulat;

			} else {

				
				$modulus = 0;
				$jumlah2 = ($jumlah/$kategori2)-1;
				
				$data['jumlah2'] = $jumlah2;

				$jumlah2bulat = floor($jumlah2);
				$data['jumlah2bulat'] = $jumlah2bulat;

			}

		} 


		$data['kategori2'] = $kategori2;

		
	

		// Jumlah Hewan Yang Di Dapat
		
		

		// Jumlah Sisa Hewan Dari Total Investasi

		$sisajumlah = $jumlah-($jumlah2bulat*$kategori2);
		$data['sisajumlah'] = $sisajumlah;

		


		if ($sisajumlah > 0) {
			$pangkat = pow(1+$presentase/100, $lama_investasi);
			$total1 = $kategori2*$pangkat;
			$total1 = floor($total1);
			
			$data['total1'] = $total1;
	
			// Keuntungan Bersih 
	
			$total2 = $total1 - $kategori2;
			$data['total2'] = $total2;
			
			// Roi Keuntungan
	
			$roi = $total2/$kategori2*100;
			$roi = number_format($roi, 2, '.', '');
	
			$data['roi'] = $roi;
			
	
			// Keutungan + Modal Sisa Hewan
			$pangkat2 = pow(1+$presentase/100, $lama_investasi);
			$total3 = $sisajumlah*$pangkat;
			$total3 = floor($total3);
			
			$data['total3'] = $total3;
	
			// Keutungan Bersih Sisa Hewan
	
			$total4 = $total3 - $sisajumlah;
			$data['total4'] = $total4;
	
			// ROI Keuntungan Sisa Hewan
	
			$roi2 = $total4/$sisajumlah*100;
			$roi2 = number_format($roi2, 2, '.', '');
	
			$data['roi2'] = $roi2;
		

		
		} else {

		$pangkat = pow(1+$presentase/100, $lama_investasi);
		$total1 = $kategori2*$pangkat;
		$total1 = floor($total1);
		
		$data['total1'] = $total1;

		// Keuntungan Bersih 

		$total2 = $total1 - $kategori2;
		$data['total2'] = $total2;
		
		// Roi Keuntungan

		$roi = $total2/$kategori2*100;
		$roi = number_format($roi, 2, '.', '');

		$data['roi'] = $roi;
		

		}
		

		// Keuntungan + Modal

		

		$data['title'] = 'Hasil Kalkulator';
		$this->load->view('templates/auth_header', $data);
		$this->load->view('kalkulatorkemitraan/hasil');
		$this->load->view('templates/auth_footer');


	}
}
