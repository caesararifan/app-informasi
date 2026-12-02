
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
       
    </div>

    <!-- Content Row -->
    <form action="<?php echo base_url('admin/createdetsuratjalan') ?>" method="post" id="SimpanData">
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
                
                <table  class="table table-bordered">
                        <thead>
                            <tr>
                                <th>
                                    Kode Surat Jalan
                                </th>
                                <th>
                                    Tanggal Kirim
                                </th>
                                <th>Sesi Kirim</th>
                                <th>keterangan</th>
                                <th>Cari</th>
                            </tr>
                        </thead>
                        <tbody>
                        <tr>
                                <td>
                                    <div class="input-group mb-3">

                                        <input type="hidden" name="id_suratjalan" onfocus="load()" id="id_suratjalan" class="form-control" readonly />

                                        <input type="text" class="form-control" placeholder="Search"  name="kode_suratjalan" onfocus="load()" id="kode_suratjalan" readonly  />
                                        

                                    </div>

                                </td>
                                <td>
                                    <div class="form-group">

                                        <input type="text" name="srtgl" onfocus="load()" id="srtgl" class="form-control" readonly />

                                    </div>
                                </td>
                                <td>
                                    <div class="form-group">

                                        <input type="text" name="srsesi" onfocus="load()" id="srsesi" class="form-control" readonly />

                                    </div>
                                </td>
                                <td>
                                    <div class="form-group">

                                        <input type="text" name="keterangansj" onfocus="load()" id="keterangansj" class="form-control" readonly />

                                    </div>
                                </td>
                                <td class="text-center">
                                <button class="btn btn-success" data-toggle="modal" data-target="#modal-item" type="button"><i class="fa fa-search"></i></button>
                                </td>     
                            </tr>
                        </tbody>
                    </table>
                    
                
                </div>
            </div>

                </div>
            </div>
        </div>
    </div>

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
        </div>
    </div>

    <div class="card-footer">

        <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Simpan</button>
        <button type="reset" class="btn btn-default">Batal</button>
    </div>  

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
                    <a class="nav-link active" data-toggle="tab" href="#home">Nusa farm</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#menu1">Wahyu Farm</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#menu2">Mumbul Sari</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#menu3">NF Ciseeng</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#menu4">NF Sasak Panjang</a>
                    </li>
                </ul>

                <!-- Tab panes -->
                <div class="tab-content">
                    <div id="home" class="container tab-pane active"><br>
                    <table class="table table-bordered table-striped" id="table1" style="width:100%;">
                       <thead>
                           <tr>
                                <th>Kode Sj</th>
                                <th>Hari</th>
                                <th>Sesi</th>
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
                              
                                <th>keterangan</th>
                                <th>Cari</th>
                           </tr>
                       </thead>
                       <tbody>
                          <?php 
                          
                               $query = $this->db->query("SELECT * FROM surat_jalan WHERE posisi_suratjalan = 5  ORDER BY srtgl_kirim ASC");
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
                    <table class="table table-bordered table-striped" id="table4" style="width:100%;">
                       <thead>
                           <tr>
                                <th>Kode Surat Jalan</th>
                                <th>Hari</th>
                                <th>Sesi</th>
                              
                                <th>keterangan</th>
                                <th>Cari</th>
                           </tr>
                       </thead>
                       <tbody>
                          <?php 
                          
                               $query = $this->db->query("SELECT * FROM surat_jalan WHERE posisi_suratjalan = 6  ORDER BY srtgl_kirim ASC");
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
                                                            
                                        <td><?= $data->keterangansj; ?></td>
                                       <td width="15%">
                                           <button class="btn btn-danger btn-block btn-sm" onclick="pilih_suratjalan('<?= $data->id_suratjalan ?>', '<?= $data->kode_suratjalan ?>', '<?= $hasilsrtgl ?>', '<?= $hasilsrsesi ?>', '<?= $data->keterangansj ?>')" data-dismiss="modal"><i class="fa fa-check" ></i> PILIH </button>
                                       </td>
                                   </tr>
                               <?php } ?>
                          
                       </tbody>
                   </table>
                    </div>

                    <div id="menu3" class="container tab-pane fade"><br>
                    <table class="table table-bordered table-striped" id="table5" style="width:100%;">
                       <thead>
                           <tr>
                                <th>Kode Surat Jalan</th>
                                <th>Hari</th>
                                <th>Sesi</th>
                              
                                <th>keterangan</th>
                                <th>Cari</th>
                           </tr>
                       </thead>
                       <tbody>
                          <?php 
                          
                               $query = $this->db->query("SELECT * FROM surat_jalan WHERE posisi_suratjalan = 7  ORDER BY srtgl_kirim ASC");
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
                                                            
                                        <td><?= $data->keterangansj; ?></td>
                                       <td width="15%">
                                           <button class="btn btn-danger btn-block btn-sm" onclick="pilih_suratjalan('<?= $data->id_suratjalan ?>', '<?= $data->kode_suratjalan ?>', '<?= $hasilsrtgl ?>', '<?= $hasilsrsesi ?>', '<?= $data->keterangansj ?>')" data-dismiss="modal"><i class="fa fa-check" ></i> PILIH </button>
                                       </td>
                                   </tr>
                               <?php } ?>
                          
                       </tbody>
                   </table>
                    </div>
                    <div id="menu4" class="container tab-pane fade"><br>
                    <table class="table table-bordered table-striped" id="table6" style="width:100%;">
                       <thead>
                           <tr>
                                <th>Kode Surat Jalan</th>
                                <th>Hari</th>
                                <th>Sesi</th>
                               
                                <th>keterangan</th>
                                <th>Cari</th>
                           </tr>
                       </thead>
                       <tbody>
                          <?php 
                          
                               $query = $this->db->query("SELECT * FROM surat_jalan WHERE posisi_suratjalan = 8  ORDER BY srtgl_kirim ASC");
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
           <select class="js-get-productalamat form-control" id="prdk" name="">
           </select>
       </div>
       <div class="modal-footer">
           <button type="button" data-dismiss="modal" class="btn btn-primary" id="selected">Add</button>
           <button type="button" data-dismiss="modal" class="btn">Cancel</button>
       </div>
       </div>
   </div>
   </div>