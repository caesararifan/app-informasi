<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <style>
        :root { --primary: #d97706; --dark: #78350f; --accent: #ea580c; --bg: #f8fafc; }
        body { font-family: 'Nunito', sans-serif; background: var(--bg); color: #1e293b; overflow-x: hidden;}
        h1, h2, h3, h4, h5, .btn { font-family: 'Poppins', sans-serif; }
        
        .navbar { background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); padding: 15px 0; border-bottom: 1px solid rgba(0,0,0,0.05); }
        .brand-logo { height: 40px; }
        
        .hero-tracking { background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%); padding: 80px 20px; color: white; border-radius: 0 0 40px 40px; position: relative; }
        .hero-tracking::before { content:''; position:absolute; top:0; left:0; width:100%; height:100%; background: url('https://www.transparenttextures.com/patterns/cubes.png'); opacity: 0.1; }
        
        .search-box-wrapper { background: white; padding: 10px; border-radius: 60px; box-shadow: 0 20px 40px rgba(217, 119, 6, 0.2); max-width: 700px; margin: -35px auto 50px; position: relative; z-index: 10; display: flex;}
        .search-input { border: none; padding: 15px 25px; border-radius: 50px; outline: none; width: 100%; font-size: 1.1rem; font-weight: 600; }
        .btn-track { background: var(--accent); color: white; border-radius: 50px; padding: 10px 30px; font-weight: 700; border: none; transition: 0.3s; white-space: nowrap; }
        .btn-track:hover { background: #c2410c; transform: translateY(-2px); box-shadow: 0 8px 15px rgba(234, 88, 12, 0.3); }

        .table-card { background: white; border-radius: 20px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); margin-bottom: 50px;}
        table.dataTable thead th { background-color: #f1f5f9; border-bottom: none; font-weight: 700; color: #475569; padding: 15px; border-radius: 10px;}
        table.dataTable tbody td { padding: 15px; vertical-align: middle; }
    </style>
</head>
<body>
    <nav class="navbar sticky-top">
        <div class="container d-flex justify-content-between">
            <a href="<?= base_url() ?>"><img class="brand-logo" src="https://nusaqu.id/tema/img/ddd.png" alt="Logo"></a>
        </div>
    </nav>

    <div class="hero-tracking text-center">
        <div class="container position-relative z-1">
            <span class="badge bg-white text-primary mb-3 px-3 py-2 rounded-pill fw-bold"><i class="fas fa-satellite-dish me-2"></i> Lacak Live Real-Time</span>
            <h1 class="fw-bolder mb-3">Pantau Pengiriman Hewan Qurban</h1>
            <p class="lead text-white-50">Masukkan Nomor Surat Jalan (Contoh: SQ-T001) untuk melihat status perjalanan.</p>
        </div>
    </div>

    <div class="container">
        <form action="<?= base_url('sistem-pengiriman/pantau_detail') ?>" method="POST" class="search-box-wrapper">
            <input type="text" class="search-input" name="kode_suratjalan" placeholder="Ketik Nomor Surat Jalan di sini..." required>
            <button type="submit" class="btn-track"><i class="fas fa-search me-2"></i> Lacak</button>
        </form>

        <?php 
        $dropdown_mitra = [];
        if(isset($list_pengiriman)){ 
            foreach($list_pengiriman as $pg){
                if(!empty($pg->nama_mitra)){
                    $dropdown_mitra[] = $pg->nama_mitra;
                }
            }
        }
        // Hapus duplikat dan urutkan sesuai abjad
        $dropdown_mitra = array_unique($dropdown_mitra);
        sort($dropdown_mitra);
        ?>

        <div class="table-card">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                <h4 class="fw-bold m-0 text-dark"><i class="fas fa-list-alt text-warning me-2"></i> Daftar Pengiriman Terkini</h4>
                
                <div style="min-width: 280px;">
                    <div class="input-group shadow-sm rounded-pill overflow-hidden border">
                        <span class="input-group-text bg-light border-0 text-warning"><i class="fas fa-filter"></i></span>
                        <select id="filterMitra" class="form-select border-0 fw-bold text-secondary" style="box-shadow: none; cursor: pointer; background: #f8fafc;">
                            <option value="">-- Semua Kandang / Mitra --</option>
                            <?php foreach($dropdown_mitra as $nm): ?>
                                <option value="<?= $nm ?>"><?= $nm ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless table-hover w-100" id="tablePublic">
                    <thead>
                        <tr>
                            <th>Surat Jalan</th>
                            <th>Kandang / Mitra</th>
                            <th>Jadwal Kirim</th>
                            <th>Status Perjalanan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $tgl_map = [1=>'H-7', 2=>'H-6', 3=>'H-5', 4=>'H-4', 5=>'H-3', 6=>'H-2', 7=>'H-1', 8=>'Hari H', 9=>'H+1', 10=>'H+2', 11=>'H+3'];
                        
                        if(isset($list_pengiriman)){ foreach($list_pengiriman as $pg): 
                            
                            // 1. Logika Status Badge
                            $status_badge = '<span class="badge bg-primary px-3 py-2 rounded-pill"><i class="fas fa-box me-1"></i> Persiapan</span>';
                            $waktu_info = ''; // Variabel untuk menyimpan keterangan waktu
                            
                            if(isset($pg->statussj)) {
                                if($pg->statussj == 2) {
                                    $status_badge = '<span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i class="fas fa-truck-fast me-1"></i> Di Perjalanan</span>';
                                    if(!empty($pg->waktu_berangkat)) {
                                        $waktu_info = '<div class="small text-muted mt-1" style="font-size: 11px;">Berangkat: ' . date('d M, H:i', strtotime($pg->waktu_berangkat)) . '</div>';
                                    }
                                }
                                if($pg->statussj == 3) {
                                    $status_badge = '<span class="badge bg-success px-3 py-2 rounded-pill"><i class="fas fa-check-double me-1"></i> Selesai Dikirim</span>';
                                    if(!empty($pg->waktu_sampai)) {
                                        $waktu_info = '<div class="small text-muted mt-1" style="font-size: 11px;">Sampai: ' . date('d M, H:i', strtotime($pg->waktu_sampai)) . '</div>';
                                    }
                                }
                            }
                            
                            $nama_kandang = !empty($pg->nama_mitra) ? $pg->nama_mitra : 'Mitra Dihapus / Kosong';
                            $t_str = isset($tgl_map[$pg->srtgl_kirim]) ? $tgl_map[$pg->srtgl_kirim] : '-';
                        ?>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td class="fw-bold text-danger"><?= $pg->kode_suratjalan ?></td>
                            <td class="fw-bold text-secondary"><?= $nama_kandang ?></td>
                            <td><span class="badge bg-info text-dark"><?= $t_str ?></span> | Sesi <?= $pg->srsesi_kirim ?></td>
                            
                            <td>
                                <?= $status_badge ?>
                                <?= $waktu_info ?>
                            </td>
                            
                            <td class="text-center">
                                <a href="<?= base_url('sistem-pengiriman/pantau_detail/'.$pg->kode_suratjalan) ?>" class="btn btn-sm btn-outline-danger rounded-pill px-4 fw-bold">
                                    Lihat Rute <i class="fas fa-chevron-right ms-1"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <?php if ($this->session->flashdata('error')): ?>
        <script> toastr.error("<?= $this->session->flashdata('error'); ?>"); </script>
    <?php endif; ?>

    <script>
        $(document).ready(function() {
            // Setup Toastr
            toastr.options = {
                "positionClass": "toast-top-right",
                "timeOut": "2000",
                "progressBar": true
            };

            // Inisialisasi DataTables
            var table = $('#tablePublic').DataTable({
                pageLength: 10,
                language: { search: "Cari Cepat:", zeroRecords: "Tidak ada pengiriman yang ditemukan." }
            });

            // LOGIKA FILTER DATATABLES
            $('#filterMitra').on('change', function() {
                var namaKandang = this.value;
                
                if(namaKandang) {
                    // Gunakan exact match (regex) bawaan DataTables
                    var val = $.fn.dataTable.util.escapeRegex(namaKandang);
                    table.column(1).search('^' + val + '$', true, false).draw();
                    toastr.success('Memfilter data untuk: <br><b>' + namaKandang + '</b>', 'Filter Aktif');
                } else {
                    table.column(1).search('').draw();
                    toastr.info('Menampilkan semua Kandang/Mitra', 'Filter Direset');
                }
            });
        });
    </script>
</body>
</html>