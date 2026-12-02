<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TrackerWaLogs extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('TrackerWaLogs_model');

        $public_methods = array('login', 'proses_login', 'webhook_receiver');
        $current_method = $this->router->fetch_method();

        if (!in_array($current_method, $public_methods, TRUE) && !$this->session->userdata('logwa_logged_in')) {
            if ($this->input->is_ajax_request()) {
                $this->output
                    ->set_status_header(401)
                    ->set_content_type('application/json')
                    ->set_output(json_encode(array('status' => 'unauthorized', 'message' => 'Silakan login terlebih dahulu.')));
                exit;
            }

            $this->session->set_flashdata('error', 'Sesi Anda telah habis, silakan login kembali.');
            redirect('lognotifikasi/login');
        }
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
            log_message('error', 'Failed to upgrade a legacy tracking user password hash.');
            return FALSE;
        }

        if ($this->db->affected_rows() === 1) {
            return TRUE;
        }

        $current_user = $this->db->get_where('user', array('username' => $username))->row_array();
        return isset($current_user['password']) && password_verify($provided_password, $current_user['password']);
    }

    public function login() {
        if ($this->session->userdata('logwa_logged_in')) {
            redirect('lognotifikasi/index');
        }
        $this->load->view('sistem-pengiriman/log_login');
    }

    public function proses_login() {
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password', TRUE);

        $user = $this->db->get_where('user', ['username' => $username])->row_array();

        if ($user) {
            if ($this->_verify_user_password($username, $password, $user['password'])) {
                $session_data = [
                    'logwa_username' => $user['username'],
                    'logwa_logged_in' => TRUE
                ];
                $this->session->sess_regenerate(TRUE);
                $this->session->set_userdata($session_data);
                redirect('lognotifikasi/index');
            } else {
                $this->session->set_flashdata('error', 'Password yang Anda masukkan salah!');
                redirect('lognotifikasi/login');
            }
        } else {
            $this->session->set_flashdata('error', 'Username tidak ditemukan!');
            redirect('lognotifikasi/login');
        }
    }

    public function logout() {
        $this->session->unset_userdata('logwa_username');
        $this->session->unset_userdata('logwa_logged_in');
        $this->session->set_flashdata('success', 'Anda berhasil logout dari sistem tracking.');
        redirect('lognotifikasi/login');
    }

    public function index() {
        // Proteksi Halaman
        if (!$this->session->userdata('logwa_logged_in')) {
            $this->session->set_flashdata('error', 'Sesi Anda telah habis, silakan login kembali.');
            redirect('lognotifikasi/login');
        }

        $this->load->view('sistem-pengiriman/log_dashboard');
    }

    public function ajax_list() {
        header('Content-Type: application/json');
        $list = $this->TrackerWaLogs_model->get_datatables();
        $data = array();
        $no = isset($_POST['start']) ? $_POST['start'] : 0;

        foreach ($list as $log) {
            $no++;
            $row = array();
            
            $badge_st = '';
            switch($log->status) {
                case 'pending': $badge_st = '<span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i class="fas fa-clock me-1"></i> Pending</span>'; break;
                case 'sent': $badge_st = '<span class="badge bg-primary px-3 py-2 rounded-pill"><i class="fas fa-check me-1"></i> Terkirim</span>'; break;
                case 'delivered': $badge_st = '<span class="badge bg-info text-dark px-3 py-2 rounded-pill"><i class="fas fa-check-double me-1"></i>Tersampaikan</span>'; break;
                case 'read': $badge_st = '<span class="badge bg-success px-3 py-2 rounded-pill"><i class="fas fa-eye me-1"></i> Dibaca</span>'; break;
                case 'failed': $badge_st = '<span class="badge bg-danger px-3 py-2 rounded-pill"><i class="fas fa-times me-1"></i> Gagal/Banned</span>'; break;
            }

            $pesan_encoded = rawurlencode($log->pesan);
            $btn_aksi = '<button class="btn btn-sm btn-outline-success rounded-circle shadow-sm" onclick="lihatPesan(\''.$log->no_tujuan.'\', \''.$pesan_encoded.'\')" title="Lihat Pesan Penuh"><i class="fas fa-search"></i></button>';

            $row[] = $no;
            $row[] = '<div class="text-muted small">'.date('d M Y', strtotime($log->waktu_kirim)).'</div><div class="fw-bold text-dark">'.date('H:i:s', strtotime($log->waktu_kirim)).'</div>';
            $row[] = '<span class="badge border border-success text-success">'.$log->kategori.'</span>';
            $row[] = '<span class="fw-bold">'.$log->no_tujuan.'</span>';
            $row[] = '<div style="white-space:normal; font-size:13px; color:#555;">'.(strlen($log->pesan) > 60 ? substr($log->pesan,0,60).'...' : $log->pesan).'</div>';
            $row[] = $badge_st;
            $row[] = $btn_aksi;

            $data[] = $row;
        }

        $output = array(
            "draw" => isset($_POST['draw']) ? intval($_POST['draw']) : 1,
            "recordsTotal" => $this->TrackerWaLogs_model->count_all(),
            "recordsFiltered" => $this->TrackerWaLogs_model->count_filtered(),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function webhook_receiver() {
        $json_data = file_get_contents('php://input');
        $payload = json_decode($json_data, true);

        if (!is_array($payload)) {
            http_response_code(400);
            echo json_encode(array('status' => 'error', 'message' => 'Payload tidak valid.'));
            return;
        }

        $data = isset($payload['data']) && is_array($payload['data']) ? $payload['data'] : $payload;
        $expected_number_key = (string) $this->config->item('watzap_number_key');
        $received_number_key = isset($data['number_key']) ? (string) $data['number_key'] : (isset($payload['number_key']) ? (string) $payload['number_key'] : '');

        if ($expected_number_key === '' || $received_number_key === '' || !hash_equals($expected_number_key, $received_number_key)) {
            log_message('error', 'Rejected WatZap webhook because its number key was invalid.');
            http_response_code(401);
            echo json_encode(array('status' => 'unauthorized'));
            return;
        }

        if (!empty($data)) {
            $message_id = isset($data['message_id']) ? $data['message_id'] : '';
            $chat_id    = isset($data['chat_id']) ? $data['chat_id'] : '';
            
            // Tangkap status dari berbagai versi penamaan Watzap
            $status_raw = null;
            if(isset($data['message_ack'])) $status_raw = $data['message_ack'];
            elseif(isset($data['status'])) $status_raw = $data['status'];
            
            $status_raw = strtolower((string) $status_raw);
            $is_from_me = isset($data['is_from_me']) ? $data['is_from_me'] : false;

            // Bersihkan format nomor HP
            $no_hp = '';
            if ($chat_id) {
                $no_hp = explode('@', $chat_id)[0]; 
                $no_hp = preg_replace('/[^0-9]/', '', $no_hp);
                if(substr($no_hp, 0, 1) == '0') $no_hp = '62' . substr($no_hp, 1);
            }

            // ==============================================================
            // TAHAP 1: TANGKAP MESSAGE_ID ASLI SAAT STATUS PENDING
            // ==============================================================
            if ($is_from_me && $status_raw == 'pending' && $message_id && $no_hp) {
                // Cari data pengiriman terakhir yang ID-nya masih "WTZ_"
                $this->db->where('no_tujuan', $no_hp);
                $this->db->like('message_id', 'WTZ_', 'after'); 
                $this->db->order_by('waktu_kirim', 'DESC');
                $this->db->limit(1);
                $this->db->update('tb_wa_logs', [
                    'message_id' => $message_id // Timpa WTZ_ dengan ID asli
                ]);
            }

            // ==============================================================
            // TAHAP 2: MAPPING STATUS LANJUTAN (SENT, DELIVERED, READ)
            // ==============================================================
            $mapped_status = null;
            if (in_array($status_raw, ['sent', 'server_ack'])) $mapped_status = 'sent';
            elseif (in_array($status_raw, ['delivered', 'delivery_ack'])) $mapped_status = 'delivered';
            elseif (in_array($status_raw, ['read', 'read_ack', 'played'])) $mapped_status = 'read';
            elseif (in_array($status_raw, ['failed', 'error', 'banned'])) $mapped_status = 'failed';

            // ==============================================================
            // TAHAP 3: UPDATE STATUS KE DATABASE
            // ==============================================================
            if ($is_from_me && $mapped_status && $message_id) {
                
                // Cari berdasarkan ID asli yang sudah ditangkap di Tahap 1
                $this->db->where('message_id', $message_id);
                $this->db->update('tb_wa_logs', [
                    'status'       => $mapped_status,
                    'waktu_update' => date('Y-m-d H:i:s')
                ]);
                
                // Fallback: Jika ID Meleset, tembak berdasarkan No HP
                if ($this->db->affected_rows() == 0 && $no_hp) {
                    $this->db->where('no_tujuan', $no_hp);
                    // Buka kunci agar bisa mengupdate status secara hierarki
                    $this->db->where_in('status', ['pending', 'sent', 'delivered']); 
                    $this->db->order_by('waktu_kirim', 'DESC');
                    $this->db->limit(1);
                    $this->db->update('tb_wa_logs', [
                        'status'       => $mapped_status,
                        'waktu_update' => date('Y-m-d H:i:s')
                    ]);
                }
            }
        }
        
        http_response_code(200);
        echo json_encode(["status" => "success"]);
    }
}