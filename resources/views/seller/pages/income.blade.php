@extends('layouts.panel')

@section('title', 'Data Penghasilan')

@section('content')
  @include('components.show-errors')

  <h5 class="mb-4">Data Penghasilan</h5>

  <div class="card card-body mb-4" style="border-color: #1c3879; border-radius: 1.25rem;">
    <p class="mb-1">Total Penghasilan</p>
    <h3 style="color: #1c3879;">Rp{{ number_format($income, 0, ',', '.') }}</h3>
  </div>

  <h6 class="mb-3">Per Bulan ({{ now()->year }})</h6>
  <div class="table-responsive mb-5">
    <table class="table">
      <thead><tr><th>Bulan</th><th>Penghasilan</th></tr></thead>
      <tbody>
        @foreach ($months as $i => $bulan)
          <tr>
            <td>{{ $bulan }}</td>
            <td>Rp{{ number_format($monthlyData[$i], 0, ',', '.') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <h6 class="mb-3">Rincian Penjualan</h6>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Tanggal</th><th>Produk</th><th>Harga</th></tr></thead>
      <tbody>
        @forelse ($orders as $o)
          <tr>
            <td>{{ $o->transaction_order->created_at->format('d M Y') }}</td>
            <td>{{ $o->product->title }}</td>
            <td>Rp{{ number_format($o->product->price, 0, ',', '.') }}</td>
          </tr>
        @empty
          <tr><td colspan="3" class="text-center py-4">Belum ada penghasilan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection