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
        <div class="row">
        <div class="col">
                <div style="border-radius:15px;" class="card shadow">
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    Informasi Tujuan
                </div>
                <div class="card-body">

                <div class="row ">
                    <div class="col">
                        <span class="text-black-50 text-xs">Alamat</span>
                    </div>
                 </div>

                 <div class="row">
                    <div class="col">
                    <?PHP if ($query == null) {
                            echo "Belum Ada";
                        } elseif ($query['alamat'] == null) {
                            echo "Belum Ada";
                        } else {
                            echo $query['alamat'] ;
                        } ?>
                    
                    </div>
                 </div>

                 <div class="row mt-1">
                    <div class="col">
                        <span class="text-black-50 text-xs">Provinsi</span>
                    </div>
                    <div class="col">
                        <span class="text-black-50 text-xs">Kota</span>
                    </div>
                 </div>

                 <div class="row">
                    <div class="col">
                    <?PHP if ($query == null) {
                            echo "Belum Ada";
                        } elseif ($query['provinsi'] == null) {
                            echo "Belum Ada";
                        } else {
        
                            $query15 = $this->db->get_where('wilayah_provinsi', ['id' => $query['provinsi']])->row_array();

                            echo $query15['nama'] ;
                        } ?>
                    </div>
                    <div class="col">
                    <?PHP if ($query == null) {
                            echo "Belum Ada";
                        } elseif ($query['kota'] == null) {
                            echo "Belum Ada";
                        } else {

                            $query16 = $this->db->get_where('wilayah_kabupaten', ['id' => $query['kota']])->row_array();

                            echo $query16['nama'] ;
                        } ?>
                    </div>
                 </div>

                 <div class="row mt-1 ">
                    <div class="col">
                        <span class="text-black-50 text-xs">Kecamatan</span>
                    </div>
                    <div class="col">
                        <span class="text-black-50 text-xs">Kelurahan</span>
                    </div>
                 </div>

                 <div class="row">
                    <div class="col">
                    <?PHP if ($query == null) {
                            echo "Belum Ada";
                        } elseif ($query['kecamatan'] == null) {
                            echo "Belum Ada";
                        } else {

                            $query17 = $this->db->get_where('wilayah_kecamatan', ['id' => $query['kecamatan']])->row_array();

                            echo $query17['nama'] ;
                            
                        } ?>
                    </div>
                    <div class="col">
                    <?PHP if ($query == null) {
                            echo "Belum Ada";
                        } elseif ($query['kelurahan'] == null) {
                            echo "Belum Ada";
                        } else {

                            $query18 = $this->db->get_where('wilayah_desa', ['id' => $query['kelurahan']])->row_array();

                            echo $query18['nama'] ;

                          
                        } ?>
                    </div>
                 
                </div>


                <div class="row mt-1 ">
                    <div class="col">
                        <span class="text-black-50 text-xs">Kode Pos</span>
                    </div>
                    <div class="col">
                     <span class="text-black-50 text-xs">Gmap</span>
                    </div>
                 </div>

                 <div class="row mt-1 ">
                    <div class="col">
                    <?PHP if ($query == null) {
                            echo "Belum Ada";
                        } elseif ($query['kode_pos'] == null) {
                            echo "Belum Ada";
                        } else {
                            echo $query['kode_pos'] ;
                        } ?>
                    </div>
                    <div class="col">
                    <?PHP if ($query == null) {
                            echo "Belum Ada";
                        } elseif ($query['gmap'] == null) {
                            echo "Belum Ada";
                        } else {
                            echo $query['gmap'] ;
                        } ?>
                    </div>
                 </div>

                 <div class="row mt-1 ">
                    <div class="col">
                        <span class="text-black-50 text-xs">Nama Penerima</span>
                    </div>
                    <div class="col">
                     <span class="text-black-50 text-xs">No Penerima</span>
                    </div>
                 </div>

                 <div class="row mt-1 ">
                    <div class="col">
                    <?PHP if ($query == null) {
                            echo "Belum Ada";
                        } elseif ($query['nama_penerima'] == null) {
                            echo "Belum Ada";
                        } else {
                            echo $query['nama_penerima'] ;
                        } ?>
                    </div>
                    <div class="col">
                    <?PHP if ($query == null) {
                            echo "Belum Ada";
                        } elseif ($query['no_penerima'] == null) {
                            echo "Belum Ada";
                        } else {
                            echo $query['no_penerima'] ;
                        } ?>
                    </div>
                 </div>

                 <div class="row mt-1 ">
                    <div class="col">
                        <span class="text-black-50 text-xs">Nama Penerima 2</span>
                    </div>
                    <div class="col">
                     <span class="text-black-50 text-xs">No Penerima 2</span>
                    </div>
                 </div>

                 <div class="row mt-1 ">
                    <div class="col">
                    <?PHP if ($query == null) {
                            echo "Belum Ada";
                        } elseif ($query['nama_penerima2'] == null) {
                            echo "Belum Ada";
                        } else {
                            echo $query['nama_penerima2'] ;
                        } ?>
                    </div>
                    <div class="col">
                    <?PHP if ($query == null) {
                            echo "Belum Ada";
                        } elseif ($query['no_penerima2'] == null) {
                            echo "Belum Ada";
                        } else {
                            echo $query['no_penerima2'] ;
                        } ?>
                    </div>
                 </div>

                 <div class="row mt-1 ">
                    <div class="col">
                        <span class="text-black-50 text-xs">Nama Penerima 3</span>
                    </div>
                    <div class="col">
                     <span class="text-black-50 text-xs">No Penerima 3</span>
                    </div>
                 </div>

                 <div class="row mt-1 ">
                    <div class="col">
                    <?PHP if ($query == null) {
                            echo "Belum Ada";
                        } elseif ($query['nama_penerima3'] == null) {
                            echo "Belum Ada";
                        } else {
                            echo $query['nama_penerima3'] ;
                        } ?>
                    </div>
                    <div class="col">
                    <?PHP if ($query == null) {
                            echo "Belum Ada";
                        } elseif ($query['no_penerima3'] == null) {
                            echo "Belum Ada";
                        } else {
                            echo $query['no_penerima3'] ;
                        } ?>
                    </div>
                 </div>

                 <div class="row mt-1 ">
                    <div class="col">
                        <span class="text-black-50 text-xs">Hari Kirim</span>
                    </div>
                    <div class="col">
                     <span class="text-black-50 text-xs">Sesi Kirim</span>
                    </div>
                 </div>

                 <div class="row mt-1 ">
                    <div class="col">
                        <?PHP if ($query == null) {

                            echo "Belum Ada";

                        } elseif ($query['tanggal_kirim'] == null) {

                            echo "Belum Ada";

                        } else {

                            if ( $query['tanggal_kirim'] == 1) {

                                echo "H-7";

                             } elseif ( $query['tanggal_kirim'] == 2) {

                                echo "H-6";

                             } elseif ( $query['tanggal_kirim'] == 3) {

                                echo "H-5";

                             } elseif ( $query['tanggal_kirim'] == 4) {

                                echo "H-4";

                             } elseif ( $query['tanggal_kirim'] == 5) {

                                echo "H-3";

                             } elseif ( $query['tanggal_kirim'] == 6) {

                                echo "H-2";

                             } elseif ( $query['tanggal_kirim'] == 7) {

                                echo "H-1";

                             } elseif ( $query['tanggal_kirim'] == 8) {

                                echo "H";

                             } elseif ( $query['tanggal_kirim'] == 9) {

                                echo "H+1";

                             } elseif ( $query['tanggal_kirim'] == 10) {

                                echo "H+2";

                             } elseif ( $query['tanggal_kirim'] == 11) {

                                echo "H+3";

                             } else {
                                echo "Pilih Hari";
                             }

                           

                        } ?>
                    </div>
                    <div class="col">
                    <?PHP if ($query == null) {
                            echo "Belum Ada";
                        }elseif ($query['sesi_kirim'] == null) {
                            echo "Belum Ada";
                        } else {

                            if ( $query['sesi_kirim'] == 1) {

                                echo "Sesi 1 (Jam 12 Malam - Jam 12 Siang)";

                             } elseif ( $query['sesi_kirim'] == 2) {

                                echo "Sesi 2 (Jam 12 Siang - Jam 12 Malam)";

                             } else {

                                echo "Pilih Sesi";

                             }
                            
                        } ?>
                    </div>
                 </div>

                 <div class="row mt-1 ">
                    <div class="col">
                        <span class="text-black-50 text-xs">Sertifikat</span>
                    </div>
                    <div class="col">
                    <span class="text-black-50 text-xs">Keadaan</span>
                    </div>
                 </div>

                 <div class="row mt-1 ">
                    <div class="col">
                    <?PHP if ($query == null) {
                            echo "Belum Ada";
                        } elseif ($query['sertifikat'] == null) {
                            echo "Belum Ada";
                        } else {
                            echo $query['sertifikat'] ;
                        } ?>
                    </div>
                    <div class="col">
                    <?PHP if ($query == null) {
                            echo "Belum Ada";
                        } elseif ($query['keadaan'] == null) {
                            echo "Belum Ada";
                        } else {
                            echo $query['keadaan'] ;
                        } ?>
                    </div>
                 </div>

                 <div class="row mt-1 ">
                    <div class="col">
                        <span class="text-black-50 text-xs">Catatan</span>
                    </div>
                    <div class="col">
                    <span class="text-black-50 text-xs"></span>
                    </div>
                 </div>

                 <div class="row mt-1 ">
                    <div class="col">
                    <?PHP if ($query == null) {
                            echo "Belum Ada";
                        } elseif ($query['catatan'] == null) {
                            echo "Belum Ada";
                        } else {
                            echo $query['catatan'] ;
                        } ?>
                    </div>
                    <div class="col">
                    
                    </div>
                 </div>

                 <div class="row mt-3">
                     <div class="col">
                     <a href="<?php echo site_url('customer/edit_alamatproduk/'.$menu) ?>" class="btn btn-xs" style="border-radius:15px;background:#FBB600;color:white;"><i class="fas fa-edit"></i> Update Alamat</a>
                    
                     </div>
                 </div>
                </div>

                
                                 
                </div>
                
            </div>
        </div>

       
        
        <!-- Content Row -->
        <div class="row">
        
           
            <div class="col mt-3">
                <div style="border-radius:15px;" class="card shadow" >
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    Detail Pengiriman
                </div>
                <div class="card-body">

                <div class="row">
                                <div class="col">
                                    <ul class="timeline">
                                        <li>
                                            <?php

                                            if ($status  == null) {
                                                echo "Belum Ada Surat Jalan";
                                            } else {
                                                if ($status['posisi_suratjalan'] == 1) {
                                                    
                                                    echo " <a style='color:orange;'><h5>nusaQu Bogor</h5></a>";
                                                    echo " <p>Jl Kandang Sapi, RT.02/RW.08, Sasak Panjang, Kec. Tajur Halang, Kabupaten Bogor, Jawa Barat 16320</p>";

                                                } elseif ($status['posisi_suratjalan'] == 2) {

                                                    echo " <a style='color:orange;'><h5>nusaQu Depok</h5></a>";
                                                    echo " <p>Gg. Mede No.57, RT.002/RW.7, Sukatani, Kec. Tapos, Kota Depok, Jawa Barat 16454</p>";

                                                } elseif ($status['posisi_suratjalan'] == 3) {

                                                    echo " <a style='color:orange;'><h5>Kambing/Domba</h5></a>";
                                                    echo " <p>Jl Kandang Sapi, RT.02/RW.08, Sasak Panjang, Kec. Tajur Halang, Kabupaten Bogor, Jawa Barat 16320</p>";

                                                } else {
                                                    echo "Belum Ada Surat Jalan";
                                                }
                                            }

                                               

                                            ?>
                                           
                                            
                                           

                                        </li>
                                        

                                            <?php 

                                                if ($status == null) {

                                                    echo "";

                                                } else {

                                                    $kodesj = $status['kode_suratjalan'];
                                                
                                                    $this->db->select('*');
                                                    $this->db->from('pengiriman');
                                                    $this->db->join('driver','pengiriman.id_driver = driver.id_driver');
                                                    $this->db->where('pengiriman.kode_suratjalan', $kodesj);
                                                    
                                                    $driver = $this->db->get()->row_array();
                                                                
    
                                                    if ($driver == null) {
    
                                                        echo "";
    
                                                    } else {
                                                        
                                                        
                                                        if ($status['status'] == 1) {

                                                            $statuskirim = "Persiapan Dikirim";

                                                            echo "
                                                        <li>
                                                        
                                                        <a  style='color:orange;'>".$statuskirim."</a>
                                                
                                                        <p><div class='row'>
                                                            <div class='col-4'>
                                                            <img style='width:100%;' class='img-fluid' src='". base_url('assets/img/fotoproduct/' . $driver['foto_driver'])."'>
                                                            
                                                            </div>
                                                            <div class='col-8'>
                                                                <span>". $driver['nama_driver'] ."</span><br>
                                                                <span>". $driver['no_driver'] ."</span><br>
                                                                <span>". $driver['plat_nomor'] ."</span>
                                                            </div>
                                                        </div></p>

                                            
                                                        
                                                        </li>";

                                                        } else if ($status['status'] == 2) {

                                                            $statuskirim = "Sudah Dikirim";

                                                            echo "
                                                            <li>
                                                            
                                                            <a  style='color:orange;'>".$statuskirim."</a>
                                                    
                                                            <p><div class='row'>
                                                                <div class='col-4'>
                                                                <img style='width:100%;' class='img-fluid' src='". base_url('assets/img/fotoproduct/' . $driver['foto_driver'])."'>
                                                                </div>
                                                                <div class='col-8'>
                                                                    <span>". $driver['nama_driver'] ."</span><br>
                                                                    <span>". $driver['no_driver'] ."</span><br>
                                                                    <span>". $driver['plat_nomor'] ."</span>
                                                                </div>
                                                            </div></p>
                                                            
        
                                                            <a class='p-2' style='border-radius:5px;background:#FBB600;color:white;' data-toggle='collapse' href='#collapseExample".$status['id_sritem']."' role='button' aria-expanded='false' aria-controls='collapseExample'>
                                                                Lihat Foto <i class='fas fa-caret-down'></i>
                                                            </a>
                                                            <div class='collapse' style='border-radius:15px;' id='collapseExample".$status['id_sritem']."'>
                                                                <div class='card card-body' style='border-radius:15px;'>
                                                                
                                                                <img style='border-radius:15px;width:100%;' class='card-img-top' src='".base_url('assets/img/buktitransfer/' .$status['img_berangkat'] )."' alt='Card image cap'>
        
                                                                </div>
                                                            </div>
                                                            </li>
                                                            
                                                            ";

                                                        } elseif ($status['status'] == 3) {

                                                            $statuskirim = "Terkirim";

                                                            echo "<li>
                                                            
                                                            <a  style='color:orange;'>".$statuskirim."</a>
                                                    
                                                            <p><div class='row'>
                                                                <div class='col-4'>
                                                                <img style='width:100%;' class='img-fluid' src='". base_url('assets/img/fotoproduct/' . $driver['foto_driver'])."'>
                                                                </div>
                                                                <div class='col-8'>
                                                                    <span>". $driver['nama_driver'] ."</span><br>
                                                                    <span>". $driver['no_driver'] ."</span><br>
                                                                    <span>". $driver['plat_nomor'] ."</span>
                                                                </div>
                                                            </div></p>
                                                            
        
                                                            <a class='p-2' style='border-radius:5px;background:#FBB600;color:white;' data-toggle='collapse' href='#collapseExample".$status['id_sritem']."' role='button' aria-expanded='false' aria-controls='collapseExample'>
                                                                Lihat Foto <i class='fas fa-caret-down'></i>
                                                            </a>
                                                            <div class='collapse' style='border-radius:15px;' id='collapseExample".$status['id_sritem']."'>
                                                                <div class='card card-body' style='border-radius:15px;'>
                                                                
                                                                <img style='border-radius:15px;width:100%;' class='card-img-top' src='".base_url('assets/img/buktitransfer/' .$status['img_berangkat'] )."' alt='Card image cap'>
        
                                                                </div>
                                                            </div>
                                                            </li>
                                                            
                                                            <li>

                                                            <a  style='color:orange;'>Selesai</a>
                                            
                                                            <p>".$query['alamat']."
                                                            </p>

                                                            <a class='p-2' style='border-radius:5px;background:#FBB600;color:white;' data-toggle='collapse' href='#collapseExample' role='button' aria-expanded='false' aria-controls='collapseExample'>
                                                        Lihat Foto <i class='fas fa-caret-down'></i></a><div class='collapse' style='border-radius:15px;' id='collapseExample'><div class='card card-body' style='border-radius:15px;'>
                                                        <img style='border-radius:15px;width:100%;' class='card-img-top' src='".base_url('assets/img/buktitransfer/' .$status['img_sampai'] )."' alt='Card image cap'></div></div>

                                                            </li>
                                                            
                                                            ";
                                                            
                                                        }


                                                       
    
                                                    }

                                                }

                                               

                                            ?>

                                            
                                       
                                    </ul>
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

