<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Detail Teknisi</h2>
        <a href="{{ route('admin.teknisi.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Kode Teknisi</th>
                            <td>{{ $teknisi->kode_teknisi }}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>{{ $teknisi->user->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $teknisi->user->email }}</td>
                        </tr>
                        <tr>
                            <th>Spesialisasi</th>
                            <td>{{ $teknisi->spesialisasi ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge bg-{{ $teknisi->status_aktif ? 'success' : 'danger' }}">
                                    {{ $teknisi->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="mt-3">
                <a href="{{ route('admin.teknisi.edit', $teknisi->id) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('admin.teknisi.destroy', $teknisi->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus teknisi ini?')">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
