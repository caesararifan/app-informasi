<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* ============================================================
           CSS UNTUK TAMPILAN LAYAR WEB (MODERN & MOBILE FRIENDLY)
           ============================================================ */
        @media screen {
            body { font-family: 'Nunito', sans-serif; background-color: #f8fafc; color: #334155; padding-bottom: 50px; }
            .d-print-block { display: none !important; } 
            
            .top-navbar { 
                background: linear-gradient(135deg, #d97706, #9a3412); 
                padding: 15px 20px; 
                color: white; 
                display: flex; 
                align-items: center; 
                gap: 15px; 
                position: sticky; 
                top: 0; 
                z-index: 100; 
                box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
                margin-left: -1.5rem;
                margin-right: -1.5rem;
                margin-top: -1.5rem;
                margin-bottom: 1.5rem;
            }
            .top-navbar a { color: white; text-decoration: none; font-size: 1.2rem; margin-left: 2rem; }
            .top-navbar a:hover{ color: black;}
            .top-navbar h5 { margin: 0; font-weight: 800; font-size: 1.1rem; }
            
            .card-modern { border: none; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); background: white; margin-bottom: 20px; overflow: hidden; }
            .card-header-modern { background-color: #ffffff; border-bottom: 1px dashed #e2e8f0; padding: 15px 20px; font-weight: 800; color: #d97706; font-size: 1.1rem; }
            
            .info-label { font-size: 0.75rem; color: #64748b; text-transform: uppercase; font-weight: 800; display: block; margin-bottom: 2px; }
            .info-value { font-size: 1rem; font-weight: 700; color: #1e293b; }
            
            .sapi-card { border: 1px solid #e2e8f0; border-radius: 12px; margin-bottom: 15px; overflow: hidden; transition: all 0.3s; }
            .sapi-card:hover { border-color: #d97706; box-shadow: 0 5px 15px rgba(217,119,6,0.1); }
            .sapi-header { background: #fffbeb; border-bottom: 1px solid #fde68a; padding: 12px 20px; display: flex; justify-content: space-between; align-items: center; }
            .sapi-body { padding: 20px; }
        }

        /* ============================================================
           CSS KHUSUS UNTUK CETAK KERTAS (MURNI HANYA DOKUMEN)
           ============================================================ */
        @media print {
            body * { visibility: hidden; }
            #area-print, #area-print * { visibility: visible; }
            
            #area-print {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                display: block !important;
            }

            body { 
                -webkit-print-color-adjust: exact !important; 
                print-color-adjust: exact !important; 
                background-color: #fff; 
                color: #000;
            }
            
            .d-print-none { display: none !important; }
            
            .card { border: none !important; box-shadow: none !important; border-radius: 0 !important; }
            .card-body { padding: 0 !important; }
            .container-fluid { padding: 0 !important; }
            hr { border-top: 2px solid orange !important; opacity: 1 !important; margin-bottom: 15px !important;}

            .row { display: flex !important; flex-wrap: wrap !important; width: 100%; margin: 0 !important; }
            
            .col-1 { width: 8.333333% !important; flex: 0 0 8.333333% !important; max-width: 8.333333% !important; padding: 0 10px;}
            .col-2 { width: 16.666667% !important; flex: 0 0 16.666667% !important; max-width: 16.666667% !important; padding: 0 10px;}
            .col-3 { width: 25% !important; flex: 0 0 25% !important; max-width: 25% !important; padding: 0 10px;}
            .col-4 { width: 33.333333% !important; flex: 0 0 33.333333% !important; max-width: 33.333333% !important; padding: 0 10px;}
            .col-5 { width: 41.666667% !important; flex: 0 0 41.666667% !important; max-width: 41.666667% !important; padding: 0 10px;}
            .col-6 { width: 50% !important; flex: 0 0 50% !important; max-width: 50% !important; padding: 0 10px;}
            .col-8 { width: 66.666667% !important; flex: 0 0 66.666667% !important; max-width: 66.666667% !important; padding: 0 10px;}
            .col-9 { width: 75% !important; flex: 0 0 75% !important; max-width: 75% !important; padding: 0 10px;}
            .col-11 { width: 91.666667% !important; flex: 0 0 91.666667% !important; max-width: 91.666667% !important; padding: 0 10px;}
            .col-12 { width: 100% !important; flex: 0 0 100% !important; max-width: 100% !important; padding: 0 10px;}
            
            .col-md-1 { width: 8.333333% !important; flex: 0 0 8.333333% !important; max-width: 8.333333% !important; padding: 0 10px;}
            .col-md-2 { width: 16.666667% !important; flex: 0 0 16.666667% !important; max-width: 16.666667% !important; padding: 0 10px;}
            .col-md-3 { width: 25% !important; flex: 0 0 25% !important; max-width: 25% !important; padding: 0 10px;}
            .col-md-4 { width: 33.333333% !important; flex: 0 0 33.333333% !important; max-width: 33.333333% !important; padding: 0 10px;}
            .col-md-5 { width: 41.666667% !important; flex: 0 0 41.666667% !important; max-width: 41.666667% !important; padding: 0 10px;}
            .col-md-6 { width: 50% !important; flex: 0 0 50% !important; max-width: 50% !important; padding: 0 10px;}
            .col-md-8 { width: 66.666667% !important; flex: 0 0 66.666667% !important; max-width: 66.666667% !important; padding: 0 10px;}
            .col-md-11 { width: 91.666667% !important; flex: 0 0 91.666667% !important; max-width: 91.666667% !important; padding: 0 10px;}

            .box-sapi-wrap { margin-bottom: 20px; border: 1px solid #eee; }
            .row-pink { background-color: #FFE4C4 !important; margin: 0 !important; padding: 8px 0; border-bottom: 1px solid #eee;}
            .row-kuning { background-color: #FFFFF0 !important; margin: 0 !important; padding: 10px 0;}
            .row-status { margin: 0 !important; padding: 8px 0; text-align: center; color: white !important; font-weight: bold;}
        }

        @media (max-width: 768px) {
            .top-navbar { margin-left: -1rem; margin-right: -1rem; margin-top: -1rem; }
        }
    </style>
</head>
<body>

<div class="container-fluid d-print-none">

    <div class="top-navbar">
        <a href="<?= base_url('sistem-pengiriman') ?>"><i class="fas fa-arrow-left"></i></a>
        <h5>Detail Surat Jalan: <?= $suratjalan->kode_suratjalan ?></h5>
    </div>

    <div class="row g-4 mb-4 p-3">
        <div class="col-lg-8">
            <div class="card-modern h-100">
                <div class="card-header-modern"><i class="fas fa-file-invoice me-2"></i> Informasi Surat Jalan</div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <span class="info-label">Kode SJ</span>
                            <span class="info-value text-primary"><?= $suratjalan->kode_suratjalan; ?></span>
                        </div>
                        <div class="col-6 col-md-3">
                            <span class="info-label">Status</span>
                            <?php 
                                if ($suratjalan->statussj == 1) echo "<span class='badge bg-primary'>Persiapan Dikirim</span>";
                                else if ($suratjalan->statussj == 2) echo "<span class='badge bg-info text-dark'>Sudah Dikirim</span>";
                                else if ($suratjalan->statussj == 3) echo "<span class='badge bg-success'>Terkirim</span>";
                                else echo "<span class='badge bg-danger'>Belum Dikirim</span>"; 
                            ?>
                        </div>
                        <div class="col-6 col-md-3">
                            <span class="info-label">Jadwal Kirim</span>
                            <span class="info-value">
                                <?php 
                                    $hari_map = [1=>"H-7", 2=>"H-6", 3=>"H-5", 4=>"H-4", 5=>"H-3", 6=>"H-2", 7=>"H-1", 8=>"H", 9=>"H+1", 10=>"H+2", 11=>"H+3"];
                                    echo isset($hari_map[$suratjalan->srtgl_kirim]) ? $hari_map[$suratjalan->srtgl_kirim] : 'Belum Ada';
                                ?>
                            </span>
                        </div>
                        <div class="col-6 col-md-3">
                            <span class="info-label">Sesi Kirim</span>
                            <span class="info-value">
                                <?php 
                                    if($suratjalan->srsesi_kirim == 1) echo "Sesi 1";
                                    elseif($suratjalan->srsesi_kirim == 2) echo "Sesi 2";
                                    else echo "Belum Ada";
                                ?>
                            </span>
                        </div>
                        <div class="col-md-3">
                            <span class="info-label">No Urut</span>
                            <span class="info-value">Ke-<?= $suratjalan->no_urut; ?></span>
                        </div>
                        <div class="col-md-9">
                            <span class="info-label">Keterangan Tambahan</span>
                            <span class="info-value fw-normal"><?= !empty($suratjalan->keterangansj) ? $suratjalan->keterangansj : '-' ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card-modern h-100 d-flex flex-column justify-content-center align-items-center p-4 bg-light border text-center">
                
                <div class="mb-2 p-2 bg-white rounded-3 shadow-sm" style="border: 2px dashed #cbd5e1;">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=130x130&data=<?= urlencode($suratjalan->kode_suratjalan) ?>&margin=0" alt="QR Code Surat Jalan" class="img-fluid" style="width: 130px; height: 130px;">
                </div>
                <span class="small text-muted mb-4 fw-bold">
                    <i class="fas fa-qrcode text-danger me-1"></i> QR Code Surat Jalan
                </span>
                <h5 class="fw-bold mb-3">Cetak Dokumen Resmi</h5>
                <button class="btn btn-success btn-lg rounded-pill shadow w-100 fw-bold" onclick="window.print()">
                    <i class="fas fa-print me-2"></i> Cetak Surat Jalan
                </button>
            </div>
        </div>
    </div>

    <div class="card-modern">
        <div class="card-header-modern"><i class="fas fa-list-check me-2"></i> Data Sapi / Muatan</div>
        <div class="card-body p-4">
            
            <?php $no = 0; foreach($sapisj as $rows): $no++; 
                $id_prod = $rows->id_product;
                
                // Ambil Data Alamat
                $q_alamat = "SELECT ap.*, a.alamat_lengkap, a.kelurahan, a.kecamatan, a.kota, a.provinsi, a.kode_pos, a.nama_penerima, a.no_penerima, a.nama_penerima2, a.no_penerima2, a.catatan, c.nama_customer 
                             FROM alamat_produk3 ap 
                             JOIN alamat a ON ap.id_alamat = a.id_alamat 
                             JOIN customer c ON ap.id_customer = c.id_customer 
                             WHERE ap.id_product = $id_prod";
                $d_alamat = $this->db->query($q_alamat)->row_array();

                $nama_cust = !empty($d_alamat['nama_customer']) ? $d_alamat['nama_customer'] : '-';
                $alm_lengkap = !empty($d_alamat['alamat_lengkap']) ? $d_alamat['alamat_lengkap'] : '';
                $kode_pos_aman = !empty($d_alamat['kode_pos']) ? " " . $d_alamat['kode_pos'] : '';

                // Cek Status Pembayaran untuk Tagihan
                $id_customer = (int)$rows->id_customer;
                $this->db->select_sum('jumlah');
                $this->db->where('id_customer', $id_customer);
                $this->db->where('status', 1);
                $sum = $this->db->get('pembayaran')->row();

                $this->db->select_sum('harga_jual');
                $this->db->join('product', 'item_product.id_product = product.id_product');
                $this->db->where('item_product.id_customer', $id_customer);
                $harga = $this->db->get('item_product')->row();
                $hasil = ($harga->harga_jual ?? 0) - ($sum->jumlah ?? 0);
            ?>
            
            <div class="sapi-card">
                <div class="sapi-header">
                    <div class="fw-bold"><span class="badge bg-warning text-dark me-2">#<?= $no ?></span> <?= $rows->kode_unik; ?></div>
                    <div>
                        <?php if ($hasil <= 0): ?>
                            <span class='badge bg-success'><i class="fas fa-check-circle me-1"></i> LUNAS</span>
                        <?php else: ?>
                            <span class='badge bg-danger'><i class="fas fa-exclamation-circle me-1"></i> SISA Rp <?= number_format($hasil, 0, ",", "."); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="sapi-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <span class="info-label">Pembeli</span>
                            <span class="fw-bold text-dark"><?= $nama_cust ?></span>
                        </div>
                        <div class="col-md-5">
                            <span class="info-label">Alamat Tujuan</span>
                            <div class="small text-dark">
                                <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                <?php 
                                    if($alm_lengkap == '') { echo "Belum ada alamat"; } else {
                                        echo $alm_lengkap;
                                        $kel = $this->db->get_where('wilayah_desa', ['id' => $d_alamat['kelurahan']])->row_array();
                                        $kec = $this->db->get_where('wilayah_kecamatan', ['id' => $d_alamat['kecamatan']])->row_array();
                                        $kot = $this->db->get_where('wilayah_kabupaten', ['id' => $d_alamat['kota']])->row_array();
                                        $prv = $this->db->get_where('wilayah_provinsi', ['id' => $d_alamat['provinsi']])->row_array();
                                        
                                        if(!empty($kel)) echo ", Kel. " . $kel['nama'];
                                        if(!empty($kec)) echo ", Kec. " . $kec['nama'];
                                        if(!empty($kot)) echo ", " . $kot['nama'];
                                        if(!empty($prv)) echo ", " . $prv['nama'];
                                        echo $kode_pos_aman;
                                    }
                                ?>
                            </div>
                            
                            <span class="info-label mt-2">Catatan</span>
                            <span class="small fw-bold text-danger"><?= !empty($d_alamat['catatan']) ? $d_alamat['catatan'] : '-' ?></span>
                        </div>
                        <div class="col-md-4">
                            <span class="info-label">Kontak Penerima di Lokasi</span>
                            <div class="small">
                                <i class="fas fa-user-check text-success me-1"></i> <?= !empty($d_alamat['nama_penerima']) ? $d_alamat['nama_penerima'] : '-' ?> 
                                (HP: <?= !empty($d_alamat['no_penerima']) ? $d_alamat['no_penerima'] : '-' ?>)<br>
                                <i class="fas fa-user-check text-muted me-1 mt-1"></i> <?= !empty($d_alamat['nama_penerima2']) ? $d_alamat['nama_penerima2'] : '-' ?> 
                                (HP: <?= !empty($d_alamat['no_penerima2']) ? $d_alamat['no_penerima2'] : '-' ?>)
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

        </div>
    </div>
</div>

<div id="area-print" class="d-none d-print-block">
    <div class="container-fluid" style="padding: 20px !important;">
        
        <div class="row text-center" style="margin-top: 15px;">
            <div class="col-3" style="display: flex; align-items: center; justify-content: flex-end;">
                <img style="width:80%; max-width: 120px;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
            </div>
            <div class="col-6 mt-2">
                <h2 style="color:orange; font-weight:bold; margin-bottom: 0;">Surat Jalan</h2>
                <span style="font-weight:bold; font-size: 14px;">PT NUSA SENTOSA INDONESIA</span>
            </div>
            <div class="col-3" style="display: flex; align-items: center; justify-content: flex-start;">
                <img style="width:50%; max-width: 90px;" class="img-fluid" src="<?= base_url('assets/img/nusafarm.png'); ?>">
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-12 p-0">
                <hr style="border:2px solid orange; margin-bottom: 15px;">
            </div>
        </div>

        <div class="row" style="display: flex; align-items: center;">
            <div class="col-md-5 mb-3 mb-md-0">
                <span class="small">Kode</span> :
                <b><span style="font-size:15px;"><?= !empty($suratjalan->kode_suratjalan) ? $suratjalan->kode_suratjalan : '-' ?></span></b><br>

                <span class="small">Tanggal & Sesi</span> :
                <b><span style="font-size:15px;">
                <?php 
                    $tgl_kirim = $suratjalan->srtgl_kirim ?? '-';
                    $sesi_kirim = $suratjalan->srsesi_kirim ?? '-';
                    
                    $hari_mapping = [
                        1 => "H-7", 2 => "H-6", 3 => "H-5", 4 => "H-4", 5 => "H-3", 6 => "H-2",
                        7 => "H-1", 8 => "H", 9 => "H+1", 10 => "H+2", 11 => "H+3"
                    ];
                    echo $hari_mapping[$tgl_kirim] ?? '-';
                    echo " ";
                    echo ($sesi_kirim == 1) ? "Sesi 1" : (($sesi_kirim == 2) ? "Sesi 2" : "-");
                ?>
                </span></b><br>
            </div>

            <div class="col-md-5">
                <span class="small">No Urut</span> :
                <b><span style="font-size:15px;">Ke <?= !empty($suratjalan->no_urut) ? $suratjalan->no_urut : '-' ?></span></b><br>

                <span class="small">Keterangan</span> :
                <b><span style="font-size:15px;"><?= !empty($suratjalan->keterangansj) ? $suratjalan->keterangansj : '-' ?></span></b><br>
            </div>

            <div class="col-md-2" style="text-align: right;">
                <?php $qr_kode_sj = $suratjalan->kode_suratjalan; ?>
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=<?= urlencode($qr_kode_sj) ?>&margin=0" alt="QR Code" style="border: 2px solid #ddd; padding: 3px; width: 75px; height: 75px;">
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12 text-center" style="background:orange; color:white; padding: 5px 0;">
                <span style="font-size:15px;"><b>Detail Pengiriman</b></span>
            </div>
        </div>

        <?php
        $no = 0;
        foreach ($sapisj as $rows) {
            $no++;
            
            $id_customer = (int)$rows->id_customer;
            
            $this->db->select_sum('jumlah');
            $this->db->where('id_customer', $id_customer);
            $this->db->where('status', 1);
            $sum = $this->db->get('pembayaran')->row();

            $this->db->select_sum('harga_jual');
            $this->db->join('product', 'item_product.id_product = product.id_product');
            $this->db->where('item_product.id_customer', $id_customer);
            $harga = $this->db->get('item_product')->row();

            $hasil = ($harga->harga_jual ?? 0) - ($sum->jumlah ?? 0);
        ?>
        <div class="box-sapi-wrap mt-3">
            
            <div class="row row-pink">
                <div class="col-md-1 col-1 text-center">
                    <span class="text-xs text-black-50" style="display:block; margin-bottom:2px;">No</span>
                    <span class="small fw-bold"><?= $no; ?></span>
                </div>
                <div class="col-md-4 col-4">
                    <span class="text-xs text-black-50" style="display:block; margin-bottom:2px;">Kode Unik</span>
                    <span class="small fw-bold"><?= !empty($rows->kode_unik) ? $rows->kode_unik : '-'; ?></span>
                </div>
                <div class="col-md-4 col-4">
                    <span class="text-xs text-black-50" style="display:block; margin-bottom:2px;">Customer</span>
                    <span class="small fw-bold">
                        <?php 
                            $kode_unik7 = $rows->id_product;  
                            $queryproduk7 = "SELECT * FROM alamat_produk3
                                            JOIN alamat ON alamat_produk3.id_alamat = alamat.id_alamat
                                            JOIN customer ON alamat_produk3.id_customer = customer.id_customer
                                            JOIN product ON alamat_produk3.id_product = $kode_unik7";
                            $cssapi7 = $this->db->query($queryproduk7)->row_array(); 
                            
                            echo !empty($cssapi7['nama_customer']) ? $cssapi7['nama_customer'] : '-';
                        ?>
                    </span>
                </div>
                <div class="col-md-3 col-3 text-center">
                    <span class="text-xs text-black-50" style="display:block; margin-bottom:2px;">Paraf / TTD</span>
                    <span class="small">Penerima</span>
                </div>
            </div>

            <div class="row row-kuning">
                <div class="col-md-1 col-1"></div>
                <div class="col-md-8 col-8">
                    <span class="text-xs text-black-50" style="display:block; margin-bottom:2px;">Alamat Tujuan</span>
                    <span class="small fw-bold">
                        <?php 
                            $kode_unik4 = $rows->id_product;  
                            $alamatproduk3 = "SELECT * FROM alamat_produk3
                                              JOIN alamat ON alamat_produk3.id_alamat = alamat.id_alamat
                                              WHERE alamat_produk3.id_product = $kode_unik4";
                            $alamatproduk = $this->db->query($alamatproduk3)->result_array();   

                            if (empty($alamatproduk)) {
                                echo "-";
                            } else {
                                foreach($alamatproduk as $rows2) { 
                                    echo $rows2['alamat_lengkap'];
                                    
                                    $query17 = $this->db->get_where('wilayah_desa', ['id' => $rows2['kelurahan']])->row_array(); 
                                    if (!empty($query17) && isset($query17['nama'])) echo ", Kel. " . $query17['nama'];
                                    
                                    $query18 = $this->db->get_where('wilayah_kecamatan', ['id' => $rows2['kecamatan']])->row_array(); 
                                    if (!empty($query18) && isset($query18['nama'])) echo ", Kec. " . $query18['nama'];
                                    
                                    $query19 = $this->db->get_where('wilayah_kabupaten', ['id' => $rows2['kota']])->row_array(); 
                                    if (!empty($query19) && isset($query19['nama'])) echo ", " . $query19['nama'];
                                    
                                    $query20 = $this->db->get_where('wilayah_provinsi', ['id' => $rows2['provinsi']])->row_array(); 
                                    if (!empty($query20) && isset($query20['nama'])) echo ", " . $query20['nama'];
                                    
                                    if(isset($rows2['kode_pos']) && !empty($rows2['kode_pos'])) echo " " . $rows2['kode_pos'];
                                }
                            }
                        ?>
                    </span><br>

                    <span class="text-xs text-black-50 mt-2" style="display:block; margin-bottom:2px;">Penerima di Lokasi</span>
                    <span class="small">
                        ( <?= !empty($rows2['nama_penerima']) ? $rows2['nama_penerima'] : '-' ?> No HP <?= !empty($rows2['no_penerima']) ? $rows2['no_penerima'] : '-' ?> )<br>
                        ( <?= !empty($rows2['nama_penerima2']) ? $rows2['nama_penerima2'] : '-' ?> No HP <?= !empty($rows2['no_penerima2']) ? $rows2['no_penerima2'] : '-' ?> )
                    </span><br>

                    <span class="text-xs text-black-50 mt-2" style="display:block; margin-bottom:2px;">Catatan</span>
                    <span class="small fw-bold text-danger"> <?= !empty($rows2['catatan']) ? $rows2['catatan'] : '-'; ?> </span>
                </div>
                
                <div class="col-md-3 col-3">
                    <div style="border: 1px solid gray; height: 100px; width: 90%; margin: 0 auto; background-color: #fff;"></div>
                </div>
            </div>

            <?php if ($hasil <= 0) { ?>
                <div class="row row-status" style="background:Green;">
                    <div class="col-12">
                        <span style="font-size:14px;">Sudah Lunas</span>
                    </div>
                </div>
            <?php } else { ?>
                <div class="row row-status" style="background:Red;">
                    <div class="col-12">
                        <span style="font-size:14px;">Sisa Pembayaran <b>Rp <?= number_format($hasil, 0, ",", "."); ?></b></span>
                    </div>
                </div>
            <?php } ?>
            
        </div>
        <?php } ?>

        <div class="row mt-4">
            <div class="col-12">
                <h6 class="fw-bold" style="margin-bottom: 5px;">Perhatian :</h6>
                <span class="small" style="display:block;">1. Surat Jalan Ini Merupakan Bukti Resmi Penerimaan Hewan Qurban</span>
                <span class="small" style="display:block;">2. Surat Jalan Ini Bukan Bukti Penjualan, Hanya invoice Resmi Sebagai Bukti Penjualan</span>
                <span class="small" style="display:block;">3. Bukti Penerimaan Hewan Qurban Wajib Dilengkapi Dengan Foto Serah Terima Dan Di Upload Di app.nusaqu.id (Driver)</span>
            </div>
        </div>

        <div class="row mt-4 mb-4">
            <div class="col-8"></div>
            <div class="col-4 text-center">
                <span class="small fw-bold">CEO PT NUSA SENTOSA INDONESIA</span><br>
                <img style="width:120px; margin: 10px 0;" class="img-fluid" src="<?= base_url('assets/img/ttd.png'); ?>"><br>
                <span class="mt-2 fw-bold text-decoration-underline">Nanang Sugiarto</span>
            </div>
        </div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {
        window.onbeforeprint = function() {
            console.log("Preparing to print...");
        };
    });
</script>

</body>
</html>