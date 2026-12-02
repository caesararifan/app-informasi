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
            <!-- / -->

            <!-- Mobile Toggle -->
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
                    <li class="m-dropdown m-dropdown-multilevel">
                        <a class="nav-link active"
                            href="https://pxdraft.com/themeforest/appalive/appalive/index.html#home">Home</a>
                        <i class="fa fa-angle-down m-dropdown-toggle"></i>
                        <ul class="m-dropdown-menu">
                            <li>
                                <a href="https://pxdraft.com/themeforest/appalive/appalive/index.html">Home Option 1</a>
                            </li>
                            <li>
                                <a href="https://pxdraft.com/themeforest/appalive/appalive/index-01.html">Home Option
                                    2</a>
                            </li>
                            <li>
                                <a href="https://pxdraft.com/themeforest/appalive/appalive/index-02.html">Home Option
                                    3</a>
                            </li>
                            <li>
                                <a href="https://pxdraft.com/themeforest/appalive/appalive/index-03.html">Home Option
                                    4</a>
                            </li>
                            <li>
                                <a href="https://pxdraft.com/themeforest/appalive/appalive/index-04.html">Home Option
                                    5</a>
                            </li>
                            <li>
                                <a href="https://pxdraft.com/themeforest/appalive/appalive/index-05.html">Home Option
                                    6</a>
                            </li>
                            <li>
                                <a href="https://pxdraft.com/themeforest/appalive/appalive/index-06.html">Home Option
                                    7</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a class="nav-link"
                            href="https://pxdraft.com/themeforest/appalive/appalive/index.html#feature">Features</a>
                    </li>

                    <li>
                        <a class="nav-link" href="https://pxdraft.com/themeforest/appalive/appalive/index.html#blog">Our
                            Blog</a>
                    </li>


                </ul>
                <ul class="navbar-nav align-items-lg-center d-none d-lg-block">
                    <li class="nav-btn-link">
                        <a class="m-btn m-btn-t-white" href="#" id="loginBtn">Login</a>
                    </li>

                    <!-- Modal -->
                    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="loginModalLabel">Masuk</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form class="user" method="post" action="<?= base_url('auth/login'); ?>">
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email / No Hp</label>
                                            <input type="text" class="form-control" id="no_customer" name="no_customer"
                                                placeholder="Masukan no hp">
                                            <?= form_error('no_customer', '<small class="text-danger">', '</small>'); ?>
                                        </div>
                                        <div class="mb-3">
                                            <label for="password" class="form-label">Password</label>
                                            <input type="password" class="form-control" id="password" name="password"
                                                placeholder="Password">
                                            <?= form_error('password', '<small class="text-danger">', '</small>'); ?>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="rememberMe">
                                            <label class="form-check-label" for="rememberMe">Remember me</label>
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100">Login</button>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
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
    <section id="home" class="home-banner-01 banner-effect-section theme-bg">
        <div class="banner-effect">
            <div class="be dark-bg be-1"></div>
            <div class="be dark-bg be-2"></div>
            <div class="be dark-bg be-3"></div>
        </div>
        <!-- <div class="banner-effect-img"><img src="static/img/banner-round.svg" title="" alt=""></div> -->
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-9 text-center p-100px-t md-p-50px-t m-80px-t m-40px-b">
                    <div class="banner-text">
                        <label class="white-color" style="font-size: xx-large">Selamat Datang</label>

                        <h2 class="white-color font-alt">Aplikasi Pelayanan Tamu</h2>
                        <p class="white-color font-alt">
                            Gunakan Aplikasi Pelayanan Tamu untuk memastikan setiap tamu
                            merasa dihargai dan dilayani dengan cepat. semua dalam satu
                            genggaman. Optimalkan pengalaman tamu Anda sekarang!
                        </p>
                    </div>
                </div>
                <!-- col -->
                <div class="col-md-12 text-center p-40px-b">
                    <img src="<?= base_url('assets'); ?>/tamu/home-banner-6.svg" title="" alt="" />
                </div>
            </div>
            <!-- row -->
        </div>
        <!-- container -->
    </section>

    <!--
    ======================
    About us
    ======================
    -->
    <section id="feature" class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="about-box p-20px-r md-p-0px-r">
                        <label class="theme-color">nusaQu Indonesia</label>
                        <h3 class="font-alt dark-color">
                            Alive - innovation,
                            <span class="theme-color theme-after">developments</span> of
                            your <span class="theme-color theme-after">business</span> and
                            moving forward.
                        </h3>
                        <p class="m-30px-b large-text">
                            PT Nusa Sentosa Indonesia

                            Jalan Kandang Sapi, RT.02/RW.08, Sasak Panjang, Kec. Tajur Halang, Kabupaten Bogor, Jawa
                            Barat 16320
                        </p>
                        <hr />
                        <ul class="list-style-1 m-0px p-0px p-15px-t">
                            <li class="theme-after dark-color">
                                <i class="ti-check theme-color"></i>Satisfaction Guaranteed
                            </li>
                            <li class="theme-after dark-color">
                                <i class="ti-check theme-color"></i>No Compromise on Quality
                            </li>
                            <li class="theme-after dark-color">
                                <i class="ti-check theme-color"></i>Documentation
                            </li>
                        </ul>
                        <div class="btn-bar p-20px-t">
                            <a class="m-btn m-btn-theme"
                                href="https://pxdraft.com/themeforest/appalive/appalive/index.html#">Get Started</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 md-p-40px-t text-center">
                    <img src="<?= base_url('assets'); ?>/tamu/f3.svg" title="" alt="" />
                </div>
            </div>
        </div>
        <!-- container -->
    </section>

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
                        <label class="white-color-light theme-after">What we do</label>
                        <h2 class="white-color font-alt">Our Speciality</h2>
                        <p class="white-color-light">
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed
                            do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                        </p>
                    </div>
                </div>
                <!-- col -->
            </div>
            <!-- row -->

            <div class="row">
                <div class="col-md-6 m-15px-tb">
                    <div class="feature-box-06">
                        <div class="icon">
                            <i class="theme-color icon-tools-2"></i>
                        </div>
                        <div class="feature-content">
                            <h4 class="theme-color">Advanced Options</h4>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit,
                                sed do eiusmod tempor incididunt ut labore et dolore magna
                                aliqua. Ut enim ad minim veniam.
                            </p>
                            <a class="theme-color"
                                href="https://pxdraft.com/themeforest/appalive/appalive/index.html#">More Details</a>
                        </div>
                    </div>
                </div>
                <!-- col -->

                <div class="col-md-6 m-15px-tb">
                    <div class="feature-box-06">
                        <div class="icon">
                            <i class="icon-tools theme-color"></i>
                        </div>
                        <div class="feature-content">
                            <h4 class="theme-color">Perfect Design</h4>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit,
                                sed do eiusmod tempor incididunt ut labore et dolore magna
                                aliqua. Ut enim ad minim veniam.
                            </p>
                            <a class="theme-color"
                                href="https://pxdraft.com/themeforest/appalive/appalive/index.html#">More Details</a>
                        </div>
                    </div>
                </div>
                <!-- col -->

                <div class="col-md-6 m-15px-tb">
                    <div class="feature-box-06">
                        <div class="icon">
                            <i class="icon-layers theme-color"></i>
                        </div>
                        <div class="feature-content">
                            <h4 class="theme-color">Documentation</h4>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit,
                                sed do eiusmod tempor incididunt ut labore et dolore magna
                                aliqua. Ut enim ad minim veniam.
                            </p>
                            <a class="theme-color"
                                href="https://pxdraft.com/themeforest/appalive/appalive/index.html#">More Details</a>
                        </div>
                    </div>
                </div>
                <!-- col -->

                <div class="col-md-6 m-15px-tb">
                    <div class="feature-box-06">
                        <div class="icon">
                            <i class="icon-scissors theme-color"></i>
                        </div>
                        <div class="feature-content">
                            <h4 class="theme-color">Reasonable Pricing</h4>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit,
                                sed do eiusmod tempor incididunt ut labore et dolore magna
                                aliqua. Ut enim ad minim veniam.
                            </p>
                            <a class="theme-color"
                                href="https://pxdraft.com/themeforest/appalive/appalive/index.html#">More Details</a>
                        </div>
                    </div>
                </div>
                <!-- col -->
            </div>
            <!-- row -->
        </div>
    </section>

    <!-- 
    =====================
    Features
    ===================== 
    -->
    <section class="section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="p-50px-r lg-p-0px-r">
                        <div class="icon-box">
                            <i class="theme-bg white-color icon-tools-2"></i>
                        </div>
                        <h3 class="side-title dark-color m-0px m-20px-b">
                            Developments of your business and moving forward.
                        </h3>
                        <ul class="list-style-1 m-0px p-0px">
                            <li class="theme-after">
                                <i class="ti-check theme-color"></i><label class="dark-color">Satisfaction
                                    Guaranteed</label>
                                <p>
                                    Lorem ipsum dolor sit amet, consectetur adipisicing elit,
                                    sed do eiusmod tempor incididunt ut labore et dolore magna
                                    aliqua.
                                </p>
                            </li>
                            <li class="theme-after">
                                <i class="ti-check theme-color"></i><label class="dark-color">No Compromise on
                                    Quality</label>
                                <p>
                                    Lorem ipsum dolor sit amet, consectetur adipisicing elit,
                                    sed do eiusmod tempor incididunt ut labore et dolore magna
                                    aliqua.
                                </p>
                            </li>
                            <li class="theme-after">
                                <i class="ti-check theme-color"></i><label class="dark-color">Documentation</label>
                                <p>
                                    Lorem ipsum dolor sit amet, consectetur adipisicing elit,
                                    sed do eiusmod tempor incididunt ut labore et dolore magna
                                    aliqua.
                                </p>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- col -->

                <div class="col-lg-6 md-p-40px-t">
                    <img src="<?= base_url('assets'); ?>/tamu/home-banner-5.svg" title="" alt="" />
                </div>
                <!-- col -->
            </div>
            <!-- row -->
        </div>
        <!-- container -->
    </section>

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
</body>
<!-- ========== End of Body ========== -->

</html>