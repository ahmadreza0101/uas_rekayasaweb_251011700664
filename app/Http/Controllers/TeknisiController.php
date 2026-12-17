<?php

namespace App\Http\Controllers;

use App\Models\Teknisi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeknisiController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->get('search');
        $teknisi = Teknisi::with('user')
            ->when($search, function ($query) use ($search) {
                return $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                })->orWhere('kode_teknisi', 'like', '%'.$search.'%');
            })->paginate(10);

        return view('teknisi.index', compact('teknisi', 'search'));
    }

    public function create(): View
    {
        return view('teknisi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'kode_teknisi' => 'required|string|max:50|unique:teknisi',
            'spesialisasi' => 'nullable|string|max:255',
            'status_aktif' => 'boolean',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'teknisi',
        ]);

        Teknisi::create([
            'user_id' => $user->id,
            'kode_teknisi' => $request->kode_teknisi,
            'spesialisasi' => $request->spesialisasi,
            'status_aktif' => $request->status_aktif ?? true,
        ]);

        return redirect()->route('admin.teknisi.index')->with('success', 'Teknisi berhasil ditambahkan');
    }

    public function show(string $id): View
    {
        $teknisi = Teknisi::with('user')->findOrFail($id);

        return view('teknisi.show', compact('teknisi'));
    }

    public function edit(string $id): View
    {
        $teknisi = Teknisi::with('user')->findOrFail($id);

        return view('teknisi.edit', compact('teknisi'));
    }

    public function update(Request $request, string $id)
    {
        $teknisi = Teknisi::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($teknisi->user_id)],
            'kode_teknisi' => 'required|string|max:255|unique:teknisi,kode_teknisi,'.$id,
            'spesialisasi' => 'nullable|string|max:255',
            'status_aktif' => 'boolean',
        ]);

        $teknisi->update([
            'kode_teknisi' => $request->kode_teknisi,
            'spesialisasi' => $request->spesialisasi,
            'status_aktif' => $request->status_aktif ?? true,
        ]);

        $teknisi->user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.teknisi.index')->with('success', 'Teknisi berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $teknisi = Teknisi::findOrFail($id);
        $user = $teknisi->user;
        $teknisi->delete();
        $user->delete();

        return redirect()->route('admin.teknisi.index')->with('success', 'Teknisi berhasil dihapus');
    }
}
