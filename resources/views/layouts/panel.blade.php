<!doctype html>
<html lang="en">

  <head>
    <meta charset="utf-8" />
    <meta name="description"
      content="PolyThrift, sebuah website jual beli barang bekas yang layak dipakai" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">

    <meta name="application-name" content="&nbsp;" />
    <meta name="msapplication-TileColor" content="#FFFFFF" />

    <title>
        @hasSection('title')
            @yield('title') &bullet; {{ config('app.name') }}
        @else
            {{ config('app.name') }}
        @endif
    </title>

    <link rel="stylesheet" href="{{ asset('additional-assets/toastr-2.1.4/toastr.min.css') }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100..900&Inter:wght@100..900&family=Jost:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('additional-assets/fontawesome-free-6.5.2/css/all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('additional-assets/tabler-icons-3.4.0/tabler-icons.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('template-assets/front/css/swiper10-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template-assets/front/css/bootstrap-5.3.2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template-assets/front/css/nouislider.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template-assets/front/css/aos-3.0.0.css') }}">
    <link rel="stylesheet" href="{{ asset('template-assets/front/css/style.css') }}">
    <link href="{{ asset('additional-assets/summernote-0.8.20/summernote.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('vendor/flasher/flasher.min.css') }}">

    <script src="{{ asset('vendor/flasher/flasher.min.js') }}"></script>

    <style>
      .header-right-dropdown>div {
        right: 0 !important;
        left: unset !important;
      }

      .submitLoading {
        pointer-events: none !important;
        filter: brightness(0.5) !important;
      }
    </style>

    @stack('link')
    @yield('link')

    @stack('style')
    @yield('style')
  </head>

  <body>
    @include('landing.layouts.partials.header')

    <section class="user-panel py-5">
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-3">
            @include('landing.layouts.partials.sidebar-user')
          </div>
          <div class="col-lg-9">
            @yield('content')
          </div>
        </div>
      </div>
    </section>

    @include('landing.layouts.partials.footer')