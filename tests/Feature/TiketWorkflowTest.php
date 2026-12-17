<?php

namespace Tests\Feature;

use App\Models\KategoriTiket;
use App\Models\KomentarTiket;
use App\Models\Pelapor;
use App\Models\Teknisi;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TiketWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_page_displays_comment_content(): void
    {
        $user = User::factory()->create(['role' => 'pelapor']);
        $pelapor = Pelapor::create([
            'user_id' => $user->id,
            'divisi' => 'IT',
        ]);
        $kategori = KategoriTiket::create([
            'kode_kategori' => 'KAT-COM',
            'nama_kategori' => 'Komentar',
        ]);
        $tiket = Tiket::create([
            'nomor_tiket' => 'TKT-COMMENT-001',
            'pelapor_id' => $pelapor->id,
            'kategori_id' => $kategori->id,
            'judul' => 'Gangguan jaringan',
            'deskripsi' => 'Koneksi terputus.',
            'prioritas' => 'sedang',
            'status' => 'open',
        ]);
        $comment = 'Sedang dilakukan pengecekan koneksi.';

        KomentarTiket::create([
            'tiket_id' => $tiket->id,
            'user_id' => $user->id,
            'isi_komentar' => $comment,
        ]);

        $this->actingAs($user)
            ->get(route('tiket.show', $tiket))
            ->assertOk()
            ->assertSeeText($comment);
    }

    public function test_reporter_can_view_an_image_attachment_on_the_ticket_page(): void
    {
        Storage::fake('local');

        $user = User::factory()->create(['role' => 'pelapor']);
        $pelapor = Pelapor::create([
            'user_id' => $user->id,
            'divisi' => 'IT',
        ]);
        $kategori = KategoriTiket::create([
            'kode_kategori' => 'KAT-NET',
            'nama_kategori' => 'Jaringan',
        ]);
        $lampiran = Storage::disk('local')->putFileAs(
            'lampiran',
            UploadedFile::fake()->image('screenshot.png'),
            'screenshot.png',
        );
        $tiket = Tiket::create([
            'nomor_tiket' => 'TKT-IMAGE-001',
            'pelapor_id' => $pelapor->id,
            'kategori_id' => $kategori->id,
            'judul' => 'Jaringan bermasalah',
            'deskripsi' => 'Tangkapan layar gangguan.',
            'prioritas' => 'sedang',
            'status' => 'open',
            'lampiran' => $lampiran,
        ]);

        $this->actingAs($user)
            ->get(route('tiket.show', $tiket))
            ->assertOk()
            ->assertSee(route('tiket.lampiran.preview', $tiket));

        $this->get(route('tiket.lampiran.preview', $tiket))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $otherUser = User::factory()->create(['role' => 'pelapor']);
        Pelapor::create([
            'user_id' => $otherUser->id,
            'divisi' => 'Operasional',
        ]);

        $this->actingAs($otherUser)
            ->get(route('tiket.lampiran.preview', $tiket))
            ->assertForbidden();
    }

    public function test_technician_can_update_status_only_for_tickets_assigned_to_them(): void
    {
        $pelaporUser = User::factory()->create(['role' => 'pelapor']);
        $pelapor = Pelapor::create([
            'user_id' => $pelaporUser->id,
            'divisi' => 'IT',
        ]);
        $kategori = KategoriTiket::create([
            'kode_kategori' => 'KAT-NET',
            'nama_kategori' => 'Jaringan',
        ]);
        $teknisiUser = User::factory()->create(['role' => 'teknisi']);
        $teknisi = Teknisi::create([
            'user_id' => $teknisiUser->id,
            'kode_teknisi' => 'TEK-001',
            'spesialisasi' => 'Jaringan',
            'status_aktif' => true,
        ]);
        $teknisiLain = Teknisi::create([
            'user_id' => User::factory()->create(['role' => 'teknisi'])->id,
            'kode_teknisi' => 'TEK-002',
            'spesialisasi' => 'Perangkat',
            'status_aktif' => true,
        ]);
        $tiketDitugaskan = Tiket::create([
            'nomor_tiket' => 'TKT-TECH-001',
            'pelapor_id' => $pelapor->id,
            'kategori_id' => $kategori->id,
            'teknisi_id' => $teknisi->id,
            'judul' => 'Jaringan bermasalah',
            'deskripsi' => 'Tidak dapat terhubung.',
            'prioritas' => 'sedang',
            'status' => 'open',
        ]);
        $tiketMilikTeknisiLain = Tiket::create([
            'nomor_tiket' => 'TKT-TECH-002',
            'pelapor_id' => $pelapor->id,
            'kategori_id' => $kategori->id,
            'teknisi_id' => $teknisiLain->id,
            'judul' => 'Perangkat bermasalah',
            'deskripsi' => 'Perangkat tidak menyala.',
            'prioritas' => 'sedang',
            'status' => 'open',
        ]);

        $this->actingAs($teknisiUser)
            ->get(route('tiket.show', $tiketDitugaskan))
            ->assertOk()
            ->assertSee(route('teknisi.tiket.status', $tiketDitugaskan));

        $this->patch(route('teknisi.tiket.status', $tiketDitugaskan), [
            'status' => 'proses',
        ])->assertRedirect(route('tiket.show', $tiketDitugaskan));

        $this->assertDatabaseHas('tiket', [
            'id' => $tiketDitugaskan->id,
            'status' => 'proses',
        ]);

        $this->patch(route('teknisi.tiket.status', $tiketMilikTeknisiLain), [
            'status' => 'selesai',
        ])->assertNotFound();

        $this->get(route('tiket.edit', $tiketDitugaskan))
            ->assertForbidden();
    }
}
