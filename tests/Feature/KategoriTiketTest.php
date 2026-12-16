<?php

namespace Tests\Feature;

use App\Models\KategoriTiket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KategoriTiketTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_search_and_update_categories_using_existing_columns(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->get(route('admin.kategori.create'))
            ->assertOk()
            ->assertSee('kode_kategori');

        $categoryData = [
            'kode_kategori' => 'KAT-NET',
            'nama_kategori' => 'Jaringan',
            'deskripsi' => 'Masalah jaringan.',
        ];

        $this->post(route('admin.kategori.store'), $categoryData)
            ->assertRedirect(route('admin.kategori.index'));

        $this->assertDatabaseHas('kategori_tiket', $categoryData);

        $this->get(route('admin.kategori.index', ['search' => 'KAT-NET']))
            ->assertOk()
            ->assertSee('Jaringan');

        $kategori = KategoriTiket::where('kode_kategori', 'KAT-NET')->firstOrFail();

        $this->get(route('admin.kategori.edit', $kategori))
            ->assertOk()
            ->assertSee('Jaringan');

        $this->get(route('admin.kategori.show', $kategori))
            ->assertOk()
            ->assertSee('KAT-NET');

        $this->put(route('admin.kategori.update', $kategori), [
            'kode_kategori' => 'KAT-NET',
            'nama_kategori' => 'Jaringan & Internet',
            'deskripsi' => 'Gangguan koneksi.',
        ])->assertRedirect(route('admin.kategori.index'));

        $this->assertDatabaseHas('kategori_tiket', [
            'id' => $kategori->id,
            'kode_kategori' => 'KAT-NET',
            'nama_kategori' => 'Jaringan & Internet',
        ]);
    }

    public function test_ticket_category_validation_uses_the_existing_category_table(): void
    {
        $kategori = KategoriTiket::create([
            'kode_kategori' => 'KAT-HW',
            'nama_kategori' => 'Perangkat Keras',
            'deskripsi' => null,
        ]);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->post(route('tiket.store'), [
                'judul' => 'Printer bermasalah',
                'deskripsi' => 'Printer tidak dapat mencetak.',
                'kategori_id' => $kategori->id,
                'prioritas' => 'sedang',
            ])
            ->assertForbidden();
    }
}
