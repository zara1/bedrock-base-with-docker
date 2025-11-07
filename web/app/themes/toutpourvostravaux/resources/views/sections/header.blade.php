<header class="banner">
  <div class="container-fluid">
    <div class="container">
      <a class="brand" href="{{ home_url('/') }}">
        {!! $siteName !!}
      </a>
    </div>
    @if (has_nav_menu('primary_navigation'))
      <nav class="navbar navbar-expand-lg navbar-light bg-light"
        aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}">
        <div class="container">
          <a class="navbar-brand" href="#">BrandName</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          @include('partials.nav')
        </div>
      </nav>
    @endif
  </div>
</header>