<!doctype html>

<html lang="id" class="layout-compact dark-style layout-menu-fixed layout-navbar-fixed" dir="ltr"
  data-theme="theme-default" data-template="vertical-menu-template-no-customizer">

<head>
  <meta charset="utf-8" />
  <meta name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
  <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">

  @hasSection('title')
    <title>{{ $__env->yieldContent('title') }} &bullet; {{ config('app.name') }}</title>
  @else
    <title>{{ config('app.name') }}</title>
  @endif

  <meta name="description" content="" />

  <meta name="application-name" content="&nbsp;" />
  <meta name="msapplication-TileColor" content="#FFFFFF" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap"
    rel="stylesheet" />


  <link rel="stylesheet" href="{{ asset('additional-assets/datatables/datatables.min.css') }}">

  <!-- Icons -->
  <link rel="stylesheet" href="{{ asset('template-assets/admin/assets/vendor/fonts/fontawesome.css') }}" />
  <link rel="stylesheet" href="{{ asset('template-assets/admin/assets/vendor/fonts/tabler-icons.css') }}" />
  <link rel="stylesheet" href="{{ asset('template-assets/admin/assets/vendor/fonts/flag-icons.css') }}" />

  <!-- Core CSS -->
  <script>
    (function() {
      const themes = {
        light: {
          core: @json(asset('template-assets/admin/assets/vendor/css/rtl/core.css')),
          theme: @json(asset('template-assets/admin/assets/vendor/css/rtl/theme-bordered.css'))
        },
        dark: {
          core: @json(asset('template-assets/admin/assets/vendor/css/rtl/core-dark.css')),
          theme: @json(asset('template-assets/admin/assets/vendor/css/rtl/theme-bordered-dark.css'))
        }
      };

      let selectedTheme = 'light';
      try {
        const savedTheme = localStorage.getItem('theme');
        selectedTheme = savedTheme === 'dark' || savedTheme === 'light'
          ? savedTheme
          : (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
      } catch (error) {
        selectedTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
      }

      document.write(
        '<link rel="stylesheet" id="stylesheet-core" href="' + themes[selectedTheme].core + '">' +
        '<link rel="stylesheet" id="stylesheet-theme" href="' + themes[selectedTheme].theme + '">'
      );
    })();
  </script>
  <link rel="stylesheet" href="{{ asset('template-assets/admin/assets/css/demo.css') }}" />

  <!-- Vendors CSS -->
  <link rel="stylesheet" href="{{ asset('template-assets/admin/assets/vendor/libs/node-waves/node-waves.css') }}" />
  <link rel="stylesheet"
    href="{{ asset('template-assets/admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
  <link rel="stylesheet" href="{{ asset('template-assets/admin/assets/vendor/libs/typeahead-js/typeahead.css') }}" />

  <link href="{{ asset('additional-assets/summernote-0.8.20/summernote-lite.css') }}" rel="stylesheet" />

  <style>
    body.poly-admin {
      --bs-primary: #1c3879;
      --bs-primary-rgb: 28, 56, 121;
      --bs-body-bg: #fbfaf7;
      --bs-body-color: #242a36;
      --bs-border-color: #ece8df;
      background: #fbfaf7 !important;
      color: #242a36 !important;
    }

    body.poly-admin .layout-page,
    body.poly-admin .content-wrapper {
      background: #fbfaf7 !important;
      color: #242a36;
    }

    body.poly-admin .layout-menu {
      border-right: 1px solid #ece8df;
      background: #fff !important;
    }

    body.poly-admin .app-brand {
      border-bottom: 1px solid #f3f0e8;
    }

    body.poly-admin .menu-header-text {
      color: #b68b43 !important;
      font-weight: 700;
      letter-spacing: .04em;
    }

    body.poly-admin .menu-item .menu-link {
      border-radius: .65rem;
      color: #687080 !important;
      transition: background-color .18s ease, color .18s ease;
    }

    body.poly-admin .menu-item .menu-link .menu-icon {
      color: #8d929c !important;
    }

    body.poly-admin .menu-item:not(.active) .menu-link:hover {
      background: #f3f0e8 !important;
      color: #1c3879 !important;
    }

    body.poly-admin .menu-item:not(.active) .menu-link:hover .menu-icon {
      color: #b68b43 !important;
    }

    body.poly-admin .menu-item.active,
    body.poly-admin .menu-item.active > .menu-link {
      background: #1c3879 !important;
      color: #fff !important;
    }

    body.poly-admin .menu-item.active > .menu-link {
      box-shadow: 0 .35rem .85rem rgba(28, 56, 121, .18);
    }

    body.poly-admin .menu-item.active > .menu-link .menu-icon {
      color: #fff !important;
    }

    body.poly-admin #layout-navbar,
    body.poly-admin .content-footer {
      border-color: #ece8df !important;
      background: #fff !important;
      color: #242a36;
    }

    body.poly-admin .card,
    body.poly-admin .modal-content,
    body.poly-admin .dropdown-menu {
      border-color: #ece8df;
      border-radius: .85rem;
      background-color: #fff;
      color: #242a36;
      box-shadow: 0 .35rem 1.2rem rgba(35, 44, 64, .04);
    }

    body.poly-admin .card-header,
    body.poly-admin .modal-header,
    body.poly-admin .modal-footer {
      border-color: #ece8df;
      background-color: #fff;
    }

    body.poly-admin .card-header h1,
    body.poly-admin .card-header h2,
    body.poly-admin .card-header h3,
    body.poly-admin .card-header h4,
    body.poly-admin .card-header h5,
    body.poly-admin .modal-title {
      color: #1c3879;
      font-weight: 700;
    }

    body.poly-admin .table {
      --bs-table-color: #242a36;
      --bs-table-border-color: #ece8df;
      --bs-table-striped-bg: #fbfaf7;
      --bs-table-hover-bg: #f3f0e8;
      color: #242a36;
    }

    body.poly-admin .table thead,
    body.poly-admin .table > :not(caption) > * > .table-light {
      --bs-table-bg: #f3f0e8;
      --bs-table-color: #1c3879;
    }

    body.poly-admin .nav-pills .nav-link {
      border-radius: .5rem;
      color: #1c3879;
    }

    body.poly-admin .nav-pills .nav-link.active {
      background: #1c3879 !important;
      color: #fff !important;
      box-shadow: 0 .25rem .65rem rgba(28, 56, 121, .16);
    }

    body.poly-admin .nav-pills .nav-link:not(.active):hover {
      background: #f3f0e8;
      color: #b68b43;
    }

    body.poly-admin .btn-primary,
    body.poly-admin .btn-primary:hover,
    body.poly-admin .btn-primary:focus,
    body.poly-admin .btn-primary:active {
      --bs-btn-bg: #1c3879;
      --bs-btn-border-color: #1c3879;
      --bs-btn-hover-bg: #152b5e;
      --bs-btn-hover-border-color: #152b5e;
      --bs-btn-active-bg: #152b5e;
      --bs-btn-active-border-color: #152b5e;
      --bs-btn-focus-shadow-rgb: 28, 56, 121;
    }

    body.poly-admin .btn-outline-primary {
      --bs-btn-color: #1c3879;
      --bs-btn-border-color: #1c3879;
      --bs-btn-hover-bg: #1c3879;
      --bs-btn-hover-border-color: #1c3879;
      --bs-btn-active-bg: #1c3879;
      --bs-btn-active-border-color: #1c3879;
      --bs-btn-focus-shadow-rgb: 28, 56, 121;
    }

    body.poly-admin .btn:not([class*="btn-outline"]):not(.btn-danger):not(.btn-success):not(.btn-warning):not(.btn-info):not(.btn-light):not(.btn-secondary):not(.btn-dark):not(.btn-label-primary):not(.btn-label-info):not(.btn-label-warning),
    body.poly-admin button[style*="7367f0"],
    body.poly-admin a[style*="7367f0"] {
      border-color: #1c3879 !important;
      background-color: #1c3879 !important;
      color: #fff !important;
    }

    body.poly-admin .btn:not([class*="btn-outline"]):not(.btn-danger):not(.btn-success):not(.btn-warning):not(.btn-info):not(.btn-light):not(.btn-secondary):not(.btn-dark):not(.btn-label-primary):not(.btn-label-info):not(.btn-label-warning):hover,
    body.poly-admin button[style*="7367f0"]:hover,
    body.poly-admin a[style*="7367f0"]:hover {
      border-color: #152b5e !important;
      background-color: #152b5e !important;
    }

    body.poly-admin .text-primary,
    body.poly-admin a:not(.btn) {
      color: #1c3879;
    }

    body.poly-admin a:not(.btn):hover {
      color: #b68b43;
    }

    body.poly-admin .form-control:focus,
    body.poly-admin .form-select:focus {
      border-color: #b68b43;
      box-shadow: 0 0 0 .2rem rgba(182, 139, 67, .18);
    }

    body.poly-admin .pagination .page-link,
    body.poly-admin div.dt-container .dt-paging-button {
      border-color: #ece8df !important;
      color: #1c3879 !important;
    }

    body.poly-admin .pagination .page-item.active .page-link,
    body.poly-admin div.dt-container .dt-paging-button.current {
      border-color: #1c3879 !important;
      background: #1c3879 !important;
      color: #fff !important;
    }

    body.poly-admin .pagination .page-item.disabled .page-link,
    body.poly-admin div.dt-container .dt-paging-button.disabled {
      border-color: #ece8df !important;
      background: #f3f0e8 !important;
      color: #8d929c !important;
    }

    body.poly-admin .dropdown-item:active {
      background: #1c3879;
    }

    body.poly-admin .dropdown-item:hover {
      background: #f3f0e8;
      color: #1c3879;
    }

    .menu-item.active {
      background-color: #0000;
    }

    .dt-info {
      margin-left: 10%;
    }

    div.dt-container div.dt-paging {
      margin: 0;
      margin-right: 10%;
      margin-left: -10%;
    }

    /* Pagination global untuk Laravel dan DataTable */
    .pagination,
    div.dt-container nav {
      margin: 0;
      gap: 0.35rem;
      flex-wrap: wrap;
    }

    .pagination .page-link,
    div.dt-container .dt-paging-button {
      min-width: 38px;
      min-height: 38px;
      border: 1px solid #dbdade !important;
      border-radius: 0.375rem !important;
      color: #7367f0;
      background: #fff;
      text-align: center;
      line-height: 38px;
      padding: 0 0.65rem;
    }

    .pagination .page-item.active .page-link,
    div.dt-container .dt-paging-button.current {
      border-color: #7367f0 !important;
      background: #7367f0 !important;
      color: #fff !important;
    }

    .pagination .page-item.disabled .page-link,
    div.dt-container .dt-paging-button.disabled {
      border-color: #dbdade !important;
      background: #f4f4f4 !important;
      color: #b4b2bb !important;
      cursor: default;
    }

    @media (max-width: 576px) {
      .pagination {
        justify-content: center;
      }

      div.dt-container div.dt-paging {
        margin: 0;
      }

      .pagination .page-link,
      div.dt-container .dt-paging-button {
        min-width: 34px;
        min-height: 34px;
        line-height: 34px;
      }
    }


    ::-webkit-scrollbar {
      width: 5px;
      height: 5px;
    }

    ::-webkit-scrollbar-track {
      background: #f1f1f1;
    }

    ::-webkit-scrollbar-thumb {
      background: #888;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: #555;
    }


    input[type="date"]::before {
      position: absolute;
      color: lightgray;
      content: attr(placeholder);
      margin-right: 122px;
    }

    input[type="date"]:valid::before,
    input[type="date"]:focus::before {
      content: "" !important;
      display: none;
    }

    input[type="date"]:invalid {
      color: transparent !important;
    }
  </style>

  <!-- Page CSS -->
  @stack('link')
  @yield('link')

  <!-- Helpers -->
  <script src="{{ asset('template-assets/admin/assets/vendor/js/helpers.js') }}"></script>
  <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
  <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
  <script src="{{ asset('template-assets/admin/assets/js/config.js') }}"></script>

  @stack('style')
  @yield('style')
</head>

<body class="{{ request()->routeIs('admin.*') ? 'poly-admin' : '' }} {{ request()->routeIs('admin.index') ? 'poly-admin-dashboard' : '' }}">
  <!-- Layout wrapper -->
  <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
      @include('admin.layouts.partials.sidebar')

      <!-- Layout container -->
      <div class="layout-page">
        @include('admin.layouts.partials.navbar')

        <!-- Content wrapper -->
        <div class="content-wrapper">
          <!-- Content -->

          <div class="container-fluid flex-grow-1 container-p-y">
            @yield('content')
          </div>
          <!-- / Content -->

          <!-- Footer -->
          <footer class="content-footer footer bg-footer-theme">
            <div class="container-fluid">
              <div
                class="footer-container d-flex align-items-center justify-content-between py-2 flex-md-row flex-column">
                <div>
                  ©
                  <script>
                    document.write(new Date().getFullYear());
                  </script>
                  made by
                  <a href="{{ url('/') }}" target="_blank" class="footer-link text-primary fw-medium">Poliwangi
                    Kelompok gatau</a>
                </div>
              </div>
            </div>
          </footer>
          <!-- / Footer -->

          <div class="content-backdrop fade"></div>
        </div>
        <!-- Content wrapper -->
      </div>
      <!-- / Layout page -->
    </div>

    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>

    <!-- Drag Target Area To SlideIn Menu On Small Screens -->
    <div class="drag-target"></div>
  </div>
  <!-- / Layout wrapper -->

  <script src="{{ asset('template-assets/admin/assets/vendor/libs/jquery/jquery.js') }}"></script>
  <script src="{{ asset('template-assets/admin/assets/vendor/libs/popper/popper.js') }}"></script>
  <script src="{{ asset('template-assets/admin/assets/vendor/js/bootstrap.js') }}"></script>
  <script src="{{ asset('template-assets/admin/assets/vendor/libs/node-waves/node-waves.js') }}"></script>
  <script src="{{ asset('template-assets/admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
  <script src="{{ asset('template-assets/admin/assets/vendor/libs/hammer/hammer.js') }}"></script>
  <script src="{{ asset('template-assets/admin/assets/vendor/libs/i18n/i18n.js') }}"></script>
  <script src="{{ asset('template-assets/admin/assets/vendor/libs/typeahead-js/typeahead.js') }}"></script>
  <script src="{{ asset('template-assets/admin/assets/vendor/js/menu.js') }}"></script>
  <!-- endbuild -->

  <!-- Vendors JS -->
  <script src="{{ asset('additional-assets/sweetalert2-11.12.0/sweetalert2.all.js') }}"></script>

  <!-- Main JS -->
  <script src="{{ asset('template-assets/admin/assets/js/main.js') }}"></script>

  <!-- Page JS -->
  <script src="{{ asset('template-assets/admin/assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
  <script src="{{ asset('template-assets/admin/assets/js/app-ecommerce-dashboard.js') }}"></script>

  @stack('scripts')
  @yield('scripts')

  <!-- Vendors JS -->
  @include('components.sweetalert')

  <script>
    function confirmDeletion(callback) {
      Swal.fire({
        title: "Apa kamu yakin?",
        text: "Anda tidak akan dapat mengembalikan ini!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Ya, Hapus"
      }).then((result) => {
        if (result.isConfirmed) {
          callback();
        }
      });
    }
  </script>
  @yield('js')
  @stack('js')
</body>

</html>