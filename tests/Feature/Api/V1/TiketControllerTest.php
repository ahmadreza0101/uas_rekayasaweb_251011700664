<?php

namespace Tests\Feature\Api\V1;

use App\Models\KategoriTiket;
use App\Models\Pelapor;
use App\Models\Teknisi;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TiketControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_filter_and_paginate_ticket_resources(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pelapor = $this->createPelapor()->pelapor;
        $kategori = $this->createKategori();
        $this->createTiket($pelapor, $kategori, 'TKT-API-001');
        $this->createTiket($pelapor, $kategori, 'TKT-API-002');
        $this->createTiket($pelapor, $kategori, 'TKT-API-003', 'proses');

        $response = $this->actingAs($admin)->getJson(
            '/api/v1/tickets?status=open&kategori_id='.$kategori->id.'&per_page=1',
        );

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Daftar tiket berhasil dimuat.')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta.total', 2)
            ->assertJsonPath('meta.per_page', 1);
    }

    public function test_reporter_can_create_read_update_and_delete_their_ticket(): void
    {
        $user = $this->createPelapor();
        $pelapor = $user->pelapor;
        $kategori = $this->createKategori();

        $created = $this->actingAs($user)->postJson('/api/v1/tickets', [
            'judul' => 'Laptop tidak menyala',
            'deskripsi' => 'Laptop mati setelah dinyalakan.',
            'kategori_id' => $kategori->id,
            'prioritas' => 'tinggi',
        ]);

        $created
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'open')
            ->assertJsonPath('data.pelapor.id', $pelapor->id);

        $ticketId = $created->json('data.id');

        $this->assertDatabaseHas('tiket', [
            'id' => $ticketId,
            'pelapor_id' => $pelapor->id,
            'status' => 'open',
        ]);

        $this->getJson('/api/v1/tickets/'.$ticketId)
            ->assertOk()
            ->assertJsonPath('data.judul', 'Laptop tidak menyala');

        $this->patchJson('/api/v1/tickets/'.$ticketId, [
            'judul' => 'Laptop mati total',
        ])
            ->assertOk()
            ->assertJsonPath('data.judul', 'Laptop mati total');

        $this->assertDatabaseHas('tiket', [
            'id' => $ticketId,
            'judul' => 'Laptop mati total',
        ]);

        $this->deleteJson('/api/v1/tickets/'.$ticketId)
            ->assertOk()
            ->assertJsonPath('data.id', $ticketId);

        $this->assertDatabaseMissing('tiket', ['id' => $ticketId]);
    }

    public function test_returns_401_with_a_json_envelope_when_authentication_is_missing(): void
    {
        $this->getJson('/api/v1/tickets')
            ->assertUnauthorized()
            ->assertJsonPath('success', false)
            ->assertJsonPath('data', null);
    }

    public function test_returns_422_with_json_validation_errors_for_invalid_ticket_input(): void
    {
        $this->actingAs($this->createPelapor())
            ->postJson('/api/v1/tickets', [])
            ->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Validasi gagal.')
            ->assertJsonStructure(['data' => ['errors' => ['judul']]]);
    }

    public function test_returns_404_with_a_json_envelope_for_a_missing_ticket(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->getJson('/api/v1/tickets/999999')
            ->assertNotFound()
            ->assertJsonPath('success', false)
            ->assertJsonPath('data', null);
    }

    public function test_returns_403_when_reporter_reads_another_reporters_ticket(): void
    {
        $owner = $this->createPelapor();
        $otherReporter = $this->createPelapor();
        $ticket = $this->createTiket($owner->pelapor, $this->createKategori(), 'TKT-API-004');

        $this->actingAs($otherReporter)
            ->getJson('/api/v1/tickets')
            ->assertOk()
            ->assertJsonCount(0, 'data');

        $this->actingAs($otherReporter)
            ->getJson('/api/v1/tickets/'.$ticket->id)
            ->assertForbidden()
            ->assertJsonPath('success', false);
    }

    public function test_returns_403_when_reporter_updates_protected_ticket_fields(): void
    {
        $owner = $this->createPelapor();
        $otherReporter = $this->createPelapor();
        $ticket = $this->createTiket($owner->pelapor, $this->createKategori(), 'TKT-API-006');

        $this->actingAs($owner)
            ->patchJson('/api/v1/tickets/'.$ticket->id, [
                'status' => 'ditutup',
                'pelapor_id' => $otherReporter->pelapor->id,
            ])
            ->assertForbidden()
            ->assertJsonPath('success', false);

        $this->assertDatabaseHas('tiket', [
            'id' => $ticket->id,
            'pelapor_id' => $owner->pelapor->id,
            'status' => 'open',
        ]);
    }

    public function test_returns_422_for_invalid_transition_and_403_for_an_unassigned_technician(): void
    {
        $pelapor = $this->createPelapor()->pelapor;
        $kategori = $this->createKategori();
        $teknisiUser = User::factory()->create(['role' => 'teknisi']);
        $teknisi = Teknisi::create([
            'user_id' => $teknisiUser->id,
            'kode_teknisi' => 'TEK-API-001',
            'spesialisasi' => 'Jaringan',
            'status_aktif' => true,
        ]);
        $ticket = $this->createTiket($pelapor, $kategori, 'TKT-API-005', 'open', $teknisi);

        $this->actingAs($teknisiUser)
            ->postJson('/api/v1/tickets/'.$ticket->id.'/transition', ['status' => 'selesai'])
            ->assertUnprocessable()
            ->assertJsonPath('success', false);

        $this->postJson('/api/v1/tickets/'.$ticket->id.'/transition', ['status' => 'proses'])
            ->assertOk()
            ->assertJsonPath('data.status', 'proses');

        $this->postJson('/api/v1/tickets/'.$ticket->id.'/transition', ['status' => 'selesai'])
            ->assertOk()
            ->assertJsonPath('data.status', 'selesai');

        $this->assertDatabaseHas('tiket', [
            'id' => $ticket->id,
            'status' => 'selesai',
        ]);

        $otherTechnician = User::factory()->create(['role' => 'teknisi']);
        Teknisi::create([
            'user_id' => $otherTechnician->id,
            'kode_teknisi' => 'TEK-API-002',
            'spesialisasi' => 'Perangkat',
            'status_aktif' => true,
        ]);

        $this->actingAs($otherTechnician)
            ->postJson('/api/v1/tickets/'.$ticket->id.'/transition', ['status' => 'ditutup'])
            ->assertForbidden()
            ->assertJsonPath('success', false);
    }

    public function test_admin_dashboard_loads_recent_tickets_from_the_api(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('tickets?per_page=5')
            ->assertSee('tickets-loading')
            ->assertSee('tickets-error');
    }

    private function createPelapor(): User
    {
        $user = User::factory()->create(['role' => 'pelapor']);

        Pelapor::create([
            'user_id' => $user->id,
            'divisi' => 'IT',
        ]);

        return $user;
    }

    private function createKategori(): KategoriTiket
    {
        return KategoriTiket::create([
            'kode_kategori' => 'KAT-'.strtoupper(fake()->unique()->lexify('???')),
            'nama_kategori' => 'Kategori '.fake()->unique()->word(),
        ]);
    }

    private function createTiket(
        Pelapor $pelapor,
        KategoriTiket $kategori,
        string $nomorTiket,
        string $status = 'open',
        ?Teknisi $teknisi = null,
    ): Tiket {
        return Tiket::create([
            'nomor_tiket' => $nomorTiket,
            'pelapor_id' => $pelapor->id,
            'kategori_id' => $kategori->id,
            'teknisi_id' => $teknisi?->id,
            'judul' => 'Gangguan layanan',
            'deskripsi' => 'Layanan perlu diperiksa.',
            'prioritas' => 'sedang',
            'status' => $status,
        ]);
    }
}
