<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$daftar = site_url('formtabqur/formposdigi');

$manfaat = [
    'Harga lebih hemat' =>
        'Memilih hewan sejak awal membantu Anda mendapatkan harga yang lebih hemat dibanding membeli menjelang Idul Adha.',

    'Pembayaran fleksibel' =>
        'Setelah membayar DP, lanjutkan menabung sesuai kemampuan dan kesepakatan dalam kontrak.',

    'Sapi pilihan sendiri' =>
        'Pilih sapi di kandang atau dari katalog. Kode hewan pilihan Anda tercatat dalam kontrak digital bermeterai elektronik.',

    'Perawatan dan garansi' =>
        'Dokter hewan memeriksa ternak secara rutin. Jika hewan sakit atau mati, NusaQu menyediakan pengganti sejenis sesuai kontrak.',

    'Garansi bobot timbang' =>
        'Bobot akhir diperiksa dengan penimbangan langsung. Jika hasilnya tidak sesuai kontrak, NusaQu menyediakan pengganti dengan bobot yang disepakati.',

    'Laporan rutin' =>
        'Pantau pertumbuhan hewan dan riwayat pembayaran melalui Member Area. Anda juga dapat melihat hewan langsung di kandang.',
];

$alurAgen = [
    'Kunjungi agen' =>
        'Datang ke merchant Pos Pay Agen terdekat.',

    'Sampaikan keperluan' =>
        'Beri tahu petugas bahwa Anda ingin mengikuti Tabungan Qurban NusaQu.',

    'Isi formulir bersama petugas' =>
        'Petugas mengisi formulir sesuai permintaan Anda. Pastikan nomor kontak yang dicatat sudah benar.',

    'Tunggu kabar NusaQu' =>
        'Tim NusaQu akan menghubungi Anda untuk menindaklanjuti permintaan tersebut.',
];
?>

<style>
.tq {
    --ink: #30271f;
    --muted: #60574d;
    --line: #e5dccc;
    --gold: #ffc554;

    width: min(100%, 1024px);
    margin: auto;
    padding: 0 clamp(14px, 3vw, 32px) 32px;
    color: var(--ink);
    font: 16px/1.55 system-ui, sans-serif;
}

.tq, .tq * {
    box-sizing: border-box;
}

.tq h1, .tq h2, .tq h3, .tq p, .tq ol {
    margin: 0;
}

.tq h1, .tq h2, .tq h3 {
    color: inherit;
    line-height: 1.16;
}

.tq h1 {
    font-size: clamp(40px, 6vw, 72px);
    letter-spacing: -.05em;
}

.tq h2 {
    font-size: clamp(24px, 3vw, 33px);
    letter-spacing: -.035em;
}

.tq h3 {
    font-size: 18px;
}

.tq a {
    color: #87400d;
    text-underline-offset: 3px;
}

.tq :focus-visible {
    outline: 3px solid #2681c4;
    outline-offset: 4px;
}

.tq-brand, .tq-actions, .tq-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 16px;
}

.tq-brand {
    padding: 20px 4px;
}

.tq-brand img {
    width: 100px;
    height: 36px;
    object-fit: contain;
}

.tq-brand span {
    width: 1px;
    height: 25px;
    background: var(--line);
}

.tq-hero {
    display: grid;
    grid-template-columns: 1.15fr 1fr;
    overflow: hidden;
    border-radius: 18px;
    background: #50291d;
    color: #fffaf0;
}

.tq-copy {
    padding: clamp(24px, 4.5vw, 48px);
}

.tq-hero h1 span {
    display: block;
    color: var(--gold);
}

.tq-hero p {
    max-width: 42ch;
    margin: 16px 0 22px;
}

.tq-photo {
    min-height: 160px;
    background: #76533a url("https://nusaqu.id/tema/img/nusaQu%206.png")
                center / cover no-repeat;
}

.tq a.tq-button {
    display: inline-block;
    padding: 11px 18px;
    border-radius: 8px;
    background: var(--gold);
    color: #402913;
    text-decoration: none;
    font-weight: 700;
}

.tq a.tq-button:hover {
    background: #ffd588;
}

.tq a.tq-agent-link {
    padding: 8px 0;
    color: #fffaf0;
    text-decoration: underline;
}

.tq section {
    margin-top: 34px;
    scroll-margin-top: 20px;
}

.tq .tq-dp {
    display: grid;
    grid-template-columns: .85fr 1fr 1fr;
    align-items: center;
    gap: 20px;
    margin-top: 16px;
    padding: 22px;
    border-radius: 14px;
    background: #fff4dc;
}

.tq-dp h2 {
    font-size: 23px;
}

.tq-dp strong {
    display: block;
}

.tq-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px 22px;
    margin-top: 18px;
}

.tq-grid article {
    padding-top: 13px;
    border-top: 2px solid #e8a442;
}

.tq-grid p, .tq-steps p {
    margin-top: 5px;
    color: var(--muted);
}

.tq-agent {
    padding: clamp(20px, 3.5vw, 34px);
    border-radius: 16px;
    background: #f4f1e7;
}

.tq .tq-steps {
    margin-top: 16px;
    padding-left: 1.5rem;
}

.tq-steps li {
    padding: 0 0 12px 5px;
}

.tq-steps li:last-child {
    padding-bottom: 0;
}

.tq-steps li::marker {
    color: #8d430d;
    font-weight: 750;
}

.tq-agent .tq-steps {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px 38px;
}

.tq-columns {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 36px;
}

.tq details {
    border-bottom: 1px solid var(--line);
}

.tq summary {
    display: list-item;
    padding: 14px 0;
    font-weight: 650;
    cursor: pointer;
}

.tq details p {
    padding-bottom: 15px;
    color: var(--muted);
}

.tq-about {
    padding: clamp(18px, 3vw, 30px);
    border-left: 4px solid var(--gold);
    background: #fffaef;
}

.tq-about > p, .tq .tq-visit-intro {
    max-width: 78ch;
    margin: 10px 0;
}

.tq-about > a {
    display: inline-block;
    margin-top: 12px;
}

.tq-barns {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(205px, 100%), 1fr));
    gap: 16px;
    margin-top: 18px;
}

.tq-barn {
    display: flex;
    flex-direction: column;
    overflow: hidden;
    border: 1px solid var(--line);
    border-radius: 12px;
    background: #fff;
}

.tq-barn img {
    display: block;
    width: 100%;
    height: auto;
    aspect-ratio: 16 / 9;
    object-fit: cover;
}

.tq-barn div {
    display: flex;
    flex: 1;
    flex-direction: column;
    align-items: flex-start;
    padding: 14px;
}

.tq-barn p {
    margin: 6px 0;
}

.tq-barn small, .tq .tq-coverage {
    color: var(--muted);
}

.tq-barn a {
    margin-top: auto;
    padding-top: 12px;
    font-weight: 650;
}

.tq .tq-coverage {
    margin: 14px 0;
}

.tq-contact {
    display: grid;
    gap: 16px;
    padding: 20px;
    border-radius: 12px;
    background: #f4f1e7;
}

.tq-contact p {
    margin: 6px 0 0;
    overflow-wrap: anywhere;
}

.tq-footer {
    justify-content: space-between;
    margin-top: 32px;
    padding-top: 20px;
    border-top: 1px solid var(--line);
}

.tq-footer small {
    display: block;
    color: var(--muted);
}

@media (max-width: 680px) {
    .tq-hero,
    .tq .tq-dp,
    .tq-grid,
    .tq-agent .tq-steps,
    .tq-columns {
        grid-template-columns: 1fr;
    }

    .tq-hero h1 span {
        display: inline;
    }

    .tq-photo {
        min-height: 0;
        aspect-ratio: 2.5;
    }

    .tq-columns, .tq-agent .tq-steps {
        gap: 0;
    }

    .tq-footer .tq-button {
        width: 100%;
        text-align: center;
    }
}
</style>

<div class="tq" lang="id">

    <div class="tq-brand">
        <img src="<?= base_url('assets/img/nusaqu.png'); ?>" alt="NusaQu Indonesia">
        <span aria-hidden="true"></span>
        <img src="<?= base_url('assets/img/newlogoposdigi.png'); ?>" alt="Posdigi">
    </div>

    <header class="tq-hero">
        <div class="tq-copy">
            <h1>Tabungan <span>Qurban</span></h1>
            <p>
                Pilih hewan qurban lebih awal, lalu menabung sesuai kemampuan.
                Selama hewan dirawat di kandang NusaQu, Anda bisa memantau
                pertumbuhannya dari HP.
            </p>
            <div class="tq-actions">
                <a class="tq-button" href="<?= $daftar; ?>">Daftar online</a>
                <a class="tq-agent-link" href="#tq-agen">Cara daftar lewat agen</a>
                <a class="tq-agent-link" href="#tq-kandang">Lihat lokasi kandang</a>
            </div>
        </div>
        <div class="tq-photo" aria-hidden="true"></div>
    </header>

    <section class="tq-dp" aria-label="Ketentuan uang muka">
        <h2>Berapa DP awalnya?</h2>
        <p>
            <strong>Perorangan</strong>
            Minimal Rp1 juta atau 30% dari harga tabungan qurban untuk langsung
            memilih hewan.
        </p>
        <p>
            <strong>DKM atau yayasan</strong>
            Tidak ada minimal DP.
        </p>
    </section>

    <section aria-labelledby="tq-manfaat">
        <h2 id="tq-manfaat">Manfaat Tabungan Qurban</h2>
        <div class="tq-grid">
            <?php foreach ($manfaat as $judul => $isi): ?>
                <article>
                    <h3><?= html_escape($judul); ?></h3>
                    <p><?= html_escape($isi); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="tq-agent" id="tq-agen" aria-labelledby="tq-agen-judul">
        <h2 id="tq-agen-judul">Daftar melalui Pos Pay Agen</h2>
        <ol class="tq-steps">
            <?php foreach ($alurAgen as $judul => $isi): ?>
                <li>
                    <h3><?= html_escape($judul); ?></h3>
                    <p><?= html_escape($isi); ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>

    <div class="tq-columns">
        <section aria-labelledby="tq-alur">
            <h2 id="tq-alur">Dari pilih hewan hingga Idul Adha</h2>
            <ol class="tq-steps">
                <li>
                    <strong>Pilih hewan.</strong>
                    Lihat <a href="https://solusiqurban.com/">katalog qurban</a>
                    atau datang langsung ke kandang.
                </li>
                <li>
                    <strong>Sepakati kontrak dan DP.</strong>
                    Tandatangani perjanjian dan lakukan pembayaran awal sesuai
                    skema peserta.
                </li>
                <li>
                    <strong>Lanjutkan menabung.</strong>
                    Buka <a href="https://app.nusaqu.id/">Member Area</a> untuk
                    melihat kartu tabungan digital, setoran, dan laporan
                    perkembangan hewan.
                </li>
                <li>
                    <strong>Terima hewan.</strong>
                    NusaQu mengirim hewan ke alamat tujuan saat Idul Adha.
                    Gratis ongkir untuk wilayah Jabodetabek.
                </li>
                <li>
                    <strong>Lihat laporan.</strong>
                    Akses laporan pelaksanaan qurban melalui aplikasi.
                </li>
            </ol>
        </section>

        <section aria-labelledby="tq-faq">
            <h2 id="tq-faq">Pertanyaan peserta</h2>

            <details>
                <summary>Bagaimana memastikan hewan saya tidak tertukar?</summary>
                <p>
                    Cocokkan kode pada penanda telinga atau leher hewan dengan
                    kode di dokumen transaksi Anda.
                </p>
            </details>

            <details>
                <summary>Di mana saya bisa melihat hasil pemantauan?</summary>
                <p>
                    Masuk ke <a href="https://app.nusaqu.id/">Member Area NusaQu</a>
                    untuk melihat laporan ternak dan pembayaran Anda.
                </p>
            </details>

            <details>
                <summary>Bagaimana jika bobot akhirnya kurang?</summary>
                <p>
                    NusaQu menyediakan pengganti dengan bobot sesuai kesepakatan
                    dalam kontrak.
                </p>
            </details>

            <details>
                <summary>Bagaimana jika hewan sakit atau mati?</summary>
                <p>
                    Garansi mencakup penggantian dengan hewan sejenis sesuai kontrak.
                </p>
            </details>

            <details>
                <summary>Siapa yang bisa mengajukan kolaborasi?</summary>
                <p>
                    NusaQu membuka peluang kerja sama untuk perusahaan, institusi,
                    komunitas, dan mitra lainnya.
                </p>
            </details>

            <details>
                <summary>Apakah ada hadiah umrah?</summary>
                <p>
                    Peserta berkesempatan mendapatkan hadiah umrah melalui undian
                    setelah Idul Adha.
                </p>
            </details>
        </section>
    </div>

    <section class="tq-about" aria-labelledby="tq-about-title">
        <h2 id="tq-about-title">Mengenal NusaQu Indonesia</h2>
        <p>
            PT Nusa Sentosa Indonesia (NusaQu) menghubungkan peternak, pengelolaan
            kandang, dan pembeli melalui teknologi. Dalam program Tabungan Qurban,
            peserta dapat melihat foto hewan, catatan bobot, riwayat kesehatan,
            dan pembayaran melalui akun masing-masing.
        </p>

        <details>
            <summary>Siapa yang mendukung perawatan ternak?</summary>
            <p>
                <strong>Nusa Farm</strong> mengelola peternakan.
                <strong>Nusa Feed</strong> memproduksi pakan, sedangkan
                <strong>Nusa Hub</strong> mendampingi peternak dalam pengelolaan
                dan kesehatan ternak. <strong>Nusa Waste</strong> mengolah limbah
                kandang menjadi pupuk organik dan media tanam.
            </p>
        </details>

        <a href="https://nusaqu.id/">Lihat profil NusaQu</a>
    </section>

    <section id="tq-kandang" aria-labelledby="tq-barn-title">
        <h2 id="tq-barn-title">Lokasi kandang NusaQu</h2>
        <p class="tq-visit-intro">
            Pilih kandang yang ingin Anda kunjungi. Sebelum berangkat, hubungi CS
            untuk memastikan jadwal kunjungan dan ketersediaan hewan pilihan Anda.
        </p>

        <div class="tq-barns">
            <article class="tq-barn">
               
                <div>
                    <h3>Tajur Halang · Kandang Utama</h3>
                    <p>Tajur Halang, Kabupaten Bogor</p>
                    <small>Sapi Bali, sapi jenis, dan kambing</small>
                    <a href="https://maps.app.goo.gl/Nac8EL2BjCGP1yS1A"
                       aria-label="Buka Google Maps untuk Kandang Utama Tajur Halang">
                        Buka Google Maps
                    </a>
                </div>
            </article>

            <article class="tq-barn">
               
                <div>
                    <h3>Sasak Panjang</h3>
                    <p>Sasak Panjang, Kabupaten Bogor</p>
                    <small>Sapi jenis dan domba</small>
                    <a href="https://maps.app.goo.gl/8vyz72gmmyPgp5J59"
                       aria-label="Buka Google Maps untuk Kandang Sasak Panjang">
                        Buka Google Maps
                    </a>
                </div>
            </article>

            <article class="tq-barn">
                
                <div>
                    <h3>Ciseeng</h3>
                    <p>Desa Babakan, Kecamatan Ciseeng, Kabupaten Bogor</p>
                    <small>Sapi Bali</small>
                    <a href="https://maps.app.goo.gl/s7tfUC6e4DcXoMfSA"
                       aria-label="Buka Google Maps untuk Kandang Ciseeng">
                        Buka Google Maps
                    </a>
                </div>
            </article>

            <article class="tq-barn">
                
                <div>
                    <h3>Jampang</h3>
                    <p>Jampang, Kabupaten Bogor</p>
                    <small>Domba dan kambing</small>
                    <a href="https://wa.me/6285810295575?text=Halo%20NusaQu%2C%20saya%20ingin%20mengunjungi%20Kandang%20Jampang.%20Mohon%20titik%20lokasi%20dan%20jadwal%20kunjungannya."
                       aria-label="Minta titik lokasi Kandang Jampang ke CS">
                        Minta titik lokasi ke CS
                    </a>
                </div>
            </article>

            <article class="tq-barn">
                
                <div>
                    <h3>Depok</h3>
                    <p>Depok, Jawa Barat</p>
                    <a href="https://wa.me/6285810295575?text=Halo%20NusaQu%2C%20saya%20ingin%20mengunjungi%20Kandang%20Depok.%20Mohon%20titik%20lokasi%20dan%20jadwal%20kunjungannya."
                       aria-label="Minta titik lokasi Kandang Depok ke CS">
                        Minta titik lokasi ke CS
                    </a>
                </div>
            </article>

            <article class="tq-barn">
                
                <div>
                    <h3>Bekasi</h3>
                    <p>Jl. Lumbu Timur, Taman Sari, Kecamatan Setu, Kabupaten Bekasi</p>
                    <small>Sapi jenis dan sapi Bali</small>
                    <a href="https://maps.app.goo.gl/F5cUP2tvTbQemyvbA"
                       aria-label="Buka Google Maps untuk Kandang Bekasi">
                        Buka Google Maps
                    </a>
                </div>
            </article>

            <article class="tq-barn">
                
                <div>
                    <h3>Lembang</h3>
                    <p>Lembang, Bandung, Jawa Barat</p>
                    <small>Sapi jenis dan sapi Bali</small>
                    <a href="https://maps.app.goo.gl/LrKuzffyfP2zghyc9"
                       aria-label="Buka Google Maps untuk Kandang Lembang">
                        Buka Google Maps
                    </a>
                </div>
            </article>

            <article class="tq-barn">
                
                <div>
                    <h3>Klaten</h3>
                    <p>Jl. Desa, Dusun 2, Krajan, Kecamatan Jatinom, Kabupaten Klaten</p>
                    <small>Sapi jenis dan sapi Bali</small>
                    <a href="https://maps.app.goo.gl/kvHPTRhqbWd13bzY6"
                       aria-label="Buka Google Maps untuk Kandang Klaten">
                        Buka Google Maps
                    </a>
                </div>
            </article>
        </div>

        <p class="tq-coverage">
            Peta persebaran NusaQu juga mencantumkan Jember dan Bali.
            Hubungi CS untuk informasi layanan di kedua wilayah tersebut.
        </p>

        <aside class="tq-contact" aria-labelledby="tq-contact-title">
            <div>
                <h3 id="tq-contact-title">Kontak kantor NusaQu</h3>
                <p>
                    Jl. Kandang Sapi, RT 02/RW 08, Sasak Panjang, Kecamatan
                    Tajur Halang, Kabupaten Bogor, Jawa Barat 16320.
                </p>
                <p>
                    <a href="tel:+6285810295575">0858-1029-5575</a> ·
                    <a href="mailto:nusaquindonesia@gmail.com">nusaquindonesia@gmail.com</a>
                </p>
            </div>

            <div class="tq-actions">
                <a class="tq-button"
                   href="https://wa.me/6285810295575?text=Halo%20NusaQu%2C%20saya%20ingin%20menjadwalkan%20kunjungan%20kandang.">
                    Tanyakan jadwal kunjungan
                </a>
                <a href="https://nusaqu.id/maps">Direktori kandang resmi</a>
            </div>
        </aside>
    </section>

    <footer class="tq-footer">
        <div>
            <strong>NusaQu Indonesia</strong>
            <small>
                PT Nusa Sentosa Indonesia ·
                <a href="https://nusaqu.id/tabungan">Informasi resmi program</a>
            </small>
        </div>
        <a class="tq-button" href="<?= $daftar; ?>">Daftar Tabungan Qurban</a>
    </footer>

</div>