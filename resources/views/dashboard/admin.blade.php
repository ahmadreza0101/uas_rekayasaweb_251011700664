<x-app-layout>
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">Dashboard Admin</h2>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Tiket</h5>
                    <p class="card-text fs-2">{{ $totalTiket }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Teknisi</h5>
                    <p class="card-text fs-2">{{ $totalTeknisi }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Pelapor</h5>
                    <p class="card-text fs-2">{{ $totalPelapor }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Kategori</h5>
                    <p class="card-text fs-2">{{ $totalKategori }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Tiket Terbaru</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No. Tiket</th>
                                    <th>Judul</th>
                                    <th>Pelapor</th>
                                    <th>Teknisi</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tiketTerbaru as $tiket)
                                    <tr>
                                        <td>{{ $tiket->nomor_tiket }}</td>
                                        <td>{{ $tiket->judul }}</td>
                                        <td>{{ $tiket->pelapor->user->name ?? '-' }}</td>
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
                                        <td colspan="6" class="text-center">Tidak ada data tiket</td>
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
