<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        <a href="<?= base_url('admin/data_agen'); ?>" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-5 col-xl-4 mb-4">
            <div class="card shadow border-left-primary h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Profil Agen</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="rounded-circle bg-primary text-white d-inline-flex justify-content-center align-items-center" style="width: 80px; height: 80px; font-size: 30px;">
                            <?= strtoupper(substr($agen->nama_reseller, 0, 1)); ?>
                        </div>
                        <h5 class="mt-3 font-weight-bold text-dark"><?= $agen->nama_reseller; ?></h5>
                        <span class="badge badge-success px-3 py-2"><?= $agen->kode_reseller; ?></span>
                    </div>

                    <ul class="list-group list-group-flush text-sm">
                        <li class="list-group-item px-0">
                            <b>Status Akun:</b> <span class="float-right badge <?= ($agen->status_akun == 1) ? 'badge-warning' : 'badge-primary'; ?>"><?= ($agen->status_akun == 1) ? 'Pending' : 'Aktif'; ?></span>
                        </li>
                        <li class="list-group-item px-0">
                            <b>Tgl Gabung:</b> <span class="float-right"><?= date('d M Y', strtotime($agen->tgl_gabung)); ?></span>
                        </li>
                        <li class="list-group-item px-0">
                            <b>No WA:</b> <span class="float-right"><?= $agen->no_reseller; ?></span>
                        </li>
                        <li class="list-group-item px-0">
                            <b>Email:</b> <span class="float-right"><?= $agen->email_reseller; ?></span>
                        </li>
                        <li class="list-group-item px-0">
                            <b>Profesi:</b> <span class="float-right text-muted"><?= empty($agen->profesi) ? '-' : $agen->profesi; ?></span>
                        </li>
                        <li class="list-group-item px-0">
                            <b>Rencana Jualan:</b> <span class="float-right text-muted"><?= empty($agen->rencana) ? '-' : $agen->rencana; ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-7 col-xl-8 mb-4">
            <div class="row">
                <div class="col-md-12 mb-4">
                    <div class="card shadow border-left-success">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-success">Informasi Pencairan Komisi (Bank)</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-4 mb-2">
                                    <div class="text-xs font-weight-bold text-uppercase mb-1">Nama Bank</div>
                                    <div class="h6 mb-0 font-weight-bold text-gray-800"><?= empty($agen->bank_reseller) ? '-' : $agen->bank_reseller; ?></div>
                                </div>
                                <div class="col-sm-4 mb-2">
                                    <div class="text-xs font-weight-bold text-uppercase mb-1">No. Rekening</div>
                                    <div class="h6 mb-0 font-weight-bold text-gray-800"><?= empty($agen->no_rekening) ? '-' : $agen->no_rekening; ?></div>
                                </div>
                                <div class="col-sm-4 mb-2">
                                    <div class="text-xs font-weight-bold text-uppercase mb-1">Atas Nama</div>
                                    <div class="h6 mb-0 font-weight-bold text-gray-800"><?= empty($agen->nama_rekening) ? '-' : $agen->nama_rekening; ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="card shadow border-left-info">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-info">Alamat & Kuesioner</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="text-xs font-weight-bold text-uppercase mb-1">Alamat Lengkap:</div>
                                <div class="text-gray-800 text-sm"><?= empty($agen->alamat_reseller) ? '-' : nl2br($agen->alamat_reseller); ?></div>
                            </div>
                            <div class="row text-sm">
                                <div class="col-sm-6 mb-2">
                                    <b>Punya Peternakan?</b><br>
                                    <span class="text-muted"><?= empty($agen->kandang) ? '-' : $agen->kandang; ?></span>
                                </div>
                                <div class="col-sm-6 mb-2">
                                    <b>Minat Mitra Bisnis?</b><br>
                                    <span class="text-muted"><?= empty($agen->mitrabisnis) ? '-' : $agen->mitrabisnis; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4 border-bottom-primary">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Reseller dari Agen Ini (Total: <?= count($downline); ?>)</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="table_downline" class="table table-bordered table-hover text-sm" width="100%" cellspacing="0">
                            <thead class="bg-light text-dark text-center">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Kode Reseller</th>
                                    <th>Nama Reseller</th>
                                    <th>Kontak</th>
                                    <th>Tgl Gabung</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php    
                                $no = 0;  
                                foreach($downline as $d){ 
                                $no++;
                                ?>
                                    <tr>
                                        <td class="text-center align-middle"><?= $no; ?></td>
                                        <td class="text-center align-middle">
                                            <span class="badge badge-success px-2 py-1"><?= $d->kode_reseller ?></span>
                                        </td>
                                        <td class="align-middle font-weight-bold text-dark"><?= $d->nama_reseller ?></td>
                                        <td class="align-middle">
                                            <div class="mb-1"><i class="fas fa-phone-alt text-success mr-1"></i> <?= $d->no_reseller ?></div>
                                            <div class="text-muted" style="font-size: 12px;"><i class="fas fa-envelope text-secondary mr-1"></i> <?= $d->email_reseller ?></div>
                                        </td>
                                        <td class="text-center align-middle"><?= date('d M Y', strtotime($d->tgl_gabung)); ?></td>
                                        <td class="text-center align-middle">
                                            <?php if($d->status_akun == 1): ?>
                                                <span class="badge badge-warning">Pending</span>
                                            <?php else: ?>
                                                <span class="badge badge-primary">Aktif</span>
                                            <?php endif; ?>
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