<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SistemPengiriman extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('SistemPengiriman_model');

        $public_methods = array('landing', 'pantau', 'pantau_detail', 'lihat_foto');
        $current_method = $this->router->fetch_method();

        if (!in_array($current_method, $public_methods, TRUE) && !$this->session->userdata('pengiriman_logged_in')) {
            if ($this->input->is_ajax_request()) {
                $this->output
                    ->set_status_header(401)
                    ->set_content_type('application/json')
                    ->set_output(json_encode(array('status' => 'unauthorized', 'message' => 'Silakan login terlebih dahulu.')));
                exit;
            }

            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu!');
            redirect('sistem-pengiriman/landing');
        }
    }
    
    public function landing() {
        if ($this->session->userdata('pengiriman_logged_in')) {
            redirect('sistem-pengiriman/index');
        }
        $this->load->view('sistem-pengiriman/landingpage');
    }
    
    public function index() {
        if (!$this->session->userdata('pengiriman_logged_in')) {
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu!');
            redirect('sistem-pengiriman/landing');
        }

        $data['title'] = "Sistem Pengiriman - nusaQu";
        
        $data['provinsi']    = $this->SistemPengiriman_model->get_provinsi();
        $data['mitrabisnis'] = $this->SistemPengiriman_model->get_mitrabisnis();
        $data['drivers']     = $this->SistemPengiriman_model->get_drivers();
        $data['produk_siap_kirim'] = $this->SistemPengiriman_model->get_hewan_siap_kirim();
        $data['surat_jalan'] = $this->SistemPengiriman_model->get_surat_jalan();
        
        $data['provinsi_filter']  = $this->SistemPengiriman_model->get_provinsi_used();
        $data['kabupaten_filter'] = $this->SistemPengiriman_model->get_kabupaten_used();
        $data['kecamatan_filter'] = $this->SistemPengiriman_model->get_kecamatan_used();
        $data['kelurahan_filter'] = $this->SistemPengiriman_model->get_kelurahan_used();

        $data['list_alamat'] = $this->SistemPengiriman_model->get_list_alamat();
        $data['list_pasangan'] = $this->SistemPengiriman_model->get_list_alamat_kirim();
        $data['list_pengiriman'] = $this->SistemPengiriman_model->get_list_pengiriman_full();
        
        $this->load->view('sistem-pengiriman/index', $data);
    }
    
    public function alamat() {
        $data['provinsi'] = $this->db->get('tabel_provinsi')->result(); // Sesuaikan query Anda
        
        $this->load->view('layout/header');
        $this->load->view('pengiriman/v_alamat', $data);
        $this->load->view('layout/footer');
    }

    public function alamat_kirim() {
        $data['mitrabisnis'] = $this->db->get('mitra_bisnis')->result();
        $this->load->view('layout/header');
        $this->load->view('pengiriman/v_alamat_kirim', $data);
        $this->load->view('layout/footer');
    }

    public function detail($kode) {
        $data['title'] = "Detail Pengiriman - " . $kode;
        $data['suratjalan'] = $this->SistemPengiriman_model->get_detail_sj($kode);
        $data['pengiriman'] = $this->SistemPengiriman_model->get_detail_pengiriman($kode);
        $data['sapisj']     = $this->SistemPengiriman_model->get_sapi_sj($kode);
        $data['products']   = $this->SistemPengiriman_model->get_hewan_siap_kirim();

        if(!$data['suratjalan']) { redirect('sistem-pengiriman'); }
        $this->load->view('sistem-pengiriman/detail', $data);
    }
    
    public function detail_sj($kode) {
        $data['title'] = "Detail Surat Jalan - " . $kode;
        $data['suratjalan'] = $this->SistemPengiriman_model->get_detail_sj($kode);
        $data['sapisj']     = $this->SistemPengiriman_model->get_sapi_sj($kode);

        if(!$data['suratjalan']) { redirect('sistem-pengiriman'); }
        $this->load->view('sistem-pengiriman/detailsj', $data);
    }
    
    // ==========================================
    // ENDPOINT DATATABLES: ALAMAT CUSTOMER
    // ==========================================
    public function ajax_list_alamat() {
        header('Content-Type: application/json');
        
        // 1. Panggil data DARI MODEL (Sudah ada limit & offset dari DataTables)
        $list = $this->SistemPengiriman_model->get_datatables_alamat();
        
        $data = array();
        // 2. Mulai nomor urut dari offset $_POST['start']
        $no = isset($_POST['start']) ? $_POST['start'] : 0; 
        
        $tgl_map = [1=>'H-7', 2=>'H-6', 3=>'H-5', 4=>'H-4', 5=>'H-3', 6=>'H-2', 7=>'H-1', 8=>'Hari H', 9=>'H+1', 10=>'H+2', 11=>'H+3'];
    
        foreach ($list as $al) {
            $no++;
            $row = array();
            
            $t_str = isset($tgl_map[$al->tanggal_kirim]) ? $tgl_map[$al->tanggal_kirim] : '-';
            $s_str = ($al->sesi_kirim == 1) ? 'Sesi 1' : (($al->sesi_kirim == 2) ? 'Sesi 2' : '-');
            
            $btn_action = '
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-sm btn-outline-warning rounded-pill px-2 shadow-sm" onclick="editAlamatModal('.$al->id_alamat.', this)" title="Edit">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2 shadow-sm" onclick="hapusAlamat('.$al->id_alamat.', this)" title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            ';
                    
            $row[] = $no;
            $row[] = !empty($al->nama_customer) ? '<span class="fw-bold">' . $al->nama_customer . '</span>' : '-';
            $row[] = isset($al->no_customer) ? $al->no_customer : '-';
            $row[] = !empty($al->nama_penerima) ? '<span class="fw-bold">' . $al->nama_penerima . '</span>' : '-';
            $row[] = isset($al->no_penerima) ? $al->no_penerima : '-';
            $row[] = '<div style="min-width: 250px; white-space: normal;">'.(isset($al->alamat_lengkap) ? $al->alamat_lengkap : '').'</div>';
            $row[] = isset($al->nama_provinsi) ? $al->nama_provinsi : '-';
            $row[] = isset($al->nama_kota) ? $al->nama_kota : '-';
            $row[] = isset($al->nama_kecamatan) ? $al->nama_kecamatan : '-';
            $row[] = isset($al->nama_kelurahan) ? $al->nama_kelurahan : '-';
            $row[] = isset($al->kode_pos) ? $al->kode_pos : '-';
            $row[] = '<span class="badge bg-info text-dark">'.$t_str.'</span>';
            $row[] = $s_str;
            $row[] = '<div class="text-center">'.$btn_action.'</div>';
    
            $data[] = $row;
        }
    
        // 3. Return JSON dengan format yang diminta DataTables Server-Side
        $output = array(
            "draw"            => isset($_POST['draw']) ? $_POST['draw'] : 0,
            "recordsTotal"    => $this->SistemPengiriman_model->count_all_alamat(),
            "recordsFiltered" => $this->SistemPengiriman_model->count_filtered_alamat(),
            "data"            => $data,
        );
        echo json_encode($output);
    }

    // ==========================================
    // ENDPOINT DATATABLES: ALAMAT KIRIM (PASANGAN)
    // ==========================================
    public function ajax_list_pasangan() {
        header('Content-Type: application/json');
        
        // Panggil dari Model
        $list = $this->SistemPengiriman_model->get_datatables_pasangan();
        
        $data = array();
        $no = isset($_POST['start']) ? $_POST['start'] : 0;
        $tgl_map = [1=>'H-7', 2=>'H-6', 3=>'H-5', 4=>'H-4', 5=>'H-3', 6=>'H-2', 7=>'H-1', 8=>'Hari H', 9=>'H+1', 10=>'H+2', 11=>'H+3'];
    
        foreach ($list as $ps) {
            $no++;
            $row = array();
            
            $t_str = isset($tgl_map[$ps->tanggal_kirim]) ? $tgl_map[$ps->tanggal_kirim] : '-';
            $s_str = ($ps->sesi_kirim == 1) ? 'Sesi 1' : (($ps->sesi_kirim == 2) ? 'Sesi 2' : '-');
            $kandang = !empty($ps->nama_kandang) ? $ps->nama_kandang : 'Kandang Belum Ditentukan';
    
            $val_tgl = isset($ps->tanggal_kirim) && $ps->tanggal_kirim != '' ? $ps->tanggal_kirim : 0;
            $val_sesi = isset($ps->sesi_kirim) && $ps->sesi_kirim != '' ? $ps->sesi_kirim : '';
    
            $row[] = '<div class="text-center"><input type="checkbox" class="form-check-input chk-hewan" style="transform: scale(1.3);" value="'.(isset($ps->id_product) ? $ps->id_product : '').'" data-tgl="'.$val_tgl.'" data-sesi="'.$val_sesi.'"></div>';
            $row[] = $no;
            $row[] = '<span class="badge bg-primary">'.(isset($ps->kode_unik) ? $ps->kode_unik : '').'</span>';
            $row[] = '<span class="badge bg-success"><i class="fas fa-home me-1"></i>'.$kandang.'</span>';
            $row[] = isset($ps->bobot) ? $ps->bobot . ' Kg' : '-'; 
            $row[] = '<span class="fw-bold">'.(isset($ps->nama_customer) ? $ps->nama_customer : '-').'</span>';
            $row[] = isset($ps->no_penerima) ? $ps->no_penerima : '-';
            $row[] = '<div style="min-width: 250px; white-space: normal;">'.(isset($ps->alamat_lengkap) ? $ps->alamat_lengkap : '').'</div>';
            $row[] = isset($ps->nama_provinsi) ? $ps->nama_provinsi : '-';
            $row[] = isset($ps->nama_kota) ? $ps->nama_kota : '-';
            $row[] = isset($ps->nama_kecamatan) ? $ps->nama_kecamatan : '-';
            $row[] = isset($ps->nama_kelurahan) ? $ps->nama_kelurahan : '-';
            $row[] = isset($ps->gmap) ? $ps->gmap : '-';
            $row[] = isset($ps->kode_pos) ? $ps->kode_pos : '-';
            $row[] = '<span class="badge bg-info text-dark">'.$t_str.'</span>';
            $row[] = $s_str;
            
            $btn_action = '
                <div class="d-flex justify-content-center gap-1">
                    <button type="button" class="btn btn-sm btn-outline-warning rounded-pill px-2 shadow-sm" onclick="editAlamatKirim('.$ps->id_alamatproduk.', this)" title="Edit">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2 shadow-sm" onclick="hapusAlamatKirim('.$ps->id_alamatproduk.', this)" title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            ';
            $row[] = '<div class="text-center">'.$btn_action.'</div>';
    
            $data[] = $row;
        }
    
        $output = array(
            "draw"            => isset($_POST['draw']) ? $_POST['draw'] : 0,
            "recordsTotal"    => $this->SistemPengiriman_model->count_all_pasangan(),
            "recordsFiltered" => $this->SistemPengiriman_model->count_filtered_pasangan(),
            "data"            => $data,
        );
        echo json_encode($output);
    }
    
    // ==========================================
    // ENDPOINT DATATABLES: SURAT JALAN
    // ==========================================
    public function ajax_list_suratjalan() {
        header('Content-Type: application/json'); 
        
        $this->db->from('surat_jalan');
        if($this->input->post('id_mitra')) {
            $this->db->where('surat_jalan.posisi_suratjalan', $this->input->post('id_mitra'));
        }
        $this->db->order_by('surat_jalan.id_suratjalan', 'DESC');
        $list = $this->db->get()->result();
        
        $data = array();
    
        foreach ($list as $sj) {
            $row = array();
            
            $status = isset($sj->statussj) ? $sj->statussj : 0;
            if($status == 0) { $badge = '<span class="badge bg-danger px-3 py-2 rounded-pill"><i class="fas fa-clock me-1"></i> Belum Dikirim</span>'; } 
            elseif($status == 1) { $badge = '<span class="badge bg-warning px-3 py-2 rounded-pill"><i class="fas fa-truck-fast me-1"></i> Persiapan Dikirim</span>'; } 
            elseif($status == 2) { $badge = '<span class="badge bg-primary px-3 py-2 rounded-pill"><i class="fas fa-check-circle me-1"></i> Sudah Dikirim</span>'; } 
            elseif($status == 3) { $badge = '<span class="badge bg-success px-3 py-2 rounded-pill"><i class="fas fa-check-circle me-1"></i> Terkirim</span>'; } 
            else { $badge = '<span class="badge bg-secondary px-3 py-2 rounded-pill">Draft</span>'; }
    
            $btn_action = '<div class="d-flex justify-content-center gap-1">
                                <button type="button" class="btn btn-sm btn-outline-warning rounded-pill px-2" title="Edit SJ" onclick="editSJ(\''.$sj->kode_suratjalan.'\', \''.$sj->posisi_suratjalan.'\')"><i class="fas fa-edit"></i></button>
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2" title="Hapus SJ" onclick="hapusSJ(\''.$sj->kode_suratjalan.'\', this)"><i class="fas fa-trash"></i></button>
                                <a href="'.base_url('sistem-pengiriman/detail_sj/'.$sj->kode_suratjalan).'" class="btn btn-sm btn-outline-primary rounded-pill fw-bold px-3"><i class="fas fa-file-invoice me-1"></i> Detail</a>
                           </div>';
    
            $row[] = $sj->posisi_suratjalan; // ID Mitra polos tanpa d-none wrapper karena dihandle native oleh DataTables
            $row[] = '<span class="fw-bold text-dark">'.$sj->kode_suratjalan.'</span>';
            $row[] = 'H-'.(8 - $sj->srtgl_kirim).' | Sesi '.$sj->srsesi_kirim;
            $row[] = '<div style="min-width: 150px; white-space: normal;" class="small text-muted">'.(isset($sj->keterangansj) ? $sj->keterangansj : '-').'</div>';
            $row[] = '<div class="text-center">'.$badge.'</div>';
            $row[] = $btn_action;
    
            $data[] = $row;
        }
    
        echo json_encode(array("data" => $data));
    }
    
    // ==========================================
    // ENDPOINT DATATABLES: DATA PENGIRIMAN
    // ==========================================
    public function ajax_list_pengiriman() {
        header('Content-Type: application/json'); 
        
        $this->db->select('pengiriman.*, driver.nama_driver, driver.plat_nomor, surat_jalan.srtgl_kirim, surat_jalan.srsesi_kirim');
        $this->db->from('pengiriman');
        $this->db->join('driver', 'pengiriman.id_driver = driver.id_driver', 'left');
        $this->db->join('surat_jalan', 'pengiriman.kode_suratjalan = surat_jalan.kode_suratjalan', 'left');
        $this->db->group_by('pengiriman.id_pengiriman');
        $this->db->order_by('pengiriman.id_pengiriman', 'DESC');
        $list = $this->db->get()->result();
        
        $data = array();
    
        foreach ($list as $pg) {
            $row = array();
    
            $kode_sj = isset($pg->kode_suratjalan) ? $pg->kode_suratjalan : '';
            $nama_drv = isset($pg->nama_driver) ? $pg->nama_driver : '-';
            $plat = isset($pg->plat_nomor) ? $pg->plat_nomor : '-';
            $tgl = isset($pg->srtgl_kirim) ? (8 - $pg->srtgl_kirim) : '';
            $sesi = isset($pg->srsesi_kirim) ? $pg->srsesi_kirim : '';
    
            $muatan_data = $this->SistemPengiriman_model->get_sapi_sj($kode_sj);
            $list_hewan = '';
            $list_customer = '';
            
            if(!empty($muatan_data)) {
                foreach($muatan_data as $m) {
                    $nama_cust = !empty($m->nama_customer) ? $m->nama_customer : '-';
                    $list_hewan .= '<span class="badge bg-light border text-primary mb-1 d-block text-start">'.$m->kode_unik.'</span>';
                    $list_customer .= '<span class="badge bg-light border text-dark mb-1 d-block text-start"><i class="fas fa-user me-1 text-muted"></i>'.$nama_cust.'</span>';
                }
            } else {
                $list_hewan = '<span class="text-muted small"><i>Kosong</i></span>';
                $list_customer = '<span class="text-muted small"><i>Kosong</i></span>';
            }
    
            $sj_db = $this->db->get_where('surat_jalan', ['kode_suratjalan' => $kode_sj])->row();
            
            if (!$sj_db || $sj_db->statussj === null || $sj_db->statussj === "") {
                $badge_status = "<span class='badge bg-danger text-light px-3 py-2 rounded-pill'> <i class='fas fa-times-circle me-1'></i> Belum Ada Surat jalan </span>";
            } else {
                $st = $sj_db->statussj;
                if ($st == 1) {
                    $badge_status = "<span class='badge bg-primary text-light px-3 py-2 rounded-pill'> <i class='fas fa-box me-1'></i> Persiapan Dikirim </span>";
                } else if ($st == 2) {
                    $badge_status = "<span class='badge bg-info text-light px-3 py-2 rounded-pill'> <i class='fas fa-truck me-1'></i> Proses kirim </span>";
                } else if ($st == 3) {
                    $badge_status = "<span class='badge bg-success text-light px-3 py-2 rounded-pill'> <i class='fas fa-check-double me-1'></i> Terkirim </span>";
                } else {
                    $badge_status = "<span class='badge bg-warning text-dark px-3 py-2 rounded-pill'> <i class='fas fa-file-alt me-1'></i> Sudah Ada Surat Jalan </span>";
                }
            }
    
            $btn_detail = '<a href="'.base_url('sistem-pengiriman/detail/'.$kode_sj).'" class="btn btn-sm btn-outline-danger rounded-pill fw-bold px-3">
                                <i class="fas fa-satellite-dish me-1"></i> Pantau
                           </a>';
    
            $row[] = '<span class="fw-bold text-danger">'.$kode_sj.'</span>';
            $row[] = '<span class="fw-bold text-dark">'.$nama_drv.'</span><br><span class="badge border border-dark text-dark mt-1">'.$plat.'</span>';
            $row[] = '<span class="small">H-'.$tgl.' | Sesi '.$sesi.'</span>';
            $row[] = '<div style="white-space: normal;">'.$list_hewan.'</div>';
            $row[] = '<div style="white-space: normal;">'.$list_customer.'</div>';
            $row[] = '<div class="text-center">'.$badge_status.'</div>';
            $row[] = '<div class="text-center">'.$btn_detail.'</div>';
    
            $data[] = $row;
        }
    
        echo json_encode(array("data" => $data));
    }

    // ==========================================
    // ENDPOINT SELECT2: CARI CUSTOMER
    // ==========================================
    public function ajax_select2_customer() {
        header('Content-Type: application/json'); // PENTING
        $keyword = $this->input->get('q'); 
        
        if (!empty($keyword)) {
            $data = $this->SistemPengiriman_model->search_customers($keyword);
            echo json_encode($data);
        } else {
            echo json_encode([]);
        }
    }
    
    // ==========================================
    // ENDPOINT SELECT2: CARI SURAT JALAN
    // ==========================================
    public function ajax_select2_suratjalan() {
        header('Content-Type: application/json'); // PENTING
        $keyword = $this->input->get('q');
        if (!empty($keyword)) {
            $data = $this->SistemPengiriman_model->search_suratjalan($keyword);
            echo json_encode($data);
        } else { 
            echo json_encode([]); 
        }
    }

    // Fungsi Tambah Data (Dengan Fast Track yang Disempurnakan)
    public function createalamat() {
        $id_customer = $this->input->post('id_customer', TRUE);
        
        $data = array(
            'id_customer'    => $id_customer,
            'alamat_lengkap' => $this->input->post('alamat_lengkap',TRUE),
            'provinsi'       => $this->input->post('provinsi',TRUE),
            'kota'           => $this->input->post('kabupaten',TRUE),
            'kecamatan'      => $this->input->post('kecamatan',TRUE),
            'kelurahan'      => $this->input->post('kelurahan',TRUE),
            'kode_pos'       => $this->input->post('kode_pos',TRUE),
            'gmap'           => $this->input->post('gmap',TRUE),
            'nama_penerima'  => $this->input->post('nama_penerima',TRUE),
            'no_penerima'    => $this->input->post('no_penerima',TRUE),
            'nama_penerima2' => !empty($this->input->post('nama_penerima2')) ? $this->input->post('nama_penerima2', TRUE) : "",
            'nama_penerima3' => !empty($this->input->post('nama_penerima3')) ? $this->input->post('nama_penerima3', TRUE) : "",
            'no_penerima2'   => !empty($this->input->post('no_penerima2')) ? $this->input->post('no_penerima2', TRUE) : "",
            'no_penerima3'   => !empty($this->input->post('no_penerima3')) ? $this->input->post('no_penerima3', TRUE) : "",
            'tanggal_kirim'  => $this->input->post('tanggal_kirim',TRUE),
            'sesi_kirim'     => $this->input->post('sesi_kirim',TRUE),
            'sertifikat'     => $this->input->post('sertifikat',TRUE),
            'catatan'        => $this->input->post('catatan',TRUE),
            'keadaan'        => $this->input->post('keadaan',TRUE)
        );
        
        $id_alamat_baru = $this->SistemPengiriman_model->insert_alamat($data);
        
        $produkList = $this->input->post('id_product'); 
        
        if (!empty($produkList) && $id_alamat_baru) {
            foreach ($produkList as $id_product) {
                $data_kirim = array(
                    'id_alamat'   => $id_alamat_baru, 
                    'id_product'  => $id_product, 
                    'id_customer' => $id_customer
                );
                $this->SistemPengiriman_model->insert_alamatkirim($data_kirim);
            }
            $this->session->set_flashdata('success', 'Fast Track Berhasil! Alamat disimpan dan Hewan langsung ditautkan.');
        } else {
            $this->session->set_flashdata('success', 'Data Alamat Customer berhasil disimpan.');
        }
        
        redirect('sistem-pengiriman');
    }
    
    // Fungsi Edit Data via Modal
    public function load_modal_edit($id) {
        $data['alamat'] = $this->SistemPengiriman_model->edit_alamat($id)->row();
        $data['provinsi'] = $this->SistemPengiriman_model->get_provinsi();

        $this->load->view('sistem-pengiriman/edit_alamat_customer', $data);
    }

    public function update_alamat_aksi() {
        $id_alamat = $this->input->post('id_alamat');
        
        $data = array(
            'alamat_lengkap' => $this->input->post('alamat'),
            'provinsi'       => $this->input->post('provinsi'),
            'kota'           => $this->input->post('kota'),
            'kecamatan'      => $this->input->post('kecamatan'),
            'kelurahan'      => $this->input->post('kelurahan'),
            'kode_pos'       => $this->input->post('kode_pos'),
            'gmap'           => $this->input->post('gmap'),
            'tanggal_kirim'  => $this->input->post('tanggal_kirim'),
            'sesi_kirim'     => $this->input->post('sesi_kirim'),
            'nama_penerima'  => $this->input->post('nama_penerima'),
            'no_penerima'    => $this->input->post('no_penerima'),
            'nama_penerima2' => $this->input->post('nama_penerima2'),
            'no_penerima2'   => $this->input->post('no_penerima2'),
            'nama_penerima3' => $this->input->post('nama_penerima3'),
            'no_penerima3'   => $this->input->post('no_penerima3'),
            'sertifikat'     => $this->input->post('sertifikat'),
            'keadaan'        => $this->input->post('keadaan'),
            'catatan'        => $this->input->post('catatan')
        );

        $this->SistemPengiriman_model->update_alamat($id_alamat, $data);
        $this->session->set_flashdata('success', 'Data Alamat Customer berhasil diperbarui.');
        
        redirect('sistem-pengiriman'); 
    }
    
    public function edit_alamat($id) {
        $data = array(
            'user' => $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array(),
            'title' => 'Edit Alamat Customer',
            'alamat' => $this->SistemPengiriman_model->edit_alamat($id)->row(),
            'provinsi' => $this->SistemPengiriman_model->get_provinsi()
        );

        if (!$data['alamat']) {
            redirect('sistem-pengiriman');
        }

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/edit_alamat', $data);
        $this->load->view('templates/admin_footer');
    }
    
    // Fungsi Hapus via AJAX
    public function delete_alamat() {
        header('Content-Type: application/json'); // PENTING
        $id_alamat = $this->input->post('id_alamat');
        
        if ($id_alamat) {
            $hapus = $this->SistemPengiriman_model->delete_alamat($id_alamat);
            
            if ($hapus) {
                echo json_encode(['status' => 'success', 'message' => 'Data alamat berhasil dihapus!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data di database.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'ID Alamat tidak ditemukan.']);
        }
    }
    
    public function delete_alamatkirim() {
        $id = $this->input->post('id_alamatproduk');
        if($this->SistemPengiriman_model->delete_alamatkirim($id)) {
            echo json_encode(['status' => 'success', 'message' => 'Alamat kirim dihapus!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data.']);
        }
    }
    
    // ==========================================
    // ENDPOINT UPDATE & DELETE SURAT JALAN
    // ==========================================

    public function delete_sj_ajax() {
        header('Content-Type: application/json');
        $kode = $this->input->post('kode_suratjalan', TRUE);
        
        if($this->SistemPengiriman_model->delete_suratjalan($kode)) {
            echo json_encode(['status' => 'success', 'message' => 'Surat Jalan berhasil dihapus. Sapi kembali ke form Alamat Kirim!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus Surat Jalan.']);
        }
    }

    public function get_edit_sj_modal() 
    {
        header('Content-Type: application/json');
        $kode = $this->input->post('kode_suratjalan', TRUE);
        
        // Kita panggil model dengan logic customer-filter yang baru
        $sj = $this->SistemPengiriman_model->get_sj_with_items($kode);
        $hewan_tersedia = $this->SistemPengiriman_model->get_hewan_for_edit_sj($kode);
        
        if($sj) {
            echo json_encode(['status' => 'success', 'sj' => $sj, 'hewan' => $hewan_tersedia]);
        } else {
            echo json_encode(['status' => 'error']);
        }
    }

    public function update_suratjalan() {
        $kode_suratjalan = $this->input->post('kode_suratjalan', TRUE);
        $srtgl_kirim  = $this->input->post('srtgl_kirim', TRUE);
        $srsesi_kirim = $this->input->post('srsesi_kirim', TRUE);
        $keterangansj = $this->input->post('keterangansj', TRUE);
        $produkList   = $this->input->post('id_product'); 
        
        // 1. Update Info Dasar SJ
        $data_sj = array(
            'srtgl_kirim' => $srtgl_kirim,
            'srsesi_kirim' => $srsesi_kirim,
            'keterangansj' => $keterangansj
        );
        $this->SistemPengiriman_model->update_status_surat_jalan($kode_suratjalan, $data_sj);
        
        // 2. Kosongkan semua sapi di SJ ini untuk di-refresh
        $this->db->where('kode_suratjalan', $kode_suratjalan)->delete('item_suratjalan');
        
        // 3. Masukkan sapi-sapi terbaru hasil Editan/Tukaran
        if (!empty($produkList)) {
            foreach ($produkList as $id_product) {
                $this->SistemPengiriman_model->insert_item_suratjalan([
                    'kode_suratjalan' => $kode_suratjalan, 
                    'id_product' => $id_product
                ]);
            }
        }
        
        $this->session->set_flashdata('success', 'Surat Jalan ('.$kode_suratjalan.') berhasil diperbarui!');
        redirect('sistem-pengiriman');
    }

    public function createalamatkirim() {
        $id_alamat   = $this->input->post('id_alamat', TRUE);
        $id_customer = $this->input->post('id_customer', TRUE);
        $produkList  = $this->input->post('id_product'); 
        if (!empty($produkList)) {
            foreach ($produkList as $id_product) {
                $data = array('id_alamat' => $id_alamat, 'id_product' => $id_product, 'id_customer' => $id_customer);
                $this->SistemPengiriman_model->insert_alamatkirim($data);
            }
        }
        $this->session->set_flashdata('success', 'Hewan berhasil dipasangkan ke Alamat!');
        redirect('sistem-pengiriman');
    }
    
    public function get_edit_alamatkirim() {
        header('Content-Type: application/json');
        $id = $this->input->post('id_alamatproduk', TRUE);
        
        $data = $this->db->select('ap.*, p.kode_unik, p.jenis_produk, c.nama_customer, c.no_customer')
                         ->from('alamat_produk3 ap')
                         ->join('product p', 'ap.id_product = p.id_product', 'left')
                         ->join('customer c', 'ap.id_customer = c.id_customer', 'left')
                         ->where('ap.id_alamatproduk', $id)
                         ->get()->row();
                         
        if($data) {
            $addresses = $this->db->get_where('alamat', ['id_customer' => $data->id_customer])->result();
            echo json_encode(['status' => 'success', 'data' => $data, 'addresses' => $addresses]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
        }
    }

    public function update_alamatkirim_aksi() {
        $id_alamatproduk = $this->input->post('id_alamatproduk', TRUE);
        $id_customer = $this->input->post('id_customer', TRUE);
        $id_alamat   = $this->input->post('id_alamat', TRUE);
        $id_product  = $this->input->post('id_product', TRUE);

        if($id_alamatproduk && $id_alamat && $id_product) {
            $data = array(
                'id_customer' => $id_customer,
                'id_alamat'   => $id_alamat,
                'id_product'  => $id_product
            );
            $this->db->where('id_alamatproduk', $id_alamatproduk)->update('alamat_produk3', $data);
            $this->session->set_flashdata('success', 'Data Alamat Kirim berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui, data tidak lengkap!');
        }
        redirect('sistem-pengiriman');
    }

    public function createsuratjalan() {
        date_default_timezone_set('Asia/Jakarta');
        $posisi_suratjalan = $this->input->post('posisi_suratjalan', TRUE);
        switch ($posisi_suratjalan) {
            case '2': $kode_prefix = 'T'; break; 
            case '6': $kode_prefix = 'M'; break; 
            case '7': $kode_prefix = 'C'; break;
            case '8': $kode_prefix = 'S'; break; 
            case '9': $kode_prefix = 'B'; break;
            case '10': $kode_prefix = 'BK'; break;
            case '11': $kode_prefix = 'K'; break;
            case '12': $kode_prefix = 'J'; break;
            default:  $kode_prefix = 'X'; break;
        }
        $start_pos = strlen("SQ-" . $kode_prefix) + 1;

        $sql = "SELECT MAX(CAST(SUBSTRING(kode_suratjalan, $start_pos) AS UNSIGNED)) AS max_kode FROM surat_jalan WHERE kode_suratjalan LIKE 'SQ-$kode_prefix%'";
        $query = $this->db->query($sql);
        $n = ($query->num_rows() > 0 && $query->row()->max_kode != null) ? ((int)$query->row()->max_kode) + 1 : 1;
        $kode_suratjalan2 = "SQ-" . $kode_prefix . sprintf("%'.03d", $n);
        $srtgl_kirim  = $this->input->post('srtgl_kirim',TRUE);
        $srsesi_kirim = $this->input->post('srsesi_kirim',TRUE);
        $keterangansj = $this->input->post('keterangansj',TRUE);

        $sql_urut = "SELECT MAX(no_urut) AS max_urut FROM surat_jalan WHERE posisi_suratjalan = ? AND srtgl_kirim = ? AND srsesi_kirim = ?";
        $query_urut = $this->db->query($sql_urut, array($posisi_suratjalan, $srtgl_kirim, $srsesi_kirim));
        $no_urut = ($query_urut->num_rows() > 0 && $query_urut->row()->max_urut != null) ? ((int)$query_urut->row()->max_urut) + 1 : 1;

        $data = array(
            'kode_suratjalan' => $kode_suratjalan2, 'srtgl_kirim' => $srtgl_kirim, 'srsesi_kirim' => $srsesi_kirim,
            'keterangansj' => $keterangansj, 'no_urut' => $no_urut, 'posisi_suratjalan' => $posisi_suratjalan,
        );
        $this->SistemPengiriman_model->insert_suratjalan($data);
        $this->session->set_flashdata('success', 'Surat Jalan Berhasil Dibuat!');
        redirect('sistem-pengiriman');
    }

    public function createdetsuratjalan() {
        date_default_timezone_set('Asia/Jakarta');
        $kode_suratjalan = $this->input->post('kode_suratjalan', TRUE);
        $produkList      = $this->input->post('id_product'); 

        if (!empty($produkList)) {
            $notif_data = array(); // Keranjang untuk menampung grup pesan WA

            foreach ($produkList as $id_product) {
                // 1. Simpan ke Database
                $data = array('kode_suratjalan' => $kode_suratjalan, 'id_product' => $id_product);
                $this->SistemPengiriman_model->insert_item_suratjalan($data);
                
                // 2. Tarik Data Sapi beserta No Penerima & No Customer
                $sapi = $this->db->query("SELECT p.kode_unik, p.jenis_produk, a.nama_penerima, a.no_penerima, c.nama_customer, c.no_customer 
                                          FROM alamat_produk3 ap 
                                          JOIN product p ON ap.id_product = p.id_product 
                                          LEFT JOIN alamat a ON ap.id_alamat = a.id_alamat 
                                          LEFT JOIN customer c ON ap.id_customer = c.id_customer 
                                          WHERE ap.id_product = '$id_product'")->row();

                if($sapi) {
                    $kode_hewan = $sapi->kode_unik; // Cukup Kode Unik saja, atau tambah: . " (" . ucwords($sapi->jenis_produk) . ")"
                    
                    // Siapkan target nomor (Penerima & Pembeli)
                    $targets = [];
                    if(!empty($sapi->no_customer)) $targets[$sapi->no_customer] = $sapi->nama_customer;
                    if(!empty($sapi->no_penerima)) $targets[$sapi->no_penerima] = $sapi->nama_penerima;

                    // 3. Kelompokkan berdasarkan nomor telepon
                    foreach($targets as $no_hp => $nama) {
                        // Bersihkan spasi/strip dari nomor HP agar jadi kunci unik
                        $clean_no = preg_replace('/[^0-9]/', '', $no_hp);
                        if(empty($clean_no)) continue;

                        if(!isset($notif_data[$clean_no])) {
                            $notif_data[$clean_no] = [
                                'nama' => $nama,
                                'hewan' => [] // Array kosong untuk menampung banyak hewan
                            ];
                        }
                        
                        // Masukkan kode hewan ke nomor ini jika belum ada
                        if (!in_array($kode_hewan, $notif_data[$clean_no]['hewan'])) {
                            $notif_data[$clean_no]['hewan'][] = $kode_hewan;
                        }
                    }
                }
            }

            // 4. Eksekusi Pengiriman WA (Hanya 1 Pesan per Nomor HP)
            foreach ($notif_data as $no_hp => $data_pesan) {
                $nama = $data_pesan['nama'];
                // Gabungkan daftar hewan jadi teks (misal: "NQ190, NQ191, NQ192")
                $list_hewan = implode(", ", $data_pesan['hewan']); 
                
                $link_memberarea = "https://app.nusaqu.id/";
                $link_pantau = "https://app.nusaqu.id/pengiriman";
                $no_cs = "085810295575";
                $pesan = "*(Pesan Otomatis) Pemberitahuan Surat Jalan Pengiriman Hewan Qurban nusaQu*\n\nAssalamu’alaikum Warahmatullahi Wabarakatuh,\nYth. Bapak/Ibu *".$nama."*,\n\nAlhamdulillah, hewan qurban Anda dengan Kode *".$list_hewan."* telah masuk ke dalam Surat Jalan nusaQu (Kode SJ: *".$kode_suratjalan."*). Pembentukan Surat Jalan ini adalah bentuk persiapan kami untuk pengiriman hewan qurban.\n\nKami akan menginformasikan kembali jika armada pengiriman sudah ditugaskan untuk berangkat ke lokasi Anda.\n\nUntuk pengecekan lebih lanjut bisa melalui member area ".$link_memberarea." atau ".$link_pantau." Dan Jika ada informasi lebih lanjut silahkan informasikan ke CS kami di nomor berikut ".$no_cs.".\n\nHormat Kami, \n*Tim Pengiriman nusaQu Indonesia*";
                
                $this->_send_watzap($no_hp, $pesan, '1. Buat Surat Jalan');
            }

            $this->session->set_flashdata('success', 'Hewan berhasil dimasukkan ke Muatan SJ & Notif WA Berhasil Terkirim!');
        }
        redirect('sistem-pengiriman/detail/'.$kode_suratjalan);
    }
    
    public function create_bulk_sj() {
        date_default_timezone_set('Asia/Jakarta');
        
        $produkList = $this->input->post('id_product'); 
        
        if (empty($produkList)) {
            $this->session->set_flashdata('error', 'Pilih minimal 1 hewan terlebih dahulu!');
            redirect('sistem-pengiriman');
        }
    
        $posisi_suratjalan = $this->input->post('posisi_suratjalan', TRUE);
        $srtgl_kirim  = $this->input->post('srtgl_kirim',TRUE);
        $srsesi_kirim = $this->input->post('srsesi_kirim',TRUE);
        $keterangansj = $this->input->post('keterangansj',TRUE);
    
        switch ($posisi_suratjalan) {
            case '2': $kode_prefix = 'T'; break; 
            case '6': $kode_prefix = 'M'; break; 
            case '7': $kode_prefix = 'C'; break;
            case '8': $kode_prefix = 'S'; break; 
            case '9': $kode_prefix = 'B'; break;
            case '10': $kode_prefix = 'BK'; break;
            case '11': $kode_prefix = 'K'; break;
            case '12': $kode_prefix = 'J'; break;
            default:  $kode_prefix = 'X'; break;
        }
        $start_pos = strlen("SQ-" . $kode_prefix) + 1;

        $sql = "SELECT MAX(CAST(SUBSTRING(kode_suratjalan, $start_pos) AS UNSIGNED)) AS max_kode FROM surat_jalan WHERE kode_suratjalan LIKE 'SQ-$kode_prefix%'";
        $query = $this->db->query($sql);
        $n = ($query->num_rows() > 0 && $query->row()->max_kode != null) ? ((int)$query->row()->max_kode) + 1 : 1;
        $kode_suratjalan2 = "SQ-" . $kode_prefix . sprintf("%'.03d", $n);
    
        $sql_urut = "SELECT MAX(no_urut) AS max_urut FROM surat_jalan WHERE posisi_suratjalan = ? AND srtgl_kirim = ? AND srsesi_kirim = ?";
        $query_urut = $this->db->query($sql_urut, array($posisi_suratjalan, $srtgl_kirim, $srsesi_kirim));
        $no_urut = ($query_urut->num_rows() > 0 && $query_urut->row()->max_urut != null) ? ((int)$query_urut->row()->max_urut) + 1 : 1;
    
        $data_sj = array(
            'kode_suratjalan' => $kode_suratjalan2, 'srtgl_kirim' => $srtgl_kirim, 'srsesi_kirim' => $srsesi_kirim,
            'keterangansj' => $keterangansj, 'no_urut' => $no_urut, 'posisi_suratjalan' => $posisi_suratjalan,
        );
        $this->SistemPengiriman_model->insert_suratjalan($data_sj);
    
        // KERANJANG WA GROUPING
        $notif_data = array();

        foreach ($produkList as $id_product) {
            $data_item = array('kode_suratjalan' => $kode_suratjalan2, 'id_product' => $id_product);
            $this->SistemPengiriman_model->insert_item_suratjalan($data_item);
    
            $sapi = $this->db->query("SELECT p.kode_unik, p.jenis_produk, a.nama_penerima, a.no_penerima, c.nama_customer, c.no_customer 
                                      FROM alamat_produk3 ap 
                                      JOIN product p ON ap.id_product = p.id_product 
                                      LEFT JOIN alamat a ON ap.id_alamat = a.id_alamat 
                                      LEFT JOIN customer c ON ap.id_customer = c.id_customer 
                                      WHERE ap.id_product = '$id_product'")->row();
    
            if($sapi) {
                $kode_hewan = $sapi->kode_unik;

                $targets = [];
                if(!empty($sapi->no_customer)) $targets[$sapi->no_customer] = $sapi->nama_customer;
                if(!empty($sapi->no_penerima)) $targets[$sapi->no_penerima] = $sapi->nama_penerima;

                foreach($targets as $no_hp => $nama) {
                    $clean_no = preg_replace('/[^0-9]/', '', $no_hp);
                    if(empty($clean_no)) continue;

                    if(!isset($notif_data[$clean_no])) {
                        $notif_data[$clean_no] = [
                            'nama' => $nama,
                            'hewan' => [] 
                        ];
                    }
                    
                    if (!in_array($kode_hewan, $notif_data[$clean_no]['hewan'])) {
                        $notif_data[$clean_no]['hewan'][] = $kode_hewan;
                    }
                }
            }
        }
    
        // EKSEKUSI PENGIRIMAN WA
        foreach ($notif_data as $no_hp => $data_pesan) {
            $nama = $data_pesan['nama'];
            $list_hewan = implode(", ", $data_pesan['hewan']); 
            
            $link_memberarea = "https://app.nusaqu.id/";
            $link_pantau = "https://app.nusaqu.id/pengiriman";
            $no_cs = "085810295575";
            $pesan = "*(Pesan Otomatis) Pemberitahuan Surat Jalan Pengiriman Hewan Qurban nusaQu*\n\nAssalamu’alaikum Warahmatullahi Wabarakatuh,\nYth. Bapak/Ibu *".$nama."*,\n\nAlhamdulillah, hewan qurban Anda dengan Kode *".$list_hewan."* telah masuk ke dalam Surat Jalan nusaQu (Kode SJ: *".$kode_suratjalan2."*). Pembentukan Surat Jalan ini adalah bentuk persiapan kami untuk pengiriman hewan qurban.\n\nKami akan menginformasikan kembali jika armada pengiriman sudah ditugaskan untuk berangkat ke lokasi Anda.\n\nUntuk pengecekan lebih lanjut bisa melalui member area ".$link_memberarea." atau ".$link_pantau." Dan Jika ada informasi lebih lanjut silahkan informasikan ke CS kami di nomor berikut ".$no_cs.".\n\nHormat Kami, \n*Tim Pengiriman nusaQu Indonesia*";
            
            $this->_send_watzap($no_hp, $pesan, '1. Buat Surat Jalan');
        }

        $this->session->set_flashdata('success', 'Sukses! '.count($produkList).' hewan digabungkan. Notif WA Berhasil terkirim!');
        redirect('sistem-pengiriman');
    }

    public function createpengiriman() {
        date_default_timezone_set('Asia/Jakarta');
        $kode_suratjalan = $this->input->post('kode_suratjalan', TRUE);
        $id_driver       = $this->input->post('id_driver', TRUE);

        $data_pengiriman = array('kode_suratjalan' => $kode_suratjalan, 'id_driver' => $id_driver);
        $this->SistemPengiriman_model->insert_pengiriman($data_pengiriman);
        $this->SistemPengiriman_model->update_status_surat_jalan($kode_suratjalan, array('statussj' => 1));
        $this->SistemPengiriman_model->update_status_item_suratjalan($kode_suratjalan, array('status' => 1));

        $driver = $this->db->get_where('driver', ['id_driver' => $id_driver])->row();
        $hewan_di_sj = $this->SistemPengiriman_model->get_sapi_sj($kode_suratjalan);

        $notif_data = array();

        $clean_phone = function($no) {
            $no = preg_replace('/[^0-9]/', '', $no);
            if(substr($no, 0, 1) == '0') $no = '62' . substr($no, 1);
            return $no;
        };

        foreach($hewan_di_sj as $h) {
            $kode_hewan = $h->kode_unik;
            
            $targets = [];
            if(!empty($h->no_customer)) {
                $targets[$clean_phone($h->no_customer)] = $h->nama_customer;
            }
            if(!empty($h->no_penerima)) {
                $nama_penerima = !empty($h->nama_penerima) ? $h->nama_penerima : $h->nama_customer;
                $targets[$clean_phone($h->no_penerima)] = $nama_penerima;
            }

            foreach($targets as $no_hp => $nama) {
                if(empty($no_hp)) continue;

                if(!isset($notif_data[$no_hp])) {
                    $notif_data[$no_hp] = [
                        'nama' => $nama,
                        'hewan' => [] 
                    ];
                }
                
                if (!in_array($kode_hewan, $notif_data[$no_hp]['hewan'])) {
                    $notif_data[$no_hp]['hewan'][] = $kode_hewan;
                }
            }
        }

        foreach ($notif_data as $no_hp => $data_pesan) {
            $nama = $data_pesan['nama'];
            $list_hewan = implode(", ", $data_pesan['hewan']); 
            
            $link_memberarea = "https://app.nusaqu.id/";
            $link_pantau = "https://app.nusaqu.id/pengiriman";
            $no_cs = "085810295575";
            
            $pesan = "*(Pesan Otomatis) Pemberitahuan Surat Jalan Pengiriman Hewan Qurban nusaQu*\n\nAssalamu’alaikum Warahmatullahi Wabarakatuh,\nYth. Bapak/Ibu *".$nama."*,\n\nArmada pengiriman untuk hewan qurban Anda (Kode: *".$list_hewan."*) telah disiapkan!\n\n🚛 *Nama Driver:* ".$driver->nama_driver."\n🏷️ *Plat Nomor:* ".$driver->plat_nomor."\n☎️ *No Driver:* ".$driver->no_driver." \n\nDriver kami akan share live location guna untuk tracking pengiriman dan menghubungi nomor Anda saat mendekati lokasi pengiriman.\n\nUntuk pengecekan lebih lanjut bisa melalui member area ".$link_memberarea." atau ".$link_pantau." Dan Jika ada informasi lebih lanjut silahkan informasikan ke CS kami di nomor berikut ".$no_cs.".\n\nHormat Kami, \n*Tim Pengiriman nusaQu Indonesia*";
            
            $this->_send_watzap($no_hp, $pesan, '2. Buat Pengiriman');
        }

        $this->session->set_flashdata('success', 'Armada ditugaskan & Pesan WA Otomatis Berhasil Terkirim!');
        redirect('sistem-pengiriman/detail/'.$kode_suratjalan);
    }
    
    public function mulai_kirim() {
        date_default_timezone_set('Asia/Jakarta');
        $kode_suratjalan = $this->input->post('kode_suratjalan', TRUE);
        $id_product      = $this->input->post('id_product', TRUE);

        $config['upload_path']   = './assets/img/pengiriman/';
        $config['allowed_types'] = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']      = 10000;
        $config['encrypt_name']  = TRUE; // Tambahan: Enkripsi nama file agar tidak ada spasi/karakter aneh
        $this->load->library('upload', $config);

        if ($this->upload->do_upload('img_berangkat')) {
            $uploadData = $this->upload->data();
            $img = $uploadData['file_name'];
            
            // --- FITUR KOMPRESI FOTO (MEMPERCEPAT LOAD & HEMAT SERVER) ---
            $config_img['image_library']  = 'gd2';
            $config_img['source_image']   = './assets/img/pengiriman/'.$img;
            $config_img['create_thumb']   = FALSE;
            $config_img['maintain_ratio'] = TRUE;
            $config_img['quality']        = '60%'; // Turunkan kualitas ke 60%
            $config_img['width']          = 800;   // Resize max width 800px
            $config_img['height']         = 800;   // Resize max height 800px
            
            $this->load->library('image_lib'); // Load library
            $this->image_lib->initialize($config_img); // Inisialisasi config
            $this->image_lib->resize(); // Lakukan kompresi
            $this->image_lib->clear();  // Bersihkan cache memori
            // ---------------------------------------------------------------

            $data_item = array('img_berangkat' => $img, 'waktu_berangkat' => date("Y-m-d H:i:s"), 'status' => 2);
            $this->SistemPengiriman_model->update_item_sj($id_product, $data_item);
            $this->SistemPengiriman_model->update_status_surat_jalan($kode_suratjalan, ['statussj' => 2]);
            
            $sapi = $this->db->query("SELECT p.kode_unik, a.nama_penerima, a.no_penerima, c.nama_customer, c.no_customer 
                                      FROM alamat_produk3 ap 
                                      JOIN product p ON ap.id_product = p.id_product 
                                      LEFT JOIN alamat a ON ap.id_alamat = a.id_alamat 
                                      LEFT JOIN customer c ON ap.id_customer = c.id_customer 
                                      WHERE ap.id_product = '$id_product'")->row();
            
            if($sapi) {
                $wrap_link = $this->_mask_image_url($id_product, 'b');
                $link_memberarea = "https://app.nusaqu.id/";
                $link_pantau = "https://app.nusaqu.id/pengiriman";
                $no_cs = "085810295575";
 
                $targets = [];
                if(!empty($sapi->no_customer)) $targets[$sapi->no_customer] = $sapi->nama_customer;
                if(!empty($sapi->no_penerima)) $targets[$sapi->no_penerima] = (!empty($sapi->nama_penerima)) ? $sapi->nama_penerima : $sapi->nama_customer;

                foreach($targets as $no_hp => $nama) {
                    $pesan = "*(Pesan Otomatis) Pemberitahuan Surat Jalan Pengiriman Hewan Qurban nusaQu*\n\nAssalamu’alaikum Warahmatullahi Wabarakatuh,\nYth. Bapak/Ibu *".$nama."*,\n\nBismillah, hewan qurban Anda (Kode: *".$sapi->kode_unik."*) *TELAH BERANGKAT* menuju lokasi Anda.\n\nDokumentasi foto keberangkatan hewan:\n".$wrap_link."\n\nMohon doa agar perjalanan lancar. Terima kasih.\n\nUntuk pengecekan lebih lanjut bisa melalui member area ".$link_memberarea." atau ".$link_pantau." Dan Jika ada informasi lebih lanjut silahkan informasikan ke CS kami di nomor berikut ".$no_cs.".\n\nHormat Kami, \n*Tim Pengiriman nusaQu Indonesia*";
                    
                    $this->_send_watzap($no_hp, $pesan, '3. Buat Mulai Kirim');
                }
            }
            $this->session->set_flashdata('success', 'Foto keberangkatan berhasil dikompresi & diupload!');
        } else { 
            $this->session->set_flashdata('error', $this->upload->display_errors()); 
        }
        redirect('sistem-pengiriman/detail/'.$kode_suratjalan);
    }

    public function sampai_kirim() {
        date_default_timezone_set('Asia/Jakarta');
        $kode_suratjalan = $this->input->post('kode_suratjalan', TRUE);
        $id_product      = $this->input->post('id_product', TRUE);

        $config['upload_path']   = './assets/img/pengiriman/';
        $config['allowed_types'] = 'gif|jpg|jpeg|png|PNG';
        $config['max_size']      = 10000;
        $config['encrypt_name']  = TRUE; // Tambahan: Enkripsi nama file
        $this->load->library('upload', $config);

        if ($this->upload->do_upload('img_sampai')) {
            $uploadData = $this->upload->data();
            $img = $uploadData['file_name'];
            
            // --- FITUR KOMPRESI FOTO (MEMPERCEPAT LOAD & HEMAT SERVER) ---
            $config_img['image_library']  = 'gd2';
            $config_img['source_image']   = './assets/img/pengiriman/'.$img;
            $config_img['create_thumb']   = FALSE;
            $config_img['maintain_ratio'] = TRUE;
            $config_img['quality']        = '60%'; 
            $config_img['width']          = 800;   
            $config_img['height']         = 800;   
            
            $this->load->library('image_lib'); // Load library
            $this->image_lib->initialize($config_img); // Inisialisasi config
            $this->image_lib->resize(); // Lakukan kompresi
            $this->image_lib->clear();  // Bersihkan cache memori
            // ---------------------------------------------------------------

            $data_item = array('img_sampai' => $img, 'waktu_sampai' => date("Y-m-d H:i:s"), 'status' => 3);
            $this->SistemPengiriman_model->update_item_sj($id_product, $data_item);
            
            $sapi = $this->db->query("SELECT p.kode_unik, a.nama_penerima, a.no_penerima, c.nama_customer, c.no_customer 
                                      FROM alamat_produk3 ap 
                                      JOIN product p ON ap.id_product = p.id_product 
                                      LEFT JOIN alamat a ON ap.id_alamat = a.id_alamat 
                                      LEFT JOIN customer c ON ap.id_customer = c.id_customer 
                                      WHERE ap.id_product = '$id_product'")->row();
            
            if($sapi) {
                $wrap_link = $this->_mask_image_url($id_product, 's');
                $link_memberarea = "https://app.nusaqu.id/";
                $link_pantau = "https://app.nusaqu.id/pengiriman";
                $no_cs = "085810295575";

                $targets = [];
                if(!empty($sapi->no_customer)) $targets[$sapi->no_customer] = $sapi->nama_customer;
                if(!empty($sapi->no_penerima)) $targets[$sapi->no_penerima] = (!empty($sapi->nama_penerima)) ? $sapi->nama_penerima : $sapi->nama_customer;

                foreach($targets as $no_hp => $nama) {
                    $pesan = "*(Pesan Otomatis) Pemberitahuan Surat Jalan Pengiriman Hewan Qurban nusaQu*\n\nAssalamu’alaikum Warahmatullahi Wabarakatuh,\nYth. Bapak/Ibu *".$nama."*,\n\nAlhamdulillahhirobbil'alamin, hewan qurban Anda (Kode: *".$sapi->kode_unik."*) *TELAH TIBA* di lokasi dan diserahterimakan.\n\nDokumentasi kedatangan hewan:\n".$wrap_link."\n\nJazakumullah Khairan Katsiran atas kepercayaan Anda. Semoga ibadah qurban tahun ini diterima Allah SWT. Aamiin.\n\nUntuk pengecekan lebih lanjut bisa melalui member area ".$link_memberarea." atau ".$link_pantau." Dan Jika ada informasi lebih lanjut silahkan informasikan ke CS kami di nomor berikut ".$no_cs.".\n\nHormat Kami, \n*Tim Pengiriman nusaQu Indonesia*";
                    
                    $this->_send_watzap($no_hp, $pesan, '4. Buat Sampai Kirim');
                }
            }
            $this->session->set_flashdata('success', 'Foto kedatangan dikompresi & Notif WA Terkirim!');
        } else { 
            $this->session->set_flashdata('error', $this->upload->display_errors()); 
        }
        redirect('sistem-pengiriman/detail/'.$kode_suratjalan);
    }
    
    public function selesai_kirim() {
        date_default_timezone_set('Asia/Jakarta');
        $kode_suratjalan = $this->input->post('kode_suratjalan', TRUE);
        $data_sj = array('waktu_selesaisj' => date("Y-m-d H:i:s"), 'statussj' => 3);
        $this->SistemPengiriman_model->update_status_surat_jalan($kode_suratjalan, $data_sj);
        $this->session->set_flashdata('success', 'Seluruh pengiriman pada Surat Jalan ini telah Selesai!');
        redirect('sistem-pengiriman/detail/'.$kode_suratjalan);
    }

    // FUNGSI AJAX WILAYAH
    public function get_kabupaten() {
        $id = $this->input->post('id'); $kab = $this->db->get_where('wilayah_kabupaten', ['provinsi_id' => $id])->result();
        echo '<option value="">Pilih Kabupaten</option>'; foreach ($kab as $row) { echo '<option value="'.$row->id.'">'.$row->nama.'</option>'; }
    }
    public function get_kecamatan() {
        $id = $this->input->post('id'); $kec = $this->db->get_where('wilayah_kecamatan', ['kabupaten_id' => $id])->result();
        echo '<option value="">Pilih Kecamatan</option>'; foreach ($kec as $row) { echo '<option value="'.$row->id.'">'.$row->nama.'</option>'; }
    }
    public function get_kelurahan() {
        $id = $this->input->post('id'); $kel = $this->db->get_where('wilayah_desa', ['kecamatan_id' => $id])->result();
        echo '<option value="">Pilih Kelurahan</option>'; foreach ($kel as $row) { echo '<option value="'.$row->id.'">'.$row->nama.'</option>'; }
    }
    
    // ==========================================
    // FUNGSI AJAX FILTER WILAYAH BERDASARKAN KANDANG
    // ==========================================
    public function ajax_get_provinsi_filter() {
        $id_mitra = $this->input->post('id_mitra');
        $prov = $this->SistemPengiriman_model->get_provinsi_used($id_mitra);
        echo '<option value="">Semua</option>'; 
        foreach ($prov as $row) { echo '<option value="'.$row->id.'">'.$row->nama.'</option>'; }
    }

    public function ajax_get_kabupaten_filter() {
        $id_mitra = $this->input->post('id_mitra');
        $prov_id  = $this->input->post('prov_id');
        $kab = $this->SistemPengiriman_model->get_kabupaten_used($prov_id, $id_mitra);
        echo '<option value="">Semua</option>'; 
        foreach ($kab as $row) { echo '<option value="'.$row->id.'">'.$row->nama.'</option>'; }
    }

    public function ajax_get_kecamatan_filter() {
        $id_mitra = $this->input->post('id_mitra');
        $kab_id   = $this->input->post('kab_id');
        $kec = $this->SistemPengiriman_model->get_kecamatan_used($kab_id, $id_mitra);
        echo '<option value="">Semua</option>'; 
        foreach ($kec as $row) { echo '<option value="'.$row->id.'">'.$row->nama.'</option>'; }
    }
    
    public function ajax_get_kelurahan_filter() {
        $id_mitra = $this->input->post('id_mitra');
        $kec_id   = $this->input->post('kec_id');
        $kel = $this->SistemPengiriman_model->get_kelurahan_used($kec_id, $id_mitra);
        echo '<option value="">Semua</option>'; 
        foreach ($kel as $row) { echo '<option value="'.$row->id.'">'.$row->nama.'</option>'; }
    }
    
    // ==========================================
    // HALAMAN PANTAU PENGIRIMAN PUBLIC
    // ==========================================
    public function pantau() {
        $data['title'] = "Lacak Pengiriman - nusaQu";
        
        $data['list_pengiriman'] = $this->SistemPengiriman_model->get_list_pengiriman();
        
        $this->load->view('sistem-pengiriman/pantau', $data);
    }

    public function pantau_detail($kode = null) {
        if (!$kode) {
            $kode = $this->input->post('kode_suratjalan', TRUE);
            if(empty($kode)) {
                $this->session->set_flashdata('error', 'Masukkan Kode Surat Jalan terlebih dahulu!');
                redirect('sistem-pengiriman/pantau');
            }
        }

        $data['title'] = "Status Perjalanan: " . $kode;
        $data['suratjalan'] = $this->SistemPengiriman_model->get_detail_sj($kode);
        
        if(!$data['suratjalan']) { 
            $this->session->set_flashdata('error', 'Opps! Surat Jalan <b>'.$kode.'</b> tidak ditemukan.');
            redirect('sistem-pengiriman/pantau'); 
        }

        $data['pengiriman'] = $this->SistemPengiriman_model->get_detail_pengiriman($kode);
        $data['sapisj']     = $this->SistemPengiriman_model->get_sapi_sj($kode);

        $this->load->view('sistem-pengiriman/pantau_detail', $data);
    }
    
    private function _send_watzap($no_hp, $pesan, $kategori = 'Umum') {
        $api_key = $this->config->item('watzap_api_key');
        $number_key = $this->config->item('watzap_number_key');
        
        if(empty($no_hp)) return false;
    
        $no_hp = preg_replace('/[^0-9]/', '', $no_hp);
        if(substr($no_hp, 0, 1) == '0') {
            $no_hp = '62' . substr($no_hp, 1);
        }
    
        $url = "https://api.watzap.id/v1/send_message";
        $data = json_encode([
            "api_key" => $api_key,
            "number_key" => $number_key,
            "phone_no" => $no_hp,
            "message" => $pesan
        ]);
    
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, TRUE);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2);
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($curl, CURLOPT_TIMEOUT, 30);
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json', 'Content-Length: ' . strlen($data)]);
        
        $response = curl_exec($curl);
        
        if(!curl_errno($curl)){
            $res_json = json_decode($response, true);
            $msg_id = (isset($res_json['message_id'])) ? $res_json['message_id'] : 'WTZ_' . time();
            
            $this->load->model('TrackerWaLogs_model');
            $this->TrackerWaLogs_model->insert_log([
                'message_id' => $msg_id,
                'kategori'   => $kategori,
                'no_tujuan'  => $no_hp,
                'pesan'      => $pesan,
                'status'     => 'pending',
                'waktu_kirim'=> date('Y-m-d H:i:s')
            ]);
        }
        
        curl_close($curl);
        return $response;
    }
    
    private function _mask_image_url($id_product, $jenis) {
        $data = $id_product . '-' . $jenis;
        
        $short_code = rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
        
        return base_url('sistem-pengiriman/lihat_foto/' . $short_code);
    }

    public function lihat_foto($short_code = null) {
        if (!$short_code) show_404();

        $decoded = base64_decode(strtr($short_code, '-_', '+/'));
        $parts = explode('-', $decoded);
        
        if (count($parts) !== 2) show_404();
        
        $id_product = $parts[0];
        $jenis = $parts[1]; // 'b' atau 's'

        $item = $this->db->get_where('item_suratjalan', ['id_product' => $id_product])->row();
        if (!$item) show_404();

        $filename = ($jenis == 'b') ? $item->img_berangkat : $item->img_sampai;
        if (empty($filename)) show_404();

        $file_path = FCPATH . 'assets/img/pengiriman/' . basename($filename);

        if (file_exists($file_path) && is_file($file_path)) {
            $mime = mime_content_type($file_path);
            if(!$mime) $mime = 'image/jpeg'; 
            
            header('Content-Type: ' . $mime);
            header('Content-Disposition: inline; filename="' . basename($filename) . '"');
            header('Cache-Control: public, max-age=86400'); 
            readfile($file_path);
            exit;
        } else {
            show_404();
        }
    }
    
    public function set_webhook_watzap() {
        $api_key = $this->config->item('watzap_api_key');
        $number_key = $this->config->item('watzap_number_key');
        
        $webhook_url = "https://app.nusaqu.id/lognotifikasi/webhook_receiver"; 
        
        $url = "https://api.watzap.id/v1/set_webhook";
        $data = json_encode([
            "api_key" => $api_key,
            "number_key" => $number_key,
            "endpoint_url" => $webhook_url 
        ]);

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, TRUE);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2);
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($curl, CURLOPT_TIMEOUT, 30);
        curl_setopt($curl, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($data)
        ]);
        
        $response = curl_exec($curl);
        curl_close($curl);
        
        header('Content-Type: application/json');
        echo json_encode(json_decode($response, true), JSON_PRETTY_PRINT);
        exit;
    }
    
    
    public function test_wa($no_hp = null) {
        if (!$no_hp) {
            echo "Gagal: Masukkan nomor HP di URL. Contoh: " . base_url('sistempengiriman/test_wa/nowa');
            return;
        }
    
        $pesan = "Halo! Ini adalah pesan testing JSON Response nusaQu pada jam " . date('H:i:s');
        
        $response = $this->_send_watzap($no_hp, $pesan, 'Testing JSON');
    
        header('Content-Type: application/json');
        $res_json = json_decode($response, true);
        
        echo json_encode($res_json, JSON_PRETTY_PRINT);
        exit;
    }
}