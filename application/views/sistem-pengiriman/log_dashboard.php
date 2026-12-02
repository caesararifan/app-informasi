<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WA Command Center - nusaQu</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- DataTables Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .navbar-custom { background-color: #2e7d32; padding: 15px 0; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .navbar-brand { font-weight: 800; font-size: 24px; color: #fff !important; }
        .navbar-brand span { color: #fdd835; }
        
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        
        table.dataTable tbody tr:hover { background-color: #f1f8e9 !important; }
        .page-item.active .page-link { background-color: #2e7d32; border-color: #2e7d32; }
        .page-link { color: #2e7d32; }
        
        .modal-header-custom { background-color: #2e7d32; color: white; border-top-left-radius: 15px; border-top-right-radius: 15px; }
    </style>
</head>
<body>

<!-- Navbar Terpisah -->
<nav class="navbar navbar-expand-lg navbar-custom mb-4 sticky-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="#"><i class="fab fa-whatsapp me-2"></i>nusa<span>Qu</span> WA Center</a>
        
        <div class="d-flex align-items-center">
            <span class="text-white me-3 d-none d-md-block"><i class="fas fa-user-circle me-1"></i> <?= $this->session->userdata('logwa_username'); ?></span>
            <a href="<?= site_url('lognotifikasi/logout'); ?>" class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </a>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container-fluid px-4 pb-5">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Live Log Tracking</h4>
            <p class="text-muted mb-0 small">Pantau status pengiriman notifikasi WhatsApp secara real-time.</p>
        </div>
        <div>
            <button class="btn btn-outline-success bg-white rounded-pill shadow-sm px-4 fw-bold" onclick="reloadTable()">
                <i class="fas fa-sync-alt me-2"></i>Refresh Tabel
            </button>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="card card-custom">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table id="table-wa-log" class="table align-middle" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center text-muted">No</th>
                            <th width="15%" class="text-muted">Waktu</th>
                            <th width="15%" class="text-muted">Kategori</th>
                            <th width="15%" class="text-muted">No. WA</th>
                            <th width="30%" class="text-muted">Potongan Pesan</th>
                            <th width="15%" class="text-center text-muted">Status</th>
                            <th width="5%" class="text-center text-muted">View</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- AJAX Load -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Baca Pesan -->
<div class="modal fade" id="modalLihatPesan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 15px; border:none;">
            <div class="modal-header modal-header-custom p-4">
                <h5 class="modal-title fw-bold"><i class="fas fa-envelope-open-text me-2"></i> Detail Teks Pesan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                    <div class="bg-light rounded-circle p-3 me-3 text-success">
                        <i class="fab fa-whatsapp fa-2x"></i>
                    </div>
                    <div>
                        <p class="mb-0 text-muted small">Penerima:</p>
                        <h5 class="mb-0 fw-bold text-dark" id="detail-no-tujuan"></h5>
                    </div>
                </div>
                
                <p class="text-muted small fw-bold mb-2">Isi Pesan Sistem:</p>
                <div class="p-3 bg-light rounded-3" style="white-space: pre-wrap; font-family: 'Segoe UI', sans-serif; font-size: 14px; color:#333; line-height: 1.6;" id="detail-isi-pesan">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
    var table;
    $(document).ready(function() {
        table = $('#table-wa-log').DataTable({ 
            "processing": true, 
            "serverSide": true, 
            "order": [], 
            "language": {
                "search": "<i class='fas fa-search text-muted'></i>",
                "searchPlaceholder": "Cari Nomor / Kategori...",
                "lengthMenu": "_MENU_ baris per halaman"
            },
            "ajax": {
                "url": "<?php echo site_url('lognotifikasi/ajax_list')?>",
                "type": "POST"
            },
            "columnDefs": [
                { "targets": [ 0, 6 ], "orderable": false, "className": "text-center" },
                { "targets": [ 5 ], "className": "text-center" }
            ],
        });

        // Styling search input DataTables agar lebih modern
        $('.dataTables_filter input').addClass('form-control form-control-sm rounded-pill px-3').css('display', 'inline-block').css('width', 'auto');
        
        // Auto Refresh tiap 20 Detik
        setInterval(function(){
            table.ajax.reload(null, false);
        }, 20000);
    });

    function reloadTable() { table.ajax.reload(null, false); }

    function lihatPesan(no_tujuan, pesan_encoded) {
        var isi_pesan = decodeURIComponent(pesan_encoded);
        $('#detail-no-tujuan').text(no_tujuan);
        $('#detail-isi-pesan').text(isi_pesan);
        $('#modalLihatPesan').modal('show');
    }
</script>

</body>
</html>