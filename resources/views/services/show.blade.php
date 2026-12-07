@extends('layouts.app')

@section('title', $service['title'])
@section('description', $service['description'])

@section('content')
    @include('partials.page-hero', array_filter(['title' => $service['title'], 'tag' => 'h1', 'bg' => isset($service['hero']) ? 'assets/img/'.$service['hero'] : null]))

    <section class="service-details-area pt-120 pb-120">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-7 col-md-12">
                    <div class="section-tittle mb-40">
                        <span>Service Overview</span>
                        <h2>{{ $service['heading'] }}</h2>
                    </div>
                    @foreach ($service['paragraphs'] as $paragraph)
                        <p @class(['service-text', 'mb-30' => ! $loop->last, 'mb-50' => $loop->last])>{{ $paragraph }}</p>
                    @endforeach
                    <div class="row mb-50">
                        @foreach ($service['features'] as $title => $text)
                            <div class="col-md-6 col-sm-12 mb-3">
                                <h4 class="font-weight-bold service-feature"><i class="fas fa-check-circle"></i>{{ $title }}</h4>
                                <p class="service-text">{{ $text }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="single-info mb-60 service-why">
                        <div class="info-caption">
                            <h4>Why Choose Wellex?</h4>
                            <ul>
                                @foreach ($service['highlights'] as $highlight)
                                    <li><i class="fas {{ ['fa-star', 'fa-clock', 'fa-user-shield', 'fa-handshake'][$loop->index % 4] }}"></i> {{ $highlight }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                @foreach ($service['images'] as $image)
                    <div class="col-lg-6 col-md-6 col-sm-12 mb-30">
                        <div class="single-gallery">
                            <div class="gallery-img service-photo" style="background-image: url('{{ asset('assets/img/'.$image) }}');"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.cta')
@endsection
