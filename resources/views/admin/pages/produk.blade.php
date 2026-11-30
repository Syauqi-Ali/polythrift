@extends('admin.layouts.index')

@section('title', 'Produk')

@push('style')
  <style>
    .modal-content {
      max-width: 50rem;
      width: 100%;
    }

    .review-form {
      width: 100%;
    }

    .modal-header {
      padding: 1rem 1.5rem;
    }

    .product-info {
      padding: 2rem;
    }

    .product-info-img {
      margin-bottom: 1.5rem;
    }

    .product-info-content h5 {
      font-size: 1.5rem;
      margin-bottom: 1rem;
      font-weight: bold;
      color: #000;
    }

    .price .new-price {
      font-size: 1rem;
      color: blue;
    }

    .product-details th,
    .product-details td {
      padding: 0.5rem 1rem;
    }

    .product-details th {
      text-align: left;
      width: 60%;
      font-weight: 600;
      padding: 10px;
      color: rgba(0, 0, 0, 0.4);
    }

    .product-info-content .product-details .inner-text {
      color: #1c3879;
    }

    .product-details td {
      text-align: left;
      width: 75%;
    }

    .product-details hr {
      margin: 1.5rem 0;
    }

    .product-info-img .product-top .slider-top-img img {
      width: 100%;
      height: 100%;
      object-fit: cover !important;
      border: 1px solid rgba(126, 163, 219, 0.4);
      border-radius: 1rem;
    }


    .product-info-img .product-top .slider-top-img {
      width: 21rem;
      height: 25.5rem;
    }

    .inner-status {
      background: rgba(110, 109, 121, 0.10);
      color: rgba(0, 0, 0, .87);
      font-size: 0.8rem;
      font-weight: 400;
      margin: 0;
      padding: 0.47rem;
      text-transform: capitalize;
    }
  </style>
@endpush

@section('content')
  <div class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
      <h5 class="mb-0">Daftar Produk</h5>

      <form method="GET" action="{{ route('admin.produk.index') }}"
        class="d-flex align-items-center gap-2 flex-nowrap">
        <input type="hidden" name="status" value="{{ request('status') }}">
        <input type="search" name="search" value="{{ request('search') }}"
          class="form-control" placeholder="Cari produk..." style="min-width:220px">
        <button type="submit" class="btn flex-shrink-0" style="background:#7367f0;color:#fff">Cari</button>
      </form>
    </div>

    <div class="card-body">
      @include('components.show-errors')
      
      <ul class="nav nav-pills mb-3">
        <li class="nav-item">
          <a class="nav-link {{ request('status') ? '' : 'active' }}"
            href="{{ route('admin.produk.index', array_filter(['search' => request('search')])) }}">Semua</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request('status') === 'active' ? 'active' : '' }}"
            href="{{ route('admin.produk.index', ['status' => 'active', 'search' => request('search')]) }}">Aktif</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request('status') === 'inactive' ? 'active' : '' }}"
            href="{{ route('admin.produk.index', ['status' => 'inactive', 'search' => request('search')]) }}">Tidak Aktif</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request('status') === 'sold' ? 'active' : '' }}"
            href="{{ route('admin.produk.index', ['status' => 'sold', 'search' => request('search')]) }}">Terjual</a>
        </li>
      </ul>

      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead class="table-light">
            <tr>
              <th>NO.</th>
              <th>PRODUK</th>
              <th>GAMBAR</th>
              <th>TOKO</th>
              <th>KATEGORI</th>
              <th>HARGA</th>
              <th class="text-center">STATUS</th>
              <th class="text-center">DETAIL</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($products as $item)
              <tr>
                <td>{{ $products->firstItem() + $loop->index }}</td>
                <td>{{ $item->title }}</td>
                <td>
                  @if ($item->thumbnail)
                    <img src="{{ asset('storage/'.$item->thumbnail) }}" class="rounded-3"
                      height="96" alt="{{ $item->title }}" loading="lazy">
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
                <td>{{ $item->userstore?->name ?: '-' }}</td>
                <td>{{ $item->categories->pluck('title')->join(', ') ?: '-' }}</td>
                <td>Rp {{ number_format($item->price ?? 0, 0, ',', '.') }}</td>
                <td class="text-center">
                  <div class="d-flex justify-content-center align-items-center gap-2">
                    @php
                      $statusLabels = [
                        'active' => ['Aktif', 'success'],
                        'inactive' => ['Tidak Aktif', 'danger'],
                        'sold' => ['Terjual', 'primary'],
                      ];
                      [$statusLabel, $statusColor] = $statusLabels[$item->status] ?? ['Tidak Diketahui', 'secondary'];
                    @endphp
                    <span class="badge bg-{{ $statusColor }}">{{ $statusLabel }}</span>

                    <div class="dropdown">
                      <button type="button" class="btn btn-sm btn-light dropdown-toggle"
                        data-bs-toggle="dropdown" aria-expanded="false">Ubah</button>
                      <ul class="dropdown-menu dropdown-menu-end">
                        @foreach ([
                          'active' => 'Aktif',
                          'inactive' => 'Tidak Aktif',
                          'sold' => 'Terjual',
                        ] as $statusValue => $statusText)
                          <li>
                            <form action="{{ route('admin.produk.update', $item) }}" method="POST">
                              @csrf
                              @method('PUT')
                              <input type="hidden" name="status" value="{{ $statusValue }}">
                              <button type="submit" class="dropdown-item">{{ $statusText }}</button>
                            </form>
                          </li>
                        @endforeach
                      </ul>
                    </div>
                  </div>
                </td>
                <td class="text-center">
                  <button type="button" class="btn btn-sm product-detail-btn"
                    style="background:#7367f0;color:#fff" data-bs-toggle="modal"
                    data-bs-target="#detailProductModal"
                    data-image="{{ asset('storage/'.$item->thumbnail) }}"
                    data-title="{{ $item->title }}"
                    data-price="Rp {{ number_format($item->price ?? 0, 0, ',', '.') }}"
                    data-store="{{ $item->userstore?->name ?: '-' }}"
                    data-categories="{{ $item->categories->pluck('title')->join(', ') ?: '-' }}"
                    data-brand="{{ $item->brand?->title ?: '-' }}"
                    data-size="{{ $item->size ?: '-' }}"
                    data-color="{{ $item->color ?: '-' }}"
                    data-status="{{ $statusLabel }}"
                    data-description="{{ $item->description ?: '-' }}">
                    <i class="ti ti-eye"></i>
                  </button>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center text-muted py-4">Tidak ada produk ditemukan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($products->hasPages())
        <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
          <small class="text-muted">
            Menampilkan {{ $products->firstItem() }} sampai {{ $products->lastItem() }} dari {{ $products->total() }} hasil
          </small>
          <nav aria-label="Navigasi halaman produk">
            {{ $products->onEachSide(1)->links('pagination::bootstrap-5') }}
          </nav>
        </div>
      @else
        <div class="mt-3">
          <small class="text-muted">Menampilkan {{ $products->count() }} dari {{ $products->total() }} hasil</small>
        </div>
      @endif
    </div>
  </div>

  <div class="modal fade" id="detailProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Detail Produk</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="row g-4">
            <div class="col-md-5">
              <img id="detailProductImage" src="" class="rounded-3 w-100"
                style="max-height:320px;object-fit:cover" alt="Gambar produk">
            </div>
            <div class="col-md-7">
              <h5 id="detailProductTitle" class="fw-bold"></h5>
              <p class="text-primary fw-semibold" id="detailProductPrice"></p>
              <hr>
              <dl class="row mb-0">
                <dt class="col-sm-4">Toko</dt><dd class="col-sm-8" id="detailProductStore"></dd>
                <dt class="col-sm-4">Kategori</dt><dd class="col-sm-8" id="detailProductCategories"></dd>
                <dt class="col-sm-4">Brand</dt><dd class="col-sm-8" id="detailProductBrand"></dd>
                <dt class="col-sm-4">Ukuran</dt><dd class="col-sm-8" id="detailProductSize"></dd>
                <dt class="col-sm-4">Warna</dt><dd class="col-sm-8" id="detailProductColor"></dd>
                <dt class="col-sm-4">Status</dt><dd class="col-sm-8" id="detailProductStatus"></dd>
                <dt class="col-sm-4">Deskripsi</dt><dd class="col-sm-8" id="detailProductDescription"></dd>
              </dl>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('js')
  <script>
    document.querySelectorAll('.product-detail-btn').forEach(function(button) {
      button.addEventListener('click', function() {
        document.getElementById('detailProductImage').src = this.dataset.image;
        document.getElementById('detailProductTitle').textContent = this.dataset.title;
        document.getElementById('detailProductPrice').textContent = this.dataset.price;
        document.getElementById('detailProductStore').textContent = this.dataset.store;
        document.getElementById('detailProductCategories').textContent = this.dataset.categories;
        document.getElementById('detailProductBrand').textContent = this.dataset.brand;
        document.getElementById('detailProductSize').textContent = this.dataset.size;
        document.getElementById('detailProductColor').textContent = this.dataset.color;
        document.getElementById('detailProductStatus').textContent = this.dataset.status;
        document.getElementById('detailProductDescription').textContent = this.dataset.description;
      });
    });
  </script>
@endpush
