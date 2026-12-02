<style>
.info {
    display: none;
    margin-top: 10px;
    background-color: #f1f1f1;
    padding: 10px;
    border-radius: 5px;
}

body {
    overflow-y: hidden;
    /* Menyembunyikan scroll vertikal */
}

.custom-card {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    background-color: white;
    width: 100%;
}

.custom-card img {
    width: 100%;
    border-radius: 10px;
}

.card-content {
    width: 100%;
    padding-top: 20px;
    text-align: left;
    /* Keeps the content aligned to the left */
}

.card-title {
    font-size: 1.5rem;
    font-weight: bold;
    margin-left: 0;
    text-align: center;
    /* Reduces the gap between image and title */
}


.fa-gear {
    font-size: 2rem;
    /* Increases icon size further */
    margin-right: 10px;
    /* Adds space between the icon and content */
}

/* Responsive layout for larger screens */
@media (min-width: 768px) {
    .custom-card {
        flex-direction: row;
    }

    .custom-card img {
        width: 10%;
        margin-right: 0;
        /* Removes extra margin */
    }

    .card-content {
        padding-left: 10px;
        /* Moves the content closer to the image */
        padding-top: 0;
    }
}
</style>
<div id="loading" class="theme-bg" style="display: none">
    <div class="lds-ripple">
        <div></div>
        <div></div>
    </div>
</div>



<!-- / -->

<!--
  ======================
  Header
  ======================
  -->
<header class="">
    <nav class="navbar header-nav navbar-expand-lg">
        <div class="container-fluid">
            <!-- Brand -->
            <a class="navbar-brand" href="https://pxdraft.com/themeforest/appalive/appalive/index.html#">
                <img class="light-logo" src="https://nusaqu.id/tema/img/ddd.png" title="" alt="" />
                <img class="dark-logo" src="https://nusaqu.id/tema/img/ddd.png" title="" alt="" />
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar"
                aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <!-- / -->

            <!-- Top Menu -->
            <div class="collapse navbar-collapse justify-content-end" id="navbar">
                <ul class="navbar-nav m-auto align-items-lg-center justify-content-lg-center">
                    <li>
                        <a class="nav-link" href="<?= base_url('customer/asuransi'); ?>">Beranda</a>
                    </li>
                    <li class="m-dropdown m-dropdown-multilevel">
                        <a class="nav-link active"
                            href="https://pxdraft.com/themeforest/appalive/appalive/index.html#home">SOP</a>


                    </li>




                </ul>
                <ul class="navbar-nav align-items-lg-center d-none d-lg-block">
                    <li class="nav-btn-link">
                        <a class="m-btn m-btn-t-white" href="<?= base_url('customer/detail'); ?>" id="loginBtn">Menu</a>
                    </li>

                    <!-- Modal -->

                </ul>
            </div>

            <!-- / -->
        </div>
        <!-- Container -->
    </nav>
    <!-- Navbar -->
</header>

<main>
    <!--
    ======================
    Home Banner
    ======================
    -->


    <!--
    ======================
    About us
    ======================
    -->


    <!--
    ======================
    Services
    ======================
    -->
    <section class="section theme-bg banner-effect-section">
        <div class="banner-effect banner-effect-bottom">
            <div class="be dark-bg be-1"></div>
            <div class="be dark-bg be-2"></div>
            <div class="be dark-bg be-3"></div>
        </div>

        <div class="container">
            <div class="row justify-content-center m-45px-b sm-m-25px-b">
                <div class="col-md-10 col-lg-8 text-center">
                    <div class="heading">

                        <h2 class="white-color font-alt"> SOP</h2>
                        <p class="white-color font-alt">
                            Aplikasi Pelayanan tamu memudahkan penerima tamu dalam menyambut dan melayani tamu yang
                            datang ke
                            lokasi dengan berbagai fitur yang tersedia dalam satu genggaman
                        </p>
                    </div>
                </div>
                <!-- col -->
            </div>
            <!-- row -->

            <div class="container">
                <?php foreach($cards as $index => $card): ?>
                <?php if($index % 3 == 0): // Mulai baris baru setiap 3 kartu ?>
                <div class="row">
                    <?php endif; ?>

                    <div class="col-12 col-lg-4 mt-5">
                        <div class="custom-card" onclick="toggleInfo(<?= $index ?>)">
                            <i class="fa-solid fa-gear" style="font-size: 2rem; margin-right: 10px;"></i>
                            <div class="card-content">
                                <div class="card-title"><?= $card->title; ?></div>
                            </div>
                            <i class="fa-solid fa-angles-right" style="font-size: 2rem; margin-right: 10px;"></i>
                        </div>
                        <div class="info" id="info<?= $index ?>" style="display: none;">
                            <p><?= $card->description; ?></p>
                        </div>
                    </div>

                    <?php if(($index + 1) % 3 == 0 || $index == count($cards) - 1): // Tutup row setelah 3 kartu atau di akhir array ?>
                </div>
                <?php endif; ?>

                <?php if($index == 8) break; // Stop setelah 9 kartu ?>
                <?php endforeach; ?>
            </div>






            <!-- row -->
        </div>

    </section>

    <!-- 
    =====================
    Features
    ===================== 
    -->


    <!-- 
    =====================
    Tab
    ===================== 
    -->
    <section class="section p-0px-t">
        <div class="tab-style-1">
            <div class="tab-style-nav theme-bg box-shadow">
                <div class="container">
                    <ul class="nav nav-fill justify-content-center" id="pills-tab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link theme-after active" id="pills-Features-tab" data-toggle="pill"
                                href="https://pxdraft.com/themeforest/appalive/appalive/index.html#pills-Features"
                                role="tab" aria-controls="pills-Features" aria-selected="false">
                                <i class="fab fa-renren"></i>
                                <span>Discover</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link theme-after" id="pills-home-tab" data-toggle="pill"
                                href="https://pxdraft.com/themeforest/appalive/appalive/index.html#pills-home"
                                role="tab" aria-controls="pills-home" aria-selected="true">
                                <i class="far fa-chart-bar"></i>
                                <span>Planning</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link theme-after" id="pills-profile-tab" data-toggle="pill"
                                href="https://pxdraft.com/themeforest/appalive/appalive/index.html#pills-profile"
                                role="tab" aria-controls="pills-profile" aria-selected="false">
                                <i class="fas fa-code"></i>
                                <span>Design</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <!--  -->

            <div class="container">
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-Features" role="tabpanel"
                        aria-labelledby="pills-Features-tab">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <img src="<?= base_url('assets'); ?>/tamu/tab-1.svg" title="" alt="" />
                            </div>
                            <!-- col -->
                            <div class="col-lg-6 md-m-30px-t">
                                <div class="card-box-01 p-50px-l md-p-0px-l">
                                    <label class="theme-color">Our Work Flow</label>
                                    <h3 class="font-alt dark-color">
                                        The Leader in
                                        <span class="theme-color">Website Design</span>
                                    </h3>
                                    <p class="large-text">
                                        Lorem ipsum dolor sit amet, consectetuer adipiscing
                                        elit. Aenean commodo ligula eget dolor. Aenean massa.
                                        Cum sociis natoque
                                    </p>
                                    <div class="row p-10px-t">
                                        <div class="col-md-6">
                                            <ul class="list-style-1 m-0px p-0px">
                                                <li class="theme-after">
                                                    <i class="ti-check theme-color"></i>Advanced
                                                    Options
                                                </li>
                                                <li class="theme-after">
                                                    <i class="ti-check theme-color"></i>Perfect Design
                                                </li>
                                                <li class="theme-after">
                                                    <i class="ti-check theme-color"></i>Documentation
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <ul class="list-style-1 m-0px p-0px">
                                                <li class="theme-after">
                                                    <i class="ti-check theme-color"></i>Reasonable
                                                    Pricing
                                                </li>
                                                <li class="theme-after">
                                                    <i class="ti-check theme-color"></i>Team Works
                                                </li>
                                                <li class="theme-after">
                                                    <i class="ti-check theme-color"></i>Creative Ideas
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="btn-bar">
                                        <a class="m-btn m-btn-theme"
                                            href="https://pxdraft.com/themeforest/appalive/appalive/index.html#">Get
                                            Start</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- row -->
                    </div>
                    <!-- tab content -->

                    <div class="tab-pane fade" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                        <div class="row align-items-center">
                            <div class="col-lg-6 md-m-30px-b">
                                <div class="card-box-01 p-50px-l md-p-0px-l">
                                    <label class="theme-color">Our Work Flow</label>
                                    <h3 class="font-alt dark-color">
                                        The Leader in
                                        <span class="theme-color">Website Design</span>
                                    </h3>
                                    <p class="large-text">
                                        Lorem ipsum dolor sit amet, consectetuer adipiscing
                                        elit. Aenean commodo ligula eget dolor. Aenean massa.
                                        Cum sociis natoque
                                    </p>
                                    <div class="row p-10px-t">
                                        <div class="col-md-6">
                                            <ul class="list-style-1 m-0px p-0px">
                                                <li class="theme-after">
                                                    <i class="ti-check theme-color"></i>Advanced
                                                    Options
                                                </li>
                                                <li class="theme-after">
                                                    <i class="ti-check theme-color"></i>Perfect Design
                                                </li>
                                                <li class="theme-after">
                                                    <i class="ti-check theme-color"></i>Documentation
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <ul class="list-style-1 m-0px p-0px">
                                                <li class="theme-after">
                                                    <i class="ti-check theme-color"></i>Reasonable
                                                    Pricing
                                                </li>
                                                <li class="theme-after">
                                                    <i class="ti-check theme-color"></i>Team Works
                                                </li>
                                                <li class="theme-after">
                                                    <i class="ti-check theme-color"></i>Creative Ideas
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="btn-bar">
                                        <a class="m-btn m-btn-theme"
                                            href="https://pxdraft.com/themeforest/appalive/appalive/index.html#">Get
                                            Start</a>
                                    </div>
                                </div>
                            </div>
                            <!-- col -->

                            <div class="col-lg-6">
                                <img src="./AppAlive_files/tab-2.svg" title="" alt="" />
                            </div>
                            <!-- col -->
                        </div>
                        <!-- row -->
                    </div>
                    <!-- tab content -->

                    <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <img src="<?= base_url('assets'); ?>/tamu/tab-3.svg" title="" alt="" />
                            </div>
                            <!-- col -->

                            <div class="col-lg-6 md-m-30px-t">
                                <div class="card-box-01 p-50px-l md-p-0px-l">
                                    <label class="theme-color">Our Work Flow</label>
                                    <h3 class="font-alt dark-color">
                                        The Leader in
                                        <span class="theme-color">Website Design</span>
                                    </h3>
                                    <p class="large-text">
                                        Lorem ipsum dolor sit amet, consectetuer adipiscing
                                        elit. Aenean commodo ligula eget dolor. Aenean massa.
                                        Cum sociis natoque
                                    </p>
                                    <div class="row p-10px-t">
                                        <div class="col-md-6">
                                            <ul class="list-style-1 m-0px p-0px">
                                                <li class="theme-after">
                                                    <i class="ti-check theme-color"></i>Advanced
                                                    Options
                                                </li>
                                                <li class="theme-after">
                                                    <i class="ti-check theme-color"></i>Perfect Design
                                                </li>
                                                <li class="theme-after">
                                                    <i class="ti-check theme-color"></i>Documentation
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <ul class="list-style-1 m-0px p-0px">
                                                <li class="theme-after">
                                                    <i class="ti-check theme-color"></i>Reasonable
                                                    Pricing
                                                </li>
                                                <li class="theme-after">
                                                    <i class="ti-check theme-color"></i>Team Works
                                                </li>
                                                <li class="theme-after">
                                                    <i class="ti-check theme-color"></i>Creative Ideas
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="btn-bar">
                                        <a class="m-btn m-btn-theme"
                                            href="https://pxdraft.com/themeforest/appalive/appalive/index.html#">Get
                                            Start</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- row -->
                    </div>
                    <!-- tab content -->
                </div>
            </div>
        </div>
    </section>

    <!-- 
    =====================
    Video Bg
    ===================== 
    -->

    <!-- 
    =====================
    Our Team
    ===================== 
    -->


    <!-- 
    =====================
    Price Table
    ===================== 
    -->


    <!--
    ======================
    Testimonial
    ======================
    -->


    <!-- 
    =====================
    Latest Blog
    ===================== 
    -->

</main>



<footer class="footer">
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <!-- Kiri -->
                <div class="col-sm-4 text-start">
                    <h5 style="color: white;">nusaQu Indonesia</h5>
                    <p>
                        PT Nusa Sentosa Indonesia <br>
                        Jalan Kandang Sapi, RT.02/RW.08, Sasak Panjang, Kec. Tajur Halang, Kabupaten Bogor, Jawa Barat
                        16320
                    </p>
                    <ul class="social-icons">
                        <li>
                            <a class="facebook" href="#"><i class="fab fa-facebook-square"></i></a>
                        </li>
                        <li>
                            <a class="twitter" href="#"><i class="fab fa-twitter"></i></a>
                        </li>
                        <li>
                            <a class="linkedin" href="#"><i class="fab fa-linkedin"></i></a>
                        </li>
                        <li>
                            <a class="instagram" href="#"><i class="fab fa-instagram"></i></a>
                        </li>
                    </ul>
                </div>

                <!-- Tengah -->
                <div class="col-sm-4 text-start" style="margin-left: 120px;">
                    <h6>Product</h6>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a href="#">Nusa Farm</a>
                        </li>
                        <li class="nav-item">
                            <a href="#">Nusa Feed</a>
                        </li>
                        <li class="nav-item">
                            <a href="#">Nusa Meat</a>
                        </li>
                        <li class="nav-item">
                            <a href="#">Nusa Waste</a>
                        </li>
                        <li class="nav-item">
                            <a href="#">Nusa Shop</a>
                        </li>
                        <li class="nav-item">
                            <a href="#">Nusa Academy</a>
                        </li>
                        <li class="nav-item">
                            <a href="#">Nusa Rich</a>
                        </li>
                    </ul>
                </div>

                <!-- Kanan -->
                <div class="col-sm-2 text-start">
                    <h6>Layanan</h6>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a href="#">Kemitraan Ternak</a>
                        </li>
                        <li class="nav-item">
                            <a href="#">Tabungan Qurban</a>
                        </li>
                        <li class="nav-item">
                            <a href="#">Kemitraan Bisnis</a>
                        </li>
                        <li class="nav-item">
                            <a href="#">Kemitraan Pakan</a>
                        </li>
                        <li class="nav-item">
                            <a href="#">Kalkulator Investasi</a>
                        </li>
                        <li class="nav-item">
                            <a href="#">Reseller</a>
                        </li>
                        <li class="nav-item">
                            <a href="#">Qurban Praktis</a>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
    <!-- footer top -->

    <div class="footer-bottom">
        <div class="container">
            <div class="copyright text-center">
                <p>All © Copyright by . All Rights Reserved.</p>
            </div>
        </div>
    </div>
</footer>

<!--MODAL-->
<!-- Modal -->



<!-- Jquery -->
<script src="<?= base_url('assets'); ?>/tamu/jquery-3.2.1.min.js"></script>
<script src="<?= base_url('assets'); ?>/tamu/jquery-migrate-3.0.0.min.js"></script>
<!-- End -->

<!-- Plugin JS -->
<script src="<?= base_url('assets'); ?>/tamu/jquery.appear.js"></script>
<!--appear-->
<script src="<?= base_url('assets'); ?>/tamu/popper.min.js"></script>
<!--popper-->
<script src="<?= base_url('assets'); ?>/tamu/bootstrap.js"></script>
<!--bootstrap-->
<!-- End -->

<!-- Custom -->
<script src="<?= base_url('assets'); ?>/tamu/custom.js"></script>
<!-- End -->

<script>
function toggleInfo(index) {
    var info = document.getElementById("info" + index);
    if (info.style.display === "none" || info.style.display === "") {
        info.style.display = "block";
    } else {
        info.style.display = "none";
    }
}
</script>


</script>
<script type="text/javascript" src="<?= base_url('assets'); ?>/tamu/jquery.magnific-popup.min.js"></script>
<script type="text/javascript" src="<?= base_url('assets'); ?>/tamu/owl.carousel.min.js"></script>
<script type="text/javascript" src="<?= base_url('assets'); ?>/tamu/jquery.vide.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Inisialisasi modal tanpa backdrop
var loginModal = new bootstrap.Modal(document.getElementById('loginModal'), {
    backdrop: false
});

// Tombol untuk memunculkan modal
document.getElementById('loginBtn').addEventListener('click', function() {
    loginModal.show();
});
</script>
<script>
function checkPassword() {
    var inputPassword = document.getElementById("passwordInput").value;
    var correctPassword = "12rahasia";

    if (inputPassword === correctPassword) {
        // Redirect to a local CodeIgniter URL after successful password entry
        window.location.href =
            "<?= base_url('your_controller/your_function'); ?>"; // Change this URL to your desired CodeIgniter route
    } else {
        document.getElementById("passwordError").style.display = "block";
    }
}
</script>

</body>
<!-- ========== End of Body ========== -->

</html>