<style>
    body { background-color: #f8f9fa; }
    .nusaqu-text { color: #FBB600; }
    .nusaqu-bg { background-color: #FBB600; color: white; }
    .nusaqu-btn-outline { border: 2px solid #FBB600; color: #FBB600; border-radius: 12px; font-weight: 600; background: transparent; transition: 0.3s; }
    .nusaqu-btn-outline:hover { background-color: #FBB600; color: white; }
    .card-custom { border-radius: 15px; border: none; transition: transform 0.2s; }
    .card-custom:hover { transform: translateY(-3px); }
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
                    <p class="text-muted small mb-0">Riwayat Perjalanan,</p>
                    <h5 class="font-weight-bold mb-0" style="color:#C15C30;">
                        <?php if ($this->session->userdata('no_driver') == null) : ?>
                            <a href="<?= base_url('auth'); ?>" class="btn btn-sm btn-success mt-1" style="border-radius: 10px;">Login Sekarang</a>
                        <?php else : ?>
                            <?= $driver['nama_driver']; ?>
                        <?php endif; ?>
                    </h5>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3 px-2">
                <h6 class="font-weight-bold text-dark mb-0"><i class="fas fa-history mr-2 text-black-50"></i>Riwayat Pengiriman Selesai</h6>
            </div>

            <div class="row">
                <?php if ($pengirimanselesai == null) : ?>
                    <div class="col-12 text-center mt-5 mb-5">
                        <i class="fas fa-clipboard-check text-black-25 mb-3" style="font-size: 50px; color:#ddd;"></i>
                        <h6 class="text-black-50 font-weight-bold">Belum Ada Riwayat</h6>
                        <p class="text-black-50 small">Anda belum menyelesaikan pengiriman apapun. Tetap semangat!</p>
                    </div>
                <?php else : ?>
                    <?php foreach($pengirimanselesai as $rows) : ?>
                        <div class="col-12 mb-3">
                            <div class="card card-custom shadow-sm">
                                <div class="card-body p-4">
                                    
                                    <div class="d-flex justify-content-between align-items-start mb-3 border-bottom pb-3">
                                        <div>
                                            <span class="text-xs text-black-50 d-block">Kode Surat Jalan</span>
                                            <h5 class="nusaqu-text font-weight-bold mb-0"><?= $rows->kode_suratjalan; ?></h5>
                                        </div>
                                        <div class="text-right">
                                            <?php 
                                                if ($rows->statussj == 1) {
                                                    echo "<span class='badge badge-primary badge-custom'>Persiapan</span>";
                                                } else if ($rows->statussj == 2) {
                                                    echo "<span class='badge badge-info badge-custom'>Proses Dikirim</span>";
                                                } else if ($rows->statussj == 3) {
                                                    echo "<span class='badge badge-success badge-custom'><i class='fas fa-check-circle mr-1'></i>Terkirim</span>";
                                                } else {
                                                    echo "<span class='badge badge-warning text-dark badge-custom'>Ada Surat</span>";
                                                } 
                                            ?>
                                        </div>
                                    </div>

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
                                                    elseif ($rows->srtgl_kirim == 8) echo "Hari H";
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
                                            <a href="<?= base_url('driver/pengiriman/' . $rows->kode_suratjalan); ?>" class="btn btn-block nusaqu-btn-outline py-2">
                                                <i class="fas fa-file-alt mr-2"></i> Cek Detail Kembali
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