<?php

namespace App\Http\Resources;

use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TiketResource extends JsonResource
{
    private Tiket $ticket;

    public function __construct(Tiket $resource)
    {
        parent::__construct($resource);
        $this->ticket = $resource;
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->ticket->id,
            'nomor_tiket' => $this->ticket->nomor_tiket,
            'judul' => $this->ticket->judul,
            'deskripsi' => $this->ticket->deskripsi,
            'prioritas' => $this->ticket->prioritas,
            'status' => $this->ticket->status,
            'kategori' => [
                'id' => $this->ticket->kategori->id,
                'nama' => $this->ticket->kategori->nama_kategori,
            ],
            'pelapor' => [
                'id' => $this->ticket->pelapor->id,
                'nama' => $this->ticket->pelapor->user->name,
            ],
            'teknisi' => $this->ticket->teknisi
                ? [
                    'id' => $this->ticket->teknisi->id,
                    'nama' => $this->ticket->teknisi->user->name,
                ]
                : null,
            'lampiran_tersedia' => $this->ticket->lampiran !== null,
            'created_at' => $this->ticket->created_at?->toISOString(),
        ];
    }
}
