<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Detail Tiket</h2>
        <a href="{{ route('tiket.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">No. Tiket</th>
                            <td>{{ $tiket->nomor_tiket }}</td>
                        </tr>
                        <tr>
                            <th>Judul</th>
                            <td>{{ $tiket->judul }}</td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>{{ $tiket->kategori->nama_kategori ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Prioritas</th>
                            <td>
                                <span class="badge bg-{{ $tiket->prioritas === 'tinggi' ? 'danger' : ($tiket->prioritas === 'sedang' ? 'warning' : 'success') }}">
                                    {{ $tiket->prioritas }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge bg-{{ $tiket->status === 'selesai' ? 'success' : ($tiket->status === 'proses' ? 'warning' : 'secondary') }}">
                                    {{ $tiket->status }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Pelapor</th>
                            <td>{{ $tiket->pelapor->user->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Teknisi</th>
                            <td>{{ $tiket->teknisi->user->name ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <strong>Deskripsi:</strong>
                        <p>{{ $tiket->deskripsi }}</p>
                    </div>
                    @if($tiket->lampiran)
                        <div class="mb-3">
                            <strong>Lampiran:</strong>
                            <br>
                            <a href="{{ route('tiket.lampiran', $tiket->id) }}" class="btn btn-sm btn-primary">Download Lampiran</a>
                            @if($lampiranIsImage)
                                <div class="mt-3">
                                    <img src="{{ route('tiket.lampiran.preview', $tiket->id) }}" alt="Lampiran gambar tiket {{ $tiket->nomor_tiket }}" class="img-fluid rounded border" style="max-height: 480px" loading="lazy">
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-3">
                @if(auth()->user()->role === 'teknisi')
                    <form action="{{ route('teknisi.tiket.status', $tiket->id) }}" method="POST" class="d-flex align-items-end gap-2">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label for="status" class="form-label">Ubah Status</label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="open" {{ old('status', $tiket->status) === 'open' ? 'selected' : '' }}>Pending</option>
                                <option value="proses" {{ old('status', $tiket->status) === 'proses' ? 'selected' : '' }}>Proses</option>
                                <option value="selesai" {{ old('status', $tiket->status) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="ditutup" {{ old('status', $tiket->status) === 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan Status</button>
                    </form>
                @else
                    <a href="{{ route('tiket.edit', $tiket->id) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('tiket.destroy', $tiket->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus tiket ini?')">Hapus</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Komentar</h5>
        </div>
        <div class="card-body">
            @forelse($tiket->komentar as $komentar)
                <div class="border-bottom pb-3 mb-3">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $komentar->user->name }}</strong>
                        <small class="text-muted">{{ $komentar->created_at->format('d M Y H:i') }}</small>
                    </div>
                    <p class="mb-0 mt-2">{{ $komentar->isi_komentar }}</p>
                </div>
            @empty
                <p class="text-muted">Belum ada komentar.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
