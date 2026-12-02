<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tamu - nusaQu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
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
           Section & Card
           ========================================= */
        .section-header {
            background: linear-gradient(135deg, var(--dark-color) 0%, var(--primary-color) 100%);
            padding: 40px 0 60px;
            color: white;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            margin-bottom: -40px;
        }

        .custom-card {
            background-color: #ffffff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0,0,0,0.02);
            position: relative;
            z-index: 2;
        }

        /* =========================================
           Tabel Customization
           ========================================= */
        .table thead th {
            background-color: #f1f5f9;
            color: var(--text-dark);
            font-weight: 600;
            border-bottom: 2px solid #e2e8f0;
            white-space: nowrap;
        }
        .table tbody td {
            vertical-align: middle;
            font-size: 0.95rem;
        }
        .badge {
            font-weight: 600;
            padding: 0.5em 0.8em;
        }
        
        /* DataTables Pagination Kustom */
        .dataTables_wrapper .pagination .page-link { color: var(--primary-color); border: none; }
        .dataTables_wrapper .pagination .page-item.active .page-link { background-color: var(--primary-color); color: #fff; border-radius: 5px;}

        /* Utilities */
        .btn-primary { background-color: var(--primary-color); border: none; }
        .btn-primary:hover { background-color: #b45309; }
        .btn-success { background-color: #059669; border: none; }
        .btn-outline-primary { border-color: var(--primary-color); color: var(--primary-color); }
        .btn-outline-primary:hover { background-color: var(--primary-color); color: white; }

        /* Modal Styles */
        .modal-content {
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        .modal-header {
            background: linear-gradient(135deg, var(--dark-color), var(--primary-color));
            color: white;
            border-bottom: none;
        }
        .modal-header .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }
    </style>
</head>
<body>

<div id="loading" style="display: none; position: fixed; width: 100%; height: 100%; background: rgba(255,255,255,0.8); z-index: 9999; justify-content: center; align-items: center;">
    <div class="spinner-border text-warning" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>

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
                <li class="nav-item"><a class="nav-link fw-semibold" href="<?= base_url('menu/app'); ?>">Beranda</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold text-primary" href="#">Data Tamu</a></li>
            </ul>
        </div>
    </div>
</nav>

<main>
    <section class="section-header">
        <div class="container text-center text-md-start">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="fw-bold mb-2">Riwayat & Data Tamu</h2>
                    <p class="mb-0 opacity-75">Pantau status, jadwal kunjungan, dan tindak lanjut (follow-up) dari seluruh tamu nusaQu.</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a class="btn btn-light text-primary fw-bold rounded-pill px-4 shadow-sm" href="<?= base_url('menu/tambah_tamu'); ?>">
                        <i class="fa fa-plus me-1"></i> Tambah Data Tamu
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="section py-5">
        <div class="container">
            <div class="custom-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle w-100" id="tamuTable">
                        <thead>
                            <tr>
                                <th class="text-center" width="5%">No</th>
                                <!--<th>Tanggal Record</th>-->
                                <!--<th>Kode</th>-->
                                <th>Nama Tamu</th>
                                <th>No. HP</th>
                                <th>Rencana Datang</th>
                                <th>Perihal</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi Update</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; if(isset($formsurvey)) { foreach($formsurvey as $card): ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?= $no++; ?></td>
                                <!--<td><?= date('d M Y', strtotime($card->created_at)); ?></td>-->
                                <!--<td><span class="text-primary fw-semibold"><?= $card->kode_fs; ?></span></td>-->
                                <td class="fw-bold"><?= $card->nama_customer; ?></td>
                                <td>
                                    <?php 
                                        $raw_phone = $card->no_customer;
                                        
                                        $clean_phone = preg_replace('/[^0-9]/', '', $raw_phone);
                                        
                                        if (substr($clean_phone, 0, 1) === '0') {
                                            $formatted_phone = '62' . substr($clean_phone, 1);
                                        } else {
                                            $formatted_phone = $clean_phone;
                                        }
                                    ?>
                                    <a href="https://wa.me/<?= $formatted_phone; ?>" target="_blank" class="text-decoration-none text-success">
                                        <i class="fab fa-whatsapp me-1"></i><?= $card->no_customer; ?>
                                    </a>
                                </td>
                                <td>
                                    <?php if($card->tanggal_fs) { echo date('d M Y', strtotime($card->tanggal_fs)) . " <span class='text-muted small'>(" . $card->jam_fs . ")</span>"; } else { echo "-"; } ?>
                                </td>
                                <td>
                                    <?php  
                                        if ($card->perihal_fs == 1) { echo "Tabungan Qurban"; } 
                                        elseif ($card->perihal_fs == 2) { echo "Kemitraan Sapi"; } 
                                        else { echo "Lainnya"; }
                                    ?>
                                </td>
                                <td class="text-center">  
                                    <?php 
                                        if ($card->status_fs == 0) { echo "<span class='badge bg-warning text-dark'>Berkunjung</span>"; } 
                                        elseif ($card->status_fs == 1) { echo "<span class='badge bg-info text-dark'>Sampai Lokasi</span>"; } 
                                        elseif ($card->status_fs == 2) { echo "<span class='badge bg-success'>Closing / Beli</span>"; }  
                                        elseif ($card->status_fs == 3) { echo "<span class='badge bg-danger'>Belum Beli</span>"; } 
                                    ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($card->status_fs == 2 || $card->status_fs == 3) { ?>
                                        <button class="btn btn-sm btn-light text-muted border rounded-pill" disabled><i class="fa fa-lock me-1"></i> Selesai</button>
                                    <?php } else {  ?>
                                        <button class="btn btn-sm btn-primary rounded-pill btn-edit" data-bs-toggle="modal" data-bs-target="#ModalPen" data-kode="<?= $card->kode_fs; ?>">
                                            <i class="fa fa-pen me-1"></i> Update
                                        </button>
                                    <?php } ?>
                                </td>
                            </tr>
                            <?php endforeach; } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</main>

<div class="modal fade" id="ModalPen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="<?= base_url('menu/updateformsurvey'); ?>" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fas fa-clipboard-check me-2"></i> Update Status Tamu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light">
                <input type="hidden" name="kode_fs" id="kode_fs_modal">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kelanjutan Kunjungan</label>
                    <select name="status_fs" class="form-select border-primary" required>
                        <option value="">-- Pilih Hasil Akhir --</option>
                        <option value="2">Closing / Beli Produk</option>
                        <option value="3">Belum Membeli (Cancel/Pending)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Catatan / Keterangan</label>
                    <textarea name="catatan_updatefs" class="form-control" rows="3" placeholder="Masukkan detail tambahan terkait kunjungan ini..."></textarea>
                </div>

                <div class="mb-2">
                    <label class="form-label fw-semibold">Foto Bukti / Dokumentasi (Opsional)</label>
                    <input type="file" class="form-control" name="fotobeli_fs" accept="image/*">
                    <small class="text-muted">Gunakan foto transaksi jika statusnya "Beli".</small>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary px-4"><i class="fa fa-save me-1"></i> Simpan Update</button>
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
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        // Inisialisasi DataTables untuk tabel tamu
        $('#tamuTable').DataTable({
            pageLength: 10,
            lengthChange: false, // Menyembunyikan opsi "Show 10/25/50 entries" agar simpel
            responsive: true,
            language: {
                search: "Cari Data:",
                searchPlaceholder: "Nama, No HP, dll...",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ tamu",
                infoEmpty: "Tidak ada data tamu",
                paginate: {
                    previous: "‹",
                    next: "›"
                },
                zeroRecords: "Pencarian tidak menemukan hasil."
            },
            // Penyesuaian DOM agar search box lebih rapi (bawaan bootstrap)
            dom: '<"d-flex flex-column flex-md-row justify-content-between align-items-center mb-3"f>rt<"d-flex flex-column flex-md-row justify-content-between align-items-center mt-3 pt-3 border-top"ip>'
        });

        // Lempar data ke dalam modal saat tombol update di-klik
        $(document).on('click', '.btn-edit', function () {
            var kode_fs = $(this).data('kode');
            $('#kode_fs_modal').val(kode_fs);
        });
    });

    // Contoh script SweetAlert Delete (Jika tombol hapus suatu saat diaktifkan kembali)
    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah kamu yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                var deleteForm = document.createElement('form');
                deleteForm.method = 'POST';
                deleteForm.action = "<?= base_url('menu/delete/'); ?>" + encodeURIComponent(id);
                document.body.appendChild(deleteForm);
                deleteForm.submit();
            }
        });
    }
</script>

</body>
</html>