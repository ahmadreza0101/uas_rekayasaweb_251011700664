<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Tiket</h2>
        <a href="{{ route('tiket.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('tiket.update', $tiket->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Tiket</label>
                    <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul', $tiket->judul) }}" required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="kategori_id" class="form-label">Kategori</label>
                    <select class="form-select @error('kategori_id') is-invalid @enderror" id="kategori_id" name="kategori_id" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($kategori as $kat)
                            <option value="{{ $kat->id }}" {{ old('kategori_id', $tiket->kategori_id) == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="5" required>{{ old('deskripsi', $tiket->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="prioritas" class="form-label">Prioritas</label>
                    <select class="form-select @error('prioritas') is-invalid @enderror" id="prioritas" name="prioritas" required>
                        <option value="">Pilih Prioritas</option>
                        <option value="rendah" {{ old('prioritas', $tiket->prioritas) === 'rendah' ? 'selected' : '' }}>Rendah</option>
                        <option value="sedang" {{ old('prioritas', $tiket->prioritas) === 'sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="tinggi" {{ old('prioritas', $tiket->prioritas) === 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                    </select>
                    @error('prioritas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="open" {{ old('status', $tiket->status) === 'open' ? 'selected' : '' }}>Pending</option>
                        <option value="proses" {{ old('status', $tiket->status) === 'proses' ? 'selected' : '' }}>Proses</option>
                        <option value="selesai" {{ old('status', $tiket->status) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="ditutup" {{ old('status', $tiket->status) === 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                @if(auth()->user()->role === 'admin')
                    <div class="mb-3">
                        <label for="teknisi_id" class="form-label">Teknisi</label>
                        <select class="form-select @error('teknisi_id') is-invalid @enderror" id="teknisi_id" name="teknisi_id">
                            <option value="">Pilih Teknisi</option>
                            @foreach($teknisi as $tek)
                                <option value="{{ $tek->id }}" {{ old('teknisi_id', $tiket->teknisi_id) == $tek->id ? 'selected' : '' }}>{{ $tek->user->name }} ({{ $tek->spesialisasi ?? '-' }})</option>
                            @endforeach
                        </select>
                        @error('teknisi_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endif

                <div class="mb-3">
                    <label for="lampiran" class="form-label">Lampiran (PDF, DOC, DOCX, JPG, JPEG, PNG - Max 5MB)</label>
                    <input type="file" class="form-control @error('lampiran') is-invalid @enderror" id="lampiran" name="lampiran" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    @if($tiket->lampiran)
                        <small class="text-muted">Lampiran saat ini: <a href="{{ route('tiket.lampiran', $tiket->id) }}">{{ basename($tiket->lampiran) }}</a></small>
                    @endif
                    @error('lampiran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</x-app-layout>
