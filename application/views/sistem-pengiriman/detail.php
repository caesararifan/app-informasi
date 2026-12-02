<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        body { font-family: 'Nunito', sans-serif; background-color: #f4f7f6; color: #334155; padding-bottom: 50px; }
        
        .top-navbar { background: linear-gradient(135deg, #d97706, #9a3412); padding: 15px 20px; color: white; display: flex; align-items: center; gap: 15px; position: sticky; top: 0; z-index: 100; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .top-navbar a { color: white; text-decoration: none; font-size: 1.2rem; }
        .top-navbar h5 { margin: 0; font-weight: 800; font-size: 1.1rem; }
        
        .card-custom { border: none; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); margin-bottom: 20px; overflow: hidden; }
        .card-header-info { background-color: #ffffff; border-bottom: 1px dashed #e2e8f0; padding: 15px 20px; font-weight: 700; }
        
        .item-card { background: white; border-radius: 16px; padding: 20px; margin-bottom: 15px; border-left: 5px solid #d97706; box-shadow: 0 4px 10px rgba(0,0,0,0.03); }
        .item-card.done { border-left-color: #10b981; background: #f8fafc; }
        .item-title { font-weight: 800; font-size: 1.1rem; color: #1e293b; margin-bottom: 5px; }
        
        .badge-status { padding: 6px 12px; border-radius: 8px; font-weight: 700; font-size: 0.8rem; }
        .btn-action { border-radius: 10px; padding: 10px 15px; font-weight: 700; font-size: 0.9rem; width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 10px; }
        
        .modal-content { border-radius: 20px; border: none; }

        /* TIMELINE CSS */
        .timeline { list-style: none; padding: 10px 0 0; margin: 0; position: relative; }
        .timeline:before { content: ''; position: absolute; top: 15px; bottom: 30px; left: 24px; width: 2px; background: #e2e8f0; }
        .timeline-item { position: relative; padding-left: 60px; margin-bottom: 25px; }
        .timeline-item:last-child { margin-bottom: 0; }
        .timeline-marker { position: absolute; left: 10px; top: 0; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; border: 3px solid white; box-shadow: 0 0 0 3px #e2e8f0; z-index: 1; transition: all 0.3s; }
        .timeline-item.active .timeline-marker { box-shadow: 0 0 0 3px #10b981; background-color: #10b981 !important; }
        .timeline-item.active .timeline-title { color: #10b981; }
        .timeline-content { padding-top: 4px; }
        .timeline-title { font-weight: 800; margin-bottom: 2px; font-size: 0.95rem; color: #64748b; transition: all 0.3s; }
        
        /* LOADING OVERLAY */
        .loading-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.85); z-index: 9999; display: flex; flex-direction: column; align-items: center; justify-content: center; backdrop-filter: blur(5px); }
        .lottie-container { width: 200px; height: 200px; }
    </style>
</head>
<body>

    <div id="loadingOverlay" class="loading-overlay" style="display: none;">
        <div class="lottie-container" id="lottieLoader"></div>
        <h5 class="mt-2 text-white fw-bold text-center">Memproses Data...<br><small class="fw-normal" style="font-size:14px; opacity:0.8;">Mohon tunggu sebentar</small></h5>
    </div>

    <div class="top-navbar d-flex justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <a href="<?= base_url('sistem-pengiriman') ?>"><i class="fas fa-arrow-left"></i></a>
            <h5>Detail Pengiriman: <?= $suratjalan->kode_suratjalan ?></h5>
        </div>
    </div>

    <div class="container mt-4">
        
        <?php 
            $jml_hewan = count($sapisj);
            $jml_tiba = 0;
            $all_done = true; // Akan false jika ada 1 yang belum selesai

            if ($jml_hewan > 0) {
                foreach($sapisj as $s) {
                    if($s->status == 3) { $jml_tiba++; } 
                    else { $all_done = false; }
                }
            } else {
                $all_done = false;
            }
            
            $is_tiba = ($jml_tiba > 0); // Active jika minimal 1 foto kedatangan diupload
        ?>

        <div class="card-custom bg-white">
            <div class="card-header-info text-primary"><i class="fas fa-route me-2"></i> Linimasa Pengiriman</div>
            <div class="card-body p-3">
                <ul class="timeline">
                    <li class="timeline-item active">
                        <div class="timeline-marker bg-success">
                            <i class="fas <?= ($jml_hewan > 0) ? 'fa-check' : 'fa-file-signature' ?>"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Surat Jalan Dibuat</h6>
                            <?php if ($jml_hewan > 0): ?>
                                <small class="text-success fw-bold">
                                    <i class="fas fa-check-circle me-1"></i> <?= $jml_hewan ?> hewan telah dimuat.
                                </small>
                            <?php else: ?>
                                <small class="text-muted">
                                    <i class="fas fa-hourglass-half me-1"></i> Menunggu muatan hewan.
                                </small>
                            <?php endif; ?>
                        </div>
                    </li>
                    
                    <?php $has_driver = isset($pengiriman->nama_driver); ?>
                    <li class="timeline-item <?= $has_driver ? 'active' : '' ?>">
                        <div class="timeline-marker <?= $has_driver ? 'bg-success' : 'bg-secondary' ?>"><i class="fas <?= $has_driver ? 'fa-check' : 'fa-solid fa-id-card' ?>"></i></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Armada Ditugaskan</h6>
                            <small class="text-muted"><?= $has_driver ? 'Driver: '.$pengiriman->nama_driver.' ('.$pengiriman->plat_nomor.')' : 'Menunggu penugasan armada.' ?></small>
                        </div>
                    </li>

                    <?php $is_jalan = ($suratjalan->statussj >= 2); ?>
                    <li class="timeline-item <?= $is_jalan ? 'active' : '' ?>">
                        <div class="timeline-marker <?= $is_jalan ? 'bg-success' : 'bg-secondary' ?>"><i class="fas <?= $is_jalan ? 'fa-check' : 'fa-truck-fast' ?>"></i></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Dalam Perjalanan</h6>
                            <small class="text-muted"><?= $is_jalan ? 'Sedang menuju ke lokasi tujuan.' : 'Menunggu armada berangkat.' ?></small>
                        </div>
                    </li>

                    <li class="timeline-item <?= $is_tiba ? 'active' : '' ?>">
                        <div class="timeline-marker <?= $is_tiba ? 'bg-success' : 'bg-secondary' ?>"><i class="fas <?= $is_tiba ? 'fa-check' : 'fa-map-marker-alt' ?>"></i></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Tiba di Lokasi</h6>
                            <small class="text-muted">
                                <?php 
                                    if ($is_tiba) {
                                        if ($jml_tiba == $jml_hewan) { echo 'Semua hewan telah diserahterimakan ke penerima.'; }
                                        else { echo 'Sebagian ('.$jml_tiba.' dari '.$jml_hewan.') hewan telah diturunkan di lokasi.'; }
                                    } else {
                                        echo 'Menunggu foto bukti kedatangan di lokasi.';
                                    }
                                ?>
                            </small>
                        </div>
                    </li>

                    <?php $is_selesai = ($suratjalan->statussj == 3); ?>
                    <li class="timeline-item <?= $is_selesai ? 'active' : '' ?>">
                        <div class="timeline-marker <?= $is_selesai ? 'bg-success' : 'bg-secondary' ?>"><i class="fas <?= $is_selesai ? 'fa-check' : 'fa-flag-checkered' ?>"></i></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Pengiriman Selesai</h6>
                            <small class="text-muted"><?= $is_selesai ? 'Perjalanan ditutup: '.date('d M Y, H:i', strtotime($suratjalan->waktu_selesaisj)) : 'Menunggu admin menyelesaikan perjalanan.' ?></small>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <div class="card-custom bg-white">
            <div class="card-header-info text-primary d-flex justify-content-between align-items-center">
                <span><i class="fas fa-info-circle me-2"></i> Informasi Perjalanan</span>
                <?php if($suratjalan->statussj == 1 || $suratjalan->statussj == null): ?>
                <?php endif; ?>
            </div>
            <div class="card-body p-3">
                <div class="row text-sm">
                    <div class="col-6 mb-2">
                        <span class="text-muted d-block" style="font-size: 0.8rem;">Tanggal & Sesi</span>
                        <?php 
                            // Logika penentuan Hari Kirim agar tidak muncul H-0
                            $tgl_val = isset($suratjalan->srtgl_kirim) ? $suratjalan->srtgl_kirim : 0;
                            if ($tgl_val == 8) {
                                $hari_str = "Hari H";
                            } elseif ($tgl_val > 8) {
                                $hari_str = "H+" . ($tgl_val - 8);
                            } else {
                                $hari_str = "H-" . (8 - $tgl_val);
                            }
                        ?>
                        <strong class="text-dark"><?= $hari_str ?> | Sesi <?= isset($suratjalan->srsesi_kirim) ? $suratjalan->srsesi_kirim : '-' ?></strong>
                    </div>
                    <div class="col-6 mb-2">
                        <span class="text-muted d-block" style="font-size: 0.8rem;">Status</span>
                        <?php 
                            if($suratjalan->statussj == 1) echo '<span class="badge bg-primary">Persiapan</span>';
                            elseif($suratjalan->statussj == 2) echo '<span class="badge bg-warning text-dark">Di Perjalanan</span>';
                            elseif($suratjalan->statussj == 3) echo '<span class="badge bg-success">Selesai Semua</span>';
                            else echo '<span class="badge bg-secondary">Belum Proses</span>';
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalMuatanSJ" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <form action="<?= base_url('sistem-pengiriman/createdetsuratjalan'); ?>" method="post" class="modal-content form-trigger-loading" style="border-radius:24px; border:none;">
                    <div class="modal-header" style="background: linear-gradient(135deg, #4f46e5, #3730a3);">
                        <h5 class="modal-title text-white"><i class="fas fa-list-check me-2"></i> Isi Muatan ke SJ Ini</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4 bg-light">
                        <input type="hidden" name="kode_suratjalan" value="<?= $suratjalan->kode_suratjalan ?>">
                        <div class="mb-2">
                            <label class="form-label text-indigo fw-bold" style="color: #4f46e5;">Pilih Hewan yang Dimuat</label>
                            <select name="id_product[]" class="form-select select2-multiple" multiple required style="width: 100%;">
                                <?php if(isset($products)){ foreach($products as $p): ?>
                                    <option value="<?= $p->id_product ?>"><?= $p->kode_unik ?> - <?= $p->nama_customer ?></option>
                                <?php endforeach; } ?>
                            </select>
                            <small class="text-muted mt-1 d-block"><i class="fas fa-info-circle"></i> Hanya sapi siap kirim yang muncul.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn text-white rounded-pill px-4 fw-bold" style="background-color: #4f46e5;">Simpan Muatan</button>
                    </div>
                </form>
            </div>
        </div>

        <h6 class="fw-bold mb-3 ms-1 text-muted text-uppercase" style="font-size: 0.85rem;">Daftar Muatan Hewan</h6>

        <?php 
            if($jml_hewan == 0) { 
                echo '<div class="alert alert-warning text-center rounded-4 shadow-sm"><i class="fas fa-box-open mb-2 fs-3"></i><br>Belum ada muatan hewan di Surat Jalan ini.</div>'; 
            }
            
            foreach($sapisj as $sapi): 
                if ($sapi->status == 1) { 
                    $badge = '<span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-1" style="font-size: 0.75rem;"><i class="fas fa-box-open me-1"></i> Persiapan</span>'; 
                } 
                elseif ($sapi->status == 2) { 
                    $badge = '<span class="badge rounded-pill bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-2 py-1" style="font-size: 0.75rem;"><i class="fas fa-truck-fast me-1"></i> Di Jalan</span>'; 
                } 
                elseif ($sapi->status == 3) { 
                    $badge = '<span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1" style="font-size: 0.75rem;"><i class="fas fa-check-circle me-1"></i> Terkirim</span>'; 
                } 
                else { 
                    $badge = '<span class="badge rounded-pill bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1" style="font-size: 0.75rem;"><i class="fas fa-clock me-1"></i> Menunggu</span>'; 
                }

                $wa_number = isset($sapi->no_penerima) ? $sapi->no_penerima : '';
                $wa_name = isset($sapi->nama_penerima) ? $sapi->nama_penerima : (isset($sapi->nama_customer) ? $sapi->nama_customer : 'Customer');
                $wa_text = "Hallo *".$wa_name."*, Alhamdulillah Hewan Qurban Anda dengan Kode *".$sapi->kode_unik."* Sesuai Surat Jalan *".$suratjalan->kode_suratjalan."* Sedang Dalam *Persiapan Pengiriman*.%0A%0AAkan ada *driver nusaQu* yang menghubungi anda jika sudah memulai pengiriman dan akan mengirim *live location whatsapp* agar anda bisa memantau secara realtime.%0A%0ATerima Kasih";
        ?>
        <div class="item-card <?= ($sapi->status == 3) ? 'done' : '' ?>">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <div class="item-title mb-0" style="font-size: 1.05rem;"><?= $sapi->kode_unik ?></div>
                    <div class="text-muted" style="font-size: 0.75rem;"><i class="fas fa-user text-secondary me-1"></i> <?= isset($sapi->nama_customer) ? $sapi->nama_customer : 'Tidak diketahui' ?></div>
                </div>
                <div class="text-end text-nowrap">
                    <?= $badge ?>
                </div>
            </div>

            <div class="bg-light p-2 rounded-3 mb-3 border" style="font-size: 0.8rem;">
                <div class="d-flex align-items-start">
                    <i class="fas fa-location-dot text-danger mt-1 me-2"></i> 
                    <span style="line-height: 1.4;"><?= isset($sapi->alamat_lengkap) ? $sapi->alamat_lengkap : 'Alamat belum diatur' ?></span>
                </div>
            </div>

            <div class="row g-2">
                <?php if($sapi->status == 1 || $sapi->status == null): ?>
                    <div class="col-12"><button class="btn btn-warning btn-action text-dark" data-bs-toggle="modal" data-bs-target="#modalBerangkat<?= $sapi->id_product ?>"><i class="fas fa-camera"></i> Mulai Kirim</button></div>
                <?php elseif($sapi->status == 2): ?>
                    <div class="col-6"><button class="btn btn-outline-secondary btn-action" data-bs-toggle="modal" data-bs-target="#viewBerangkat<?= $sapi->id_product ?>"><i class="fas fa-image"></i> Cek Foto</button></div>
                    <div class="col-6"><button class="btn btn-primary btn-action" data-bs-toggle="modal" data-bs-target="#modalSampai<?= $sapi->id_product ?>"><i class="fas fa-flag-checkered"></i> Tiba di Lokasi</button></div>
                <?php elseif($sapi->status == 3): ?>
                    <div class="col-6"><button class="btn btn-outline-success btn-action" data-bs-toggle="modal" data-bs-target="#viewBerangkat<?= $sapi->id_product ?>">Foto Berangkat</button></div>
                    <div class="col-6"><button class="btn btn-outline-success btn-action" data-bs-toggle="modal" data-bs-target="#viewSampai<?= $sapi->id_product ?>">Foto Sampai</button></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="modal fade" id="modalBerangkat<?= $sapi->id_product ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <form action="<?= base_url('sistem-pengiriman/mulai_kirim') ?>" method="post" enctype="multipart/form-data" class="modal-content form-trigger-loading">
                    <div class="modal-header bg-warning">
                        <h5 class="modal-title text-dark">Upload Foto Berangkat</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <input type="hidden" name="id_product" value="<?= $sapi->id_product ?>">
                        <input type="hidden" name="kode_suratjalan" value="<?= $suratjalan->kode_suratjalan ?>">
                        <input type="file" name="img_berangkat" class="form-control form-control-lg" required>
                        <small class="text-muted mt-2 d-block"><i class="fas fa-info-circle"></i> Bisa dari galeri atau kamera langsung.</small>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="submit" class="btn btn-warning w-100 rounded-pill fw-bold">Upload</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="modal fade" id="modalSampai<?= $sapi->id_product ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <form action="<?= base_url('sistem-pengiriman/sampai_kirim') ?>" method="post" enctype="multipart/form-data" class="modal-content form-trigger-loading">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title text-white">Upload Foto Sampai</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <input type="hidden" name="id_product" value="<?= $sapi->id_product ?>">
                        <input type="hidden" name="kode_suratjalan" value="<?= $suratjalan->kode_suratjalan ?>">
                        <input type="file" name="img_sampai" class="form-control form-control-lg" required>
                        <small class="text-muted mt-2 d-block"><i class="fas fa-info-circle"></i> Bisa dari galeri atau kamera langsung.</small>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold">Upload</button>
                    </div>
                </form>
            </div>
        </div>

        <?php if($sapi->img_berangkat): ?>
        <div class="modal fade" id="viewBerangkat<?= $sapi->id_product ?>" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content p-3 text-center"><h6>Foto Keberangkatan</h6><img src="<?= base_url('assets/img/pengiriman/' . $sapi->img_berangkat) ?>" class="img-fluid rounded-3"><button type="button" class="btn btn-light mt-3 w-100" data-bs-dismiss="modal">Tutup</button></div></div></div>
        <?php endif; ?>

        <?php if($sapi->img_sampai): ?>
        <div class="modal fade" id="viewSampai<?= $sapi->id_product ?>" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content p-3 text-center"><h6>Foto Kedatangan</h6><img src="<?= base_url('assets/img/pengiriman/' . $sapi->img_sampai) ?>" class="img-fluid rounded-3"><button type="button" class="btn btn-light mt-3 w-100" data-bs-dismiss="modal">Tutup</button></div></div></div>
        <?php endif; ?>

        <?php endforeach; ?>

        <?php if ($all_done && $suratjalan->statussj != 3 && $jml_hewan > 0): ?>
            <div class="mt-4 mb-5">
                <form id="formSelesaiKirim" action="<?= base_url('sistem-pengiriman/selesai_kirim') ?>" method="post">
                    <input type="hidden" name="kode_suratjalan" value="<?= $suratjalan->kode_suratjalan ?>">
                    <button type="button" id="btnSelesaiSweet" class="btn btn-success btn-lg w-100 rounded-pill fw-bold shadow">
                        <i class="fas fa-check-double me-2"></i> Selesaikan Perjalanan Ini
                    </button>
                </form>
            </div>
        <?php endif; ?>

    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.10.2/lottie.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.select2-multiple').select2({ theme: 'bootstrap-5', placeholder: "Cari sapi...", dropdownParent: $('#modalMuatanSJ'), width: '100%' });

            // Lottie Loading
            bodymovin.loadAnimation({
                container: document.getElementById('lottieLoader'), 
                renderer: 'svg', loop: true, autoplay: true,
                path: 'https://lottie.host/933da3ec-ba45-42b7-a3aa-b93d0382dcf3/V5m2U1u3rT.json'
            });

            $('.form-trigger-loading').on('submit', function() { $('#loadingOverlay').fadeIn(200); });

            // SweetAlert Konfirmasi Selesai
            $('#btnSelesaiSweet').click(function() {
                Swal.fire({
                    title: 'Selesaikan Perjalanan?',
                    text: "Pastikan semua hewan telah diserahkan dan foto kedatangan sudah diupload!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#ef4444',
                    confirmButtonText: '<i class="fas fa-check me-1"></i> Ya, Selesaikan!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    customClass: { popup: 'rounded-4' }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#loadingOverlay').fadeIn(200);
                        $('#formSelesaiKirim').submit();
                    }
                });
            });

            // SweetAlert Flashdata
            <?php if ($this->session->flashdata('success')): ?>
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: '<?= $this->session->flashdata('success'); ?>', showConfirmButton: false, timer: 2500, customClass: { popup: 'rounded-4' }});
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                Swal.fire({ icon: 'error', title: 'Gagal!', html: '<?= $this->session->flashdata('error'); ?>', customClass: { popup: 'rounded-4' }});
            <?php endif; ?>
        });
    </script>
</body>
</html>