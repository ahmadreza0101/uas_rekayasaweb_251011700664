<?php

namespace App\Http\Controllers;

use App\Models\Pelapor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PelaporController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->get('search');
        $pelapor = Pelapor::with('user')
            ->when($search, function ($query) use ($search) {
                return $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                })->orWhere('divisi', 'like', '%'.$search.'%');
            })->paginate(10);

        return view('pelapor.index', compact('pelapor', 'search'));
    }

    public function create(): View
    {
        return view('pelapor.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'divisi' => 'nullable|string|max:255',
            'no_telepon' => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pelapor',
        ]);

        Pelapor::create([
            'user_id' => $user->id,
            'divisi' => $request->divisi,
            'no_telepon' => $request->no_telepon,
        ]);

        return redirect()->route('admin.pelapor.index')->with('success', 'Pelapor berhasil ditambahkan');
    }

    public function show(string $id): View
    {
        $pelapor = Pelapor::with('user')->findOrFail($id);

        return view('pelapor.show', compact('pelapor'));
    }

    public function edit(string $id): View
    {
        $pelapor = Pelapor::with('user')->findOrFail($id);

        return view('pelapor.edit', compact('pelapor'));
    }

    public function update(Request $request, string $id)
    {
        $pelapor = Pelapor::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pelapor->user_id)],
            'divisi' => 'nullable|string|max:255',
            'no_telepon' => 'nullable|string|max:20',
        ]);

        $pelapor->update([
            'divisi' => $request->divisi,
            'no_telepon' => $request->no_telepon,
        ]);

        $pelapor->user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.pelapor.index')->with('success', 'Pelapor berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $pelapor = Pelapor::findOrFail($id);
        $user = $pelapor->user;
        $pelapor->delete();
        $user->delete();

        return redirect()->route('admin.pelapor.index')->with('success', 'Pelapor berhasil dihapus');
    }
}
