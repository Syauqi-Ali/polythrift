<header id="header" class="header" style="background: white;z-index:50;position: relative;">
  @include('landing.layouts.partials.navbar')
  @includeWhen(!request()->routeIs(['login', 'register', 'seller.*']), 'landing.layouts.partials.navbar-bottom')
</header>
