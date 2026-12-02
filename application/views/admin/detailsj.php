<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    /* CSS Khusus agar Mobile Friendly tanpa merusak Print */
    @media print {
        .card { border: none !important; box-shadow: none !important; }
        .d-sm-flex, .card-header, .btn { display: none !important; }
        body { background-color: #fff; }
        .container-fluid { padding: 0 !important; }
        .col-md-4, .col-md-8 { flex: 0 0 auto !important; }
    }
    
    @media (max-width: 768px) {
        .text-xs { font-size: 0.75rem; }
        .small { font-size: 0.85rem; }
        h2 { font-size: 1.5rem; }
        .card-body { padding: 15px; }
        .row.mx-4 { margin-left: 0 !important; margin-right: 0 !important; }
    }
</style>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
    </div>

    <div class="row mb-4">
        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header">Surat Jalan</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="text-xs">Kode</span><br>
                            <?= $suratjalan->kode_suratjalan; ?>
                        </div>
                        <div class="col">
                            <span class="text-xs">Status</span><br>
                            <?php if ($suratjalan->statussj == 1) {
                                echo "<span class='badge bg-primary text-light'> Persiapan Dikirim </span>";
                            } else if ($suratjalan->statussj == 2) {
                                echo "<span class='badge bg-info text-light'> Sudah Dikirim </span>";
                            } else if ($suratjalan->statussj == 3) {
                                echo "<span class='badge bg-success text-light'> Terkirim </span>";
                            } else {
                                echo "<span class='badge bg-danger text-light'> Belum Dikirim </span>";
                            } ?>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col">
                            <span class="text-xs">Tanggal Kirim</span><br>
                            <?PHP if ($suratjalan->srtgl_kirim == null) {
                                echo "Belum Ada";
                            } else {
                                if ( $suratjalan->srtgl_kirim == 1) { echo "H-7"; } 
                                elseif ( $suratjalan->srtgl_kirim == 2) { echo "H-6"; } 
                                elseif ( $suratjalan->srtgl_kirim == 3) { echo "H-5"; } 
                                elseif ( $suratjalan->srtgl_kirim == 4) { echo "H-4"; } 
                                elseif ( $suratjalan->srtgl_kirim == 5) { echo "H-3"; } 
                                elseif ( $suratjalan->srtgl_kirim == 6) { echo "H-2"; } 
                                elseif ( $suratjalan->srtgl_kirim == 7) { echo "H-1"; } 
                                elseif ( $suratjalan->srtgl_kirim == 8) { echo "H"; } 
                                elseif ( $suratjalan->srtgl_kirim == 9) { echo "H+1"; } 
                                elseif ( $suratjalan->srtgl_kirim == 10) { echo "H+2"; } 
                                elseif ( $suratjalan->srtgl_kirim == 11) { echo "H+3"; } 
                                else { echo "Pilih Hari"; }
                            } ?>
                        </div>
                        <div class="col">
                            <span class="text-xs">Sesi Kirim</span><br>
                            <?PHP if ($suratjalan->srsesi_kirim == null) {
                                echo "Belum Ada";
                            } else {
                                if ( $suratjalan->srsesi_kirim == 1) { echo "Sesi 1"; } 
                                elseif ( $suratjalan->srsesi_kirim == 2) { echo "Sesi 2"; } 
                                else { echo "Pilih Sesi"; }
                            } ?>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col">
                            <span class="text-xs"> No Urut </span><br>
                            <?= $suratjalan->no_urut; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header">Data Sapi</div>
                <div class="card-body">
                    <?php
                    $no = 0;
                    foreach($sapisj as $rows){ 
                        $no++;
                    ?>
                    <div class="row mb-3">
                        <div class="col">
                            <div class="row ml-2 mr-2 p-2" style="background:#FFE4C4;">
                                <div class="col-md-1 text-center">
                                    <span class="text-xs">No</span><br>
                                    <?= $no; ?>
                                </div>
                                <div class="col">
                                    <span class="text-xs">Kode Unik</span><br>
                                    <?= $rows->kode_unik; ?>
                                </div>
                                <div class="col">
                                    <span class="text-xs">Nama Pembeli</span><br>
                                    <?php 
                                        // Mencegah error property dengan memastikan datanya ada
                                        echo isset($rows->nama_customer) ? $rows->nama_customer : '-';
                                    ?>
                                </div>
                                <div class="col">
                                    <span class="text-xs">Status</span><br>
                                    <?php if ($rows->status == null) {
                                        echo " <span class='badge bg-danger text-light'> Belum Ada Surat jalan </span>";
                                    } else {
                                        if ($rows->status == 1) { echo "<span class='badge bg-primary text-light'> Persiapan Dikirim </span>"; } 
                                        else if ($rows->status == 2) { echo "<span class='badge bg-info text-light'> Proses kirim </span>"; } 
                                        else if ($rows->status == 3) { echo "<span class='badge bg-success text-light'> Terkirim </span>"; } 
                                        else { echo "<span class='badge bg-warning text-dark'> Sudah Ada Surat Jalan </span>"; }
                                    } ?>
                                </div>
                            </div>

                            <div class="row ml-2 mr-2 mb-3 p-2" style="background:#F8F8FF;">
                                <div class="col">
                                    <span class="text-xs">Alamat</span><br>
                                    <span class="small">
                                    <?php 
                                        if (empty($rows->alamat_lengkap)) {
                                            echo "-";
                                        } else {
                                            echo $rows->alamat_lengkap;
                                            
                                            // Ambil nama kelurahan, kecamatan, dst
                                            $kel = $this->db->get_where('wilayah_desa', ['id' => $rows->kelurahan])->row_array();
                                            $kec = $this->db->get_where('wilayah_kecamatan', ['id' => $rows->kecamatan])->row_array();
                                            $kot = $this->db->get_where('wilayah_kabupaten', ['id' => $rows->kota])->row_array();
                                            $prv = $this->db->get_where('wilayah_provinsi', ['id' => $rows->provinsi])->row_array();
                                            
                                            if(!empty($kel)) echo ", Kel. " . $kel['nama'];
                                            if(!empty($kec)) echo ", Kec. " . $kec['nama'];
                                            if(!empty($kot)) echo ", " . $kot['nama'];
                                            if(!empty($prv)) echo ", " . $prv['nama'];
                                            
                                            // FIX ERROR 1054: Menggunakan isset untuk mengecek apakah kode_pos ada
                                            if(isset($rows->kode_pos) && !empty($rows->kode_pos)){
                                                echo " " . $rows->kode_pos;
                                            }
                                        }
                                    ?>
                                    </span><br>

                                    <span class="text-xs text-black-50">Penerima</span><br>
                                    <span class="small">
                                        ( <?= !empty($rows->nama_penerima) ? $rows->nama_penerima : '-' ?> No HP <?= !empty($rows->no_penerima) ? $rows->no_penerima : '-' ?> )<br>
                                        ( <?= !empty($rows->nama_penerima2) ? $rows->nama_penerima2 : '-' ?> No HP <?= !empty($rows->no_penerima2) ? $rows->no_penerima2 : '-' ?> )
                                    </span><br>

                                    <span class="text-xs text-black-50">Catatan</span><br>
                                    <span class="small"> <?= !empty($rows->catatan) ? $rows->catatan : '-'; ?> </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>

            <div class="card shadow mt-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <button class="btn btn-success" onclick="window.print()"><i class="fas fa-print"></i> Cetak Surat Jalan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg">
        <div style="background:white; border-radius:15px;" class="card shadow">
            <div id="makepdf2" class="card-body">
                
                <div class="row text-center">
                    <div class="col-3 d-flex align-items-center justify-content-end">
                        <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
                    </div>
                    <div class="col-6 mt-2">
                        <h2 style="color:orange;">Surat Jalan</h2>
                        <span>PT NUSA SENTOSA INDONESIA</span>
                    </div>
                    <div class="col-3 d-flex align-items-center justify-content-center">
                        <img style="width:50%;" class="img-fluid" src="<?= base_url('assets/img/nusafarm.png'); ?>">
                    </div>
                </div>

                <div class="row mt-2 mx-4">
                    <div class="col">
                        <hr style="border:2px solid orange;">
                    </div>
                </div>

                <div class="row mt-2 mx-4">
                    <div class="col-md-4 mb-3 mb-md-0">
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

                    <div class="col-md-8">
                        <span class="small">No Urut</span> :
                        <b><span style="font-size:15px;">Ke <?= !empty($suratjalan->no_urut) ? $suratjalan->no_urut : '-' ?></span></b><br>

                        <span class="small">Keterangan</span> :
                        <b><span style="font-size:15px;"><?= !empty($suratjalan->keterangansj) ? $suratjalan->keterangansj : '-' ?></span></b><br>
                    </div>
                </div>

                <div class="row mt-4 mx-4">
                    <div class="col text-center">
                        <div style="background:orange; color:white; padding: 5px 0;">
                            <span style="font-size:15px;"><b>Detail Pengiriman</b></span>
                        </div>
                    </div>
                </div>

                <?php
                $no = 0;
                foreach ($sapisj as $rows) {
                    $no++;
                    
                    // CEK PEMBAYARAN LUNAS / BELUM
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
                <div class="row mt-3 mx-4">
                    <div class="col">
                        <div class="row p-2" style="background:#FFE4C4; margin:0;">
                            <div class="col-2 col-md-1 text-center">
                                <span class="text-xs text-black-50">No</span><br>
                                <span class="small fw-bold"><?= $no; ?></span>
                            </div>
                            <div class="col-5 col-md-3">
                                <span class="text-xs text-black-50">Kode Unik</span><br>
                                <span class="small fw-bold"><?= !empty($rows->kode_unik) ? $rows->kode_unik : '-'; ?></span>
                            </div>
                            <div class="col-5 col-md-3">
                                <span class="text-xs text-black-50">Jenis</span><br>
                                <span class="small fw-bold"><?= !empty($rows->jenis_produk) ? $rows->jenis_produk : '-'; ?></span>
                            </div>
                            <div class="col-12 col-md-3 mt-2 mt-md-0">
                                <span class="text-xs text-black-50">Customer</span><br>
                                <span class="small fw-bold"><?= !empty($rows->nama_customer) ? $rows->nama_customer : '-'; ?></span>
                            </div>
                            <div class="col-12 col-md-2 mt-2 mt-md-0 text-md-end">
                                <span class="text-xs text-black-50">Paraf / TTD</span><br>
                                <span class="small">Penerima</span>
                            </div>
                        </div>

                        <div class="row p-2" style="background:#FFFFF0; margin:0;">
                            <div class="col-12 col-md-1"></div>
                            <div class="col-12 col-md-11">
                                <span class="text-xs text-black-50">Alamat Tujuan</span><br>
                                <span class="small fw-bold">
                                    <?php 
                                        if (empty($rows->alamat_lengkap)) { echo "-"; } else {
                                            echo $rows->alamat_lengkap;
                                            
                                            $kel = $this->db->get_where('wilayah_desa', ['id' => $rows->kelurahan])->row_array();
                                            $kec = $this->db->get_where('wilayah_kecamatan', ['id' => $rows->kecamatan])->row_array();
                                            $kot = $this->db->get_where('wilayah_kabupaten', ['id' => $rows->kota])->row_array();
                                            $prv = $this->db->get_where('wilayah_provinsi', ['id' => $rows->provinsi])->row_array();
                                            
                                            if(!empty($kel)) echo ", Kel. " . $kel['nama'];
                                            if(!empty($kec)) echo ", Kec. " . $kec['nama'];
                                            if(!empty($kot)) echo ", " . $kot['nama'];
                                            if(!empty($prv)) echo ", " . $prv['nama'];
                                            if(isset($rows->kode_pos) && !empty($rows->kode_pos)) echo " " . $rows->kode_pos;
                                        }
                                    ?>
                                </span><br>

                                <span class="text-xs text-black-50 mt-2 d-block">Penerima di Lokasi</span>
                                <span class="small">
                                    ( <?= !empty($rows->nama_penerima) ? $rows->nama_penerima : '-' ?> - HP: <?= !empty($rows->no_penerima) ? $rows->no_penerima : '-' ?> )<br>
                                    ( <?= !empty($rows->nama_penerima2) ? $rows->nama_penerima2 : '-' ?> - HP: <?= !empty($rows->no_penerima2) ? $rows->no_penerima2 : '-' ?> )
                                </span><br>

                                <span class="text-xs text-black-50 mt-2 d-block">Catatan</span>
                                <span class="small fw-bold text-danger"> <?= !empty($rows->catatan) ? $rows->catatan : '-'; ?> </span>
                            </div>
                        </div>

                        <?php if ($hasil <= 0) { ?>
                            <div class="row" style="background:Green; margin:0;">
                                <div class="col text-center p-2">
                                    <span style="color:white; font-weight:bold;">Sudah Lunas</span>
                                </div>
                            </div>
                        <?php } else { ?>
                            <div class="row" style="background:Red; margin:0;">
                                <div class="col text-center p-2">
                                    <span style="color:white; font-weight:bold;">Sisa Tagihan <b><?= "Rp " . number_format($hasil, 0, ",", "."); ?></b></span>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <?php } ?>

                <div class="row mx-4 mt-4">
                    <div class="col">
                        <h6 class="fw-bold">Perhatian :</h6>
                        <span class="small">1. Surat Jalan Ini Merupakan Bukti Resmi Penerimaan Hewan Qurban</span><br>
                        <span class="small">2. Surat Jalan Ini Bukan Bukti Penjualan, Hanya invoice Resmi Sebagai Bukti Penjualan</span><br>
                        <span class="small">3. Bukti Penerimaan Hewan Qurban Wajib Dilengkapi Dengan Foto Serah Terima Dan Di Upload Di app.nusaqu.id (Driver)</span><br>
                    </div>
                </div>

                <div class="row mx-4 mt-4 mb-4">
                    <div class="col-6"></div>
                    <div class="col-6 text-end">
                        <span class="small fw-bold">CEO PT NUSA SENTOSA INDONESIA</span><br>
                        <img style="width:120px; margin: 10px 0;" class="img-fluid" src="<?= base_url('assets/img/ttd.png'); ?>"><br>
                        <span class="mt-2 fw-bold text-decoration-underline">Nanang Sugiarto</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>