<?php

namespace App\Http\Controllers;

use App\Models\KategoriTiket;
use App\Models\KomentarTiket;
use App\Models\Pelapor;
use App\Models\Tiket;
use App\Models\Teknisi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function adminDashboard(): View
    {
        $totalTiket = Tiket::count();
        $totalTeknisi = Teknisi::count();
        $totalPelapor = Pelapor::count();
        $totalKategori = KategoriTiket::count();
        $tiketTerbaru = Tiket::with(['pelapor', 'teknisi', 'kategori'])->latest()->take(5)->get();

        return view('dashboard.admin', compact('totalTiket', 'totalTeknisi', 'totalPelapor', 'totalKategori', 'tiketTerbaru'));
    }

    public function teknisiDashboard(): View
    {
        $user = auth()->user();
        $teknisi = $user->teknisi;
        $tiketSaya = Tiket::where('teknisi_id', $teknisi->id)->with(['pelapor', 'kategori'])->latest()->get();
        $tiketPending = Tiket::where('teknisi_id', $teknisi->id)->where('status', 'pending')->count();
        $tiketProses = Tiket::where('teknisi_id', $teknisi->id)->where('status', 'proses')->count();
        $tiketSelesai = Tiket::where('teknisi_id', $teknisi->id)->where('status', 'selesai')->count();

        return view('dashboard.teknisi', compact('tiketSaya', 'tiketPending', 'tiketProses', 'tiketSelesai'));
    }

    public function pelaporDashboard(): View
    {
        $user = auth()->user();
        $pelapor = $user->pelapor;
        $tiketSaya = Tiket::where('pelapor_id', $pelapor->id)->with(['teknisi', 'kategori'])->latest()->get();
        $tiketPending = Tiket::where('pelapor_id', $pelapor->id)->where('status', 'pending')->count();
        $tiketProses = Tiket::where('pelapor_id', $pelapor->id)->where('status', 'proses')->count();
        $tiketSelesai = Tiket::where('pelapor_id', $pelapor->id)->where('status', 'selesai')->count();

        return view('dashboard.pelapor', compact('tiketSaya', 'tiketPending', 'tiketProses', 'tiketSelesai'));
    }
}
