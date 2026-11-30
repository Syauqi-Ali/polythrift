@extends('admin.layouts.index')

@section('title', 'Penghasilan')

@push('style')
  <style>
    .modal-content {
      max-width: 50rem;
      width: 100%;
    }

    .review-form {
      width: 100%;
    }

    .modal-header {
      padding: 1rem 1.5rem;
    }

    .product-info {
      padding: 2rem;
    }

    .product-info-img {
      margin-bottom: 1.5rem;
    }

    .product-info-content h5 {
      font-size: 1.5rem;
      margin-bottom: 1rem;
      font-weight: bold;
      color: #000;
    }

    .price .new-price {
      font-size: 1rem;
      color: blue;
    }

    .product-details th,
    .product-details td {
      padding: 0.5rem 1rem;
    }

    .product-details th {
      text-align: left;
      width: 60%;
      font-weight: 600;
      padding: 10px;
      color: rgba(0, 0, 0, 0.4);
    }

    .product-info-content .product-details .inner-text {
      color: #1c3879;
    }

    .product-details td {
      text-align: left;
      width: 75%;
    }

    .product-details hr {
      margin: 1.5rem 0;
    }

    .product-info-img .product-top .slider-top-img img {
      width: 100%;
      height: 100%;
      object-fit: cover !important;
      border: 1px solid rgba(126, 163, 219, 0.4);
      border-radius: 1rem;
    }


    .product-info-img .product-top .slider-top-img {
      width: 21rem;
      height: 25.5rem;
    }

    .inner-status {
      background: rgba(110, 109, 121, 0.10);
      color: rgba(0, 0, 0, .87);
      font-size: 0.8rem;
      font-weight: 400;
      margin: 0;
      padding: 0.47rem;
      text-transform: capitalize;
    }

    .income-filter {
      width: auto;
    }

    .income-filter .income-date {
      width: 150px;
      min-width: 150px;
    }

    .income-filter .income-search {
      width: 220px;
      min-width: 220px;
    }

    @media (max-width: 767.98px) {
      .income-filter {
        width: 100%;
        flex-wrap: wrap;
      }

      .income-filter .income-date,
      .income-filter .income-search {
        width: 100%;
        min-width: 0;
      }

      .income-filter .income-actions {
        width: 100%;
        display: flex;
        gap: .5rem;
      }

      .income-filter .income-actions .btn {
        flex: 1;
      }
    }
  </style>
@endpush

@section('content')
  <section class="mb-4">
    <div class="card">
      <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h5 class="mb-0">Data Penghasilan</h5>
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
      <div class="card-body">
        <div class="tab-content">
          <div class="tab-pane fade show active" id="daily-income" role="tabpanel">
            <canvas id="penjualan-harian" height="100"></canvas>
          </div>
          <div class="tab-pane fade" id="monthly-income" role="tabpanel">
            <canvas id="penjualan-bulanan" height="100"></canvas>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body d-flex align-items-center">
          <div class="avatar me-3"><span class="avatar-initial rounded bg-label-primary"><i class="fas fa-box"></i></span></div>
          <div><small class="text-muted d-block">Total Transaksi</small><h5 class="mb-0">{{ $transactionTotal }}</h5></div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body d-flex align-items-center">
          <div class="avatar me-3"><span class="avatar-initial rounded bg-label-primary"><i class="fas fa-coins"></i></span></div>
          <div><small class="text-muted d-block">Transaksi Bersih</small><h5 class="mb-0">{{ $netIncome }}</h5></div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body d-flex align-items-center">
          <div class="avatar me-3"><span class="avatar-initial rounded bg-label-primary"><i class="fas fa-wallet"></i></span></div>
          <div><small class="text-muted d-block">Saldo Admin</small><h5 class="mb-0">{{ $accountBalance }}</h5></div>
        </div>
      </div>
    </div>
  </section>

  <div class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
      <h5 class="mb-0">Daftar Penghasilan</h5>
      <form method="GET" action="{{ route('admin.income.index') }}" class="d-flex align-items-center gap-2 income-filter">
        <input type="date" name="dateBefore" value="{{ request('dateBefore') }}"
          class="form-control income-date" aria-label="Tanggal awal">
        <input type="date" name="dateAfter" value="{{ request('dateAfter') }}"
          class="form-control income-date" aria-label="Tanggal akhir">
        <input type="search" name="search" value="{{ request('search') }}"
          class="form-control income-search" placeholder="Cari transaksi...">
        <div class="income-actions d-flex gap-2 flex-shrink-0">
          @if (request()->hasAny(['dateBefore', 'dateAfter', 'search']))
            <a href="{{ route('admin.income.index') }}" class="btn btn-light">Reset</a>
          @endif
          <button type="submit" class="btn" style="background:#7367f0;color:#fff">Cari</button>
        </div>
      </form>
    </div>

    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead class="table-light">
            <tr>
              <th>NO.</th>
              <th>NO. TRANSAKSI</th>
              <th>PEMBELI</th>
              <th>PENJUAL</th>
              <th>TANGGAL KEDALUWARSANYA</th>
              <th>TANGGAL DIBAYAR</th>
              <th class="text-center">STATUS</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($transactions as $item)
              @php
                $statusLabels = [
                  'UNPAID' => ['Belum Bayar', 'danger'],
                  'PAID' => ['Sudah Bayar', 'success'],
                  'EXPIRED' => ['Pembayaran Kedaluwarsa', 'danger'],
                  'REFUND' => ['Produk Dikembalikan', 'warning'],
                  'FAILED' => ['Pembayaran Gagal', 'danger'],
                ];
                [$statusLabel, $statusColor] = $statusLabels[$item->status] ?? [$item->status, 'secondary'];
              @endphp
              <tr>
                <td>{{ $transactions->firstItem() + $loop->index }}</td>
                <td class="fw-semibold">{{ $item->reference_id ?: $item->transaction_id }}</td>
                <td>{{ $item->user?->name ?: '-' }}</td>
                <td>{{ $item->userstore?->name ?: '-' }}</td>
                <td>{{ $item->expired_at?->translatedFormat('d F Y') ?: '-' }}</td>
                <td>{{ $item->paid_at?->translatedFormat('d F Y') ?: '-' }}</td>
                <td class="text-center"><span class="badge text-bg-{{ $statusColor }}">{{ $statusLabel }}</span></td>
              </tr>
            @empty
              <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data penghasilan.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($transactions->hasPages())
        <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
          <small class="text-muted">Menampilkan {{ $transactions->firstItem() }} sampai {{ $transactions->lastItem() }} dari {{ $transactions->total() }} hasil</small>
          <nav>{{ $transactions->onEachSide(1)->links('pagination::bootstrap-5') }}</nav>
        </div>
      @else
        <div class="mt-3"><small class="text-muted">Menampilkan {{ $transactions->count() }} dari {{ $transactions->total() }} hasil</small></div>
      @endif
    </div>
  </div>
@endsection

@push('js')
  <script src="{{ asset('additional-assets/chart.js-4.4.3/chart.umd.js') }}"></script>

  <script>
    const ctxBulanan = document.getElementById('penjualan-bulanan').getContext('2d');
    const gradientBulanan = ctxBulanan.createLinearGradient(0, 0, 0, 250);
    gradientBulanan.addColorStop(0, 'rgba(25, 56, 121, 0.25)');
    gradientBulanan.addColorStop(1, 'rgba(25, 56, 121, 0.0)');

    const labels = [
      @foreach ($months as $month)
        '{{ $month }}',
      @endforeach
    ];

    const dataBulanan = {
      labels: labels,
      datasets: [{
        label: 'Penghasilan Kotor per Bulan',
        data: @json($monthlyGrossSales),
        backgroundColor: gradientBulanan,
        borderColor: 'rgba(25, 56, 121, 1)',
        borderWidth: 3,
        pointBackgroundColor: 'rgba(25, 56, 121, 1)',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        pointRadius: 5,
        fill: true
      }, {
        label: 'Penghasilan Bersih per Bulan',
        data: @json($monthlyNetIncome),
        backgroundColor: 'rgb(222, 255, 249)',
        borderColor: 'rgb(136, 215, 219)',
        borderWidth: 3,
        pointBackgroundColor: 'rgb(136, 215, 219)',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        pointRadius: 5,
        fill: true
      }]
    };

    new Chart(ctxBulanan, {
      type: 'line',
      data: dataBulanan,
      options: {
        responsive: true,
        scales: {
          y: { beginAtZero: true, grid: { display: false }, ticks: { display: false }, border: { display: false } },
          x: { grid: { display: false }, ticks: { display: false }, border: { display: false } }
        },
        plugins: { legend: { display: true }, tooltip: { enabled: true } }
      }
    });
  </script>

  @php
    $currentDate = new DateTime();
    $daysInMonth = $currentDate->format('t');
    $dates = [];
    for ($i = 1; $i <= $daysInMonth; $i++) {
      $dates[] = $currentDate->format('Y-m-') . str_pad($i, 2, '0', STR_PAD_LEFT);
    }
  @endphp

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const ctxHarian = document.getElementById('penjualan-harian').getContext('2d');
      const gradientHarian = ctxHarian.createLinearGradient(0, 0, 0, 250);
      gradientHarian.addColorStop(0, 'rgba(25, 56, 121, 0.25)');
      gradientHarian.addColorStop(1, 'rgba(25, 56, 121, 0.0)');

      const labels = [
        @foreach ($dates as $date)
          '{{ $date }}',
        @endforeach
      ];

      const dataHarian = {
        labels: labels,
        datasets: [{
          label: 'Penghasilan Kotor per Hari',
          data: @json($dailyGrossSales),
          backgroundColor: gradientHarian,
          borderColor: 'rgba(25, 56, 121, 1)',
          borderWidth: 3,
          pointBackgroundColor: 'rgba(25, 56, 121, 1)',
          pointBorderColor: '#fff',
          pointBorderWidth: 2,
          pointRadius: 5,
          fill: false,
          tension: 0.1
        }, {
          label: 'Penghasilan Bersih per Hari',
          data: @json($dailySales),
          backgroundColor: 'rgb(222, 255, 249)',
          borderColor: 'rgb(136, 215, 219)',
          borderWidth: 3,
          pointBackgroundColor: 'rgb(136, 215, 219)',
          pointBorderColor: '#fff',
          pointBorderWidth: 2,
          pointRadius: 5,
          fill: true,
          tension: 0.1
        }]
      };

      new Chart(ctxHarian, {
        type: 'line',
        data: dataHarian,
        options: {
          responsive: true,
          scales: {
            y: { beginAtZero: true, grid: { display: false }, ticks: { display: false }, border: { display: false } },
            x: { grid: { display: false }, ticks: { display: false }, border: { display: false } }
          },
          plugins: { legend: { display: true }, tooltip: { enabled: true } }
        }
      });
    });
  </script>
@endpush
