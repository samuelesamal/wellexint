@php($tag = $tag ?? 'h2')
<div class="slider-area2 {{ $class ?? '' }}"@isset($bg) style="background-image: url({{ asset($bg) }}); background-position: {{ $bgPos ?? 'center 60%' }};"@endisset>
    <div class="slider-height2 hero-overly d-flex align-items-center">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="hero-cap hero-cap2 text-center pt-80">
                        <{{ $tag }}>{{ $title }}</{{ $tag }}>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
