@extends('layouts.panel')

@section('title', 'Dasbor Seller')

@push('style')
  <style>
    .card-summary { flex-direction: row; gap: 1.5rem; align-items: center; border-radius: 1.25rem; padding: 1.25rem; border-color: #1c3879; transition: all .2s; }
    .card-summary .icon-wrapper { display: flex; justify-content: center; align-items: center; width: 4.5rem; height: 4.5rem; border-radius: .5rem; background-color: #f0f0f0; transition: all .2s; }
    .card-summary .icon-wrapper i { font-size: 1.75rem !important; }
    .card-summary:hover .icon-wrapper { background-color: #1c3879; color: #fff; }
  </style>
@endpush

@section('content')
  @include('components.show-errors')

  <h5 class="mb-4">Dasbor {{ $store->name }}</h5>

  <div class="row gy-4 gx-4 mb-4">
    <div class="col-md-6 col-xl-3">
      <div class="card card-summary card-body">
        <div class="icon-wrapper"><i class="fas fa-box"></i></div>
        <div><h5>{{ $countProducts }}</h5><p class="mb-0">Produk</p></div>
      </div>
    </div>
    <div class="col-md-6 col-xl-3">
      <div class="card card-summary card-body">
        <div class="icon-wrapper"><i class="fas fa-bell"></i></div>
        <div><h5>{{ $countNew }}</h5><p class="mb-0">Perlu Dikemas</p></div>
      </div>
    </div>
    <div class="col-md-6 col-xl-3">
      <div class="card card-summary card-body">
        <div class="icon-wrapper"><i class="fa-solid fa-check-to-slot"></i></div>
        <div><h5>{{ $countDone }}</h5><p class="mb-0">Pesanan Selesai</p></div>
      </div>
    </div>
    <div class="col-md-6 col-xl-3">
      <div class="card card-summary card-body">
        <div class="icon-wrapper"><i class="fas fa-wallet"></i></div>
        <div><h5>Rp{{ number_format($income, 0, ',', '.') }}</h5><p class="mb-0">Penghasilan</p></div>
      </div>
    </div>
  </div>

  <h5 class="mb-3">Pesanan Terbaru</h5>
  <div class="table-responsive mb-5">
    <table class="table align-middle">
      <thead>
        <tr><th>Produk</th><th>Pembeli</th><th>Harga</th><th>Status Kirim</th></tr>
      </thead>
      <tbody>
        @forelse ($recent as $item)
          <tr>
            <td>{{ $item->product->title }}</td>
            <td>{{ $item->transaction_order->user->name ?? '-' }}</td>
            <td>Rp{{ number_format($item->product->price, 0, ',', '.') }}</td>
            <td><span class="badge text-bg-warning">{{ $item->transaction_order->delivery_status }}</span></td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center py-4">Belum ada pesanan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <h5 class="mb-3">Penghasilan per Bulan</h5>
  <canvas id="penghasilan" height="110"></canvas>
@endsection

@push('script')
  <script src="{{ asset('additional-assets/chart.js-4.4.3/chart.umd.js') }}"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      new Chart(document.getElementById('penghasilan'), {
        type: 'line',
        data: {
          labels: @json($months),
          datasets: [{
            label: 'Penghasilan per Bulan',
            data: @json($monthlyData),
            borderColor: 'rgba(25, 56, 121, 1)',
            backgroundColor: 'rgba(25, 56, 121, 0.15)',
            borderWidth: 3,
            fill: true
          }]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
      });
    });
  </script>
@endpush