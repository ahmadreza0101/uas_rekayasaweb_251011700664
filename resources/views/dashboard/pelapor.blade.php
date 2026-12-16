<x-app-layout>
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">Dashboard Pelapor</h2>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-secondary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Tiket Pending</h5>
                    <p class="card-text fs-2">{{ $tiketPending }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Tiket Diproses</h5>
                    <p class="card-text fs-2">{{ $tiketProses }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Tiket Selesai</h5>
                    <p class="card-text fs-2">{{ $tiketSelesai }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Tiket Saya</h5>
                    <a href="{{ route('tiket.create') }}" class="btn btn-primary btn-sm">Buat Tiket Baru</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No. Tiket</th>
                                    <th>Judul</th>
                                    <th>Teknisi</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tiketSaya as $tiket)
                                    <tr>
                                        <td>{{ $tiket->nomor_tiket }}</td>
                                        <td>{{ $tiket->judul }}</td>
                                        <td>{{ $tiket->teknisi->user->name ?? '-' }}</td>
                                        <td>{{ $tiket->kategori->nama_kategori ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $tiket->status === 'selesai' ? 'success' : ($tiket->status === 'proses' ? 'warning' : 'secondary') }}">
                                                {{ $tiket->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Belum ada tiket yang dibuat</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
