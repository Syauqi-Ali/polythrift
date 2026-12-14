<div class="col-lg-3 pt-5 h-100">
  <div class="" style="top: 80px;" id="filter">
    <ul class="nav nav-pills justify-content-around sidebar gap-3 bg-body-secondary p-3" id="myTab" role="tablist"
      style="border-top-left-radius: 2rem; border-top-right-radius: 2rem;">
      <li class="nav-item" role="presentation">
        <button class="nav-link active position-relative" id="home-tab" data-bs-toggle="tab"
          data-bs-target="#category-tab" type="button" role="tab" aria-controls="category-tab"
          aria-selected="true">Kategori
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-info"
            style="display: none;" id="categoriesCount">0</span>
        </button>
      </li>
      @if (Route::currentRouteName() == 'searchProduct')
        <li class="nav-item" role="presentation">
          <button class="nav-link position-relative" id="home-tab" data-bs-toggle="tab" data-bs-target="#tipe-tab"
            type="button" role="tab" aria-controls="type-tab">Tipe
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-info"
              style="display: none;" id="typeCount">0</span>
          </button>
        </li>
      @endif
      <li class="nav-item" role="presentation">
        <button class="nav-link position-relative" id="profile-tab" data-bs-toggle="tab" data-bs-target="#brand-tab"
          type="button" role="tab" aria-controls="brand-tab" aria-selected="false">Brand
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-info"
            style="display: none;" id="brandsCount">0</span>
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link position-relative" id="contact-tab" data-bs-toggle="tab" data-bs-target="#color-tab"
          type="button" role="tab" aria-controls="color-tab" aria-selected="false">Warna
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-info"
            style="display: none;" id="colorsCount">0</span>
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link position-relative" id="contact-tab" data-bs-toggle="tab" data-bs-target="#size-tab"
          type="button" role="tab" aria-controls="size-tab" aria-selected="false">Ukuran
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-info"
            style="display: none;" id="sizesCount">0</span>
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link position-relative" id="contact-tab" data-bs-toggle="tab" data-bs-target="#price-tab"
          type="button" role="tab" aria-controls="price-tab" aria-selected="false">Harga
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-info"
            style="display: none;" id="priceCount">0</span>
        </button>
      </li>
    </ul>
    <div class="tab-content sidebar-section bg-body-tertiary" id="myTabContent"
      style="border-top-left-radius: unset; border-top-right-radius: unset">
      <div class="tab-pane fade show active sidebar-wrapper" id="category-tab" role="tabpanel"
        aria-labelledby="category-tab" tabindex="0">
        <div class="sidebar-item">
          <ul class="sidebar-list">
            @foreach ($categories as $item)
              <li>
                <input type="checkbox" id="{{ $item->id }}" name="categories[]" value="{{ $item->slug }}"
                  @checked(in_array($item->slug, explode(',', request()->categories))) />
                <label for="{{ $item->id }}">{{ $item->title }}</label>
              </li>
            @endforeach
          </ul>
        </div>
      </div>
      @if (Route::currentRouteName() == 'searchProduct')
        <div class="tab-pane fade sidebar-wrapper" id="tipe-tab" role="tabpanel" aria-labelledby="category-tab"
          tabindex="0">
          <div class="sidebar-item">
            <ul class="sidebar-list">
              <li>
                <input type="checkbox" id="reguler" name="type[]" value="reguler" @checked(count($products) > 0)>
                <label for="reguler">Reguler</label>
              </li>
            </ul>
          </div>
        </div>
      @endif
      <div class="tab-pane fade sidebar-wrapper" id="brand-tab" role="tabpanel" aria-labelledby="brand-tab"
        tabindex="0">
        <div class="sidebar-item">
          <ul class="sidebar-list">
            @foreach ($brands as $item)
              <li>
                <input type="checkbox" id="brands-{{ $item->id }}" name="brands[]" value="{{ $item->title }}"
                  @checked(in_array($item->slug, explode(',', request()->brands))) />
                <label for="brands-{{ $item->id }}">{{ $item->title }}</label>
              </li>
            @endforeach
          </ul>
        </div>
      </div>
      <div class="tab-pane fade sidebar-wrapper" id="color-tab" role="tabpanel" aria-labelledby="color-tab"
        tabindex="0">
        <div class="sidebar-item">
          <ul class="sidebar-list">
            @foreach ($colors as $item)
              <li>
                <input type="checkbox" id="{{ $item }}" name="colors[]" value="{{ $item }}"
                  @checked(in_array($item, explode(',', request()->colors))) />
                <label for="{{ $item }}" class="text-capitalize">{{ $item }}</label>
              </li>
            @endforeach
          </ul>
        </div>
      </div>
      <div class="tab-pane fade sidebar-wrapper" id="size-tab" role="tabpanel" aria-labelledby="size-tab"
        tabindex="0">
        <div class="sidebar-item">
          <ul class="sidebar-list">
            @foreach ($sizes as $item)
              <li>
                <input type="checkbox" id="{{ $item }}" name="sizes[]" value="{{ $item }}"
                  @checked(in_array($item, explode(',', request()->sizes))) />
                <label for="{{ $item }}" class="text-capitalize">{{ $item }}</label>
              </li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

@push('js')
  <script>
    $(document).ready(function() {
      var $filter = $('#filter');
      var stickyTop = $filter.offset().top;
      var $footer = $('#footer'); // Ganti selector ini dengan selector footer yang tepat

      $(window).on('scroll', function() {
        if (!window.matchMedia("(max-width: 992px)").matches) {
          var filterWidth = $filter.width();
          var footerTop = $footer.offset().top;
          requestAnimationFrame(function() {
            var windowTop = $(window).scrollTop();
            var filterHeight = $filter.outerHeight();

            if (stickyTop < windowTop) {
              var newTop = windowTop + filterHeight + 125; // Menghitung posisi top elemen

              if (newTop < footerTop) {
                $filter.css({
                  position: 'fixed',
                  top: '125px',
                  width: filterWidth
                });
              } else {
                $filter.css({
                  position: 'absolute',
                  top: footerTop - filterHeight - 50,
                  width: filterWidth
                });
              }
            } else {
              $filter.css({
                position: 'relative',
                top: '',
                width: ''
              });
            }
          });
        }
      });
    });
  </script>
@endpush
