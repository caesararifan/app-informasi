<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Kedatangan Tamu - nusaQu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <style>
        /* =========================================
           Tema Warna & Tipografi
           ========================================= */
        :root {
            --primary-color: #d97706; /* Oranye Hangat */
            --dark-color: #78350f;    /* Cokelat Pekat */
            --bg-light: #f8fafc;
            --text-dark: #1e293b;
            --input-bg: #f1f5f9;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .btn, .card-title {
            font-family: 'Poppins', sans-serif;
        }

        /* =========================================
           Header Custom
           ========================================= */
        .page-header {
            background: linear-gradient(135deg, var(--dark-color) 0%, var(--primary-color) 100%);
            padding: 30px 0 70px;
            color: white;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            margin-bottom: -50px;
        }

        .header-logo {
            background: white;
            padding: 10px 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            display: inline-block;
        }

        .header-logo img { height: 35px; }

        /* =========================================
           Form Cards Customization
           ========================================= */
        .form-container {
            max-width: 700px;
            margin: 0 auto 100px;
            padding: 0 15px;
        }

        .step-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            border: 1px solid rgba(0,0,0,0.03);
            margin-bottom: 25px;
            overflow: hidden;
            position: relative;
            z-index: 2;
        }

        .step-card-header {
            background-color: #ffffff;
            border-bottom: 2px dashed #f1f5f9;
            padding: 20px 25px 15px;
            display: flex;
            align-items: center;
        }

        .step-icon {
            width: 40px;
            height: 40px;
            background: #fff7ed;
            color: var(--primary-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-right: 15px;
        }

        .step-card-body { padding: 25px; }

        /* Input Fields */
        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }
        
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
            background-color: #ffffff;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(217, 119, 6, 0.15);
        }

        /* Readonly Inputs Styling */
        .form-control[readonly] {
            background-color: var(--input-bg);
            border-color: transparent;
            color: var(--text-dark);
            font-weight: 600;
        }

        /* Utilities */
        .btn-primary { background-color: var(--primary-color); border: none; }
        .btn-primary:hover { background-color: #b45309; }
        .btn-submit {
            font-size: 1.1rem;
            padding: 15px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(217, 119, 6, 0.25);
            transition: transform 0.3s;
        }
        .btn-submit:hover { transform: translateY(-3px); }

        /* Modals */
        .modal-content { border-radius: 15px; border: none; }
        .modal-header.bg-gradient-primary {
            background: linear-gradient(135deg, var(--dark-color), var(--primary-color));
            color: white;
        }
        .modal-header .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }
    </style>
</head>
<body>

    <header class="page-header text-center">
        <div class="container">
            <div class="header-logo mb-3">
                <img src="<?= base_url('assets/img/logo.png'); ?>" onerror="this.src='https://nusaqu.id/tema/img/ddd.png'" alt="Logo nusaQu">
            </div>
            <h3 class="fw-bold m-0"><?= isset($title) ? $title : 'Data Kedatangan Tamu'; ?></h3>
            <p class="opacity-75 small mt-1 mb-0">Silakan lengkapi data kedatangan di bawah ini</p>
        </div>
    </header>

    <main class="form-container">
        
        <?php if($this->session->flashdata('message')): ?>
            <div class="position-relative z-3 mb-3">
                <?= $this->session->flashdata('message'); ?>
            </div>
        <?php endif; ?>

        <form class="user" method="post" action="<?= base_url('menu/createtamu'); ?>" enctype="multipart/form-data">
            
            <div class="step-card">
                <div class="step-card-body pb-3">
                    <p class="text-center text-muted small fw-bold mb-3">PILIH METODE INPUT DATA TAMU</p>
                    <div class="row g-3">
                        <div class="col-6">
                            <button class="btn btn-outline-primary w-100 py-3 rounded-4 fw-bold" data-bs-toggle="modal" data-bs-target="#modal-item" type="button">
                                <i class="fa fa-search d-block fs-3 mb-2"></i> Cari Survey
                            </button>
                        </div>
                        <div class="col-6">
                            <a href="<?= base_url('menu/scanqr_tamu');?>" class="btn btn-primary w-100 py-3 rounded-4 fw-bold shadow-sm">
                                <i class="fa fa-qrcode d-block fs-3 mb-2"></i> Scan QR
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="step-card">
                <div class="step-card-header">
                    <div class="step-icon"><i class="fas fa-id-card"></i></div>
                    <h5 class="fw-bold m-0">Informasi Tamu</h5>
                </div>
                <div class="step-card-body">
                    <div class="row g-3">
                        <div class="col-6 col-md-4">
                            <label class="form-label">Kode Survey</label>
                            <input type="text" name="kode_fs" id="kode_fs" class="form-control text-center" 
                                value="<?= isset($kode_fs) ? $kode_fs : ''; ?>" readonly placeholder="-">
                        </div>
                        
                        <div class="col-6 col-md-8">
                            <label class="form-label">Kandang Tujuan</label>
                            <?php 
                                $kandang_val = '';
                                if(isset($kandang_fs) && $kandang_fs) {
                                    if ($kandang_fs == 1) { $kandang_val = "NusaQu Tajurhalang"; } 
                                    elseif ($kandang_fs == 2) { $kandang_val = "NusaQu Ciseeng"; } 
                                    else { $kandang_val = "NusaQu Sasak Panjang"; }
                                }
                            ?>
                            <input type="text" name="kandang_fs" id="kandang_fs" class="form-control" 
                                value="<?= $kandang_val; ?>" readonly placeholder="-">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_customer" id="bobot" class="form-control" 
                                value="<?= isset($nama_fs) ? $nama_fs : ''; ?>" readonly placeholder="-">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">No HP / Whatsapp</label>
                            <input type="text" name="no_customer" id="nohp" class="form-control" 
                                value="<?= isset($no_fs) ? $no_fs : ''; ?>" readonly placeholder="-">
                        </div>

                        <div class="col-6">
                            <label class="form-label">Tgl Kunjungan</label>
                            <input type="text" name="tanggal_fs" id="tgl" class="form-control" 
                                value="<?= isset($tanggal_fs) ? $tanggal_fs : ''; ?>" readonly placeholder="-">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Jam (Sesi)</label>
                            <input type="text" name="jam_fs" id="jam" class="form-control" 
                                value="<?= isset($jam_fs) ? $jam_fs : ''; ?>" readonly placeholder="-">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Domisili Asal</label>
                            <input type="text" name="domisili_fs" id="domisili" class="form-control" 
                                value="<?= isset($domisili_fs) ? $domisili_fs : ''; ?>" readonly placeholder="-">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Perihal Kedatangan</label>
                            <?php 
                                $perihal_val = '';
                                if(isset($perihal_fs) && $perihal_fs) {
                                    if ($perihal_fs == 1) { $perihal_val = "Tabungan Qurban"; } 
                                    elseif ($perihal_fs == 2) { $perihal_val = "Kemitraan Sapi"; } 
                                    else { $perihal_val = "Lainnya"; } 
                                }
                            ?>
                            <input type="text" name="perihal_fs" id="hal" class="form-control" 
                                value="<?= $perihal_val; ?>" readonly placeholder="-">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Reseller Terkait</label>
                            <?php 
                                $reseller_val = '';
                                if(isset($reseller) && $reseller) {
                                    $reseller_nama = $this->db->get_where('reseller', ['id_reseller' => $reseller])->row_array();
                                    $reseller_val = $reseller_nama ? $reseller_nama['nama_reseller'] : '';
                                }
                            ?>
                            <input type="text" name="reseller" id="reseller" class="form-control" 
                                value="<?= $reseller_val; ?>" readonly placeholder="-">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Catatan Survey</label>
                            <textarea name="catatan_fs" id="catatan" class="form-control" rows="2" readonly placeholder="-"><?= isset($catatan_fs) ? $catatan_fs : ''; ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="step-card">
                <div class="step-card-header">
                    <div class="step-icon"><i class="fas fa-clipboard-user"></i></div>
                    <h5 class="fw-bold m-0">Detail Penerimaan</h5>
                </div>
                <div class="step-card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="usr" class="form-label">Nama Penerima Tamu <span class="text-danger">*</span></label>
                            <input type="text" name="penerima_tamu" class="form-control" id="usr" placeholder="Siapa karyawan yang menerima tamu ini?" required>
                        </div>
                        <div class="col-12">
                            <label for="comment" class="form-label">Keterangan / Hasil <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="keterangan_fs" rows="3" id="comment" placeholder="Tuliskan hasil diskusi atau keterangan kunjungan..." required></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="step-card">
                <div class="step-card-header">
                    <div class="step-icon"><i class="fas fa-camera"></i></div>
                    <h5 class="fw-bold m-0">Foto Dokumentasi</h5>
                </div>
                <div class="step-card-body text-center">
                    <label class="form-label d-block text-start mb-3">Upload Foto Kedatangan Tamu</label>
                    <div class="p-4 border rounded-3 bg-light" style="border: 2px dashed #cbd5e1 !important;">
                        <i class="fas fa-cloud-upload-alt fs-1 text-muted mb-2"></i>
                        <input type="file" class="form-control mt-2" id="customFile" name="foto_fs" accept="image/*">
                        <small class="text-muted d-block mt-2">Format: JPG/PNG/JPEG</small>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-submit w-100 fw-bold">
                <i class="fa fa-save me-2"></i> Simpan Data Kedatangan
            </button>

        </form>
    </main>

    <div class="modal fade" id="modal-item" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-gradient-primary">
                    <h5 class="modal-title fw-bold">Pilih Form Survey Tamu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="p-3">
                        <table class="table table-hover align-middle mb-0 w-100" id="surveyTable">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Customer</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    if(isset($this->db)) {
                                    $query = $this->db->query("
                                        SELECT form_survey.*, customer.nama_customer, customer.no_customer, reseller.nama_reseller 
                                        FROM form_survey 
                                        JOIN customer ON form_survey.id_customer = customer.id_customer 
                                        LEFT JOIN reseller ON customer.id_reseller = reseller.id_reseller 
                                        WHERE form_survey.status_fs = 0 
                                        ORDER BY form_survey.kode_fs DESC
                                    ");
                                    foreach ($query->result() as $data) { 
                                ?>
                                <tr>
                                    <td class="fw-semibold text-primary"><?= $data->kode_fs ?></td>
                                    <td class="fw-bold"><?= $data->nama_customer ?></td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-success btn-sm rounded-pill px-3" 
                                            onclick="pilih_tamu(
                                                '<?= $data->id_fs ?>', 
                                                '<?= addslashes($data->kode_fs) ?>', 
                                                '<?= addslashes($data->kandang_fs) ?>', 
                                                '<?= addslashes($data->nama_customer) ?>', 
                                                '<?= addslashes($data->no_customer) ?>', 
                                                '<?= addslashes($data->tanggal_fs) ?>', 
                                                '<?= addslashes($data->jam_fs) ?>', 
                                                '<?= addslashes($data->domisili_fs) ?>', 
                                                '<?= addslashes($data->perihal_fs) ?>', 
                                                '<?= addslashes($data->catatan_fs) ?>', 
                                                '<?= addslashes($data->nama_reseller) ?>'
                                            )" 
                                            data-bs-dismiss="modal">
                                            <i class="fa fa-check me-1"></i> Pilih
                                        </button>
                                    </td>
                                </tr>
                                <?php } } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        // Inisialisasi DataTable untuk modal pencarian Form Survey
        $(document).ready(function() {
            var tableSurvey = $('#surveyTable').DataTable({
                pageLength: 10,
                lengthChange: false,
                language: {
                    search: "Cari Data:",
                    searchPlaceholder: "Ketik Nama / Kode...",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    infoEmpty: "Tidak ada data",
                    paginate: { previous: "‹", next: "›" },
                    zeroRecords: "Pencarian tidak menemukan hasil."
                },
                dom: '<"d-flex justify-content-between align-items-center mb-3"f>rt<"d-flex justify-content-between mt-3 pt-3 border-top"ip>'
            });

            // Adjust width saat modal dibuka
            $('#modal-item').on('shown.bs.modal', function () {
                tableSurvey.columns.adjust();
            });
        });

        // Fungsi untuk menangkap data dari Modal ke dalam Form
        function pilih_tamu(id_fs, kode_fs, kandang_fs, nama_customer, no_customer, tanggal_fs, jam_fs, domisili_fs, perihal_fs, catatan_fs, nama_reseller) {
            
            // Konversi Kode Kandang menjadi Nama Kandang
            let nama_kandang = '';
            if (kandang_fs == '1') { nama_kandang = 'NusaQu Tajurhalang'; } 
            else if (kandang_fs == '2') { nama_kandang = 'NusaQu Ciseeng'; } 
            else if (kandang_fs != '') { nama_kandang = 'NusaQu Sasak Panjang'; }

            // Konversi Perihal menjadi Teks
            let nama_perihal = '';
            if (perihal_fs == '1') { nama_perihal = 'Tabungan Qurban'; } 
            else if (perihal_fs == '2') { nama_perihal = 'Kemitraan Sapi'; } 
            else if (perihal_fs != '') { nama_perihal = 'Lainnya'; }

            // Isi Value ke Input Field
            document.getElementById('kode_fs').value = kode_fs;
            document.getElementById('kandang_fs').value = nama_kandang;
            document.getElementById('bobot').value = nama_customer; // aslinya id="bobot" tapi name="nama_customer"
            document.getElementById('nohp').value = no_customer;
            document.getElementById('tgl').value = tanggal_fs;
            document.getElementById('jam').value = jam_fs;
            document.getElementById('domisili').value = domisili_fs;
            document.getElementById('hal').value = nama_perihal;
            document.getElementById('catatan').value = catatan_fs;
            document.getElementById('reseller').value = nama_reseller;
        }
    </script>
</body>
</html>