<header>
    <div class="header-area header-transparent">
        <div class="main-header header-sticky">
            <div class="container-fluid">
                <div class="menu-wrapper d-flex align-items-center justify-content-between">
                    <div class="logo">
                        <a href="{{ route('home') }}"><img src="{{ asset('assets/img/logo/logo-header.png') }}" alt="{{ config('site.name') }}" class="site-logo"></a>
                    </div>
                    <div class="main-menu f-right d-none d-lg-block">
                        <nav>
                            <ul id="navigation">
                                @foreach (config('site.nav') as $route => $label)
                                    <li @class(['active' => request()->routeIs($route === 'services.index' ? 'services.*' : $route)])>
                                        <a href="{{ route($route) }}">{{ $label }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </nav>
                    </div>
                    <div class="header-btns d-none d-lg-block f-right">
                        <a href="{{ route('contact') }}" class="btn header-btn">Book a Visit</a>
                    </div>
                    <div class="col-12">
                        <div class="mobile_menu d-block d-lg-none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
