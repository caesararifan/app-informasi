<!-- Bootstrap core JavaScript-->
<script src="<?= base_url('assets/'); ?>vendor/jquery/jquery.min.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Core plugin JavaScript-->
<script src="<?= base_url('assets/'); ?>vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap4.min.js" ></script>

<!-- Custom scripts for all pages-->
<script src="<?= base_url('assets/'); ?>js/sb-admin-2.min.js"></script>
<script>
        $(window).on("load", function () {
            $(".loader-container").fadeOut(5000);
        });
</script>
<script>

$(document).ready(function(){
    $('#table1').DataTable();
})

$('.carousel').carousel({
  interval: 3000
})


</script>

<script>

$(document).ready(function(){
    $('#table2').DataTable();
})

$('.carousel').carousel({
  interval: 3000
})


</script>

<script>

    let button2 = document.getElementById("button2");
    let makepdf2 = document.getElementById("makepdf2");
 
    button2.addEventListener("click", function () {
        html2pdf().from(makepdf2).save();
    });

</script>

<script type="text/javascript">
    var doc = new jsPDF();
        var specialElementHandlers = {
            '#editor': function (element, renderer) {
            return true;
        }
    };

    $('#button2').click(function () {   
        doc.fromHTML($('#makepdf2').html(), 15, 15, {
            'width': 170,
                'elementHandlers': specialElementHandlers
        });z
        doc.save('contoh-file.pdf');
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


</body>

</html>