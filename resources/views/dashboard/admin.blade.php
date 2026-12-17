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
                    <div id="tickets-error" class="alert alert-danger" role="alert" hidden></div>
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
                            <tbody id="tickets-table-body">
                                <tr id="tickets-loading">
                                    <td colspan="6" class="text-center">
                                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                        Memuat tiket terbaru...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        const ticketsEndpoint = @json(route('api.v1.tickets.index', ['per_page' => 5]));
        const ticketsBody = document.getElementById('tickets-table-body');
        const ticketsLoading = document.getElementById('tickets-loading');
        const ticketsError = document.getElementById('tickets-error');

        const renderTickets = (tickets) => {
            ticketsBody.replaceChildren();

            if (tickets.length === 0) {
                const row = document.createElement('tr');
                const cell = document.createElement('td');
                cell.colSpan = 6;
                cell.className = 'text-center';
                cell.textContent = 'Tidak ada data tiket';
                row.append(cell);
                ticketsBody.append(row);
                return;
            }

            tickets.forEach((ticket) => {
                const row = document.createElement('tr');
                const values = [
                    ticket.nomor_tiket,
                    ticket.judul,
                    ticket.pelapor?.nama ?? '-',
                    ticket.teknisi?.nama ?? '-',
                    ticket.kategori?.nama ?? '-'
                ];

                values.forEach((value) => {
                    const cell = document.createElement('td');
                    cell.textContent = value;
                    row.append(cell);
                });

                const statusCell = document.createElement('td');
                const badge = document.createElement('span');
                const statusClasses = {
                    open: 'secondary',
                    proses: 'warning',
                    selesai: 'success',
                    ditutup: 'dark'
                };
                badge.className = `badge bg-${statusClasses[ticket.status] ?? 'secondary'}`;
                badge.textContent = ticket.status;
                statusCell.append(badge);
                row.append(statusCell);
                ticketsBody.append(row);
            });
        };

        const loadTickets = async () => {
            ticketsError.hidden = true;

            try {
                const response = await fetch(ticketsEndpoint, {
                    headers: {
                        Accept: 'application/json'
                    },
                    credentials: 'same-origin'
                });
                const payload = await response.json();

                if (!response.ok || !payload.success) {
                    throw new Error(payload.message || 'Tiket terbaru gagal dimuat.');
                }

                renderTickets(payload.data);
            } catch (error) {
                ticketsError.textContent = error instanceof Error
                    ? error.message
                    : 'Tiket terbaru gagal dimuat.';
                ticketsError.hidden = false;
            } finally {
                ticketsLoading.hidden = true;
            }
        };

        loadTickets();
    </script>
</x-app-layout>
