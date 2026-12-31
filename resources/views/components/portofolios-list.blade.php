@if ($portofolios->count() == 0)
    <div class='fs-1 fw-bold text-center mt-5'>@lang('custom.no-results')!</div>
@else
    @foreach ($portofolios as $portofolio)
        @php
            $altText = (app()->getLocale() === 'en' && !empty($portofolio->alt_en))
                ? $portofolio->alt_en
                : $portofolio->alt;
        @endphp
        <div class="col-lg-3 col-md-4 col-6">
            <a href="{{ $portofolio->display_image }}" class="glightbox porto-image position-relative d-flex justify-content-center align-items-center" data-gallery="portfolio" data-title="{{ $altText }}" data-type="image" aria-label="{{ $altText }}">
                <img src="{{ $portofolio->display_image }}" alt="{{ $altText }}" style="width:100%;height:100%;object-fit:cover;" loading="lazy">
                <span class="visually-hidden">{{ $altText }}</span>
            </a>
        </div>
    @endforeach
@endif