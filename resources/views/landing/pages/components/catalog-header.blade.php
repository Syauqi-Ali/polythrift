<section class="catalog-hero">
  <div class="container">
    <div class="catalog-intro">
      @if (request()->routeIs('searchProduct') && filled($search ?? null))
        <p class="catalog-eyebrow"><a href="{{ url('/') }}">Beranda</a> / Produk</p>
        <h1>Hasil pencarian</h1>
        <p>Produk untuk “{{ $search }}”</p>
      @else
        <p class="catalog-eyebrow"><a href="{{ url('/') }}">Beranda</a> / Produk</p>
        <h1>Semua Produk</h1>
        <p>Temukan barang preloved favoritmu.</p>
      @endif
    </div>
  </div>
</section>
