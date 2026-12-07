@extends('layouts.app')

@section('title', 'Our Services')

@section('content')
    @include('partials.page-hero', ['title' => 'Our Services', 'bg' => 'assets/img/projects/altaf/1.jpg', 'bgPos' => 'center 50%'])
     <!--? Services Ara Start -->
     <div class="services-area section-padding3">
        <div class="container">
            <div class="row justify-content-center">
                <div class="cl-xl-7 col-lg-8 col-md-10">
                    <!-- Section Tittle -->
                    <div class="section-tittle text-center mb-70">
                        <span>Our Professional Services</span>
                        <h2>Best Interitor Services in Uganda</h2>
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
                            <a href="{{ route('services.show', 'gypsum') }}"><img src="{{ asset('assets/img/gallery/services2.png') }}" alt=""></a>
                         </div>
                         <div class="services-caption">
                            <h3><a href="{{ route('services.show', 'gypsum') }}">Gypsum ceiling</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="single-services mb-200">
                        <div class="services-img">
                            <a href="{{ route('services.show', 'suspended') }}"><img src="{{ asset('assets/img/gallery/services3.png') }}" alt=""></a>
                         </div>
                         <div class="services-caption">
                            <h3><a href="{{ route('services.show', 'suspended') }}">Suspended ceiling</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="single-services mb-200">
                        <div class="services-img">
                            <a href="{{ route('services.show', 'kitchen') }}"><img src="{{ asset('assets/img/gallery/services4.png') }}" alt=""></a>
                         </div>
                         <div class="services-caption">
                           <h3><a href="{{ route('services.show', 'kitchen') }}">Kitchen cabinets</a></h3>
                           <h3><a href="{{ route('services.show', 'kitchen') }}">wardrobes & beds</a></h3>
                           
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="single-services mb-200">
                        <div class="services-img">
                            <a href="{{ route('services.show', 'office') }}"><img src="{{ asset('assets/img/gallery/services5.png') }}" alt=""></a>
                         </div>
                         <div class="services-caption">
                             <h3><a href="{{ route('services.show', 'office') }}">Offices furniture</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="single-services mb-200">
                        <div class="services-img">
                            <a href="{{ route('services.show', 'residential') }}"><img src="{{ asset('assets/img/gallery/services6.png') }}" alt=""></a>
                         </div>
                         <div class="services-caption">
                            <h3><a href="{{ route('services.show', 'residential') }}">Residential</a></h3>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="single-services mb-200">
                        <div class="services-img">
                            <a href="{{ route('services.show', 'wallpaper') }}"><img src="{{ asset('assets/img/gallery/wall paper_.png') }}" alt=""></a>
                         </div>
                         <div class="services-caption">
                            <h3><a href="{{ route('services.show', 'wallpaper') }}">Wall papers</a></h3>
                            <h3><a href="{{ route('services.show', 'wallpaper') }}">wall painting</a></h3>
                            <h3><a href="{{ route('services.show', 'wallpaper') }}">Decorative painting</a></h3>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="single-services mb-200">
                        <div class="services-img">
                            <a href="{{ route('services.show', 'construction') }}"><img src="{{ asset('assets/img/gallery/Buiding and Construcion.png') }}" alt=""></a>
                         </div>
                         <div class="services-caption">
                            <h3><a href="{{ route('services.show', 'construction') }}">Building and Construction</a></h3>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="single-services mb-200">
                        <div class="services-img">
                            <a href="{{ route('services.show', 'bathroom') }}"><img src="{{ asset('assets/img/gallery/BIRTHROOM.png') }}" alt=""></a>
                         </div>
                         <div class="services-caption">
                            <h3><a href="{{ route('services.show', 'bathroom') }}">Bathroom shower cabin</a></h3>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="single-services mb-200">
                        <div class="services-img">
                            <a href="{{ route('services.show', 'railing') }}"><img src="{{ asset('assets/img/gallery/RAILING.png') }}" alt=""></a>
                         </div>
                         <div class="services-caption">
                            <h3><a href="{{ route('services.show', 'railing') }}">Railing</a></h3>
                            <p class="pera1">For each project we establish </p>
                            <p class="pera2">For each project we establish relationships with partners who we know will help us. </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Services Ara End -->
    @include('partials.cta')
@endsection
