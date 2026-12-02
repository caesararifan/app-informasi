<style>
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

#navbar {
    z-index: 1000;
}
</style>


<!-- Bootstrap CSS -->

<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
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

            <!-- / -->

            <!-- Top Menu -->
            <div class="collapse navbar-collapse justify-content-end" id="navbar" style="z-index: 1000;">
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


    <!-- 
    =====================
    Features
    ===================== 
    -->
    <section class="section">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <!-- Bagian judul dan icon -->

                            <h3 class="side-title dark-color text-center m-0px mb-4">
                                Daftar Kontrak
                            </h3>

                            <!-- Tabel Daftar Kontrak -->
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="thead-dark">
                                        <tr class="text-center">
                                            <th>No</th> <!-- Kolom untuk nomor urut -->
                                            <th>Hari</th>
                                            <th>Tanggal</th>
                                            <th>Bulan</th>
                                            <th>Tahun</th>
                                            <th>Nama</th>
                                            <th>NIK</th>
                                            <th>Alamat</th>
                                            <th>Jumlah Hewan</th>

                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                    $i = 1; // Inisialisasi variabel penghitung
                                    if (count($contracts) > 0): ?>
                                        <?php foreach ($contracts as $contract): ?>
                                        <tr class="text-center">
                                            <td><?= $i++; ?></td> <!-- Menampilkan nomor urut dan increment -->
                                            <td><?= $contract['hari']; ?></td>
                                            <td><?= $contract['tanggal']; ?></td>
                                            <td><?= $contract['bulan']; ?></td>
                                            <td><?= $contract['tahun']; ?></td>
                                            <td><?= $contract['nama']; ?></td>
                                            <td><?= $contract['nik']; ?></td>
                                            <td><?= $contract['alamat']; ?></td>
                                            <td><?= $contract['jumlah_hewan']; ?></td>

                                            <td>
                                                <a href="#" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#editModal"
                                                    onclick="loadEditForm(<?= $contract['id_contract']; ?>)">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>

                                                <!-- Modal Bootstrap -->
                                                <div class="modal fade" id="editModal" tabindex="-1"
                                                    aria-labelledby="editModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="editModalLabel">Edit Data
                                                                    Kontrak</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <!-- Form Edit -->
                                                                <form id="editForm" method="POST">
                                                                    <!-- Baris Hari, Tanggal, Bulan, Tahun -->
                                                                    <div class="row mb-3">
                                                                        <div class="col-md-3">
                                                                            <label for="hari"
                                                                                class="form-label">Hari</label>
                                                                            <select class="form-select" id="hari"
                                                                                name="hari" required>
                                                                                <option value="Senin">Senin</option>
                                                                                <option value="Selasa">Selasa</option>
                                                                                <option value="Rabu">Rabu</option>
                                                                                <option value="Kamis">Kamis</option>
                                                                                <option value="Jumat">Jumat</option>
                                                                                <option value="Sabtu">Sabtu</option>
                                                                                <option value="Minggu">Minggu</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <label for="tanggal"
                                                                                class="form-label">Tanggal</label>
                                                                            <select class="form-select" id="tanggal"
                                                                                name="tanggal" required>
                                                                                <?php for ($i = 1; $i <= 31; $i++): ?>
                                                                                <option value="<?= $i; ?>"><?= $i; ?>
                                                                                </option>
                                                                                <?php endfor; ?>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <label for="bulan"
                                                                                class="form-label">Bulan</label>
                                                                            <select class="form-select" id="bulan"
                                                                                name="bulan" required>
                                                                                <?php 
                            $bulan = [
                                'Januari', 'Februari', 'Maret', 'April', 
                                'Mei', 'Juni', 'Juli', 'Agustus', 
                                'September', 'Oktober', 'November', 'Desember'
                            ];
                            foreach ($bulan as $key => $value): ?>
                                                                                <option value="<?= $value; ?>">
                                                                                    <?= $value; ?></option>
                                                                                <?php endforeach; ?>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <label for="tahun"
                                                                                class="form-label">Tahun</label>
                                                                            <select class="form-select" id="tahun"
                                                                                name="tahun" required>
                                                                                <?php 
                            $currentYear = date('Y');
                            for ($i = $currentYear; $i >= $currentYear - 50; $i--): ?>
                                                                                <option value="<?= $i; ?>"><?= $i; ?>
                                                                                </option>
                                                                                <?php endfor; ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Baris Nama dan NIK -->
                                                                    <div class="row mb-3">
                                                                        <div class="col-md-6">
                                                                            <label for="nama"
                                                                                class="form-label">Nama</label>
                                                                            <input type="text" class="form-control"
                                                                                id="nama" name="nama" required>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label for="nik"
                                                                                class="form-label">NIK</label>
                                                                            <input type="text" class="form-control"
                                                                                id="nik" name="nik" required>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Alamat -->
                                                                    <div class="mb-3">
                                                                        <label for="alamat"
                                                                            class="form-label">Alamat</label>
                                                                        <input type="text" class="form-control"
                                                                            id="alamat" name="alamat" required>
                                                                    </div>

                                                                    <!-- Jumlah Hewan dan Pilihan Hewan -->
                                                                    <div class="row mb-3">
                                                                        <div class="col-md-6">
                                                                            <label for="jumlah_hewan"
                                                                                class="form-label">Jumlah Hewan</label>
                                                                            <input type="number" class="form-control"
                                                                                id="jumlah_hewan" name="jumlah_hewan"
                                                                                required>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label for="pilihan_hewan"
                                                                                class="form-label">Pilihan Hewan</label>
                                                                            <input type="text" class="form-control"
                                                                                id="pilihan_hewan" name="pilihan_hewan"
                                                                                required>
                                                                        </div>
                                                                    </div>

                                                                    <button type="submit"
                                                                        class="btn btn-primary">Simpan</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <a href="javascript:void(0);" class="btn btn-danger btn-sm btn-delete"
                                                    data-url="<?= site_url('contract/delete/'.$contract['id_contract']); ?>">
                                                    <i class="fas fa-trash-alt"></i> Hapus
                                                </a>
                                                <?php if (!empty($contract['id_contract'])): ?>
                                                <a href="<?= base_url('contract/view/'.$contract['id_contract']); ?>"
                                                    class="btn btn-success btn-sm">
                                                    <i class="fas fa-eye"></i> Lihat
                                                </a>
                                                <?php else: ?>
                                                <p>Data tidak tersedia.</p>
                                                <?php endif; ?>

                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                        <?php else: ?>
                                        <tr>
                                            <td colspan="11" class="text-center">Belum ada kontrak</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
<!-- Modal untuk konfirmasi password -->
<div class="modal fade" id="passwordModal" tabindex="-1" role="dialog" aria-labelledby="passwordModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="passwordModalLabel">Konfirmasi Password</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="passwordForm">
                    <div class="form-group">
                        <label for="passwordInput">Masukkan Password:</label>
                        <input type="password" class="form-control" id="passwordInput" placeholder="Password">
                    </div>
                    <div id="error-message" class="text-danger" style="display: none;">Password salah, coba lagi.</div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="confirmPasswordBtn">Konfirmasi</button>
            </div>
        </div>
    </div>
</div>
<!--MODAL-->
<!-- Modal -->
<div class="modal fade" id="passwordModal" tabindex="-1" aria-labelledby="passwordModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="passwordModalLabel">Masukkan Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="passwordForm">
                    <div class="mb-3">
                        <label for="passwordInput" class="form-label">Password</label>
                        <input type="password" class="form-control" id="passwordInput" placeholder="Masukkan password">
                        <div id="passwordError" class="text-danger mt-2" style="display: none;">Password salah. Coba
                            lagi.</div>
                    </div>
                    <button type="button" class="btn btn-primary" onclick="checkPassword()">Submit</button>
                </form>
            </div>
            <div class="modal-body" id="contentBody" style="display: none;">
                <p>Selamat! Anda telah mengakses SOP kami. Ini adalah panduan lengkap untuk menjalankan prosedur standar
                    operasional.</p>
            </div>
        </div>
    </div>
</div>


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
<script type="text/javascript">
document.getElementById('confirmPasswordBtn').addEventListener('click', function() {
    var inputPassword = document.getElementById('passwordInput').value;
    var correctPassword = '12rahasia';

    if (inputPassword === correctPassword) {
        // Jika password benar, alihkan ke halaman lokal
        window.location.href =
            '<?= site_url("menu/lihat_kontrak"); ?>'; // Redirect ke halaman 'contract/view'
    } else {
        // Jika password salah, tampilkan pesan error
        document.getElementById('error-message').style.display = 'block';
    }
});
</script>
<script>
function loadEditForm(id) {
    fetch(`<?= base_url('contract/get_data/'); ?>${id}`)
        .then(response => response.json())
        .then(data => {
            // Isi form dengan data yang didapat
            document.getElementById('hari').value = data.hari;
            document.getElementById('tanggal').value = data.tanggal;
            document.getElementById('bulan').value = data.bulan;
            document.getElementById('tahun').value = data.tahun;
            document.getElementById('nama').value = data.nama;
            document.getElementById('nik').value = data.nik;
            document.getElementById('alamat').value = data.alamat;
            document.getElementById('jumlah_hewan').value = data.jumlah_hewan;
            document.getElementById('pilihan_hewan').value = data.pilihan_hewan;

            // Atur action form untuk update data
            document.getElementById('editForm').action = `<?= base_url('contract/update/'); ?>${id}`;
        })
        .catch(error => console.error('Error:', error));
}
</script>
</script>
<!--bootstrap-->
<!-- End -->

<!-- Custom -->
<script src="<?= base_url('assets'); ?>/tamu/custom.js"></script>
<!-- End -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
$(document).ready(function() {
    $('#createContractForm').on('submit', function(event) {
        event.preventDefault();

        $.ajax({
            url: "<?= site_url('contract/create'); ?>",
            method: "POST",
            data: $(this).serialize(),
            success: function(data) {
                // If successfully added, refresh the contract list and close the modal
                $('#addModal').modal('hide');
                $('#createContractForm')[0].reset();
                $('#contractTableBody').html(data); // Update the table body
            },
            error: function(xhr, status, error) {
                alert('Error: ' + error);
            }
        });
    });
});
</script>

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<!-- Toastr Notification -->
<?php if ($this->session->flashdata('success')): ?>
<script type="text/javascript">
$(document).ready(function() {
    toastr.success("<?= $this->session->flashdata('success'); ?>");
});
</script>

<?php endif; ?>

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
            "<?= base_url('menu/akun'); ?>"; // Change this URL to your desired CodeIgniter route
    } else {

        document.getElementById("passwordError").style.display = "block";
    }
}
</script>



<!-- SweetAlert Script -->
<script>
// Menangkap klik pada tombol hapus
document.querySelectorAll('.btn-delete').forEach(function(button) {
    button.addEventListener('click', function() {
        var deleteUrl = this.getAttribute('data-url');

        // SweetAlert konfirmasi
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Anda tidak akan dapat mengembalikan ini!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect ke URL penghapusan
                window.location.href = deleteUrl;
            }
        });
    });
});
</script>




<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
