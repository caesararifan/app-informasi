<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Formbjb extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
    }

    public function index()
    {
        $this->load->view('formbjb/index');
    }
    
    public function kirim_registrasi() 
    {
        // 1. Tangkap semua data dari form
        $sumberInfo  = $this->input->post('sumberInfo');
        $namaLengkap = $this->input->post('namaLengkap');
        $nik         = $this->input->post('nik');
        $noWa        = $this->input->post('noWa');
        $email       = $this->input->post('email');
        $alamat      = $this->input->post('alamat');
        $layanan     = $this->input->post('layanan');
        $kebutuhan   = $this->input->post('kebutuhan');
        $harga       = $this->input->post('harga');
        $tanggal     = date('d-m-Y H:i:s');

        $this->load->library('email');

        // --- A. KIRIM EMAIL KE ADMIN (BACKUP UTAMA) ---
        // Email ini memastikan data MASUK meskipun user gagal buka WhatsApp
        $admin_email = 'nusaquindonesia@gmail.com'; // GANTI DENGAN EMAIL ADMIN/CS
        
        $admin_message = "
            <h2 style='color: #f47b20;'>🔔 Registrasi Baru: Tabungan Qurban</h2>
            <p><strong>Waktu Submit:</strong> {$tanggal}</p>
            <hr style='border: 1px dashed #ccc;'>
            <h3 style='color: #005A9C;'>Data Pendaftar</h3>
            <ul>
                <li><strong>Info Dari:</strong> {$sumberInfo}</li>
                <li><strong>Nama Lengkap:</strong> {$namaLengkap}</li>
                <li><strong>NIK:</strong> {$nik}</li>
                <li><strong>No. WhatsApp:</strong> {$noWa}</li>
                <li><strong>Email:</strong> {$email}</li>
                <li><strong>Alamat:</strong> {$alamat}</li>
            </ul>
            <h3 style='color: #005A9C;'>Detail Qurban</h3>
            <ul>
                <li><strong>Layanan:</strong> {$layanan}</li>
                <li><strong>Kebutuhan:</strong> {$kebutuhan}</li>
                <li><strong>Estimasi Harga:</strong> {$harga}</li>
            </ul>
            <hr>
            <p><em>Email ini dikirim otomatis oleh Sistem Form BJB x NusaQu.</em></p>
        ";

        $this->email->from('nusaquindonesia@gmail.com', 'Sistem NusaQu');
        $this->email->to($admin_email);
        $this->email->subject('Registrasi Baru: ' . $namaLengkap);
        $this->email->message($admin_message);
        $this->email->send();

        // --- B. KIRIM EMAIL KONFIRMASI KE USER (JIKA ADA EMAILNYA) ---
        if (!empty($email)) {
            $this->email->clear(TRUE); // Reset state email
            $this->email->from('nusaquindonesia@gmail.com', 'Sistem NusaQu');
            $this->email->to($email);
            $this->email->subject('Konfirmasi Registrasi Tabungan Qurban - NusaQu x Bank BJB');
            
            $user_message = 'Halo <b>' . $namaLengkap . '</b>,<br><br>
                            Terima kasih, pendaftaran Tabungan Qurban 2026/2027 Anda telah kami terima.<br>
                            Tim kami akan segera menghubungi Anda melalui WhatsApp.<br><br>
                            Salam,<br>NusaQu Indonesia';
            $this->email->message($user_message);
            $this->email->send();
        }

        // 2. Kirim Response JSON ke View
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Email notifikasi berhasil dikirim.'
        ]);
    }
}