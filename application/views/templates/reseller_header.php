<!DOCTYPE html>
<html lang="en">

<head>
    <style>
  
    </style>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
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

<body id="page-top" class="sidebar-toggled">

    <!-- Page Wrapper -->
    <div id="wrapper ">

    <nav style="background:#FBB600;max-width:600px;margin:auto;border-radius:15px 15px 0px 0px;" class="navbar navbar-expand navbar-dark fixed-bottom d-flex justify-content-center py-1">
    <ul class="navbar-nav mx-auto ">

        <li class="nav-item text-center mx-1">
            <a class="nav-link h6" href="<?= base_url('reseller'); ?>">
            <i style="color:white" class="fas fa-door-open"></i><br>
            <span style="color:white" class="text-xs">Beranda</span></a>
        </li>

        <li class="dropup nav-item text-center mx-1 ">
            <a class="nav-link h6" data-toggle="dropdown">
            <i style="color:white" class="fas fa-wallet"></i><br>
                <span style="color:white" class="text-xs">Penjualan</span></a>
            </a>
            <div style="margin-left:-50px;border-bottom:5px solid #FBB600;" class="dropdown-menu shadow py-2 mb-3">
                <a class="dropdown-item py-2" href="<?= base_url('reseller/stok'); ?>">Stok</a>
                <hr class="my-0">
                <a class="dropdown-item py-2" href="https://drive.google.com/drive/folders/1f_30LDhquuRUVl4DnJw2iXfT2pqCJuty" target="_blank">Marketing Kit Qurban</a>
                <hr class="my-0">
                <a class="dropdown-item py-2" href="https://drive.google.com/drive/folders/1JLpPL7mFUi9c8MOR7zfXFXDhBzOaZ_K8" target="_blank">Marketing Kit Tabungan</a>
                <hr class="my-0">
                <a class="dropdown-item py-2" href="<?= base_url('reseller/leaderboard'); ?>">leaderboard</a>
            </div>
        </li>
       
        <li class="dropup nav-item text-center mx-1">
            <a class="nav-link h6" data-toggle="dropdown">
            <i style="color:white" class="fas fa-dice-d6"></i><br>
                <span style="color:white" class="text-xs">Produk</span></a>
            </a>
            <div style="margin-left:-65px;border-bottom:5px solid #FBB600;" class="dropdown-menu shadow py-2 mb-3">
                <a class="dropdown-item py-2" href="https://nusaqu.id/nusa-farm/">Nusa Farm</a>
                <hr class="my-0">
                <a class="dropdown-item py-2" href="https://shop.nusaqu.id/">Nusa Feed</a>
                <hr class="my-0">
                <a class="dropdown-item py-2" href="https://meat.nusaqu.id/">Nusa Meat</a>
                <hr class="my-0">
                <a class="dropdown-item py-2" href="https://shop.nusaqu.id/">Nusa Waste</a>
                <hr class="my-0">
                <a class="dropdown-item py-2" href="https://bunaaqiqah.com/">Buna Aqiqah</a>
                <hr class="my-0">
                <a class="dropdown-item py-2" href="https://bunahomecare.com/">Buna Homecare</a>
            </div>
        </li>
        <li class="dropup nav-item text-center mx-1">
            <a class="nav-link h6" data-toggle="dropdown">
            <i style="color:white" class="fas fa-chart-line"></i><br>
                <span style="color:white" class="text-xs">Pelatihan</span></a>
            </a>
            <div style="margin-left:-50px;border-bottom:5px solid #FBB600;" class="dropdown-menu shadow py-2 mb-3">
                <a class="dropdown-item py-2" href="https://drive.google.com/drive/folders/1cx7757ZeoeiA27IOcN33dyADUXeiDryH" target="_blank">Ebook</a>
                <hr class="my-0">
                <a class="dropdown-item py-2" href="<?= base_url('reseller/video_pembelajaran'); ?> ">Video</a>
                <hr class="my-0">
                <a class="dropdown-item py-2" href="<?= base_url('reseller/video_fbads'); ?> ">FB Ads</a>
            </div>
        </li>
        <li class="dropup nav-item text-center mx-1">
            <a class="nav-link h6" data-toggle="dropdown">
            <i style="color:white" class="fas fa-user"></i><br>
                <span style="color:white" class="text-xs">Akun</span></a>
            </a>
            <div style="margin-left:-105px;border-bottom:5px solid #FBB600;" class="dropdown-menu shadow py-2 mb-3">
                

                <?php
                
                if ($reseller == null) {

                   echo "<a class='dropdown-item py-2' href='". base_url('reseller/akun') ."'>Profil</a>
                   <hr class='my-0'>";
                  
                } else {

                    echo "<a class='dropdown-item py-2' href='". base_url('reseller/akun') ."'>Profil</a>
                   <hr class='my-0'>";
                    echo "<a class='dropdown-item py-2' data-toggle='modal' data-target='#logoutModalrslr' href='#'>Logout</a>";

                }

                ?>

               
            </div>
        </li>
    </ul>
    </nav>

        

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column " style="">

            <!-- Main Content -->
            <div id="content">

                
                <!-- End of Topbar -->