<!DOCTYPE html>
// ==========================================
// Nama  : Argyka Pratama
// NIM   : 10121175
// ==========================================
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Dashboard')</title>

    <!-- Fonts and Styles -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet" />
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet" />
  </head>
  <body id="page-top">
    <div id="wrapper">
      @include('partials.sidebar')

      <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
          @include('partials.topbar')
          <div class="container-fluid">
            @yield('content')
          </div>
        </div>

        @include('partials.footer')
      </div>
    </div>

    @include('partials.logout-modal')

    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
  </body>
</html>
