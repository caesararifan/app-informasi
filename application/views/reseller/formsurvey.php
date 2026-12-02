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
    <div class="container-fluid mt-2"  style="max-width:600px;margin-bottom:100px;" >
        
        <div class="row mt-2">
        <div class="col">
            <div class="custom-card" data-toggle="modal" data-target="#guestModal" style="cursor: pointer;">
            <a  style="border-radius:15px;background:#FBB600;color:white;" class="btn" ><i class="fas fa-plus-circle"></i> Buat Form Survey</a>
            </div>
        </div>
    </div>
    

    <div class="row mt-4" style="margin-bottom:100px;">

<div class="col">

<div class="table-responsive text-nowrap">
             <table id="table1" class="table table-sm table-bordered table-striped " style="width:100%;">
                 <thead>
                     <tr>
                         <th>No</th>
                         <th>Kode</th>
                         <th>Nama</th>
                         <th>No</th>
                        
                         <th>Status</th>
                         <th>Detail</th>

                     </tr>
                 </thead>
                 <tbody>

                    <?php
                        $count = 0;  
                        foreach($formsurvey as $key => $rows){ 
                        $count++;
                    ?>
                     <tr>
                         <td class="text-center"> <?= $count; ?></td>

                         <td> <?= $rows['kode_fs'] ?> </td>
                        
                         <td>  <?php $hasil = $this->db->get_where('customer', ['id_customer' => $rows['id_customer']])->row_array(); 
                         
                                 echo $hasil['nama_customer'];

                         ?> </td>   

                         <td> <?= $hasil['no_customer'] ?> </td>

                       

                         <td class="text-center">
                            <?php if ($rows['status_fs'] == 0) {
                                echo "<button class='btn btn-sm btn-warning'>Berkunjung </button>";
                            } elseif ($rows['status_fs'] == 1) {
                                echo "<button class='btn btn-sm btn-primary'>Sampai</button>";
                            } elseif ($rows['status_fs'] == 2) {
                                echo "<button class='btn btn-sm btn-success'>Beli</button>";
                            } elseif ($rows['status_fs'] == 3) {
                                echo "<button class='btn btn-sm btn-danger'>Belum Beli</button>";
                            } ?>
                        </td>
                         <td class="text-center">
                         <?php  echo anchor('reseller/detail_formsurvey/' .$rows['kode_fs'],'<button class="btn btn-sm btn-success"><i class="fa fa-info-circle"></i> Detail</button>')?> </td>
                        
                     </tr>

                 <?php } ?>
                 
                 </tbody>
                 
             </table>
        </div>
</div>

       
    </div>
    <!-- /.container-fluid -->
</div>
            <!-- End of Main Content -->


<div class="modal fade" id="guestModal" tabindex="-1" role="dialog" aria-labelledby="guestModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="guestModalLabel">Form Survey Kandang</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form action="<?= base_url('reseller/createformsurvey'); ?>" method="post">
                                    <div class="row">
                                        <div class="col">
                                              <div class="form-group">
                                                <label for="srt">Pilih Customer</label>
                                                <select class="form-control select2" id="customer" name="id_customer">
                                                        <option value="">Pilih Customer</option>
                                                        <?php foreach($customers as $c): ?>
                                                            <?php
                                                                $hasil = $this->db->get_where('customer', ['id_customer' => $c->id_customer])->row_array();
                                                            ?>
                                                            <option value="<?= $c->id_customer ?>"><?= $hasil['kode_mitra'] ?> | <?= $hasil['nama_customer'] ?> | <?= $hasil['no_customer'] ?> </option>
                                                        <?php endforeach; ?>
                                                </select>
                                                </div>
                                        </div>
                                       
                                    </div>
                                   
                                    <div class="row">
                                        <!-- Baris untuk Alamat dan Sumber -->
                                        <div class="col-md-6">

                                            <div class="form-group">
                                            <label for="source">Tanggal</label>
                                            <input type="text" id="tanggal" name="tanggal_fs" class="form-control">

                                            <script>
                                            flatpickr("#tanggal", {
                                            enableTime: false,
                                            dateFormat: "Y-m-d",

                                            });

                                            </script>

                                    </div>

                                        </div>
                                                <div class="col-md-6">
                                                <div class="form-group">
                                                <label for="address">Jam</label>
                                                <input type="text" id="jam" name="jam_fs" class="form-control">

                                                <script>
                                                    flatpickr("#jam", {
                                                    enableTime: true,
                                                    noCalendar: true,
                                                    dateFormat: "H:i",
                                                    time_24hr: true
                                                    });
                                                </script>

                                        </div>

                                        </div>
                                       
                                    </div>

                                     <div class="row">
                                        <!-- Baris untuk Alamat dan Sumber -->
                                      
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="address">Domisili</label>
                                                <input type="text" class="form-control" name="domisili_fs" required>
                                            </div>
                                        </div>
                                        <div class="col">

                                         <div class="form-group">
                                        <label for="source">Perihal</label>
                                             <select name="perihal_fs" id="ci3" class="form-control">
                                                <option value="1">Tabungan Qurban</option>
                                                <option value="2">Kemitraan Sapi</option>
                                                <option value="3">Lainnya</option>
                                            </select>
                                        </div>
                                        </div>
                                       
                                    </div>


                                    <div class="row">
                                        <div class="col">

                                         <div class="form-group">
                                        <label for="source">Kandang Tujuan</label>
                                            <select name="kandang_fs" id="ci3" class="form-control">
                                                <option value="1">Kandang Tajurhalang</option>
                                                <option value="2">Kandang Ciseeng</option>
                                                <option value="3">Kandang Sasakpanjang</option>
                                                <option value="4">Kandang Bandung</option>
                                                <option value="5">Kandang Klaten</option>
                                                <option value="6">Kandang Jampang</option>
                                                <option value="7">Kandang Bekasi</option>
                                                </select>
                                        </div>

                                        </div>
                                    </div>
                                    
                                    
                                    <div class="row">
                                        <div class="col">
                                             <div class="form-group">
                                                <label for="source">Catatan</label>
                                                   <textarea class="form-control" name="catatan_fs" id="catatan" rows="3" placeholder="Tulis catatan di sini..."></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    
                                    
                                    <button type="submit" class="btn btn-primary"> 
                                        <i class="fa fa-check"></i></i> Submit</button>
                                    

                                </form>
                            </div>
                        </div>
                    </div>
                </div>




              