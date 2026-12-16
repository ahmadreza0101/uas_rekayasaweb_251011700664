<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Teknisi</h2>
        <a href="{{ route('admin.teknisi.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.teknisi.update', $teknisi->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Nama</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $teknisi->user->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $teknisi->user->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="kode_teknisi" class="form-label">Kode Teknisi</label>
                    <input type="text" class="form-control @error('kode_teknisi') is-invalid @enderror" id="kode_teknisi" name="kode_teknisi" value="{{ old('kode_teknisi', $teknisi->kode_teknisi) }}" required>
                    @error('kode_teknisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="spesialisasi" class="form-label">Spesialisasi</label>
                    <input type="text" class="form-control @error('spesialisasi') is-invalid @enderror" id="spesialisasi" name="spesialisasi" value="{{ old('spesialisasi', $teknisi->spesialisasi) }}">
                    @error('spesialisasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input @error('status_aktif') is-invalid @enderror" id="status_aktif" name="status_aktif" value="1" {{ old('status_aktif', $teknisi->status_aktif) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status_aktif">Status Aktif</label>
                    @error('status_aktif')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</x-app-layout>
