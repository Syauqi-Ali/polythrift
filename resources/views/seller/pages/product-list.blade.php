@extends('layouts.panel')

@section('title', 'Produk Saya')

@section('content')
  @include('components.show-errors')

  <h5 class="mb-4">Produk {{ $store->name }}</h5>

  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr><th>Produk</th><th>Brand</th><th>Harga</th><th>Status</th></tr>
      </thead>
      <tbody>
        @forelse ($products as $product)
          <tr>
            <td>
              <div class="d-flex gap-3 align-items-center">
                <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="img" width="60">
                <span>{{ $product->title }}</span>
              </div>
            </td>
            <td>{{ $product->brand->title ?? '-' }}</td>
            <td>Rp{{ number_format($product->price, 0, ',', '.') }}</td>
            <td>
              <span class="badge text-bg-{{ $product->status === 'active' ? 'success' : 'secondary' }}">
                {{ $product->status }}
              </span>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center py-4">Belum ada produk.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection