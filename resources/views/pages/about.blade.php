@extends('layouts.app')

@section('title', 'About Us')

@section('content')
    @include('partials.page-hero', ['title' => 'About Us', 'bg' => 'assets/img/projects/wellex-office/1.jpg', 'bgPos' => 'center 45%'])
    <!--? our info Start -->
    </div>
    <!-- Our Info start -->
    <!--? Professional Services Start -->
    <div class="profession-caption profession-caption--plain">
        <div class="container">
            <div class="row align-items-end">
                <div class="col-lg-8">
                    <!-- Section Tittle -->
                    <div class="section-tittle profession-details">
                        <h2>Get to Know Us</h2>
                        <p>We are an interior design studio based in Uganda that is passionate about creating
                            sophisticated,
                            sustainable, bespoke interiors.</p>
                        <p>For the love of modern and contemporary art, travel, colour & architecture, Wellex
                            interior delivers
                            ecentric modern interiors. we put clients at the heart of what we do - designing spaces
                            that provide
                            a positive impact on well being & reflect your personality.
                            Throughout our projects, we try to minimise impact on the environment whilst creating
                            joyful interiors
                            that dont negate on style. we believe in using local crafts people and products to make
                            each space
                            unique and in touch with its surroundings.
                            We are dedicated to constantly evolving our understanding of sustainability in interiors
                            and welcome
                            the increased focus on environmentally friendly choices across the industry.
                            Following a career in business management, 3d interior design, Wellex pursued their
                            passion for design
                            through formal training and hands on rennovation experience. we have worked on
                            residential projects
                            across the country since the studio started in 2022.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('contact') }}" class="btn btn3">Discover More About Ous</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Professional Services End -->
    <!-- Team Start -->
    <div class="team-area section-padding30 team-area--photo">
        <div class="container">
            <div class="row justify-content-center">
                <div class="cl-xl-7 col-lg-8 col-md-10">
                    <!-- Section Tittle -->
                    <div class="section-tittle text-center mb-70">
                        <h2>MEET THE TEAM</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <!-- single Tem -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                    <div class="single-team mb-30">
                        <div class="team-img">
                            <img src="{{ asset('assets/img/gallery/teama.png') }}" alt="">
                        </div>
                        <div class="team-caption">
                            <h3><a href="#">Shadab solkar</a></h3>
                            <span>Director</span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                    <div class="single-team mb-30">
                        <div class="team-img">
                            <img src="{{ asset('assets/img/gallery/teamb.png') }}" alt="">
                        </div>
                        <div class="team-caption">
                            <h3><a href="#">Ramiz solkar</a></h3>
                            <span>Interior Designer</span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                    <div class="single-team mb-30">
                        <div class="team-img">
                            <img src="{{ asset('assets/img/gallery/teamc.png') }}" alt="">
                        </div>
                        <div class="team-caption">
                            <h3><a href="#">Khizer mukadam</a></h3>
                            <span>Interior Designer</span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                    <div class="single-team mb-30">
                        <div class="team-img">
                            <img src="{{ asset('assets/img/gallery/teamd.png') }}" alt="">
                        </div>
                        <div class="team-caption">
                            <h3><a href="#">Nampwera Phiona</a></h3>
                            <span>Human Resource and Marketing</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team End -->
    <!-- Testimonial Start -->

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
    <!-- Brand Area End -->
    @include('partials.cta', ['heading' => 'Get Intouch with Us'])
@endsection
