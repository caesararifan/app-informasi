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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <title><?= $title; ?></title>
    <link rel="shortcut icon" href="<?= base_url('assets/img/logo.PNG'); ?>" type="image/x-icon">
    <!-- Custom fonts for this template-->
    <link href="<?= base_url('assets'); ?>/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    
    <link rel="stylesheet" href="<?= base_url('assets'); ?>/css/style.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="<?= base_url('assets'); ?>/css/app.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="<?= base_url('assets'); ?>/css/app-responsive.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="<?= base_url('assets'); ?>/css/page.css" rel="stylesheet" type="text/css">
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

<nav class="navbar-top" style="background-color:#FBB600;">
    <div class="main">
        <a href="<?= base_url(); ?>">
            <img src="assets/img/nusaqu.png" alt="logo" class="logo">
        </a>
        <form action="<?= base_url(); ?>search" method="get">
            <input type="text" placeholder="Cari produk" name="q" autocomplete="off">
            <i class="icofont-search"></i>
        </form>
        <a href="#" data-toggle="modal" data-target="#modalCart" class="cart-link">
            
                <i class="fa fa-shopping-cart cart-icon"></i>
           
        </a>
    </div>
    <div class="main-mobile">
        <i class="fa fa-bars"></i>
        <a href="<?= base_url(); ?>">   
            <img src="assets/img/nusaqu.png" alt="logo" class="logo">
        </a>
        <a href="#" data-toggle="modal" data-target="#modalCart" class="cart-link">
            
                <i class="fa fa-shopping-cart cart-icon"></i>
            
            
            
        </a>
    </div>
</nav>

<div class="overlay-menu"></div>
<div class="side-bar-menu-mobile">
    <div class="menu">

        <div class="img" style="background-color:#FBB600;">
            <img src="assets/img/nusaqu.png" alt="logo" class="logo">
        </div>

        <a href="<?= base_url(); ?>">Home</a>
        <a href="<?= base_url(); ?>tracking">Cek Pesanan</a>
       
       
    </div>
</div>


<div class="navbar-bottom">
    <div class="main">
        <a href="<?= base_url(); ?>">Home</a>
        <a href="<?= base_url(); ?>tracking">Cek Pesanan</a>
     
    </div>
</div>
<div class="navbar-bottom-mobile" style="background-color:#FBB600">
    <div class="main-mobile-bottom">
        <form action="<?= base_url(); ?>search" method="get">
            <input type="text" name="q"  placeholder="Cari produk" autocomplete="off">
            <i class="icofont-search"></i>
        </form>
    </div>
</div>

<div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
  <ol class="carousel-indicators">
    <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
  </ol>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img class="d-block w-100" src="..." alt="First slide">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100" src="..." alt="Second slide">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100" src="..." alt="Third slide">
    </div>
  </div>
  <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
  </a>
</div>
