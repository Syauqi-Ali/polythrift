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
      min-height: 70vh;
      padding: 4rem 0 6rem;
      background: #fbfaf7;
      color: var(--seller-ink);
    }

    .seller-dashboard h1,
    .seller-dashboard h2 {
      color: var(--seller-blue);
      font-weight: 700;
    }

    .seller-dashboard .seller-kicker {
      margin: 0 0 .5rem;
      color: var(--seller-gold);
      font-size: 1.1rem;
      font-weight: 700;
      letter-spacing: .12em;
      text-transform: uppercase;
    }

    .seller-stat,
    .seller-orders {
      height: 100%;
      padding: 2rem;
      border: 1px solid var(--seller-line);
      border-radius: 1.2rem;
      background: #fff;
      box-shadow: 0 .5rem 1.8rem rgba(35, 44, 64, .05);
    }

    .seller-stat span {
      display: block;
      margin-bottom: .8rem;
      color: var(--seller-muted);
      font-size: 1.3rem;
    }

    .seller-stat strong {
      display: block;
      color: var(--seller-blue);
      font-size: clamp(2rem, 3vw, 2.8rem);
      line-height: 1.2;
    }

    .seller-orders {
      overflow-x: auto;
    }

    .seller-orders table {
      min-width: 650px;
    }

    .seller-orders th {
      color: var(--seller-muted);
      font-size: 1.2rem;
      font-weight: 600;
    }

    .seller-orders td {
      color: var(--seller-ink);
      vertical-align: middle;
    }

    .seller-empty {
      padding: 2.5rem 1rem;
      color: var(--seller-muted);
      text-align: center;
    }
  </style>
@endpush

@section('content')
  <main class="seller-dashboard">
    <div class="container">
      <header class="mb-4">
        <p class="seller-kicker">Ruang pengelola toko</p>
        <h1 class="mb-2">{{ $store->name }}</h1>
        <p class="mb-0">Ringkasan performa toko dan transaksi yang terkait dengan produk toko Anda.</p>
      </header>

      <section class="row g-4 mb-5" aria-label="Ringkasan toko">
        <div class="col-6 col-lg-3">
          <article class="seller-stat">
            <span>Omzet hari ini</span>
            <strong>Rp{{ number_format($dailyRevenue, 0, ',', '.') }}</strong>
          </article>
        </div>
        <div class="col-6 col-lg-3">
          <article class="seller-stat">
            <span>Omzet minggu ini</span>
            <strong>Rp{{ number_format($weeklyRevenue, 0, ',', '.') }}</strong>
          </article>
        </div>
        <div class="col-6 col-lg-3">
          <article class="seller-stat">
            <span>Omzet bulan ini</span>
            <strong>Rp{{ number_format($monthlyRevenue, 0, ',', '.') }}</strong>
          </article>
        </div>
        <div class="col-6 col-lg-3">
          <article class="seller-stat">
            <span>Pesanan baru</span>
            <strong>{{ number_format($newOrders, 0, ',', '.') }}</strong>
          </article>
        </div>
        <div class="col-6 col-lg-3">
          <article class="seller-stat">
            <span>Produk terjual</span>
            <strong>{{ number_format($productsSold, 0, ',', '.') }}</strong>
          </article>
        </div>
        <div class="col-6 col-lg-3">
          <article class="seller-stat">
            <span>Komisi terpotong</span>
            <strong>Rp{{ number_format($commissionTotal, 0, ',', '.') }}</strong>
          </article>
        </div>
      </section>

      <section class="seller-orders">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3">
          <div>
            <p class="seller-kicker">Aktivitas terbaru</p>
            <h2 class="h4 mb-0">Transaksi produk toko</h2>
          </div>
          <p class="mb-0 text-muted">Komisi dihitung dari transaksi yang sudah selesai.</p>
        </div>

        <table class="table table-hover mb-0">
          <thead>
            <tr>
              <th>Referensi</th>
              <th>Pembeli</th>
              <th>Produk</th>
              <th>Total</th>
              <th>Status pengiriman</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($recentTransactions as $transaction)
              <tr>
                <td>{{ $transaction->reference_id }}</td>
                <td>{{ $transaction->user?->name ?? 'Pembeli' }}</td>
                <td>
                  {{ $transaction->order->pluck('product.title')->filter()->join(', ') ?: 'Produk tidak tersedia' }}
                </td>
                <td>Rp{{ number_format($transaction->total, 0, ',', '.') }}</td>
                <td>{{ ucfirst($transaction->delivery_status) }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="seller-empty">Belum ada transaksi untuk toko ini.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </section>
    </div>
  </main>
@endsection
