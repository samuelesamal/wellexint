<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php($pageTitle = trim($__env->yieldContent('title')))
    <title>{{ $pageTitle && $pageTitle !== config('site.legal_name') ? $pageTitle.' - '.config('site.name') : config('site.legal_name') }}</title>
    <meta name="description" content="@yield('description', config('site.tagline'))">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    @foreach (['bootstrap.min', 'slicknav', 'animate.min', 'magnific-popup', 'fontawesome-all.min', 'themify-icons', 'slick', 'style'] as $css)
        <link rel="stylesheet" href="{{ asset("assets/css/{$css}.css") }}?v={{ filemtime(public_path("assets/css/{$css}.css")) }}">
    @endforeach
    @stack('styles')
</head>

<body class="body-bg">
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="preloader-circle"></div>
                <div class="preloader-img pere-text">
                    <img src="{{ asset('assets/img/logo/loder.jpg') }}" alt="">
                </div>
            </div>
        </div>
    </div>

    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <div id="back-top">
        <a title="Go to Top" href="#"><i class="fas fa-level-up-alt"></i></a>
    </div>

    @foreach (['vendor/jquery-1.12.4.min', 'popper.min', 'bootstrap.min', 'jquery.slicknav.min', 'slick.min', 'jquery.magnific-popup', 'main'] as $js)
        <script src="{{ asset("assets/js/{$js}.js") }}?v={{ filemtime(public_path("assets/js/{$js}.js")) }}"></script>
    @endforeach
    @stack('scripts')
</body>
</html>
