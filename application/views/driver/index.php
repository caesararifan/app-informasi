<style>
    body { background-color: #f8f9fa; }
    .nusaqu-text { color: #FBB600; }
    .nusaqu-bg { background-color: #FBB600; color: white; }
    .nusaqu-btn { background-color: #FBB600; color: white; border-radius: 12px; font-weight: 600; transition: 0.3s; }
    .nusaqu-btn:hover { background-color: #e0a300; color: white; }
    .card-custom { border-radius: 15px; border: none; transition: transform 0.2s; }
    .card-custom:hover { transform: translateY(-3px); }
    .stat-card { background: white; border-radius: 15px; border-bottom: 4px solid #FBB600; }
    .badge-custom { border-radius: 8px; padding: 0.5em 0.8em; font-weight: 500; }
</style>

<div class="container pb-5 mb-5 mt-4">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">

            <div class="row align-items-center mb-4 px-2">
                <div class="col-3 col-sm-2 text-center">
                    <img class="img-fluid" src="<?= base_url('assets/img/logo.png'); ?>" alt="Logo NusaQu">
                </div>
                <div class="col-9 col-sm-10">
                    <p class="text-muted small mb-0">Welcome back,</p>
                    <h5 class="font-weight-bold mb-0" style="color:#C15C30;">
                        <?php if ($this->session->userdata('no_driver') == null) : ?>
                            <a href="<?= base_url('auth'); ?>" class="btn btn-sm btn-success mt-1" style="border-radius: 10px;">Login Sekarang</a>
                        <?php else : ?>
                            <?= $driver['nama_driver']; ?>
                        <?php endif; ?>
                    </h5>
                </div>
            </div>

            <a href="<?= base_url('driver/riwayat'); ?>" style="text-decoration:none;">
                <div class="row mb-4">
                    <div class="col-6 pr-2">
                        <div class="stat-card shadow-sm p-3 text-center h-100">
                            <i class="fas fa-route text-black-50 mb-2" style="font-size: 24px;"></i>
                            <p class="text-black-50 small mb-1">Surat Jalan</p>
                            <h4 class="font-weight-bold text-dark mb-0"><?= $jmlsj; ?> <span class="text-xs text-muted">Surat</span></h4>
                        </div>
                    </div>
                    <div class="col-6 pl-2">
                        <div class="stat-card shadow-sm p-3 text-center h-100">
                            <i class="fas fa-truck-loading text-black-50 mb-2" style="font-size: 24px;"></i>
                            <p class="text-black-50 small mb-1">Sapi Dikirim</p>
                            <h4 class="font-weight-bold text-dark mb-0"><?= $jmlsapisj; ?> <span class="text-xs text-muted">Ekor</span></h4>
                        </div>
                    </div>
                </div>
            </a>

            <div class="d-flex justify-content-between align-items-center mb-3 px-2">
                <h6 class="font-weight-bold text-dark mb-0">Daftar Pengiriman</h6>
            </div>

            <div class="row">
                <?php if ($pengiriman == null) : ?>
                    <div class="col-12 text-center mt-4 mb-5">
                        <i class="fas fa-box-open text-black-25 mb-3" style="font-size: 40px; color:#ddd;"></i>
                        <h6 class="text-black-50 font-weight-bold">Belum Ada Surat Jalan</h6>
                        <p class="text-black-50 small">Jika ada kendala mengenai pengiriman harap langsung hubungi Customer Service.</p>
                    </div>
                <?php else : ?>
                    <?php foreach($pengiriman as $rows) : ?>
                        <div class="col-12 mb-3">
                            <div class="card card-custom shadow-sm">
                                <div class="card-body p-4">
                                    
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <span class="text-xs text-black-50 d-block">Kode Surat Jalan</span>
                                            <h5 class="nusaqu-text font-weight-bold mb-0"><?= $rows->kode_suratjalan; ?></h5>
                                        </div>
                                        <div class="text-right">
                                            <?php 
                                                if ($rows->statussj == 1) {
                                                    echo "<span class='badge badge-primary badge-custom'>Persiapan Dikirim</span>";
                                                } else if ($rows->statussj == 2) {
                                                    echo "<span class='badge badge-info badge-custom'>Proses Dikirim</span>";
                                                } else if ($rows->statussj == 3) {
                                                    echo "<span class='badge badge-success badge-custom'>Terkirim</span>";
                                                } else {
                                                    echo "<span class='badge badge-warning text-dark badge-custom'>Ada Surat Jalan</span>";
                                                } 
                                            ?>
                                        </div>
                                    </div>

                                    <hr class="mt-2 mb-3">

                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <span class="text-xs text-black-50 d-block"><i class="far fa-calendar-alt mr-1"></i>Hari Kirim</span>
                                            <span class="font-weight-bold text-dark">
                                                <?php 
                                                    if ($rows->srtgl_kirim == 1) echo "H-7";
                                                    elseif ($rows->srtgl_kirim == 2) echo "H-6";
                                                    elseif ($rows->srtgl_kirim == 3) echo "H-5";
                                                    elseif ($rows->srtgl_kirim == 4) echo "H-4";
                                                    elseif ($rows->srtgl_kirim == 5) echo "H-3";
                                                    elseif ($rows->srtgl_kirim == 6) echo "H-2";
                                                    elseif ($rows->srtgl_kirim == 7) echo "H-1";
                                                    elseif ($rows->srtgl_kirim == 8) echo "H";
                                                    elseif ($rows->srtgl_kirim == 9) echo "H+1";
                                                    elseif ($rows->srtgl_kirim == 10) echo "H+2";
                                                    elseif ($rows->srtgl_kirim == 11) echo "H+3";
                                                    elseif ($rows->srtgl_kirim == 12) echo "H+4";
                                                    elseif ($rows->srtgl_kirim == 13) echo "H+5";
                                                    elseif ($rows->srtgl_kirim == 14) echo "H+6";
                                                    elseif ($rows->srtgl_kirim == 15) echo "H+7";
                                                    else echo "Pilih Hari";
                                                ?>
                                            </span>
                                        </div>
                                        <div class="col-6 text-right">
                                            <span class="text-xs text-black-50 d-block"><i class="far fa-clock mr-1"></i>Sesi Kirim</span>
                                            <span class="font-weight-bold text-dark">
                                                <?php  
                                                    if ($rows->srsesi_kirim == 1) echo "Sesi 1";
                                                    elseif ($rows->srsesi_kirim == 2) echo "Sesi 2";
                                                    else echo "Pilih Sesi"; 
                                                ?>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <a href="<?= base_url('driver/pengiriman/' . $rows->kode_suratjalan); ?>" class="btn btn-block nusaqu-btn py-2">
                                                <i class="fas fa-external-link-alt mr-2"></i> Lihat Detail
                                            </a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
        </div>
    </div>
</div>