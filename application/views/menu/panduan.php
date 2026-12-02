<style>
body {
    overflow-y: hidden;
    /* Menyembunyikan scroll vertikal */
}

.video-card {
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    display: flex;
    flex-direction: column;
    height: 100%;
}

.video-thumbnail {
    position: relative;
}

.play-button {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: white;
    border-radius: 50%;
    padding: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    cursor: pointer;
}

.video-duration {
    position: absolute;
    bottom: 10px;
    right: 10px;
    background-color: #2a2a2a;
    color: white;
    border-radius: 5px;
    padding: 2px 8px;
    font-size: 12px;
}

.video-content {
    padding: 15px;
    flex-grow: 1;
    background-color: white;
}

.video-title {
    font-weight: bold;
    font-size: 16px;
    margin-bottom: 10px;
}

.video-description {
    color: #555;
    font-size: 14px;
    margin-bottom: 15px;
}

.share-section {
    display: flex;
    align-items: center;
    font-size: 14px;
}

.share-section span {
    margin-right: 10px;
}

.social-icons a {
    color: #555;
    font-size: 16px;
    margin-right: 10px;
    text-decoration: none;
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
            <!-- / -->

            <!-- Mobile Toggle -->
            <!-- Mobile Toggle -->

            <!-- / -->

            <!-- Top Menu -->

            <!-- / -->

            <!-- Top Menu -->
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar"
                aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbar">
                <ul class="navbar-nav m-auto align-items-lg-center justify-content-lg-center">
                    <li class="nav-link">
                        <a class="nav-link" href="<?php echo base_url('menu/app') ?>">Kembali</a>


                    </li>
                    <li>
                        <a class="nav-link active" href="#">Panduan</a>
                    </li>




                </ul>

                <ul class="navbar-nav align-items-lg-center d-none d-lg-block">
                    <li class="nav-btn-link">
                        <a class="m-btn m-btn-t-white" href="#" id="loginBtn">Logout</a>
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
            <div class="row justify-content-center mt-5 mb-4">
                <div class="col-md-10 col-lg-8 text-center">
                    <div class="heading">
                        <h2 class="white-color font-alt">Panduan</h2>
                        <p class="white-color font-alt">
                            Aplikasi Pelayanan Tamu memudahkan penerima tamu dalam menyambut dan melayani tamu yang
                            datang ke
                            lokasi dengan berbagai fitur yang tersedia dalam satu genggaman.
                        </p>
                    </div>
                </div>
            </div>

            <?php
    // Function to limit words in the description
    function limit_words($text, $limit) {
        $words = explode(' ', $text);
        if (count($words) > $limit) {
            return implode(' ', array_slice($words, 0, $limit)) . '...';
        }
        return $text;
    }

    // Function to ensure the link has http:// or https:// prefix
    function format_link($link) {
        if (!preg_match("~^(?:f|ht)tps?://~i", $link)) {
            return "http://" . $link;
        }
        return $link;
    }
    ?>

            <div class="container my-5">
                <!-- Search Form -->
                

                <!-- Video Cards Container -->
                <div class="row g-4" id="video-cards">
                    <?php foreach ($cards as $card): ?>
                    <div class="col-md-4 col-sm-6 d-flex">
                        <div class="video-card w-100"
                            style="border: 1px solid #ddd; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);">
                            <a href="<?= isset($card->link) ? format_link($card->link) : '#' ?>" target="_blank"
                                style="text-decoration: none;">
                                <div class="video-thumbnail"
                                    style="background-color: #d3d3d3; height: 175px; display: flex; align-items: center; justify-content: center;">
                                    <span style="font-size: 16px; font-weight: bold; color: #333; text-align: center;">
                                        <?= isset($card->title) ? $card->title : 'No Title Available' ?>
                                    </span>
                                </div>
                            </a>
                            <div class="video-content" style="padding: 15px;">
                                <div class="video-title" style="font-size: 14px; font-weight: bold; color: #555;">
                                    <?= isset($card->title) ? $card->title : 'Untitled' ?>
                                </div>
                                <div class="video-description" style="font-size: 12px; color: #777; margin-top: 8px;">
                                    <?= isset($card->description) ? limit_words($card->description, 20) : 'No description available.' ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination Links -->
                <div class="mt-4 text-center">
                    <?= $pagination ?>
                </div>
            </div>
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

<script>
// Add event listener to the search input
document.getElementById('search2').addEventListener('input', function() {
    // Get the search query
    const query = this.value.toLowerCase().trim();

    // Get all the video card elements
    const videoCards = document.querySelectorAll(
    '#video-cards .col-md-4'); // Adjusted to target the parent element

    // Loop through each video card and filter based on the query
    videoCards.forEach(function(card) {
        const title = card.querySelector('.video-title').innerText.toLowerCase();
        const description = card.querySelector('.video-description').innerText.toLowerCase();

        // Check if the title or description contains the search query
        if (title.includes(query) || description.includes(query)) {
            card.style.display = 'block'; // Show the card
        } else {
            card.style.display = 'none'; // Hide the card
        }
    });
});
</script>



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
<!-- ==
=======
= End of Body ========== -->

</html>