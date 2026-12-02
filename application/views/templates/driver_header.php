<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1.0, user-scalable=0">
    <meta name="theme-color" content="#FBB600"> <meta name="description" content="NusaQu Driver Application">
    <meta name="author" content="NusaQu">
    
    <title><?= $title; ?></title>
    <link rel="shortcut icon" href="<?= base_url('assets/img/logo.png'); ?>" type="image/x-icon">

    <link href="<?= base_url('assets'); ?>/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    <link href="<?= base_url('assets'); ?>/css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
    <link rel="stylesheet" href="<?= base_url('assets'); ?>/css/style.css" rel="stylesheet" type="text/css">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@x.x.x/dist/select2-bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap4.min.css">

    <style>
        /* Animasi Halaman Muncul */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        #content-wrapper {
            animation: fadeIn 0.4s ease-out forwards;
            background-color: #f8f9fa;
            min-height: 100vh;
            padding-bottom: 80px; /* Memberi ruang agar konten tidak tertutup bottom nav */
        }

        /* Container Bottom Nav agar Responsive & Center di Desktop */
        .bottom-nav-wrapper {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            display: flex;
            justify-content: center;
            pointer-events: none; /* Area transparan tidak menghalangi klik */
        }

        /* Styling Bottom Nav */
        .mobile-bottom-nav {
            pointer-events: auto; /* Navigasi tetap bisa diklik */
            background: #FBB600;
            width: 100%;
            max-width: 600px; /* Sesuai dengan lebar grid content col-md-8 */
            border-radius: 20px 20px 0 0;
            box-shadow: 0 -4px 20px rgba(251, 182, 0, 0.4);
            padding: 5px 0;
            transition: all 0.3s ease;
        }

        /* Item Menu Navigasi */
        .mobile-bottom-nav .nav-item {
            flex: 1;
            text-align: center;
        }

        .mobile-bottom-nav .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            padding: 8px 0;
            transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275); /* Efek membal */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .mobile-bottom-nav .nav-link i {
            font-size: 1.3rem;
            margin-bottom: 3px;
            transition: transform 0.2s ease;
        }

        .mobile-bottom-nav .nav-link span {
            font-size: 0.7rem;
            font-weight: 600;
        }

        /* Hover & Active States Menu */
        .mobile-bottom-nav .nav-link:hover,
        .mobile-bottom-nav .nav-link:focus,
        .mobile-bottom-nav .nav-item.active .nav-link {
            color: #ffffff !important;
            transform: translateY(-3px); /* Naik sedikit saat disentuh */
        }

        .mobile-bottom-nav .nav-link:hover i,
        .mobile-bottom-nav .nav-item.active .nav-link i {
            transform: scale(1.15); /* Icon membesar */
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        /* Dropup Menu Styling (Menu Akun) */
        .mobile-bottom-nav .dropdown-menu {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            margin-bottom: 15px !important;
            padding: 10px;
            min-width: 150px;
            transform-origin: bottom center;
            animation: popUp 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes popUp {
            from { opacity: 0; transform: scale(0.9) translateY(10px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .dropdown-item {
            border-radius: 10px;
            font-weight: 600;
            color: #555;
            transition: background 0.2s;
            text-align: center;
        }
        
        .dropdown-item:hover {
            background-color: #fff3cd;
            color: #FBB600;
        }

        /* Menyesuaikan posisi dropup agar pas di tengah icon profile */
        .dropup .dropdown-menu {
            left: 50% !important;
            right: auto !important;
            transform: translateX(-50%) !important;
        }
    </style>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>
</head>

<body id="page-top" class="sidebar-toggled">

    <div id="wrapper">

        <div class="bottom-nav-wrapper">
            <nav class="navbar navbar-expand mobile-bottom-nav">
                <ul class="navbar-nav w-100 d-flex justify-content-around">

                    <li class="nav-item <?= ($this->uri->segment(2) == '') ? 'active' : ''; ?>">
                        <a class="nav-link" href="<?= base_url('driver'); ?>">
                            <i class="fas fa-home"></i>
                            <span>Beranda</span>
                        </a>
                    </li>

                    <li class="nav-item <?= ($this->uri->segment(2) == 'riwayat') ? 'active' : ''; ?>">
                        <a class="nav-link" href="<?= base_url('driver/riwayat'); ?>">
                            <i class="fas fa-history"></i>
                            <span>Riwayat</span>
                        </a>
                    </li>

                    <li class="nav-item dropup <?= ($this->uri->segment(2) == 'akun') ? 'active' : ''; ?>">
                        <a class="nav-link" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-user-circle"></i>
                            <span>Akun</span>
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item py-2" href="<?= base_url('driver/akun') ?>">Profil Saya</a>
                            <?php if ($driver != null) : ?>
                                <div class="dropdown-divider my-1"></div>
                                <a class="dropdown-item py-2 text-danger" href="#" data-toggle="modal" data-target="#logoutModaldriver">
                                    <i class="fas fa-sign-out-alt mr-1"></i> Logout
                                </a>
                            <?php endif; ?>
                        </div>
                    </li>

                </ul>
            </nav>
        </div>

        <div id="content-wrapper" class="d-flex flex-column">

            <div id="content">