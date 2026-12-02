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

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar" style="background:white;">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center " href="index.html">
                
                <img style="width:70%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
               
            </a>

            <li class="nav-item" >
                <a class="nav-link" href="<?= base_url('bisnis'); ?>">
                    <i class="fas fa-fw fa-tachometer-alt" style="color:orange;"></i>
                    <span class="text-black-50" >Dashboard</span></a>
            </li>

            <!-- Divider --> 
            <!-- <hr class="sidebar-divider my-0"> -->

            <?php 
            
            $role_id = $this->session->userdata('role_id');
            $queryMenu = "SELECT `mitrabisnis_menu`.`id`, `menu`,`mitrabisnis_menu`.`icon`
                            FROM `mitrabisnis_menu` JOIN `mitrabisnis_access_menu`
                              ON `mitrabisnis_menu`.`id` = `mitrabisnis_access_menu`.`menu_id`
                           WHERE `mitrabisnis_access_menu`.`role_id` = $role_id
                        ORDER BY `mitrabisnis_menu`.`urutan`  ASC
                        
                        ";

            $menu = $this->db->query($queryMenu)->result_array();
            
            ?>

            <!-- LOPPING MENU -->
            <?php foreach($menu as $m) : ?>
            <!-- Nav Item - Dashboard -->


            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#<?= "menu".$m['id']; ?>"
                    aria-expanded="true" aria-controls="<?= "menu".$m['id']; ?>">
                    <i class="<?= $m['icon']; ?>" style="color:orange;"></i>
                    <span class="text-black-50"><?= $m['menu']; ?></span>
                </a>

                <div id="<?= "menu".$m['id'] ?>" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">

                    <div style="background:orange;" class="py-2 collapse-inner rounded">

                     <!-- SIAPKAN SUBMENU SESUAI MENU -->
                     <?php 
                        $menuId = $m['id'];
                        $querySubMenu = "SELECT * FROM `mitrabisnis_sub_menu` JOIN `mitrabisnis_menu`
                                             ON `mitrabisnis_sub_menu`.`menu_id` = `mitrabisnis_menu`.`id`
                                          WHERE `mitrabisnis_sub_menu`.`menu_id` = $menuId
                                            AND `mitrabisnis_sub_menu`.`is_active` = 1
                                        ";

                        $subMenu = $this->db->query($querySubMenu)->result_array();
                       
                    ?>

                    <?php foreach($subMenu as $sm) : ?>
                        
                        <a class="collapse-item" style="color:white;" href="<?= base_url($sm['url']); ?>"><?= $sm['title']; ?></a>

                        
            <?php endforeach; ?>

                    </div>
                </div>
            </li>
            

                   

            <?php endforeach; ?>

            <!-- Nav Item - Pages Collapse Menu -->
            <!-- <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Produk</span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        
                        <a class="collapse-item" href="<?= base_url('bisnis/product'); ?>">Data Master</a>
                        <a class="collapse-item" href="<?= base_url('bisnis/qrcode'); ?>">QR Code Produk</a>
                        <a class="collapse-item" href="<?= base_url('bisnis/timbangan'); ?>">Data Timbangan</a>
                    </div>
                </div>
            </li>

             <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#bisnis"
                    aria-expanded="true" aria-controls="bisnis">
                    <i class="fas fa-fw fa-wrench"></i>
                    <span>Tabungan Qurban</span>
                </a>
                <div id="bisnis" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="<?= base_url('bisnis/pemesanan'); ?>">Data Pemesanan</a>
                        <a class="collapse-item" href="<?= base_url('bisnis/pembayaran'); ?>">Data Pembayaran</a>
                        <a class="collapse-item" href="<?= base_url('bisnis/reqpembayaran'); ?>">Reques Pembayaran</a>
                    </div>
                </div>
            </li> -->

            <!-- <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#bisnis2"
                    aria-expanded="true" aria-controls="bisnis">
                    <i class="fas fa-fw fa-wrench"></i>
                    <span>Investasi</span>
                </a>
                <div id="bisnis2" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="<?= base_url('bisnis/investasi'); ?>">Data Investasi</a>
                        <a class="collapse-item" href="<?= base_url('bisnis/reqinvestasi'); ?>">Reques Investasi</a>
                        <a class="collapse-item" href="<?= base_url('bisnis/pemasukaninves'); ?>">Pemasukan Investasi</a>
                        <a class="collapse-item" href="<?= base_url('bisnis/asuransi'); ?>">Asuransi</a>
                    </div>
                </div>
            </li> -->

            <!-- <li class="nav-item">
                <a class="nav-link" href="<?= base_url('bisnis/dokumen'); ?>">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dokumen</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="<?= base_url('bisnis/mitra'); ?>">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>mitra</span></a>
            </li> -->

            <!-- <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#reseller"
                    aria-expanded="true" aria-controls="reseller">
                    <i class="fas fa-fw fa-wrench"></i>
                    <span>Reseller</span>
                </a>
                <div id="reseller" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="<?= base_url('bisnis/reseller'); ?>">Data Reseller</a>
                        <a class="collapse-public function kesehatan(){

    //     $data = array(
            
    //         'mitra_bisnis' => $this->db->get_where('mitra_bisnis', ['kode_mitra' => $this->session->userdata('kode_mitra')])->row_array(),
    //         'auth_mitrabisnis' => $this->db->get_where('auth_mitrabisnis', ['kode_mitra' => $this->session->userdata('kode_mitra'), 'no_auth' => $this->session->userdata('no_auth')])->row_array(),
            
    //         'title' => 'Kesehatan',
    //         'kesehatan' => $this->bisnis_model->get_kesehatan()->result(),

    //     );
       
    //     $this->load->view('templates/bisnis_header', $data);
    //     $this->load->view('bisnis/kesehatan');
	// 	$this->load->view('templates/bisnis_footer');

    // }item" href="<?= base_url('bisnis/reqreseller'); ?>">Reques Reseller</a>
                    </div>
                </div>
            </li> -->

            <!-- <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#pegawai"
                    aria-expanded="true" aria-controls="pegawai">
                    <i class="fas fa-fw fa-wrench"></i>
                    <span>Pegawai</span>
                </a>
                <div id="pegawai" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="<?= base_url('bisnis/pegawai'); ?>">Data Pegawai</a>
                        <a class="collapse-item" href="<?= base_url('bisnis/reqreseller'); ?>">Akses Pegawai</a>
                    </div>
                </div>
            </li> -->

            <li class="nav-item">
                <a class="nav-link" href="<?= base_url('auth/logoutbisnis'); ?>">
                    <i class="fas fa-fw fa-tachometer-alt" style="color:orange;"></i>
                    <span class="text-black-50">Logout</span></a>
            </li>
            

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                   
                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        
                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= $auth_mitrabisnis['nama']; ?></span>
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= $mitra_bisnis['nama_mitra']; ?></span>
                                <img class="img-profile rounded-circle"
                                    src="<?= base_url('assets/img/profile/') . $mitra_bisnis['foto_mitra']; ?>">
                                </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Activity Log
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="<?= base_url('auth/logoutbisnis') ?>" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->