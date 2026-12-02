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

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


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
            <a class="navbar-brand" href="#">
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
                        <a class="nav-link" href="<?php echo base_url('menu/app') ?>" style="color:black">Kembali</a>


                    </li>
                    <li>
                        <a class="nav-link active" href="#" style="color:black">SOP</a>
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
            <div class="row justify-content-center m-45px-b sm-m-25px-b mt-5">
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
            <?php
function limit_words($text, $limit) {
    $words = explode(' ', $text);
    if (count($words) > $limit) {
        return implode(' ', array_slice($words, 0, $limit)) . '...';
    }
    return $text;
}
?>



            <?php
// Function to ensure the link has http:// or https:// prefix
function format_link($link) {
    if (!preg_match("~^(?:f|ht)tps?://~i", $link)) {
        return "http://" . $link;
    }
    return $link;
}
?>
            <div class="container my-5">
                <div class="mb-4">
                    <input type="text" id="search" class="form-control" placeholder="Cari SOP">
                </div>

                <div class="row g-4" id="video-cards">
                    <?php foreach ($cards as $card): ?>
                    <div class="col-md-4 d-flex">
                        <div class="video-card w-100">
                            <a href="<?= isset($card->link) ? format_link($card->link) : '#' ?>" target="_blank"
                                style="text-decoration: none;">
                                <div class="video-thumbnail"
                                    style="background-color: #d3d3d3; width: 100%; height: 175px; display: flex; align-items: center; justify-content: center;">
                                    <span style="font-size: 18px; font-weight: bold; color: #333; text-align: center;">
                                        <?= isset($card->title) ? $card->title : 'No Title Available' ?>
                                    </span>
                                </div>
                            </a>



                            <div class="video-content">
                                <div class="video-title"><?= isset($card->title) ? $card->title : 'Untitled' ?></div>
                                <div class="video-description">
                                    <?= isset($card->description) ? limit_words($card->description, 100) : 'No description available.' ?>
                                </div>

                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination Links -->
                <div class="mt-4">
                    <?= $pagination ?>
                </div>
            </div>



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



<footer class="footer bg-dark text-white">
    <div class="footer-top py-4">
        <div class="container">
            <div class="row g-4">
                <!-- Kiri -->
                <div class="col-12 col-md-4">
                    <h5>nusaQu Indonesia</h5>
                    <p>
                        PT Nusa Sentosa Indonesia <br>
                        Jalan Kandang Sapi, RT.02/RW.08, Sasak Panjang, Kec. Tajur Halang, <br>
                        Kabupaten Bogor, Jawa Barat 16320
                    </p>
                    <ul class="social-icons d-flex list-unstyled gap-3">
                        <li><a class="text-white" href="#"><i class="fab fa-facebook-square"></i></a></li>
                        <li><a class="text-white" href="#"><i class="fab fa-twitter"></i></a></li>
                        <li><a class="text-white" href="#"><i class="fab fa-linkedin"></i></a></li>
                        <li><a class="text-white" href="#"><i class="fab fa-instagram"></i></a></li>
                    </ul>
                </div>

                <!-- Tengah -->
                <div class="col-12 col-md-4">
                    <h6>Product</h6>
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link text-white" href="#">Nusa Farm</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="#">Nusa Feed</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="#">Nusa Meat</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="#">Nusa Waste</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="#">Nusa Shop</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="#">Nusa Academy</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="#">Nusa Rich</a></li>
                    </ul>
                </div>

                <!-- Kanan -->
                <div class="col-12 col-md-4">
                    <h6>Layanan</h6>
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link text-white" href="#">Kemitraan Ternak</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="#">Tabungan Qurban</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="#">Kemitraan Bisnis</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="#">Kemitraan Pakan</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="#">Kalkulator Investasi</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="#">Reseller</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="#">Qurban Praktis</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom py-3">
        <div class="container">
            <div class="text-center">
                <p class="mb-0">All © Copyright by . All Rights Reserved.</p>
            </div>
        </div>
    </div>
</footer>

<!--MODAL-->
<!-- Modal -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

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
$(document).ready(function() {
    $('#search').on('keyup', function() {
        var search = $(this).val();
        $.ajax({
            url: "<?= base_url('menu/search_cards') ?>", // URL to the search_cards method
            method: "POST",
            data: {
                search: search
            },
            dataType: "json",
            success: function(response) {
                // Clear the existing video cards
                $('#video-cards').empty();

                // Check if there are any results
                if (response.length > 0) {
                    // Loop through the response and append each video card
                    $.each(response, function(index, card) {
                        var cardHtml = `
                            <div class="col-md-4 d-flex">
                                <div class="video-card w-100">
                                    <a href="${card.link ? formatLink(card.link) : '#'}" target="_blank" style="text-decoration: none;">
                                        <div class="video-thumbnail" style="background-color: #d3d3d3; width: 100%; height: 175px; display: flex; align-items: center; justify-content: center;">
                                            <span style="font-size: 18px; font-weight: bold; color: #333; text-align: center;">
                                                ${card.title ? card.title : 'No Title Available'}
                                            </span>
                                        </div>
                                    </a>
                                    <div class="video-content">
                                        <div class="video-title">${card.title ? card.title : 'Untitled'}</div>
                                        <div class="video-description">
                                            ${card.description ? card.description.substring(0, 100) + '...' : 'No description available.'}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        $('#video-cards').append(cardHtml);
                    });
                } else {
                    $('#video-cards').html('<p class="text-center">No results found.</p>');
                }
            }
        });
    });

    // Function to format the link (JavaScript version)
    function formatLink(link) {
        if (!/^https?:\/\//i.test(link)) {
            return "http://" + link;
        }
        return link;
    }
});
</script>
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