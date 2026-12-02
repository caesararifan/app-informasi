<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root { --primary: #d97706; --dark: #78350f; --bg: #f8fafc; }
        body { font-family: 'Nunito', sans-serif; background: var(--bg); color: #1e293b; padding-bottom: 50px;}
        h1, h2, h3, h4, h5, .btn { font-family: 'Poppins', sans-serif; }
        
        .navbar { background: #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.05); padding: 15px 0;}
        
        .card-custom { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); margin-bottom: 20px; overflow: hidden; background: #fff;}
        .card-header-info { background-color: #fff; border-bottom: 2px dashed #f1f5f9; padding: 20px; font-weight: 700; font-size: 1.1rem; color: var(--primary);}

        /* TIMELINE MODERN */
        .timeline { list-style: none; padding: 20px 0; margin: 0; position: relative; }
        .timeline:before { content: ''; position: absolute; top: 30px; bottom: 40px; left: 34px; width: 3px; background: #e2e8f0; border-radius: 10px; }
        .timeline-item { position: relative; padding-left: 75px; margin-bottom: 35px; }
        .timeline-marker { position: absolute; left: 20px; top: 0; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; border: 4px solid white; box-shadow: 0 0 0 3px #e2e8f0; z-index: 1; transition: 0.4s; }
        .timeline-item.active .timeline-marker { box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.3); background-color: #10b981 !important; }
        .timeline-item.active .timeline-title { color: #10b981; }
        .timeline-content { padding-top: 4px; background: #f8fafc; padding: 15px 20px; border-radius: 15px; border: 1px solid #f1f5f9; }
        .timeline-title { font-weight: 800; margin-bottom: 5px; font-size: 1.05rem; color: #64748b; }

        /* ITEM HEWAN */
        .hewan-card { border-left: 5px solid var(--primary); background: #fff; border-radius: 15px; padding: 20px; margin-bottom: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.02); border-top: 1px solid #f1f5f9; border-right: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9;}
        .hewan-card.done { border-left-color: #10b981; }
    </style>
</head>
<body>

    <nav class="navbar sticky-top">
        <div class="container d-flex align-items-center">
            <a href="<?= base_url('sistem-pengiriman/pantau') ?>" class="text-dark fs-4 me-3"><i class="fas fa-arrow-left"></i></a>
            <img src="https://nusaqu.id/tema/img/ddd.png" alt="Logo" height="35" class="me-auto">
            <a href="<?= base_url('sistem-pengiriman/pantau') ?>" class="btn btn-light rounded-pill fw-bold text-muted border"><i class="fas fa-search me-1"></i> Cek Resi Lain</a>
        </div>
    </nav>

    <div class="container mt-4">
        
        <div class="card-custom text-center p-4 mb-4" style="background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%); color: white;">
            <span class="badge bg-white text-dark mb-2 px-3 py-2 rounded-pill">Status Surat Jalan</span>
            <h2 class="fw-bolder m-0"><?= $suratjalan->kode_suratjalan ?></h2>
            <?php if(isset($pengiriman)): ?>
                <div class="mt-3 p-3 rounded-4" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(5px);">
                    <i class="fas fa-truck text-warning fs-3 mb-2"></i>
                    <p class="mb-0 fw-bold">Driver: <?= $pengiriman->nama_driver ?> (<?= $pengiriman->plat_nomor ?>)</p>
                    <?php if(!empty($pengiriman->link_realtime)): ?>
                        <a href="<?= $pengiriman->link_realtime ?>" target="_blank" class="btn btn-warning rounded-pill fw-bold mt-3 px-4 shadow">
                            <i class="fas fa-map-marker-alt me-2"></i> Lacak Posisi Truk (Live)
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php 
            $jml_hewan = count($sapisj);
            $jml_tiba = 0;
            if ($jml_hewan > 0) {
                foreach($sapisj as $s) { if($s->status == 3) { $jml_tiba++; } }
            }
            $is_tiba = ($jml_tiba > 0);
        ?>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card-custom">
                    <div class="card-header-info"><i class="fas fa-route me-2"></i> Linimasa Perjalanan</div>
                    <div class="card-body p-2 p-md-4">
                        <ul class="timeline">
                            <li class="timeline-item active">
                                <div class="timeline-marker bg-success"><i class="fas fa-file-signature"></i></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Menunggu Muatan</h6>
                                    <small class="text-muted">Surat jalan telah diterbitkan.</small>
                                </div>
                            </li>
                            
                            <?php $has_driver = isset($pengiriman); ?>
                            <li class="timeline-item <?= $has_driver ? 'active' : '' ?>">
                                <div class="timeline-marker <?= $has_driver ? 'bg-success' : 'bg-secondary' ?>"><i class="fas <?= $has_driver ? 'fa-check' : 'fa-steering-wheel' ?>"></i></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Armada Ditugaskan</h6>
                                    <small class="text-muted"><?= $has_driver ? 'Kendaraan siap berangkat.' : 'Menunggu armada.' ?></small>
                                </div>
                            </li>

                            <?php $is_jalan = ($suratjalan->statussj >= 2); ?>
                            <li class="timeline-item <?= $is_jalan ? 'active' : '' ?>">
                                <div class="timeline-marker <?= $is_jalan ? 'bg-success' : 'bg-secondary' ?>"><i class="fas <?= $is_jalan ? 'fa-check' : 'fa-truck-fast' ?>"></i></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Dalam Perjalanan</h6>
                                    <small class="text-muted"><?= $is_jalan ? 'Hewan sedang di jalan menuju lokasi Anda.' : 'Menunggu truk berangkat.' ?></small>
                                </div>
                            </li>

                            <li class="timeline-item <?= $is_tiba ? 'active' : '' ?>">
                                <div class="timeline-marker <?= $is_tiba ? 'bg-success' : 'bg-secondary' ?>"><i class="fas <?= $is_tiba ? 'fa-check' : 'fa-map-marker-alt' ?>"></i></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Tiba di Lokasi</h6>
                                    <small class="text-muted">
                                        <?php 
                                            if ($is_tiba) {
                                                if ($jml_tiba == $jml_hewan) echo 'Semua hewan telah diserahkan.';
                                                else echo 'Sebagian hewan ('.$jml_tiba.'/'.$jml_hewan.') telah tiba.';
                                            } else { echo 'Belum tiba di tujuan.'; }
                                        ?>
                                    </small>
                                </div>
                            </li>

                            <?php $is_selesai = ($suratjalan->statussj == 3); ?>
                            <li class="timeline-item <?= $is_selesai ? 'active' : '' ?>">
                                <div class="timeline-marker <?= $is_selesai ? 'bg-success' : 'bg-secondary' ?>"><i class="fas <?= $is_selesai ? 'fa-check' : 'fa-flag-checkered' ?>"></i></div>
                                <div class="timeline-content border-0 bg-transparent p-0 pt-2">
                                    <h6 class="timeline-title">Selesai</h6>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card-custom">
                    <div class="card-header-info"><i class="fas fa-box-open me-2"></i> Daftar Muatan Hewan</div>
                    <div class="card-body p-3 p-md-4">
                        <?php if($jml_hewan == 0): ?>
                            <div class="alert alert-warning text-center rounded-4"><i class="fas fa-box-open mb-2 fs-3"></i><br>Belum ada hewan yang dimuat.</div>
                        <?php endif; ?>

                        <?php foreach($sapisj as $sapi): 
                            // Logika Status
                            if ($sapi->status == 1) {
                                $badge = '<span class="badge bg-primary px-3 rounded-pill">Persiapan</span>';
                                $waktu_detail = '';
                            } elseif ($sapi->status == 2) {
                                $badge = '<span class="badge bg-warning text-dark px-3 rounded-pill">Di Jalan</span>';
                                // Tampilkan Waktu Berangkat
                                $waktu_detail = !empty($sapi->waktu_berangkat) ? 
                                    '<div class="text-primary mt-2 small fw-bold"><i class="fas fa-truck-loading me-1"></i> Berangkat: ' . date('d M, H:i', strtotime($sapi->waktu_berangkat)) . '</div>' : '';
                            } elseif ($sapi->status == 3) {
                                $badge = '<span class="badge bg-success px-3 rounded-pill">Terkirim</span>';
                                // Tampilkan Waktu Sampai
                                $waktu_detail = !empty($sapi->waktu_sampai) ? 
                                    '<div class="text-success mt-2 small fw-bold"><i class="fas fa-check-circle me-1"></i> Sampai: ' . date('d M, H:i', strtotime($sapi->waktu_sampai)) . '</div>' : '';
                            } else {
                                $badge = '<span class="badge bg-secondary px-3 rounded-pill">Menunggu</span>';
                                $waktu_detail = '';
                            }
                        ?>
                        <div class="hewan-card <?= ($sapi->status == 3) ? 'done' : '' ?>">
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                                <h5 class="fw-bolder text-dark mb-0" style="word-break: break-word; line-height: 1.4;">
                                    <?= $sapi->kode_unik ?>
                                </h5>
                                <div class="flex-shrink-0 mt-1">
                                    <?= $badge ?>
                                </div>
                            </div>
                            
                            <div class="text-muted small mb-2"><i class="fas fa-user-circle me-1"></i> Kepemilikan: <b><?= isset($sapi->nama_customer) ? $sapi->nama_customer : 'NN' ?></b></div>
                            
                            <div class="bg-light p-2 rounded-3 small">
                                <i class="fas fa-location-dot text-danger me-1"></i> <span style="word-break: break-word;"><?= isset($sapi->alamat_lengkap) ? $sapi->alamat_lengkap : 'Alamat belum diatur' ?></span>
                            </div>
                    
                            <?= $waktu_detail ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>