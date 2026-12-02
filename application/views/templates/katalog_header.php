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
    <style>
    /* Responsive styles */
    @media (max-width: 768px) {
        .search-wrapper {
            flex-wrap: wrap;
        }

        .search-input-container {
            flex: 1 1 70%;
        }

        .search-btn {
            flex: 0 0 45px;
        }

        .filter-btn {
            flex: 0 0 auto;
        }

        .filter-buttons-row {
            flex-direction: column;
            gap: 8px;
        }

        .dropdown button {
            width: 100%;
        }
    }

    @media (max-width: 576px) {
        .search-input-container {
            flex: 1 1 100%;
            margin-bottom: 10px;
        }

        .search-wrapper {
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .search-btn,
        .filter-btn {
            flex: 0 0 auto;
        }

        #filterToggleBtn {
            margin-left: auto;
        }
    }
    </style>

    <!-- Custom styles for this template-->
    <link href="<?= base_url('assets'); ?>/css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@x.x.x/dist/select2-bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap4.min.css">



</head>

<body id="page-top">

    <nav class="navbar navbar-expand-md navbar-dark shadow" style="background-color:#FFDEAD;">
        <div class="row">
            <div class="col-md-3 d-flex justify-content-center align-items-center  text-center mb-2">
                <?php echo " <a style='text-decoration:none;' href='".site_url('katalog')."'> "; ?>
                <img src="<?= base_url('assets/img/nusaqu.png'); ?>" width="50%" alt="logo" class="logo">
                <?php echo " </a>"; ?>
            </div>
            <div class="col-md-6 d-flex justify-content-center align-items-center">

                <form style="width:100%;" action="<?php echo base_url('katalog/p/search') ?>" method="get">
                    <div class="input-group">
                        <input type="text" class="form-control" name="keyword" style="border-radius:10px;"
                            placeholder="Cari Produk" aria-label="Cari Produk">
                        <div class="input-group-append ml-2">
                            <button type="button" class="btn" id="filterToggleBtn"
                                style="background-color:#FFF0DB;border-radius:10px;">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                        </div>
                        <div class="input-group-append ml-2">
                            <button class="btn" type="submit" style="background-color:orange;border-radius:10px;"><i
                                    class="fas fa-search"></i></button>
                        </div>

                    </div>

                    <div id="filterContainer" class="filter-buttons-container mt-3"
                        style="display: none; background-color:#FFDEAD;">
                        <div class="filter-buttons-row"
                            style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 10px;">
                            <div class="dropdown">
                                <button class="btn dropdown-toggle" type="button" id="kategoriDropdown"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                    style="background-color: white; border: 1px solid #ddd; border-radius: 5px; padding: 8px 15px; min-width: 150px; text-align: left;">
                                    Semua Kategori

                                </button>
                                <div class="dropdown-menu" aria-labelledby="kategoriDropdown">
                                    <a class="dropdown-item" href="#" data-value="">Semua Kategori</a>
                                    <?php 
    // Ambil data kategori unik dari tabel product
    $kategori_values = [
        '1' => 'Premium',
        '2' => 'Medium',
        '3' => 'Ekonomis'
    ];
    
    foreach($kategori_values as $id => $nama): ?>
                                    <a class="dropdown-item" href="#" data-value="<?= $id ?>"><?= $nama ?></a>
                                    <?php endforeach; ?>
                                </div>

                                <input type="hidden" name="kategori" id="kategoriInput" value="">
                            </div>



                            <div class="dropdown">
                                <button class="btn dropdown-toggle" type="button" id="ratingDropdown"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                    style="background-color: white; border: 1px solid #ddd; border-radius: 5px; padding: 8px 15px; min-width: 100px; text-align: left;">
                                    Kandang

                                </button>
                                <div class="dropdown-menu" aria-labelledby="mitraDropdown">
                                    <a class="dropdown-item" href="#" data-value="">Semua Mitra</a>
                                    <?php
    $mitras = $this->db->get('mitra_bisnis')->result();
    foreach ($mitras as $mitra):
    ?>
                                    <a class="dropdown-item" href="#" data-value="<?= $mitra->id_mitra ?>">
                                        <?= $mitra->nama_mitra ?>
                                    </a>
                                    <?php endforeach; ?>
                                </div>

                                <input type="hidden" name="rating" id="ratingInput" value="">
                            </div>

                            <button type="submit" class="btn"
                                style="background-color: #FFA500; color: white; border-radius: 5px; padding: 8px 15px;">
                                Terapkan
                            </button>

                            <a href="<?= base_url('katalog') ?>" class="btn btn-outline-secondary"
                                style="border-radius: 5px; padding: 8px 15px;">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>

            </div>
            <div class="col-md-3 text-center mb-2">
                
                <?php
    
                    $id_reseller = $this->input->cookie('reseller',true);
                    $idid = 1056;
                    $idid2 = 1063;
                
                    if($id_reseller == $idid){ 
                        
                        echo "<img  src='" . base_url('assets/img/gemilang.png') . "'  width='50%' alt=''>";
                        
                    } else if($id_reseller == $idid2){
                         echo "<img  src='" . base_url('assets/img/Wakafwarior.png') . "'  width='30%' alt=''>";
                    } else {
                        
                        echo "";
                    } 
                    
                  ?>
             
               
       
            </div>
            
        </div>
    </nav>
    <!-- Ensure jQuery is loaded before this script -->
    <!-- Ensure jQuery is loaded before this script -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get the filter toggle button and filter container
        var filterToggleBtn = document.getElementById('filterToggleBtn');
        var filterContainer = document.getElementById('filterContainer');

        // Add click event listener to the button
        filterToggleBtn.addEventListener('click', function() {
            // Toggle filter container visibility
            if (filterContainer.style.display === 'none' || filterContainer.style.display === '') {
                filterContainer.style.display = 'block';
                filterToggleBtn.innerHTML =
                    '<i class="fas fa-times" style="margin-right: 5px;"></i> Close';
            } else {
                filterContainer.style.display = 'none';
                filterToggleBtn.innerHTML =
                    '<i class="fas fa-filter" style="margin-right: 5px;"></i> Filter';
            }
        });

        // Setup dropdown functionality
        document.querySelectorAll('.dropdown-item').forEach(function(item) {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                var dropdown = this.closest('.dropdown');
                var toggleBtn = dropdown.querySelector('.dropdown-toggle');
                var input = dropdown.querySelector('input[type="hidden"]');
                var value = this.getAttribute('data-value');

                // Update button text and hidden input
                toggleBtn.textContent = this.textContent;
                toggleBtn.innerHTML +=
                    '<i class="fas fa-chevron-down" style="float: right; margin-top: 5px;"></i>';
                input.value = value;
            });
        });
    });
    </script>
