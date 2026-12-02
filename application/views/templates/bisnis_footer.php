           
    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Keluar Aplikasi ?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Klik Logout Untuk Keluar Aplikasi</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a style="background:orange;color:white;" class="btn" href="<?= base_url('auth/logoutadmin');?>">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="logoutModalrslr" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Keluar Aplikasi ?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Klik Logout Untuk Keluar Aplikasi</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a style="background:orange;color:white;" class="btn" href="<?= base_url('auth/logoutreseller');?>">Logout</a>
                </div>
            </div>
        </div>
    </div>

     <!-- Logout Modal-->
     <div class="modal fade" id="logoutModalcs" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog  modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Keluar Aplikasi ?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Klik Logout Untuk Keluar Aplikasi</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a style="background:orange;color:white;" class="btn btn-primary" href="<?= base_url('auth/logout');?>">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="<?= base_url('assets'); ?>/vendor/jquery/jquery.min.js"></script>
    <script src="<?= base_url('assets'); ?>/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?= base_url('assets'); ?>/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?= base_url('assets'); ?>/js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="<?= base_url('assets'); ?>/vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="<?= base_url('assets'); ?>/js/demo/chart-area-demo.js"></script>
    <script src="<?= base_url('assets'); ?>/js/demo/chart-pie-demo.js"></script>
    
    <script src="https://js.pusher.com/4.4/pusher.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap4.min.js" ></script>
    


    <script>

        $(document).on('click', ".item-select", function(e) {

        e.preventDefault;

        var product = $(this);

        $('#insert').modal({ backdrop: 'static', keyboard: false }).one('click', '#selected', function(e) {

        var itemText = $('#insert').find("option:selected").text();
        var itemValue = $('#insert').find("option:selected").val();

        $(product).closest('tr').find('.nama_produk').val(itemText);
        $(product).closest('tr').find('.id_product').val(itemValue);


        });

        return false;

        });
        
        
    </script>

    <script>

             $(document).ready(function() {
                 for(B=1; B<=1; B++){
                  Barisbaru();
                 } 
                 $('#BarisBaru').click(function(e) {
                     e.preventDefault();
                     Barisbaru();
                 });

                 $("tableLoop tbody").find('input[type=text]').filter(':visible:first').focus();
              });

               function Barisbaru() {
                   $(document).ready(function() {
                       $("[data-toggle='tooltip']").tooltip(); 
                       $("[data-toggle='tooltip2']").tooltip(); 
                   });
                   var Nomor = $("#tableLoop tbody tr").length + 1;
                   var Baris = '<tr>';
                          Baris += '<td class="text-center">'+Nomor+'</td>';
                          Baris += '<td>';
                              Baris += '<div class="input-group"><input type="hidden" class="form-control form-group item-input id_product" name="id_product[]" readonly /><input type="text" class="form-control form-group item-input nama_produk" name="product" readonly /><div class="input-group-append"><button class="btn btn-success item-select" type="button"><i class="fa fa-search"></i></button></div></div>';
                          Baris += '</td>';
                          Baris += '<td>';
                              Baris += '<input type="text" name="target_bobot[]" class="form-control target_bobot" placeholder="Target Bobot" required="">';
                          Baris += '</td>';
                          Baris += '<td>';
                              Baris += '<input type="text" name="harga_item[]" class="form-control harga_item" placeholder="Harga" required="">';
                          Baris += '</td>';
                          Baris += '<td class="text-center">';
                              Baris += '<a class="btn btn-sm btn-danger" data-toggle="tooltip" title="Hapus Baris" id="HapusBaris"><i class="fa fa-times"></i></a>';
                          Baris += '</td>';
                      Baris += '</tr>';

                   $("#tableLoop tbody").append(Baris);

               }

               $(document).on('click', '#HapusBaris', function(e) {
                  e.preventDefault();
                  var Nomor = 1;
                  $(this).parent().parent().remove();
                  $('tableLoop tbody tr').each(function() {
                      $(this).find('td:nth-child(1)').html(Nomor);
                      Nomor++;
                  });
               });
            
            
    </script>

    <script>

             $(document).ready(function() {
                 for(B=1; B<=1; B++){
                  Barisbaru2();
                 } 
                 $('#BarisBaru2').click(function(e) {
                     e.preventDefault();
                     Barisbaru2();
                 });

                 $("tableLoop2 tbody").find('input[type=text]').filter(':visible:first').focus();
              });

               function Barisbaru2() {
                   $(document).ready(function() {
                       $("[data-toggle='tooltip']").tooltip(); 
                       $("[data-toggle='tooltip2']").tooltip(); 
                   });
                   var Nomor = $("#tableLoop2 tbody tr").length + 1;
                   var Baris = '<tr>';
                          Baris += '<td class="text-center">'+Nomor+'</td>';
                          Baris += '<td>';
                              Baris += '<div class="input-group"><input type="hidden" class="form-control form-group item-input id_product" name="id_product[]" readonly /><input type="text" class="form-control form-group item-input nama_produk" name="product" readonly /><div class="input-group-append"><button class="btn btn-success item-select" type="button"><i class="fa fa-search"></i></button></div></div>';
                          Baris += '</td>';
                          Baris += '<td>';
                              Baris += '<input type="text" name="harga_beli[]" class="form-control harga_beli" placeholder="Harga Beli" required="">';
                          Baris += '</td>';
                          Baris += '<td>';
                              Baris += '<input type="text" name="harga_jual[]" class="form-control harga_jual" placeholder="Harga Jual" required="">';
                          Baris += '</td>';
                          Baris += '<td>';
                              Baris += '<select class="form-control status" name="status[]"><option value=""> Status </option><option value="1">Terjual</option><option value="2">Belum Terjual</option></select>';
                          Baris += '</td>';
                          Baris += '<td class="text-center">';
                              Baris += '<a class="btn btn-sm btn-danger" data-toggle="tooltip" title="Hapus Baris" id="HapusBaris"><i class="fa fa-times"></i></a>';
                          Baris += '</td>';
                      Baris += '</tr>';

                   $("#tableLoop2 tbody").append(Baris);

               }

               $(document).on('click', '#HapusBaris', function(e) {
                  e.preventDefault();
                  var Nomor = 1;
                  $(this).parent().parent().remove();
                  $('tableLoop2 tbody tr').each(function() {
                      $(this).find('td:nth-child(1)').html(Nomor);
                      Nomor++;
                  });
               });
            
    </script>

    <script>

         $(document).ready(function() {
            $('.js-get-product').select2({
                theme: 'bootstrap4',
                
                ajax : {
                    url: "<?= base_url('bisnis/getDataProduct') ?>",
                    dataType: "json",
                    type: "post",
                    delay : 250,
                    data: function(params) {
                        return {
                            search: params.term,
                        }
                    },
                    processResults: function(data) {
                        return {
                            results : data
                        };
                    },
                    cache: true

                },
                placeholder: 'Ketik Kode Unik Produk',
                minimumInputLength: 2,
            });
            
            });

    </script>

    <script>

         $(document).ready(function() {
            $('.js-get-cs').select2({
                theme: 'bootstrap4',
                
                ajax : {
                    url: "<?= base_url('bisnis/getDataCs') ?>",
                    dataType: "json",
                    type: "post",
                    delay : 250,
                    data: function(params) {
                        return {
                            search: params.term,
                        }
                    },
                    processResults: function(data) {
                        return {
                            results : data
                        };
                    },
                    cache: true

                },
                placeholder: 'Ketik Nama / Kode Unik Customer',
                minimumInputLength: 3,
            });
            
            });

    </script>

    <script>
        
        function pilih_akun(id,kode,nama) {

            $("#id_customer").val(id);
            $("#kode_mitra").val(kode);
            $("#nama_customer").val(nama);
            
        }

    </script>

    <script>
        
        function pilih_investasi(id,kd,nama,jml) {

            $("#id_investasi").val(id);
            $("#kode_investasi").val(kd);
            $("#nama_customer").val(nama);
            $("#jumlah_investasi").val(jml);
            
        }

    </script>
    <script>
        
        function pilih_reseller(id,nama,no) {

            $("#id_reseller").val(id);
            $("#nama_reseller").val(nama);
            $("#no_reseller").val(no);
            
        }

    </script>
    <script>

        $(document).ready(function(){
            $('#table1').DataTable();
        })

        $("#copy").click(function(){
        $("#copytext").select();
        document.execCommand('copy');
        });

    </script>

    <script>

        let button = document.getElementById("button");
        let makepdf = document.getElementById("makepdf");
 
        button.addEventListener("click", function () {
            html2pdf().from(makepdf).save();
        });

    </script>
    
    <script>

        let button2 = document.getElementById("button2");
        let makepdf2 = document.getElementById("makepdf2");
 
        button2.addEventListener("click", function () {
            html2pdf().from(makepdf2).save();
        });

    </script>

    <script>

        let button3 = document.getElementById("button3");
        let makepdf3 = document.getElementById("makepdf3");
 
        button3.addEventListener("click", function () {
            html2pdf().from(makepdf3).save();
        });

    </script>

    <script>

        // Add the following code if you want the name of the file appear on select
        $(".custom-file-input").on("change", function() {
        var fileName = $(this).val().split("\\").pop();
        $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });

    </script>

    <script>

        var nama2 = document.getElementById("nama2");

        $("#nama").keyup(function() {
            nama2.value = this.value;
        });

    </script>

    <script>

    $(document).ready(function() {
        for(B=1; B<=1; B++){
        Barisbaru4();
        } 
        $('#BarisBaru4').click(function(e) {
            e.preventDefault();
            Barisbaru4();
        });

        $("tableLoop4 tbody").find('input[type=text]').filter(':visible:first').focus();
    });

    function Barisbaru4() {

        $(document).ready(function() {
            $("[data-toggle='tooltip']").tooltip(); 
            $("[data-toggle='tooltip2']").tooltip(); 
        });
        var Nomor = $("#tableLoop4 tbody tr").length + 1;
        var Baris = '<tr>';
                Baris += '<td class="text-center">'+Nomor+'</td>';
                Baris += '<td>';
                    Baris += '<div class="input-group"><input type="hidden" class="form-control form-group item-input id_product" name="id_product[]" readonly /><input type="text" class="form-control form-group item-input nama_produk" name="product" readonly /><div class="input-group-append"><button class="btn btn-success item-select" type="button"><i class="fa fa-search"></i></button></div></div>';
                Baris += '</td>';
                Baris += '<td class="text-center">';
                    Baris += '<a class="btn btn-sm btn-danger" data-toggle="tooltip" title="Hapus Baris" id="HapusBaris"><i class="fa fa-times"></i></a>';
                Baris += '</td>';
            Baris += '</tr>';

        $("#tableLoop4 tbody").append(Baris);

    }

    $(document).on('click', '#HapusBaris', function(e) {
        e.preventDefault();
        var Nomor = 1;
        $(this).parent().parent().remove();
        $('tableLoop4 tbody tr').each(function() {
            $(this).find('td:nth-child(1)').html(Nomor);
            Nomor++;
        });
    });

    </script>

<script>
        
        function pilih_hewan(id,kode,jenis) {

            $("#id_product").val(id);
            $("#kode_unik").val(kode);
            $("#jenis_produk").val(jenis);
            
        }

    </script>

    <script>
        $("input[data-type='currency']").on({
    keyup: function() {
      formatCurrency($(this));
    },
    blur: function() { 
      formatCurrency($(this), "blur");
    }
});


function formatNumber(n) {
  // format number 1000000 to 1,234,567
  return n.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ",")
}


function formatCurrency(input, blur) {
  
  var input_val = input.val();
  
  if (input_val === "") { return; }
  
  var original_len = input_val.length;

 
  var caret_pos = input.prop("selectionStart");
    

  if (input_val.indexOf(".") >= 0) {

    var decimal_pos = input_val.indexOf(".");
    var left_side = input_val.substring(0, decimal_pos);
    var right_side = input_val.substring(decimal_pos);

    left_side = formatNumber(left_side);
    right_side = formatNumber(right_side);
    
    if (blur === "blur") {
      right_side += "00";
    }
    
    right_side = right_side.substring(0, 2);

    input_val =  left_side + "." + right_side;

  } else {
   
    input_val = formatNumber(input_val);
    input_val =  input_val;
    
    if (blur === "blur") {
      input_val;
    }
  }
  

  input.val(input_val);

  var updated_len = input_val.length;
  caret_pos = updated_len - original_len + caret_pos;
  input[0].setSelectionRange(caret_pos, caret_pos);
}
    </script>

<script>

$(document).ready(function() {
   $('.js-get-pd-bymitra').select2({
       theme: 'bootstrap4',
       
       ajax : {
           url: "<?= base_url('bisnis/getPdBymitra') ?>",
           dataType: "json",
           type: "post",
           delay : 250,
           data: function(params) {
               return {
                   search: params.term,
               }
           },
           processResults: function(data) {
               return {
                   results : data
               };
           },
           cache: true

       },
       placeholder: 'Ketik Kode Unik Produk',
       minimumInputLength: 2,
   });
   
   });

</script>

<script>
    $(document).ready(function() {
        // Fungsi untuk menambah baris input
        $(document).on('click', '.addRow', function() {
            let bahanDropdown = $('#bahanTemplate').html(); // Ambil konten dropdown dari template
            $('#pakanTable').append(`
                <tr>
                    <td><select class="form-control" name="id_pakan[]" required>${bahanDropdown}</select></td>
                    <td><input class="form-control" type="text" name="jml_penggunaan[]" step="0.01" required></td>
                    <td><button type="button" class="removeRow">Hapus Baris</button></td>
                </tr>
            `);
        });

        // Fungsi untuk menghapus baris input
        $(document).on('click', '.removeRow', function() {
            $(this).closest('tr').remove();
        });
    });
</script>

<script>
    $(document).ready(function() {
        // Fungsi untuk menambah baris input
        $(document).on('click', '.addRow2', function() {
            let bahanDropdown = $('#bahanTemplate2').html(); // Ambil konten dropdown dari template
            $('#pakanTable2').append(`
                <tr>
                    <td><select class="form-control" name="id_pakan[]" required>${bahanDropdown}</select></td>
                    <td><input class="form-control" type="text" name="jml_harian[]" step="0.01" required></td>
                    <td><button type="button" class="removeRow2">Hapus Baris</button></td>
                </tr>
            `);
        });

        // Fungsi untuk menghapus baris input
        $(document).on('click', '.removeRow2', function() {
            $(this).closest('tr').remove();
        });
    });
</script>

</body>

</html>