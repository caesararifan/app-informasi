<style>
    .dataTables_filter {
        text-align: right;
    }
    .dataTables_filter input {
        width: 150px;
        display: inline-block;
        border-radius: 8px;
        border: 1px solid #ddd;
        padding: 4px 10px;
    }
    .dataTables_length {
        display: none;
    }
    .reseller-card {
        border-radius: 12px;
        border: 1px solid #f0f0f0;
        background: #fafafa;
        margin-bottom: 12px;
        transition: all 0.3s ease;
    }
    .reseller-card:hover {
        background: #fff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        border-color: #ddd;
    }
    table.dataTable thead {
        display: none;
    }
    table.dataTable tbody td {
        border: none !important;
        padding: 0 !important;
    }
    table.dataTable tbody tr {
        background-color: transparent !important;
    }
</style>

<div class="container-fluid pt-3" style="max-width:600px; margin-bottom:100px;">
    
    <div class="row mb-3 px-2">
        <div class="col">
            <h4 class="text-dark"><b>List Reseller</b></h4>
            <p class="text-muted text-sm" style="font-size: 13px;">Data reseller yang mendaftar melalui link referral Anda.</p>
        </div>
    </div>

    <div class="px-2">
        <?= $this->session->flashdata('message'); ?>
    </div>

    <div class="row">
        <div class="col">
            <div style="background:white; border-radius:15px;" class="px-2 py-3">
                
                <table class="table" id="tabelReseller" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($daftar_reseller)): ?>
                            <?php foreach ($daftar_reseller as $r) : ?>
                            <tr>
                                <td>
                                    <div class="reseller-card p-3 shadow-sm">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge badge-success px-2 py-1"><?= $r['kode_reseller']; ?></span>
                                            
                                            <?php if($r['status_akun'] == 2): ?>
                                                <span class="badge badge-primary">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge badge-warning">Pending</span>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <h5 class="font-weight-bold text-dark mb-1" style="font-size: 16px;"><?= $r['nama_reseller']; ?></h5>
                                        
                                        <div class="mt-2 text-muted" style="font-size: 13px;">
                                            <div class="mb-1"><i style="color:orange; width: 20px;" class="fas fa-phone-alt text-center"></i> <?= $r['no_reseller']; ?></div>
                                            <div class="mb-1"><i style="color:orange; width: 20px;" class="fas fa-envelope text-center"></i> <?= $r['email_reseller']; ?></div>
                                            <div><i style="color:orange; width: 20px;" class="fas fa-calendar-alt text-center"></i> Bergabung: <?= date('d M Y', strtotime($r['tgl_gabung'])); ?></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
                
                <hr style="margin-top: -10px;">
                <div class="text-center mt-3 mb-2">
                    <a href="<?= base_url('reseller'); ?>" class="btn btn-secondary btn-sm px-4 py-2" style="border-radius: 10px;">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>

<script>
    $(document).ready(function() {
        $('#tabelReseller').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json",
                "search": "",
                "searchPlaceholder": "Cari nama..."
            },
            "pageLength": 5,
            "ordering": false,
            "info": true,
            "bLengthChange": false
        });
        
        $('.dataTables_filter input').addClass('form-control form-control-sm');
    });
</script>