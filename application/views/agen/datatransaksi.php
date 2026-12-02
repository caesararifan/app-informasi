        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="row">
              <div class="col-sm-12">
                
                      <div class="row">
                        <div class="col-sm-12">
                          <div class="statistics-details d-flex">
                            <!-- <div>
                              <p class="statistics-title"><i class="mdi mdi-account-child"></i> Jumlah</p>
                              <h3 class="rate-percentage"> Orang</h3>
                              <p class="text-success d-flex"><span>Peternak</span></p>
                            </div> -->
                            <!-- <div>
                              <p class="statistics-title"><i class="mdi mdi-cow"></i>Jumlah</p>
                              <h3 class="rate-percentage"> Ekor</h3>
                              <p class="text-success d-flex"><span>Hewan</span></p>
                            </div> -->
                          
                          </div>
                        </div>
                      </div>
                      
                      
                          <div class="row flex-grow mt-2">
                            <div class="col-12 grid-margin stretch-card">
                              <div class="card card-rounded">
                                <div class="card-body">
                                  <div class="d-sm-flex justify-content-between align-items-start">
                                    <div>
                                      <h4 class="card-title card-title-dash">Data Transaksi</h4>
                                      <p class="card-subtitle card-subtitle-dash">Data Transaksi Dari Agen</p>
                                    </div>
                                    <div>
                                      <!-- <a data-toggle="modal" data-target="#modalAdd" class="btn btn-sm btn-primary float-right"> <i class="fas fa-plus"></i> Add </a> -->
                                    </div>
                                  </div>
                                  <div class="table-responsive  mt-1">
                                    <table id="table2" class="table select-table">
                                      <thead>
                                        <tr>
                                          <th>No</th>
                                          <th>Nama</th>
                                          <th>No HP</th>
                                          <th>Email</th>
                                          <th>Jenis</th>
                                          <th>Estimasi</th>
                                          <th>kode sales</th>
                                          
                                          
                                        </tr>
                                      </thead>
                                      <tbody>
                                         <?php    
                                            $count = 0;  
                                            foreach($datatransaksi as $rows){ 
                                            $count++;
                                            ?>
                                        <tr>
                                          <td>
                                            <?= $count; ?>
                                          </td>
                                          <td>
                                            <?= $rows->nama_konsumen; ?>
                                          </td>
                                            <td>
                                            <?= $rows->no_konsumen; ?>
                                          </td>
                                          <td>
                                            <?= $rows->email_konsumen; ?>
                                          </td>
                                          <td>
                                             <?= $rows->jenis_pembelian; ?>
                                          </td>
                                           <td>
                                             <?= $rows->estimasi; ?>
                                          </td>
                                         
                                           <td>
                                             <?= $rows->kode_sales; ?>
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
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div id="modalAdd" class="modal fade" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <!-- <form action="<?= site_url('agen/createsales') ?>" method="post"> -->

                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Data</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body mb-3">
                    <div class="form-group">

                        <input type="text" class="form-control" name="nama_sales" placeholder="Nama Sales">
                        <input type="text" class="form-control" name="nohp_sales" placeholder="No Sales">
                        <input type="text" class="form-control" name="domisili_sales" placeholder="Domisili">
                       
                        <form action="<?= site_url('agen/import_excel'); ?>" method="post" enctype="multipart/form-data">
                          <input type="file" name="file" accept=".xls,.xlsx" required>
                          <button class="btn btn-success">Upload Sales Excel</button>
                           <input type="text" class="form-control" name="id_agen" value="<?= $agen['id_agen']?>">
                        </form>


                    </div> 
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Submit</button>
                </div>

            <!-- </form> -->
        </div>
    </div>
</div>

