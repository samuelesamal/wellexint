@php($contact = config('site.contact'))
<footer>
    <div class="footer-area wx-footer">
        <div class="container">
            <div class="wx-top">
                <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-6 wx-col">
                        <a href="{{ route('home') }}" class="wx-logo"><img src="{{ asset('assets/img/logo/logo2_footer.png') }}" alt="{{ config('site.name') }}"></a>
                        <p>{{ config('site.tagline') }}</p>
                        <div class="wx-social">
                            @foreach (config('site.social') as $key => $social)
                                @continue(! $social['url'])
                                <a href="{{ $social['url'] }}" @class(['wa' => $key === 'whatsapp']) target="_blank" rel="noopener" aria-label="{{ $social['label'] }}"><i class="{{ $social['icon'] }}"></i></a>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-2 col-md-6 col-sm-6 wx-col">
                        <h4>Quick Links</h4>
                        <ul class="wx-links">
                            @foreach (['home' => 'Home', 'about' => 'About Us', 'services.index' => 'Services', 'projects' => 'Projects', 'contact' => 'Book a Visit'] as $route => $label)
                                <li><a href="{{ route($route) }}"><i class="fas fa-chevron-right"></i>{{ $label }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 wx-col">
                        <h4>Our Services</h4>
                        <ul class="wx-links">
                            @foreach (config('site.footer_services') as $slug => $label)
                                <li><a href="{{ route('services.show', $slug) }}"><i class="fas fa-chevron-right"></i>{{ $label }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 wx-col">
                        <h4>Get In Touch</h4>
                        <ul class="wx-contact">
                            <li><i class="fas fa-map-marker-alt"></i>
                                <span><strong>Visit Us</strong>{{ implode(', ', $contact['address']) }}</span></li>
                            <li><i class="fas fa-phone"></i>
                                <span><strong>Call Us</strong><a href="tel:{{ $contact['phone_link'] }}">{{ $contact['phone'] }}</a></span></li>
                            <li><i class="fas fa-envelope"></i>
                                <span><strong>Email Us</strong><a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></span></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="wx-bottom">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p>Copyright &copy; {{ date('Y') }} {{ config('site.legal_name') }}. All rights reserved.</p>
                    </div>
                    <div class="col-md-6">
                        <div class="wx-bottom-links">
                            <a href="{{ route('about') }}">About</a>
                            <a href="{{ route('projects') }}">Projects</a>
                            <a href="{{ route('contact') }}">Contact</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
