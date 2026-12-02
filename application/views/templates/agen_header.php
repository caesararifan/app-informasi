<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= $title ?> </title>
    <!-- plugins:css -->

   
    <!-- Pastikan versinya 3.x atau 4.x -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0"></script>

    <link rel="stylesheet" href="<?= base_url('assets2'); ?>/vendors/feather/feather.css">
    <link rel="stylesheet" href="<?= base_url('assets2'); ?>/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="<?= base_url('assets2'); ?>/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="<?= base_url('assets2'); ?>/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?= base_url('assets2'); ?>/vendors/typicons/typicons.css">
    <link rel="stylesheet" href="<?= base_url('assets2'); ?>/vendors/simple-line-icons/css/simple-line-icons.css">
    <link rel="stylesheet" href="<?= base_url('assets2'); ?>/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="<?= base_url('assets2'); ?>/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="<?= base_url('assets2'); ?>/vendors/datatables.net-bs4/dataTables.bootstrap4.css">
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets2'); ?>/js/select.dataTables.min.css">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="<?= base_url('assets2'); ?>/css/style.css">
    <!-- endinject -->
    <link rel="shortcut icon" href="<?= base_url('assets2'); ?>/images/favicon.png" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@x.x.x/dist/select2-bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap4.min.css">
  </head>
  <body class="with-welcome-text">
    <div class="container-scroller">
    
      <!-- partial:partials/_navbar.html -->
      <nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex align-items-top flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
          <div class="me-3">
            <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-bs-toggle="minimize">
              <span class="icon-menu"></span>
            </button>
          </div>
          <div>
            <a class="navbar-brand brand-logo" href="index.html">
              <img src="<?= base_url('assets'); ?>/img/nusaqu.png" alt="logo" />
            </a>
            <a class="navbar-brand brand-logo-mini" href="index.html">
              <img src="assets/images/logo-mini.svg" alt="logo" />
            </a>
          </div>
        </div>
        <div class="navbar-menu-wrapper d-flex align-items-top">
          <ul class="navbar-nav">
            <li class="nav-item fw-semibold d-none d-lg-block ms-0">
              <h1 class="welcome-text">Welcome Back, <span class="text-black fw-bold"><?= $agen['nama_agen']; ?></span></h1>
              <h3 class="welcome-sub-text">Bayak Sinergi Semakin Terintegrasi </h3>
            </li>
          </ul>
          
         
        </div>
      </nav>
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_sidebar.html -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
          <ul class="nav">
           

             <li class="nav-item nav-category">Sales</li>
            <li class="nav-item">
                
              <a class="nav-link <?= ($page == 'datanusahub') ? 'active' : '' ?>" data-bs-toggle="collapse" href="#hub-center" aria-expanded="false" aria-controls="hub-center">
                <i class="menu-icon mdi mdi-account-supervisor-circle-outline"></i>
                <span class="menu-title">Database</span>
                <i class="menu-arrow"></i>
              </a>

              <div class="collapse" id="hub-center">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="<?= base_url('agen/datasales'); ?>">Data Agen / Merchant</a></li>
                  <li class="nav-item"> <a class="nav-link" href="<?= base_url('agen/transaksi'); ?>">Data Transaksi</a></li>
                 
                </ul>
              </div>
            </li>

           
          </ul>
        </nav>