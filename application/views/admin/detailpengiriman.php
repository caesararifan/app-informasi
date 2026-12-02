<!-- Begin Page Content -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>

    </div>

    <!-- Content Row -->
    <!-- Content Row -->
    <div class="row mb-4">

        <div class="col-lg-4">
            <div class="card shadow">

                <div class="card-body">

                    <div class="row">
                        <div class="col">
                            <h2>Surat Jalan</h2>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <span class="text-xs">Kode</span><br>
                            <?= $suratjalan->kode_suratjalan; ?>

                        </div>
                        <div class="col">
                            <span class="text-xs">Status</span><br>
                            <?php if ($suratjalan->statussj == 1) {
                                    
                                                            echo "<span class='bg-primary text-light text-center'> Persiapan Dikirim </span>";
                                
                                                        } else if ($suratjalan->statussj == 2) {
                                
                                                            echo "<span class='bg-info text-light text-center'> Sudah Dikirim </span>";
                                
                                                        } else if ($suratjalan->statussj == 3) {
                                
                                                            echo "<span class='bg-success text-light text-center'> Terkirim </span>";
                                
                                                        } else {
                                                            
                                                            echo "<span class='bg-danger text-light text-center'>Belum Dikirim </span>";
                                                        } ?>

                        </div>


                    </div>

                    <div class="row mt-2">
                        <div class="col">
                            <span class="text-xs">Tanggal Kirim</span><br>
                            <?PHP if ($suratjalan->srtgl_kirim == null) {

                                                            echo "Belum Ada";

                                                        } else {

                                                            if ( $suratjalan->srtgl_kirim == 1) {

                                                                echo "H-7";

                                                            } elseif ( $suratjalan->srtgl_kirim == 2) {

                                                                echo "H-6";

                                                            } elseif ( $suratjalan->srtgl_kirim == 3) {

                                                                echo "H-5";

                                                            } elseif ( $suratjalan->srtgl_kirim == 4) {

                                                                echo "H-4";

                                                            } elseif ( $suratjalan->srtgl_kirim == 5) {

                                                                echo "H-3";

                                                            } elseif ( $suratjalan->srtgl_kirim == 6) {

                                                                echo "H-2";

                                                            } elseif ( $suratjalan->srtgl_kirim == 7) {

                                                                echo "H-1";

                                                            } elseif ( $suratjalan->srtgl_kirim == 8) {

                                                                echo "H";

                                                            } elseif ( $suratjalan->srtgl_kirim == 9) {

                                                                echo "H+1";

                                                            } elseif ( $suratjalan->srtgl_kirim == 10) {

                                                                echo "H+2";

                                                            } elseif ( $suratjalan->srtgl_kirim == 11) {

                                                                echo "H+3";

                                                            } else {
                                                                echo "Pilih Hari";
                                                            }
                                                        

                                                        } ?>

                        </div>
                        <div class="col">
                            <span class="text-xs">Sesi Kirim</span><br>
                            <?PHP if ($suratjalan->statussj == null) {

                                                                echo "Belum Ada";

                                                            } else {

                                                                if ( $suratjalan->statussj == 1) {

                                                                    echo "Sesi 1";

                                                                } elseif ( $suratjalan->statussj == 2) {

                                                                    echo "Sesi 2";

                                                                } else {

                                                                    echo "Pilih Sesi";

                                                                }
                                                            
                                                        } ?>

                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col">
                            <span class="text-xs"> No Urut </span><br>
                            <?= $suratjalan->no_urut; ?>
                        </div>
                        <div class="col">

                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col">
                            <h2>Driver</h2>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col">
                            <span class="text-xs">Driver</span><br>
                            <?= $pengiriman->nama_driver; ?>

                        </div>
                        <div class="col">
                            <span class="text-xs">Plat</span><br>
                            <?= $pengiriman->plat_nomor; ?>

                        </div>


                    </div>

                    <div class="row mt-2">
                        <div class="col">
                            <span class="text-xs">No Driver</span><br>
                            <?= $pengiriman->no_driver; ?>

                        </div>
                        <div class="col">


                        </div>
                    </div>




                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header">
                    Data Sapi
                </div>
                <div class="card-body">

                    <?php
                            $no = 0;
                            foreach($sapisj as $rows){ 
                                $no++
                            ?>
                    <div class="row">
                        <div class="col">

                            <div class="row ml-2 mr-2  p-2" style="background:#FFE4C4;">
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
                                    <?php $kode_unik2 = $rows->id_product;  
                                                $queryproduk = "SELECT *
                                                            FROM `customer` JOIN `pemesanan`
                                                            ON `customer`.`id_customer` = `pemesanan`.`id_customer`
                                                            JOIN `item_product`
                                                            ON `pemesanan`.`invoice` = `item_product`.`invoice`
                                                            WHERE `item_product`.`id_product` = $kode_unik2
                                            ";

                                                $cssapi = $this->db->query($queryproduk)->row_array(); 
                                                
                                                echo $cssapi['nama_customer'];

                                                ?>
                                </div>

                                <div class="col">
                                    <span class="text-xs">Status</span><br>
                                    <?php if ($rows->status == null) {
                                
                                                echo " <span class='bg-danger text-light'> Belum Ada Surat jalan </span>";

                                            } else {

                                            if ($rows->status == 1) {
                                                        
                                                echo "<span class='bg-primary text-light'> Persiapan Dikirim </span>";

                                            } else if ($rows->status == 2) {

                                                echo "<span class='bg-info text-light'> Proses kirim </span>";

                                            } else if ($rows->status == 3) {

                                                echo "<span class='bg-success text-light'> Terkirim </span>";

                                            } else {
                                                
                                                echo "<span class='bg-warning text-dark'> Sudah Ada Surat Jalan </span>";
                                            }
                                            } ?>
                                </div>
                            </div>

                            <div class="row ml-2 mr-2 mb-3 p-2" style="background:#F8F8FF;">

                                <div class="col">
                                    <span class="text-xs">Alamat</span><br>
                                    <?php
                                


                                $kode_unik3 = $rows->id_product;  
                                $alamatproduk2 = "SELECT *
                                                    FROM alamat_produk3
                                                    JOIN alamat ON alamat_produk3.id_alamat = alamat.id_alamat
                                                    WHERE alamat_produk3.id_product = $kode_unik3";
                                                 $alamatproduk = $this->db->query($alamatproduk2)->result_array();  
                                                
                                            
                                                foreach($alamatproduk as $rows2){ 

                                                    if ($alamatproduk == null) {
                                                        echo "Belum ada";
                                                        
                                                    } else {
                                                        echo $rows2['alamat_lengkap'] ?>

                                    , Kel.
                                    <?php $query17 = $this->db->get_where('wilayah_desa', ['id' => $rows2['kelurahan']])->row_array(); echo $query17['nama']; ?>

                                    , Kec.
                                    <?php $query18 = $this->db->get_where('wilayah_kecamatan', ['id' => $rows2['kecamatan']])->row_array(); echo $query18['nama']; ?>

                                    ,
                                    <?php $query19 = $this->db->get_where('wilayah_kabupaten', ['id' => $rows2['kota']])->row_array(); echo $query19['nama']; ?>
                                    ,
                                    <?php $query20 = $this->db->get_where('wilayah_provinsi', ['id' => $rows2['provinsi']])->row_array(); echo $query20['nama']; ?>
                                    <?php echo $rows2['kode_pos']; }?>


                                    <?php

                                             $list = '';

                                            
                                             $list .= 'Akan ada *driver nusaQu* yang menghubungi anda jika sudah memulai pengiriman dan akan mengirim *live location whatsapp* agar anda bisa memantau secara realtime%0A%0A';
                                             $list .= 'Terkait status pengiriman dan detail driver bisa dilihat di member area customer atau di app.nusaqu.id %0A%0A';
                                             $list .= 'Terima Kasih';
                                                    
                                            $nowacs = $rows2['no_penerima'];
                                            
                                            echo "<br><br><a target='_blank' href='https://wa.me/$nowacs?text=Hallo *".$rows2['nama_penerima']."*, Alhamdulillah Hewan Qurban Anda ".$rows->kode_unik." Sesuai Surat Jalan *".$suratjalan->kode_suratjalan."* Sedang Dalam *Persiapan Pengiriman*%0A%0A$list' class='btn btn-sm btn-success'><i class='fab fa-whatsapp'></i> Konfirmasi Pengiriman</a>
"; ?>
                                    <?php  } ?>


                                    <!-- Tambahkan di samping tombol konfirmasi pengiriman WhatsApp -->
                                
                                            <?php 
                                                if ($rows->status == 1) {
                                                    echo "<button data-toggle='modal' data-target='#modalShow".$rows->id_product."' style='border-radius:15px;background:#FBB600;color:white;' class='btn btn-sm'>
                                                        <span class='fas fa-truck'></span> Mulai Kirim
                                                    </button>";
                                                } else if ($rows->status == 2) {
                                                    echo "<button data-toggle='modal' data-target='#modalShow2".$rows->id_product."' style='border-radius:15px;' class='btn btn-sm btn-primary'>
                                                        <span class='fas fa-shipping-fast'></span> Pengiriman Selesai
                                                    </button>";
                                                } elseif ($rows->status == 3) {
                                                    echo "<button data-toggle='modal' data-target='#modalDetailFoto".$rows->id_product."' style='border-radius:15px;' class='btn btn-sm btn-success'>
                                                        <span class='fas fa-check-circle'></span> Sudah Sampai
                                                    </button>";

                                                      
                                                }
                                                ?>
                                   

                                </div>

                            </div>

                        <div class="row ml-2 mr-2 mb-3 p-2" style="background:#F8F8FF;">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col">
                                    <span class="text-black-50 text-xs">Foto Berangkat</span>
                                </div>
                                <div class="col">
                                    <span class="text-black-50 text-xs">Foto Sampai</span>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <?php if ($rows->img_berangkat == null) {
                            echo "Belum Ada";
                        } else { ?>
                                    <a href="#" data-toggle="modal" data-target="#modalBerangkat<?php echo $no; ?>">
                                        <img style="border-radius:15px;width:70%;" class="card-img-top"
                                            src="<?= base_url('assets/img/buktitransfer/' . $rows->img_berangkat) ?>"
                                            alt="Foto Berangkat">
                                    </a>
                                    <br>
                                    <span class="text-xs"><?= date('d M Y, H:i', strtotime($rows->waktu_berangkat)) ?> WIB
                                    </span>
                                    <?php } ?>
                                </div>
                                <div class="col">
                                    <?php if ($rows->img_sampai == null) {
                            echo "Belum Ada";
                        } else { ?>
                                    <a href="#" data-toggle="modal" data-target="#modalSampai<?php echo $no; ?>">
                                        <img style="border-radius:15px;width:70%;" class="card-img-top"
                                            src="<?= base_url('assets/img/buktitransfer/' . $rows->img_sampai) ?>"
                                            alt="Foto Sampai">
                                    </a>
                                    <br>
                                    <span class="text-xs"><?= date('d M Y, H:i', strtotime($rows->waktu_sampai)) ?> WIB
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>

                   <!-- Modal Foto Berangkat -->
<div class="modal fade" id="modalBerangkat<?php echo $no; ?>" tabindex="-1" role="dialog"
    aria-labelledby="modalBerangkatLabel<?php echo $no; ?>" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalBerangkatLabel<?php echo $no; ?>">Foto Berangkat</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <img src="<?= base_url('assets/img/buktitransfer/' . $rows->img_berangkat) ?>"
                     alt="Foto Berangkat" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<!-- Modal Foto Sampai -->
<div class="modal fade" id="modalSampai<?php echo $no; ?>" tabindex="-1" role="dialog"
    aria-labelledby="modalSampaiLabel<?php echo $no; ?>" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalSampaiLabel<?php echo $no; ?>">Foto Sampai</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <img src="<?= base_url('assets/img/buktitransfer/' . $rows->img_sampai) ?>"
                     alt="Foto Sampai" class="img-fluid">
            </div>
        </div>
    </div>
</div>




                        </div>

                    </div>
                    <?php }?>

                  <?php
                        $status = null;
                        if (!empty($sapisj)) {
                            foreach($sapisj as $rowsh){
                                $status = $rowsh->status;
                            }
                        }

                        $kode_suratjalan = $this->uri->segment(3); // atau pastikan variabel ini sudah ada sebelumnya
                        $query = $this->db->get_where('surat_jalan', ['kode_suratjalan' => $kode_suratjalan])->row_array();

                        $statussj = $query['statussj'] ?? null;

                        if ($status == 3 && $statussj == 2) {
                            echo "<button data-toggle='modal' data-target='#modalselesai' style='border-radius:15px;' class='btn btn-success btn-block'><span class='fas fa-eye'></span> Selesai Kirim</button>";
                        }
                        ?>


                </div>
            </div>


            <!-- <div class="card shadow mt-4">
                <div class="card-header">
                    Bukti Foto
                </div>
                <div class="card-body">

                    <?php
        $no = 0;
        foreach($sapisj as $rows){ 
            $no++;
        ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row mt-2">
                                <div class="col">
                                    <span class="text-black-50 text-xs">Foto Berangkat</span>
                                </div>
                                <div class="col">
                                    <span class="text-black-50 text-xs">Foto Sampai</span>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <?php if ($rows->img_berangkat == null) {
                            echo "Belum Ada";
                        } else { ?>
                                    <a href="#" data-toggle="modal" data-target="#imageModal<?php echo $no; ?>">
                                        <img style="border-radius:15px;width:70%;" class="card-img-top"
                                            src="<?= base_url('assets/img/buktitransfer/' . $rows->img_berangkat) ?>"
                                            alt="Foto Berangkat">
                                    </a>
                                    <?php } ?>
                                </div>
                                <div class="col">
                                    <?php if ($rows->img_sampai == null) {
                            echo "Belum Ada";
                        } else { ?>
                                    <a href="#" data-toggle="modal" data-target="#imageModal<?php echo $no; ?>">
                                        <img style="border-radius:15px;width:70%;" class="card-img-top"
                                            src="<?= base_url('assets/img/buktitransfer/' . $rows->img_sampai) ?>"
                                            alt="Foto Sampai">
                                    </a>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div> -->

                    <!-- Modal for displaying the image -->
                    <!-- <div class="modal fade" id="imageModal<?php echo $no; ?>" tabindex="-1" role="dialog"
                        aria-labelledby="imageModalLabel<?php echo $no; ?>" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="imageModalLabel<?php echo $no; ?>">Lihat Gambar</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <img src="<?= base_url('assets/img/buktitransfer/' . $rows->img_berangkat) ?>"
                                        alt="Foto Berangkat" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php } ?>

                </div>
            </div> -->

            <div class="card shadow mt-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                           asddas
                        </div>
                        </div>
                        </div>

                        

    </div>



</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->
<?php foreach($sapisj as $rows){ 
     ?>
<div id="modalShow<?= $rows->id_product ?>" class="modal fade" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Foto Mulai Kirim</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form class="form-horizontal" method="post" action="<?php echo base_url('admin/mulai_kirim');?>"
                enctype="multipart/form-data" />

            <div class="modal-body">

                <input type="hidden" name="id_product" value="<?= $rows->id_product; ?>">
                <input type="hidden" name="kode_suratjalan" value="<?= $suratjalan->kode_suratjalan; ?>">

                <div class="form-group">
                    <label for="exampleFormControlFile1">Upload Foto</label>
                    <input type="file" name="img_berangkat" class="form-control-file" id="exampleFormControlFile1">
                </div>



            </div>
            <div class="modal-footer">

                <button type="submit" class="btn btn-primary">Upload</button>
            </div>
            </form>
        </div>
    </div>
</div>
<?php } ?>

<?php foreach($sapisj as $rows){ 
     ?>
<div id="modalShow2<?= $rows->id_product ?>" class="modal fade" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Foto Sampai Kirim</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form class="form-horizontal" method="post" action="<?php echo base_url('admin/sampai_kirim');?>"
                enctype="multipart/form-data" />

            <div class="modal-body">

                <input type="hidden" name="id_product" value="<?= $rows->id_product; ?>">
                <input type="hidden" name="kode_suratjalan" value="<?= $suratjalan->kode_suratjalan; ?>">

                <div class="form-group">
                    <label for="exampleFormControlFile1">Upload Foto</label>
                    <input type="file" name="img_sampai" class="form-control-file" id="exampleFormControlFile1">
                </div>



            </div>
            <div class="modal-footer">

                <button type="submit" class="btn btn-primary">Upload</button>
            </div>
            </form>
        </div>
    </div>
</div>
<?php } ?>


<div class="modal fade" id="modalselesai" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Konfirmasi Selesai ?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <form class="form-horizontal" method="post" action="<?php echo base_url('admin/selesai_kirim');?>"
                enctype="multipart/form-data" />
            <div class="modal-body">Klik Selesai, Untuk Konfirmasi Selesai
                <input type="hidden" name="kode_suratjalan" value="<?= $suratjalan->kode_suratjalan; ?>">
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Selesai</button>
            </div>
            </form>
        </div>
    </div>
</div>

<script>
function simpanPerubahan() {
    let data = {
        kode: document.getElementById("kode").value,
        status: document.getElementById("status").value,
        tanggal: document.getElementById("tanggal").value,
        sesi: document.getElementById("sesi").value,
        noUrut: document.getElementById("noUrut").value,
        driver: document.getElementById("driver").value,
        plat: document.getElementById("plat").value,
        noDriver: document.getElementById("noDriver").value,
        noSapi: document.getElementById("noSapi").value,
        kodeUnik: document.getElementById("kodeUnik").value,
        namaPembeli: document.getElementById("namaPembeli").value,
        statusSapi: document.getElementById("statusSapi").value,
        alamat: document.getElementById("alamat").value
    };

    console.log("Perubahan disimpan:", data);
    alert("Data berhasil disimpan!");
}
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>