<?php

namespace Tests\Feature;

use App\Models\KategoriTiket;
use App\Models\Pelapor;
use App\Models\Teknisi;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminResourceRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelapor_crud_redirects_to_the_admin_resource(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->post(route('admin.pelapor.store'), [
            'name' => 'Pelapor Uji',
            'email' => 'pelapor-uji@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'divisi' => 'IT',
            'no_telepon' => '08123456789',
        ])->assertRedirect(route('admin.pelapor.index'));

        $pelapor = Pelapor::with('user')->firstOrFail();

        $this->put(route('admin.pelapor.update', $pelapor), [
            'name' => 'Pelapor Diperbarui',
            'email' => $pelapor->user->email,
            'divisi' => 'Operasional',
            'no_telepon' => '08123456789',
        ])->assertRedirect(route('admin.pelapor.index'));

        $this->delete(route('admin.pelapor.destroy', $pelapor))
            ->assertRedirect(route('admin.pelapor.index'));
    }

    public function test_teknisi_crud_redirects_to_the_admin_resource(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->post(route('admin.teknisi.store'), [
            'name' => 'Teknisi Uji',
            'email' => 'teknisi-uji@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'kode_teknisi' => 'TEK-UJI',
            'spesialisasi' => 'Jaringan',
            'status_aktif' => true,
        ])->assertRedirect(route('admin.teknisi.index'));

        $teknisi = Teknisi::with('user')->firstOrFail();

        $this->put(route('admin.teknisi.update', $teknisi), [
            'name' => 'Teknisi Diperbarui',
            'email' => $teknisi->user->email,
            'kode_teknisi' => $teknisi->kode_teknisi,
            'spesialisasi' => 'Perangkat',
            'status_aktif' => true,
        ])->assertRedirect(route('admin.teknisi.index'));

        $this->delete(route('admin.teknisi.destroy', $teknisi))
            ->assertRedirect(route('admin.teknisi.index'));
    }

    public function test_pelapor_dashboard_loads_technician_users_without_n_plus_one_queries(): void
    {
        $pelaporUser = User::factory()->create(['role' => 'pelapor']);
        $pelapor = Pelapor::create([
            'user_id' => $pelaporUser->id,
            'divisi' => 'IT',
        ]);
        $kategori = KategoriTiket::create([
            'kode_kategori' => 'KAT-NPLUS',
            'nama_kategori' => 'N+1',
        ]);

        foreach (range(1, 2) as $number) {
            $teknisiUser = User::factory()->create(['role' => 'teknisi']);
            $teknisi = Teknisi::create([
                'user_id' => $teknisiUser->id,
                'kode_teknisi' => 'TEK-NPLUS-'.$number,
                'spesialisasi' => 'Jaringan',
                'status_aktif' => true,
            ]);

            Tiket::create([
                'nomor_tiket' => 'TKT-NPLUS-00'.$number,
                'pelapor_id' => $pelapor->id,
                'kategori_id' => $kategori->id,
                'teknisi_id' => $teknisi->id,
                'judul' => 'Tiket '.$number,
                'deskripsi' => 'Deskripsi tiket.',
                'prioritas' => 'sedang',
                'status' => 'open',
            ]);
        }

        $userQueries = 0;
        DB::listen(function (QueryExecuted $query) use (&$userQueries): void {
            if (
                str_starts_with(strtolower(ltrim($query->sql)), 'select')
                && str_contains(strtolower($query->sql), 'from "users"')
            ) {
                $userQueries++;
            }
        });

        $this->actingAs($pelaporUser)
            ->get(route('pelapor.dashboard'))
            ->assertOk();

        $this->assertSame(1, $userQueries);
    }
}
