<div class="container-fluid mt-3 text-center" style="line-height:15px;max-width:600px;">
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

    <!-- Begin Page Content -->
    <div class="container-fluid mt-3" style="max-width:600px;margin-bottom:100px;">
        <!-- Content Row -->
        <div class="row">
        <div class="col-lg">
            <div style="border-radius:15px;" class="card shadow" >
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    Informasi Pengiriman
                </div>
                <?php
                        $menu = $this->uri->segment(3);
                        $query = $this->db->get_where('alamat_produk', ['id_product' => $menu])->row_array();

                        ?>
                <form action="<?php echo base_url('customer/update_alamat') ?>" method="post">
                <div class="card-body">

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Alamat</span>
                            <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="alamat"><?php if ($query == null) {
                                echo "";
                            } else {
                                echo $query['alamat'];
                            }; ?></textarea>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Provinsi</span>
                            <select name="provinsi" class="form-control" id="provinsi">

                                <?php $query2 = $this->db->get_where('wilayah_provinsi', ['id' => $query['provinsi']])->row_array(); ?>
                                
                                <option value="<?php if ($query2 == null) {
                                    echo "";
                                } else {

                                    echo $query2['id'];

                                }; ?>"><?php if ($query2 == null) {
                                    echo "Pilih Provinsi";
                                } else {

                                    echo $query2['nama'];

                                }; ?></option>
                                <?php 
                                    foreach($provinsi as $prov)
                                    {

                                        echo '<option value="'.$prov->id.'">'.$prov->nama.'</option>';
                                    }
                                    
                                ?>

                                
                            </select>
                            
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Kabupaten</span>
                            <select name="kota" class="form-control" id="kabupaten">
                            <?php $query3 = $this->db->get_where('wilayah_kabupaten', ['id' => $query['kota']])->row_array(); ?>
                                
                                <option value="<?php if ($query3 == null) {
                                    echo "";
                                } else {

                                    echo $query3['id'];

                                }; ?>"><?php if ($query3 == null) {
                                    echo " Pilih Kabupaten";
                                } else {

                                    echo $query3['nama'];

                                }; ?></option>
                              
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Kecamatan</span>
                            <select name="kecamatan" class="form-control" id="kecamatan">

                            <?php $query4 = $this->db->get_where('wilayah_kecamatan', ['id' => $query['kecamatan']])->row_array(); ?>
                                
                                <option value="<?php if ($query4 == null) {
                                    echo "";
                                } else {

                                    echo $query4['id'];

                                }; ?>"><?php if ($query4 == null) {
                                    echo " Pilih Kecamatan";
                                } else {

                                    echo $query4['nama'];

                                }; ?></option>
                    
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Kelurahan</span>
                            <select name="kelurahan" class="form-control" id="desa">
                            <?php $query5 = $this->db->get_where('wilayah_desa', ['id' => $query['kelurahan']])->row_array(); ?>
                                
                                <option value="<?php if ($query5 == null) {
                                    echo "";
                                } else {

                                    echo $query5['id'];

                                }; ?>"><?php if ($query5 == null) {
                                    echo " Pilih Kelurahan";
                                } else {

                                    echo $query5['nama'];

                                }; ?></option>
    
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Kode Pos</span>
                            <input type="number" class="form-control" name="kode_pos" value="<?php if ($query == null) {
                                echo "";
                            } else {
                                echo $query['kode_pos'];
                            }; ?>" >
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Nama Penerima</span>
                            <input type="text" class="form-control" name="nama_penerima" value="<?php if ($query == null) {
                                echo "";
                            } else {
                                echo $query['nama_penerima'];
                            }; ?>" >
                            <input type="hidden" class="form-control" name="id_product" value="<?php echo $menu; ?>" >
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">No Penerima</span>
                            <input type="text" class="form-control" name="no_penerima" value="<?php if ($query == null) {
                                echo "";
                            } else {
                                echo $query['no_penerima'];
                            }; ?>" >
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Nama Penerima 2</span>
                            <input type="text" class="form-control" name="nama_penerima2" value="<?php if ($query == null) {
                                echo "";
                            } else {
                                echo $query['nama_penerima2'];
                            }; ?>" >
                            <input type="hidden" class="form-control" name="id_product" value="<?php echo $menu; ?>" >
                        </div>
                        <div class="col form-group">
                            <span class="text-xs">No Penerima 2</span>
                            <input type="text" class="form-control" name="no_penerima2" value="<?php if ($query == null) {
                                echo "";
                            } else {
                                echo $query['no_penerima2'];
                            }; ?>" >
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Nama Penerima 3</span>
                            <input type="text" class="form-control" name="nama_penerima3" value="<?php if ($query == null) {
                                echo "";
                            } else {
                                echo $query['nama_penerima3'];
                            }; ?>" >
                            <input type="hidden" class="form-control" name="id_product" value="<?php echo $menu; ?>" >
                        </div>

                        <div class="col form-group">
                            <span class="text-xs">No Penerima 3</span>
                            <input type="text" class="form-control" name="no_penerima3" value="<?php if ($query == null) {
                                echo "";
                            } else {
                                echo $query['no_penerima3'];
                            }; ?>" >
                        </div>
                    </div>

                   

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Link Gmaps</span>
                            <input type="text" class="form-control" name="gmap" value="<?php if ($query == null) {
                                echo "";
                            } else {
                                echo $query['gmap'];
                            }; ?>" >
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Hari kirim</span>
                            <select class="form-control" id="sel1" name="tanggal_kirim">
                            <option value="<?php if ($query == null) {
                                echo "";
                            } else {
                                echo $query['tanggal_kirim'];
                            }; ?>">
                            
                            <?php 

                            if ( $query == null ) {
                                echo "Pilih Hari";
                            } else if ($query['tanggal_kirim'] == null) {
                                echo "Pilih Hari";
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
                            }

                              ?></option>


                            <option value="1">H-7</option>
                            <option value="2">H-6</option>
                            <option value="3">H-5</option>
                            <option value="4">H-4</option>
                            <option value="5">H-3</option>
                            <option value="6">H-2</option>
                            <option value="7">H-1</option>
                            <option value="8">H</option>
                            <option value="9">H+1</option>
                            <option value="10">H+2</option>
                            <option value="11">H+3</option>
                            
                    </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Sesi Kirim</span>
                            <select class="form-control" id="sel1" name="sesi_kirim">
                            <option value="<?php if ($query == null) {
                                echo "";
                            } else {
                                echo $query['sesi_kirim'];
                            }; ?>">

                                                        
                            <?php 

                            if ($query == null) {
                                echo "Pilih Sesi";
                            } elseif ($query['sesi_kirim'] == null) {
                                echo "Pilih Hari";
                            } else {
                                
                                if ( $query['sesi_kirim'] == 1) {

                                    echo "Sesi 1 (Jam 12 Malam - Jam 12 Siang)";
    
                                 } elseif ( $query['sesi_kirim'] == 2) {
    
                                    echo "Sesi 2 (Jam 12 Siang - Jam 12 Malam)";
    
                                 } else {
    
                                    echo "Pilih Sesi";
    
                                 }
                            }

                              ?></option>


                            <option value="1">Sesi 1 (Jam 12 Malam - Jam 12 Siang)</option>
                            <option value="2">Sesi 2 (Jam 12 Siang - Jam 12 Malam)</option>
                            
                    </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Sertifikat</span>
                            <input type="text" class="form-control" name="sertifikat" value="<?php if ($query == null) {
                                echo "";
                            } else {
                                echo $query['sertifikat'];
                            }; ?>" >
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Keadaan</span>
                            <select class="form-control" id="sel1" name="keadaan">
                            <option value="<?php if ($query == null) {
                                echo "";
                            } else {
                                echo $query['keadaan'];
                            }; ?>">

                                                        
                            <?php 

                            if ($query == null) {
                                echo "Pilih ";
                            } elseif ($query['keadaan'] == null) {
                                echo "Pilih";
                            } else {
                                
                                echo $query['keadaan'];
                            }

                              ?></option>


                            <option value="Masuk Truk">Bisa Masuk Truk</option>
                            <option value="Masuk Pickup">Bisa Masuk Pickup</option>
                            
                    </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Catatan</span>

                            <textarea style="height:120px;" class="form-control" name="catatan"> <?php if ($query == null) {
                                echo "";
                            } else {
                                echo $query['catatan'];
                            }; ?></textarea>

                           
                        </div>
                    </div>

                    
                </div>
                
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-sm btn-primary">Update Data</button>
                </div>
                </form>
            </div>
        </div>
            
            
        </div>
    </div>
    <!-- /.container-fluid -->
</div>
            <!-- End of Main Content -->

