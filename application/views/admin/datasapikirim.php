 <!-- Begin Page Content -->
 <div class="container-fluid">
     <!-- Page Heading -->
     <div class="d-sm-flex align-items-center justify-content-between mb-4">
         <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
     </div>
     <!-- Content Row -->
     <div class="row">
         <!-- Area Chart -->
         <div class="col-xl col-lg">
             <div class="card shadow mb-4">
                 <!-- Card Header - Dropdown -->
                 <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                 <a href="<?= base_url('admin/tambah_alamatkirim') ?>" class="btn btn-primary">Tambah Alamat Kirim</a>
                 </div>
                 <!-- Card Body -->
                 <div class="card-body">
                 <div class="table-responsive text-nowrap">
                     <table id="table1" class="table">
                     <thead>
                             <tr>
                                 <th>No</th>
                                 <th>Kode Unik</th>
                                 <th>Pembeli</th>
                                 <th>No Hp</th>
                                 <th>Sertifikat</th>
                                 <th>Alamat</th>
                                 <th>Provinsi</th>
                                 <th>Kabupaten</th>
                                 <th>Kecamatan</th>
                                 <th>Kelurahan</th>
                                 <th>Kode pos</th>
                                 <th>Tanggal Kirim</th>
                                 <th>Sesi Kirim</th>
                                 <th>Action</th>
                             </tr>
                         </thead>
                         <tbody>

                            <?php
                                $count = 0;  
                                foreach($datasapikirim as $rows){ 
                                $count++;

                                ?>
                                
                                <tr>
                                 <td> <?= $count; ?> </td>
                                 <td> <?= $rows['kode_unik'] ?> </td>
                                 <td>
                                    <?php $kode_unik2 = $rows['id_product'];  
                                     $queryproduk = "SELECT *
                                                FROM `customer` JOIN `pemesanan`
                                                ON `customer`.`id_customer` = `pemesanan`.`id_customer`
                                                JOIN `item_product`
                                                ON `pemesanan`.`invoice` = `item_product`.`invoice`
                                                WHERE `item_product`.`id_product` = $kode_unik2
                                ";

                                    $status1 = $this->db->query($queryproduk)->row_array(); 
                                    
                                    echo $status1['nama_customer'];
                                    ?>
                                    
                                 </td>
                                 <td><?= $status1['no_customer'] ?></td>
                                 <td><?= $rows['sertifikat']; ?></td>
                                 <td><?= $rows['alamat_lengkap']; ?></td>
                                 <td>

                                 <?PHP if ($rows['provinsi'] == null) {
                                        echo "Belum Ada";
                                    } else {

                                        $query17 = $this->db->get_where('wilayah_provinsi', ['id' => $rows['provinsi']])->row_array();

                                        echo $query17['nama'] ;
                                        
                                    } ?>

                                 </td>
                                 <td>

                                    <?PHP if ($rows['kota'] == null) {
                                        echo "Belum Ada";
                                    } else {

                                        $query18 = $this->db->get_where('wilayah_kabupaten', ['id' => $rows['kota']])->row_array();

                                        echo $query18['nama'] ;
                                        
                                    } ?>

                                 <td>
                                    <?PHP if ($rows['kecamatan'] == null) {
                                        echo "Belum Ada";
                                    } else {

                                        $query18 = $this->db->get_where('wilayah_kecamatan', ['id' => $rows['kecamatan']])->row_array();

                                        echo $query18['nama'] ;
                                        
                                    } ?>
                                 </td>

                                 
                                 <td>
                                    <?PHP if ($rows['kelurahan'] == null) {
                                            echo "Belum Ada";
                                        } else {

                                            $query19 = $this->db->get_where('wilayah_desa', ['id' => $rows['kelurahan']])->row_array();

                                            echo $query19['nama'] ;
                                            
                                        } ?>
                                 </td>
                                 <td>
                                   <?= $rows['kode_pos']; ?>
                                 </td>
                                 <td>
                                    <?PHP if ($rows['tanggal_kirim'] == null) {

                                            echo "Belum Ada";

                                        } else {

                                            if ( $rows['tanggal_kirim'] == 1) {

                                                echo "H-7";

                                            } elseif ( $rows['tanggal_kirim'] == 2) {

                                                echo "H-6";

                                            } elseif ( $rows['tanggal_kirim'] == 3) {

                                                echo "H-5";

                                            } elseif ( $rows['tanggal_kirim'] == 4) {

                                                echo "H-4";

                                            } elseif ( $rows['tanggal_kirim'] == 5) {

                                                echo "H-3";

                                            } elseif ( $rows['tanggal_kirim'] == 6) {

                                                echo "H-2";

                                            } elseif ( $rows['tanggal_kirim'] == 7) {

                                                echo "H-1";

                                            } elseif ( $rows['tanggal_kirim'] == 8) {

                                                echo "H";

                                            } elseif ( $rows['tanggal_kirim'] == 9) {

                                                echo "H+1";

                                            } elseif ( $rows['tanggal_kirim'] == 10) {

                                                echo "H+2";

                                            } elseif ( $rows['tanggal_kirim'] == 11) {

                                                echo "H+3";

                                            } else {
                                                echo "Pilih Hari";
                                            }
                                        

                                        } ?>
                                 </td>
                                 <td>

                                    <?PHP if ($rows['sesi_kirim'] == null) {

                                            echo "Belum Ada";

                                        } else {

                                            if ( $rows['sesi_kirim'] == 1) {

                                                echo "Sesi 1";

                                            } elseif ( $rows['sesi_kirim'] == 2) {

                                                echo "Sesi 2";

                                            } else {

                                                echo "Pilih Sesi";

                                            }
                                        
                                    } ?>

                                 </td>
                                 <td>   

                                    <!--<a href="<?php echo site_url('admin/hapusdatasapikirim/'.$rows['id_alamatproduk']) ?>" class="btn  btn-danger"><i class="fas fa-edit"></i> Hapus</a>-->
                                        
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
                                    
 <!-- /.container-fluid -->

<!-- End of Main Content -->


