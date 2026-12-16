<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Daftar Teknisi</h2>
        <a href="{{ route('admin.teknisi.create') }}" class="btn btn-primary">Tambah Teknisi</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.teknisi.index') }}" class="mb-3">
                <div class="input-group">
                    <input type="text" class="form-control" name="search" placeholder="Cari teknisi..." value="{{ $search ?? '' }}">
                    <button type="submit" class="btn btn-outline-secondary">Cari</button>
                    @if($search ?? null)
                        <a href="{{ route('admin.teknisi.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Teknisi</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Spesialisasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teknisi as $item)
                            <tr>
                                <td>{{ $loop->iteration + ($teknisi->currentPage() - 1) * $teknisi->perPage() }}</td>
                                <td>{{ $item->kode_teknisi }}</td>
                                <td>{{ $item->user->name }}</td>
                                <td>{{ $item->user->email }}</td>
                                <td>{{ $item->spesialisasi ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ $item->status_aktif ? 'success' : 'danger' }}">
                                        {{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.teknisi.show', $item->id) }}" class="btn btn-sm btn-info">Lihat</a>
                                    <a href="{{ route('admin.teknisi.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.teknisi.destroy', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus teknisi ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data teknisi</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $teknisi->links() }}
        </div>
    </div>
</x-app-layout>
