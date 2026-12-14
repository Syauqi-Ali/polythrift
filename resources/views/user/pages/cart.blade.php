@extends('landing.layouts.index')

@section('title', 'Keranjang')

@section('content')
  <section class="footer-padding">
    <div class="container">
      <h4 class="mb-4">Keranjang Belanja</h4>

      @php $groups = $carts->groupBy(fn ($c) => $c->product->store_id); @endphp

      @if ($carts->isEmpty())
        <div class="text-center py-5" id="cart-empty">
          <p class="fs-4">Keranjangmu masih kosong.</p>
          <a href="{{ route('product/regular') }}" class="product-btn d-inline-block px-4 py-2">Mulai belanja</a>
        </div>
      @else
        <form action="{{ route('user.checkout.process') }}" method="POST" id="cart-form">
          @csrf
          <div class="row g-4">
            <div class="col-lg-8">
              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="select-all">
                <label class="form-check-label" for="select-all">Pilih semua</label>
              </div>

             @foreach ($cartStoreGroups as $items)
                @php $shop = $items->first()->product->userstore; @endphp
                <div class="card mb-3 cart-group">
                  <div class="card-header bg-white">
                    <i class="fa-solid fa-store" style="color:#215791"></i>
                    <a href="{{ route('store.profile', ['store' => $shop->username]) }}"
                      class="fw-bold ms-2">{{ $shop->name }}</a>
                  </div>
                  <div class="card-body">
                    @foreach ($items as $cart)
                      @php
                        $p = $cart->product;
                        $available = $p->status === 'active';
                      @endphp
                      <div class="d-flex align-items-center gap-3 py-3 border-bottom cart-item">
                        <input class="form-check-input item-check" type="checkbox" name="product_id[]"
                          value="{{ $p->id }}" data-price="{{ $p->price }}"
                          @disabled(!$available)>
                        <img src="{{ asset('storage/' . $p->thumbnail) }}" alt="{{ $p->title }}"
                          style="width:90px;height:90px;object-fit:cover;border-radius:10px">
                        <div class="flex-grow-1">
                          <a href="{{ route('store.product.detail', ['store' => $shop->username, 'product' => $p->slug]) }}"
                            class="fw-bold d-block">{{ $p->title }}</a>
                          <small class="text-secondary">{{ $p->brand?->title }} &middot; {{ $p->size }} &middot; {{ $p->color }}</small>
                          <div class="mt-1" style="color:#1c3879">Rp{{ number_format($p->price, 0, ',', '.') }}</div>
                          @unless ($available)
                            <span class="badge bg-danger">Tidak tersedia</span>
                          @endunless
                        </div>
                        <button type="button" class="btn btn-outline-danger btn-sm btn-delete"
                          data-url="{{ route('deletecart', $cart->id) }}">
                          <i class="fas fa-trash"></i>
                        </button>
                      </div>
                    @endforeach
                  </div>
                </div>
              @endforeach
            </div>

            <div class="col-lg-4">
              <div class="card position-sticky" style="top:1rem">
                <div class="card-body">
                  <h5 class="mb-3">Ringkasan</h5>
                  <div class="d-flex justify-content-between mb-2">
                    <span>Barang dipilih</span><span id="sum-count">0</span>
                  </div>
                  <div class="d-flex justify-content-between fw-bold mb-3">
                    <span>Total</span><span id="sum-total">Rp0</span>
                  </div>
                  <button type="submit" class="product-btn w-100 py-2" id="btn-checkout" disabled>Checkout</button>
                </div>
              </div>
            </div>
          </div>
        </form>
      @endif
    </div>
  </section>
@endsection

@push('script')
  <script>
    $(function() {
      const rupiah = n => 'Rp' + Number(n).toLocaleString('id-ID');

      function recalc() {
        let count = 0, total = 0;
        $('.item-check:checked').each(function() {
          count++;
          total += Number($(this).data('price'));
        });
        $('#sum-count').text(count);
        $('#sum-total').text(rupiah(total));
        $('#btn-checkout').prop('disabled', count === 0);
      }

      $('#select-all').on('change', function() {
        $('.item-check:not(:disabled)').prop('checked', this.checked);
        recalc();
      });
      $(document).on('change', '.item-check', recalc);

      $(document).on('click', '.btn-delete', function() {
        const btn = $(this);
        const row = btn.closest('.cart-item');
        row.addClass('submitLoading');
        $.ajax({
          url: btn.data('url'),
          type: 'DELETE',
          success: function(res) {
            if (res.error) {
              flasher.error(res.error);
              row.removeClass('submitLoading');
              return;
            }
            flasher.success(res.success);
            const group = row.closest('.cart-group');
            row.remove();
            if (group.find('.cart-item').length === 0) group.remove();
            if ($('.cart-item').length === 0) location.reload();
            recalc();
          },
          error: function() {
            flasher.error('Gagal menghapus produk.');
            row.removeClass('submitLoading');
          }
        });
      });
    });
  </script>
@endpush