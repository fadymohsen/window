<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <div>
            <a class="navbar-brand" href="{{ route('front.home') }}"><img src="{{ asset('front/images/window-final logo-1.png') }}" alt="{{ $website_settings->title }} - @lang('custom.home')"></a>
            <a class="navbar-brand" href="{{ route('front.home') }}"><picture><source srcset="{{ asset('front/images/sa-vision-2030.webp') }}" type="image/webp"><img src="{{ asset('front/images/sa-vision-2030.png') }}" alt="Saudi Vision 2030"></picture></a>
        </div>
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbarOffcanvas" aria-controls="navbarOffcanvas" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="offcanvas offcanvas-end offcanvas-lg" tabindex="-1" id="navbarOffcanvas">
            <div class="offcanvas-header d-lg-none">
                <a href="{{ route('front.home') }}"><img src="{{ asset('front/images/window-final logo-1.png') }}" alt="{{ $website_settings->title }}" style="height: 40px;"></a>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="navbar-nav mx-auto gap-2 pe-0">
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('front.home') ? 'active' : '' }}" href="{{ route('front.home') }}"><i class="fa-solid fa-house"></i> @lang('custom.home')</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('front.about') ? 'active' : '' }}" href="{{ route('front.about') }}"><i class="fa-solid fa-briefcase"></i> @lang('custom.about')</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('front.services.index') ? 'active' : '' }}" href="{{ route('front.services.index') }}"><i class="fa-solid fa-gear"></i> @lang('custom.services')</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('front.blogs.index') ? 'active' : '' }}" href="{{ route('front.blogs.index') }}"><i class="fa-brands fa-blogger-b"></i> @lang('custom.blog')</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('front.contact.index') ? 'active' : '' }}" href="{{ route('front.contact.index') }}"><i class="fa-solid fa-address-book"></i> @lang('custom.contact')</a>
                    </li>
                </ul>
                <div class="click-to-contact-container me-2 ms-auto">
                    <a href="tel:+966592945557" class="rounded-5 px-3 py-1 background-secondary-color d-inline-block d-flex align-items-center text-white text-decoration-none" aria-label="@lang('custom.click-for-fast-contact') +966592945557">
                        <i class="fas fa-headset text-orange-color fs-5 me-1"></i>
                        <div class="content me-2 d-flex flex-column justify-content-center">
                            <span class="fs-9">@lang('custom.click-for-fast-contact')</span>
                            <p class="mb-0 fs-6">+966592945557</p>
                        </div>
                    </a>
                </div>
                <div>
                    @if (LaravelLocalization::getCurrentLocale() == 'ar')
                        <a class="text-decoration-none" href="{{ LaravelLocalization::getLocalizedURL('en') }}" aria-label="Switch to English">
                            <img id="lang-image" src="{{ asset('front/images/English_language.png')}}" width="60" class="rounded-2" alt="Switch to English">
                        </a>
                        @else
                        <a class="text-decoration-none" href="{{ LaravelLocalization::getLocalizedURL('ar') }}" aria-label="التبديل إلى العربية">
                            <img id="lang-image" src="{{ asset('front/images/saudi.webp')}}" width="60" class="rounded-2" alt="التبديل إلى العربية">
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</nav>
