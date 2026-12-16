<?php

namespace Tests\Feature;

use App\Models\KategoriTiket;
use App\Models\Pelapor;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TiketCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelapor_dashboard_button_opens_ticket_creation_form(): void
    {
        $user = User::factory()->create(['role' => 'pelapor']);
        Pelapor::create([
            'user_id' => $user->id,
            'divisi' => 'IT',
        ]);

        $this->actingAs($user)
            ->get(route('pelapor.dashboard'))
            ->assertOk()
            ->assertSee(route('tiket.create'));
    }

    public function test_new_tickets_use_a_status_allowed_by_the_existing_schema(): void
    {
        $user = User::factory()->create(['role' => 'pelapor']);
        $pelapor = Pelapor::create([
            'user_id' => $user->id,
            'divisi' => 'IT',
        ]);
        $kategori = KategoriTiket::create([
            'kode_kategori' => 'KAT-NET',
            'nama_kategori' => 'Jaringan',
        ]);

        $this->actingAs($user)
            ->post(route('tiket.store'), [
                'judul' => 'Koneksi terputus',
                'deskripsi' => 'Tidak dapat terhubung ke jaringan.',
                'kategori_id' => $kategori->id,
                'prioritas' => 'sedang',
            ])
            ->assertRedirect(route('tiket.index'));

        $this->assertDatabaseHas('tiket', [
            'pelapor_id' => $pelapor->id,
            'kategori_id' => $kategori->id,
            'status' => 'open',
        ]);

        $tiket = Tiket::firstOrFail();

        $this->put(route('tiket.update', $tiket), [
            'judul' => $tiket->judul,
            'deskripsi' => $tiket->deskripsi,
            'kategori_id' => $kategori->id,
            'prioritas' => $tiket->prioritas,
            'status' => 'ditutup',
        ])->assertRedirect(route('tiket.index'));

        $this->assertDatabaseHas('tiket', [
            'id' => $tiket->id,
            'status' => 'ditutup',
        ]);
    }
}
