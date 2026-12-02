<style>
    body { background-color: #f8f9fa; }
    .nusaqu-text { color: #FBB600; }
    .card-custom { border-radius: 15px; border: none; }
    .badge-custom { border-radius: 8px; padding: 0.5em 0.8em; font-weight: 500; font-size: 0.75rem; }
    .icon-circle { width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background-color: #fff3cd; color: #FBB600; margin-right: 15px; }
    
    /* Styling Foto di Card */
    .img-thumbnail-custom { 
        border-radius: 12px; 
        height: 100px; 
        width: 100%; 
        object-fit: cover;
        border: 1px solid #eee; 
        cursor: zoom-in; 
        transition: transform 0.2s;
    }
    .img-thumbnail-custom:hover {
        transform: scale(1.05);
    }

    .modal-backdrop {
        z-index: 1040 !important;
        background-color: #000 !important;
    }
    .modal-backdrop.show {
        opacity: 0.85 !important;
    }

    #imageZoomModal {
        z-index: 1050 !important;
    }
    #imageZoomModal .modal-dialog {
        max-width: 95%;
    }
    #imageZoomModal .modal-content {
        background-color: transparent;
        border: none;
        box-shadow: none;
    }

    #zoomedImage {
        max-height: 80vh;
        max-width: 100%;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.8);
        border: 2px solid white;
    }

    .btn-close-zoom {
        position: absolute;
        top: -15px;
        right: -15px;
        z-index: 1060;
        background-color: white;
        color: #dc3545;
        border: 2px solid white;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        font-size: 20px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.4);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }
    .btn-close-zoom:hover {
        background-color: #dc3545;
        color: white;
        transform: scale(1.1);
    }
</style>

<div class="container pb-5 mb-5 mt-4">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">

            <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                <div class="d-flex align-items-center">
                    <a href="<?= base_url('driver/riwayat'); ?>" class="btn btn-light shadow-sm mr-3" style="border-radius: 12px; padding: 10px 15px;">
                        <i class="fas fa-arrow-left text-dark"></i>
                    </a>
                    <h4 class="font-weight-bold mb-0" style="color:#C15C30;"><?= $title; ?></h4>
                </div>
                <div>
                    <img style="max-width: 90px; height: auto;" src="<?= base_url('assets/img/logo.png'); ?>" alt="Logo NusaQu">
                </div>
            </div>

            <div class="row">
                <?php if ($produkkirim == null) : ?>
                    <div class="col-12 text-center mt-5 mb-5">
                        <i class="fas fa-file-invoice-dollar text-black-25 mb-3" style="font-size: 50px; color:#ddd;"></i>
                        <h5 class="text-black-50 font-weight-bold">Belum Ada Data</h5>
                    </div>
                <?php else : ?>
                    
                    <?php foreach($produkkirim as $rows) : ?>
                    <div class="col-12 mb-4">
                        <div class="card card-custom shadow-sm">
                            <div class="card-body p-4">
                                
                                <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
                                    <div>
                                        <span class="text-xs text-black-50 d-block">Kode Hewan</span>
                                        <h5 class="nusaqu-text font-weight-bold mb-0"><?= $rows->kode_unik ?></h5>
                                    </div>
                                    <div class="text-right">
                                        <?php 
                                            $querystatus = "SELECT * FROM `surat_jalan` JOIN `item_suratjalan` 
                                                            ON `surat_jalan`.`kode_suratjalan` = `item_suratjalan`.`kode_suratjalan`
                                                            WHERE `item_suratjalan`.`id_product` = $rows->id_product";
                                            $menu = $this->db->query($querystatus)->row_array();

                                            if ($menu == null) {
                                                echo "<span class='badge badge-danger badge-custom'>Belum Ada Surat</span>";
                                            } else {
                                                if ($menu['status'] == 1) {
                                                    echo "<span class='badge badge-primary badge-custom'>Persiapan Dikirim</span>";
                                                } else if ($menu['status'] == 2) {
                                                    echo "<span class='badge badge-info badge-custom'>Proses Kirim</span>";
                                                } else if ($menu['status'] == 3) {
                                                    echo "<span class='badge badge-success badge-custom'>Terkirim</span>";
                                                } else {
                                                    echo "<span class='badge badge-warning text-dark badge-custom'>Ada Surat Jalan</span>";
                                                }
                                            }
                                        ?>
                                    </div>
                                </div>

                                <?php 
                                    $query = $this->db->get_where('alamat_produk3', ['id_product' => $rows->id_product])->row_array();
                                    if ($query == null) : 
                                ?>
                                    <div class="alert alert-danger" style="border-radius: 10px; font-size: 14px;">
                                        <strong><i class="fas fa-exclamation-triangle"></i> Perhatian!</strong> Harap pelanggan melengkapi Alamat Pengiriman.
                                    </div>
                                <?php endif; ?>

                                <div class="d-flex align-items-start mb-3">
                                    <div class="icon-circle"><i class="fas fa-user"></i></div>
                                    <div>
                                        <span class="text-xs text-black-50 font-weight-bold d-block">Penerima & Kontak</span>
                                        <p class="mb-0 text-dark small" style="max-width: 300px;">
                                            <?= $rows->nama_penerima ?> (<?= $rows->no_penerima ?>)<br>
                                            <?php if(!empty($rows->nama_penerima2)) echo $rows->nama_penerima2 . " (" . $rows->no_penerima2 . ")<br>"; ?>
                                            <?php if(!empty($rows->nama_penerima3)) echo $rows->nama_penerima3 . " (" . $rows->no_penerima3 . ")"; ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="d-flex align-items-start mb-3">
                                    <div class="icon-circle"><i class="fas fa-map-marker-alt"></i></div>
                                    <div>
                                        <span class="text-xs text-black-50 font-weight-bold d-block">Alamat Pengiriman</span>
                                        <p class="mb-0 text-dark small">
                                            <?= $rows->alamat_lengkap ?>, 
                                            Kel. <?php $query17 = $this->db->get_where('wilayah_desa', ['id' => $rows->kelurahan])->row_array(); echo $query17['nama'] ?? ''; ?>, 
                                            Kec. <?php $query18 = $this->db->get_where('wilayah_kecamatan', ['id' => $rows->kecamatan])->row_array(); echo $query18['nama'] ?? ''; ?>, 
                                            <?php $query19 = $this->db->get_where('wilayah_kabupaten', ['id' => $rows->kota])->row_array(); echo $query19['nama'] ?? ''; ?>, 
                                            <?php $query20 = $this->db->get_where('wilayah_provinsi', ['id' => $rows->provinsi])->row_array(); echo $query20['nama'] ?? ''; ?> 
                                            <?= $rows->kode_pos ?>
                                        </p>
                                        <?php if (!empty($rows->gmap)) : ?>
                                            <a href="<?= $rows->gmap ?>" target="_blank" class="btn btn-sm mt-2 px-3 py-1 text-primary shadow-sm" style="border: 1px solid #cce5ff; border-radius: 20px; background: white; font-weight: 600;">
                                                <i class="fas fa-map-marked-alt text-danger mr-1"></i> Buka di Google Maps
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-6">
                                        <span class="text-xs text-black-50 font-weight-bold d-block mb-2 text-center">Foto Berangkat</span>
                                        <?php if ($rows->img_berangkat == null) : ?>
                                            <div class="img-thumbnail-custom d-flex align-items-center justify-content-center bg-light text-muted small" style="height: 100px;">Belum Ada</div>
                                        <?php else : ?>
                                            <img class="img-thumbnail-custom zoomable-img" src="<?= base_url('assets/img/buktitransfer/' . $rows->img_berangkat); ?>" alt="Berangkat">
                                            <span class="d-block text-center text-muted mt-1" style="font-size: 0.65rem;">
                                                <i class="fas fa-search-plus mr-1"></i>Klik untuk perbesar
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-6">
                                        <span class="text-xs text-black-50 font-weight-bold d-block mb-2 text-center">Foto Sampai</span>
                                        <?php if ($rows->img_sampai == null) : ?>
                                            <div class="img-thumbnail-custom d-flex align-items-center justify-content-center bg-light text-muted small" style="height: 100px;">Belum Ada</div>
                                        <?php else : ?>
                                            <img class="img-thumbnail-custom zoomable-img" src="<?= base_url('assets/img/buktitransfer/' . $rows->img_sampai); ?>" alt="Sampai">
                                            <span class="d-block text-center text-muted mt-1" style="font-size: 0.65rem;">
                                                <i class="fas fa-search-plus mr-1"></i>Klik untuk perbesar
                                            </span>
                                        <?php endif; ?>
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

<div class="modal fade" id="imageZoomModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body p-0 text-center position-relative d-inline-block mx-auto">
                
                <button type="button" class="btn-close-zoom" data-dismiss="modal" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
                
                <img src="" id="zoomedImage" alt="Zoomed View">
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('click', function(e) {
        
        if (e.target && e.target.classList.contains('zoomable-img')) {
            var imgSrc = e.target.getAttribute('src');
            document.getElementById('zoomedImage').setAttribute('src', imgSrc);
            
            $('#imageZoomModal').appendTo("body").modal('show');
        }

        if (e.target && (e.target.classList.contains('btn-close-zoom') || e.target.closest('.btn-close-zoom'))) {
            $('#imageZoomModal').modal('hide');
        }

        if (e.target && e.target.id === 'imageZoomModal') {
            $('#imageZoomModal').modal('hide');
        }
        
    });
</script>