<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <title><?= $title; ?></title>
    <link rel="shortcut icon" href="<?= base_url('assets/img/logo.PNG'); ?>" type="image/x-icon">
    <!-- Custom fonts for this template-->
    <link href="<?= base_url('assets'); ?>/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    
    <link rel="stylesheet" href="<?= base_url('assets'); ?>/css/style.css" rel="stylesheet" type="text/css">
    
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?= base_url('assets'); ?>/css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@x.x.x/dist/select2-bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap4.min.css">
    
    
</head>

<body id="page-top">

<nav class="navbar navbar-expand-md navbar-dark shadow" style="background-color:#FFDEAD;">
  <div class="row">
    <div class="col-md-3 text-center mb-2">
    <?php echo " <a style='text-decoration:none;' href='".site_url('katalog')."'> "; ?>

      <img src="<?= base_url('assets/img/nusaqu.png'); ?>" width="50%" alt="logo" class="logo">

      <?php echo " </a>"; ?>
    </div>
    <div class="col-md-6 d-flex justify-content-center align-items-center">
    
        <span style="font-size:30px;"><b>Faktur Online Sapi Bali</b></span>

    </div>
    <div class="col-md-3">
    
    </div>
  </div>
</nav>



<div class="container">

<div class="row mt-5 d-none d-md-block">

<div class="col mb-5">
    <div style="background:white;border-radius:15px;" class="card shadow">
       <div class="card-body">
           <!-- <div style="background:orange;height:40px;" class="row">

           </div> -->
           <div class="row text-center mt-3">
               <div class="col-3 d-flex align-items-center justify-content-end">
                   <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
               </div>
               <div class="col-6">
                   <h2 style="color:orange;">nusaQu Indonesia</h2>
                   <span class="text-xs">Office : Palmas Cluster No.198, Pd. Cabe Ilir, Pamulang, Tangerang Selatan, Banten 1541, Tanggerang Selatan,  Banten 15418</span><br>
                   <span class="text-xs">Farm : Jalan Kandang Sapi, RT.02/RW.08, Sasak Panjang, Kec. Tajur Halang, Kabupaten Bogor, Jawa Barat 16320</span>
               </div>
               <div class="col-3 d-flex align-items-center justify-content-">
                   <img style="width:60%;" class="img-fluid" src="<?= base_url('assets/img/nusafarm.png'); ?>">
               </div>
           </div>

           <div class="row mt-3 mx-4">
               <div class="col">
                   <hr style="border:2px solid orange;">
               </div>
           </div>

           

           <div class="row mt-4 mx-4">
               <div  class="col text-center">
                  
               <div class="table-responsive text-nowrap">
                     <table id="table1" class="table table-bordered ">
                     <thead style="background-color:orange;">
                             <tr>
                                 <th class="text-center">No</th>
                                 <th class="text-center">Kode Sapi</th>
                                 <th class="text-center">Bobot</th>
                                 <th class="text-center">Status</th>
                                 <th class="text-center">No Kandang</th>
                                 <th class="text-center">Video</th>
                                 
                             </tr>
                         </thead>
                         <tbody>

                            <?php
                                $count = 0;  
                                foreach($product as $rows){ 
                                $count++;

                                if ($rows['status_produk'] == 1) {
                                    echo"<tr style='background:#FFFACD;'>";
                                } else {
                                    echo"<tr>";
                                }
                            ?>
                            
                             
                                 <td class=""> <?= $count; ?> </td>
                                 <td> <?= $rows['kode_unik'] ?> </td>
                                 <!-- <td> <?php if ($rows['nama_produk'] == Null) {

                                    echo "Belum Ada";
                                    
                                 } else {

                                    echo $rows['nama_produk'];

                                 } 
                                 ?> 
                                 </td> -->
                                 <td> <?= $rows['bobot'] ?> Kg</td>
                                 <td>
                                     <?php if ( $rows['status_produk'] == 1) {
                                         echo  "Sold";
                                     } elseif ($rows['status_produk'] == 2) {
                                         echo "Ready";
                                     } else {
                                         echo "Tidak Ada";
                                     } ?>

                                 </td>
                                 <td class="text-center">BI<?= $rows['no_kandang'] ?></td>
                                 <td><a href="<?= $rows['link_video']; ?>"><?= $rows['link_video']; ?></a></td>
                                 <!-- <td>
                                   
                                 </td> -->

                          
                                 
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

<div class="row mt-3 d-md-none mx-2">

<div class="col-12 col-lg mb-3">       

           <div class="row mt-4">
               <div  class="col text-center">
                  
               <div class="table-responsive text-nowrap">
                     <table id="table2" class="table">
                     <thead style="background-color:orange;">
                             <tr>
                                 <th>No</th>
                                 <th>Kode Sapi</th>
                                 <th>Bobot</th>
                                
                                 <th>Status</th>
                                  <th>Nomor Kandang</th>
                                 <th>Video</th>
                                 
                             </tr>
                         </thead>
                         <tbody>

                            <?php
                                $count = 0;  
                                foreach($product as $rows){ 
                                $count++;

                                if ($rows['status_produk'] == 1) {
                                    echo"<tr style='background:#FFFACD;'>";
                                } else {
                                    echo"<tr>";
                                }
                            ?>
                            
                             
                                 <td> <?= $count; ?> </td>
                                 <td> <?= $rows['kode_unik'] ?> </td>
                                 <!-- <td> <?php if ($rows['nama_produk'] == Null) {

                                    echo "Belum Ada";
                                    
                                 } else {

                                    echo $rows['nama_produk'];

                                 } 
                                 ?> 
                                 </td> -->
                                 <td> <?= $rows['bobot'] ?> Kg</td>
                                 <td>
                                     <?php if ( $rows['status_produk'] == 1) {
                                         echo  "Sold";
                                     } elseif ($rows['status_produk'] == 2) {
                                         echo "Ready";
                                     } else {
                                         echo "Tidak Ada";
                                     } ?>

                                 </td>
                                  <td class="text-center">BI<?= $rows['no_kandang'] ?></td>
                                 <td><a href="<?= $rows['link_video']; ?>"><?= $rows['link_video']; ?></a></td>
                                 <!-- <td>
                                   
                                 </td> -->

                          
                                 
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

<div class="row text-center mb-3 mx-2">
    <div class="col">
    <button class="btn btn-success" id="button2">Download Faktur</button>
    </div>
</div>


</div>



<div class="row mt-5 d-none">

<div class="col-12 col-lg mb-5">
    <div style="background:white;border-radius:15px;" class="card shadow">
       <div id="makepdf2" class="card-body">
           <!-- <div style="background:orange;height:40px;" class="row">

           </div> -->
           <div class="row text-center mt-3">
               <div class="col-3 d-flex align-items-center justify-content-end">
                   <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
               </div>
               <div class="col-6">
                   <h2 style="color:orange;">nusaQu Indonesia</h2>
                   <span class="text-xs">Office : Palmas Cluster No.198, Pd. Cabe Ilir, Pamulang, Tangerang Selatan, Banten 1541, Tanggerang Selatan,  Banten 15418</span><br>
                   <span class="text-xs">Farm : Jalan Kandang Sapi, RT.02/RW.08, Sasak Panjang, Kec. Tajur Halang, Kabupaten Bogor, Jawa Barat 16320</span>
               </div>
               <div class="col-3 d-flex align-items-center justify-content-">
                   <img style="width:60%;" class="img-fluid" src="<?= base_url('assets/img/nusafarm.png'); ?>">
               </div>
           </div>

           <div class="row mt-3 mx-4">
               <div class="col">
                   <hr style="border:2px solid orange;">
               </div>
           </div>

           

           <div class="row mt-4 mx-4">
               <div  class="col text-center">
                  
               <div class="table-responsive text-nowrap">
                     <table id="table1" class="table">
                     <thead style="background-color:orange;">
                             <tr>
                                 <th>No</th>
                                 <th>Kode Sapi</th>
                                 <th>Bobot</th>
                                 <th>Status</th>
                                 <th>Video</th>
                                 
                             </tr>
                         </thead>
                         <tbody>

                            <?php
                                $count = 0;  
                                foreach($product as $rows){ 
                                $count++;

                                if ($rows['status_produk'] == 1) {
                                    echo"<tr style='background:#FFFACD;'>";
                                } else {
                                    echo"<tr>";
                                }
                            ?>
                            
                             
                                 <td> <?= $count; ?> </td>
                                 <td> <?= $rows['kode_unik'] ?> </td>
                                 <!-- <td> <?php if ($rows['nama_produk'] == Null) {

                                    echo "Belum Ada";
                                    
                                 } else {

                                    echo $rows['nama_produk'];

                                 } 
                                 ?> 
                                 </td> -->
                                 <td> <?= $rows['bobot'] ?> Kg</td>
                                 <td>
                                     <?php if ( $rows['status_produk'] == 1) {
                                         echo  "Sold";
                                     } elseif ($rows['status_produk'] == 2) {
                                         echo "Ready";
                                     } else {
                                         echo "Tidak Ada";
                                     } ?>

                                 </td>
                                 <td><a href="<?= $rows['link_video']; ?>"><?= $rows['link_video']; ?></a></td>
                                 <!-- <td>
                                   
                                 </td> -->

                          
                                 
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