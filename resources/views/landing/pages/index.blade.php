@extends('landing.layouts.index')

@section('title', 'Beranda')

@push('style')
  <style>
    @font-face { font-family: "PlusJakartaSans"; src: url("{{ asset('fonts/PlusJakartaSans/PlusJakartaSans-ExtraBold.ttf') }}"); font-weight: 900; }
    .hero#hero { z-index: 10; h5, h1 { font-family: 'PlusJakartaSans'; } }
    .content-wrapper { position: relative; }
    .shape-wrapper { overflow: hidden; }
    .shape-wrapper .svg-container { width: 100%; position: absolute; margin-top: -10rem; z-index: 1; }
    .shape-wrapper .circle-shape { position: absolute; z-index: 2; width: 50rem; height: 50rem; margin-top: 10rem; border-radius: 50%; }
    .shape-wrapper .circle-shape:nth-child(2) { top: 0; left: 0; margin-left: -25rem; background: #1c3879; }
    .shape-wrapper .circle-shape:nth-child(3) { top: 0; right: 0; margin-left: 0; width: 32rem; height: 32rem; margin-top: 15rem; background: #1c3879; margin-right: -15rem; z-index: 3; }
    .product-category { background: #fff; padding-top: 5rem; padding-bottom: 5rem; }
    .product-category h5, .product-category a.view, .product.arrival h5, .product.arrival a.view { color: white; }
    .modal { display: none; position: fixed; z-index: 100; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background: rgba(0,0,0,0.4); justify-content: center; align-items: center; }
    .modal-content { background: #fefefe; margin: auto; padding: 20px; border: 1px solid #888; width: 100%; max-width: 60rem; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    .close { color: #aaa; float: right; font-size: 28px; font-weight: bold; }
    .close:hover, .close:focus { color: black; text-decoration: none; cursor: pointer; }
    .custom-shape-divider-bottom-1720696250 { position: absolute; bottom: 0; left: 0; width: 100%; overflow: hidden; line-height: 0; transform: rotate(180deg); }
    .custom-shape-divider-bottom-1720696250 svg { position: relative; display: block; width: calc(100% + 1.3px); height: 58px; }
    .custom-shape-divider-bottom-1720696250 .shape-fill { fill: #1C3879; }
    .custom-shape-divider-bottom-1720697255 { position: absolute; bottom: 0; left: 0; width: 100%; overflow: hidden; line-height: 0; transform: rotate(180deg); }
    .custom-shape-divider-bottom-1720697255 svg { position: relative; display: block; width: calc(100% + 1.3px); height: 58px; }
    .custom-shape-divider-bottom-1720697255 .shape-fill { fill: #EEEEEE; }

    /* Kategori horizontal scroll */
    .category-row { 
        display: flex; 
        gap: 1.5rem; 
        overflow-x: auto; 
        scroll-behavior: smooth; 
        padding: .5rem 0 1.5rem;
        scrollbar-width: none; 
        -ms-overflow-style: none;
    }
    .category-row::-webkit-scrollbar { display: none; }
    .category-item { flex: 0 0 auto; width: 160px; background: #fff; border: 1px solid #ece8df; border-radius: 1rem; overflow: hidden; transition: .2s; }
    .category-item:hover { transform: translateY(-3px); box-shadow: 0 .8rem 2rem rgba(28,56,121,.12); border-color: #1c3879; }
    .category-item img { width: 100%; height: 160px; object-fit: cover; }
    .category-label { padding: 1rem; text-align: center; }
    .category-label h5 { margin: 0; color: #1c3879; font-size: 1.1rem; font-weight: 700; white-space: nowrap; overflow: hidden; }

    /* Custom Catalog Styles for Arrival Section */
    .arrival-section .catalog-product-card {
      display: flex;
      flex-direction: column;
      height: 100%;
      min-height: 0;
      padding-bottom: 0;
      overflow: hidden;
      border: 1px solid #eceff3;
      border-radius: 1rem;
      background: #fff;
      box-shadow: 0 .4rem 1.6rem rgba(35, 44, 64, .04);
      transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
    }

    .arrival-section .catalog-product-card:hover {
      border-color: #cbd4e4;
      box-shadow: 0 .8rem 2rem rgba(28, 56, 121, .08);
      transform: translateY(-2px);
    }

    .arrival-section .catalog-product-card .product-img {
      display: block;
      width: 100%;
      height: auto;
      aspect-ratio: 4 / 3;
      overflow: hidden;
      background: #f5f6f8;
    }

    .arrival-section .catalog-product-card .product-img > img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .arrival-section .catalog-product-card .product-info {
      margin: 0 !important;
      padding: 1.2rem 1.4rem .4rem !important;
      text-align: left;
    }

    .arrival-section .catalog-product-card .product-description {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }

    .arrival-section .catalog-product-card .catalog-product-store {
      display: inline-flex;
      align-items: center;
      gap: .6rem;
      margin-bottom: .7rem;
      color: #687080;
      font-size: 1.2rem;
      text-decoration: none;
    }

    .arrival-section .catalog-product-card .catalog-product-store i {
      color: #1c3879;
    }

    .arrival-section .catalog-product-card .product-details {
      display: -webkit-box;
      overflow: hidden;
      color: #242a36;
      font-size: 1.5rem;
      font-weight: 600;
      line-height: 1.35;
      text-decoration: none;
      -webkit-box-orient: vertical;
      -webkit-line-clamp: 2;
    }

    .arrival-section .catalog-product-card .price {
      margin-top: .6rem;
    }

    .arrival-section .catalog-product-card .price .new-price {
      color: #1c3879;
      font-size: 1.6rem;
      font-weight: 700;
    }

    .arrival-section .catalog-product-card .product-cart-btn {
      position: static !important;
      inset: auto !important;
      margin: auto 1.4rem 1.4rem !important;
      padding-top: 1rem;
    }

    .arrival-section .catalog-product-card .product-btn {
      display: block !important;
      width: 100% !important;
      padding: .8rem 1rem !important;
      border-radius: .7rem !important;
      background: #1c3879 !important;
      color: #fff !important;
      font-size: 1.3rem !important;
      font-weight: 600;
      text-align: center;
      text-decoration: none;
    }

    .arrival-section .catalog-product-card .product-btn:hover {
      background: #152b5e !important;
      color: #fff !important;
    }
  </style>
@endpush

@section('content')
  <section id="hero" class="hero" style="position: relative;z-index: 3;">
    <div class="swiper hero-swiper">
      <div class="swiper-wrapper hero-wrapper">
        @foreach ($events as $key => $event)
          <div id="slide{{ $key }}" class="swiper-slide hero-slider-one "
            style="background-image: url('{{ asset("storage/{$event->foto}") }}');">
            <div class="hero-slider-one" style="position: absolute; top: 0; bottom: 0; left: 0; right: 0;">
            </div>
            <div class="container custom-margin-bottom">
              <div class="row custom-margin-bottom">
                <div class="col-lg-2">
                  <div class="position-absolute" data-aos="fade-up" style="top:35%;">
                    <div class="wrapper-section">
                      <h5 class="wrapper-details" style="color:#1c3879;">
                        {{ $event->subjudul }}
                      </h5>
                      <h1 class="wrapper-details hero-title" style="color:#1c3879;" id="hero-title">{{ $event->judul }}</h1>
                      <a href="{{ url('/product/regular') }}" class="shop-btn mt-3">Belanja Sekarang</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </section>

  <section class="product-category" style="z-index: 2;position: relative;">
    <div class="container">
      <div class="section-title">
        <h5 style="color: #1c3879;">KATEGORI PAKAIAN</h5>
      </div>
      <ul class="nav nav-underline mb-3" style="display:flex; justify-content: center;">
        <li class="nav-item">
          <a class="filter nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane"
            type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Semua</a>
        </li>
        <li class="nav-item">
          <a class="filter nav-link" id="atasan-tab" data-bs-toggle="tab" data-bs-target="#lelang-tab-pane" type="button"
            role="tab" aria-controls="lelang-tab-pane" aria-selected="false" data-filter=".atasan">Atasan</a>
        </li>
        <li class="nav-item">
          <a class="filter nav-link" id="ulasan-tab" data-bs-toggle="tab" data-bs-target="#ulasan-tab-pane" type="button"
            role="tab" aria-controls="ulasan-tab-pane" aria-selected="false" data-filter=".bawahan">Bawahan</a>
        </li>
      </ul>

      <div class="category-row mt-4" role="list" aria-label="Kategori produk">
        @foreach ($productCategories as $category)
          <a href="{{ url("/product?categories=$category->slug") }}" class="category-item" role="listitem" style="text-decoration:none; color:inherit;">
            <img src="{{ asset("storage/{$category->icon}") }}" alt="{{ $category->title }}" loading="lazy">
            <div class="category-label">
              <h5>{{ $category->title }}</h5>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  <div class="content-wrapper">
    <div class="shape-wrapper">
      <div class="svg-container">
        <svg width="100%" height="100%" id="svg" viewBox="0 0 1440 490" xmlns="http://www.w3.org/2000/svg"
          class="transition duration-300 ease-in-out delay-150">
          <path
            d="M 0,500 L 0,187 C 118.1531100478469,175.94736842105263 236.3062200956938,164.89473684210526 333,184 C 429.6937799043062,203.10526315789474 504.92822966507185,252.3684210526316 592,227 C 679.0717703349281,201.6315789473684 777.980861244019,101.63157894736841 862,107 C 946.019138755981,112.36842105263159 1015.1483253588517,223.10526315789474 1109,254 C 1202.8516746411483,284.89473684210526 1321.4258373205741,235.94736842105263 1440,187 L 1440,500 L 0,500 Z"
            stroke="none" stroke-width="0" fill="#fff" fill-opacity="1"
            class="transition-all duration-300 ease-in-out delay-150 path-0" transform="rotate(-180 720 250)">
          </path>
        </svg>
      </div>
    </div>

    <section class="product arrival mt-5" style="z-index: 3;position: relative;">
      <div class="container">
        <div class="section-title">
          <h5 style="color: #1c3879;">TERBARU!</h5>
          <a href="{{ url('/product/regular') }}" class="view" style="color: #1c3879;">Lihat
            Semua</a>
        </div>
        <div class="arrival-section">
          <div class="row g-4 align-items-stretch">
            @foreach ($product->take(8) as $item)
              <div class="col-12 col-sm-6 col-lg-4 col-xl-3" data-aos="fade-up">
                <article class="catalog-product-card h-100">
                  <a href="{{ route('store.product.detail', ['store' => $item->userStore->username, 'product' => $item->slug]) }}" class="product-img">
                    <img src="{{ asset("storage/$item->thumbnail") }}" alt="{{ $item->title }}" loading="lazy">
                  </a>
                  <div class="product-info">
                    <div class="product-description">
                      <a class="catalog-product-store" href="{{ route('store.profile', ['store' => $item->userStore->username]) }}">
                        <i class="fa-solid fa-store" aria-hidden="true"></i>
                        {{ $item->userStore->name }}
                      </a>
                      <a href="{{ route('store.product.detail', ['store' => $item->userStore->username, 'product' => $item->slug]) }}"
                        class="product-details">{{ $item->title }}</a>
                      <div class="price">
                        <span class="new-price">Rp{{ number_format($item->price, 0, '', '.') }}</span>
                      </div>
                    </div>
                  </div>
                  <div class="product-cart-btn">
                    <a href="{{ route('store.product.detail', ['store' => $item->userStore->username, 'product' => $item->slug]) }}" class="product-btn">
                      Lihat produk
                    </a>
                  </div>
                </article>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>
        </div>
      </div>
    </section>

    <div class="custom-shape-divider-bottom-1720697255">
      <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
        <path
          d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z"
          opacity=".25" class="shape-fill"></path>
        <path
          d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z"
          opacity=".5" class="shape-fill"></path>
        <path
          d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z"
          class="shape-fill"></path>
      </svg>
    </div>
  </div>

  <section class="product brand" style="position: relative; z-index: 2;background: #eee;">
    <div class="container pb-5 mb-5" style="z-index: 2;">
      <div class="section-title pt-5" style="position: relative; z-index: 2;">
        <h5>BRAND PRODUK</h5>
      </div>
      <swiper-container slides-per-view="6" loop="true" navigation="false" space-between="30" autoplay-delay="1000"
        autoplay-disable-on-interaction="false">
        @foreach ($brands as $brand)
          <swiper-slide class="product p-0 border" style="border-radius: 20px;" data-aos="fade-up">
            <div class="wrapper-img p-0">
              {{-- <a href="product-sidebar.html"> --}}
                <img src="{{ asset("storage/{$brand->logo}") }}" alt="img" class="w-100 h-100" style="border-radius: 20px;">
                {{-- </a> --}}
            </div>
          </swiper-slide>
        @endforeach
      </swiper-container>
    </div>
    <div class="custom-shape-divider-bottom-1720696250">
      <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
        <path
          d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z"
          opacity=".25" class="shape-fill"></path>
        <path
          d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z"
          opacity=".5" class="shape-fill"></path>
        <path
          d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z"
          class="shape-fill"></path>
      </svg>
    </div>
  </section>
@endsection

@push('script')
  <script src="{{ asset('additional-assets/swiper-11/swiper-element.min.js') }}"></script>
@endpush

@push('js')
  <script>
    function parseCustomTags(input) {
      const pattern =
        /<#([a-fA-F0-9]{6,8}|rgb\(\d{1,3},\s?\d{1,3},\s?\d{1,3}\)|rgba\(\d{1,3},\s?\d{1,3},\s?\d{1,3},\s?0?\.?\d+\))>(.*?)<\/#\1>/g;

      const output = input.replace(pattern, (match, p1, p2) => {
        const style = p1.startsWith("rgb") ? `color: ${p1};` : `color: #${p1};`;
        return `<span style="${style}">${p2}</span>`;
      });

      return output;
    }

    const heroTitle = $(".hero-title");
    heroTitle.each(async function (index, element) {
      $(this).html(parseCustomTags($(this).text()))
    });
  </script>
@endpush