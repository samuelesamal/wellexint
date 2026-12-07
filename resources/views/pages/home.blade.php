@extends('layouts.app')

@section('title', 'Wellex Interiors Ltd')

@section('content')
    <!--? slider Area Start-->
    <div class="slider-area">
        <div class="slider-active dot-style">
            <!-- Single Slider -->
            <div class="single-slider slider-height hero-overly d-flex align-items-center"
                data-background="{{ asset('assets/img/hero/h1_hero.jpg') }}">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6">
                            <div class="hero__caption">
                                <span data-animation="fadeInLeft" data-delay=".4s">Welcome to </span>
                                <h1 data-animation="fadeInLeft" data-delay=".6s">WELLEX INTERIORS</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Single Slider -->
            <div class="single-slider slider-height hero-overly d-flex align-items-center"
                data-background="{{ asset('assets/img/hero/about.jpg') }}">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6">
                            <div class="hero__caption">
                                <span data-animation="fadeInLeft" data-delay=".4s">Welcome to</span>
                                <h1 data-animation="fadeInLeft" data-delay=".6s">THE HOME OF FURNITURE</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Video icon -->
        <div class="video-icon">
            <a class="popup-video btn-icon" href="https://www.youtube.com/watch?v=1aP-TXUpNoU"><i
                    class="fas fa-play"></i></a>
        </div>
    </div>
    <!-- slider Area End-->
    <!--? our info Start -->
    <div class="our-info-area inquiry-guide pt-100 pb-70">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="inquiry-guide__title">What to Include in Your Inquiry</h2>
                    <p class="inquiry-guide__intro">Share these details and we can come back to you with a clear, tailored concept.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="inquiry-card">
                        <span class="inquiry-card__icon"><i class="fas fa-home"></i></span>
                        <h4>Space Overview</h4>
                        <p>Room types, approximate dimensions or square footage, and whether it is a new build, renovation, or styling refresh.</p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="inquiry-card">
                        <span class="inquiry-card__icon"><i class="fas fa-paint-brush"></i></span>
                        <h4>Mood &amp; Style Direction</h4>
                        <p>3–5 reference photos, colours, or materials you like (and a few you dislike), plus how you want the space to feel.</p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="inquiry-card">
                        <span class="inquiry-card__icon"><i class="fas fa-users"></i></span>
                        <h4>Functional Needs</h4>
                        <p>Who uses the space, daily habits, storage needs, or specific pain points to solve.</p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="inquiry-card">
                        <span class="inquiry-card__icon"><i class="fas fa-calculator"></i></span>
                        <h4>Budget &amp; Timeline</h4>
                        <p>Your target budget range (covering design fees, furnishings, and/or build work) and ideal start or completion window.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Our Info start -->
    <!--? Professional Services Start -->
    <div class="professional-services section-bg d-none d-md-block"
        data-background="{{ asset('assets/img/gallery/section_bg04.jpg') }}"></div>
    <div class="profession-caption">
        <div class="container">
            <div class="row align-items-end">
                <div class="col-lg-8">
                    <!-- Section Tittle -->
                    <div class="section-tittle profession-details">
                        <span>Our Professional Services</span>
                        <h2>Modern and first class interior.</h2>
                        <p>We do it Best</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('about') }}" class="btn btn3">Discover More About Ous</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Professional Services End -->
    <!-- our info End -->
    <!--? Services Ara Start -->
    <div class="services-area section-padding3">
        <div class="container">
            <div class="row justify-content-center">
                <div class="cl-xl-7 col-lg-8 col-md-10">
                    <!-- Section Tittle -->
                    <div class="section-tittle text-center mb-70">
                        <span>Our Professional Services</span>
                        <h2>Best Interitor Services</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="single-services mb-200">
                        <div class="services-img">
                            <a href="{{ route('services.show', 'aluminium') }}"><img src="{{ asset('assets/img/gallery/services1.png') }}" alt=""></a>
                        </div>
                        <div class="services-caption">
                            <h3><a href="{{ route('services.show', 'aluminium') }}">Aluminium doors, </a></h3>
                            <h3><a href="{{ route('services.show', 'aluminium') }}"> windows, partitioning &</a></h3>
                            <h3><a href="{{ route('services.show', 'aluminium') }}">cladding</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="single-services mb-200">
                        <div class="services-img">
                            <a href="{{ route('services.show', 'residential') }}"><img src="{{ asset('assets/img/gallery/services2.png') }}"
                                    alt=""></a>
                        </div>
                        <div class="services-caption">
                            <h3><a href="{{ route('services.show', 'residential') }}">Interior Design</a></h3>
                            <p class="pera1">For each project we establish </p>
                            <p class="pera2">For each project we establish relationships with partners who we know
                                will help us. </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="single-services mb-200">
                        <div class="services-img">
                            <a href="{{ route('services.show', 'office') }}"><img src="{{ asset('assets/img/gallery/services3.png') }}" alt=""></a>
                        </div>
                        <div class="services-caption">
                            <h3><a href="{{ route('services.show', 'office') }}">Office Decoretion</a></h3>
                            <p class="pera1">For each project we establish </p>
                            <p class="pera2">For each project we establish relationships with partners who we know
                                will help us. </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Services Ara End -->
    <!-- Testimonial Start -->

    <!-- Testimonial End -->
    <!-- Brand Area Start -->
    <div class="brand-area pt-120 pb-120">
        <H3 style="text-align: center;">PARTNERS</H3>
        <div class="container">
            <div class="brand-active brand-border pt-50 pb-40">
                <div class="single-brand">
                    <img src="{{ asset('assets/img/gallery/adidas.png') }}" alt="">
                </div>
                <div class="single-brand">
                    <img src="{{ asset('assets/img/gallery/uspolo.png') }}" alt="">
                </div>

                <div class="single-brand">
                    <img src="{{ asset('assets/img/gallery/hisense.png') }}" alt="">
                </div>
                <div class="single-brand">
                    <img src="{{ asset('assets/img/gallery/spj.png') }}" alt="">
                </div>
                <div class="single-brand">
                    <img src="{{ asset('assets/img/gallery/afro.png') }}" alt="">
                </div>
                <div class="single-brand">
                    <img src="{{ asset('assets/img/gallery/banana.png') }}" alt="">
                </div>

            </div>
        </div>
    </div>
    </div>
    <!-- Brand Area End -->
    @include('partials.cta')
@endsection
