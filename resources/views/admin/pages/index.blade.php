@extends('admin.layouts.index')

@section('title', 'Dashboard Admin')

@section('style')
    <style>
        body.poly-admin-dashboard {
            --bs-primary: #1c3879;
            --bs-primary-rgb: 28, 56, 121;
            --bs-body-bg: #fbfaf7;
            --bs-body-color: #242a36;
            --bs-border-color: #ece8df;
            background: #fbfaf7 !important;
            color: #242a36 !important;
        }

        body.poly-admin-dashboard .layout-page,
        body.poly-admin-dashboard .content-wrapper {
            background: #fbfaf7 !important;
            color: #242a36;
        }

        body.poly-admin-dashboard .layout-menu {
            border-right: 1px solid #ece8df;
            background: #fff !important;
        }

        body.poly-admin-dashboard .menu-header-text {
            color: #b68b43 !important;
        }

        body.poly-admin-dashboard .menu-item .menu-link {
            color: #687080 !important;
        }

        body.poly-admin-dashboard .menu-item:not(.active) .menu-link:hover {
            background: #f3f0e8 !important;
            color: #1c3879 !important;
        }

        body.poly-admin-dashboard .menu-item.active > .menu-link {
            background: #1c3879 !important;
            color: #fff !important;
        }

        body.poly-admin-dashboard .menu-item.active > .menu-link .menu-icon {
            color: #fff !important;
        }

        body.poly-admin-dashboard #layout-navbar,
        body.poly-admin-dashboard .content-footer {
            border-color: #ece8df !important;
            background: #fff !important;
            color: #242a36;
        }

        body.poly-admin-dashboard .btn-primary {
            --bs-btn-bg: #1c3879;
            --bs-btn-border-color: #1c3879;
            --bs-btn-hover-bg: #152b5e;
            --bs-btn-hover-border-color: #152b5e;
            --bs-btn-active-bg: #152b5e;
            --bs-btn-active-border-color: #152b5e;
            --bs-btn-focus-shadow-rgb: 28, 56, 121;
        }

        body.poly-admin-dashboard .btn-outline-primary {
            --bs-btn-color: #1c3879;
            --bs-btn-border-color: #1c3879;
            --bs-btn-hover-bg: #1c3879;
            --bs-btn-hover-border-color: #1c3879;
            --bs-btn-active-bg: #1c3879;
            --bs-btn-active-border-color: #1c3879;
            --bs-btn-focus-shadow-rgb: 28, 56, 121;
        }

        body.poly-admin-dashboard .text-primary,
        body.poly-admin-dashboard a:not(.btn) {
            color: #1c3879;
        }

        body.poly-admin-dashboard a:not(.btn):hover {
            color: #b68b43;
        }

        body.poly-admin-dashboard .form-control:focus {
            border-color: #b68b43;
            box-shadow: 0 0 0 .2rem rgba(182, 139, 67, .18);
        }

        body.poly-admin-dashboard .pagination .page-link {
            border-color: #ece8df !important;
            color: #1c3879 !important;
        }

        body.poly-admin-dashboard .pagination .page-item.active .page-link {
            border-color: #1c3879 !important;
            background: #1c3879 !important;
            color: #fff !important;
        }

        .admin-dashboard {
            --poly-blue: #1c3879;
            --poly-gold: #b68b43;
            --poly-ink: #242a36;
            --poly-muted: #687080;
            --poly-line: #ece8df;
            --poly-soft: #f3f0e8;
        }

        .admin-dashboard .dashboard-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.5rem 1.75rem;
            margin-bottom: 1.5rem;
            border: 1px solid var(--poly-line);
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 .25rem 1rem rgba(35, 44, 64, .03);
        }

        .admin-dashboard .dashboard-kicker {
            margin: 0 0 .35rem;
            color: var(--poly-gold);
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .admin-dashboard h1,
        .admin-dashboard h2 {
            font-family: 'Jost', sans-serif;
            color: var(--poly-blue);
            font-weight: 700;
        }

        .admin-dashboard .dashboard-card {
            height: 100%;
            border: 1px solid var(--poly-line);
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 .35rem 1.2rem rgba(35, 44, 64, .04);
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .admin-dashboard .dashboard-card:hover {
            border-color: #cbd4e4;
        }

        .admin-dashboard .dashboard-card .card-body {
            padding: 1.35rem;
        }

        .admin-dashboard .dashboard-stat-label {
            margin: 0 0 .35rem;
            color: var(--poly-muted);
            font-size: .85rem;
            font-weight: 500;
        }

        .admin-dashboard .dashboard-stat-value {
            margin: 0;
            font-family: 'Jost', sans-serif;
            color: var(--poly-blue);
            font-size: 1.65rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .admin-dashboard .dashboard-stat-note {
            margin: .45rem 0 0;
            color: var(--poly-muted);
            font-size: .8rem;
        }

        .admin-dashboard .dashboard-icon {
            display: grid;
            width: 2.75rem;
            height: 2.75rem;
            flex: 0 0 2.75rem;
            place-items: center;
            border-radius: .75rem;
            background: var(--poly-soft);
            color: var(--poly-gold);
            font-size: 1.35rem;
        }

        .admin-dashboard .dashboard-pill {
            display: inline-flex;
            align-items: center;
            padding: .25rem .65rem;
            border-radius: 2rem;
            background: var(--poly-soft);
            color: #71644e;
            font-size: .75rem;
            font-weight: 600;
        }

        .admin-dashboard .table thead th {
            color: var(--poly-muted);
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .04em;
            text-transform: uppercase;
            border-bottom: 1px solid var(--poly-line);
        }

        .admin-dashboard .table thead {
            background: #fbfaf7;
        }

        .admin-dashboard .table td {
            vertical-align: middle;
            border-color: var(--poly-line);
        }

        .admin-dashboard .nav-pills .nav-link {
            border-radius: .6rem;
            color: var(--poly-blue);
            font-weight: 600;
        }

        .admin-dashboard .nav-pills .nav-link.active {
            background: var(--poly-blue);
            color: #fff;
        }

        .admin-dashboard .nav-pills .nav-link:not(.active):hover {
            background: var(--poly-soft);
            color: var(--poly-gold);
        }

        .admin-dashboard .badge-status {
            display: inline-flex;
            align-items: center;
            padding: .35em .65em;
            font-size: .75rem;
            font-weight: 600;
            border-radius: .375rem;
        }

        .admin-dashboard .badge-status-paid {
            background-color: rgba(40, 199, 111, .12);
            color: #28c76f;
        }

        .admin-dashboard .badge-status-unpaid {
            background-color: rgba(255, 159, 67, .12);
            color: #ff9f43;
        }

        @media (max-width: 767.98px) {
            .admin-dashboard .dashboard-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
@endsection

@section('content')
    <main class="admin-dashboard">
        <header class="dashboard-heading">
            <div>
                <p class="dashboard-kicker">PolyThrift · Admin</p>
                <h1 class="h3 mb-1">Ringkasan platform</h1>
                <p class="text-muted mb-0">Pantau toko, produk aktif, transaksi, dan pendapatan komisi.</p>
            </div>
            <a href="{{ route('admin.store.index') }}" class="btn btn-outline-primary">
                <i class="ti ti-building-store me-1"></i> Kelola toko
            </a>
        </header>

        <section class="row g-3 mb-4" aria-label="Statistik platform">
            <div class="col-6 col-xl-2">
                <article class="card dashboard-card">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="dashboard-icon"><i class="ti ti-building-store"></i></span>
                        <div>
                            <p class="dashboard-stat-label">Total toko</p>
                            <p class="dashboard-stat-value">{{ number_format($countseller, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </article>
            </div>
            <div class="col-6 col-xl-2">
                <article class="card dashboard-card">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="dashboard-icon"><i class="ti ti-shirt"></i></span>
                        <div>
                            <p class="dashboard-stat-label">Produk aktif</p>
                            <p class="dashboard-stat-value">{{ number_format($countproduct, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </article>
            </div>
            <div class="col-6 col-xl-2">
                <article class="card dashboard-card">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="dashboard-icon"><i class="ti ti-receipt"></i></span>
                        <div>
                            <p class="dashboard-stat-label">Transaksi dibayar</p>
                            <p class="dashboard-stat-value">{{ number_format($transactionCount, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </article>
            </div>
            <div class="col-6 col-xl-2">
                <article class="card dashboard-card">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="dashboard-icon"><i class="ti ti-cash"></i></span>
                        <div>
                            <p class="dashboard-stat-label">GMV dibayar</p>
                            <p class="dashboard-stat-value">Rp{{ number_format($transactionTotal, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </article>
            </div>
            <div class="col-6 col-xl-2">
                <article class="card dashboard-card">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="dashboard-icon"><i class="ti ti-chart-arrows-vertical"></i></span>
                        <div>
                            <p class="dashboard-stat-label">Komisi terealisasi</p>
                            <p class="dashboard-stat-value">Rp{{ number_format($netIncome, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </article>
            </div>
            <div class="col-6 col-xl-2">
                <article class="card dashboard-card">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="dashboard-icon"><i class="ti ti-users"></i></span>
                        <div>
                            <p class="dashboard-stat-label">Total pengguna</p>
                            <p class="dashboard-stat-value">{{ number_format($countuser, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <section class="card dashboard-card mb-4">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                    <div>
                        <p class="dashboard-kicker">Performa transaksi selesai</p>
                        <h2 class="h5 mb-0">GMV dan komisi platform</h2>
                    </div>
                    <ul class="nav nav-pills" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" type="button" data-bs-toggle="tab"
                                data-bs-target="#daily-income" role="tab">Harian</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" type="button" data-bs-toggle="tab"
                                data-bs-target="#monthly-income" role="tab">Bulanan</button>
                        </li>
                    </ul>
                </div>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="daily-income" role="tabpanel">
                        <canvas id="penjualan-harian" height="220" aria-label="Grafik harian GMV dan komisi"></canvas>
                    </div>
                    <div class="tab-pane fade" id="monthly-income" role="tabpanel">
                        <canvas id="penjualan-bulanan" height="220" aria-label="Grafik bulanan GMV dan komisi"></canvas>
                    </div>
                </div>
            </div>
        </section>

        <section class="card dashboard-card">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <p class="dashboard-kicker">Laporan global</p>
                        <h2 class="h5 mb-0">Transaksi terbaru</h2>
                    </div>
                    <a href="{{ route('admin.transaction.index') }}" class="btn btn-sm btn-outline-primary">
                        Lihat riwayat
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Referensi</th>
                                <th>Pembeli</th>
                                <th>Status pembayaran</th>
                                <th>Status pesanan</th>
                                <th>Total</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->reference_id }}</td>
                                    <td>{{ $transaction->user?->name ?? 'Pembeli' }}</td>
                                    <td>{{ $transaction->status }}</td>
                                    <td>{{ ucfirst($transaction->delivery_status) }}</td>
                                    <td>Rp{{ number_format($transaction->total, 0, ',', '.') }}</td>
                                    <td>{{ $transaction->created_at?->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-4 text-center text-muted">
                                        Belum ada transaksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $transactions->links() }}</div>
            </div>
        </section>

        <section class="mt-4">
            <div class="card dashboard-card">
                <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <p class="dashboard-kicker">Pengaturan platform</p>
                        <h2 class="h6 mb-1">Biaya admin saat ini</h2>
                        <p class="text-muted mb-0">Rp{{ number_format($biayaAdmin, 0, ',', '.') }} per transaksi</p>
                    </div>
                    @if ($biaya->isNotEmpty())
                        <button class="btn btn-primary" type="button" data-bs-toggle="modal"
                            data-bs-target="#admin-fee-modal">Atur biaya</button>
                    @endif
                </div>
            </div>
        </section>

        @if ($biaya->isNotEmpty())
            @php($adminfee = $biaya->first())
            <div class="modal fade" id="admin-fee-modal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form class="modal-content" action="{{ route('admin.adminfee.update', $adminfee->id) }}"
                        method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h2 class="modal-title fs-5">Atur biaya admin</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <label for="biaya-admin" class="form-label">Biaya per transaksi (Rp)</label>
                            <input id="biaya-admin" type="number" min="0" name="biaya_admin"
                                class="form-control @error('biaya_admin') is-invalid @enderror"
                                value="{{ old('biaya_admin', $adminfee->biaya_admin) }}" required>
                            @error('biaya_admin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </main>
@endsection

@section('scripts')
    <script src="{{ asset('template-assets/admin/assets/vendor/libs/chartjs/chartjs.js') }}"></script>
@endsection

@section('js')
    <script>
        const chartColors = {
            blue: '#1c3879',
            gold: '#b68b43'
        };

        function createIncomeChart(canvasId, labels, grossData, commissionData) {
            const canvas = document.getElementById(canvasId);
            if (!canvas || typeof Chart === 'undefined') return;

            new Chart(canvas, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: 'GMV',
                        data: grossData,
                        borderColor: chartColors.blue,
                        backgroundColor: 'rgba(28, 56, 121, .08)',
                        borderWidth: 3,
                        fill: true,
                        tension: .3
                    }, {
                        label: 'Komisi',
                        data: commissionData,
                        borderColor: chartColors.gold,
                        backgroundColor: 'rgba(182, 139, 67, .08)',
                        borderWidth: 3,
                        fill: true,
                        tension: .3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        createIncomeChart(
            'penjualan-harian',
            @json($dailyLabels),
            @json($dailyGrossSales),
            @json($dailySales)
        );
        createIncomeChart(
            'penjualan-bulanan',
            @json($months),
            @json($monthlyGrossSales),
            @json($monthlyNetIncome)
        );
    </script>
@endsection
