<div class="container-fluid mt-3 text-center" style="line-height:15px;max-width:600px;" >
    <div class="row">
        <div class="col-3">
            <img style="width:100%;" class="img-fluid" src="<?= base_url('assets/img/logo.png'); ?>">
        </div>
        <div class="col-9 text-left align-items-center d-flex">

            <span class="text-xs d-inline text-black-50">
            <b style="color:#C15C30;" class="h4"><?= $title; ?></b></span>

        </div>
    </div>
</div>

    <?php
        
        $menu = $this->uri->segment(3);
        $query = $this->db->get_where('alamat_produk', ['id_product' => $menu])->row_array();

        ?>
    <!-- Begin Page Content -->
    <div class="container-fluid mt-3" style="max-width:600px;margin-bottom:100px;">

    <div class="row mt-4 mb-2">
        <div class="col">
            <div class="alert alert-success">
                <div class="row">
                    <div class="col">
                        <strong>Status</strong>

                        <?php 
                     
                            $querystatus = "SELECT *
                                    FROM `surat_jalan` JOIN `item_suratjalan`
                                    ON `surat_jalan`.`kode_suratjalan` = `item_suratjalan`.`kode_suratjalan`
                                WHERE `item_suratjalan`.`id_product` = $menu
                                ";

                            $status1 = $this->db->query($querystatus)->row_array();
                            $status = $this->db->query($querystatus)->row_array();

                          

                            if ($status1 == null) {

                                echo "Belum Ada Surat jalan";

                            } else {

                                if ($status1['status'] == 1) {
                                    
                                    echo "Persiapan Dikirim";

                                } else if ($status1['status'] == 2) {

                                    echo "Sudah Dikirim";

                                } else if ($status1['status'] == 3) {

                                    echo "Terkirim";

                                } else {
                                    
                                    echo "Sudah Ada Surat jalan";
                                }
                               

                            }

                        ?>

                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <hr class="my-2"> 
                    </div>
                </div>
                <div class="row">
                    <div class="col-9">
                        <strong>Surat jalan</strong>
                        
                        

                        <?php

                        if ($status == null) {

                            echo "Belum Ada";
                            
                        } else if ($status['kode_suratjalan'] == null) {


                            echo "Belum Ada";

                        } else {

                            echo $status['kode_suratjalan'];

                        }

                         ?>
                    </div>
                    <div class="col-3 text-right">
                        Lihat
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <hr class="my-2"> 
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                    <strong>No Urut</strong>
                      Ke <?php

                        if ($status == null) {

                            echo "Belum Ada";
                            
                        } else if ($status['no_urut'] == null) {


                            echo "Belum Ada";

                        } else {

                            echo $status['no_urut'];

                        }

                         ?>
                    </div>
                </div>
              
              
            </div>
        </div>
    </div>
       
    <!-- <div class="row">
    <div class="col">
                <div style="border-radius:15px;" class="card shadow">
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    Informasi Pengiriman
                </div>
                <div class="card-body">

                            <div class="row">
                                <div class="col">
                                    <span class="text-black-50 text-xs">Surat Jalan</span>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                Belum Ada
                                </div>
                            </div>

                            <div class="row mt-1">
                                <div class="col">
                                    <span class="text-black-50 text-xs">Driver</span>
                                </div>
                                <div class="col">
                                    <span class="text-black-50 text-xs"></span>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-3 bg-waring">
                                 <img style="width:100%;" class="img-fluid" src="<?= base_url('assets/img/logo.png'); ?>">
                                </div>
                                <div class="col-9">
                                    <span>Reza Widyanto</span><br>
                                    <span>0895370034382</span>
                                </div>
                            </div>

                
                
                           
                </div>                         
                </div>
            </div>
        </div> -->
        <?php
        
        $menu = $this->uri->segment(3);
        $query = $this->db->get_where('alamat_produk', ['id_product' => $menu])->row_array();

        ?>
        

       
        
        <!-- Content Row -->
        <div class="row">
        
            
            <div class="col mt-3">
                <div class="card shadow-sm border-0" style="border-radius:18px; overflow:hidden;">
                    <div class="card-header border-0 pb-0 bg-white pt-4 px-4">
                        <h5 class="fw-bold" style="color: #d97706;"><i class="fas fa-route me-2"></i> Detail Pengiriman</h5>
                        <p class="text-muted small mb-0">Pantau perjalanan hewan qurban anda.</p>
                        <hr style="border-color: #e2e8f0; border-width: 2px;">
                    </div>
                    
                    <div class="card-body px-4 pt-2 pb-4">

                        <style>
                            .timeline-modern { position: relative; padding-left: 35px; margin-top: 10px; }
                            .timeline-modern::before { content: ''; position: absolute; left: 15px; top: 5px; bottom: 20px; width: 3px; background: #e2e8f0; border-radius: 3px; }
                            .tl-item { position: relative; margin-bottom: 25px; }
                            .tl-item:last-child { margin-bottom: 0; }
                            .tl-icon { position: absolute; left: -35px; top: 0; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; color: #fff; border: 4px solid #fff; z-index: 2; box-shadow: 0 0 0 1px #e2e8f0; transition: all 0.3s; }
                            .tl-icon.pending { background: #cbd5e1; }
                            .tl-icon.active { background: #f59e0b; box-shadow: 0 0 0 2px #f59e0b; }
                            .tl-icon.success { background: #10b981; box-shadow: 0 0 0 2px #10b981; }
                            .tl-content { background: #f8fafc; border: 1px solid #f1f5f9; padding: 15px; border-radius: 14px; box-shadow: 0 2px 10px rgba(0,0,0,0.02); }
                            .tl-content.inactive { opacity: 0.6; }
                            .driver-card { display: flex; align-items: center; gap: 12px; background: #fff; padding: 10px; border-radius: 10px; border: 1px solid #e2e8f0; margin-top: 10px; }
                            .driver-img { width: 45px; height: 45px; border-radius: 50%; object-fit: cover; }
                            
                            .timeline-modern { position: relative; padding-left: 35px; margin-top: 10px; }
                            .timeline-modern::before { content: ''; position: absolute; left: 15px; top: 5px; bottom: 20px; width: 3px; background: #e2e8f0; border-radius: 3px; }
                            .tl-item { position: relative; margin-bottom: 25px; }
                            .tl-item:last-child { margin-bottom: 0; }
                            
                            .tl-icon { 
                                position: absolute; left: -35px; top: 0; width: 32px; height: 32px; 
                                border-radius: 50%; display: flex; align-items: center; justify-content: center; 
                                font-size: 0.85rem; z-index: 2; transition: all 0.3s; 
                                
                                border: 3px solid #FBB600; 
                                background-color: #fff; 
                                color: #FBB600; 
                            }
                            
                            .tl-icon.pending { border-color: #FBB600; background-color: #fff; color: #FBB600; }
                            
                            .tl-icon.active { background-color: #FBB600; border-color: #FBB600; color: #fff; box-shadow: 0 0 0 4px rgba(251, 182, 0, 0.15); }
                            
                            .tl-icon.success { background-color: #10b981; border-color: #10b981; color: #fff; }
                            
                            .tl-content { background: #f8fafc; border: 1px solid #f1f5f9; padding: 15px; border-radius: 14px; box-shadow: 0 2px 10px rgba(0,0,0,0.02); }
                            .tl-content.inactive { opacity: 0.6; }
                            
                            .driver-card { display: flex; align-items: center; background: #fff; padding: 12px; border-radius: 10px; border: 1px solid #e2e8f0; margin-top: 12px; }
                            .driver-img { width: 45px; height: 45px; border-radius: 50%; object-fit: cover; margin-right: 12px; }

                            .btn-outline-nusaqu { color: #FBB600; border: 2px solid #FBB600; background-color: transparent; }
                            .btn-outline-nusaqu:hover, .btn-outline-nusaqu:focus { color: #fff; background-color: #FBB600; border-color: #FBB600; }
                            .btn-nusaqu { color: #fff; background-color: #FBB600; border: 2px solid #FBB600; }
                            .btn-nusaqu:hover, .btn-nusaqu:focus { color: #fff; background-color: #e0a300; border-color: #e0a300; }
                        </style>

                        <?php if ($status == null): ?>
                            <div class="text-center py-4">
                                <img src="https://cdn-icons-png.flaticon.com/512/2769/2769339.png" width="80" class="mb-3 opacity-50">
                                <h6 class="font-weight-bold text-dark">Hewan Qurban Anda Sedang Disiapkan</h6>
                                <p class="small text-muted mb-0">Hewan qurban Anda belum masuk ke jadwal pengiriman armada. Silakan cek kembali nanti secara berkala.</p>
                            </div>
                        <?php else: ?>
                            <?php 
                                // Get Driver Data
                                $kodesj = $status['kode_suratjalan'];
                                $driver = $this->db->select('*')->from('pengiriman')->join('driver','pengiriman.id_driver = driver.id_driver')->where('pengiriman.kode_suratjalan', $kodesj)->get()->row_array();
                                $stat_val = $status['status']; // 1: Persiapan, 2: Berangkat, 3: Sampai
                                $id_collapse = $status['id_sritem'];
                            ?>

                            <div class="timeline-modern">

                                <div class="tl-item">
                                    <div class="tl-icon success"><i class="fas fa-home"></i></div>
                                    <div class="tl-content">
                                        <h6 class="font-weight-bold mb-1" style="color: #0f172a; font-size: 0.95rem;">Persiapan di Kandang Asal</h6>
                                        <?php 
                                            if (isset($status['posisi_suratjalan'])) {
                                                if ($status['posisi_suratjalan'] == 2) {
                                                    echo "<p class='small mb-0 text-muted'><b>Nusa Farm Tajurhalang</b><br>Jalan Kandang Sapi, RT.02/RW.08, Sasak Panjang, Kec. Tajur Halang, Kabupaten Bogor, Jawa Barat 16320</p>";
                                                } elseif ($status['posisi_suratjalan'] == 6) {
                                                    echo "<p class='small mb-0 text-muted'><b>Mumbul Sari</b><br>Jember</p>";
                                                } elseif ($status['posisi_suratjalan'] == 7) {
                                                    echo "<p class='small mb-0 text-muted'><b>Nusa Farm Ciseeng</b><br>RT.03/RW.04, Babakan, Kec. Ciseeng, Kabupaten Bogor, Jawa Barat 16120</p>";
                                                } elseif ($status['posisi_suratjalan'] == 8) {
                                                    echo "<p class='small mb-0 text-muted'><b>Nusa Farm Sasak Panjang</b><br>Jl. Mantili, Sasak Panjang, Kec. Tajur Halang, Kabupaten Bogor, Jawa Barat 16320</p>";
                                                } elseif ($status['posisi_suratjalan'] == 9) {
                                                    echo "<p class='small mb-0 text-muted'><b>Nusa Farm Bandung</b><br>Cikahuripan, Kec. Lembang, Kabupaten Bandung Barat, Jawa Barat 40391</p>";
                                                } elseif ($status['posisi_suratjalan'] == 10) {
                                                    echo "<p class='small mb-0 text-muted'><b>Nusa Farm Bekasi</b><br>Jl. Lumbu Timur, Taman Sari, Kec. Setu, Kabupaten Bekasi, Jawa Barat 17320</p>";
                                                } elseif ($status['posisi_suratjalan'] == 11) {
                                                    echo "<p class='small mb-0 text-muted'><b>Nusa Farm Klaten</b><br>Jalan Desa, Dusun 2, Krajan, Kec. Jatinom, Kabupaten Klaten, Jawa Tengah 57481</p>";
                                                } elseif ($status['posisi_suratjalan'] == 12) {
                                                    echo "<p class='small mb-0 text-muted'><b>Nusa Farm Jampang</b><br>RT.03/RW.03, Jampang, Kec. Kemang, Kabupaten Bogor, Jawa Barat 16310</p>";
                                                } else {
                                                    echo "<p class='small mb-0 text-muted'><b>Kandang Baru nusaQu</b><br>Tempat Baru nusaQu</p>";
                                                }
                                            } else {
                                                echo "<p class='small mb-0 text-muted'>Alamat kandang belum tersedia.</p>";
                                            }
                                        ?>
                                    </div>
                                </div>

                                <div class="tl-item">
                                    <div class="tl-icon <?= ($stat_val >= 2) ? 'success' : (($stat_val == 1) ? 'active' : 'pending') ?>">
                                        <i class="fas fa-truck"></i>
                                    </div>
                                    <div class="tl-content <?= ($stat_val < 1) ? 'inactive' : '' ?>">
                                        <h6 class="font-weight-bold mb-1" style="color: #0f172a; font-size: 0.95rem;">
                                            <?= ($stat_val >= 2) ? 'Sedang Dalam Perjalanan' : 'Armada Ditugaskan (Persiapan Berangkat)' ?>
                                        </h6>
                                        
                                        <?php if ($stat_val >= 2 && !empty($status['waktu_berangkat'])): ?>
                                            <div class="mb-2 mt-1">
                                                <span class="badge bg-light text-secondary border shadow-sm px-2 py-1" style="font-size: 0.75rem;">
                                                    <i class="far fa-clock me-1 text-warning"></i> Berangkat: <?= date('d M Y, H:i', strtotime($status['waktu_berangkat'])) ?> WIB
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if ($driver != null): ?>
                                            <div class="driver-card">
                                                <img src="<?= base_url('assets/img/fotoproduct/' . $driver['foto_driver']) ?>" class="driver-img shadow-sm" onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'">
                                                <div style="line-height: 1.5;">
                                                    <span class="d-block font-weight-bold text-dark" style="font-size: 0.95rem; margin-bottom: 2px;">
                                                        <?= $driver['nama_driver'] ?>
                                                    </span>
                                                    <span class="text-muted" style="font-size: 0.8rem;">
                                                        <i class="fas fa-id-card text-secondary" style="margin-right: 6px;"></i><?= $driver['plat_nomor'] ?> 
                                                        <span class="text-black-50" style="margin: 0 10px;">|</span> 
                                                        <i class="fas fa-phone-alt text-secondary" style="margin-right: 6px;"></i><?= $driver['no_driver'] ?>
                                                    </span>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <p class="small text-warning font-weight-bold mb-0 mt-2">
                                                <i class="fas fa-spinner fa-spin" style="margin-right: 6px;"></i> Menunggu Driver...
                                            </p>
                                        <?php endif; ?>

                                        <?php if ($stat_val >= 2 && !empty($status['img_berangkat'])): ?>
                                            <div class="mt-3">
                                                <button class="btn btn-sm btn-outline-nusaqu rounded-pill font-weight-bold w-100" type="button" data-toggle="collapse" data-target="#colBerangkat<?= $id_collapse ?>">
                                                    <i class="fas fa-image" style="margin-right: 6px;"></i> Lihat Foto Berangkat
                                                </button>
                                                <div class="collapse mt-2" id="colBerangkat<?= $id_collapse ?>">
                                                    <img src="<?= base_url('assets/img/pengiriman/' . $status['img_berangkat']) ?>" class="img-fluid rounded shadow-sm border w-100">
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="tl-item">
                                    <div class="tl-icon <?= ($stat_val == 3) ? 'success' : 'pending' ?>">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                    <div class="tl-content <?= ($stat_val < 3) ? 'inactive' : '' ?>">
                                        <h6 class="font-weight-bold mb-1" style="color: #0f172a; font-size: 0.95rem;">
                                            <?= ($stat_val == 3) ? 'Telah Tiba di Tujuan' : 'Menunggu Pesanan Tiba' ?>
                                        </h6>

                                        <?php if ($stat_val == 3 && !empty($status['waktu_sampai'])): ?>
                                            <div class="mb-2 mt-1">
                                                <span class="badge bg-light text-secondary border shadow-sm px-2 py-1" style="font-size: 0.75rem;">
                                                    <i class="far fa-clock me-1 text-success"></i> Tiba: <?= date('d M Y, H:i', strtotime($status['waktu_sampai'])) ?> WIB
                                                </span>
                                            </div>
                                        <?php endif; ?>

                                        <p class="small text-muted mb-0">
                                            <?= ($stat_val == 3) ? 'Hewan qurban Alhamdulillah sudah diserahterimakan ke alamat tujuan Anda.' : 'Hewan qurban anda masih dalam proses pengiriman.' ?>
                                        </p>

                                        <?php if ($stat_val == 3 && !empty($status['img_sampai'])): ?>
                                            <div class="mt-3">
                                                <button class="btn btn-sm btn-nusaqu rounded-pill font-weight-bold w-100" type="button" data-toggle="collapse" data-target="#colTiba<?= $id_collapse ?>">
                                                    <i class="fas fa-check-circle" style="margin-right: 6px;"></i> Lihat Bukti Serah Terima
                                                </button>
                                                <div class="collapse mt-2" id="colTiba<?= $id_collapse ?>">
                                                    <img src="<?= base_url('assets/img/pengiriman/' . $status['img_sampai']) ?>" class="img-fluid rounded shadow-sm border w-100">
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                            </div>
                        <?php endif; ?>
                                    </div>
                                </div>

                            </div>
                        
                    </div>
                </div>
            </div>
            </div>

                 <!-- Content Row -->
       


            

                </div>
            </div>
            
            
        </div>
    </div>
    <!-- /.container-fluid -->
</div>
            <!-- End of Main Content -->

