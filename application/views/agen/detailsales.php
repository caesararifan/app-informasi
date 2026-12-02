<div class="main-panel">
          <div class="content-wrapper">
            <div class="row">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">


                  <div class="row">
                    <div class="col">
                      <div class="card-body">
                        <h4 class="card-title" style="color:orange;">Detail Merchant / Agen</h4>
                       
                        <div class="row">
                            
                            <div class="col">
                                Kode Nusa Hub : <?php Echo $detailsales->kode_sales ?>
                            </div>
                        
                        </div>
                        
                        <div class="row">
                            
                            <div class="col">
                                Nama Nusa Hub : <?php Echo $detailsales->nama_sales ?>
                            </div>
                        
                        </div>

                         <div class="row">
                            
                            <div class="col">
                                No Nusa Hub : <?php Echo $detailsales->nohp_sales ?>
                            </div>
                        
                        </div>

                        <div class="row">
                            
                            <div class="col">
                                Alamat : <?php Echo $detailsales->domisili_sales ?>
                            </div>
                       
                        </div>

                         <div class="row mt-3">
                            
                            <div class="col">
                                <?php if ($detailsales->file == NULL) { ?>

                                <form action="<?= site_url('agen/qradd_data'); ?>" method="post" enctype="multipart/form-data">

                                  <button class="btn btn-sm btn-info">
                                      generate
                                  </button>

                                  <input type="text" class="form-control" name="id_sales" value="<?= $detailsales->id_sales ?>">

                                </form>
                                    
                                <?php }else{ ?>

                                <button data-toggle="modal" data-target="#modalShow" class="btn btn-sm btn-success mr-2">
                                    <span class="fas fa-eye"></span> Show
                                </button>

                                <?php } ?>
                                
                            </div>
                         <!-- Show -->
                       
                        </div>


                      </div>
                    </div>
                    
                  </div>


                </div>
              </div>
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="row">
                    <div class="col">
                      <div class="card-body">
                        <h4 class="card-title" style="color:orange;">Data Konsumen</h4>
                        <div>
                        
                        <div class="table-responsive">
                       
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
                                          <th>Aksi</th>
                                         
                                         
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
                                          <td>
                                             <button
    type="button"
    class="btn btn-success btn-sm btn-detail"
    data-nopembayaran="<?= $rows->no_pembayaran ?>">
    <i class="fa fa-info-circle"></i> Detail
</button>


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


          <!-- Modal Show -->

<div id="modalShow" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">QR Show</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body mb-3 text-center">

               
                <img src="<?= base_url($detailsales->file) ?>" class="content-img" alt="<?= $detailsales->content ?>">

             
                <span class="form-control text-center"><?=  $detailsales->content ?></span>

            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDetailSales" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
    <h5 class="modal-title">Detail Pembayaran</h5>

</div>
     
      <div class="modal-body" id="loadDetailSales">
        Loading...
      </div>
      <div class="modal-footer">
            <button type="button"
                class="btn btn-secondary btn-close-modal">
            Tutup
        </button>
</div>

    </div>
  </div>
</div>





<script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<script>
$(document).ready(function(){


    $(document).on('click', '.btn-detail', function () {

        let no_pembayaran = $(this).data('nopembayaran');
       

        $('#modalDetailSales').modal('show');

        $.ajax({
            url: "<?= base_url('agen/modal_detail_pembayaran') ?>",
            type: "POST",
            data: { no_pembayaran: no_pembayaran },
            success: function (res) {
                $('#loadDetailSales').html(res);
            }
        });
    });

});
</script>
<script>
$(document).on('click', '.btn-close-modal', function () {
    $('#modalDetailSales').modal('hide');
});
</script>



