<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelayanan - nusaQu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">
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
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .navbar-brand, .btn, .card-title {
            font-family: 'Poppins', sans-serif;
        }

        /* =========================================
           Navbar Modern
           ========================================= */
        .navbar {
            background: #ffffff;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            padding: 10px 0;
            z-index: 1040;
        }
        .brand-logo { height: 35px; }

        /* =========================================
           Dashboard Header
           ========================================= */
        .dashboard-header {
            background: linear-gradient(135deg, var(--dark-color) 0%, var(--primary-color) 100%);
            padding: 40px 0 60px;
            color: white;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            margin-bottom: -30px;
        }

        /* =========================================
           App-Like Menu Grid (Cards)
           ========================================= */
        .app-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 20px 15px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
            color: var(--text-dark);
            border: 1px solid rgba(0,0,0,0.02);
        }

        .app-card:hover, .app-card:active {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(217, 119, 6, 0.15);
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .app-icon {
            font-size: 2.2rem;
            color: var(--primary-color);
            margin-bottom: 12px;
            background: #fff7ed;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            transition: all 0.3s ease;
        }

        .app-card:hover .app-icon {
            background: var(--primary-color);
            color: #ffffff;
        }

        .app-title {
            font-size: 0.95rem;
            font-weight: 600;
            line-height: 1.3;
            margin: 0;
        }

        /* =========================================
           Modals Customization
           ========================================= */
        .modal-content {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        }
        form.modal-content {
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        
        .modal-header {
            background-color: var(--bg-light);
            border-bottom: 1px solid #e2e8f0;
        }
        .modal-header.bg-gradient-primary {
            background: linear-gradient(135deg, var(--dark-color), var(--primary-color));
            color: white;
        }
        .modal-header.bg-gradient-primary .modal-title { color: white; }
        .modal-header.bg-gradient-primary .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }
        
        .modal-header.bg-gradient-success {
            background: linear-gradient(135deg, #065f46, #10b981);
            color: white;
        }
        .modal-header.bg-gradient-success .modal-title { color: white; }
        .modal-header.bg-gradient-success .btn-close { filter: invert(1); }

        .table-responsive { border-radius: 8px; }
        .table thead th { background-color: #f1f5f9; font-weight: 600; }

        /* Search Suggestion Dropdown */
        .search-results-dropdown {
            border: 1px solid #e2e8f0;
            max-height: 200px;
            overflow-y: auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            position: absolute;
            width: 100%;
            z-index: 1050;
        }
        .suggestion-item, .suggestion-item-payment {
            padding: 12px 15px;
            cursor: pointer;
            border-bottom: 1px solid #f1f5f9;
        }
        .suggestion-item:last-child, .suggestion-item-payment:last-child { border-bottom: none; }
        .suggestion-item:hover, .suggestion-item-payment:hover { background-color: #f8fafc; color: var(--primary-color); }

        .btn-primary { background-color: var(--primary-color); border: none; }
        .btn-primary:hover { background-color: #b45309; }

        /* Kustomisasi DataTables Pagination */
        .dataTables_wrapper .pagination .page-link { color: var(--primary-color); border: none; }
        .dataTables_wrapper .pagination .page-item.active .page-link { background-color: var(--primary-color); color: #fff; border-radius: 5px;}
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container-fluid px-3 px-md-4">
        <a class="navbar-brand" href="#">
            <img class="brand-logo" src="https://nusaqu.id/tema/img/ddd.png" alt="nusaQu" />
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <i class="fas fa-bars fs-3 text-dark"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 text-center">
                <li class="nav-item"><a class="nav-link fw-semibold" href="<?php echo base_url('menu/index') ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold text-primary" href="#">Aplikasi</a></li>
            </ul>
            <div class="text-center text-lg-end">
                <a class="btn btn-outline-danger rounded-pill px-4" href="<?php echo site_url('auth/logout1'); ?>">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<main>
    <section class="dashboard-header">
        <div class="container text-center text-md-start">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="badge bg-white text-dark mb-2 px-3 py-2 rounded-pill"><i class="fas fa-user-tie me-1 text-warning"></i> Petugas Pelayanan</span>
                    <h2 class="fw-bold mb-2">Pusat Kendali Tamu</h2>
                    <p class="mb-0 opacity-75 d-none d-md-block">Kelola semua aktivitas penerimaan tamu, stok, pemesanan, hingga pengiriman dalam satu genggaman mudah.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section py-5">
        <div class="container">
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4 position-relative z-1">
                
                <div class="col">
                    <div class="app-card" data-bs-toggle="modal" data-bs-target="#menuModal">
                        <div class="app-icon"><i class="fa-solid fa-book-open"></i></div>
                        <h3 class="app-title">SOP & Panduan</h3>
                    </div>
                </div>

                <div class="col">
                    <a href="https://app.nusaqu.id/data" class="app-card text-decoration-none">
                        <div class="app-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
                        <h3 class="app-title">Data Stock</h3>
                    </a>
                </div>

                <div class="col">
                    <a href="<?= base_url('menu/detail'); ?>" class="app-card text-decoration-none">
                        <div class="app-icon"><i class="fa-solid fa-address-book"></i></div>
                        <h3 class="app-title">Data Tamu</h3>
                    </a>
                </div>

                <div class="col">
                    <div class="app-card" data-bs-toggle="modal" data-bs-target="#ModalPen">
                        <div class="app-icon"><i class="fa-solid fa-user-plus"></i></div>
                        <h3 class="app-title">Buat Akun</h3>
                    </div>
                </div>

                <div class="col">
                    <div class="app-card" data-bs-toggle="modal" data-bs-target="#pemesananModal">
                        <div class="app-icon"><i class="fa-solid fa-cart-arrow-down"></i></div>
                        <h3 class="app-title">Buat Pemesanan</h3>
                    </div>
                </div>

                <div class="col">
                    <div class="app-card" data-bs-toggle="modal" data-bs-target="#invoiceModal">
                        <div class="app-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                        <h3 class="app-title">Buat Invoice</h3>
                    </div>
                </div>

                <div class="col">
                    <div class="app-card" data-bs-toggle="modal" data-bs-target="#paymentModal">
                        <div class="app-icon"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                        <h3 class="app-title">Buat Pembayaran</h3>
                    </div>
                </div>

                <div class="col">
                    <div class="app-card" data-bs-toggle="modal" data-bs-target="#shippingModal">
                        <div class="app-icon"><i class="fa-solid fa-truck-fast"></i></div>
                        <h3 class="app-title">Data Pengiriman</h3>
                    </div>
                </div>

                <div class="col">
                    <a href="https://app.nusaqu.id/mapkandang" class="app-card text-decoration-none">
                        <div class="app-icon"><i class="fa-solid fa-map-location-dot"></i></div>
                        <h3 class="app-title">Mapping Kandang</h3>
                    </a>
                </div>
                
                <div class="col">
                    <div class="app-card" data-bs-toggle="modal" data-bs-target="#kontrakModal">
                        <div class="app-icon"><i class="fa-solid fa-file-contract"></i></div>
                        <h3 class="app-title">Daftar Kontrak</h3>
                    </div>
                </div>

            </div>
        </div>
    </section>
</main>


<div class="modal fade" id="menuModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center pt-0 pb-4">
                <div class="mb-3 text-primary"><i class="fas fa-book fs-1"></i></div>
                <h5 class="fw-bold mb-3">Pilih Dokumen</h5>
                <div class="d-grid gap-2 px-3">
                    <a href="<?= base_url('menu/view'); ?>" class="btn btn-primary">SOP Petugas</a>
                    <a href="<?= base_url('menu/panduan'); ?>" class="btn btn-outline-secondary">Buku Panduan</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="guestModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <form action="<?= base_url('menu/add'); ?>" method="post" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Input Data Tamu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No Telepon/WA</label>
                        <input type="text" class="form-control" id="telepon" name="telepon" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea class="form-control" name="alamat" rows="2" required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Penerima Tamu (Karyawan)</label>
                        <input type="text" class="form-control" id="penerima" name="penerima" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Sumber Informasi</label>
                        <input type="text" class="form-control" id="sumber" name="sumber" required>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Perihal Kunjungan</label>
                        <input type="text" class="form-control" id="perihal" name="perihal" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary w-100 mb-2"><i class="fa-regular fa-paper-plane me-1"></i> Simpan Data</button>
                <a href="<?= base_url('menu/detail'); ?>" class="btn btn-warning text-dark w-100"><i class="fa fa-eye me-1"></i> Lihat Data</a>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="ModalPen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form method="post" action="<?php echo base_url('menu/createmitra');?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Akun Mitra</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <!--<div class="col-12">-->
                    <!--    <label class="form-label">Kode Mitra</label>-->
                    <!--    <input type="text" name="kode_mitra" class="form-control bg-light" readonly value="<?= isset($kode_mitra) ? $kode_mitra : '' ?>">-->
                    <!--</div>-->
                    <div class="col-md-6">
                        <label class="form-label">Nama Mitra</label>
                        <input type="text" name="nama_customer" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No HP / WA</label>
                        <input type="text" name="no_customer" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Email</label>
                        <input type="email" name="email_customer" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alamat Mitra</label>
                        <textarea class="form-control" name="alamat" rows="3"></textarea>
                        <input type="hidden" name="password" value="<?= isset($password) ? $password : '' ?>">
                        <input type="hidden" name="img" value="-">
                        <input type="hidden" name="kode_mbisnis" value="<?= isset($password) ? $password : '' ?>">
                    </div>
                    
                    <div class="col-12 mt-4">
                        <label class="form-label fw-bold">Teks Pemberitahuan (Siap Salin)</label>
                        <div class="input-group">
                            <textarea id="copytext" class="form-control bg-light" style="font-size:0.85rem;" rows="6" readonly>Selamat Datang Di nusaQu
Terima Kasih Sudah Menjadi Mitra Kami
Silahkan Login Ke Website Member Area Anda

Link Login : https://app.nusaqu.id/

Untuk Login :
No HP / Email Yang Di Daftarkan
Password : <?= isset($password) ? $password : '' ?>

Terima Kasih</textarea>
                            <button class="btn btn-secondary" type="button" id="copy" title="Copy Text"><i class="fas fa-copy"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary px-4">Simpan Akun</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="pemesananModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <form action="<?php echo base_url('menu/create') ?>" method="post" id="SimpanData" class="modal-content">
            <div class="modal-header bg-gradient-primary">
                <h5 class="modal-title fw-bold">Form Buat Pemesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 mb-4">
                    <!--<div class="col-md-6">-->
                    <!--    <label class="form-label">No. Invoice</label>-->
                    <!--    <input type="text" name="invoice" readonly class="form-control bg-light" id="invoice" value="<?= isset($invoice) ? $invoice : ''; ?>" />-->
                    <!--</div>-->
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Pesanan</label>
                        <input type="date" name="tgl_inv" class="form-control" id="tgl_inv" />
                    </div>
                </div>

                <h6 class="fw-bold border-bottom pb-2 mb-3">Pilih Customer</h6>
                <div class="row g-2 mb-4 align-items-end">
                    <div class="col-md-6">
                        <label class="form-label small">Nama Customer</label>
                        <div class="input-group">
                            <input type="hidden" id="id_customer" name="id_customer">
                            <input type="text" class="form-control bg-white" placeholder="Pilih melalui tombol pencarian" name="nama_customer" id="nama_customer" readonly />
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-item" type="button"><i class="fa fa-search"></i> Cari</button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">No. Telepon</label>
                        <input type="text" name="no_customer" id="no_customer" class="form-control bg-light" readonly />
                    </div>
                </div>

                <h6 class="fw-bold border-bottom pb-2 mb-3">Pilih Reseller (Opsional)</h6>
                <div class="row g-2 mb-4 align-items-end">
                    <div class="col-md-6">
                        <label class="form-label small">Nama Reseller</label>
                        <div class="input-group">
                            <input type="hidden" name="id_reseller" id="id_reseller" />
                            <input type="text" name="nama_reseller" id="nama_reseller" class="form-control bg-white" placeholder="Pilih reseller" readonly />
                            <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modal-itemreseller" type="button"><i class="fa fa-search"></i> Cari</button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">No. Telepon Reseller</label>
                        <input type="text" name="no_reseller" id="no_reseller" class="form-control bg-light" readonly />
                    </div>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold">Keranjang Produk</h6>
                        <button type="button" class="btn btn-sm btn-success rounded-pill px-3" id="add-product">
                            <i class="fa fa-plus me-1"></i> Tambah Baris
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center" width="5%">No</th>
                                        <th width="40%">Pilih Produk</th>
                                        <th>Target Bobot</th>
                                        <th>Harga (Rp)</th>
                                        <th class="text-center" width="10%"><i class="fas fa-cog"></i></th>
                                    </tr>
                                </thead>
                                <tbody id="product-table-body">
                                    <tr>
                                        <td class="text-center">1</td>
                                        <td>
                                            <div class="input-group input-group-sm">
                                                <input type="hidden" class="product-id-input" name="product_id[]">
                                                <input type="text" class="form-control bg-white selected-product-input" name="product[]" placeholder="Klik tombol cari ->" readonly>
                                                <button class="btn btn-primary item-select" data-bs-toggle="modal" data-bs-target="#productModal" type="button">
                                                    <i class="fa fa-search"></i>
                                                </button>
                                            </div>
                                        </td>
                                        <td><input type="text" class="form-control form-control-sm" name="target_bobot[]" placeholder="Misal: 30kg"></td>
                                        <td><input type="text" class="form-control form-control-sm format-rupiah" name="harga[]" placeholder="Nominal harga"></td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-product"><i class="fa fa-trash"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-primary px-4"><i class="fa fa-save me-1"></i> Simpan Pesanan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="invoiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary">
                <h5 class="modal-title fw-bold">Daftar Invoice Pemesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="p-3 bg-light border-bottom">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fa fa-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0" id="searchInvoice" placeholder="Ketik nama pemesan, no. telepon, atau nomor invoice...">
                    </div>
                </div>
                <div class="p-3">
                    <table class="table table-hover align-middle mb-0 w-100" id="invoiceTable">
                        <thead class="table-light">
                            <tr>
                                <th>No. Invoice</th>
                                <th>Nama Customer</th>
                                <th>No. Telepon</th> <th>Tanggal Pesan</th>
                                <th>Nama Reseller</th>
                                <th class="text-center">Aksi Cetak</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(isset($pemesanan)) { foreach($pemesanan as $rows) { ?>
                            <tr>
                                <td class="fw-semibold text-primary"><?= $rows->invoice ?></td>
                                <td><?= $rows->nama_customer ?></td>
                                <td><?= $rows->no_customer ?></td> <td><?= date('d M Y', strtotime($rows->tanggal_pesan)); ?></td>
                                <td>
                                    <?php 
                                        $reseller = $this->db->get_where('reseller', ['id_reseller' => $rows->id_reseller])->row_array(); 
                                        echo $reseller ? $reseller['nama_reseller'] : "<span class='badge bg-light text-muted'>Tidak Ada</span>";
                                    ?>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('menu/invoice/' .$rows->invoice) ?>" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3">
                                        <i class="fa fa-print me-1"></i> Cetak
                                    </a>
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

<div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary">
                <h5 class="modal-title fw-bold">Manajemen Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="p-3 bg-light border-bottom d-flex flex-column flex-md-row gap-2 justify-content-between">
                    <div class="input-group" style="max-width: 400px;">
                        <span class="input-group-text bg-white border-end-0"><i class="fa fa-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0" id="searchPayment" placeholder="Cari pembayaran...">
                    </div>
                    <button type="button" class="btn btn-primary px-4" onclick="showAddPaymentModal()">
                        <i class="fa fa-plus me-1"></i> Input Pembayaran Baru
                    </button>
                </div>
                <div class="p-3">
                    <table class="table table-hover align-middle mb-0 w-100" id="paymentTable">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Customer</th>
                                <th>Nominal</th>
                                <th>Keterangan</th>
                                <th>Tanggal</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if(isset($pembayaran)) {
                            $count = 0;  
                            foreach($pembayaran as $rows){ 
                                $count++;
                            ?>
                            <tr>
                                <td><?= $count; ?></td>
                                <td class="fw-semibold"><?= $rows->nama_customer ?></td>
                                <td class="text-success fw-bold">Rp <?= number_format($rows->jumlah, 0, ",", "."); ?></td>
                                <td class="small text-muted"><?= $rows->keterangan ?></td>
                                <td><?= date('d M Y', strtotime($rows->tgl_pembayaran)); ?></td>
                                <td class="text-center">
                                    <?php 
                                        if ($rows->status == 1) { echo "<span class='badge bg-success'>Diterima</span>"; } 
                                        elseif ($rows->status == 2) { echo "<span class='badge bg-warning text-dark'>Pending</span>"; } 
                                        else { echo "<span class='badge bg-danger'>Ditolak</span>"; } 
                                    ?>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('menu/detail_pembayaran/' .$rows->id_pembayaran) ?>" class="btn btn-sm btn-outline-primary rounded-pill">
                                        <i class="fa fa-info-circle"></i>
                                    </a>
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

<div class="modal fade" id="addPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form action="<?= base_url('menu/createpembayaran2') ?>" method="post" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header bg-gradient-primary">
                <h5 class="modal-title fw-bold">Form Input Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light">
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3 border-bottom pb-2 text-black">Detail Transaksi</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small">Tanggal Pembayaran</label>
                                <input type="date" name="tgl_pembayaran" class="form-control" required>
                            </div>
                            <div class="col-md-6 position-relative">
                                <label class="form-label small">Cari Customer</label>
                                <input type="text" id="search-customer" placeholder="Ketik nama dari database..." class="form-control border-success" autocomplete="off">
                                <div id="hasil_pencarian_customer" class="search-results-dropdown" style="display:none;"></div>
                                <input type="hidden" name="id_customer" id="id_customer2">
                            </div>
                            <div class="col-12" id="customer-details" style="display: none;">
                                <div class="alert alert-success py-2 px-3 mb-0 small">
                                    <i class="fas fa-user-check me-2"></i> <span id="nama-customer-display"></span> (<span id="no-customer-display"></span>)
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3 border-bottom pb-2 text-black">Data Rekening & Bukti</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small">Metode / Bank Tujuan</label>
                                <select class="form-select" name="rekening" required>
                                    <option value="">Pilih Bank</option>
                                    <option value="BCA">BCA : 6750408956 (Nanang Sugiarto)</option>
                                    <option value="BRI">BRI : 117301000283563 (Nanang Sugiarto)</option>
                                    <option value="BNI">BNI : 1639712904 (Nanang Sugiarto)</option>
                                    <option value="Cash">Tunai / Cash di Kandang</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Nominal Pembayaran </label>
                                <input type="text" name="banyakuang" class="form-control" placeholder="Misal: Satu juta rupiah" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Jumlah Pembayaran (Rp)</label>
                                <input type="text" name="jumlah" class="form-control format-rupiah" placeholder="Misal: 1.000.000" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Upload Bukti Transfer</label>
                                <input type="file" name="bukti_pembayaran" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Keterangan Tambahan</label>
                                <textarea class="form-control" name="keterangan" rows="2" placeholder="Catatan opsional..."></textarea>
                                <input type="hidden" name="status" value="1">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary px-4"><i class="fa fa-check me-1"></i> Simpan Pembayaran</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="shippingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <form action="<?= base_url('menu/create_pengiriman'); ?>" method="post" class="modal-content">
            <div class="modal-header bg-gradient-primary">
                <h5 class="modal-title fw-bold">Jadwal & Tujuan Pengiriman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light">
                
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3 border-bottom pb-2">Informasi Pemesan & Alamat Manual</h6>
                        <div class="position-relative mb-3">
                            <label class="form-label small">Ketik Nama Customer Pemesan</label>
                            <input type="text" id="input_pencarian" class="form-control border-primary" placeholder="Cari customer..." autocomplete="off">
                            <div id="hasil_pencarian" class="search-results-dropdown" style="display:none;"></div>
                            <input type="hidden" id="id_customer5" name="id_customer">
                        </div>
                        <div class="mb-0">
                            <label class="form-label small">Alamat Lengkap Pengiriman</label>
                            <textarea name="alamat_lengkap" id="alamat_lengkap" class="form-control bg-white" rows="2" placeholder="Isi alamat manual jalan/blok/RT/RW..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3 border-bottom pb-2">Detail Kontak Penerima di Lokasi</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Nama Penerima Utama</label>
                                <input type="text" class="form-control" name="nama_penerima">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">No HP Penerima Utama</label>
                                <input type="text" class="form-control" name="no_penerima">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Nama Cadangan 1</label>
                                <input type="text" class="form-control form-control-sm" name="nama_penerima2">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">No HP Cadangan 1</label>
                                <input type="text" class="form-control form-control-sm" name="no_penerima2">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Nama Cadangan 2</label>
                                <input type="text" class="form-control form-control-sm" name="nama_penerima3">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">No HP Cadangan 2</label>
                                <input type="text" class="form-control form-control-sm" name="no_penerima3">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3 border-bottom pb-2">Wilayah Pengiriman (Sistem Provinsi)</h6>
                        <div class="row g-3">
                            <div class="col-md-3 col-6">
                                <label class="form-label small">Provinsi</label>
                                <select id="provinsi_dropdown" name="provinsi" class="form-select" required>
                                    <option value="">Pilih Provinsi</option>
                                    <?php if(isset($provinsi)) { foreach($provinsi as $prov): ?>
                                        <option value="<?= $prov->id ?>"><?= $prov->nama ?></option>
                                    <?php endforeach; } ?>
                                </select>
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="form-label small">Kota/Kab</label>
                                <select id="kabupaten_dropdown" name="kota" class="form-select" required>
                                    <option value="">Pilih Kabupaten</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="form-label small">Kecamatan</label>
                                <select id="kecamatan_dropdown" name="kecamatan" class="form-select" required>
                                    <option value="">Pilih Kecamatan</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="form-label small">Kelurahan</label>
                                <select id="kelurahan_dropdown" name="kelurahan" class="form-select" required>
                                    <option value="">Pilih Kelurahan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3 border-bottom pb-2">Waktu & Atribut Pengiriman</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small">Kode Pos</label>
                                <input type="text" class="form-control" name="kode_pos">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-primary"><i class="fas fa-map-marker-alt"></i> Link Google Maps</label>
                                <input type="text" class="form-control" name="gmap" placeholder="http://googleusercontent.com...">
                            </div>
                            <div class="col-md-4 col-6">
                                <label class="form-label small">Hari Kirim</label>
                                <select class="form-select" name="tanggal_kirim">
                                    <option value="0">Pilih</option>
                                    <option value="1">H-7</option><option value="2">H-6</option>
                                    <option value="3">H-5</option><option value="4">H-4</option>
                                    <option value="5">H-3</option><option value="6">H-2</option>
                                    <option value="7">H-1</option><option value="8">H</option>
                                    <option value="9">H+1</option><option value="10">H+2</option>
                                    <option value="11">H+3</option>
                                </select>
                            </div>
                            <div class="col-md-4 col-6">
                                <label class="form-label small">Sesi Kirim</label>
                                <select class="form-select" name="sesi_kirim">
                                    <option value="0">Pilih</option>
                                    <option value="1">Sesi 1 (Jam 12 Malam - 12 Siang)</option>
                                    <option value="2">Sesi 2 (Jam 12 Siang - 12 Malam)</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small">Keadaan Lokasi</label>
                                <select class="form-select" name="keadaan">
                                    <option value="">Pilih Keadaan</option>
                                    <option value="Masuk Truk">Bisa Masuk Truk</option>
                                    <option value="Hanya Pickup">Hanya Pickup</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Nama Sertifikat/Dokumen</label>
                                <input type="text" class="form-control" name="sertifikat">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Catatan Tambahan</label>
                                <textarea class="form-control" name="catatan" rows="1"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary px-4"><i class="fa fa-truck me-1"></i> Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modal-item" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Pilih Data Customer</h5>
                <button type="button" class="btn-close" data-bs-toggle="modal" data-bs-target="#pemesananModal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="p-3 bg-light border-bottom">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fa fa-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0" id="searchCustomer" placeholder="Cari nama customer atau nomor telepon...">
                    </div>
                </div>
                <div class="p-3">
                    <table class="table table-hover align-middle mb-0 w-100" id="customerTable">
                        <thead class="table-light">
                            <tr>
                                <th>Nama</th>
                                <th>No Telfon</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                if(isset($this->db)) {
                                // LIMIT 50 Dihapus agar pencarian DataTables mencakup semua data
                                $query = $this->db->query("SELECT * FROM customer ORDER BY id_customer DESC");
                                foreach ($query->result() as $data) { 
                            ?>
                            <tr>
                                <td><?= $data->nama_customer ?></td>
                                <td><?= $data->no_customer ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-success rounded-pill" onclick="selectCustomer('<?= $data->id_customer ?>', '<?= addslashes($data->nama_customer) ?>', '<?= $data->no_customer ?>')" data-bs-toggle="modal" data-bs-target="#pemesananModal">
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

<div class="modal fade" id="modal-itemreseller" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Daftar Reseller Aktif</h5>
                <button type="button" class="btn-close" data-bs-toggle="modal" data-bs-target="#pemesananModal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="p-3 bg-light border-bottom">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fa fa-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0" id="searchReseller" placeholder="Cari nama reseller atau kontak...">
                    </div>
                </div>
                <div class="p-3">
                    <table class="table table-hover align-middle mb-0 w-100" id="resellerTable">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Reseller</th>
                                <th>Kontak</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                if(isset($this->db)) {
                                $query = $this->db->query("SELECT * FROM reseller ORDER BY id_reseller DESC");
                                foreach ($query->result() as $data) { 
                            ?>
                            <tr>
                                <td><?= $data->nama_reseller ?></td>
                                <td><?= $data->no_reseller ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary rounded-pill" onclick="pilih_reseller('<?= $data->id_reseller ?>', '<?= addslashes($data->nama_reseller) ?>', '<?= $data->no_reseller ?>')" data-bs-toggle="modal" data-bs-target="#pemesananModal">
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

<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Katalog Produk (Tersedia)</h5>
                <button type="button" class="btn-close" data-bs-toggle="modal" data-bs-target="#pemesananModal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="p-3 bg-light border-bottom">
                    <input type="text" class="form-control" id="search-product" placeholder="Cari berdasarkan kode unik atau jenis produk...">
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>Kode Tag/Unik</th><th>Jenis Hewan/Produk</th><th class="text-center">Pilih</th></tr></thead>
                        <tbody id="product-list">
                            <?php 
                            if(isset($this->db)) {
                            $query = $this->db->query("SELECT id_product, kode_unik, jenis_produk FROM product WHERE status_produk = 2 ORDER BY id_product ASC");
                            foreach ($query->result() as $data) { ?>
                            <tr class="product-item">
                                <td class="fw-bold"><?= $data->kode_unik; ?></td>
                                <td><?= $data->jenis_produk; ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-success" onclick="pilih_produk12('<?= $data->id_product ?>', '<?= addslashes($data->kode_unik) ?>', '<?= addslashes($data->jenis_produk) ?>')" data-bs-toggle="modal" data-bs-target="#pemesananModal"><i class="fa fa-plus"></i></button>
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

<!-- ===================== MODAL DAFTAR KONTRAK ===================== -->
<div class="modal fade" id="kontrakModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary">
                <h5 class="modal-title fw-bold">
                    <i class="fa-solid fa-file-contract me-2"></i>Daftar Kontrak
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="p-3 bg-light border-bottom d-flex flex-column flex-md-row gap-2 justify-content-between">
                    <div class="input-group" style="max-width: 400px;">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fa fa-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0 ps-0"
                               id="searchKontrak"
                               placeholder="Cari nama, NIK, atau alamat...">
                    </div>
                    <button type="button" class="btn btn-primary px-4"
                            onclick="showBuatKontrakModal()">
                        <i class="fa fa-plus me-1"></i> Buat Kontrak
                    </button>
                </div>

                <!-- Tabel -->
                <div class="p-3">
                    <table class="table table-hover align-middle mb-0 w-100" id="kontrakTable">
                        <thead class="table-light">
                            <tr>
                                <th width="4%">No</th>
                                <th width="15%">Tanggal</th>
                                <th width="18%">Nama</th>
                                <th width="16%">NIK</th>
                                <th>Alamat</th>
                                <th width="10%" class="text-center">Jml Hewan</th>
                                <th width="13%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($contracts)): $no = 1; foreach ($contracts as $c): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="small">
                                    <?= $c['hari'] ?>,<br>
                                    <span class="text-muted">
                                        <?= $c['tanggal'] ?> <?= $c['bulan'] ?> <?= $c['tahun'] ?>
                                    </span>
                                </td>
                                <td class="fw-semibold"><?= $c['nama'] ?></td>
                                <td class="small text-muted"><?= $c['nik'] ?></td>
                                <td class="small text-muted"
                                    style="max-width:160px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"
                                    title="<?= $c['alamat'] ?>">
                                    <?= $c['alamat'] ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-warning text-dark fw-bold px-2">
                                        <?= $c['jumlah_hewan'] ?> Ekor
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <button class="btn btn-sm btn-warning rounded-pill"
                                                onclick="loadKontrakEdit(<?= $c['id_contract'] ?>)"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editKontrakModal"
                                                title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="<?= base_url('menu/detail_contract/' . $c['id_contract']) ?>"
                                           target="_blank"
                                           class="btn btn-sm btn-primary rounded-pill"
                                           title="Cetak">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        <button class="btn btn-sm btn-outline-danger rounded-pill btn-hapus-kontrak"
                                                data-url="<?= site_url('contract/delete/' . $c['id_contract']) ?>"
                                                title="Hapus">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="fa fa-inbox fa-2x mb-2 d-block"></i>
                                    Belum ada data kontrak
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===================== MODAL EDIT KONTRAK ===================== -->
<div class="modal fade" id="editKontrakModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-edit me-2"></i>Edit Data Kontrak
                </h5>
                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"
                        onclick="$('#kontrakModal').modal('show')"></button>
            </div>
            <div class="modal-body bg-light">
                <form id="editKontrakForm" method="POST">
                    <!-- Tanggal -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body">
                            <h6 class="fw-bold border-bottom pb-2 mb-3">Tanggal Kontrak</h6>
                            <div class="row g-3">
                                <div class="col-md-3 col-6">
                                    <label class="form-label small">Hari</label>
                                    <select class="form-select" id="edit_hari" name="hari" required>
                                        <?php foreach (['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $h): ?>
                                        <option value="<?= $h ?>"><?= $h ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3 col-6">
                                    <label class="form-label small">Tanggal</label>
                                    <select class="form-select" id="edit_tanggal" name="tanggal" required>
                                        <?php for ($i = 1; $i <= 31; $i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-md-3 col-6">
                                    <label class="form-label small">Bulan</label>
                                    <select class="form-select" id="edit_bulan" name="bulan" required>
                                        <?php foreach (['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $b): ?>
                                        <option value="<?= $b ?>"><?= $b ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3 col-6">
                                    <label class="form-label small">Tahun</label>
                                    <select class="form-select" id="edit_tahun" name="tahun" required>
                                        <?php 
                                        $cy = date('Y');
                                        for ($i = $cy; $i >= $cy - 50; $i--): ?>
                                        <option value="<?= $i ?>"><?= $i ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Identitas -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body">
                            <h6 class="fw-bold border-bottom pb-2 mb-3">Identitas Penabung</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="edit_nama" name="nama" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small">NIK</label>
                                    <input type="text" class="form-control" id="edit_nik" name="nik" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small">Alamat Lengkap</label>
                                    <textarea class="form-control" id="edit_alamat" name="alamat" rows="2" required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hewan -->
                    <div class="card border-0 shadow-sm mb-0">
                        <div class="card-body">
                            <h6 class="fw-bold border-bottom pb-2 mb-3">Data Hewan Qurban</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small">Jumlah Hewan</label>
                                    <input type="number" class="form-control" id="edit_jumlah_hewan" name="jumlah_hewan" min="1" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small">Pilihan Hewan</label>
                                    <input type="text" class="form-control" id="edit_pilihan_hewan" name="pilihan_hewan" placeholder="Contoh: Sapi Limosin" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light"
                        data-bs-dismiss="modal"
                        onclick="$('#kontrakModal').modal('show')">
                    Batal
                </button>
                <button type="button" class="btn btn-primary px-4" onclick="submitEditKontrak()">
                    <i class="fa fa-save me-1"></i> Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ===== MODAL PILIH JENIS KONTRAK ===== -->
<div class="modal fade" id="pilihJenisKontrakModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                        onclick="$('#kontrakModal').modal('show')"></button>
            </div>
            <div class="modal-body text-center pt-0 pb-4 px-4">
                <div class="mb-3 text-warning"><i class="fas fa-file-signature fs-1"></i></div>
                <h5 class="fw-bold mb-1">Buat Kontrak Tabungan Qurban</h5>
                <p class="text-muted small mb-4">Pilih jenis hewan untuk surat perjanjian</p>
                <div class="row g-3">
                    <div class="col-4">
                        <div class="app-card py-3 px-2" onclick="bukaFormKontrak(1)"
                             style="cursor:pointer;" data-bs-dismiss="modal"
                             data-bs-toggle="modal" data-bs-target="#formKontrakModal">
                            <div class="app-icon mx-auto mb-2" style="width:50px;height:50px;font-size:1.6rem;">
                                🐄
                            </div>
                            <p class="mb-0 fw-bold small">Sapi</p>
                            <span class="badge bg-warning text-dark mt-1" style="font-size:0.65rem;">Type 1</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="app-card py-3 px-2" onclick="bukaFormKontrak(2)"
                             style="cursor:pointer;" data-bs-dismiss="modal"
                             data-bs-toggle="modal" data-bs-target="#formKontrakModal">
                            <div class="app-icon mx-auto mb-2" style="width:50px;height:50px;font-size:1.6rem;">
                                🐑
                            </div>
                            <p class="mb-0 fw-bold small">Domba</p>
                            <span class="badge bg-warning text-dark mt-1" style="font-size:0.65rem;">Type 2</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="app-card py-3 px-2" onclick="bukaFormKontrak(3)"
                             style="cursor:pointer;" data-bs-dismiss="modal"
                             data-bs-toggle="modal" data-bs-target="#formKontrakModal">
                            <div class="app-icon mx-auto mb-2" style="width:50px;height:50px;font-size:1.6rem;">
                                🐐
                            </div>
                            <p class="mb-0 fw-bold small">Kambing</p>
                            <span class="badge bg-warning text-dark mt-1" style="font-size:0.65rem;">Type 3</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--Add Contract Modal-->
<!-- ===== MODAL FORM BUAT KONTRAK ===== -->
<div class="modal fade" id="formKontrakModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <form action="<?= base_url('menu/create_contract') ?>" method="post" id="formKontrak"
              class="modal-content">
            <input type="hidden" name="type_document" id="type_document" value="1">

            <div class="modal-header bg-gradient-primary">
                <div>
                    <h5 class="modal-title fw-bold" id="judulFormKontrak">
                        Form Kontrak Tabungan Qurban Sapi
                    </h5>
                    <span class="badge bg-white text-warning mt-1 small" id="badgeJenisKontrak">
                        🐄 Sapi
                    </span>
                </div>
                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"
                        onclick="$('#pilihJenisKontrakModal').modal('show')"></button>
            </div>

            <div class="modal-body bg-light">

                <!-- TANGGAL -->
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold border-bottom pb-2 mb-3">Tanggal Perjanjian</h6>
                        <div class="row g-3">
                            <div class="col-md-3 col-6">
                                <label class="form-label small">Hari</label>
                                <select class="form-select" name="hari" required>
                                    <?php foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $h): ?>
                                    <option value="<?= $h ?>"><?= $h ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="form-label small">Tanggal</label>
                                <select class="form-select" name="tanggal" required>
                                    <?php for($i=1;$i<=31;$i++): ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="form-label small">Bulan</label>
                                <select class="form-select" name="bulan" required>
                                    <?php foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $b): ?>
                                    <option value="<?= $b ?>"><?= $b ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="form-label small">Tahun</label>
                                <select class="form-select" name="tahun" required>
                                    <?php $cy = date('Y'); for($i=$cy;$i>=$cy-5;$i--): ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- IDENTITAS PIHAK PERTAMA -->
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold border-bottom pb-2 mb-3">
                            Identitas Pihak Pertama (Penabung)
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama"
                                       placeholder="Nama sesuai KTP" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">NIK</label>
                                <input type="text" class="form-control" name="nik"
                                       placeholder="16 digit NIK" maxlength="16" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Alamat Lengkap</label>
                                <textarea class="form-control" name="alamat" rows="2"
                                          placeholder="Alamat sesuai KTP" required></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- JUMLAH HEWAN -->
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold border-bottom pb-2 mb-3" id="labelJumlahHewan">
                            Data Hewan Qurban — <span class="text-warning" id="namaJenisHewan">Sapi</span>
                        </h6>
                        <div class="col-md-4">
                            <label class="form-label small">Jumlah Hewan (ekor)</label>
                            <input type="number" class="form-control" name="jumlah_hewan"
                                   min="1" value="1" required>
                        </div>
                    </div>
                </div>

                <!-- LAMPIRAN / RINCIAN ITEM -->
                <div class="card border-0 shadow-sm mb-0">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold">
                            Rincian <span id="namaHewanLampiran">Sapi</span> Tabungan Qurban
                        </h6>
                        <button type="button" class="btn btn-sm btn-success rounded-pill px-3"
                                id="btnTambahItemKontrak">
                            <i class="fa fa-plus me-1"></i> Tambah Baris
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="tabelItemKontrak">
                                <thead class="table-light" id="theadItemKontrak">
                                    <!-- Diisi JS sesuai jenis -->
                                </thead>
                                <tbody id="tbodyItemKontrak">
                                    <!-- Diisi JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-light"
                        data-bs-dismiss="modal"
                        onclick="$('#pilihJenisKontrakModal').modal('show')">
                    Batal
                </button>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa fa-save me-1"></i> Simpan Kontrak
                </button>
            </div>
        </form>
    </div>
</div>

<footer class="footer mt-5 pb-4 bg-white border-top">
    <div class="container text-center pt-4">
        <p class="mb-0 text-muted small">© 2026 nusaQu - PT Nusa Sentosa Indonesia. All Rights Reserved.</p>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.1/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>


<?php if ($this->session->flashdata('success')): ?>
<script type="text/javascript">
    $(document).ready(function() { toastr.success("<?= $this->session->flashdata('success'); ?>"); });
</script>
<?php endif; ?>

<script>
$(document).ready(function() {
    var tableInv = $('#invoiceTable').DataTable({
        pageLength: 10,
        lengthChange: false,
        order: [[0, 'desc']],
        dom: '<"table-responsive"t><"d-flex flex-column flex-md-row justify-content-between align-items-center mt-3 pt-3 border-top"ip>',
        language: {
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data",
            paginate: { previous: "‹", next: "›" },
            zeroRecords: "Tidak ada invoice ditemukan"
        }
    });
    
    $('#searchInvoice').on('keyup', function() { tableInv.search(this.value).draw(); });
    $('#invoiceModal').on('shown.bs.modal', function () { tableInv.columns.adjust(); });

    var tablePay = $('#paymentTable').DataTable({
        pageLength: 10,
        lengthChange: false,
        order: [[0, 'desc']],
        dom: '<"table-responsive"t><"d-flex flex-column flex-md-row justify-content-between align-items-center mt-3 pt-3 border-top"ip>',
        language: {
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data",
            paginate: { previous: "‹", next: "›" },
            zeroRecords: "Tidak ada pembayaran ditemukan"
        }
    });

    $('#searchPayment').on('keyup', function() { tablePay.search(this.value).draw(); });
    $('#paymentModal').on('shown.bs.modal', function () { tablePay.columns.adjust(); });
});

$(document).ready(function() {
    $('.format-rupiah').on('input', function() {
        var value = $(this).val().replace(/[^0-9]/g, '');
        $(this).val(value.replace(/\B(?=(\d{3})+(?!\d))/g, "."));
    });
    $('form').on('submit', function() {
        $('.format-rupiah').each(function(){ $(this).val($(this).val().replace(/\./g, '')); });
    });
});

function selectCustomer(id, name, phone) {
    document.getElementById('id_customer').value = id;
    document.getElementById('nama_customer').value = name;
    document.getElementById('no_customer').value = phone;
}

function pilih_reseller(id, name, phone) {
    document.getElementById('id_reseller').value = id;
    document.getElementById('nama_reseller').value = name;
    document.getElementById('no_reseller').value = phone;
}

$(document).ready(function() {
    let selectedRow = null; 
    $('#add-product').click(function() {
        var rowCount = $('#product-table-body tr').length + 1;
        var newRow = `
            <tr>
                <td class="text-center">` + rowCount + `</td>
                <td>
                    <div class="input-group input-group-sm">
                        <input type="hidden" class="product-id-input" name="product_id[]">
                        <input type="text" class="form-control bg-white selected-product-input" name="product[]" placeholder="Klik cari ->" readonly>
                        <button class="btn btn-primary item-select" data-bs-toggle="modal" data-bs-target="#productModal" type="button"><i class="fa fa-search"></i></button>
                    </div>
                </td>
                <td><input type="text" class="form-control form-control-sm" name="target_bobot[]" placeholder="Misal 30kg"></td>
                <td><input type="text" class="form-control form-control-sm format-rupiah" name="harga[]" placeholder="Harga"></td>
                <td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm remove-product"><i class="fa fa-trash"></i></button></td>
            </tr>`;
        $('#product-table-body').append(newRow);
    });

    $(document).on('click', '.remove-product', function() {
        $(this).closest('tr').remove();
        $('#product-table-body tr').each(function(index) { $(this).find('td:first').text(index + 1); });
    });

    $(document).on('click', '.item-select', function() { selectedRow = $(this).closest('tr'); });

    window.pilih_produk12 = function(id_product, kode_unik, jenis_produk) {
        if (selectedRow) {
            selectedRow.find('.selected-product-input').val(kode_unik + ' - ' + jenis_produk);
            selectedRow.find('.product-id-input').val(id_product);
        }
        selectedRow = null; 
    };

    document.getElementById('search-product').addEventListener('keyup', function() {
        var search = this.value.toLowerCase();
        document.querySelectorAll('.product-item').forEach(function(item) {
            item.style.display = item.textContent.toLowerCase().includes(search) ? '' : 'none';
        });
    });
});

$(document).ready(function() {
    // 1. Saat Provinsi Dipilih -> Munculkan Kabupaten
    $('#provinsi_dropdown').change(function() {
        var id = $(this).val(); // Ini adalah ID provinsinya (contoh: 32)
        
        if(id) {
            $.ajax({
                url: "<?= base_url('menu/add_ajax_kab/') ?>" + id,
                type: "GET",
                success: function(data) {
                    $('#kabupaten_dropdown').html(data);
                    $('#kecamatan_dropdown').html('<option value="">Pilih Kecamatan</option>');
                    $('#kelurahan_dropdown').html('<option value="">Pilih Kelurahan</option>');
                }
            });
        }
    });

    // 2. Saat Kabupaten Dipilih -> Munculkan Kecamatan
    $('#kabupaten_dropdown').change(function() {
        var id = $(this).val(); // Ini adalah ID kotanya (contoh: 3201)
        
        if(id) {
            $.ajax({
                url: "<?= base_url('menu/add_ajax_kec/') ?>" + id,
                type: "GET",
                success: function(data) {
                    $('#kecamatan_dropdown').html(data);
                    $('#kelurahan_dropdown').html('<option value="">Pilih Kelurahan</option>');
                }
            });
        }
    });

    // 3. Saat Kecamatan Dipilih -> Munculkan Kelurahan
    $('#kecamatan_dropdown').change(function() {
        var id = $(this).val(); // Ini adalah ID kecamatannya
        
        if(id) {
            $.ajax({
                url: "<?= base_url('menu/add_ajax_des/') ?>" + id,
                type: "GET",
                success: function(data) {
                    $('#kelurahan_dropdown').html(data);
                }
            });
        }
    });
});

$(document).ready(function() {
    $('#input_pencarian').on('keyup', function() {
        const query = $(this).val();
        if (query.length >= 2) { 
            $.ajax({
                url: "<?= base_url('menu/cari_customer1') ?>",
                method: "GET",
                data: { query: query },
                success: function(data) {
                    try {
                        const results = JSON.parse(data);
                        let html = '';
                        results.forEach(item => {
                            html += `<div class="suggestion-item" data-id="${item.id_customer}" data-alamat="${item.alamat}">${item.nama_customer}</div>`;
                        });
                        $('#hasil_pencarian').html(html).show();
                    } catch(e){}
                }
            });
        } else { $('#hasil_pencarian').hide(); }
    });

    $(document).on('click', '.suggestion-item', function() {
        $('#id_customer5').val($(this).data('id'));
        // $('#alamat2').val($(this).data('alamat'));
        $('#input_pencarian').val($(this).text().trim());
        $('#hasil_pencarian').hide(); 
    });
});

$(document).ready(function() {
    $('#search-customer').on('keyup', function() {
        var query = $(this).val();
        if (query != '') {
            $.ajax({
                url: "<?= base_url('menu/search') ?>",
                method: "GET",
                data: { query: query },
                success: function(data) {
                    try {
                        var customers = JSON.parse(data);
                        var html = '';
                        if (customers.length > 0) {
                            customers.forEach(function(c) {
                                html += `<div class="suggestion-item-payment" data-id="${c.id_customer}" data-nama="${c.nama_customer}" data-no="${c.no_customer}">
                                    <strong>Kode:</strong> ${c.kode_mitra} | <strong>Nama:</strong> ${c.nama_customer} | <strong>No:</strong> ${c.no_customer}
                                </div>`;
                            });
                        } else {
                            html = '<div class="suggestion-item-payment text-muted">Tidak ada data</div>';
                        }
                        $('#hasil_pencarian_customer').html(html).show();
                    } catch(e) {}
                }
            });
        } else { $('#hasil_pencarian_customer').hide(); }
    });

    $(document).on('click', '.suggestion-item-payment', function() {
        var nama = $(this).data('nama');
        if(nama) {
            $('#search-customer').val(nama);
            $('#id_customer2').val($(this).data('id'));
            $('#nama-customer-display').text(nama);
            $('#no-customer-display').text($(this).data('no'));
            $('#customer-details').show();
        }
        $('#hasil_pencarian_customer').hide();
    });
});

function showAddPaymentModal() {
    $('#paymentModal').modal('hide');
    setTimeout(function() { $('#addPaymentModal').modal('show'); }, 400);
}

document.getElementById("copy").addEventListener("click", function() {
    var copyText = document.getElementById("copytext");
    copyText.select();
    copyText.setSelectionRange(0, 99999); 
    document.execCommand("copy");
    toastr.success('Teks berhasil disalin!');
});

$(document).ready(function() {
    var tableReseller = $('#resellerTable').DataTable({
        pageLength: 10,
        lengthChange: false,
        dom: '<"table-responsive"t><"d-flex flex-column flex-md-row justify-content-between align-items-center mt-3 pt-3 border-top"ip>',
        language: {
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data",
            paginate: { previous: "‹", next: "›" },
            zeroRecords: "Tidak ada reseller yang cocok dengan pencarian"
        }
    });
    
    $('#searchReseller').on('keyup', function() { 
        tableReseller.search(this.value).draw(); 
    });
    
    $('#modal-itemreseller').on('shown.bs.modal', function () { 
        tableReseller.columns.adjust(); 
    });
});

$(document).ready(function() {
    var tableCustomer = $('#customerTable').DataTable({
        pageLength: 10,
        lengthChange: false,
        dom: '<"table-responsive"t><"d-flex flex-column flex-md-row justify-content-between align-items-center mt-3 pt-3 border-top"ip>',
        language: {
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data",
            paginate: { previous: "‹", next: "›" },
            zeroRecords: "Tidak ada customer yang cocok dengan pencarian"
        }
    });
    
    $('#searchCustomer').on('keyup', function() { 
        tableCustomer.search(this.value).draw(); 
    });
    
    $('#modal-item').on('shown.bs.modal', function () { 
        tableCustomer.columns.adjust(); 
    });
});


//Javascript Kontrak
$(document).ready(function () {
    var tableKontrak = $('#kontrakTable').DataTable({
        pageLength: 10,
        lengthChange: false,
        order: [[0, 'asc']],
        columnDefs: [
            { orderable: false, targets: [6] }
        ],
        dom: '<"table-responsive"t><"d-flex flex-column flex-md-row justify-content-between align-items-center mt-3 pt-3 border-top"ip>',
        language: {
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ kontrak",
            infoEmpty: "Tidak ada data",
            paginate: { previous: "‹", next: "›" },
            zeroRecords: "Tidak ada kontrak yang cocok"
        }
    });

    $('#searchKontrak').on('keyup', function () {
        tableKontrak.search(this.value).draw();
    });

    $('#kontrakModal').on('shown.bs.modal', function () {
        tableKontrak.columns.adjust();
    });

    $(document).on('click', '.btn-hapus-kontrak', function () {
        var url = $(this).data('url');
        if (confirm('Yakin ingin menghapus kontrak ini? Tindakan tidak bisa dibatalkan.')) {
            window.location.href = url;
        }
    });
});

//Add Contract
function showBuatKontrakModal() {
    $('#kontrakModal').modal('hide');
    setTimeout(function () {
        $('#pilihJenisKontrakModal').modal('show');
    }, 400);
}

// ===== KONTRAK - BUAT BARU =====

var jenisKontrakAktif = 1;

var configKontrak = {
    1: {
        judul: 'Form Kontrak Tabungan Qurban Sapi 2027',
        badge: '🐄 Sapi',
        namaHewan: 'Sapi',
        thead: `<tr>
            <th width="4%" class="text-center">No</th>
            <th width="35%">Keterangan</th>
            <th width="18%">Bobot</th>
            <th width="12%" class="text-center">Jumlah/ekor</th>
            <th width="20%">Harga (Rp)</th>
            <th width="8%" class="text-center"><i class="fas fa-cog"></i></th>
        </tr>`,
        barisBaru: function(n) {
            return `<tr>
                <td class="text-center">${n}</td>
                <td><input type="text" class="form-control form-control-sm"
                     name="keterangan[]" placeholder="Misal: WL Sapi Simental Cross"></td>
                <td><input type="text" class="form-control form-control-sm"
                     name="target_bobot[]" placeholder="Misal: 650kg"></td>
                <td><input type="number" class="form-control form-control-sm"
                     name="qty[]" value="1" min="1"></td>
                <td><input type="text" class="form-control form-control-sm format-rupiah-kontrak"
                     name="harga[]" placeholder="46.000.000"></td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-item-kontrak">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>`;
        }
    },
    2: {
        judul: 'Form Kontrak Tabungan Qurban Domba 2027',
        badge: '🐑 Domba',
        namaHewan: 'Domba',
        thead: `<tr>
            <th width="4%" class="text-center">No</th>
            <th width="45%">Keterangan</th>
            <th width="25%">Target Bobot</th>
            <th width="15%">Harga (Rp)</th>
            <th width="8%" class="text-center"><i class="fas fa-cog"></i></th>
        </tr>`,
        barisBaru: function(n) {
            return `<tr>
                <td class="text-center">${n}</td>
                <td><input type="text" class="form-control form-control-sm"
                     name="keterangan[]" placeholder="Nama/keterangan domba">
                     <input type="hidden" name="qty[]" value="1"></td>
                <td><input type="text" class="form-control form-control-sm"
                     name="target_bobot[]" placeholder="Misal: 35kg"></td>
                <td><input type="text" class="form-control form-control-sm format-rupiah-kontrak"
                     name="harga[]" placeholder="5.000.000"></td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-item-kontrak">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>`;
        }
    },
    3: {
        judul: 'Form Kontrak Tabungan Qurban Kambing 2027',
        badge: '🐐 Kambing',
        namaHewan: 'Kambing',
        thead: `<tr>
            <th width="4%" class="text-center">No</th>
            <th width="25%">Kode</th>
            <th width="20%">Target Bobot</th>
            <th width="12%" class="text-center">QTY</th>
            <th width="22%">Harga (Rp)</th>
            <th width="8%" class="text-center"><i class="fas fa-cog"></i></th>
        </tr>`,
        barisBaru: function(n) {
            return `<tr>
                <td class="text-center">${n}</td>
                <td><input type="text" class="form-control form-control-sm"
                     name="keterangan[]" placeholder="Kode kambing"></td>
                <td><input type="text" class="form-control form-control-sm"
                     name="target_bobot[]" placeholder="Misal: 30kg"></td>
                <td><input type="number" class="form-control form-control-sm"
                     name="qty[]" value="1" min="1"></td>
                <td><input type="text" class="form-control form-control-sm format-rupiah-kontrak"
                     name="harga[]" placeholder="3.500.000"></td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-item-kontrak">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>`;
        }
    }
};

function bukaFormKontrak(type) {
    jenisKontrakAktif = type;
    var cfg = configKontrak[type];

    document.getElementById('judulFormKontrak').textContent  = cfg.judul;
    document.getElementById('badgeJenisKontrak').textContent = cfg.badge;
    document.getElementById('namaJenisHewan').textContent    = cfg.namaHewan;
    document.getElementById('namaHewanLampiran').textContent = cfg.namaHewan;
    document.getElementById('type_document').value           = type;

    document.getElementById('theadItemKontrak').innerHTML = cfg.thead;
    document.getElementById('tbodyItemKontrak').innerHTML = cfg.barisBaru(1);
}

document.getElementById('btnTambahItemKontrak').addEventListener('click', function() {
    var tbody = document.getElementById('tbodyItemKontrak');
    var rowCount = tbody.querySelectorAll('tr').length + 1;
    var cfg = configKontrak[jenisKontrakAktif];
    tbody.insertAdjacentHTML('beforeend', cfg.barisBaru(rowCount));
});

$(document).on('click', '.remove-item-kontrak', function() {
    $(this).closest('tr').remove();
    $('#tbodyItemKontrak tr').each(function(i) {
        $(this).find('td:first').text(i + 1);
    });
});

$(document).on('input', '.format-rupiah-kontrak', function() {
    var val = $(this).val().replace(/[^0-9]/g, '');
    $(this).val(val.replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
});

$('#formKontrak').on('submit', function() {
    $('.format-rupiah-kontrak').each(function() {
        $(this).val($(this).val().replace(/\./g, ''));
    });
});

$('#formKontrakModal').on('shown.bs.modal', function() {
    if (document.getElementById('theadItemKontrak').innerHTML.trim() === '') {
        bukaFormKontrak(jenisKontrakAktif);
    }
});
</script>
</body>
</html>