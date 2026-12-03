@extends('landing.layouts.index')

@section('title', "Toko {$store->name}")

@push('style')
  <style>
    .store-page {
      --store-blue: #1c3879;
      --store-gold: #b68b43;
      --store-ink: #242a36;
      --store-muted: #687080;
      --store-line: #ece8df;
      color: var(--store-ink);
      background: #fbfaf7;
    }

    .store-cover {
      position: relative;
      height: clamp(20rem, 34vw, 36rem);
      overflow: hidden;
      background: #f3f0e8;
    }

    .store-cover::after {
      position: absolute;
      inset: 35% 0 0;
      background: linear-gradient(0deg, rgba(14, 23, 42, .55), transparent);
      content: "";
    }

    .store-cover img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .store-profile {
      position: relative;
      z-index: 1;
      margin-top: -6rem;
      padding-bottom: 3rem;
    }

    .store-profile-card {
      display: flex;
      align-items: flex-end;
      gap: 2rem;
      padding: 2rem;
      border: 1px solid var(--store-line);
      border-radius: 1.6rem;
      background: #fff;
      box-shadow: 0 1rem 3rem rgba(35, 44, 64, .08);
    }

    .store-avatar {
      width: 12rem;
      height: 12rem;
      flex: 0 0 12rem;
      overflow: hidden;
      border: .5rem solid #fff;
      border-radius: 1.4rem;
      background: #f3f0e8;
      box-shadow: 0 .4rem 1.5rem rgba(35, 44, 64, .12);
    }

    .store-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .store-info {
      min-width: 0;
      flex: 1;
    }

    .store-kicker {
      margin: 0 0 .4rem;
      color: var(--store-gold);
      font-size: 1.15rem;
      font-weight: 700;
      letter-spacing: .12em;
      text-transform: uppercase;
    }

    .store-info h1 {
      margin: 0;
      color: var(--store-blue);
      font-size: clamp(2.4rem, 4vw, 3.4rem);
      font-weight: 700;
    }

    .store-username,
    .store-location {
      color: var(--store-muted);
      font-size: 1.35rem;
    }

    .store-location {
      display: flex;
      align-items: flex-start;
      gap: .7rem;
      margin: .9rem 0 0;
    }

    .store-location i {
      margin-top: .2rem;
      color: var(--store-gold);
    }

    .store-stats {
      display: flex;
      gap: 1rem;
      margin-left: auto;
    }

    .store-stat {
      min-width: 10rem;
      padding: 1.1rem 1.4rem;
      border: 1px solid var(--store-line);
      border-radius: 1rem;
      background: #fbfaf7;
      text-align: center;
    }

    .store-stat strong {
      display: block;
      color: var(--store-blue);
      font-size: 2rem;
      line-height: 1.2;
    }

    .store-stat span {
      color: var(--store-muted);
      font-size: 1.2rem;
    }

    .store-description {
      max-width: 80rem;
      margin: 1.8rem 0 0;
      color: var(--store-muted);
      font-size: 1.4rem;
      line-height: 1.7;
    }

    .store-catalog {
      padding: 1rem 0 6rem;
    }

    .store-breadcrumb {
      margin: 0 0 2.2rem;
      color: var(--store-muted);
      font-size: 1.3rem;
    }

    .store-breadcrumb a {
      color: var(--store-blue);
      text-decoration: none;
    }

    .store-catalog-heading {
      display: flex;
      align-items: end;
      justify-content: space-between;
      gap: 1.5rem;
      margin-bottom: 2rem;
    }

    .store-catalog-heading p {
      margin: 0 0 .4rem;
      color: var(--store-gold);
      font-size: 1.1rem;
      font-weight: 700;
      letter-spacing: .12em;
    }

    .store-catalog-heading h2 {
      margin: 0;
      color: var(--store-blue);
      font-size: 2.6rem;
      font-weight: 700;
    }

    .store-catalog-count {
      color: var(--store-muted);
      font-size: 1.35rem;
      white-space: nowrap;
    }

    .store-product-card {
      display: flex;
      height: 100%;
      flex-direction: column;
      overflow: hidden;
      border: 1px solid var(--store-line);
      border-radius: 1.2rem;
      background: #fff;
      box-shadow: 0 .4rem 1.6rem rgba(35, 44, 64, .04);
      transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
    }

    .store-product-card:hover {
      transform: translateY(-2px);
      border-color: #cbd4e4;
      box-shadow: 0 .8rem 2rem rgba(28, 56, 121, .08);
    }

    .store-product-image {
      display: block;
      overflow: hidden;
      aspect-ratio: 4 / 3;
      background: #f3f0e8;
    }

    .store-product-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform .3s ease;
    }

    .store-product-card:hover .store-product-image img {
      transform: scale(1.03);
    }

    .store-product-info {
      display: flex;
      flex: 1;
      flex-direction: column;
      padding: 1.4rem;
    }

    .store-product-info h3 {
      display: -webkit-box;
      overflow: hidden;
      margin: 0 0 .8rem;
      color: var(--store-ink);
      font-size: 1.55rem;
      font-weight: 600;
      line-height: 1.4;
      -webkit-box-orient: vertical;
      -webkit-line-clamp: 2;
    }

    .store-product-meta {
      display: flex;
      flex-wrap: wrap;
      gap: .5rem;
      margin-bottom: 1rem;
    }

    .store-product-meta span {
      padding: .3rem .8rem;
      border-radius: 2rem;
      background: #f3f0e8;
      color: #71644e;
      font-size: 1.1rem;
    }

    .store-product-price {
      margin: auto 0 1.2rem;
      color: var(--store-blue);
      font-size: 1.7rem;
      font-weight: 700;
    }

    .store-product-link {
      display: block;
      padding: .85rem 1rem;
      border-radius: .8rem;
      background: var(--store-blue);
      color: #fff;
      font-size: 1.3rem;
      font-weight: 600;
      text-align: center;
      text-decoration: none;
      transition: background .2s ease;
    }

    .store-product-link:hover {
      background: #152b5e;
      color: #fff;
    }

    .store-empty {
      padding: 5rem 2rem;
      border: 1px dashed #d9d3c7;
      border-radius: 1.2rem;
      background: #fff;
      color: var(--store-muted);
      text-align: center;
    }

    .store-empty i {
      margin-bottom: 1rem;
      color: var(--store-gold);
      font-size: 3rem;
    }

    .store-empty h3 {
      color: var(--store-blue);
      font-size: 1.8rem;
      font-weight: 700;
    }

    .store-reviews {
      padding: 0 0 6rem;
    }

    .store-review-card {
      height: 100%;
      padding: 1.8rem;
      border: 1px solid var(--store-line);
      border-radius: 1.2rem;
      background: #fff;
    }

    .store-review-product {
      margin: 0 0 .6rem;
      color: var(--store-blue);
      font-size: 1.5rem;
      font-weight: 700;
    }

    .store-review-stars {
      color: var(--store-gold);
      font-size: 1.3rem;
    }

    .store-review-comment {
      margin: 1rem 0;
      color: var(--store-muted);
      font-size: 1.35rem;
      line-height: 1.6;
    }

    .store-review-author {
      margin: 0;
      color: var(--store-ink);
      font-size: 1.2rem;
      font-weight: 600;
    }

    @media (max-width: 767.98px) {
      .store-profile {
        margin-top: -3rem;
      }

      .store-profile-card {
        align-items: center;
        flex-direction: column;
        text-align: center;
      }

      .store-avatar {
        width: 10rem;
        height: 10rem;
        flex-basis: 10rem;
      }

      .store-location {
        justify-content: center;
      }

      .store-stats {
        justify-content: center;
        margin-left: 0;
      }

      .store-description {
        text-align: left;
      }
    }

    @media (max-width: 575.98px) {
      .store-cover {
        height: 19rem;
      }

      .store-profile-card {
        padding: 1.5rem;
      }

      .store-stats {
        width: 100%;
      }

      .store-stat {
        min-width: 0;
        flex: 1;
      }

      .store-catalog-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: .5rem;
      }
    }
  </style>
@endpush

@section('content')
  <main class="store-page">
    <section class="store-cover" aria-label="Sampul {{ $store->name }}">
      <img
        src="{{ asset($store->store_cover ? "storage/{$store->store_cover}" : 'template-assets/front/assets/images/homepage-one/sallers-cover.png') }}"
        alt="Sampul toko {{ $store->name }}">
    </section>

    <section class="container store-profile">
      <div class="store-profile-card">
        <div class="store-avatar">
          <img
            src="{{ asset($store->store_logo ? "storage/{$store->store_logo}" : 'template-assets/front/assets/images/homepage-one/sallers-cover.png') }}"
            alt="Logo {{ $store->name }}">
        </div>

        <div class="store-info">
          <p class="store-kicker">Toko pilihan PolyThrift</p>
          <h1>{{ $store->name }}</h1>
          <div class="store-username">{{ '@' . $store->username }}</div>
          <p class="store-location">
            <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
            <span>{{ $store->address ?: 'Alamat belum diatur' }}</span>
          </p>
          @if ($store->description)
            <p class="store-description">{{ strip_tags($store->description) }}</p>
          @endif
        </div>

        <div class="store-stats" aria-label="Informasi toko">
          <div class="store-stat">
            <strong>{{ $products->count() }}</strong>
            <span>Produk tersedia</span>
          </div>
          <div class="store-stat">
            <strong>{{ $store->getAverageRating() }}</strong>
            <span>Rating toko</span>
          </div>
        </div>
      </div>
    </section>

    <section class="store-catalog">
      <div class="container">
        <p class="store-breadcrumb">
          <a href="{{ url('/') }}">Beranda</a>
          <span aria-hidden="true"> / </span>
          <a href="{{ route('store') }}">Daftar toko</a>
          <span aria-hidden="true"> / </span>
          <span>{{ $store->name }}</span>
        </p>

        <div class="store-catalog-heading">
          <div>
            <p>KOLEKSI TOKO</p>
            <h2>Produk dari {{ $store->name }}</h2>
          </div>
          <span class="store-catalog-count">{{ $products->count() }} produk</span>
        </div>

        <div class="row g-4">
          @forelse ($products as $product)
            <div class="col-6 col-lg-3 col-md-4">
              <article class="store-product-card">
                <a class="store-product-image"
                  href="{{ route('store.product.detail', ['store' => $store->username, 'product' => $product->slug]) }}">
                  <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="{{ $product->title }}" loading="lazy">
                </a>
                <div class="store-product-info">
                  <h3>{{ $product->title }}</h3>
                  <div class="store-product-meta">
                    @if ($product->size)
                      <span>{{ $product->size }}</span>
                    @endif
                    @if ($product->color)
                      <span>{{ $product->color }}</span>
                    @endif
                  </div>
                  <p class="store-product-price">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                  <a class="store-product-link"
                    href="{{ route('store.product.detail', ['store' => $store->username, 'product' => $product->slug]) }}">
                    Lihat produk
                  </a>
                </div>
              </article>
            </div>
          @empty
            <div class="col-12">
              <div class="store-empty">
                <i class="fas fa-box-open" aria-hidden="true"></i>
                <h3>Belum ada produk tersedia</h3>
                <p class="mb-0">Produk dari toko ini akan tampil di sini saat tersedia.</p>
              </div>
            </div>
          @endforelse
        </div>
      </div>
    </section>

    <section class="store-reviews">
      <div class="container">
        <div class="store-catalog-heading">
          <div>
            <p>ULASAN PEMBELI</p>
            <h2>Pengalaman berbelanja</h2>
          </div>
          <span class="store-catalog-count">{{ $reviews->count() }} ulasan</span>
        </div>

        <div class="row g-4">
          @forelse ($reviews as $review)
            <div class="col-md-6 col-lg-4">
              <article class="store-review-card">
                <h3 class="store-review-product">{{ $review->product->title }}</h3>
                <div class="store-review-stars" aria-label="Rating {{ $review->star }} dari 5">
                  @for ($star = 0; $star < $review->star; $star++)
                    <i class="fas fa-star" aria-hidden="true"></i>
                  @endfor
                  <span>{{ $review->star }}/5</span>
                </div>
                <p class="store-review-comment">{{ $review->comment }}</p>
                <p class="store-review-author">{{ $review->user->name }}</p>
              </article>
            </div>
          @empty
            <div class="col-12">
              <div class="store-empty">
                <i class="fas fa-comment-dots" aria-hidden="true"></i>
                <h3>Belum ada ulasan</h3>
                <p class="mb-0">Ulasan pembeli akan tampil di sini.</p>
              </div>
            </div>
          @endforelse
        </div>
      </div>
    </section>
  </main>
@endsection
