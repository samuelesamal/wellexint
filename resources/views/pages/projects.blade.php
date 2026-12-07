@extends('layouts.app')

@section('title', 'Projects')
@section('description', 'View the portfolio of premium interior design and construction projects completed by Wellex Interiors across Uganda.')

@section('content')
    @include('partials.page-hero', ['title' => 'Our Projects', 'bg' => 'assets/img/projects/kololo/3.jpg'])
    <!--? Gallery Area Start -->
    <div class="gallery-area projects-gallery pt-30 pb-40">
        <div class="container-fluid p-0 fix">
            <div class="row justify-content-center">
                <!-- Project 1 -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="single-gallery mb-30">
                        <div class="gallery-img" style="background-image: url({{ asset('assets/img/gallery/kololo.png') }});">
                        </div>
                        <div class="thumb-content-box">
                            <div class="thumb-content">
                                <h3><span>Kololo, Kampala</span>24KK KOLOLO</h3>
                                <a href="{{ asset('assets/img/projects/kololo/1.jpg') }}" class="project-gallery" data-title="24KK KOLOLO" data-images="{{ asset('assets/img/projects/kololo/1.jpg') }},{{ asset('assets/img/projects/kololo/2.jpg') }},{{ asset('assets/img/projects/kololo/3.jpg') }}"><i
                                        class="fas fa-search-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Project 2 -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="single-gallery mb-30">
                        <div class="gallery-img" style="background-image: url({{ asset('assets/img/gallery/adidas.jpg') }});">
                        </div>
                        <div class="thumb-content-box">
                            <div class="thumb-content">
                                <h3><span>Retail Store Fitout</span>ADIDAS</h3>
                                <a href="{{ asset('assets/img/projects/adidas/1.jpg') }}" class="project-gallery" data-title="ADIDAS" data-images="{{ asset('assets/img/projects/adidas/1.jpg') }},{{ asset('assets/img/projects/adidas/2.jpg') }},{{ asset('assets/img/projects/adidas/3.jpg') }}"><i
                                        class="fas fa-search-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Project 3 -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="single-gallery mb-30">
                        <div class="gallery-img" style="background-image: url({{ asset('assets/img/gallery/Afro.jpg') }});">
                        </div>
                        <div class="thumb-content-box">
                            <div class="thumb-content">
                                <h3><span>Interior Design</span>AFROZ AND MO</h3>
                                <a href="{{ asset('assets/img/projects/afroz/1.jpg') }}" class="project-gallery" data-title="AFROZ AND MO" data-images="{{ asset('assets/img/projects/afroz/1.jpg') }},{{ asset('assets/img/projects/afroz/2.jpg') }},{{ asset('assets/img/projects/afroz/3.jpg') }}"><i
                                        class="fas fa-search-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Project 4 -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="single-gallery mb-30">
                        <div class="gallery-img" style="background-image: url({{ asset('assets/img/gallery/astra.png') }});">
                        </div>
                        <div class="thumb-content-box">
                            <div class="thumb-content">
                                <h3><span>Office Interiors</span>ASTRA PHARMA OFFICE</h3>
                                <a href="{{ asset('assets/img/projects/astra/1.jpg') }}" class="project-gallery" data-title="ASTRA PHARMA OFFICE" data-images="{{ asset('assets/img/projects/astra/1.jpg') }},{{ asset('assets/img/projects/astra/2.jpg') }},{{ asset('assets/img/projects/astra/3.jpg') }}"><i
                                        class="fas fa-search-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Project 5 -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="single-gallery mb-30">
                        <div class="gallery-img" style="background-image: url({{ asset('assets/img/projects/banana/1.jpg') }});">
                        </div>
                        <div class="thumb-content-box">
                            <div class="thumb-content">
                                <h3><span>Forest Mall</span>BANANA SHOWROOM</h3>
                                <a href="{{ asset('assets/img/projects/banana/1.jpg') }}" class="project-gallery" data-title="BANANA SHOWROOM" data-images="{{ asset('assets/img/projects/banana/1.jpg') }},{{ asset('assets/img/projects/banana/2.jpg') }},{{ asset('assets/img/projects/banana/3.jpg') }}"><i
                                        class="fas fa-search-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Project 6 -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="single-gallery mb-30">
                        <div class="gallery-img" style="background-image: url({{ asset('assets/img/gallery/bunanya.jpg') }});">
                        </div>
                        <div class="thumb-content-box">
                            <div class="thumb-content">
                                <h3><span>Bathroom & Vanity</span>BUNAMAYA TOTAL VANITY</h3>
                                <a href="{{ asset('assets/img/projects/bunamaya/1.jpg') }}" class="project-gallery" data-title="BUNAMAYA TOTAL VANITY" data-images="{{ asset('assets/img/projects/bunamaya/1.jpg') }},{{ asset('assets/img/projects/bunamaya/2.jpg') }},{{ asset('assets/img/projects/bunamaya/3.jpg') }}"><i
                                        class="fas fa-search-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Project 7 -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="single-gallery mb-30">
                        <div class="gallery-img" style="background-image: url({{ asset('assets/img/gallery/hisense.jpg') }});">
                        </div>
                        <div class="thumb-content-box">
                            <div class="thumb-content">
                                <h3><span>Commercial Showroom</span>HISENSE SHOWROOM</h3>
                                <a href="{{ asset('assets/img/gallery/hisense.jpg') }}" class="project-gallery" data-title="HISENSE SHOWROOM" data-images="{{ asset('assets/img/gallery/hisense.jpg') }}"><i
                                        class="fas fa-search-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Project 8 -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="single-gallery mb-30">
                        <div class="gallery-img" style="background-image: url({{ asset('assets/img/gallery/wellex.jpg') }});">
                        </div>
                        <div class="thumb-content-box">
                            <div class="thumb-content">
                                <h3><span>WELLEX</span>OFFICE</h3>
                                <a href="{{ asset('assets/img/projects/wellex-office/1.jpg') }}" class="project-gallery" data-title="OFFICE" data-images="{{ asset('assets/img/projects/wellex-office/1.jpg') }},{{ asset('assets/img/projects/wellex-office/2.jpg') }},{{ asset('assets/img/projects/wellex-office/3.jpg') }}"><i
                                        class="fas fa-search-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Project 9 -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="single-gallery mb-30">
                        <div class="gallery-img" style="background-image: url({{ asset('assets/img/gallery/jesani.jpg') }});">
                        </div>
                        <div class="thumb-content-box">
                            <div class="thumb-content">
                                <h3><span>Kololo Residence</span>JESANI RASIK SHAH</h3>
                                <a href="{{ asset('assets/img/projects/jesani/1.jpg') }}" class="project-gallery" data-title="JESANI RASIK SHAH" data-images="{{ asset('assets/img/projects/jesani/1.jpg') }},{{ asset('assets/img/projects/jesani/2.jpg') }},{{ asset('assets/img/projects/jesani/3.jpg') }}"><i
                                        class="fas fa-search-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Project 10 -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="single-gallery mb-30">
                        <div class="gallery-img" style="background-image: url({{ asset('assets/img/gallery/luzira.jpg') }});">
                        </div>
                        <div class="thumb-content-box">
                            <div class="thumb-content">
                                <h3><span>Gypsum Ceilings</span>LUZIRA 3BHK FLAT CEILING WORK</h3>
                                <a href="{{ asset('assets/img/projects/luzira/1.jpg') }}" class="project-gallery" data-title="LUZIRA 3BHK FLAT CEILING WORK" data-images="{{ asset('assets/img/projects/luzira/1.jpg') }},{{ asset('assets/img/projects/luzira/2.jpg') }},{{ asset('assets/img/projects/luzira/3.jpg') }}"><i
                                        class="fas fa-search-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Project 11 -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="single-gallery mb-30">
                        <div class="gallery-img" style="background-image: url({{ asset('assets/img/gallery/madam.jpg') }});">
                        </div>
                        <div class="thumb-content-box">
                            <div class="thumb-content">
                                <h3><span>Private Residence</span>MADAM SAMEERA</h3>
                                <a href="{{ asset('assets/img/projects/sameera/1.jpg') }}" class="project-gallery" data-title="MADAM SAMEERA" data-images="{{ asset('assets/img/projects/sameera/1.jpg') }},{{ asset('assets/img/projects/sameera/2.jpg') }},{{ asset('assets/img/projects/sameera/3.jpg') }}"><i
                                        class="fas fa-search-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Project 12 -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="single-gallery mb-30">
                        <div class="gallery-img" style="background-image: url({{ asset('assets/img/gallery/altaf.jpg') }});">
                        </div>
                        <div class="thumb-content-box">
                            <div class="thumb-content">
                                <h3><span>Residential Interiors</span>MR. ALTAF</h3>
                                <a href="{{ asset('assets/img/projects/altaf/1.jpg') }}" class="project-gallery" data-title="MR. ALTAF" data-images="{{ asset('assets/img/projects/altaf/1.jpg') }},{{ asset('assets/img/projects/altaf/2.jpg') }},{{ asset('assets/img/projects/altaf/3.jpg') }}"><i
                                        class="fas fa-search-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Project 13 -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="single-gallery mb-30">
                        <div class="gallery-img" style="background-image: url({{ asset('assets/img/gallery/imtiyaz.jpg') }});">
                        </div>
                        <div class="thumb-content-box">
                            <div class="thumb-content">
                                <h3><span>Custom Fitout</span>MR. IMTIYAZ</h3>
                                <a href="{{ asset('assets/img/projects/imtiyaz/1.jpg') }}" class="project-gallery" data-title="MR. IMTIYAZ" data-images="{{ asset('assets/img/projects/imtiyaz/1.jpg') }},{{ asset('assets/img/projects/imtiyaz/2.jpg') }},{{ asset('assets/img/projects/imtiyaz/3.jpg') }}"><i
                                        class="fas fa-search-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Project 14 -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="single-gallery mb-30">
                        <div class="gallery-img" style="background-image: url({{ asset('assets/img/gallery/mubashir.jpg') }});">
                        </div>
                        <div class="thumb-content-box">
                            <div class="thumb-content">
                                <h3><span>Interior Design</span>MR. MUBASHIR</h3>
                                <a href="{{ asset('assets/img/projects/mubashir/1.jpg') }}" class="project-gallery" data-title="MR. MUBASHIR" data-images="{{ asset('assets/img/projects/mubashir/1.jpg') }},{{ asset('assets/img/projects/mubashir/2.jpg') }},{{ asset('assets/img/projects/mubashir/3.jpg') }}"><i
                                        class="fas fa-search-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Project 15 -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="single-gallery mb-30">
                        <div class="gallery-img" style="background-image: url({{ asset('assets/img/gallery/areb.jpg') }});">
                        </div>
                        <div class="thumb-content-box">
                            <div class="thumb-content">
                                <h3><span>Residential Project</span>MR. AREEB</h3>
                                <a href="{{ asset('assets/img/projects/areeb/1.jpg') }}" class="project-gallery" data-title="MR. AREEB" data-images="{{ asset('assets/img/projects/areeb/1.jpg') }},{{ asset('assets/img/projects/areeb/2.jpg') }},{{ asset('assets/img/projects/areeb/3.jpg') }}"><i
                                        class="fas fa-search-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Project 16 -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="single-gallery mb-30">
                        <div class="gallery-img" style="background-image: url({{ asset('assets/img/gallery/nile.jpg') }});">
                        </div>
                        <div class="thumb-content-box">
                            <div class="thumb-content">
                                <h3><span>Interior Fitout</span>NILESH BHAI</h3>
                                <a href="{{ asset('assets/img/projects/nilesh/1.jpg') }}" class="project-gallery" data-title="NILESH BHAI" data-images="{{ asset('assets/img/projects/nilesh/1.jpg') }},{{ asset('assets/img/projects/nilesh/2.jpg') }},{{ asset('assets/img/projects/nilesh/3.jpg') }}"><i
                                        class="fas fa-search-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Project 17 -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="single-gallery mb-30">
                        <div class="gallery-img" style="background-image: url({{ asset('assets/img/gallery/rainbow.jpg') }});">
                        </div>
                        <div class="thumb-content-box">
                            <div class="thumb-content">
                                <h3><span>Kyambogo Office</span>RAINBOW OFFICE</h3>
                                <a href="{{ asset('assets/img/projects/rainbow/1.jpg') }}" class="project-gallery" data-title="RAINBOW OFFICE" data-images="{{ asset('assets/img/projects/rainbow/1.jpg') }},{{ asset('assets/img/projects/rainbow/2.jpg') }},{{ asset('assets/img/projects/rainbow/3.jpg') }}"><i
                                        class="fas fa-search-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Project 18 -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="single-gallery mb-30">
                        <div class="gallery-img" style="background-image: url({{ asset('assets/img/gallery/ritz.jpg') }});"></div>
                        <div class="thumb-content-box">
                            <div class="thumb-content">
                                <h3><span>Healthcare Interior</span>Ritz Hospital Reception</h3>
                                <a href="{{ asset('assets/img/projects/ritz/1.jpg') }}" class="project-gallery" data-title="Ritz Hospital Reception" data-images="{{ asset('assets/img/projects/ritz/1.jpg') }},{{ asset('assets/img/projects/ritz/2.jpg') }},{{ asset('assets/img/projects/ritz/3.jpg') }}"><i
                                        class="fas fa-search-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Project 19 -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="single-gallery mb-30">
                        <div class="gallery-img" style="background-image: url({{ asset('assets/img/gallery/spj.jpg') }});"></div>
                        <div class="thumb-content-box">
                            <div class="thumb-content">
                                <h3><span>Commercial Showroom</span>SPJ SHOWROOM</h3>
                                <a href="{{ asset('assets/img/projects/spj/1.jpg') }}" class="project-gallery" data-title="SPJ SHOWROOM" data-images="{{ asset('assets/img/projects/spj/1.jpg') }},{{ asset('assets/img/projects/spj/2.jpg') }},{{ asset('assets/img/projects/spj/3.jpg') }}"><i
                                        class="fas fa-search-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Project 20 -->
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="single-gallery mb-30">
                        <div class="gallery-img" style="background-image: url({{ asset('assets/img/gallery/uspolo.jpg') }});">
                        </div>
                        <div class="thumb-content-box">
                            <div class="thumb-content">
                                <h3><span>Retail Fitout</span>U.S. POLO ASSN.</h3>
                                <a href="{{ asset('assets/img/projects/uspolo/1.jpg') }}" class="project-gallery" data-title="U.S. POLO ASSN." data-images="{{ asset('assets/img/projects/uspolo/1.jpg') }},{{ asset('assets/img/projects/uspolo/2.jpg') }},{{ asset('assets/img/projects/uspolo/3.jpg') }}"><i
                                        class="fas fa-search-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Gallery Area End -->
@endsection

@push('styles')
<style>.projects-gallery .single-gallery{cursor:pointer}</style>
@endpush

@push('scripts')
<script>
    // Each project opens its own photo slideshow
    $(document).on('click', '.project-gallery', function (e) {
        e.preventDefault();
        var title = $(this).data('title') || '';
        var items = String($(this).data('images')).split(',').map(function (src, i, all) {
            return { src: src.trim(), title: title + (all.length > 1 ? ' — ' + (i + 1) + ' / ' + all.length : '') };
        });
        $.magnificPopup.open({ items: items, type: 'image', gallery: { enabled: true, tCounter: '' } });
    });
    // Clicking anywhere on a project card opens its photos
    $(document).on('click', '.projects-gallery .single-gallery', function (e) {
        if ($(e.target).closest('.project-gallery').length) return;
        $(this).find('.project-gallery').trigger('click');
    });
    </script>
@endpush
