<section style="display:flex; flex-direction:column; align-items:center; justify-content:center; padding:3rem 1.5rem; text-align:center; min-height:60vh;">

  <!-- Lottie Animation -->
  <div style="width:240px; height:240px; margin-bottom:1.5rem;">
    <lottie-player
      src="<?= base_url('assets/img/error/animation_error.json') ?>"
      background="transparent"
      speed="1"
      loop
      autoplay>
    </lottie-player>
  </div>

  <!-- Badge -->
  <span style="display:inline-flex; align-items:center; gap:6px; background:#fde8e8; color:#c0392b; font-size:12px; font-weight:500; padding:4px 14px; border-radius:999px; margin-bottom:1rem;">
    <i class="fas fa-times-circle"></i> Produk tidak tersedia
  </span>

  <h2 style="font-size:24px; font-weight:600; margin:0 0 0.5rem;">Aduh, produknya sudah habis!</h2>
  
  <p style="color:#6c757d; font-size:15px; max-width:380px; margin:0 auto 2rem; line-height:1.7;">
    Maaf ya, hewan qurban yang kamu cari sudah terjual.
    Masih banyak pilihan lain yang bisa kamu lihat!
  </p>

  <div style="display:flex; gap:10px; flex-wrap:wrap; justify-content:center;">
    <a href="<?= site_url('katalog') ?>" class="btn btn-success px-4">
      <i class="fas fa-th-large me-2"></i> Lihat Katalog Lainnya
    </a>
    <a href="javascript:history.back()" class="btn btn-outline-secondary px-4">
      <i class="fas fa-arrow-left me-2"></i> Kembali
    </a>
  </div>

</section>

<!-- Lottie Player CDN — taruh di katalog_footer atau sebelum </body> -->
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>