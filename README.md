# HelpDeskIT

Aplikasi sistem layanan tiket bantuan TI (*Helpdesk Ticketing System*) berbasis Laravel yang dikembangkan sebagai proyek UAS Rekayasa Web.

## Daftar Fitur

- **Autentikasi & Otorisasi Berbasis Role:** Login untuk tiga peran (`admin`, `teknisi`, dan `pelapor`) dengan dashboard dan hak akses masing-masing.
- **Manajemen Tiket & Alur Kerja:** Pembuatan tiket baru oleh pelapor, penugasan teknisi, pembaruan status sesuai aturan transisi, komentar/diskusi tiket, serta dukungan lampiran file/gambar.
- **Manajemen Data Master (Admin):** CRUD data `pelapor`, `teknisi`, dan `kategori_tiket` beserta fitur pencarian.
- **REST API v1 & Pengujian:** Endpoint API tiket untuk filter/paginasi dan CRUD tervalidasi, serta koleksi Postman di `docs/helpdeskIT-postman.json`.
- **Dashboard Monitoring:** Ringkasan dan daftar tiket terbaru yang dimuat dengan eager loading untuk menjaga efisiensi query.

## Struktur Entitas & Relasi Database

- **users**: Menyimpan data akun utama (`id`, `name`, `email`, `password`, `role`) dengan peran `admin`, `teknisi`, dan `pelapor`.
- **teknisi**: Menyimpan profil teknis (`user_id` unik ke `users.id`, `kode_teknisi`, `spesialisasi`, `status_aktif`) dengan relasi `1:1` ke `users` dan `1:N` ke `tiket`.
- **pelapor**: Menyimpan profil pelapor (`user_id` unik ke `users.id`, `divisi`, `no_telepon`) dengan relasi `1:1` ke `users` dan `1:N` ke `tiket`.
- **kategori_tiket**: Menyimpan kategori masalah TI (`kode_kategori`, `nama_kategori`, `deskripsi`) dengan relasi `1:N` ke `tiket`.
- **tiket**: Menyimpan data tiket bantuan (`nomor_tiket`, `pelapor_id`, `kategori_id`, `teknisi_id`, `judul`, `deskripsi`, `prioritas`, `status`, `lampiran`).
- **komentar_tiket**: Menyimpan catatan atau diskusi pada tiket (`tiket_id`, `user_id`, `isi_komentar`) dengan relasi `N:1` ke `tiket` dan `users`.

## Konfigurasi Lingkungan Lokal / Instalasi

1. Salin atau sesuaikan file `.env` secara lokal (file `.env` tidak diunggah ke repository):
   - `DB_CONNECTION=mysql`
   - `DB_HOST=127.0.0.1`
   - `DB_PORT=3306`
   - `DB_DATABASE=uas_rekayasaweb_251011700664`
   - `DB_USERNAME=root`
   - `DB_PASSWORD=`
2. Buat database kosong bernama `uas_rekayasaweb_251011700664` pada MySQL/MariaDB.
3. Jalankan perintah berikut di terminal:

```bash
composer install
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```
## Akun Uji Coba Login

Password default untuk seluruh akun uji coba di bawah ini: `password123`

- **admin:** `admin@helpdeskit.local`
- **teknisi:** `teknisi1@helpdeskit.local`
- **pelapor:** `pelapor1@helpdeskit.local`

## Dokumentasi & Riwayat Pengerjaan

- Diagram ERD disimpan pada direktori `docs/`.
- Hasil RESTful API Test ada di direktori `docs/`.
- Hasil Screenshot Kumpulan php artisan test di direktori `docs/`
- Setiap tahapan tugas proyek dikomit secara bertahap ke repository Git.

## Catatan Debugging

Pemeriksaan dilakukan dengan meninjau `storage/logs/laravel.log`, memeriksa nama route melalui `php artisan route:list`, dan mengukur query saat feature test berjalan.

1. **Pelapor: simpan, ubah, atau hapus berakhir dengan galat 500.** Operasi database berhasil, tetapi controller mengarahkan pengguna ke `pelapor.index`, sedangkan route resource terdaftar sebagai `admin.pelapor.index`. Route yang tidak ada menyebabkan kegagalan saat membuat redirect. Ketiga aksi sekarang menggunakan nama route dengan prefix `admin`.
2. **Teknisi: simpan, ubah, atau hapus berakhir dengan galat 500.** Penyebabnya sama: controller memakai `teknisi.index`, padahal resource berada di grup route admin sebagai `admin.teknisi.index`. Ketiga redirect diperbaiki dan diuji melalui feature test CRUD.
3. **Update pelapor dan teknisi menolak email yang tidak berubah.** Validasi `unique` sebelumnya mengabaikan ID profil dengan kolom `user_id`, bukan primary key akun pada tabel `users`, sehingga email milik akun sendiri terdeteksi sebagai duplikat. Validasi kini mengabaikan `user_id` profil sebagai primary key `users` dengan `Rule::unique()->ignore(...)`.
4. **Query dashboard bertambah seiring jumlah tiket.** View dashboard membaca nama pada relasi bertingkat seperti `tiket->teknisi->user` atau `tiket->pelapor->user`, sementara controller hanya eager-load relasi profil. Akibatnya Laravel menjalankan query pengguna terpisah untuk setiap tiket. Controller kini eager-load `teknisi.user` dan `pelapor.user`; test mengawasi agar pemuatan user pada dashboard pelapor tetap satu query meski terdapat beberapa tiket.

## Links & Deployment

* **Repository GitHub:** https://github.com/ahmadreza0101/uas_rekayasaweb_251011700664
* **Live Hosting:**  https://upmhelpdeskit.up.railway.app


