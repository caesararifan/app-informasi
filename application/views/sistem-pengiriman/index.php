<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengiriman Logistik - nusaQu</title>
    
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://nusaqu.id">
    <link rel="preload" as="image" href="https://nusaqu.id/tema/img/ddd.png">
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.min.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" media="print" onload="this.media='all'">

    <style>
        :root {
            --primary-color: #d97706; 
            --dark-color: #78350f;    
            --accent-color: #ea580c;  
            --bg-light: #f8fafc;     
        }
        
        body { font-family: 'Nunito', sans-serif; background-color: var(--bg-light); color: #334155; overflow-x: hidden; }
        
        /* NAVBAR & HAMBURGER MENU */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
            padding: 12px 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        
        /* LOADING OVERLAY */
        #loading-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(255, 255, 255, 0.8); z-index: 9999;
            display: none; align-items: center; justify-content: center; flex-direction: column;
        }
        .spinner-border-custom { width: 4rem; height: 4rem; border-width: 0.3em; color: var(--primary-color); }
        .brand-logo { height: 40px; transition: transform 0.3s ease; }
        .brand-logo:hover { transform: scale(1.05); }

        #navbarNav { transition: none !important; }
        #navbarNav.nav-fading { display: block !important; }
        .nav-inner {
            background: #fff; border-radius: 14px; box-shadow: 0 8px 32px rgba(0,0,0,0.07);
            border: 1px solid #f1f5f9; padding: 16px 20px; margin-top: 10px;
            opacity: 0; transform: translateY(-6px);
            transition: opacity 0.22s cubic-bezier(0.4, 0, 0.2, 1), transform 0.22s cubic-bezier(0.4, 0, 0.2, 1);
        }
        #navbarNav.show .nav-inner, #navbarNav.nav-fading .nav-inner { opacity: 1; transform: translateY(0); }
        #navbarNav.nav-hiding .nav-inner { opacity: 0; transform: translateY(-6px); }
        
        @media (min-width: 992px) {
            .nav-inner { all: unset; display: contents; }
            .brand-logo { height: 45px; }
        }

        .navbar-toggler { border: none; background: transparent; padding: 8px 10px; box-shadow: none !important; cursor: pointer; }
        .burger-svg { display: block; width: 26px; height: 20px; overflow: visible; }
        .burger-svg line { stroke: var(--primary-color); stroke-width: 2.5; stroke-linecap: round; transform-box: view-box; transform-origin: 12px 9px; transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.25s cubic-bezier(0.4, 0, 0.2, 1); }
        .burger-svg.open line:nth-child(1) { transform: translateY(8px) rotate(45deg); }
        .burger-svg.open line:nth-child(2) { opacity: 0; transform: scaleX(0); }
        .burger-svg.open line:nth-child(3) { transform: translateY(-8px) rotate(-45deg); }

        /* HERO & CARDS */
        .hero-section { background: linear-gradient(135deg, var(--primary-color) 0%, var(--dark-color) 100%); padding: 40px 20px 80px; color: white; text-align: center; border-bottom-left-radius: 40px; border-bottom-right-radius: 40px; margin-bottom: -50px; box-shadow: 0 10px 30px rgba(217, 119, 6, 0.2); }
        .menu-card { background: white; border-radius: 20px; padding: 30px 15px; text-align: center; box-shadow: 0 5px 20px rgba(0,0,0,0.04); border: 2px solid transparent; transition: all 0.3s ease; cursor: pointer; height: 100%; }
        .menu-card:hover { transform: translateY(-10px); border-color: var(--primary-color); box-shadow: 0 15px 30px rgba(217, 119, 6, 0.15); }
        .icon-box { width: 65px; height: 65px; border-radius: 18px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.8rem; margin-bottom: 15px; transition: all 0.3s ease; }
        
        .card-1 .icon-box { background: #fef3c7; color: var(--primary-color); }
        .card-2 .icon-box { background: #e0e7ff; color: #0284c7; }
        .card-3 .icon-box { background: #dcfce7; color: #059669; }
        .card-5 .icon-box { background: #fce7f3; color: #e11d48; }
        
        .menu-card:hover .icon-box { background: var(--primary-color); color: white; }
        .menu-title { font-weight: 800; font-size: 1.05rem; margin-bottom: 5px; color: #1e293b; }
        .menu-desc { font-size: 0.8rem; color: #64748b; margin: 0; }
        
        /* MODALS & FORMS */
        .modal-content { border-radius: 24px; border: none; box-shadow: 0 15px 50px rgba(0,0,0,0.2); }
        .modal-header { border-bottom: 1px solid #f1f5f9; padding: 20px 25px; border-top-left-radius: 24px; border-top-right-radius: 24px; display: flex; align-items: center; justify-content: space-between; }
        .header-actions { display: flex; align-items: center; gap: 10px; }
        .form-label { font-weight: 700; color: #475569; font-size: 0.9rem; margin-bottom: 6px; }
        .form-control, .form-select { border-radius: 12px; padding: 12px 15px; border: 1px solid #cbd5e1; font-size: 0.95rem; }
        .form-control:focus, .form-select:focus { border-color: var(--primary-color); box-shadow: 0 0 0 4px rgba(217, 119, 6, 0.1); }
        .section-title { font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; color: var(--primary-color); font-weight: 800; margin-bottom: 15px; border-bottom: 2px dashed #e2e8f0; padding-bottom: 8px; }
        
        /* DATATABLES */
        .dataTables_wrapper .row { margin-bottom: 10px; }
        table.dataTable { border-collapse: collapse !important; border-radius: 10px; overflow: hidden; width: 100% !important; }
        table.dataTable thead th { background-color: #f1f5f9; border-bottom: 2px solid #e2e8f0; font-weight: 700; color: #475569; padding: 12px; white-space: nowrap; }
        table.dataTable tbody td { padding: 12px; vertical-align: middle; white-space: nowrap; }

        @media (max-width: 768px) {
            .modal-header { flex-direction: column; align-items: flex-start !important; padding: 15px; position: relative; }
            .modal-header .modal-title { margin-bottom: 15px !important; padding-right: 30px; }
            .btn-close-mobile { position: absolute; top: 20px; right: 20px; margin: 0; }
            .header-actions { width: 100%; display: flex; gap: 8px; justify-content: space-between; }
            .header-actions .btn { flex: 1; justify-content: center; display: flex; align-items: center; font-size: 0.85rem; padding: 10px 5px; }
            .modal-body { padding: 15px !important; }
            .bg-white.p-3 { padding: 10px !important; }
            table.dataTable tbody td { font-size: 0.85rem; padding: 10px 8px; }
            .dataTables_filter input { width: 150px !important; }
        }
    </style>
</head>
<body>
    <div id="loading-overlay">
        <div class="spinner-border spinner-border-custom" role="status"></div>
        <h4 class="mt-3 fw-bold text-dark">Mohon Tunggu...</h4>
        <p class="text-muted">Sedang memproses data</p>
    </div>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img class="brand-logo" src="https://nusaqu.id/tema/img/ddd.png" alt="nusaQu Logo" width="120" height="40" fetchpriority="high" decoding="async" />
            </a>

            <button id="burgerBtn" class="navbar-toggler" type="button" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <svg id="burgerSvg" class="burger-svg" viewBox="0 0 24 18" xmlns="http://www.w3.org/2000/svg">
                    <line x1="0" y1="1"  x2="24" y2="1"/>
                    <line x1="4" y1="9"  x2="20" y2="9"/>
                    <line x1="0" y1="17" x2="24" y2="17"/>
                </svg>
            </button>

            <div id="navbarNav" class="navbar-collapse" style="display:none;">
                <div class="nav-inner d-flex flex-column flex-lg-row align-items-lg-center w-100 justify-content-end gap-3">
                    <a href="<?= base_url('auth/logout_pengiriman') ?>" class="btn btn-danger rounded-pill px-4 fw-bold shadow-sm d-inline-flex align-items-center justify-content-center">
                        <i class="fas fa-sign-out-alt me-2"></i> Keluar Sistem
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 text-center text-lg-start">
                    <span class="badge bg-white text-primary px-3 py-2 rounded-pill fw-bolder shadow-sm mb-3 d-inline-flex align-items-center justify-content-center" style="font-size: 0.85rem;">
                        <i class="fas fa-truck-fast me-2"></i> Pengiriman Logistik Cerdas
                    </span>
                    <h2 class="fw-bold mb-2">Dashboard Pengiriman</h2>
                    <p class="mb-0 text-white-50">Kelola rute, surat jalan, dan armada pengiriman dengan mudah.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container pb-5 position-relative" style="z-index: 10;">
        <div class="row g-4 justify-content-center">
            <div class="col-6 col-md-6">
                <div class="menu-card card-1 modal-trigger" data-toggle="modal" data-target="#modalListAlamat" data-bs-toggle="modal" data-bs-target="#modalListAlamat">
                    <div class="icon-box"><i class="fas fa-map-location-dot"></i></div>
                    <h3 class="menu-title">Data Alamat</h3>
                    <p class="menu-desc">Input alamat penerima</p>
                </div>
            </div>
            <div class="col-6 col-md-6">
                <div class="menu-card card-2 modal-trigger" data-toggle="modal" data-target="#modalListPasangan" data-bs-toggle="modal" data-bs-target="#modalListPasangan">
                    <div class="icon-box"><i class="fas fa-box-open"></i></div>
                    <h3 class="menu-title">Alamat Kirim</h3>
                    <p class="menu-desc">Set Alamat Kirim dan Product</p>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="menu-card card-3 modal-trigger" data-toggle="modal" data-target="#modalPilihMitra" data-bs-toggle="modal" data-bs-target="#modalPilihMitra">
                    <div class="icon-box"><i class="fas fa-file-signature"></i></div>
                    <h3 class="menu-title">Surat Jalan & Muatan Product</h3>
                    <p class="menu-desc">Pilih Kandang dan buat Surat Jalan</p>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="menu-card card-5 modal-trigger" data-toggle="modal" data-target="#modalListPengiriman" data-bs-toggle="modal" data-bs-target="#modalListPengiriman">
                    <div class="icon-box"><i class="fas fa-truck-fast"></i></div>
                    <h3 class="menu-title">Pengiriman</h3>
                    <p class="menu-desc">Atur Pengiriman & Pantau Perjalanan</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalPilihMitra" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-success" style="border: 2px solid;">
                <div class="modal-header bg-light d-flex flex-row justify-content-between align-items-center">
                    <h5 class="modal-title m-0 fw-bold"><i class="fas fa-building text-success me-2"></i> Pilih Kandang Asal</h5>
                    <button type="button" class="btn-close modal-close-btn" data-dismiss="modal" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <p class="text-muted mb-4">Pilih kandang asal terlebih dahulu untuk memfilter dan mengelola Surat Jalan.</p>
                    <div class="row g-3">
                        <?php if(isset($mitrabisnis)){ foreach($mitrabisnis as $item_raw): $item = (object)$item_raw; ?>
                        <div class="col-md-6">
                            <button class="btn btn-outline-success w-100 py-3 fw-bold shadow-sm" style="border-radius: 15px;" onclick="bukaListSJ('<?= $item->id_mitra ?>', '<?= $item->nama_mitra ?>')">
                                <i class="fas fa-home fs-4 d-block mb-2"></i> <?= $item->nama_mitra; ?>
                            </button>
                        </div>
                        <?php endforeach; } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalListAlamat" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title m-0 fw-bold"><i class="fas fa-map text-warning me-2"></i> Data Alamat Customer</h5>
                    <button type="button" class="btn-close btn-close-mobile d-md-none modal-close-btn" data-dismiss="modal" data-bs-dismiss="modal"></button>
                    <div class="header-actions">
                        <button class="btn btn-warning fw-bold text-dark rounded-pill shadow-sm modal-trigger" data-toggle="modal" data-target="#modalFormAlamat" data-bs-toggle="modal" data-bs-target="#modalFormAlamat">
                            <i class="fas fa-plus me-1"></i> Tambah Alamat
                        </button>
                        <button type="button" class="btn-close d-none d-md-block ms-3 modal-close-btn" data-dismiss="modal" data-bs-dismiss="modal"></button>
                    </div>
                </div>
                <div class="modal-body bg-light p-4">
                    <div class="bg-white p-3 rounded-4 shadow-sm border">
                        <div class="table-responsive">
                            <table class="table table-hover w-100 text-nowrap" id="tableAlamatCustomer">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Customer</th>
                                        <th>No Hp Customer</th>
                                        <th>Nama Penerima</th>
                                        <th>No Hp Penerima</th>
                                        <th>Alamat</th>
                                        <th>Provinsi</th>
                                        <th>Kabupaten</th>
                                        <th>Kecamatan</th>
                                        <th>Kelurahan</th>
                                        <th>Kode pos</th>
                                        <th>Tanggal Kirim</th>
                                        <th>Sesi Kirim</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $tgl_map = [1=>'H-7', 2=>'H-6', 3=>'H-5', 4=>'H-4', 5=>'H-3', 6=>'H-2', 7=>'H-1', 8=>'Hari H', 9=>'H+1', 10=>'H+2', 11=>'H+3'];
                                    $no = 1; 
                                    foreach($list_alamat as $al): 
                                        $t_str = isset($tgl_map[$al->tanggal_kirim]) ? $tgl_map[$al->tanggal_kirim] : '-';
                                        $s_str = ($al->sesi_kirim == 1) ? 'Sesi 1' : (($al->sesi_kirim == 2) ? 'Sesi 2' : '-');
                                    ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= !empty($al->nama_customer) ? '<span class="fw-bold">'.$al->nama_customer.'</span>' : '-'; ?></td>
                                        <td><?= isset($al->no_customer) ? $al->no_customer : '-'; ?></td>
                                        <td><?= !empty($al->nama_penerima) ? '<span class="fw-bold">'.$al->nama_penerima.'</span>' : '-'; ?></td>
                                        <td><?= isset($al->no_penerima) ? $al->no_penerima : '-'; ?></td>
                                        <td><div style="min-width: 250px; white-space: normal;"><?= isset($al->alamat_lengkap) ? $al->alamat_lengkap : ''; ?></div></td>
                                        <td><?= isset($al->nama_provinsi) ? $al->nama_provinsi : '-'; ?></td>
                                        <td><?= isset($al->nama_kota) ? $al->nama_kota : '-'; ?></td>
                                        <td><?= isset($al->nama_kecamatan) ? $al->nama_kecamatan : '-'; ?></td>
                                        <td><?= isset($al->nama_kelurahan) ? $al->nama_kelurahan : '-'; ?></td>
                                        <td><?= isset($al->kode_pos) ? $al->kode_pos : '-'; ?></td>
                                        <td><span class="badge bg-info text-dark"><?= $t_str; ?></span></td>
                                        <td><?= $s_str; ?></td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <button type="button" class="btn btn-sm btn-outline-warning rounded-pill px-2 shadow-sm" onclick="editAlamatModal(<?= $al->id_alamat; ?>, this)" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2 shadow-sm" onclick="hapusAlamat(<?= $al->id_alamat; ?>, this)" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditAlamat" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content" id="contentModalEdit"></div>
        </div>
    </div>

    <div class="modal fade" id="modalListPasangan" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title m-0 fw-bold"><i class="fas fa-box-open text-primary me-2"></i> Data Alamat Kirim</h5>
                    <button type="button" class="btn-close btn-close-mobile d-md-none modal-close-btn" data-dismiss="modal" data-bs-dismiss="modal"></button>
                    <div class="header-actions">
                        <button class="btn btn-primary fw-bold text-white rounded-pill shadow-sm modal-trigger" data-toggle="modal" data-target="#modalFormPasangan" data-bs-toggle="modal" data-bs-target="#modalFormPasangan">
                            <i class="fas fa-link me-1"></i> Set Alamat Kirim
                        </button>
                        <button type="button" class="btn-close d-none d-md-block ms-3 modal-close-btn" data-dismiss="modal" data-bs-dismiss="modal"></button>
                    </div>
                </div>
                
                <div class="modal-body bg-light p-3 p-md-4">
                    <div class="accordion mb-3 shadow-sm" id="accordionFilterKirim">
                        <div class="accordion-item border-0 rounded-4 overflow-hidden">
                            <h2 class="accordion-header" id="headingFilterKirim">
                                <button class="accordion-button collapsed py-2 bg-white text-primary fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFilterKirim" aria-expanded="false" aria-controls="collapseFilterKirim">
                                    <i class="fas fa-filter me-2"></i> Filter Data Pengiriman
                                </button>
                            </h2>
                            <div id="collapseFilterKirim" class="accordion-collapse collapse" aria-labelledby="headingFilterKirim" data-bs-parent="#accordionFilterKirim">
                                <div class="accordion-body bg-white border-top row g-3">
                                    <div class="col-6 col-md-2">
                                        <label class="form-label small mb-1 fw-bold">Kandang / Mitra</label>
                                        <select id="flt2_mitra" class="form-select form-select-sm">
                                            <option value="">Semua</option>
                                            <?php if(isset($mitrabisnis)){ foreach($mitrabisnis as $item_raw): $item = (object)$item_raw; ?>
                                                <option value="<?= isset($item->nama_mitra) ? trim($item->nama_mitra) : '' ?>">
                                                    <?= isset($item->nama_mitra) ? trim($item->nama_mitra) : '' ?>
                                                </option>
                                            <?php endforeach; } ?>
                                        </select>
                                    </div>
                                    <div class="col-6 col-md-2">
                                        <label class="form-label small mb-1 fw-bold">Provinsi</label>
                                        <select id="flt2_provinsi" class="form-select form-select-sm"><option value="">Semua</option></select>
                                    </div>
                                    <div class="col-6 col-md-2">
                                        <label class="form-label small mb-1 fw-bold">Kabupaten</label>
                                        <select id="flt2_kabupaten" class="form-select form-select-sm"><option value="">Semua</option></select>
                                    </div>
                                    <div class="col-6 col-md-2">
                                        <label class="form-label small mb-1 fw-bold">Kecamatan</label>
                                        <select id="flt2_kecamatan" class="form-select form-select-sm"><option value="">Semua</option></select>
                                    </div>
                                    <div class="col-6 col-md-2">
                                        <label class="form-label small mb-1 fw-bold">Kelurahan</label>
                                        <select id="flt2_kelurahan" class="form-select form-select-sm"><option value="">Semua</option></select>
                                    </div>
                                    <div class="col-6 col-md-2">
                                        <label class="form-label small mb-1 fw-bold">Tanggal Kirim</label>
                                        <select id="flt2_tanggal" class="form-select form-select-sm">
                                            <option value="">Semua</option>
                                            <option value="H-7">H-7</option><option value="H-6">H-6</option>
                                            <option value="H-5">H-5</option><option value="H-4">H-4</option>
                                            <option value="H-3">H-3</option><option value="H-2">H-2</option>
                                            <option value="H-1">H-1</option><option value="Hari H">Hari H</option>
                                            <option value="H+1">H+1</option><option value="H+2">H+2</option>
                                            <option value="H+3">H+3</option>
                                        </select>
                                    </div>
                                    <div class="col-6 col-md-2">
                                        <label class="form-label small mb-1 fw-bold">Sesi Kirim</label>
                                        <select id="flt2_sesi" class="form-select form-select-sm">
                                            <option value="">Semua</option><option value="Sesi 1">Sesi 1</option><option value="Sesi 2">Sesi 2</option>
                                        </select>
                                    </div>
                                    <div class="col-12 mt-3 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-secondary me-2 px-3 rounded-pill" id="btnResetFilter2"><i class="fas fa-sync-alt"></i> Reset</button>
                                        <button type="button" class="btn btn-sm btn-primary px-3 rounded-pill" id="btnTerapkanFilter2"><i class="fas fa-search"></i> Terapkan</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white p-3 rounded-4 shadow-sm border">
                        <div class="d-flex justify-content-end mb-2">
                            <button type="button" class="btn btn-success fw-bold rounded-pill shadow-sm" id="btnBuatSJBulk">
                                <i class="fas fa-file-signature me-1"></i> Jadikan Surat Jalan (<span id="countCheck">0</span> Product)
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover w-100 text-nowrap" id="tableAlamatKirim">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center" style="width: 40px;"><input type="checkbox" class="form-check-input" id="checkAllHewan" style="transform: scale(1.3);"></th>
                                        <th>No</th>
                                        <th>Kode Unik</th>
                                        <th>Posisi Kandang</th>
                                        <th>Bobot</th>
                                        <th>Pembeli</th>
                                        <th>No Hp</th>
                                        <th>Alamat</th>
                                        <th>Catatan</th>
                                        <th>Provinsi</th>
                                        <th>Kabupaten</th>
                                        <th>Kecamatan</th>
                                        <th>Kelurahan</th>
                                        <th>Link Gmaps</th>
                                        <th>Kode pos</th>
                                        <th>Tanggal Kirim</th>
                                        <th>Sesi Kirim</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_alamat_kirim">
                                    <?php 
                                    $tgl_map = [1=>'H-7', 2=>'H-6', 3=>'H-5', 4=>'H-4', 5=>'H-3', 6=>'H-2', 7=>'H-1', 8=>'Hari H', 9=>'H+1', 10=>'H+2', 11=>'H+3'];
                                    $no = 1; 
                                    foreach($list_pasangan as $ps): 
                                        $t_str = isset($tgl_map[$ps->tanggal_kirim]) ? $tgl_map[$ps->tanggal_kirim] : '-';
                                        $s_str = ($ps->sesi_kirim == 1) ? 'Sesi 1' : (($ps->sesi_kirim == 2) ? 'Sesi 2' : '-');
                                        
                                        $kandang = !empty($ps->nama_kandang) ? trim($ps->nama_kandang) : 'Belum Ditentukan';
                                        
                                        $val_tgl = isset($ps->tanggal_kirim) && $ps->tanggal_kirim != '' ? $ps->tanggal_kirim : 0;
                                        $val_sesi = isset($ps->sesi_kirim) && $ps->sesi_kirim != '' ? $ps->sesi_kirim : '';
                                    ?>
                                    <tr>
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input chk-hewan" style="transform: scale(1.3);" value="<?= isset($ps->id_product) ? $ps->id_product : ''; ?>" data-tgl="<?= $val_tgl; ?>" data-sesi="<?= $val_sesi; ?>">
                                        </td>
                                        <td><?= $no++; ?></td>
                                        <td><span class="badge bg-primary"><?= isset($ps->kode_unik) ? $ps->kode_unik : ''; ?></span></td>
                                        
                                        <td data-search="<?= $kandang ?>"><span class="badge bg-success"><i class="fas fa-home me-1"></i><?= $kandang; ?></span></td>
                                        
                                        <td><?= isset($ps->bobot) ? $ps->bobot . ' Kg' : '-'; ?></td>
                                        <td><span class="fw-bold"><?= isset($ps->nama_customer) ? $ps->nama_customer : '-'; ?></span></td>
                                        <td><?= isset($ps->no_penerima) ? $ps->no_penerima : '-'; ?></td>
                                        <td><div style="min-width: 250px; white-space: normal;"><?= isset($ps->alamat_lengkap) ? $ps->alamat_lengkap : ''; ?></div></td>
                                        <td><div style="min-width: 150px; white-space: normal;" class="text-danger fw-bold"><?= isset($ps->catatan) && $ps->catatan != '' ? $ps->catatan : '-'; ?></div></td>
                                        
                                        <td data-search="<?= trim($ps->nama_provinsi ?? '-') ?>"><?= isset($ps->nama_provinsi) ? trim($ps->nama_provinsi) : '-'; ?></td>
                                        <td data-search="<?= trim($ps->nama_kota ?? '-') ?>"><?= isset($ps->nama_kota) ? trim($ps->nama_kota) : '-'; ?></td>
                                        <td data-search="<?= trim($ps->nama_kecamatan ?? '-') ?>"><?= isset($ps->nama_kecamatan) ? trim($ps->nama_kecamatan) : '-'; ?></td>
                                        <td data-search="<?= trim($ps->nama_kelurahan ?? '-') ?>"><?= isset($ps->nama_kelurahan) ? trim($ps->nama_kelurahan) : '-'; ?></td>
                                        
                                        <td><?= isset($ps->gmap) ? $ps->gmap : '-'; ?></td>
                                        <td><?= isset($ps->kode_pos) ? $ps->kode_pos : '-'; ?></td>
                                        <td data-search="<?= $t_str ?>"><span class="badge bg-info text-dark"><?= $t_str; ?></span></td>
                                        <td data-search="<?= $s_str ?>"><?= $s_str; ?></td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1">
                                                <button type="button" class="btn btn-sm btn-outline-warning rounded-pill px-2 shadow-sm" onclick="editAlamatKirim(<?= $ps->id_alamatproduk; ?>, this)" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2 shadow-sm" onclick="hapusAlamatKirim(<?= $ps->id_alamatproduk; ?>, this)" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalFormBulkSJ" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="<?= base_url('sistem-pengiriman/create_bulk_sj'); ?>" method="post" class="modal-content border-success" style="border: 2px solid;">
                <div class="modal-header bg-light">
                    <h5 class="modal-title m-0 fw-bold"><i class="fas fa-magic text-success me-2"></i> Set Info Surat Jalan Baru</h5>
                    <button type="button" class="btn-close" data-toggle="modal" data-target="#modalListPasangan" data-bs-toggle="modal" data-bs-target="#modalListPasangan"></button>
                </div>
                <div class="modal-body p-4 bg-white">
                    <div id="container_hidden_products"></div>
                    <div class="mb-3">
                        <label class="form-label text-success fw-bold">Pilih Kandang Asal (Mitra Bisnis)</label>
                        <select class="form-select" name="posisi_suratjalan" required>
                            <option value="">-- Wajib Dipilih --</option>
                            <?php if(isset($mitrabisnis)){ foreach($mitrabisnis as $item_raw): $item = (object)$item_raw; ?>
                                <option value="<?= isset($item->id_mitra) ? $item->id_mitra : '' ?>"><?= isset($item->nama_mitra) ? $item->nama_mitra : '' ?></option>
                            <?php endforeach; } ?>
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">Hari Kirim</label>
                            <select class="form-select" name="srtgl_kirim" required>
                                <option value="0">Pilih</option>
                                <option value="1">H-7</option>
                                <option value="2">H-6</option>
                                <option value="3">H-5</option>
                                <option value="4">H-4</option>
                                <option value="5">H-3</option>
                                <option value="6">H-2</option>
                                <option value="7">H-1</option>
                                <option value="8">Hari H</option>
                                <option value="9">H+1</option>
                                <option value="10">H+2</option>
                                <option value="11">H+3</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Sesi</label>
                            <select class="form-select" name="srsesi_kirim" required>
                                <option value="">Pilih</option><option value="1">Sesi 1(Jam 12 Malam - Jam 12 Siang)</option><option value="2">Sesi 2(Jam 12 Siang - Jam 12 Malam)</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Catatan Surat Jalan</label>
                        <textarea class="form-control" name="keterangansj" rows="2" placeholder="Tulis instruksi khusus jika ada..."></textarea>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between bg-light">
                    <button type="button" class="btn btn-light border rounded-pill px-4 modal-trigger" data-toggle="modal" data-target="#modalListPasangan" data-bs-toggle="modal" data-bs-target="#modalListPasangan"><i class="fas fa-arrow-left me-1"></i> Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold"><i class="fas fa-paper-plane me-1"></i> Eksekusi & Buat SJ</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalListSJ" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title m-0 fw-bold">
                        <i class="fas fa-file-signature text-success me-2"></i> 
                        <span id="titleModalSJ">Data Surat Jalan</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-mobile d-md-none modal-close-btn" data-dismiss="modal" data-bs-dismiss="modal"></button>
                    <div class="header-actions">
                        <button class="btn btn-light border rounded-pill fw-bold" onclick="$('#modalListSJ').modal('hide'); $('#modalPilihMitra').modal('show');"><i class="fas fa-exchange-alt me-1"></i> Ganti Kandang Asal</button>
                        <button class="btn btn-success fw-bold text-white rounded-pill shadow-sm modal-trigger" data-toggle="modal" data-target="#modalFormSJ" data-bs-toggle="modal" data-bs-target="#modalFormSJ"><i class="fas fa-plus me-1"></i> Buat SJ</button>
                        <button class="btn btn-primary fw-bold text-white rounded-pill shadow-sm modal-trigger" data-toggle="modal" data-target="#modalFormLinkProduk" data-bs-toggle="modal" data-bs-target="#modalFormLinkProduk"><i class="fas fa-box-open me-1"></i> Tambah Product</button>
                        <button type="button" class="btn-close d-none d-md-block ms-3 modal-close-btn" data-dismiss="modal" data-bs-dismiss="modal"></button>
                    </div>
                </div>
                <div class="modal-body bg-light p-4">
                    <div class="bg-white p-3 rounded-4 shadow-sm border">
                        <div class="table-responsive">
                            <table class="table table-hover w-full" id="tableSJ">
                                <thead>
                                    <tr>
                                        <th>ID Mitra</th>
                                        <th>Kode SJ</th>
                                        <th>Jadwal Kirim</th>
                                        <th>Keterangan</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(isset($surat_jalan)){ foreach($surat_jalan as $sj_raw): $sj = (object)$sj_raw; ?>
                                    <tr>
                                        <td class="d-none"><?= isset($sj->posisi_suratjalan) ? $sj->posisi_suratjalan : '' ?></td>
                                        <td class="fw-bold text-dark"><?= isset($sj->kode_suratjalan) ? $sj->kode_suratjalan : '' ?></td>
                                        <?php 
                                            $val_tgl = isset($sj->srtgl_kirim) ? $sj->srtgl_kirim : 0;
                                            
                                            if ($val_tgl == 8) {
                                                $format_hari = "Hari H";
                                            } elseif ($val_tgl > 8) {
                                                $format_hari = "H+" . ($val_tgl - 8);
                                            } elseif ($val_tgl > 0) {
                                                $format_hari = "H-" . (8 - $val_tgl);
                                            } else {
                                                $format_hari = "Belum Diatur";
                                            }
                                        ?>
                                        <td><?= $format_hari ?> | Sesi <?= isset($sj->srsesi_kirim) ? $sj->srsesi_kirim : '-' ?></td>
                                        <td class="small text-muted" style="min-width: 150px; white-space: normal;"><?= isset($sj->keterangansj) ? $sj->keterangansj : '-' ?></td>
                                        <td class="text-center">
                                            <?php 
                                                $status = isset($sj->statussj) ? $sj->statussj : 0;
                                                if($status == 0) {
                                                    echo '<span class="badge bg-danger px-3 py-2 rounded-pill"><i class="fas fa-clock me-1"></i> Belum Dikirim</span>';
                                                } elseif($status == 1) {
                                                    echo '<span class="badge bg-warning px-3 py-2 rounded-pill"><i class="fas fa-truck-fast me-1"></i> Persiapan Dikirim</span>';
                                                } elseif($status == 2) {
                                                    echo '<span class="badge bg-primary px-3 py-2 rounded-pill"><i class="fas fa-check-circle me-1"></i> Sudah Dikirim</span>';
                                                } elseif($status == 3) {
                                                    echo '<span class="badge bg-success px-3 py-2 rounded-pill"><i class="fas fa-check-circle me-1"></i> Terkirim</span>';
                                                } else {
                                                    echo '<span class="badge bg-secondary px-3 py-2 rounded-pill">Draft</span>';
                                                }
                                            ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1">
                                                <button type="button" class="btn btn-sm btn-outline-warning rounded-pill px-2" title="Edit SJ & Tukar Sapi" onclick="editSJ('<?= $sj->kode_suratjalan ?>', '<?= $sj->posisi_suratjalan ?>')">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2" title="Hapus SJ" onclick="hapusSJ('<?= $sj->kode_suratjalan ?>', this)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                <a href="<?= base_url('sistem-pengiriman/detail_sj/'. (isset($sj->kode_suratjalan) ? $sj->kode_suratjalan : '')) ?>" class="btn btn-sm btn-outline-primary rounded-pill fw-bold px-3">
                                                    <i class="fas fa-file-invoice me-1"></i> Detail
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="modalFormLinkProduk" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="<?= base_url('sistem-pengiriman/createdetsuratjalan'); ?>" method="post" class="modal-content border-primary" style="border: 2px solid;">
                <div class="modal-header d-flex flex-row justify-content-between align-items-center bg-light">
                    <h5 class="modal-title m-0 fw-bold"><i class="fas fa-box-open text-primary me-2"></i> Form Isi Muatan SJ</h5>
                    <button type="button" class="btn-close modal-close-btn" data-dismiss="modal" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-light">
                    <div class="bg-white p-3 rounded-4 shadow-sm border">
                        <div class="mb-4">
                            <label class="form-label">Pilih Surat Jalan</label>
                            <select class="form-select select2-ajax-sj" name="kode_suratjalan" id="link_sj_select" required style="width: 100%;">
                                <option value="">Ketik Kode Surat Jalan...</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label text-success">Pilih Produk (Bisa lebih dari 1)</label>
                            <select class="form-select select2-multiple" name="id_product[]" id="link_produk_select" multiple required style="width: 100%;">
                                <?php if(isset($produk_siap_kirim)){ foreach($produk_siap_kirim as $prd_raw): $prd = (object)$prd_raw; ?>
                                    <option value="<?= isset($prd->id_product) ? $prd->id_product : '' ?>">
                                        <?= isset($prd->kode_unik) ? $prd->kode_unik : '' ?> - <?= isset($prd->jenis_produk) ? $prd->jenis_produk : '' ?> (Milik: <?= isset($prd->nama_customer) ? $prd->nama_customer : 'Customer' ?>)
                                    </option>
                                <?php endforeach; } ?>
                            </select>
                            <small class="text-muted mt-2 d-block"><i class="fas fa-info-circle"></i> Menampilkan semua produk yang sudah siap untuk dikirim.</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between bg-light border-top-0">
                    <button type="button" class="btn btn-light border rounded-pill px-4 modal-trigger" data-toggle="modal" data-target="#modalListSJ" data-bs-toggle="modal" data-bs-target="#modalListSJ"><i class="fas fa-arrow-left me-1"></i> Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold"><i class="fas fa-save me-1"></i> Simpan Muatan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalListPengiriman" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title m-0 fw-bold"><i class="fas fa-truck-fast text-danger me-2"></i> Data Pengiriman</h5>
                    <button type="button" class="btn-close btn-close-mobile d-md-none modal-close-btn" data-dismiss="modal" data-bs-dismiss="modal"></button>
                    <div class="header-actions">
                        <button class="btn btn-danger fw-bold text-white rounded-pill shadow-sm modal-trigger" data-toggle="modal" data-target="#modalFormPengiriman" data-bs-toggle="modal" data-bs-target="#modalFormPengiriman">
                            <i class="fas fa-paper-plane me-1"></i> Berangkatkan
                        </button>
                        <button type="button" class="btn-close d-none d-md-block ms-3 modal-close-btn" data-dismiss="modal" data-bs-dismiss="modal"></button>
                    </div>
                </div>
                <div class="modal-body bg-light p-4">
                    <div class="bg-white p-3 rounded-4 shadow-sm border">
                        <div class="table-responsive">
                            <table class="table table-hover w-100" id="tablePengiriman">
                                <thead>
                                    <tr>
                                        <th>Kode SJ</th>
                                        <th>Driver</th>
                                        <th>Jadwal</th>
                                        <th>Kode Product</th>
                                        <th>Nama Pembeli</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody_pengiriman">
                                    <?php if(isset($list_pengiriman)){ foreach($list_pengiriman as $pg): 
                                        $tgl = isset($pg->srtgl_kirim) ? (8 - $pg->srtgl_kirim) : '';
                                        
                                        if ($pg->statussj == 1) { $badge_status = "<span class='badge bg-primary text-light px-3 py-2 rounded-pill'> <i class='fas fa-box me-1'></i> Persiapan </span>"; } 
                                        else if ($pg->statussj == 2) { $badge_status = "<span class='badge bg-info text-light px-3 py-2 rounded-pill'> <i class='fas fa-truck me-1'></i> Proses kirim </span>"; } 
                                        else if ($pg->statussj == 3) { $badge_status = "<span class='badge bg-success text-light px-3 py-2 rounded-pill'> <i class='fas fa-check-double me-1'></i> Terkirim </span>"; } 
                                        else { $badge_status = "<span class='badge bg-warning text-dark px-3 py-2 rounded-pill'> <i class='fas fa-file-alt me-1'></i> Selesai </span>"; }
                                    ?>
                                    <tr>
                                        <td><span class="fw-bold text-danger"><?= $pg->kode_suratjalan; ?></span></td>
                                        <td><span class="fw-bold text-dark"><?= $pg->nama_driver; ?></span><br><span class="badge border border-dark text-dark mt-1"><?= $pg->plat_nomor; ?></span></td>
                                        <td><span class="small">H-<?= $tgl; ?> | Sesi <?= $pg->srsesi_kirim; ?></span></td>
                                        <td><div style="white-space: normal;"><?= $pg->list_hewan; ?></div></td>
                                        <td><div style="white-space: normal;"><?= $pg->list_customer; ?></div></td>
                                        <td class="text-center"><?= $badge_status; ?></td>
                                        <td class="text-center">
                                            <a href="<?= base_url('sistem-pengiriman/detail/'.$pg->kode_suratjalan); ?>" class="btn btn-sm btn-outline-danger rounded-pill fw-bold px-3">
                                                <i class="fas fa-satellite-dish me-1"></i> Pantau
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalFormAlamat" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <form action="<?= base_url('sistem-pengiriman/createalamat'); ?>" method="post" class="modal-content">
                <div class="modal-header d-flex flex-row justify-content-between align-items-center bg-light">
                    <h5 class="modal-title m-0 fw-bold"><i class="fas fa-map-marker-alt text-warning me-2"></i> Form Input Alamat Customer</h5>
                    <button type="button" class="btn-close modal-close-btn" data-dismiss="modal" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body bg-light p-3 p-md-4">
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="bg-white p-3 p-md-4 rounded-4 shadow-sm h-100">
                                <div class="section-title">Informasi Wilayah</div>
                                <div class="mb-3">
                                    <label class="form-label">Pilih Customer Pemesan</label>
                                    <select class="form-select select2-ajax-customer" id="fasttrack_customer" name="id_customer" required style="width: 100%;">
                                        <option value="">Cari nama customer...</option>
                                    </select>
                                </div>
                                
                                <div class="mb-4 p-3 bg-light rounded-3 border border-warning">
                                    <label class="form-label text-success fw-bold"><i class="fas fa-bolt text-warning me-1"></i> Fast Track: Pilih Product (Opsional)</label>
                                    <select class="form-select select2-multiple" id="fasttrack_produk" name="id_product[]" multiple style="width: 100%;"></select>
                                    <small class="text-muted d-block mt-1">Pilih product jika ingin alamat ini langsung ditautkan. (Kosongkan jika hanya ingin simpan alamat baru).</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Alamat Lengkap</label>
                                    <textarea class="form-control" name="alamat_lengkap" rows="3" placeholder="Jalan, RT/RW, Patokan..." required></textarea>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label">Provinsi</label>
                                        <select name="provinsi" id="provinsi" class="form-select" required><option value="">Pilih</option>
                                            <?php if(isset($provinsi)){ foreach($provinsi as $prov_raw): $prov = (object)$prov_raw; ?>
                                                <option value="<?= isset($prov->id) ? $prov->id : '' ?>"><?= isset($prov->nama) ? $prov->nama : '' ?></option>
                                            <?php endforeach; } ?>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Kabupaten</label>
                                        <select name="kabupaten" id="kabupaten" class="form-select" required><option value="">Pilih</option></select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Kecamatan</label>
                                        <select name="kecamatan" id="kecamatan" class="form-select" required><option value="">Pilih</option></select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Kelurahan</label>
                                        <select name="kelurahan" id="kelurahan" class="form-select" required><option value="">Pilih</option></select>
                                    </div>
                                </div>
                                <div class="row g-2">
                                    <div class="col-6"><label class="form-label">Kode Pos</label><input type="text" name="kode_pos" class="form-control"></div>
                                    <div class="col-6"><label class="form-label">Link Maps</label><input type="url" name="gmap" class="form-control"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="bg-white p-3 p-md-4 rounded-4 shadow-sm h-100">
                                <div class="section-title">Kontak Penerima & Jadwal</div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6"><label class="form-label">Penerima Utama</label><input type="text" name="nama_penerima" class="form-control" required></div>
                                    <div class="col-6"><label class="form-label">No HP Utama</label><input type="text" name="no_penerima" class="form-control" required></div>
                                    <div class="col-6"><label class="form-label">Cadangan 1</label><input type="text" name="nama_penerima2" class="form-control"></div>
                                    <div class="col-6"><label class="form-label">No HP Cadangan 1</label><input type="text" name="no_penerima2" class="form-control"></div>
                                    <div class="col-6"><label class="form-label">Cadangan 2</label><input type="text" name="nama_penerima3" class="form-control"></div>
                                    <div class="col-6"><label class="form-label">No HP Cadangan 2</label><input type="text" name="no_penerima3" class="form-control"></div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label">Hari Kirim</label>
                                        <select class="form-select" name="tanggal_kirim" required>
                                            <option value="0">Pilih</option>
                                            <option value="1">H-7</option>
                                            <option value="2">H-6</option>
                                            <option value="3">H-5</option>
                                            <option value="4">H-4</option>
                                            <option value="5">H-3</option>
                                            <option value="6">H-2</option>
                                            <option value="7">H-1</option>
                                            <option value="8">Hari H</option>
                                            <option value="9">H+1</option>
                                            <option value="10">H+2</option>
                                            <option value="11">H+3</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Sesi Kirim</label>
                                        <select class="form-select" name="sesi_kirim" required>
                                            <option value="">Pilih</option><option value="1">Pagi-Siang</option><option value="2">Siang-Malam</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6"><label class="form-label">Kondisi Jalan</label><select class="form-select" name="keadaan"><option value="">Pilih</option><option value="Masuk Truk">Bisa Masuk Truk</option><option value="Hanya Pickup">Hanya Pickup</option></select></div>
                                    <div class="col-6"><label class="form-label">Sertifikat</label><input type="text" name="sertifikat" class="form-control"></div>
                                    <div class="col-12"><label class="form-label">Catatan</label><textarea class="form-control" name="catatan" rows="1"></textarea></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between bg-light border-top-0">
                    <button type="button" class="btn btn-light border rounded-pill px-4 modal-trigger" data-toggle="modal" data-target="#modalListAlamat" data-bs-toggle="modal" data-bs-target="#modalListAlamat"><i class="fas fa-arrow-left me-1"></i> Batal</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-4 text-dark fw-bold"><i class="fas fa-save me-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalFormPasangan" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="<?= base_url('sistem-pengiriman/createalamatkirim'); ?>" method="post" class="modal-content">
                <div class="modal-header d-flex flex-row justify-content-between align-items-center bg-light">
                    <h5 class="modal-title m-0 fw-bold"><i class="fas fa-box-open text-primary me-2"></i> Form Alamat Kirim Product</h5>
                    <button type="button" class="btn-close modal-close-btn" data-dismiss="modal" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label">1. Pilih Customer</label>
                        <select class="form-select select2-ajax-customer" id="customer_kirim" name="id_customer" required style="width: 100%;">
                            <option value="">Cari nama customer...</option>
                        </select>
                    </div>
                    <div class="mb-4 bg-light p-3 rounded-3 border">
                        <label class="form-label text-primary">2. Pilih Alamat Tujuan</label>
                        <select id="alamat_kirim" name="id_alamat" class="form-select" required><option value="">Pilih alamat yang sudah diinput...</option></select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label text-success">3. Pilih Product (Bisa lebih dari 1)</label>
                        <select id="produk_kirim" name="id_product[]" class="form-select select2-multiple" multiple required style="width: 100%;"></select>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between bg-light border-top-0">
                    <button type="button" class="btn btn-light border rounded-pill px-4 modal-trigger" data-toggle="modal" data-target="#modalListPasangan" data-bs-toggle="modal" data-bs-target="#modalListPasangan"><i class="fas fa-arrow-left me-1"></i> Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold"><i class="fas fa-link me-1"></i> Set Alamat</button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="modal fade" id="modalEditPasangan" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="<?= base_url('sistem-pengiriman/update_alamatkirim_aksi'); ?>" method="post" class="modal-content border-warning" style="border: 2px solid;">
                <div class="modal-header d-flex flex-row justify-content-between align-items-center bg-light">
                    <h5 class="modal-title m-0 fw-bold text-dark"><i class="fas fa-edit text-warning me-2"></i> Edit Alamat Kirim Product</h5>
                    <button type="button" class="btn-close modal-close-btn" data-dismiss="modal" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="id_alamatproduk" id="edit_id_alamatproduk">
                    <div class="mb-4">
                        <label class="form-label">Ubah Customer</label>
                        <select class="form-select" id="edit_customer_kirim" name="id_customer" required style="width: 100%;"></select>
                    </div>
                    <div class="mb-4 bg-light p-3 rounded-3 border">
                        <label class="form-label text-primary">Ubah Alamat Tujuan</label>
                        <select id="edit_alamat_kirim" name="id_alamat" class="form-select" required>
                            <option value="">Pilih alamat...</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label text-success">Tukar Product</label>
                        <select id="edit_produk_kirim" name="id_product" class="form-select" required style="width: 100%;">
                            <option value="">Pilih Product...</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between bg-light border-top-0">
                    <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold text-dark"><i class="fas fa-save me-1"></i> Simpan Perubahan</button>
                    <button type="button" class="btn btn-danger border rounded-pill px-4" onclick="$('#modalEditPasangan').modal('hide'); $('#modalListPasangan').modal('show');"><i class="fas fa-arrow-left me-1"></i> Batal</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalFormSJ" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="<?= base_url('sistem-pengiriman/createsuratjalan'); ?>" method="post" class="modal-content">
                <div class="modal-header d-flex flex-row justify-content-between align-items-center bg-light">
                    <h5 class="modal-title m-0 fw-bold"><i class="fas fa-file-signature text-success me-2"></i> Form Buat Surat Jalan Baru</h5>
                    <button type="button" class="btn-close modal-close-btn" data-dismiss="modal" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-light">
                    <div class="bg-white p-3 rounded-4 shadow-sm border">
                        <div class="mb-3">
                            <label class="form-label">Posisi Kandang Asal (Mitra Bisnis)</label>
                            <select class="form-select bg-light" name="posisi_suratjalan" id="formSelectMitra" required style="pointer-events: none;">
                                <option value="">Pilih Kandang Asal</option>
                                <?php if(isset($mitrabisnis)){ foreach($mitrabisnis as $item_raw): $item = (object)$item_raw; ?>
                                    <option value="<?= isset($item->id_mitra) ? $item->id_mitra : '' ?>"><?= isset($item->nama_mitra) ? $item->nama_mitra : '' ?></option>
                                <?php endforeach; } ?>
                            </select>
                            <small class="text-success"><i class="fas fa-check-circle"></i> Otomatis dipilih.</small>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label">Hari Kirim</label>
                                <select class="form-select" name="srtgl_kirim" required>
                                    <option value="0">Pilih</option>
                                    <option value="1">H-7</option>
                                    <option value="2">H-6</option>
                                    <option value="3">H-5</option>
                                    <option value="4">H-4</option>
                                    <option value="5">H-3</option>
                                    <option value="6">H-2</option>
                                    <option value="7">H-1</option>
                                    <option value="8">Hari H</option>
                                    <option value="9">H+1</option>
                                    <option value="10">H+2</option>
                                    <option value="11">H+3</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Sesi</label>
                                <select class="form-select" name="srsesi_kirim" required>
                                    <option value="">Pilih</option><option value="1">Sesi 1(12 Malam - 12 Siang)</option><option value="2">Sesi 2(12 Siang - 12 Malam)</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="form-label">Catatan Surat Jalan</label>
                            <textarea class="form-control" name="keterangansj" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between bg-light border-top-0">
                    <button type="button" class="btn btn-light border rounded-pill px-4 modal-trigger" data-toggle="modal" data-target="#modalListSJ" data-bs-toggle="modal" data-bs-target="#modalListSJ"><i class="fas fa-arrow-left me-1"></i> Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold"><i class="fas fa-check-circle me-1"></i> Buat Surat Jalan</button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="modal fade" id="modalEditSJ" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="<?= base_url('sistem-pengiriman/update_suratjalan'); ?>" method="post" class="modal-content">
                <input type="hidden" name="kode_suratjalan" id="edit_kode_suratjalan">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title m-0 fw-bold text-dark"><i class="fas fa-edit me-2"></i> Tukar Product SJ</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-light">
                    <div class="bg-white p-3 rounded-4 shadow-sm border mb-3">
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label">Hari Kirim</label>
                                <select class="form-select" name="srtgl_kirim" id="edit_srtgl_kirim" required>
                                    <option value="1">H-7</option><option value="2">H-6</option><option value="3">H-5</option>
                                    <option value="4">H-4</option><option value="5">H-3</option><option value="6">H-2</option>
                                    <option value="7">H-1</option><option value="8">Hari H</option><option value="9">H+1</option>
                                    <option value="10">H+2</option><option value="11">H+3</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Sesi</label>
                                <select class="form-select" name="srsesi_kirim" id="edit_srsesi_kirim" required>
                                    <option value="1">Sesi 1 (Pagi)</option><option value="2">Sesi 2 (Siang)</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="form-label">Catatan Surat Jalan</label>
                            <textarea class="form-control" name="keterangansj" id="edit_keterangansj" rows="2"></textarea>
                        </div>
                    </div>

                    <div class="bg-white p-3 rounded-4 shadow-sm border border-warning">
                        <label class="form-label text-primary fw-bold"><i class="fas fa-box-open me-1"></i> Update Product</label>
                        <select class="form-select" name="id_product[]" id="edit_produk_sapi" multiple style="width: 100%;"></select>
                        <small class="text-muted d-block mt-2">Hapus/Silang (x) pada sapi jika ingin mengeluarkannya dari SJ ini. Tambah sapi baru jika ingin menukar.</small>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between bg-light">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-dismiss="modal" data-bs-dismiss="modal" onclick="$('#modalEditSJ').modal('hide'); $('#modalListSJ').modal('show');">Batal</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold text-dark"><i class="fas fa-save me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalFormPengiriman" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="<?= base_url('sistem-pengiriman/createpengiriman'); ?>" method="post" class="modal-content">
                <div class="modal-header d-flex flex-row justify-content-between align-items-center" style="background: linear-gradient(135deg, #e11d48, #9f1239);">
                    <h5 class="modal-title m-0 fw-bold text-white"><i class="fas fa-truck-fast me-2"></i> Form Berangkatkan Armada</h5>
                    <button type="button" class="btn-close btn-close-white modal-close-btn" data-dismiss="modal" data-bs-dismiss="modal" onclick="stopScanner()"></button>
                </div>
                <div class="modal-body p-4 bg-light">
                    <div class="bg-white p-3 rounded-4 shadow-sm border">
                        <div id="qr-reader-container" style="display: none; margin-bottom: 15px;">
                            <div class="alert alert-info text-center mb-2 fw-bold p-2" id="scan-instruction" style="font-size:14px;">Mulai Scan...</div>
                            <div id="qr-reader" style="width: 100%; border-radius: 10px; overflow: hidden; border: 2px solid #e11d48;"></div>
                            <button type="button" class="btn btn-sm btn-secondary w-100 mt-2 rounded-pill" onclick="stopScanner()">Batal Scan Kamera</button>
                        </div>
                        <div class="mb-3">
                            <label class="form-label d-flex justify-content-between align-items-center w-100">
                                <span>Pilih Surat Jalan</span>
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill fw-bold" onclick="startScanner('suratjalan')">
                                    <i class="fas fa-qrcode me-1"></i> Scan SJ
                                </button>
                            </label>
                            <select class="form-select select2-ajax-sj" name="kode_suratjalan" id="suratjalan_select" required style="width: 100%;">
                                <option value="">Ketik Kode / Scan QR...</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label d-flex justify-content-between align-items-center w-100">
                                <span>Tugaskan Driver</span>
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill fw-bold" onclick="startScanner('driver')">
                                    <i class="fas fa-qrcode me-1"></i> Scan Driver
                                </button>
                            </label>
                            <select class="form-select select2-modal" name="id_driver" id="driver_select" required style="width: 100%;">
                                <option value="">Ketik Nama Driver / Scan QR...</option>
                                <?php if(isset($drivers)){ foreach($drivers as $drv_raw): $drv = (object)$drv_raw; ?>
                                    <option value="<?= isset($drv->id_driver) ? $drv->id_driver : '' ?>" data-kode="<?= isset($drv->kode_driver) ? $drv->kode_driver : '' ?>">
                                        <?= isset($drv->kode_driver) ? $drv->kode_driver : '' ?> - <?= isset($drv->nama_driver) ? $drv->nama_driver : '' ?> [<?= isset($drv->plat_nomor) ? $drv->plat_nomor : '' ?>]
                                    </option>
                                <?php endforeach; } ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between bg-light border-top-0">
                    <button type="button" class="btn btn-light border rounded-pill px-4 modal-trigger" data-toggle="modal" data-target="#modalListPengiriman" data-bs-toggle="modal" data-bs-target="#modalListPengiriman" onclick="stopScanner()"><i class="fas fa-arrow-left me-1"></i> Batal</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold"><i class="fas fa-paper-plane me-1"></i> Berangkatkan</button>
                </div>
            </form>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.all.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>

    <?php if ($this->session->flashdata('success')): ?>
    <script> $(document).ready(function() { toastr.success("<?= $this->session->flashdata('success'); ?>"); }); </script>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
    <script> $(document).ready(function() { toastr.error("<?= $this->session->flashdata('error'); ?>"); }); </script>
    <?php endif; ?>

    <script>
        var tableUmum = null, tableSJ = null, tableAlamatKirim = null, tablePengiriman = null;
        var html5QrcodeScanner = null;
        var currentScanMode = '';

        function showLoading() { $('#loading-overlay').css('display', 'flex'); }
        function hideLoading() { $('#loading-overlay').css('display', 'none'); }

        // Hamburger Menu
        const btn = document.getElementById('burgerBtn'), navEl = document.getElementById('navbarNav'), sqIcon = document.getElementById('burgerSvg');
        if(btn) {
            btn.addEventListener('click', () => {
                if (!navEl.classList.contains('show')) {
                    navEl.style.display = 'block'; sqIcon.classList.add('open'); navEl.classList.add('show');
                } else {
                    sqIcon.classList.remove('open'); navEl.classList.remove('show');
                    setTimeout(() => { navEl.style.display = 'none'; }, 180);
                }
            });
        }

        $(document).ready(function() {
            // Inisialisasi Select2 Standar
            $('.select2-modal, .select2-multiple').select2({ theme: 'bootstrap-5', width: '100%' });

            // Fix lebar DataTables saat Modal Bootstrap dibuka
            $('.modal').on('shown.bs.modal', function () {
                if(tableUmum) tableUmum.columns.adjust();
                if(tableSJ) tableSJ.columns.adjust();
                if(tableAlamatKirim) tableAlamatKirim.columns.adjust(); 
                if(tablePengiriman) tablePengiriman.columns.adjust();
            });

            // LAZY LOADING TABEL
            $('#modalListAlamat').on('shown.bs.modal', function () {
                if (!$.fn.DataTable.isDataTable('#tableAlamatCustomer')) {
                    tableUmum = $('#tableAlamatCustomer').DataTable({
                        "pageLength": 10,
                        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
                        "scrollX": true,
                        "autoWidth": false,
                    });
                }
            });
        
            $('#modalListPasangan').on('shown.bs.modal', function () {
                if (!$.fn.DataTable.isDataTable('#tableAlamatKirim')) {
                    tableAlamatKirim = $('#tableAlamatKirim').DataTable({
                        "pageLength": 10,
                        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
                        "scrollX": true,
                        "autoWidth": false,
                    });
                }
            });

            $('#modalListPengiriman').on('shown.bs.modal', function () {
                if (!$.fn.DataTable.isDataTable('#tablePengiriman')) {
                    tablePengiriman = $('#tablePengiriman').DataTable({
                        "pageLength": 10,
                        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
                        "scrollX": true,
                        "autoWidth": false,
                        "language": {
                            "search": "Cari Pengiriman:",
                            "zeroRecords": "Belum ada armada yang diberangkatkan",
                            "info": "Menampilkan _START_–_END_ dari _TOTAL_ data"
                        }
                    });
                }
            });
            
            // SELECT2 MODAL FIX
            $('#modalFormPengiriman').on('shown.bs.modal', function () {
                $('#driver_select').select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    dropdownParent: $('#modalFormPengiriman')
                });
            });

            $('#modalFormAlamat, #modalFormPasangan').on('shown.bs.modal', function () {
                $(this).find('.select2-ajax-customer').select2({
                    theme: 'bootstrap-5', placeholder: "Ketik min. 2 huruf...", minimumInputLength: 2,
                    dropdownParent: $(this),
                    ajax: { url: "<?= base_url('sistem-pengiriman/ajax_select2_customer') ?>", dataType: 'json', delay: 300, data: function (params) { return { q: params.term }; }, processResults: function (data) { return { results: data }; }, cache: true }
                });
            });

            $('.modal').on('shown.bs.modal', function () {
                $(this).find('.select2-ajax-sj').select2({
                    theme: 'bootstrap-5', dropdownParent: $(this), placeholder: "Ketik kode SQ", minimumInputLength: 2,
                    ajax: { 
                        url: "<?= base_url('sistem-pengiriman/ajax_select2_suratjalan') ?>", dataType: 'json', delay: 300, 
                        data: function (params) { 
                            let keyword = params.term || "";
                            if (/^sq[^\-]/i.test(keyword)) { keyword = keyword.substring(0, 2) + '-' + keyword.substring(2); }
                            return { q: keyword }; 
                        }, 
                        processResults: function (data) { return { results: data }; }, cache: true 
                    }
                });
            });

            // ==========================================
            // LOGIKA CHAINING ALAMAT FORM (AJAX KE DB)
            // ==========================================
            $('#provinsi, #kabupaten, #kecamatan, #kelurahan').select2({ theme: 'bootstrap-5', dropdownParent: $('#modalFormAlamat'), width: '100%' });

            $('#provinsi').change(function() {
                var id = $(this).val();
                if(id) {
                    $.post("<?= base_url('sistem-pengiriman/get_kabupaten') ?>", { id: id }, function(data) { 
                        $('#kabupaten').html(data).trigger('change'); 
                        $('#kecamatan').html('<option value="">Pilih Kecamatan</option>').trigger('change'); 
                        $('#kelurahan').html('<option value="">Pilih Kelurahan</option>').trigger('change'); 
                    });
                }
            });
            $('#kabupaten').change(function() {
                var id = $(this).val();
                if(id) { $.post("<?= base_url('sistem-pengiriman/get_kecamatan') ?>", { id: id }, function(data) { $('#kecamatan').html(data).trigger('change'); $('#kelurahan').html('<option value="">Pilih Kelurahan</option>').trigger('change'); }); }
            });
            $('#kecamatan').change(function() {
                var id = $(this).val();
                if(id) { $.post("<?= base_url('sistem-pengiriman/get_kelurahan') ?>", { id: id }, function(data) { $('#kelurahan').html(data).trigger('change'); }); }
            });

            $('#customer_kirim').change(function(){
                var id_customer = $(this).val();
                if(id_customer){
                    $.post('<?= base_url("form/getAlamat") ?>', {id_customer: id_customer}, function(data){ $('#alamat_kirim').html(data).trigger('change'); });
                    $.post('<?= base_url("form/getProduk") ?>', {id_customer: id_customer}, function(data){ $('#produk_kirim').html(data).trigger('change'); });
                }
            });
            
            $('#fasttrack_customer').change(function() {
                var id_customer = $(this).val();
                if(id_customer) { $.post('<?= base_url("form/getProduk") ?>', {id_customer: id_customer}, function(data){ $('#fasttrack_produk').html(data).trigger('change'); });
                } else { $('#fasttrack_produk').html('').trigger('change'); }
            });

            // ==========================================
            // LOGIKA FILTER WATERFALL (BERJENJANG) FULL JS UNTUK ALAMAT KIRIM
            // ==========================================
            const rawDataPasangan = <?= json_encode($list_pasangan); ?>;

            function populateDropdown(selector, dataArray, keyText) {
                let el = $(selector);
                let currentVal = el.val();
                el.empty();
                el.append('<option value="">Semua</option>');
                
                // Ambil nilai unik dan buang yang kosong/strip
                let uniqueList = [...new Set(dataArray.map(item => item[keyText] ? item[keyText].trim() : ''))].filter(x => x !== '' && x !== '-');
                uniqueList.sort();

                uniqueList.forEach(text => {
                    el.append('<option value="'+text+'">'+text+'</option>');
                });
                
                // Set ulang nilai jika masih ada di list
                if(uniqueList.includes(currentVal)) { el.val(currentVal); }
            }

            function updateFilterDropdowns() {
                let selMitra = $('#flt2_mitra').val();
                let selProv = $('#flt2_provinsi').val();
                let selKab = $('#flt2_kabupaten').val();
                let selKec = $('#flt2_kecamatan').val();

                // Pass 1: Filter Provinsi dari Mitra
                let fMitra = rawDataPasangan;
                if(selMitra) fMitra = fMitra.filter(d => (d.nama_kandang || 'Belum Ditentukan').trim() == selMitra);
                populateDropdown('#flt2_provinsi', fMitra, 'nama_provinsi');
                
                // Pass 2: Filter Kabupaten dari Provinsi
                let fProv = fMitra;
                if($('#flt2_provinsi').val()) fProv = fProv.filter(d => (d.nama_provinsi || '').trim() == $('#flt2_provinsi').val());
                populateDropdown('#flt2_kabupaten', fProv, 'nama_kota');
                
                // Pass 3: Filter Kecamatan dari Kabupaten
                let fKab = fProv;
                if($('#flt2_kabupaten').val()) fKab = fKab.filter(d => (d.nama_kota || '').trim() == $('#flt2_kabupaten').val());
                populateDropdown('#flt2_kecamatan', fKab, 'nama_kecamatan');

                // Pass 4: Filter Kelurahan dari Kecamatan
                let fKec = fKab;
                if($('#flt2_kecamatan').val()) fKec = fKec.filter(d => (d.nama_kecamatan || '').trim() == $('#flt2_kecamatan').val());
                populateDropdown('#flt2_kelurahan', fKec, 'nama_kelurahan');
            }

            // Triggers update otomatis saat dropdown berubah
            $('#flt2_mitra').change(function() { 
                $('#flt2_provinsi, #flt2_kabupaten, #flt2_kecamatan, #flt2_kelurahan').val('');
                updateFilterDropdowns(); 
            });
            $('#flt2_provinsi').change(function() { 
                $('#flt2_kabupaten, #flt2_kecamatan, #flt2_kelurahan').val('');
                updateFilterDropdowns(); 
            });
            $('#flt2_kabupaten').change(function() { 
                $('#flt2_kecamatan, #flt2_kelurahan').val('');
                updateFilterDropdowns(); 
            });
            $('#flt2_kecamatan').change(function() { 
                $('#flt2_kelurahan').val('');
                updateFilterDropdowns(); 
            });

            // Jalankan sekali saat load agar tersusun
            updateFilterDropdowns();

            // ==========================================
            // TERAPKAN FILTER KE DATATABLES
            // ==========================================
            $('#btnTerapkanFilter2').click(function() {
                if(tableAlamatKirim) { 
                    let mitra     = $('#flt2_mitra').val() || '';
                    let provinsi  = $('#flt2_provinsi').val() || '';
                    let kab       = $('#flt2_kabupaten').val() || '';
                    let kec       = $('#flt2_kecamatan').val() || '';
                    let kel       = $('#flt2_kelurahan').val() || '';
                    let tanggal   = $('#flt2_tanggal').val() || '';
                    let sesi      = $('#flt2_sesi').val() || '';
                    
                    // Gunakan exact match (regex) pada DataTables
                    const exactMatch = (val) => val && val !== "Semua" ? '^' + $.fn.dataTable.util.escapeRegex(val) + '$' : '';

                    tableAlamatKirim
                        .column(3).search(exactMatch(mitra), true, false)
                        .column(9).search(exactMatch(provinsi), true, false)
                        .column(10).search(exactMatch(kab), true, false)
                        .column(11).search(exactMatch(kec), true, false)
                        .column(12).search(exactMatch(kel), true, false)
                        .column(15).search(exactMatch(tanggal), true, false)
                        .column(16).search(exactMatch(sesi), true, false)
                        .draw();
                    
                    toastr.success('Filter diterapkan!'); 
                }
            });

            $('#btnResetFilter2').click(function() {
                $('#flt2_mitra, #flt2_provinsi, #flt2_kabupaten, #flt2_kecamatan, #flt2_kelurahan, #flt2_tanggal, #flt2_sesi').val('');
                updateFilterDropdowns(); 
                
                if(tableAlamatKirim) { 
                    tableAlamatKirim.search('').columns().search('').draw();
                    toastr.info('Filter direset!'); 
                }
            });

            // BULK CHECKBOX SURAT JALAN
            $(document).on('change', '#checkAllHewan', function() {
                var isChecked = $(this).prop('checked');
                tableAlamatKirim.$('.chk-hewan').prop('checked', isChecked);
                $('#countCheck').text(tableAlamatKirim.$('.chk-hewan:checked').length);
            });
            $(document).on('change', '.chk-hewan', function() {
                $('#countCheck').text(tableAlamatKirim.$('.chk-hewan:checked').length);
                if(!$(this).prop('checked')) { $('#checkAllHewan').prop('checked', false); }
            });

            $('#btnBuatSJBulk').click(function(e) {
                e.preventDefault();
                let checkedElements = tableAlamatKirim.$('.chk-hewan:checked');
                if (checkedElements.length === 0) { toastr.warning('Centang minimal 1 product!'); return; }
                
                let firstElem = $(checkedElements[0]);
                $('#modalFormBulkSJ select[name="srtgl_kirim"]').val(firstElem.attr('data-tgl') || '0');
                $('#modalFormBulkSJ select[name="srsesi_kirim"]').val(firstElem.attr('data-sesi') || '');

                let hiddenInputs = '';
                checkedElements.each(function() { if($(this).val() !== '') { hiddenInputs += '<input type="hidden" name="id_product[]" value="'+$(this).val()+'">'; } });
                $('#container_hidden_products').html(hiddenInputs);
                
                $('#modalListPasangan').modal('hide');
                setTimeout(function() { $('#modalFormBulkSJ').modal('show'); }, 400);
            });

            $('#modalFormPengiriman').on('hidden.bs.modal', function () { stopScanner(); });
        });
        
        $.fn.dataTable.ext.errMode = 'none';

        $('#tableAlamatCustomer, #tableAlamatKirim').on('error.dt', function (e, settings, techNote, message) {
            console.error('DataTables Error: ', message);
            toastr.error('Koneksi lambat atau data terlalu besar. Silakan filter data lebih spesifik.', 'Gagal Memuat Data');
            hideLoading();
        });

        // GLOBAL FUNCTIONS
        function bukaListSJ(id_mitra, nama_mitra) {
            try { $('#modalPilihMitra').modal('hide'); } catch(e){}
            $('#titleModalSJ').text('Surat Jalan: ' + nama_mitra);
            $('#formSelectMitra').val(id_mitra).trigger('change');
            
            showLoading();
            if (!$.fn.DataTable.isDataTable('#tableSJ')) {
                tableSJ = $('#tableSJ').DataTable({
                    "pageLength": 10,
                    "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
                    "scrollX": true,
                    "autoWidth": false,
                    "columnDefs": [
                        { "targets": [0], "visible": false }, // Sembunyikan ID Mitra dengan rapi
                        { "targets": [0, -1], "orderable": false }
                    ]
                });
            }
            
            // Filter tabel agar hanya memunculkan SJ milik Kandang yang diklik (Sangat Kilat!)
            tableSJ.column(0).search('^' + id_mitra + '$', true, false).draw();
            
            hideLoading();
            $('#modalListSJ').modal('show');
        }

        function hapusSJ(kode_sj, btnElement) {
            $(btnElement).blur();
            Swal.fire({
                title: 'Hapus Surat Jalan?', text: "SJ " + kode_sj + " akan dihapus. Sapi akan dikembalikan!", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    showLoading();
                    $.post("<?= base_url('sistem-pengiriman/delete_sj_ajax') ?>", { kode_suratjalan: kode_sj }, function(response) {
                        hideLoading();
                        if(response.status === 'success') {
                            toastr.success('Berhasil dihapus');
                            var row = $(btnElement).closest('tr');
                            tableSJ.row(row).remove().draw(false);
                            if ($.fn.DataTable.isDataTable('#tableAlamatKirim')) { tableAlamatKirim.ajax.reload(null, false); }
                        } else { Swal.fire('Gagal!', response.message, 'error'); }
                    }, "json").fail(function() { hideLoading(); Swal.fire('Error', 'Terjadi kesalahan jaringan.', 'error'); });
                }
            });
        }

        function editSJ(kode_sj) {
            Swal.showLoading();
            $.post("<?= base_url('sistem-pengiriman/get_edit_sj_modal') ?>", { kode_suratjalan: kode_sj }, function(response) {
                Swal.close();
                if(response.status === 'success') {
                    $('#edit_kode_suratjalan').val(response.sj.kode_suratjalan);
                    $('#edit_srtgl_kirim').val(response.sj.srtgl_kirim);
                    $('#edit_srsesi_kirim').val(response.sj.srsesi_kirim);
                    $('#edit_keterangansj').val(response.sj.keterangansj);
                    
                    let optionsHtml = ''; let selectedValues = []; 
                    if(response.hewan.length > 0) {
                        response.hewan.forEach(h => {
                            optionsHtml += `<option value="${h.id_product}">${h.kode_unik} - ${h.jenis_produk} (Milik: ${h.nama_customer})</option>`;
                            if (response.sj.items.some(itemId => String(itemId) === String(h.id_product))) { selectedValues.push(h.id_product); }
                        });
                    } else { optionsHtml = '<option value="" disabled>Tidak ada produk lain tersedia</option>'; }
                    
                    $('#edit_produk_sapi').html(optionsHtml);
                    $('#edit_produk_sapi').select2({ theme: 'bootstrap-5', dropdownParent: $('#modalEditSJ'), width: '100%' });
                    $('#edit_produk_sapi').val(selectedValues).trigger('change');
                    
                    $('#modalListSJ').modal('hide');
                    setTimeout(() => $('#modalEditSJ').modal('show'), 400);
                } else { Swal.fire('Gagal', 'Data tidak ditemukan.', 'error'); }
            }, "json").fail(function() { Swal.fire('Error', 'Gagal memuat data editan', 'error'); });
        }

        function bukaModalIsiMuatan(kodesj) {
            $('#modalListSJ').modal('hide');
            $('#link_sj_select').append(new Option(kodesj, kodesj, true, true)).trigger('change');
            setTimeout(function() { $('#modalFormLinkProduk').modal('show'); }, 400);
        }

        function editAlamatModal(id_alamat, btnElement) {
            if (btnElement) $(btnElement).blur();
            var firstModal = $('#modalListAlamat');
            firstModal.modal('hide');
            firstModal.one('hidden.bs.modal', function () {
                $('#modalEditAlamat').modal('show');
                $('#contentModalEdit').html('<div class="modal-body text-center" style="padding: 100px 20px;"><div class="spinner-border text-warning mb-3" style="width: 3rem; height: 3rem;" role="status"></div><h5 class="fw-bold text-secondary">Menyiapkan Form Edit...</h5></div>');
                $.get("<?= base_url('sistem-pengiriman/load_modal_edit/') ?>" + id_alamat, function(response) { 
                    $('#contentModalEdit').html(response); 
                }).fail(function() { $('#contentModalEdit').html('<div class="alert alert-danger">Koneksi Terputus!</div>'); });
            });
        }

        function hapusAlamat(id_alamat, btnElement) {
            $(btnElement).blur();
            Swal.fire({
                title: 'Apakah Anda yakin?', text: "Data alamat ini akan dihapus secara permanen!", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.showLoading();
                    $.post("<?= base_url('sistem-pengiriman/delete_alamat') ?>", { id_alamat: id_alamat }, function(response) {
                        if(response.status === 'success') {
                            Swal.fire({ title: 'Terhapus!', text: response.message, icon: 'success', timer: 2000, showConfirmButton: false });
                            var row = $(btnElement).closest('tr'); tableUmum.row(row).remove().draw(false);
                        } else { Swal.fire('Gagal!', response.message, 'error'); }
                    }, "json");
                }
            });
        }

        function editAlamatKirim(id_alamatproduk, btnElement) {
            if(btnElement) $(btnElement).blur();
            Swal.showLoading();
            $.post("<?= base_url('sistem-pengiriman/get_edit_alamatkirim') ?>", { id_alamatproduk: id_alamatproduk }, function(res) {
                Swal.close();
                if(res.status === 'success') {
                    $('#edit_id_alamatproduk').val(res.data.id_alamatproduk);
                    $('#edit_customer_kirim').empty().append(new Option(res.data.nama_customer + ' (' + res.data.no_customer + ')', res.data.id_customer, true, true)); 
                    
                    let addrHtml = '<option value="">Pilih alamat...</option>';
                    res.addresses.forEach(a => {
                        let sel = (a.id_alamat == res.data.id_alamat) ? 'selected' : '';
                        addrHtml += `<option value="${a.id_alamat}" ${sel}>${a.alamat_lengkap}</option>`;
                    });
                    $('#edit_alamat_kirim').html(addrHtml);
                    
                    $.post('<?= base_url("form/getProduk") ?>', {id_customer: res.data.id_customer}, function(produkHtml) { 
                        $('#edit_produk_kirim').html(produkHtml); 
                        if($("#edit_produk_kirim option[value='" + res.data.id_product + "']").length == 0) {
                            $('#edit_produk_kirim').prepend(new Option(res.data.kode_unik + ' - ' + res.data.jenis_produk + ' (Terpilih)', res.data.id_product, true, true));
                        }
                        $('#edit_produk_kirim').val(res.data.id_product).trigger('change');
                    });

                    $('#modalListPasangan').modal('hide');
                    setTimeout(() => $('#modalEditPasangan').modal('show'), 400);
                } else { Swal.fire('Gagal', res.message, 'error'); }
            }, "json").fail(function() { Swal.fire('Error', 'Gagal memuat data editan', 'error'); });
        }

        function hapusAlamatKirim(id_alamatproduk, btnElement) {
            $(btnElement).blur();
            Swal.fire({
                title: 'Hapus Alamat Kirim?', text: "Produk akan kembali tersedia di form penentuan alamat!", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.showLoading();
                    $.post("<?= base_url('sistem-pengiriman/delete_alamatkirim') ?>", { id_alamatproduk: id_alamatproduk }, function(response) {
                        if(response.status === 'success') {
                            Swal.fire({ title: 'Terhapus!', icon: 'success', timer: 1500, showConfirmButton: false });
                            var row = $(btnElement).closest('tr'); tableAlamatKirim.row(row).remove().draw(false); 
                        } else { Swal.fire('Gagal!', response.message, 'error'); }
                    }, "json");
                }
            });
        }

        // ==========================================
        // 5. FUNGSI SCANNER
        // ==========================================
        function startScanner(mode) {
            currentScanMode = mode;
            if(mode === 'suratjalan') { $('#scan-instruction').text('Arahkan kamera ke QR Code Surat Jalan').removeClass('alert-warning').addClass('alert-info'); } 
            else { $('#scan-instruction').text('Arahkan kamera ke QR Code ID Card Driver').removeClass('alert-info').addClass('alert-warning'); }
            $('#qr-reader-container').slideDown();
            if (!html5QrcodeScanner) {
                html5QrcodeScanner = new Html5QrcodeScanner("qr-reader", { fps: 10, qrbox: {width: 250, height: 250} }, false);
                html5QrcodeScanner.render(onScanSuccess, onScanFailure);
            }
        }
        function stopScanner() {
            if (html5QrcodeScanner) { html5QrcodeScanner.clear(); html5QrcodeScanner = null; }
            $('#qr-reader-container').slideUp();
        }
        function onScanSuccess(decodedText, decodedResult) {
            let mode = currentScanMode; stopScanner();
            let scannedText = decodedText.toString().trim().toUpperCase();
            if (mode === 'driver') {
                let valToSelect = null, matchedName = "";
                $('#driver_select option').each(function() {
                    let kodeAttr = $(this).attr('data-kode');
                    if (kodeAttr && scannedText.includes(kodeAttr.toString().trim().toUpperCase())) { 
                        valToSelect = $(this).attr('value'); matchedName = kodeAttr; return false; 
                    }
                });
                if (valToSelect) { $('#driver_select').val(valToSelect).trigger('change'); toastr.success('Berhasil! Driver ' + matchedName + ' dipilih otomatis.'); } 
                else { toastr.error('Gagal! Driver tidak dikenali.'); }
            } 
            else if (mode === 'suratjalan') {
                if(scannedText !== "") {
                    $('#suratjalan_select').append(new Option("QR Scanned: " + scannedText, scannedText, true, true)).trigger('change');
                    toastr.success('Berhasil! SJ ' + scannedText + ' di-scan.');
                } else { toastr.error('Gagal! QR Code kosong atau tidak terbaca.'); }
            }
        }
        function onScanFailure(error) {}
    </script>
</body>
</html>