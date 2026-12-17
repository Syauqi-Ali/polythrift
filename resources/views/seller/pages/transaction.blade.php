@extends('layouts.panel')

@section('title', 'Data Transaksi')

@section('content')
  @include('components.show-errors')

  <h5 class="mb-4">Data Transaksi</h5>

  @forelse ($transactions as $t)
    @php
      $items = $t->order->filter(fn ($o) => $o->product && $o->product->store_id == $store->id);
      $enum = $t->getTransactionEnum();
    @endphp
    <div class="card mb-4">
      <div class="card-body">
        <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
          <div>
            <h6 class="mb-1">#{{ $t->reference_id }}</h6>
            <small>Pembeli: {{ $t->user->name ?? '-' }} &middot; {{ $t->created_at->format('d M Y') }}</small>
          </div>
          <div>
            <span class="badge text-bg-{{ $enum->color() }}">{{ $enum->label() }}</span>
            <span class="badge text-bg-info">{{ $t->delivery_status }}</span>
          </div>
        </div>

        <ul class="list-unstyled mb-3">
          @foreach ($items as $o)
            <li class="d-flex justify-content-between border-bottom py-2">
              <span>{{ $o->product->title }}</span>
              <span>Rp{{ number_format($o->product->price, 0, ',', '.') }}</span>
            </li>
          @endforeach
        </ul>

        @if ($t->status === 'PAID' && in_array($t->delivery_status, ['selesaikan pesanan', 'dikemas', 'diantar']))
          <form action="{{ route('seller.transaction.update', $t->id) }}" method="POST" class="d-flex gap-2">
            @csrf
            <select name="delivery_status" class="form-select" style="max-width: 220px;">
              <option value="dikemas" @selected($t->delivery_status === 'dikemas')>Dikemas</option>
              <option value="diantar" @selected($t->delivery_status === 'diantar')>Diantar</option>
            </select>
            <button type="submit" class="shop-btn m-0" style="font-size: 15px;">Perbarui</button>
          </form>
        @endif
      </div>
    </div>
  @empty
    <p class="text-center py-5">Belum ada transaksi.</p>
  @endforelse
@endsection