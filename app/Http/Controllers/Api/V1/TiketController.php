<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\TiketResource;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TiketController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'search' => ['sometimes', 'string', 'max:100'],
            'status' => ['sometimes', Rule::in(['open', 'proses', 'selesai', 'ditutup'])],
            'prioritas' => ['sometimes', Rule::in(['rendah', 'sedang', 'tinggi'])],
            'kategori_id' => ['sometimes', 'integer', Rule::exists('kategori_tiket', 'id')],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $tickets = $this->visibleTickets($request->user())
            ->with(['kategori', 'pelapor.user', 'teknisi.user'])
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $ticketQuery) use ($search): void {
                    $ticketQuery
                        ->where('nomor_tiket', 'like', '%'.$search.'%')
                        ->orWhere('judul', 'like', '%'.$search.'%')
                        ->orWhere('deskripsi', 'like', '%'.$search.'%');
                });
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['prioritas'] ?? null, fn (Builder $query, string $prioritas) => $query->where('prioritas', $prioritas))
            ->when($filters['kategori_id'] ?? null, fn (Builder $query, int $kategoriId) => $query->where('kategori_id', $kategoriId))
            ->latest()
            ->paginate($filters['per_page'] ?? 10)
            ->withQueryString();

        return TiketResource::collection($tickets)
            ->additional([
                'success' => true,
                'message' => 'Daftar tiket berhasil dimuat.',
            ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! \in_array($user->role, ['admin', 'pelapor'], true)) {
            abort(403);
        }

        $pelapor = $user->role === 'pelapor' ? $user->pelapor : null;
        if ($user->role === 'pelapor' && ! $pelapor) {
            abort(403);
        }

        $rules = [
            'pelapor_id' => $user->role === 'admin'
                ? ['required', Rule::exists('pelapor', 'id')]
                : ['prohibited'],
            'teknisi_id' => $user->role === 'admin'
                ? ['nullable', Rule::exists('teknisi', 'id')->where('status_aktif', true)]
                : ['prohibited'],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
            'kategori_id' => ['required', Rule::exists('kategori_tiket', 'id')],
            'prioritas' => ['required', Rule::in(['rendah', 'sedang', 'tinggi'])],
            'lampiran' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
        ];
        $validated = $request->validate($rules);

        $ticket = Tiket::create([
            'nomor_tiket' => $this->nextTicketNumber(),
            'pelapor_id' => $user->role === 'admin' ? $validated['pelapor_id'] : $pelapor->id,
            'teknisi_id' => $validated['teknisi_id'] ?? null,
            'kategori_id' => $validated['kategori_id'],
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'prioritas' => $validated['prioritas'],
            'status' => 'open',
            'lampiran' => $request->hasFile('lampiran')
                ? $request->file('lampiran')->store('lampiran', 'local')
                : null,
        ]);

        return (new TiketResource($ticket->load(['kategori', 'pelapor.user', 'teknisi.user'])))
            ->additional([
                'success' => true,
                'message' => 'Tiket berhasil dibuat.',
            ])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, Tiket $ticket): JsonResource
    {
        $this->authorizeTicketAccess($ticket, $request->user());

        return (new TiketResource($ticket->load(['kategori', 'pelapor.user', 'teknisi.user'])))
            ->additional([
                'success' => true,
                'message' => 'Detail tiket berhasil dimuat.',
            ]);
    }

    public function update(Request $request, Tiket $ticket): JsonResource
    {
        $user = $request->user();
        $this->authorizeTicketAccess($ticket, $user);

        if ($user->role === 'teknisi') {
            abort(403);
        }

        if ($user->role === 'pelapor' && $request->hasAny(['status', 'teknisi_id', 'pelapor_id', 'nomor_tiket'])) {
            abort(403);
        }

        $rules = [
            'judul' => ['sometimes', 'required', 'string', 'max:150'],
            'deskripsi' => ['sometimes', 'required', 'string'],
            'kategori_id' => ['sometimes', 'required', Rule::exists('kategori_tiket', 'id')],
            'prioritas' => ['sometimes', 'required', Rule::in(['rendah', 'sedang', 'tinggi'])],
            'lampiran' => ['sometimes', 'nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
        ];

        if ($user->role === 'admin') {
            $rules['status'] = ['sometimes', 'required', Rule::in(['open', 'proses', 'selesai', 'ditutup'])];
            $rules['teknisi_id'] = [
                'sometimes',
                'nullable',
                Rule::exists('teknisi', 'id')->where('status_aktif', true),
            ];
        }

        $validated = $request->validate($rules);

        if ($validated === []) {
            throw ValidationException::withMessages([
                'tiket' => 'Minimal satu kolom harus diisi.',
            ]);
        }

        $previousAttachment = $ticket->lampiran;
        $data = $validated;

        if (\array_key_exists('lampiran', $validated)) {
            $data['lampiran'] = $request->hasFile('lampiran')
                ? $request->file('lampiran')->store('lampiran', 'local')
                : null;
        }

        $ticket->update($data);

        if ($previousAttachment && $previousAttachment !== $ticket->lampiran) {
            Storage::disk('local')->delete($previousAttachment);
        }

        return (new TiketResource($ticket->load(['kategori', 'pelapor.user', 'teknisi.user'])))
            ->additional([
                'success' => true,
                'message' => 'Tiket berhasil diperbarui.',
            ]);
    }

    public function destroy(Request $request, Tiket $ticket): JsonResponse
    {
        $user = $request->user();
        $this->authorizeTicketAccess($ticket, $user);

        if ($user->role === 'teknisi') {
            abort(403);
        }

        $ticketId = $ticket->id;
        $attachment = $ticket->lampiran;
        $ticket->delete();

        if ($attachment) {
            Storage::disk('local')->delete($attachment);
        }

        return response()->json([
            'success' => true,
            'message' => 'Tiket berhasil dihapus.',
            'data' => ['id' => $ticketId],
        ]);
    }

    public function transition(Request $request, Tiket $ticket): JsonResource
    {
        $user = $request->user();
        $technician = $user->teknisi;

        if ($user->role !== 'teknisi' || ! $technician || $ticket->teknisi_id !== $technician->id) {
            abort(403);
        }

        $allowedTransitions = match ($ticket->status) {
            'open' => ['proses'],
            'proses' => ['selesai'],
            default => [],
        };
        $validated = $request->validate([
            'status' => ['required', Rule::in($allowedTransitions)],
        ]);

        $ticket->update(['status' => $validated['status']]);

        return (new TiketResource($ticket->load(['kategori', 'pelapor.user', 'teknisi.user'])))
            ->additional([
                'success' => true,
                'message' => 'Status tiket berhasil diperbarui.',
            ]);
    }

    private function visibleTickets(User $user): Builder
    {
        if ($user->role === 'admin') {
            return Tiket::query();
        }

        if ($user->role === 'teknisi') {
            $technicianId = $user->teknisi?->id;
            if (! $technicianId) {
                abort(403);
            }

            return Tiket::query()->where('teknisi_id', $technicianId);
        }

        if ($user->role === 'pelapor') {
            $reporterId = $user->pelapor?->id;
            if (! $reporterId) {
                abort(403);
            }

            return Tiket::query()->where('pelapor_id', $reporterId);
        }

        abort(403);
    }

    private function authorizeTicketAccess(Tiket $ticket, User $user): void
    {
        if ($user->role === 'admin') {
            return;
        }

        if ($user->role === 'pelapor' && $ticket->pelapor_id === $user->pelapor?->id) {
            return;
        }

        if ($user->role === 'teknisi' && $ticket->teknisi_id === $user->teknisi?->id) {
            return;
        }

        abort(403);
    }

    private function nextTicketNumber(): string
    {
        do {
            $number = 'TKT-'.now()->format('Ymd').'-'.Str::upper(Str::random(8));
        } while (Tiket::where('nomor_tiket', $number)->exists());

        return $number;
    }
}
