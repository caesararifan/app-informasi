<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
    </div>

    <div class="px-2">
        <?= $this->session->flashdata('message'); ?>
    </div>

    <div class="row">
        <div class="col-xl col-lg">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Agen</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="table1" class="table table-bordered table-hover text-sm" width="100%" cellspacing="0">
                            <thead class="bg-light text-dark text-center">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Profil Agen</th>
                                    <th>Kontak</th>
                                    <th>Status</th>
                                    <th>Tgl Gabung</th>
                                    <th>Total Reseller</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php    
                                $count = 0;  
                                foreach($referrers as $rows){ 
                                $count++;
                                ?>
                                    <tr>
                                        <td class="text-center align-middle"><?= $count; ?></td>
                                        
                                        <td class="align-middle">
                                            <span class="font-weight-bold text-dark d-block"><?= $rows->nama_reseller ?></span>
                                            <span class="badge badge-success px-2 py-1 mt-1"><?= $rows->kode_reseller ?></span>
                                        </td>
                                        
                                        <td class="align-middle">
                                            <span class="d-block mb-1"><i class="fas fa-phone-alt text-success mr-1"></i> <?= $rows->no_reseller ?></span>
                                            <span class="d-block text-muted" style="font-size: 12px;"><i class="fas fa-envelope text-secondary mr-1"></i> <?= $rows->email_reseller ?></span>
                                        </td>
                                        
                                        <td class="text-center align-middle">
                                            <?php if($rows->status_akun == 1): ?>
                                                <span class="badge badge-primary">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge badge-warning">Pending</span>
                                            <?php endif; ?>
                                        </td>
                                        
                                        <td class="text-center align-middle">
                                            <?= date('d M Y', strtotime($rows->tgl_gabung)); ?>
                                        </td>

                                        <td class="text-center align-middle">
                                            <span class="badge badge-info p-2" style="font-size: 14px;">
                                                <i class="fas fa-users mr-1"></i> <?= $rows->total_downline ?> Orang
                                            </span>
                                        </td>
                                        
                                        <td class="text-center align-middle">
                                            <a href="<?= base_url('admin/detail_agen/'.$rows->id_reseller) ?>" class="btn btn-sm btn-primary mb-1" title="Lihat Detail">
                                                <i class="fas fa-info-circle"></i> Detail
                                            </a>
                                            <br>
                                            <a href="#" data-toggle="modal" data-target="#ModalDelete" data-id="<?= $rows->id_reseller ?>" class="btn btn-sm btn-danger btn-hapus">
                                                <i class="fas fa-trash"></i> Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="ModalDelete" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="exampleModalLabel">Konfirmasi Hapus</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('admin/delete_agen') ?>" method="POST">
                <div class="modal-body">
                    <div class="alert alert-warning text-dark">
                        <b>Peringatan:</b> Anda yakin ingin menghapus data Agen ini? <br><br>
                        <i>*Reseller yang terdaftar di bawahnya tidak akan ikut terhapus, namun status agen mereka akan dikosongkan.</i>
                    </div>
                    <input type="hidden" name="id_reseller" id="id_delete_input" value="">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Hapus Upline</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Tangkap klik pada body/tabel khusus elemen dengan class .btn-hapus
        $(document).on('click', '.btn-hapus', function() {
            // Ambil data-id dari tombol yang diklik
            const idReseller = $(this).data('id');
            // Masukkan id ke dalam input hidden di modal
            $('#id_delete_input').val(idReseller);
        });
    });
</script>