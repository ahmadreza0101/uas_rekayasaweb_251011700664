<?php

namespace App\Http\Controllers;

use App\Models\KategoriTiket;
use App\Models\Tiket;
use App\Models\Teknisi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TiketController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->get('search');
        $user = auth()->user();

        if ($user->role === 'admin') {
            $tiket = Tiket::with(['pelapor', 'teknisi', 'kategori'])
                ->when($search, function ($query) use ($search) {
                    return $query->where(function ($sub) use ($search) {
                        $sub->where('judul', 'like', '%' . $search . '%')
                            ->orWhere('nomor_tiket', 'like', '%' . $search . '%');
                    });
                })->latest()->paginate(10);
        } elseif ($user->role === 'teknisi') {
            $teknisiId = optional($user->teknisi)->id;
            $tiket = Tiket::with(['pelapor', 'kategori'])
                ->where('teknisi_id', $teknisiId)
                ->when($search, function ($query) use ($search) {
                    return $query->where(function ($sub) use ($search) {
                        $sub->where('judul', 'like', '%' . $search . '%')
                            ->orWhere('nomor_tiket', 'like', '%' . $search . '%');
                    });
                })->latest()->paginate(10);
        } else {
            $pelaporId = optional($user->pelapor)->id;
            $tiket = Tiket::with(['teknisi', 'kategori'])
                ->where('pelapor_id', $pelaporId)
                ->when($search, function ($query) use ($search) {
                    return $query->where(function ($sub) use ($search) {
                        $sub->where('judul', 'like', '%' . $search . '%')
                            ->orWhere('nomor_tiket', 'like', '%' . $search . '%');
                    });
                })->latest()->paginate(10);
        }

        return view('tiket.index', compact('tiket', 'search'));
    }

    public function create(): View
    {
        $kategori = KategoriTiket::all();
        $teknisi = Teknisi::where('status_aktif', true)->with('user')->get();
        return view('tiket.create', compact('kategori', 'teknisi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori_id' => 'required|exists:kategori_tiket,id',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
            'lampiran' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        $pelapor = auth()->user()->pelapor;
        if (! $pelapor) {
            abort(403);
        }

        $nextNumber = ((int) Tiket::max('id')) + 1;
        $nomorTiket = 'TKT-' . date('Ymd') . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        $data = [
            'nomor_tiket' => $nomorTiket,
            'pelapor_id' => $pelapor->id,
            'kategori_id' => $request->kategori_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'prioritas' => $request->prioritas,
            'status' => 'open',
        ];

        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $fileName = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('lampiran', $fileName, 'local');
            $data['lampiran'] = $filePath;
        }

        Tiket::create($data);

        return redirect()->route('tiket.index')->with('success', 'Tiket berhasil dibuat');
    }

    public function show(string $id): View
    {
        $tiket = Tiket::with(['pelapor', 'teknisi', 'kategori', 'komentar' => function ($query) {
            $query->with('user')->latest();
        }])->findOrFail($id);

        $this->authorizeTicketAccess($tiket, auth()->user());

        $lampiranIsImage = false;
        if ($tiket->lampiran && Storage::disk('local')->exists($tiket->lampiran)) {
            $mimeType = Storage::disk('local')->mimeType($tiket->lampiran);
            $lampiranIsImage = is_string($mimeType) && str_starts_with($mimeType, 'image/');
        }

        return view('tiket.show', compact('tiket', 'lampiranIsImage'));
    }

    public function edit(string $id): View
    {
        $tiket = Tiket::findOrFail($id);
        $kategori = KategoriTiket::all();
        $teknisi = Teknisi::where('status_aktif', true)->with('user')->get();

        $user = auth()->user();
        if ($user->role === 'teknisi') {
            abort(403);
        }
        if ($user->role === 'pelapor' && $tiket->pelapor_id !== optional($user->pelapor)->id) {
            abort(403);
        }
        if ($user->role === 'teknisi' && $tiket->teknisi_id !== optional($user->teknisi)->id) {
            abort(403);
        }

        return view('tiket.edit', compact('tiket', 'kategori', 'teknisi'));
    }

    public function updateAssignedStatus(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['open', 'proses', 'selesai', 'ditutup'])],
        ]);

        $teknisi = $request->user()->teknisi;
        if (! $teknisi) {
            abort(403);
        }

        $tiket = Tiket::where('teknisi_id', $teknisi->id)->findOrFail($id);
        $tiket->update(['status' => $validated['status']]);

        return redirect()->route('tiket.show', $tiket)->with('success', 'Status tiket berhasil diperbarui');
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori_id' => 'required|exists:kategori_tiket,id',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
            'status' => 'required|in:open,proses,selesai,ditutup',
            'teknisi_id' => 'nullable|exists:teknisi,id',
            'lampiran' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        $tiket = Tiket::findOrFail($id);

        $user = auth()->user();
        if ($user->role === 'teknisi') {
            abort(403);
        }
        if ($user->role === 'pelapor' && $tiket->pelapor_id !== optional($user->pelapor)->id) {
            abort(403);
        }

        $data = [
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'kategori_id' => $request->kategori_id,
            'prioritas' => $request->prioritas,
            'status' => $request->status,
        ];

        if ($user->role === 'admin' && $request->filled('teknisi_id')) {
            $data['teknisi_id'] = $request->teknisi_id;
        }

        if ($request->hasFile('lampiran')) {
            if ($tiket->lampiran && Storage::disk('local')->exists($tiket->lampiran)) {
                Storage::disk('local')->delete($tiket->lampiran);
            }
            $file = $request->file('lampiran');
            $fileName = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('lampiran', $fileName, 'local');
            $data['lampiran'] = $filePath;
        }

        $tiket->update($data);

        return redirect()->route('tiket.index')->with('success', 'Tiket berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $tiket = Tiket::findOrFail($id);

        $user = auth()->user();
        if ($user->role === 'teknisi') {
            abort(403);
        }
        if ($user->role === 'pelapor' && $tiket->pelapor_id !== optional($user->pelapor)->id) {
            abort(403);
        }

        if ($tiket->lampiran && Storage::disk('local')->exists($tiket->lampiran)) {
            Storage::disk('local')->delete($tiket->lampiran);
        }

        $tiket->delete();

        return redirect()->route('tiket.index')->with('success', 'Tiket berhasil dihapus');
    }

    public function downloadLampiran(string $id)
    {
        $tiket = Tiket::findOrFail($id);
        $this->authorizeTicketAccess($tiket, auth()->user());

        if (! $tiket->lampiran || ! Storage::disk('local')->exists($tiket->lampiran)) {
            abort(404);
        }

        return Storage::disk('local')->download($tiket->lampiran);
    }

    public function previewLampiran(string $id): StreamedResponse
    {
        $tiket = Tiket::findOrFail($id);
        $this->authorizeTicketAccess($tiket, auth()->user());

        if (! $tiket->lampiran || ! Storage::disk('local')->exists($tiket->lampiran)) {
            abort(404);
        }

        $mimeType = Storage::disk('local')->mimeType($tiket->lampiran);
        if (! is_string($mimeType) || ! str_starts_with($mimeType, 'image/')) {
            abort(404);
        }

        return Storage::disk('local')->response(
            $tiket->lampiran,
            basename($tiket->lampiran),
            ['X-Content-Type-Options' => 'nosniff'],
            'inline',
        );
    }

    private function authorizeTicketAccess(Tiket $tiket, User $user): void
    {
        if ($user->role === 'admin') {
            return;
        }

        if ($user->role === 'pelapor' && $tiket->pelapor_id === $user->pelapor?->id) {
            return;
        }

        if ($user->role === 'teknisi' && $user->teknisi && $tiket->teknisi_id === $user->teknisi->id) {
            return;
        }

        abort(403);
    }
}
