@extends('layouts.app')

@section('title', 'Book a Visit')

@section('content')
    @include('partials.page-hero', array_filter(['title' => 'Book a Visit', 'class' => 'hero-faded', 'bgPos' => 'center 35%', 'bg' => file_exists(public_path('assets/img/hero/contact.jpg')) ? 'assets/img/hero/contact.jpg' : null]))
    @php($contact = config('site.contact'))
    <section class="contact-section">
        <div class="container">
            <div class="d-none d-sm-block mb-5 pb-4">
                <iframe src="https://www.google.com/maps/embed?pb=!3m2!1sen!2sug!4v1783596892654!5m2!1sen!2sug!6m8!1m7!1sK9AG9No4hjLEA0srLDoMnQ!2m2!1d0.3141871049769951!2d32.60777545784737!3f180!4f0!5f0.4000000000000002" width="100%" height="480" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
            <div class="row">
                <div class="col-12">
                    <h2 class="contact-title">Get in Touch</h2>
                </div>
                <div class="col-lg-8">
                    <div id="contact-status" @class(['alert', 'alert-success' => session('status'), 'd-none' => ! session('status')]) role="status">{{ session('status') }}</div>
                    <form class="form-contact contact_form" action="{{ route('contact.send') }}" method="post" id="contactForm">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <textarea class="form-control w-100" name="message" id="message" cols="30" rows="9" placeholder="Enter Message" required minlength="20">{{ old('message') }}</textarea>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <input class="form-control" name="name" id="name" type="text" placeholder="Enter your name" value="{{ old('name') }}" required minlength="2">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <input class="form-control" name="email" id="email" type="email" placeholder="Email" value="{{ old('email') }}" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <input class="form-control" name="subject" id="subject" type="text" placeholder="Enter Subject" value="{{ old('subject') }}" required minlength="4">
                                </div>
                            </div>
                        </div>
                        @if ($errors->any())
                            <div class="alert alert-danger">{{ $errors->first() }}</div>
                        @endif
                        <div class="form-group mt-3">
                            <button type="submit" class="button button-contactForm boxed-btn">Send</button>
                        </div>
                    </form>
                </div>
                <div class="col-lg-3 offset-lg-1">
                    <div class="media contact-info">
                        <span class="contact-info__icon"><i class="ti-home"></i></span>
                        <div class="media-body">
                            <h3>{{ $contact['address'][0] }}</h3>
                            <p>{{ $contact['address'][1] }}</p>
                        </div>
                    </div>
                    <div class="media contact-info">
                        <span class="contact-info__icon"><i class="ti-tablet"></i></span>
                        <div class="media-body">
                            <h3><a href="tel:{{ $contact['phone_link'] }}">{{ $contact['phone'] }}</a></h3>
                            @foreach ($contact['hours'] as $hours)
                                <p>{{ $hours }}</p>
                            @endforeach
                        </div>
                    </div>
                    <div class="media contact-info">
                        <span class="contact-info__icon"><i class="ti-email"></i></span>
                        <div class="media-body">
                            <h3><a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></h3>
                            <p>Send us your query anytime!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/contact.js') }}?v={{ filemtime(public_path('assets/js/contact.js')) }}"></script>
@endpush
