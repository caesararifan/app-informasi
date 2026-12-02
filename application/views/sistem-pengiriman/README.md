# 🚚 nusaQu - Sistem Pengiriman & Surat Jalan Logistik

Aplikasi berbasis web untuk memanajemen rute, pembentukan surat jalan, penugasan armada (driver), hingga pelacakan (*tracking*) pengiriman hewan qurban secara *real-time*. Dilengkapi dengan notifikasi WhatsApp otomatis ke pelanggan pada setiap perubahan status perjalanan.

## 🛠️ Teknologi & Stack
* **Framework Backend:** CodeIgniter 3 (PHP)
* **Database:** MySQL
* **Frontend / UI:** Bootstrap 5, FontAwesome 6
* **Library Utama:**
    * **DataTables:** Digunakan untuk *rendering* tabel (Hybrid: Server-side & Client-side dengan *custom regex filtering*).
    * **Select2:** Untuk *dropdown* pencarian AJAX & *Multiple select*.
    * **Html5-Qrcode:** Modul *scanner* kamera untuk QR Code Surat Jalan & Driver.
    * **SweetAlert2 & Toastr:** Manajemen *alert* dan notifikasi UI.
    * **Lottie:** Animasi *loading overlay*.
* **Integrasi Pihak Ketiga:** Watzap API (WhatsApp Gateway & Webhook).

---

## 🔄 Alur Kerja Sistem (Delivery Workflow)

Sistem ini dirancang dengan alur logistik *waterfall* (berurutan) yang harus diikuti oleh Admin Pengiriman:

1.  **Data Alamat (Customer)**
    * Admin menginput data profil pemesan dan kontak penerima lapangan (utama & cadangan).
    * *Fitur Fast-Track:* Bisa langsung menautkan Kode Hewan ke alamat yang baru dibuat.
2.  **Alamat Kirim (Pasangan)**
    * Menggabungkan (Memasangkan) antara **Customer + Alamat Tujuan + Hewan (Product)**.
    * Terdapat filter *Chaining/Waterfall* (Provinsi -> Kab -> Kec -> Kelurahan) yang **dinamis**. Hanya wilayah yang ada sapinya di kandang terpilih yang akan muncul di *dropdown*.
    * Hewan yang belum memiliki "Pasangan Alamat" tidak bisa dimuat ke Surat Jalan.
3.  **Surat Jalan (SJ) & Muatan**
    * Admin memilih **Kandang Asal (Mitra)**.
    * Sapi-sapi yang searah/sewilayah di-ceklis (Bulk) dan dijadikan satu **Kode Surat Jalan (SQ-XXX)**.
4.  **Penugasan Pengiriman (Berangkatkan Armada)**
    * Pilih Surat Jalan dan pilih Driver (didukung oleh fitur **Scan QR Code** ID Driver & Kertas Surat Jalan).
    * Status SJ berubah menjadi `1` (Persiapan Berangkat).
5.  **Eksekusi Lapangan (Mulai Kirim & Sampai)**
    * **Mulai Kirim:** Admin/Driver *upload* foto keberangkatan. Sistem mengompres foto (*auto resize* image_lib CI3) agar ringan. Status menjadi `2` (Di Jalan).
    * **Sampai Kirim:** *Upload* foto bukti serah terima di lokasi customer. Status menjadi `3` (Terkirim).

---

## 📱 Notifikasi WhatsApp Otomatis (Watzap API)

Sistem akan menembak pesan WA ke nomor pembeli dan penerima lapangan pada 4 titik krusial:
1.  **Saat Surat Jalan Dibuat:** Info bahwa hewan sudah di-ploting ke SJ.
2.  **Saat Armada Ditugaskan:** Info nama driver, plat mobil, dan kontak driver.
3.  **Saat Mulai Kirim:** Info hewan telah keluar dari kandang beserta *link* foto keberangkatan.
4.  **Saat Tiba di Tujuan:** Info hewan telah serah terima beserta *link* foto kedatangan.

### Webhook & Tracking Log
Setiap pesan yang dikirim akan dicatat di tabel `tb_wa_logs` dengan status `pending`. Watzap API akan mengirimkan *payload Webhook* kembali ke sistem kita (di endpoint `lognotifikasi/webhook_receiver`) untuk merubah status menjadi `Sent`, `Delivered`, atau `Read`. 
*Script Webhook secara otomatis akan menukar `message_id` sementara menjadi `message_id` asli dari API saat merespon payload `pending`.*

---

## 🗄️ Struktur Database Penting (Modul Pengiriman)

* `alamat` : Master data alamat pelanggan dan titik Gmaps.
* `alamat_produk3` : *Junction table* pemetaan Hewan (Product) dengan Alamat Tujuan.
* `surat_jalan` : Master data Surat Jalan (Jadwal H-x, Sesi, Status Pengiriman).
* `item_suratjalan` : Keranjang muatan hewan di dalam satu Surat Jalan. Menyimpan foto (`img_berangkat`, `img_sampai`) dan waktu eksekusi (`waktu_berangkat`, `waktu_sampai`).
* `pengiriman` : Data *assign* Driver dan Plat Nomor ke sebuah Surat Jalan.

---

## ⚠️ Catatan Khusus untuk Developer (Legacy Notes)

1.  **Filter DataTables di `index.php` adalah Client-Side:**
    Tabel Alamat Kirim menggunakan filter JS Regex murni `table.column(x).search('^val$', true, false)`. Jangan ubah ini kembali ke AJAX ke *database*, karena filter *client-side* ini menangani skenario "Satu kandang, filter dropdown wilayah menyesuaikan *real-time*".
2.  **Atribut `data-search` di View Tabel:**
    Karena menggunakan DataTables Client-Side, pencarian string (Nama Kota, Nama Prov) sangat bergantung pada isi `<td>`. Gunakan atribut `data-search="..."` untuk membantu DataTables membaca teks mentah tanpa terganggu tag HTML (`<span>`, `<b>`, dll).
3.  **Keamanan Foto:**
    URL gambar untuk dikirim ke pelanggan melalui WhatsApp dienkripsi menggunakan Base64 melalui fungsi `_mask_image_url()` di Controller, agar direktori asli server tidak terekspos (`/sistem-pengiriman/lihat_foto/xyz123`).

---
*Dibuat IT Tim nusaQu Indonesia.*