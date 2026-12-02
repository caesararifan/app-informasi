
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
       
    </div>

     <!-- Content Row -->
     <form action="<?php echo base_url('admin/updatesuratjalan') ?>" method="post" id="SimpanData" enctype="multipart/form-data" />
    <div class="row">

        <!-- Area Chart -->
        <div class="col-xl col-lg">
            <div class="card shadow">
                <!-- Card Header - Dropdown -->
                <div class="card-header bg-gradient-primary">
                <h5 style="color:white;">Detail Surat Jalan</h5>
                    
                </div>
                <!-- Card Body -->
                <div class="card-body">
            
            
            <div class="row">
                <div class="col-lg">
                    <label for="cstm">Nomor Urut :</label>
                    <div class="form-group">
                    
                    <input type="hidden" class="form-control" name="id_suratjalan" value="<?php echo $suratjalan->id_suratjalan; ?>">
                    <input type="text" class="form-control" name="no_urut" value="<?php echo $suratjalan->no_urut; ?>">

                    </div> 
                </div>
            </div>

            <div class="row">
                <div class="col-lg">
                    
                    
                                        <?php
                        // Data mapping untuk label hari
                        $hari_kirim = [
                            1 => 'H-7',
                            2 => 'H-6',
                            3 => 'H-5',
                            4 => 'H-4',
                            5 => 'H-3',
                            6 => 'H-2',
                            7 => 'H-1',
                            8 => 'H',
                            9 => 'H+1',
                            10 => 'H+2',
                            11 => 'H+3'
                        ];

                        $selected_value = $suratjalan->srtgl_kirim ?? '';
                        ?>

                        <div class="form-group">
                            <label for="srt">Hari Kirim</label>
                            <select class="form-control" id="sel1" name="srtgl_kirim">
                                <option value="">Pilih Hari</option>
                                <?php foreach ($hari_kirim as $value => $label): ?>
                                    <option value="<?= $value ?>" <?= ($selected_value == $value) ? 'selected' : '' ?>>
                                        <?= $label ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>


                    
                </div>
            </div>

            <div class="row">
                <div class="col-lg">
                <?php
$sesi_kirim_options = [
    1 => 'Sesi 1 (Jam 12 Malam - Jam 12 Siang)',
    2 => 'Sesi 2 (Jam 12 Siang - Jam 12 Malam)'
];

$selected_sesi = $suratjalan->srsesi_kirim ?? '';
?>

<div class="form-group">
    <label for="srt">Sesi Kirim</label>
    <select class="form-control" id="sel1" name="srsesi_kirim">
        <option value="">Pilih Sesi</option>
        <?php foreach ($sesi_kirim_options as $value => $label): ?>
            <option value="<?= $value ?>" <?= ($selected_sesi == $value) ? 'selected' : '' ?>>
                <?= $label ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

                </div>
            </div>

            <div class="row">
                <div class="col-lg">
                    <label for="cstm">Keterangan :</label>
                    <div class="form-group">
                    
                   
                    <input type="text" class="form-control" name="keterangansj" value="<?php echo $suratjalan->keterangansj; ?>">

                    </div> 
                </div>
            </div>

           
            </div>

            </div>
                <div class="card-footer">

                <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Simpan</button>
                <button type="reset" class="btn btn-default">Batal</button>

                </div>  
            </div>


        </div>
        
        </form>  
    

   


    <!-- Content Row -->
    <form action="<?php echo base_url('admin/createdetsuratjalan') ?>" method="post" id="SimpanData">
    

    <!-- Content Row -->
    <div class="row mt-4">
        <!-- Area Chart -->
        <div class="col-xl col-lg">
            <div class="card shadow ">
                <!-- Card Header - Dropdown -->
                <div class="card-header bg-gradient-primary">
                    <h5 style="color:white;">Detail Produk Surat Jalan</h5> 
                </div>
                <!-- Card Body -->
                <div class="card-body">

                <div class="row">
                    <div class="col">
                    <?php
                            $no = 0;
                            foreach($sapisj as $rows){ 
                                $no++
                            ?>
                            <div class="row" >
                                <div class="col">

                                    <div class="row ml-2 mr-2  p-2" style="background:#FFE4C4;border:1px solid black;">
                                        <div class="col-md-1 text-center" >
                                            <span class="text-xs" >No</span>
                                            <?= $no; ?>
                                        </div>
                                        <div class="col">
                                            <span class="text-xs" >Kode Unik</span><br>
                                            <?= $rows->kode_unik; ?>
                                        </div>
                                        <div class="col">
                                            <span class="text-xs" >Nama Pembeli</span><br>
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

                                       
                                </div>

                                <div class="row ml-2 mr-2 p-2" style="background:#F8F8FF;border:1px solid black;">
                                
                                        <div class="col">
                                            <span class="text-xs" >Alamat</span><br>
                                            <?php $alamatproduk = $this->db->get_where('alamat_produk', ['id_product' => $rows->id_product])->result_array();
                                                
                                            
                                                foreach($alamatproduk as $rows2){ 

                                                    if ($alamatproduk == null) {
                                                        echo "Belum ada";
                                                        
                                                    } else {
                                                        echo $rows2['alamat'] ?>

                                            , Kel. <?php $query17 = $this->db->get_where('wilayah_desa', ['id' => $rows2['kelurahan']])->row_array(); echo $query17['nama']; ?>

                                            , Kec. <?php $query18 = $this->db->get_where('wilayah_kecamatan', ['id' => $rows2['kecamatan']])->row_array(); echo $query18['nama']; ?>

                                            , <?php $query19 = $this->db->get_where('wilayah_kabupaten', ['id' => $rows2['kota']])->row_array(); echo $query19['nama']; ?>
                                            , <?php $query20 = $this->db->get_where('wilayah_provinsi', ['id' => $rows2['provinsi']])->row_array(); echo $query20['nama']; ?>
                                            <?php echo $rows2['kode_pos']; }
                                            
                                                    }
                                            
                                             ?>

                                            
                                        </div>
                                      
                                </div>

                                <div class="row p-2">
                                    <div class="col">
                                         <?php  echo anchor('admin/hapussritem/'.$rows->id_sritem,'<button type="button" class="btn btn-danger"> Hapus Produk </button>')?>
                                    </div>
                                </div>
                                    
                                
                                </div>
                                
                            </div>
                            <?php }?>
                    </div>
                </div>
<!-- 
                <div class="row">
                <div class="col-lg">
                    
                <table class="table table-bordered" id="tableLoop4">
                <thead>
                <tr>
                    <th class="text-center">
                        <button class="btn btn-sm btn-success"  id="BarisBaru4"><i class="fa fa-plus"></i></button></th>
                    <th>Produk</th>
                </tr>
            </thead>

            <tbody>

            </tbody>
            
            </table>
                                                        
            </div>
        </div> -->
    </div>

    <!-- <div class="card-footer">

        <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Simpan</button>
        <button type="reset" class="btn btn-default">Batal</button>
    </div>   -->

</div>
</form>
<!-- Content Row -->


</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->


   <div class="modal fade" id="modal-item">
       <div class="modal-dialog modal-lg modal-dialog-scrollable">
           <div class="modal-content">
               <div class="modal-header">
               <h5 class="modal-title">Pilih Surat Jalan</h5>
                   <button type="button" class="close" data-dismiss="modal" aria-label="close">
                       <span aria-hidden="true">&times;</span>
                   </button>
               </div>

           

               <div class="modal-body table-responsive">
               <ul class="nav nav-tabs">
                    <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#home">Kandang Bogor</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#menu1">Kandang Depok</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#menu2">Kambing/Domba</a>
                    </li>
                </ul>

                <!-- Tab panes -->
                <div class="tab-content">
                    <div id="home" class="container tab-pane active"><br>
                    <table class="table table-bordered table-striped" id="table1" style="width:100%;">
                       <thead>
                           <tr>
                                <th>Kode Surat Jalan</th>
                                <th>Hari</th>
                                <th>Sesi</th>
                                <th>Urutan</th>
                                <th>keterangan</th>
                                <th>Cari</th>
                           </tr>
                       </thead>
                       <tbody>
                          <?php 
                          
                               $query = $this->db->query("SELECT * FROM surat_jalan WHERE posisi_suratjalan = 1  ORDER BY srtgl_kirim ASC");
                               foreach ($query->result() as $data) { ?>
                                   <tr>
                                       <td><?= $data->kode_suratjalan ?></td>
                                       <td> <?PHP if ($data->srtgl_kirim == null) {

                                                            $hasilsrtgl="Belum Ada";

                                                        } else {

                                                            if ( $data->srtgl_kirim == 1) {

                                                                $hasilsrtgl="H-7";

                                                            } elseif ( $data->srtgl_kirim == 2) {

                                                                $hasilsrtgl="H-6";

                                                            } elseif ( $data->srtgl_kirim == 3) {

                                                                $hasilsrtgl="H-5";

                                                            } elseif ( $data->srtgl_kirim == 4) {

                                                                $hasilsrtgl="H-4";

                                                            } elseif ( $data->srtgl_kirim == 5) {

                                                                $hasilsrtgl="H-3";

                                                            } elseif ( $data->srtgl_kirim == 6) {

                                                                $hasilsrtgl="H-2";

                                                            } elseif ( $data->srtgl_kirim == 7) {

                                                                $hasilsrtgl="H-1";

                                                            } elseif ( $data->srtgl_kirim == 8) {

                                                                $hasilsrtgl="H";

                                                            } elseif ( $data->srtgl_kirim == 9) {

                                                                $hasilsrtgl="H+1";

                                                            } elseif ( $data->srtgl_kirim == 10) {

                                                                $hasilsrtgl="H+2";

                                                            } elseif ( $data->srtgl_kirim == 11) {

                                                                $hasilsrtgl="H+3";

                                                            } else {

                                                                $hasilsrtgl="Pilih Hari";
                                                            }

                                                            echo  $hasilsrtgl;
                                                        

                                                        } ?></td>
                                                            <td> <?PHP if ($data->srsesi_kirim == null) {

                                                                            $hasilsrsesi="Belum Ada";

                                                                        } else {

                                                                            if ( $data->srsesi_kirim == 1) {

                                                                                $hasilsrsesi="Sesi 1";

                                                                            } elseif ( $data->srsesi_kirim == 2) {

                                                                                $hasilsrsesi="Sesi 2";

                                                                            } else {

                                                                                $hasilsrsesi="Pilih Sesi";

                                                                            }


                                                                            echo $hasilsrsesi;
                                                                        
                                                                    } ?>
                                                            </td>
                                                            <td><?= $data->no_urut; ?></td>
                                        <td><?= $data->keterangansj; ?></td>
                                       <td width="15%">
                                           <button class="btn btn-danger btn-block btn-sm" onclick="pilih_suratjalan('<?= $data->id_suratjalan ?>', '<?= $data->kode_suratjalan ?>', '<?= $hasilsrtgl ?>', '<?= $hasilsrsesi ?>', '<?= $data->keterangansj ?>')" data-dismiss="modal"><i class="fa fa-check" ></i> PILIH </button>
                                       </td>
                                   </tr>
                               <?php } ?>
                          
                       </tbody>
                   </table>
                    </div>
                    <div id="menu1" class="container tab-pane fade"><br>
                    <table class="table table-bordered table-striped" id="table2" style="width:100%;">
                       <thead>
                           <tr>
                                <th>Kode Surat Jalan</th>
                                <th>Hari</th>
                                <th>Sesi</th>
                                <th>Urutan</th>
                                <th>keterangan</th>
                                <th>Cari</th>
                           </tr>
                       </thead>
                       <tbody>
                          <?php 
                          
                               $query = $this->db->query("SELECT * FROM surat_jalan WHERE posisi_suratjalan = 2  ORDER BY srtgl_kirim ASC");
                               foreach ($query->result() as $data) { ?>
                                   <tr>
                                       <td><?= $data->kode_suratjalan ?></td>
                                       <td> <?PHP if ($data->srtgl_kirim == null) {

                                                            $hasilsrtgl="Belum Ada";

                                                        } else {

                                                            if ( $data->srtgl_kirim == 1) {

                                                                $hasilsrtgl="H-7";

                                                            } elseif ( $data->srtgl_kirim == 2) {

                                                                $hasilsrtgl="H-6";

                                                            } elseif ( $data->srtgl_kirim == 3) {

                                                                $hasilsrtgl="H-5";

                                                            } elseif ( $data->srtgl_kirim == 4) {

                                                                $hasilsrtgl="H-4";

                                                            } elseif ( $data->srtgl_kirim == 5) {

                                                                $hasilsrtgl="H-3";

                                                            } elseif ( $data->srtgl_kirim == 6) {

                                                                $hasilsrtgl="H-2";

                                                            } elseif ( $data->srtgl_kirim == 7) {

                                                                $hasilsrtgl="H-1";

                                                            } elseif ( $data->srtgl_kirim == 8) {

                                                                $hasilsrtgl="H";

                                                            } elseif ( $data->srtgl_kirim == 9) {

                                                                $hasilsrtgl="H+1";

                                                            } elseif ( $data->srtgl_kirim == 10) {

                                                                $hasilsrtgl="H+2";

                                                            } elseif ( $data->srtgl_kirim == 11) {

                                                                $hasilsrtgl="H+3";

                                                            } else {

                                                                $hasilsrtgl="Pilih Hari";
                                                            }

                                                            echo  $hasilsrtgl;
                                                        

                                                        } ?></td>
                                                            <td> <?PHP if ($data->srsesi_kirim == null) {

                                                                            $hasilsrsesi="Belum Ada";

                                                                        } else {

                                                                            if ( $data->srsesi_kirim == 1) {

                                                                                $hasilsrsesi="Sesi 1";

                                                                            } elseif ( $data->srsesi_kirim == 2) {

                                                                                $hasilsrsesi="Sesi 2";

                                                                            } else {

                                                                                $hasilsrsesi="Pilih Sesi";

                                                                            }


                                                                            echo $hasilsrsesi;
                                                                        
                                                                    } ?>
                                                            </td>
                                                            <td><?= $data->no_urut; ?></td>
                                        <td><?= $data->keterangansj; ?></td>
                                       <td width="15%">
                                           <button class="btn btn-danger btn-block btn-sm" onclick="pilih_suratjalan('<?= $data->id_suratjalan ?>', '<?= $data->kode_suratjalan ?>', '<?= $hasilsrtgl ?>', '<?= $hasilsrsesi ?>', '<?= $data->keterangansj ?>')" data-dismiss="modal"><i class="fa fa-check" ></i> PILIH </button>
                                       </td>
                                   </tr>
                               <?php } ?>
                          
                       </tbody>
                   </table>
                    </div>
                    <div id="menu2" class="container tab-pane fade"><br>
                    <table class="table table-bordered table-striped" id="table3" style="width:100%;">
                       <thead>
                           <tr>
                                <th>Kode Surat Jalan</th>
                                <th>Hari</th>
                                <th>Sesi</th>
                                <th>Urutan</th>
                                <th>keterangan</th>
                                <th>Cari</th>
                           </tr>
                       </thead>
                       <tbody>
                          <?php 
                          
                               $query = $this->db->query("SELECT * FROM surat_jalan WHERE posisi_suratjalan = 3  ORDER BY srtgl_kirim ASC");
                               foreach ($query->result() as $data) { ?>
                                   <tr>
                                       <td><?= $data->kode_suratjalan ?></td>
                                       <td> <?PHP if ($data->srtgl_kirim == null) {

                                                            $hasilsrtgl="Belum Ada";

                                                        } else {

                                                            if ( $data->srtgl_kirim == 1) {

                                                                $hasilsrtgl="H-7";

                                                            } elseif ( $data->srtgl_kirim == 2) {

                                                                $hasilsrtgl="H-6";

                                                            } elseif ( $data->srtgl_kirim == 3) {

                                                                $hasilsrtgl="H-5";

                                                            } elseif ( $data->srtgl_kirim == 4) {

                                                                $hasilsrtgl="H-4";

                                                            } elseif ( $data->srtgl_kirim == 5) {

                                                                $hasilsrtgl="H-3";

                                                            } elseif ( $data->srtgl_kirim == 6) {

                                                                $hasilsrtgl="H-2";

                                                            } elseif ( $data->srtgl_kirim == 7) {

                                                                $hasilsrtgl="H-1";

                                                            } elseif ( $data->srtgl_kirim == 8) {

                                                                $hasilsrtgl="H";

                                                            } elseif ( $data->srtgl_kirim == 9) {

                                                                $hasilsrtgl="H+1";

                                                            } elseif ( $data->srtgl_kirim == 10) {

                                                                $hasilsrtgl="H+2";

                                                            } elseif ( $data->srtgl_kirim == 11) {

                                                                $hasilsrtgl="H+3";

                                                            } else {

                                                                $hasilsrtgl="Pilih Hari";
                                                            }

                                                            echo  $hasilsrtgl;
                                                        

                                                        } ?></td>
                                                            <td> <?PHP if ($data->srsesi_kirim == null) {

                                                                            $hasilsrsesi="Belum Ada";

                                                                        } else {

                                                                            if ( $data->srsesi_kirim == 1) {

                                                                                $hasilsrsesi="Sesi 1";

                                                                            } elseif ( $data->srsesi_kirim == 2) {

                                                                                $hasilsrsesi="Sesi 2";

                                                                            } else {

                                                                                $hasilsrsesi="Pilih Sesi";

                                                                            }


                                                                            echo $hasilsrsesi;
                                                                        
                                                                    } ?>
                                                            </td>
                                                            <td><?= $data->no_urut; ?></td>
                                        <td><?= $data->keterangansj; ?></td>
                                       <td width="15%">
                                           <button class="btn btn-danger btn-block btn-sm" onclick="pilih_suratjalan('<?= $data->id_suratjalan ?>', '<?= $data->kode_suratjalan ?>', '<?= $hasilsrtgl ?>', '<?= $hasilsrsesi ?>', '<?= $data->keterangansj ?>')" data-dismiss="modal"><i class="fa fa-check" ></i> PILIH </button>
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
   <div id="insert" class="modal fade">
   <div class="modal-dialog modal-lg">
       <div class="modal-content">
       <div class="modal-header">
       <h4 class="modal-title">Pilih Produk</h4>
           <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
           
       </div>
       <div class="modal-body">
           <select class="js-get-product form-control" id="prdk" name="">
           </select>
       </div>
       <div class="modal-footer">
           <button type="button" data-dismiss="modal" class="btn btn-primary" id="selected">Add</button>
           <button type="button" data-dismiss="modal" class="btn">Cancel</button>
       </div>
       </div>
   </div>
   </div>