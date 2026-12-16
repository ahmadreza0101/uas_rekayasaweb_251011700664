<?php

namespace App\Http\Controllers;

use App\Models\KategoriTiket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriTiketController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->get('search');
        $kategori = KategoriTiket::when($search, function ($query) use ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('kode_kategori', 'like', '%'.$search.'%')
                    ->orWhere('nama_kategori', 'like', '%'.$search.'%')
                    ->orWhere('deskripsi', 'like', '%'.$search.'%');
            });
        })->paginate(10)->withQueryString();

        return view('kategori.index', compact('kategori', 'search'));
    }

    public function create(): View
    {
        return view('kategori.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_kategori' => ['required', 'string', 'max:20', 'unique:kategori_tiket,kode_kategori'],
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategori_tiket,nama_kategori'],
            'deskripsi' => 'nullable|string',
        ]);

        KategoriTiket::create($validated);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori tiket berhasil ditambahkan');
    }

    public function show(string $id): View
    {
        $kategori = KategoriTiket::findOrFail($id);

        return view('kategori.show', compact('kategori'));
    }

    public function edit(string $id): View
    {
        $kategori = KategoriTiket::findOrFail($id);

        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $kategori = KategoriTiket::findOrFail($id);
        $validated = $request->validate([
            'kode_kategori' => ['required', 'string', 'max:20', Rule::unique('kategori_tiket', 'kode_kategori')->ignore($kategori->id)],
            'nama_kategori' => ['required', 'string', 'max:100', Rule::unique('kategori_tiket', 'nama_kategori')->ignore($kategori->id)],
            'deskripsi' => 'nullable|string',
        ]);

        $kategori->update($validated);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori tiket berhasil diperbarui');
    }

    public function destroy(string $id): RedirectResponse
    {
        $kategori = KategoriTiket::findOrFail($id);
        $kategori->delete();

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori tiket berhasil dihapus');
    }
}
