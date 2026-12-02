           
    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
    
    <nav class="navbar navbar-expand-md navbar-dark shadow mt-3 p-3" style="background-color:#FFDEAD;">

    <div class="row">
        
        <div class="col-md-3 text-center mb-2">
          
        </div>

        <div class="col-md-6 text-center">

          <?php echo " <a style='text-decoration:none;' href='".site_url('katalog')."'> "; ?>

            <img src="<?= base_url('assets/img/nusaqu.png'); ?>" width="30%" alt="logo" class="logo">

            <?php echo " </a>"; ?> <br>
           
           <span class="small text-black-50">©2024 nusaQu | nusaQu is a trademark of PT Nusa Sentosa Indonesia</span>

        </div>

    <div class="col-md-3">
    
    </div>
  </div>
</nav>
    
    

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
    

    <script type="text/javascript">
        var slide_index = 1;
        displaySlides(slide_index);

        function nextSlide(n) {
            displaySlides(slide_index += n);
        }

        function currentSlide(n) {
            displaySlides(slide_index = n);
        }

        function displaySlides(n) {
            var i;
            var slides = document.getElementsByClassName("showSlide");
            if (n > slides.length) { slide_index = 1 }
            if (n < 1) { slide_index = slides.length }
            for (i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
            }
            slides[slide_index - 1].style.display = "block";
        }
    </script>

    <script>
        $("#copy").click(function(){
        $("#copytext").select();
        document.execCommand('copy');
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

$(document).ready(function(){
    $('#table1').DataTable();
})

$("#copy").click(function(){
$("#copytext").select();
document.execCommand('copy');
});

</script>

<script>

$(document).ready(function(){
    $('#table2').DataTable();
})

$("#copy").click(function(){
$("#copytext").select();
document.execCommand('copy');
});

</script>




    

</body>

</html>