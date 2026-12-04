@extends('landing.layouts.index')

@section('title', 'Dashboard toko')

@push('style')
  <style>
    .seller-dashboard {
      --seller-blue: #1c3879;
      --seller-gold: #b68b43;
      --seller-ink: #242a36;
      --seller-muted: #687080;
      --seller-line: #ece8df;
      --seller-soft: #fbfaf7;
      min-height: 70vh;
      padding: 3rem 0 6rem;
      background: var(--seller-soft);
      color: var(--seller-ink);
    }

    .seller-dashboard h1,
    .seller-dashboard h2 {
      font-family: 'Jost', sans-serif;
      color: var(--seller-blue);
      font-weight: 700;
    }

    .seller-dashboard .seller-kicker {
      margin: 0 0 .35rem;
      color: var(--seller-gold);
      font-size: .85rem;
      font-weight: 700;
      letter-spacing: .12em;
      text-transform: uppercase;
    }

    .seller-header-card {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1.5rem;
      padding: 1.75rem 2rem;
      border: 1px solid var(--seller-line);
      border-radius: 1.2rem;
      background: #fff;
      box-shadow: 0 .4rem 1.6rem rgba(35, 44, 64, .04);
      margin-bottom: 2rem;
    }

    .seller-avatar {
      width: 4rem;
      height: 4rem;
      flex: 0 0 4rem;
      border-radius: .9rem;
      overflow: hidden;
      background: #f3f0e8;
      border: 1px solid var(--seller-line);
    }

    .seller-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .seller-stat {
      height: 100%;
      padding: 1.5rem 1.6rem;
      border: 1px solid var(--seller-line);
      border-radius: 1.2rem;
      background: #fff;
      box-shadow: 0 .4rem 1.6rem rgba(35, 44, 64, .04);
      transition: border-color .2s ease, transform .2s ease;
    }

    .seller-stat:hover {
      border-color: #cbd4e4;
      transform: translateY(-2px);
    }

    .seller-stat .stat-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: .75rem;
    }

    .seller-stat span.label {
      color: var(--seller-muted);
      font-size: .875rem;
      font-weight: 500;
    }

    .seller-stat .stat-icon {
      display: grid;
      width: 2.25rem;
      height: 2.25rem;
      place-items: center;
      border-radius: .6rem;
      background: #f3f0e8;
      color: var(--seller-gold);
      font-size: 1.1rem;
    }

    .seller-stat strong {
      display: block;
      font-family: 'Jost', sans-serif;
      color: var(--seller-blue);
      font-size: 1.65rem;
      line-height: 1.25;
      font-weight: 700;
    }

    .seller-stat p.sub {
      margin: .35rem 0 0;
      color: var(--seller-muted);
      font-size: .775rem;
    }

    .seller-orders {
      padding: 1.75rem 2rem;
      border: 1px solid var(--seller-line);
      border-radius: 1.2rem;
      background: #fff;
      box-shadow: 0 .4rem 1.6rem rgba(35, 44, 64, .04);
    }

    .seller-orders table {
      width: 100%;
    }

    .seller-orders th {
      padding: .85rem 1rem;
      color: var(--seller-muted);
      font-size: .775rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .04em;
      border-bottom: 1px solid var(--seller-line);
      background: #fbfaf7;
    }

    .seller-orders td {
      padding: 1rem;
      color: var(--seller-ink);
      vertical-align: middle;
      border-bottom: 1px solid var(--seller-line);
    }

    .seller-orders tr:last-child td {
      border-bottom: none;
    }

    .seller-badge {
      display: inline-flex;
      align-items: center;
      padding: .35em .65em;
      font-size: .75rem;
      font-weight: 600;
      border-radius: .375rem;
      text-transform: capitalize;
    }

    .seller-badge-done {
      background-color: rgba(40, 199, 111, .12);
      color: #28c76f;
    }

    .seller-badge-process {
      background-color: rgba(115, 103, 240, .12);
      color: #7367f0;
    }

    .seller-badge-pending {
      background-color: rgba(255, 159, 67, .12);
      color: #ff9f43;
    }

    .seller-empty {
      padding: 3rem 1rem;
      color: var(--seller-muted);
      text-align: center;
    }

    @media (max-width: 767.98px) {
      .seller-header-card {
        flex-direction: column;
        align-items: flex-start;
      }
    }
  </style>
@endpush

@section('content')
  <main class="seller-dashboard">
    <div class="container">
      <header class="seller-header-card">
        <div class="d-flex align-items-center gap-3">
          <div class="seller-avatar">
            <img src="{{ asset($store->store_logo ? "storage/{$store->store_logo}" : 'template-assets/front/assets/images/homepage-one/sallers-cover.png') }}"
                 alt="Logo {{ $store->name }}">
          </div>
          <div>
            <p class="seller-kicker">Ruang Pengelola Toko</p>
            <h1 class="h3 mb-0">{{ $store->name }}</h1>
            <p class="text-muted fs-7 mb-0">{{ '@' . $store->username }} · Terisolasi khusus untuk data operasional toko Anda</p>
          </div>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('store.profile', $store->username) }}" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-store me-1"></i> Lihat Toko
          </a>
        </div>
      </header>

      <section class="row g-3 mb-4" aria-label="Ringkasan Performa Toko">
        <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
          <article class="seller-stat">
            <div class="stat-head">
              <span class="label">Omzet Hari Ini</span>
              <span class="stat-icon"><i class="fas fa-calendar-day"></i></span>
            </div>
            <strong>Rp{{ number_format($dailyRevenue, 0, ',', '.') }}</strong>
            <p class="sub">Hari ini</p>
          </article>
        </div>
        <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
          <article class="seller-stat">
            <div class="stat-head">
              <span class="label">Omzet Minggu Ini</span>
              <span class="stat-icon"><i class="fas fa-calendar-week"></i></span>
            </div>
            <strong>Rp{{ number_format($weeklyRevenue, 0, ',', '.') }}</strong>
            <p class="sub">Pekan berjalan</p>
          </article>
        </div>
        <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
          <article class="seller-stat">
            <div class="stat-head">
              <span class="label">Omzet Bulan Ini</span>
              <span class="stat-icon"><i class="fas fa-calendar-alt"></i></span>
            </div>
            <strong>Rp{{ number_format($monthlyRevenue, 0, ',', '.') }}</strong>
            <p class="sub">Bulan berjalan</p>
          </article>
        </div>
        <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
          <article class="seller-stat">
            <div class="stat-head">
              <span class="label">Pesanan baru</span>
              <span class="stat-icon"><i class="fas fa-shopping-bag"></i></span>
            </div>
            <strong>{{ number_format($newOrders, 0, ',', '.') }}</strong>
            <p class="sub">Perlu diproses</p>
          </article>
        </div>
        <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
          <article class="seller-stat">
            <div class="stat-head">
              <span class="label">Produk Terjual</span>
              <span class="stat-icon"><i class="fas fa-box-check"></i></span>
            </div>
            <strong>{{ number_format($productsSold, 0, ',', '.') }}</strong>
            <p class="sub">Status sold</p>
          </article>
        </div>
        <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
          <article class="seller-stat">
            <div class="stat-head">
              <span class="label">Komisi Potongan</span>
              <span class="stat-icon"><i class="fas fa-percentage"></i></span>
            </div>
            <strong>Rp{{ number_format($commissionTotal, 0, ',', '.') }}</strong>
            <p class="sub">Biaya platform</p>
          </article>
        </div>
      </section>

      <section class="seller-orders">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
          <div>
            <p class="seller-kicker">Aktivitas Terbaru</p>
            <h2 class="h5 mb-0">Transaksi Produk Toko Anda</h2>
          </div>
          <p class="mb-0 text-muted fs-7">Ringkasan transaksi yang hanya mencakup barang dari {{ $store->name }}.</p>
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead>
              <tr>
                <th>Referensi</th>
                <th>Pembeli</th>
                <th>Produk</th>
                <th>Total Transaksi</th>
                <th>Status Pengiriman</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($recentTransactions as $transaction)
                @php
                  $delStatus = strtolower($transaction->delivery_status);
                  $badgeClass = match ($delStatus) {
                    'selesai' => 'seller-badge-done',
                    'dikemas', 'diantar', 'diterima' => 'seller-badge-process',
                    default => 'seller-badge-pending',
                  };
                @endphp
                <tr>
                  <td class="fw-bold text-dark">{{ $transaction->reference_id }}</td>
                  <td>{{ $transaction->user?->name ?? 'Pembeli' }}</td>
                  <td>
                    <span class="fw-medium text-dark">
                      {{ $transaction->order->pluck('product.title')->filter()->join(', ') ?: 'Produk tidak tersedia' }}
                    </span>
                  </td>
                  <td class="fw-semibold">Rp{{ number_format($transaction->total, 0, ',', '.') }}</td>
                  <td>
                    <span class="seller-badge {{ $badgeClass }}">
                      {{ ucfirst($transaction->delivery_status) }}
                    </span>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="seller-empty">Belum ada transaksi untuk toko ini.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>
    </div>
  </main>
@endsection
