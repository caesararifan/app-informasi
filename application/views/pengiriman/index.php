<style>
    /* CUSTOM STYLING UNTUK TAMPILAN MODERN */
    body { background-color: #f8fafc; font-family: 'Nunito', sans-serif; }
    
    .tracking-header {
        background: linear-gradient(135deg, #d97706 0%, #78350f 100%);
        padding: 50px 20px 70px;
        border-radius: 0 0 30px 30px;
        color: white;
        text-align: center;
        box-shadow: 0 10px 30px rgba(217, 119, 6, 0.2);
        margin-bottom: -35px;
    }

    .search-container {
        background: white;
        padding: 8px;
        border-radius: 50px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        max-width: 650px;
        margin: 0 auto;
        position: relative;
        z-index: 10;
        display: flex;
        align-items: center;
    }

    .search-container input {
        border: none;
        padding: 15px 25px;
        border-radius: 50px;
        box-shadow: none !important;
        font-weight: 600;
        font-size: 1.05rem;
        width: 100%;
        color: #1e293b;
        outline: none;
    }

    .search-container button {
        background-color: #ea580c;
        color: white;
        border: none;
        border-radius: 50px;
        padding: 12px 30px;
        font-weight: 700;
        transition: all 0.3s ease;
        white-space: nowrap;
        font-size: 1.05rem;
    }

    .search-container button:hover {
        background-color: #c2410c;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(234, 88, 12, 0.4);
    }

    .result-card {
        background: white;
        border-radius: 20px;
        border: 2px solid transparent;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        margin-bottom: 25px;
        overflow: hidden;
        transition: transform 0.3s ease;
    }
    
    .result-card:hover { 
        transform: translateY(-5px); 
        border-color: #fde68a; 
        box-shadow: 0 15px 35px rgba(217, 119, 6, 0.1);
    }

    .card-header-custom {
        background: #fff;
        padding: 20px 25px;
        border-bottom: 2px dashed #e2e8f0;
        display: flex;
        flex-direction: column;
    }

    @media (min-width: 768px) {
        .card-header-custom {
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
        }
        
        /*input::placeholder {*/
        /*    font-size: 13px !important;*/
        /*}*/
    }
    
    @media (max-width: 768px) {
        .form-style::placeholder {
            font-size: 13px !important;
        }
    }

    .info-box {
        background: #f8fafc;
        padding: 15px;
        border-radius: 15px;
        height: 100%;
        border: 1px solid #f1f5f9;
    }
    
    .info-label { font-size: 0.8rem; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 5px;}
    .info-value { font-size: 1.05rem; color: #1e293b; font-weight: 800; }
</style>

<div class="tracking-header">
    <div class="container">
        <img src="<?= base_url('assets/img/nusaqu.png'); ?>" alt="nusaQu" style="max-width: 180px; filter: brightness(0) invert(1);" class="mb-4">
        <h2 class="fw-bolder mb-2">Lacak Pengiriman Hewan</h2>
        <p class="text-white-50 mb-0">Pantau status Surat Jalan atau temukan hewan Qurban Anda.</p>
    </div>
</div>

<div class="container mb-5">
    <form action="<?= base_url('pengiriman/search') ?>" method="GET" class="search-container">
        <input type="text" name="keyword" class="form-style" placeholder="Contoh: NQ001 atau SQ-T001" value="<?= isset($keyword) ? $keyword : '' ?>" required>
        <button type="submit"><i class="fas fa-search me-2"></i> Cari</button>
    </form>

    <div class="row justify-content-center mt-5">
        <div class="col-lg-10">

            <?php if (!empty($keyword)): ?>
                <div class="text-center mb-4">
                    <span class="badge bg-light text-dark border px-4 py-2 rounded-pill" style="font-size: 0.95rem;">
                        Hasil pencarian untuk: <span class="text-warning fw-bold">"<?= $keyword ?>"</span>
                    </span>
                </div>
            <?php endif; ?>

            <?php if (!empty($search_result)): ?>

                <?php 
                // Array Mapping yang sangat efisien untuk menggantikan puluhan baris IF-ELSE Anda
                $tgl_map = [1=>'H-7', 2=>'H-6', 3=>'H-5', 4=>'H-4', 5=>'H-3', 6=>'H-2', 7=>'H-1', 8=>'Hari H', 9=>'H+1', 10=>'H+2', 11=>'H+3'];
                $sesi_map = [1=>'Sesi 1 (Pagi-Siang)', 2=>'Sesi 2 (Siang-Malam)'];
                
                // Fallback Kandang jika JOIN Model belum sempurna
                $kandang_map = [1=>'nusaQu Bogor', 2=>'Nusa Farm', 3=>'Kambing/Domba'];

                foreach ($search_result as $row): 
                    // 1. Tentukan Status
                    if ($row->statussj == 1) {
                        $status_badge = '<span class="badge bg-primary px-3 py-2 rounded-pill text-white" style="font-size:0.85rem;"><i class="fas fa-box me-1 mr-1"></i> Persiapan Dikirim</span>';
                    } elseif ($row->statussj == 2) {
                        $status_badge = '<span class="badge bg-info px-3 py-2 rounded-pill text-white" style="font-size:0.85rem;"><i class="fas fa-solid fa-truck me-1 mr-1"></i> Proses Kirim</span>';
                    } elseif ($row->statussj == 3) {
                        $status_badge = '<span class="badge bg-success px-3 py-2 rounded-pill text-white" style="font-size:0.85rem;"><i class="fas fa-check-double me-1 mr-1"></i> Terkirim</span>';
                    } else {
                        $status_badge = '<span class="badge bg-danger px-3 py-2 rounded-pill text-white" style="font-size:0.85rem;"><i class="fas fa-clock me-1 mr-1"></i> Belum Ada Status</span>';
                    }

                    // 2. Terjemahkan Data
                    $hari_kirim = isset($tgl_map[$row->srtgl_kirim]) ? $tgl_map[$row->srtgl_kirim] : 'Belum Atur Hari';
                    $sesi_kirim = isset($sesi_map[$row->srsesi_kirim]) ? $sesi_map[$row->srsesi_kirim] : 'Belum Atur Sesi';
                    
                    // Ambil nama mitra (prioritaskan dari JOIN database $row->nama_mitra jika ada, jika tidak pakai fallback array)
                    $nama_kandang = !empty($row->nama_mitra) ? $row->nama_mitra : (isset($kandang_map[$row->posisi_suratjalan]) ? $kandang_map[$row->posisi_suratjalan] : 'Kandang Tidak Diketahui');
                ?>

                <div class="result-card">
                    <div class="card-header-custom">
                        <div class="mb-2 mb-md-0">
                            <span class="info-label text-warning mb-1">Nomor Surat Jalan</span>
                            <h4 class="fw-bolder text-dark m-0"><i class="fas fa-file-invoice text-primary me-2 mr-2"></i><b><?= $row->kode_suratjalan ?></b></h4>
                        </div>
                        <div>
                            <?= $status_badge ?>
                        </div>
                    </div>
                    
                    <div class="card-body p-4">
                        <div class="row g-3">
                            
                            <div class="col-6 col-md-3">
                                <div class="info-box">
                                    <span class="info-label">Kode Hewan</span>
                                    <div class="info-value text-primary">
                                        <i class="fas fa-tag me-1"></i> <?= !empty($row->kode_unik) ? $row->kode_unik : '-' ?>
                                        <?php if(!empty($row->bobot)): ?>
                                            <div class="small text-muted mt-1 fw-normal">(<?= $row->bobot ?> Kg)</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-3">
                                <div class="info-box">
                                    <span class="info-label">Kandang Asal</span>
                                    <div class="info-value"><i class="fas fa-home text-muted me-1"></i> <?= $nama_kandang ?></div>
                                </div>
                            </div>

                            <div class="col-6 col-md-3">
                                <div class="info-box">
                                    <span class="info-label">Jadwal Hari</span>
                                    <div class="info-value"><span class="badge bg-warning text-dark px-2"><?= $hari_kirim ?></span></div>
                                </div>
                            </div>

                            <div class="col-6 col-md-3">
                                <div class="info-box">
                                    <span class="info-label">Sesi Kirim</span>
                                    <div class="info-value"><i class="fas fa-clock text-muted me-1"></i> <span style="font-size: 0.9rem;"><?= $sesi_kirim ?></span></div>
                                </div>
                            </div>

                        </div>

                        <?php if (!empty($row->keterangansj)): ?>
                            <div class="mt-3 p-3 bg-light rounded-3 border">
                                <span class="info-label mb-1">Catatan Pengiriman:</span>
                                <span class="text-muted small fw-bold"><?= $row->keterangansj ?></span>
                            </div>
                        <?php endif; ?>
                        
                    </div>
                    
                    <!--<div class="card-footer bg-white text-end py-3 border-top-0">-->
                    <!--    <a href="<?= base_url('admin/detailsj/'.$row->kode_suratjalan) ?>" class="btn btn-outline-danger rounded-pill px-4 fw-bold">-->
                    <!--        Lihat Detail Rute <i class="fas fa-arrow-right ms-2"></i>-->
                    <!--    </a>-->
                    <!--</div>-->
                </div>

                <?php endforeach; ?>

            <?php elseif (isset($keyword)): ?>
                <div class="card border-0 shadow-sm text-center py-5" style="border-radius: 20px;">
                    <div class="card-body py-5">
                        <div class="mb-4">
                            <i class="fas fa-search-minus text-gray-300" style="font-size: 5rem; color: #cbd5e1;"></i>
                        </div>
                        <h4 class="fw-bolder text-dark mb-2">Oops, Data Tidak Ditemukan!</h4>
                        <p class="text-muted mb-0">Kami tidak dapat menemukan Surat Jalan atau Hewan dengan kode <b>"<?= $keyword ?>"</b>.<br>Silakan periksa kembali kode yang Anda ketikkan.</p>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
    
    <div class="row justify-content-center mt-3">
        <div class="col-lg-8">
            <div class="bg-white p-4 rounded-4 shadow-sm border text-center">
                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-info-circle text-primary me-2"></i> Informasi Sesi Pengiriman</h6>
                <div class="row text-muted small fw-bold">
                    <div class="col-md-6 mb-2 mb-md-0"><i class="fas fa-sun text-warning me-1"></i> Sesi 1 : Jam 00:00 (Malam) - 12:00 (Siang)</div>
                    <div class="col-md-6"><i class="fas fa-moon text-dark me-1"></i> Sesi 2 : Jam 12:00 (Siang) - 00:00 (Malam)</div>
                </div>
            </div>
        </div>
    </div>
</div>