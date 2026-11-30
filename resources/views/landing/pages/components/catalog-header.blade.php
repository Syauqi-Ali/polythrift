<section class="catalog-hero">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb catalog-breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
        <li class="breadcrumb-item active" aria-current="page">Produk</li>
      </ol>
    </nav>
    <div class="catalog-intro">
      <span class="catalog-kicker"><i class="fa-solid fa-recycle"></i> FASHION LEBIH SIRKULAR</span>
      @if (request()->routeIs('searchProduct') && filled($search ?? null))
        <h1>Hasil untuk <span>“{{ $search }}”</span></h1>
        <p>Temukan barang preloved pilihan yang sesuai dengan pencarianmu.</p>
      @else
        <h1>Temukan <span>gaya favoritmu.</span></h1>
        <p>Pilih barang preloved berkualitas, temukan cerita baru, dan belanja dengan lebih bijak.</p>
      @endif
    </div>
  </div>
</section>
