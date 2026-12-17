<?php

namespace App\Http\Controllers;

use App\Models\KategoriTiket;
use App\Models\Pelapor;
use App\Models\Teknisi;
use App\Models\Tiket;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function adminDashboard(): View
    {
        $totalTiket = Tiket::count();
        $totalTeknisi = Teknisi::count();
        $totalPelapor = Pelapor::count();
        $totalKategori = KategoriTiket::count();

        return view('dashboard.admin', compact('totalTiket', 'totalTeknisi', 'totalPelapor', 'totalKategori'));
    }

    public function teknisiDashboard(): View
    {
        $user = auth()->user();
        $teknisi = $user->teknisi;
        $tiketSaya = Tiket::where('teknisi_id', $teknisi->id)->with(['pelapor.user', 'kategori'])->latest()->get();
        $tiketPending = Tiket::where('teknisi_id', $teknisi->id)->where('status', 'open')->count();
        $tiketProses = Tiket::where('teknisi_id', $teknisi->id)->where('status', 'proses')->count();
        $tiketSelesai = Tiket::where('teknisi_id', $teknisi->id)->where('status', 'selesai')->count();

        return view('dashboard.teknisi', compact('tiketSaya', 'tiketPending', 'tiketProses', 'tiketSelesai'));
    }

    public function pelaporDashboard(): View
    {
        $user = auth()->user();
        $pelapor = $user->pelapor;
        $tiketSaya = Tiket::where('pelapor_id', $pelapor->id)->with(['teknisi.user', 'kategori'])->latest()->get();
        $tiketPending = Tiket::where('pelapor_id', $pelapor->id)->where('status', 'open')->count();
        $tiketProses = Tiket::where('pelapor_id', $pelapor->id)->where('status', 'proses')->count();
        $tiketSelesai = Tiket::where('pelapor_id', $pelapor->id)->where('status', 'selesai')->count();

        return view('dashboard.pelapor', compact('tiketSaya', 'tiketPending', 'tiketProses', 'tiketSelesai'));
    }
}
