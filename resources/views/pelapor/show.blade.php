<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Detail Pelapor</h2>
        <a href="{{ route('admin.pelapor.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Nama</th>
                            <td>{{ $pelapor->user->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $pelapor->user->email }}</td>
                        </tr>
                        <tr>
                            <th>Divisi</th>
                            <td>{{ $pelapor->divisi ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>No. Telepon</th>
                            <td>{{ $pelapor->no_telepon ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="mt-3">
                <a href="{{ route('admin.pelapor.edit', $pelapor->id) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('admin.pelapor.destroy', $pelapor->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pelapor ini?')">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
