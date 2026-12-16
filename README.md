# HelpDeskIT

Aplikasi sistem layanan tiket bantuan TI (*Helpdesk Ticketing System*) berbasis Laravel yang dikembangkan sebagai proyek UAS Rekayasa Web.

## Struktur Entitas & Relasi Database

- **users**: Menyimpan data akun utama (`id`, `name`, `email`, `password`, `role`) dengan peran `admin`, `teknisi`, dan `pelapor`.
- **teknisi**: Menyimpan profil teknis (`user_id` unik ke `users.id`, `kode_teknisi`, `spesialisasi`, `status_aktif`) dengan relasi `1:1` ke `users` dan `1:N` ke `tiket`.
- **pelapor**: Menyimpan profil pelapor (`user_id` unik ke `users.id`, `divisi`, `no_telepon`) dengan relasi `1:1` ke `users` dan `1:N` ke `tiket`.
- **kategori_tiket**: Menyimpan kategori masalah TI (`kode_kategori`, `nama_kategori`, `deskripsi`) dengan relasi `1:N` ke `tiket`.
- **tiket**: Menyimpan data tiket bantuan (`nomor_tiket`, `pelapor_id`, `kategori_id`, `teknisi_id`, `judul`, `deskripsi`, `prioritas`, `status`, `lampiran`).
- **komentar_tiket**: Menyimpan catatan atau diskusi pada tiket (`tiket_id`, `user_id`, `isi_komentar`) dengan relasi `N:1` ke `tiket` dan `users`.

## Konfigurasi Lingkungan Lokal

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
```
## Akun Uji Coba Login

Password default untuk seluruh akun uji coba di bawah ini: `password123`

- **admin:** `admin@helpdeskit.local`
- **teknisi:** `teknisi1@helpdeskit.local`
- **pelapor:** `pelapor1@helpdeskit.local`

## Dokumentasi & Riwayat Pengerjaan

- Diagram ERD disimpan pada direktori `docs/`.
- Setiap tahapan tugas proyek dikomit secara bertahap ke repository Git.