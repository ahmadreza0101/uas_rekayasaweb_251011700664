<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Daftar Pelapor</h2>
        <a href="{{ route('admin.pelapor.create') }}" class="btn btn-primary">Tambah Pelapor</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.pelapor.index') }}" class="mb-3">
                <div class="input-group">
                    <input type="text" class="form-control" name="search" placeholder="Cari pelapor..." value="{{ $search ?? '' }}">
                    <button type="submit" class="btn btn-outline-secondary">Cari</button>
                    @if($search ?? null)
                        <a href="{{ route('admin.pelapor.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Divisi</th>
                            <th>No. Telepon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelapor as $item)
                            <tr>
                                <td>{{ $loop->iteration + ($pelapor->currentPage() - 1) * $pelapor->perPage() }}</td>
                                <td>{{ $item->user->name }}</td>
                                <td>{{ $item->user->email }}</td>
                                <td>{{ $item->divisi ?? '-' }}</td>
                                <td>{{ $item->no_telepon ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('admin.pelapor.show', $item->id) }}" class="btn btn-sm btn-info">Lihat</a>
                                    <a href="{{ route('admin.pelapor.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.pelapor.destroy', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pelapor ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data pelapor</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $pelapor->links() }}
        </div>
    </div>
</x-app-layout>
