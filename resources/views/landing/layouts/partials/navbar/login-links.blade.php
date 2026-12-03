<style>
  .header-favourite .wishlist-count {
    position: absolute;
    top: -10px;
    right: -10px;
    background-color: #dc3545;
    color: white;
    border-radius: 50%;
    padding: 1px 6px;
    font-size: 0.75em;
    display: flex;
    align-items: center;
    justify-content: center;
  }
</style>

@if (request()->routeIs(['register', 'login']))
  <div class="header-user">
    <a href="{{ url('/') }}" class="d-flex gap-2 align-items-center lh-1">
      <i style="font-size: 1em" class="fas fa-arrow-left"></i>
      <span>Kembali</span>
    </a>
  </div>
@elseif(auth()->check() && auth()->user()->getUserRoleInstance()->value === 'admin')
  <div class="header-user d-flex gap-4 h-100">
    <a href="{{ route('admin.index') }}" class="d-flex gap-3 align-items-center lh-1">
      <span>Ke Dasbor</span>
      <i style="font-size: 1.25em" class="fas fa-arrow-right"></i>
    </a>
  </div>
@elseif(auth()->check())
  {{-- ICON PROFILE --}}
  <div class="header-cart header-right-dropdown">
    <a href="javascript:void(0)" class="cart-item">
      <span>
        <i class="fas fa-user"></i>
      </span>
    </a>

    <div class="cart-submenu">
      <div class="cart-wrapper-section">
        @if (auth()->user()->store)
          <div class="mb-4 row">
            <div class="col-3">
              <div class="ratio ratio-1x1 flex-shrink-0 w-100">
                <img src="{{ auth()->user()->store->avatar() }}" alt="{{ auth()->user()->store->name }}"
                  class="object-fit-cover rounded-circle" />
              </div>
            </div>
            <div class="col-9 d-flex flex-column gap-1">
              <p class="fw-bold mb-0 text-truncate">{{ auth()->user()->store->name }}</p>
              <p class="mb-0 opacity-75 text-truncate">{{ '@' . auth()->user()->store->username }}</p>
            </div>
          </div>
        @else
          <div class="mb-4 row">
            <div class="col-3">
              <div class="ratio ratio-1x1 flex-shrink-0 w-100">
                <img
                  src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('template-assets/front/assets/images/homepage-one/sallers-cover.png') }}"
                  alt="{{ auth()->user()->name }}"
                  class="object-fit-cover rounded-circle" />
              </div>
            </div>
            <div class="col-9 d-flex flex-column gap-1">
              <p class="fw-bold mb-0 text-truncate">{{ auth()->user()->name }}</p>
              <p class="mb-0 opacity-75 text-truncate">{{ auth()->user()->email }}</p>
            </div>
          </div>
        @endif

        <div class="cart-btn">
          @if (auth()->user()->store && !request()->routeIs('store.dashboard'))
            <a href="{{ route('store.dashboard') }}" class="shop-btn view-btn">Ke Dasbor Toko</a>
          @elseif(auth()->user()->store && request()->routeIs('store.dashboard'))
            <a href="{{ route('store.profile', auth()->user()->store->username) }}" class="shop-btn view-btn">Ke
              Toko</a>
          @endif
          @if (!auth()->user()->store)
            <a href="{{ route('dashboard') }}" class="shop-btn view-btn">Ke Marketplace</a>
          @endif
          <a href="#" class="shop-btn checkout-btn" id="logout-link">Keluar</a>

          <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
          </form>
        </div>
      </div>
    </div>
  </div>
@else
  <div class="header-user d-flex gap-4 h-100">
    <a href="{{ route('register') }}" class="d-flex gap-3 align-items-center lh-1">
      <i style="font-size: 1.125em" class="fas fa-user-plus"></i>
      <span>Daftar</span>
    </a>
    <div class="vr"></div>
    <a href="{{ route('login') }}" class="d-flex gap-3 align-items-center lh-1">
      <i style="font-size: 1.125em" class="fas fa-sign-in-alt"></i>
      <span>Masuk</span>
    </a>
  </div>
@endif

@push('js')
  <script>
    document.getElementById('logout-link')?.addEventListener('click', function(event) {
      event.preventDefault();
      document.getElementById('logout-form').submit();
    });
  </script>
@endpush
