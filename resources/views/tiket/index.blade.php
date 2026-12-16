<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Daftar Tiket</h2>
        @if(auth()->user()->role === 'pelapor')
            <a href="{{ route('tiket.create') }}" class="btn btn-primary">Buat Tiket Baru</a>
        @endif
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('tiket.index') }}" class="mb-3">
                <div class="input-group">
                    <input type="text" class="form-control" name="search" placeholder="Cari tiket..." value="{{ $search ?? '' }}">
                    <button type="submit" class="btn btn-outline-secondary">Cari</button>
                    @if($search ?? null)
                        <a href="{{ route('tiket.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. Tiket</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Prioritas</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tiket as $item)
                            <tr>
                                <td>{{ $loop->iteration + ($tiket->currentPage() - 1) * $tiket->perPage() }}</td>
                                <td>{{ $item->nomor_tiket }}</td>
                                <td>{{ $item->judul }}</td>
                                <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ $item->prioritas === 'tinggi' ? 'danger' : ($item->prioritas === 'sedang' ? 'warning' : 'success') }}">
                                        {{ $item->prioritas }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $item->status === 'selesai' ? 'success' : ($item->status === 'proses' ? 'warning' : 'secondary') }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('tiket.show', $item->id) }}" class="btn btn-sm btn-info">Lihat</a>
                                    @if(auth()->user()->role !== 'teknisi')
                                        <a href="{{ route('tiket.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('tiket.destroy', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus tiket ini?')">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data tiket</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $tiket->links() }}
        </div>
    </div>
</x-app-layout>
