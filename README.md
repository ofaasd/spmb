# Sistem Penerimaan Murid Baru (SPMB) Online — SMP Ma'had Islam Semarang

Portal resmi **Sistem Penerimaan Murid Baru (SPMB) Online** untuk **SMP Ma'had Islam Semarang** (*Jl. Citarum Selatan No. 9 Bugangan - Semarang*). Sistem ini dibangun untuk memudahkan calon siswa dan orang tua melakukan pendaftaran secara daring, mulai dari pengisian formulir & quisioner, unggah berkas persyaratan secara privat, pelaporan pembayaran, hingga pencetakan dokumen resmi dalam format PDF.

---

## Tech Stack

- **Runtime & Bahasa:** PHP `8.3+`, Node.js `20+ LTS`, Composer `2.x`
- **Backend Framework:** Laravel `13.x`
- **Frontend Publik:** Laravel Blade + Tailwind CSS `v4` + Alpine.js + `TomSelect` (bundling via Vite `7.x`)
- **Form Pendaftaran Interaktif:** Livewire `v4.x` (multi-step wizard 4 bagian, validasi real-time, verifikasi usia SMP 11–15 tahun, auto-save draft, dan unggah berkas asinkron)
- **Admin & Panitia Panel:** FilamentPHP `v5.x` (terpisah di URL khusus non-publik)
- **Database Utama:** MySQL `8.0+` / MariaDB `10.11+` / PostgreSQL `16+` / SQLite (dengan *strict foreign key constraints*)
- **Data Wilayah Indonesia:** `laravolt/indonesia` (Provinsi, Kota/Kabupaten, Kecamatan *cascading* searchable)
- **PDF & Dokumen:** `barryvdh/laravel-dompdf` (Formulir Bukti Pendaftaran & Quisioner 2 halaman, Kartu Pendaftaran & Jadwal Wawancara, Surat Pengumuman Kelulusan)
- **Ekspor Data:** Filament Native Export (`openspout/openspout` & `league/csv` untuk ekspor Excel/CSV)
- **Role & Permission:** `spatie/laravel-permission` + `bezhansalleh/filament-shield` (*Super Admin*, *Panitia Verifikator*, *Tim Seleksi*, dan *Kepala Sekolah*)
- **Keamanan Berkas:** Laravel Filesystem `local` private disk (`storage/app/private`) untuk KK, Akta Kelahiran, Ijazah/Rapor/SKHU, Pas Foto, Kartu NISN, Piagam, dan Bukti Transfer — diakses melalui **Signed Route**

---

## Alur Pendaftaran Online

1. **Akses Informasi & Gelombang Pendaftaran**  
   Calon siswa atau orang tua membuka halaman Beranda untuk melihat slideshow informasi, profil sekolah, tata cara pendaftaran, kontak sekretariat, serta jadwal dan kuota gelombang yang sedang dibuka.
2. **Buat Akun & Login Calon Murid**  
   Pendaftar membuat akun melalui menu **Login** di pojok kanan atas untuk mengakses **Form Pendaftaran** dan **Portal Saya** (`/dashboard`).
3. **Pengisian Formulir Pendaftaran & Quisioner (4 Bagian)**  
   Calon siswa atau orang tua mengisi formulir bertahap (*auto-save draft* & validasi real-time):
   - **Bagian 1 — A. Data Calon Siswa:** memilih gelombang aktif (hanya gelombang dalam rentang tanggal buka–tutup yang tampil), biodata siswa, verifikasi usia otomatis (11–15 tahun), pemilihan wilayah Indonesia (*Provinsi → Kota/Kabupaten → Kecamatan*) dengan pencarian cepat, serta asal sekolah.
   - **Bagian 2 — B. Data Orang Tua / Wali:** identitas, usia, pendidikan terakhir, pekerjaan, penghasilan per bulan, kontak, dan alamat orang tua.
   - **Bagian 3 — C. Keterangan & Berkas Lampiran:** unggah berkas privat (FC Ijazah/Rapor/SKHU, Pas Foto 3x4, FC KK, FC Akta Kelahiran, FC Kartu NISN, dan Piagam opsional) serta keterangan sekolah lain yang didaftar.
   - **Bagian 4 — Quisioner:** diisi oleh Calon Siswa atau Orang Tua/Wali (tanggungan keluarga, sumber informasi, alasan memilih sekolah, harapan, serta tabel penjelasan ibadah keluarga) lalu **Kirim Pendaftaran Final**.
4. **Pembayaran Formulir (Rp 50.000) & Cetak Bukti Pendaftaran**  
   Pendaftar membuka halaman **Pembayaran & Lapor Bayar** untuk memilih skema **Bayar Online** (transfer rekening/portal sekolah + unggah bukti bayar) atau **Bayar Langsung di Sekolah**. Setelah admin memverifikasi atau melakukan *bypass* pembayaran langsung, tombol **Cetak Bukti Pendaftaran (PDF)** aktif dan dapat diunduh sesuai format formulir fisik 2 halaman.
5. **Verifikasi Panitia, Cetak Kartu Pendaftaran, Wawancara, & Pengumuman**  
   Panitia memverifikasi kelengkapan berkas dan menetapkan jadwal/ruang wawancara (*status: Terverifikasi — Siap Wawancara*). Calon siswa mencetak **Kartu Pendaftaran (PDF)**, mengikuti sesi wawancara bersama orang tua/wali, lalu melihat serta mengunduh **Surat Pengumuman Kelulusan (PDF)** langsung dari **Portal Saya**.

---

## Fitur Pengelolaan Admin

Panel admin dapat diakses melalui `/portal-panitia-mahad/login` (tidak ditampilkan di menu publik) dan menyediakan CRUD untuk:
1. **Data Pendaftar** (verifikasi berkas privat, atur jadwal/ruang wawancara, verifikasi/bypass pembayaran, keputusan kelulusan, ekspor Excel/CSV)
2. **Pembayaran & Lapor Bayar** (verifikasi bukti transfer & *Bypass Pembayaran Langsung*)
3. **Gelombang Pendaftaran**
4. **Rekening & Portal Bayar**
5. **Tata Cara Pendaftaran** (dengan WYSIWYG `RichEditor`)
6. **Slideshow**
7. **Kontak Sekolah**
8. **Profil Sekolah** (dengan WYSIWYG `RichEditor`)

---

## Instalasi Lokal

```bash
# 1. Install dependensi PHP & Frontend
composer install
npm install
npm run build

# 2. Salin environment & generate key
cp .env.example .env
php artisan key:generate

# 3. Migrasi & Seed database (termasuk wilayah Indonesia & role permission)
php artisan migrate --seed

# 4. Hubungkan storage publik
php artisan storage:link

# 5. Jalankan server lokal
php artisan serve
```

### Pengujian
```bash
php artisan test
```
