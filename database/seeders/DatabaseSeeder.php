<?php

namespace Database\Seeders;

use App\Models\KategoriTiket;
use App\Models\KomentarTiket;
use App\Models\Pelapor;
use App\Models\Teknisi;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        // 1. Akun Users (Admin, Teknisi, Pelapor)
        $admin = User::create([
            'name' => 'Admin HelpDeskIT',
            'email' => 'admin@helpdeskit.local',
            'password' => $password,
            'role' => 'admin',
        ]);

        $userTeknisi1 = User::create([
            'name' => 'Rizky Jaringan',
            'email' => 'teknisi1@helpdeskit.local',
            'password' => $password,
            'role' => 'teknisi',
        ]);

        $userTeknisi2 = User::create([
            'name' => 'Dimas Perangkat',
            'email' => 'teknisi2@helpdeskit.local',
            'password' => $password,
            'role' => 'teknisi',
        ]);

        $userPelapor1 = User::create([
            'name' => 'Nadia Keuangan',
            'email' => 'pelapor1@helpdeskit.local',
            'password' => $password,
            'role' => 'pelapor',
        ]);

        $userPelapor2 = User::create([
            'name' => 'Bagas Operasional',
            'email' => 'pelapor2@helpdeskit.local',
            'password' => $password,
            'role' => 'pelapor',
        ]);

        // 2. Profil Teknisi & Pelapor
        $teknisi1 = Teknisi::create([
            'user_id' => $userTeknisi1->id,
            'kode_teknisi' => 'TEK-001',
            'spesialisasi' => 'Jaringan & Server',
            'status_aktif' => true,
        ]);

        $teknisi2 = Teknisi::create([
            'user_id' => $userTeknisi2->id,
            'kode_teknisi' => 'TEK-002',
            'spesialisasi' => 'Hardware & Workstation',
            'status_aktif' => true,
        ]);

        $pelapor1 = Pelapor::create([
            'user_id' => $userPelapor1->id,
            'divisi' => 'Keuangan',
            'no_telepon' => '081234567801',
        ]);

        $pelapor2 = Pelapor::create([
            'user_id' => $userPelapor2->id,
            'divisi' => 'Operasional',
            'no_telepon' => '081234567802',
        ]);

        // 3. Kategori Tiket
        $katJaringan = KategoriTiket::create([
            'kode_kategori' => 'KAT-NET',
            'nama_kategori' => 'Jaringan & Internet',
            'deskripsi' => 'Gangguan koneksi Wi-Fi, LAN, VPN, atau akses server internal.',
        ]);

        $katHardware = KategoriTiket::create([
            'kode_kategori' => 'KAT-HW',
            'nama_kategori' => 'Perangkat Keras (Hardware)',
            'deskripsi' => 'Kerusakan PC/laptop, printer, monitor, atau periferal kantor.',
        ]);

        $katAkun = KategoriTiket::create([
            'kode_kategori' => 'KAT-ACC',
            'nama_kategori' => 'Akun & Aplikasi',
            'deskripsi' => 'Reset password, hak akses aplikasi internal, dan email kantor.',
        ]);

        // 4. Tiket Awal
        $tiket1 = Tiket::create([
            'nomor_tiket' => 'TKT-2026-0001',
            'pelapor_id' => $pelapor1->id,
            'kategori_id' => $katJaringan->id,
            'teknisi_id' => $teknisi1->id,
            'judul' => 'Koneksi VPN ke server akuntansi terputus',
            'deskripsi' => 'Sejak pagi VPN sering disconnect saat mengunggah laporan bulanan.',
            'prioritas' => 'tinggi',
            'status' => 'proses',
            'lampiran' => null,
        ]);

        $tiket2 = Tiket::create([
            'nomor_tiket' => 'TKT-2026-0002',
            'pelapor_id' => $pelapor2->id,
            'kategori_id' => $katHardware->id,
            'teknisi_id' => null,
            'judul' => 'Printer kasir lantai 1 tidak merespons',
            'deskripsi' => 'Lampu indikator berkedip dan antrean cetak tidak keluar.',
            'prioritas' => 'sedang',
            'status' => 'open',
            'lampiran' => null,
        ]);

        $tiket3 = Tiket::create([
            'nomor_tiket' => 'TKT-2026-0003',
            'pelapor_id' => $pelapor1->id,
            'kategori_id' => $katAkun->id,
            'teknisi_id' => $teknisi2->id,
            'judul' => 'Permintaan reset akses email divisi',
            'deskripsi' => 'Perlu pembaruan kredensial email tim keuangan.',
            'prioritas' => 'rendah',
            'status' => 'selesai',
            'lampiran' => null,
        ]);

        // 5. Komentar Tiket
        KomentarTiket::create([
            'tiket_id' => $tiket1->id,
            'user_id' => $pelapor1->user_id,
            'isi_komentar' => 'Masih putus nyambung terutama saat jam sibuk pukul 09.30.',
        ]);

        KomentarTiket::create([
            'tiket_id' => $tiket1->id,
            'user_id' => $teknisi1->user_id,
            'isi_komentar' => 'Sedang dilakukan pengecekan gateway VPN dan log sesi.',
        ]);

        KomentarTiket::create([
            'tiket_id' => $tiket3->id,
            'user_id' => $admin->id,
            'isi_komentar' => 'Tiket telah ditugaskan dan kredensial baru sudah dikirimkan.',
        ]);
    }
}