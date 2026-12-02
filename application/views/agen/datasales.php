        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="row">
              <div class="col-sm-12">
                
                      
                      
                          <div class="row flex-grow mt-2">
                            <div class="col-12 grid-margin stretch-card">
                              <div class="card card-rounded">
                                <div class="card-body">
                                  <div class="d-sm-flex justify-content-between align-items-start">
                                    <div>
                                      <h4 class="card-title card-title-dash">Data Agen / Merchant</h4>
                                      <p class="card-subtitle card-subtitle-dash">Data Agen / Merchant Yang Terdaftar</p>
                                    </div>
                                    <div>
                                      <a data-toggle="modal" data-target="#modalAdd" class="btn btn-sm btn-primary float-right"> <i class="fas fa-plus"></i> Add </a>
                                    </div>
                                  </div>
                                  <div class="table-responsive  mt-1">
                                    <table id="table2" class="table select-table">
                                      <thead>
                                        <tr>
                                          <th>No</th>
                                          <th>Kode</th>
                                          <th>Nama</th>
                                          <th>No HP</th>
                                          <th>Domisili</th>
                                          <!--<th>Leads</th>-->
                                          <th>Closing</th>
                                          <th class="text-center">Aksi</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                         <?php    
                                            $count = 0;  
                                            foreach($datasales2 as $rows){ 
                                            $count++;
                                            ?>
                                        <tr>
                                          <td>
                                            <?= $count; ?>
                                          </td>
                                          <td>
                                            <?= $rows->kode_sales; ?>
                                          </td>
                                            <td>
                                            <?= $rows->nama_sales; ?>
                                          </td>
                                          <td>
                                            <?= $rows->nohp_sales; ?>
                                          </td>
                                          <td>
                                             <?= $rows->domisili_sales; ?>
                                             
                                          </td>
  <!--                                        <td class="text-center"><?= $rows->total_leads ?? 0; ?></td>-->
  <td><?= $rows->total_closing ?></td>
                                         
                                          <td class="text-center">
                                            <?php  echo anchor('agen/sales_detail/' .$rows->id_sales,'<button class="btn btn-success btn-sm"><i class="fa fa-info-circle"></i> Detail</button>')?>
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

