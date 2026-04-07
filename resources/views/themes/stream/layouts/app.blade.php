<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $Websitedetails->website_name)</title>

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('themes/' . $Websitedetails->website_theme . '/css/style.css') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/webp" href="https://admin.everglowinfotech.com/storage/website-logo/{{ $Websitedetails->id }}/{{ $Websitedetails->favicon_path ?? 'favicon.webp' }}">
    
    @if($Websitedetails->is_ads_live)
    <script async src="https://securepubads.g.doubleclick.net/tag/js/gpt.js" crossorigin="anonymous"></script>
    <script>
        window.googletag = window.googletag || {
            cmd: []
        };
    </script>
    @endif
    
    <!-- Google Tag Manager -->
    @if(isset($TagManagers) && $TagManagers->isNotEmpty())
    @foreach($TagManagers as $tag)
    {!! $tag->content !!}
    @endforeach
    @endif

    <!-- Interstitial Ad -->
    @if(isset($ads['interstitial']) && $ads['interstitial']->isNotEmpty())
    @php $ad = $ads['interstitial']->first(); @endphp
    <script>
        (() => {
            const KEY = 'adsSys',
                GAP = 20000, // 30 seconds cooldown
                LS = localStorage;

            let sys = JSON.parse(LS.getItem(KEY)) || {
                last: 0,
                empty: true
            };
            let slot;

            const save = () => LS.setItem(KEY, JSON.stringify(sys));
            const fb = () => window.admobInterstitial?.isLoaded() && admobInterstitial.show();

            // Slot registration only — no refresh here
            window.googletag = window.googletag || {
                cmd: []
            };
            googletag.cmd.push(() => {
                const s = googletag.defineOutOfPageSlot(
                    '/23281246831/{{ $ad->ad_unit_code }}',
                    googletag.enums.OutOfPageFormat.INTERSTITIAL
                );
                if (!s) return;

                slot = s.addService(googletag.pubads());
                googletag.pubads().enableSingleRequest();
                googletag.enableServices();

                googletag.pubads().addEventListener('slotRenderEnded', (e) => {
                    if (e.slot !== slot) return;

                    const empty = e.isEmpty || !e.advertiserId;
                    sys.empty = empty;
                    sys.last = Date.now();
                    save();

                    if (empty) {
                        fb(); // fallback immediately
                        setTimeout(() => googletag.pubads().refresh([slot]), 5000); // retry once after 5s
                    }
                });
            });

            // Controlled display function
            window.showInterstitialAd = (force = false) => {
                const now = Date.now();
                const landing = +sessionStorage.getItem('landingTime') || now;

                // First-time auto trigger after 3s
                if (!sessionStorage.getItem('firstInterstitial')) {
                    const d = Math.max(3000 - (now - landing), 0);
                    setTimeout(() => {
                        showInterstitialAd(true);
                        sessionStorage.setItem('firstInterstitial', '1');
                    }, d);
                    return true;
                }

                if (!slot) return false;

                // Enforce cooldown
                if (!force && now - sys.last < GAP) return fb();

                sys.last = now;
                save();
                googletag.pubads().refresh([slot]);
                return !sys.empty;
            };

            // Trigger once on page load
            window.addEventListener('load', () => showInterstitialAd());
        })();
    </script>
    @endif
</head>

<body>
    <!-- Top Bar -->
    <div class="top-breaking-bar">
        <div class="container-fluid">
            <div class="d-flex align-items-center justify-content-center">
                <span class="breaking-badge me-2">
                    <i class="fas fa-bolt me-1"></i>
                    BREAKING
                </span>
                <div class="breaking-news-scroll">
                    <span>Stay updated with the latest news and updates from {{ $Websitedetails->website_name }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Header -->
    <header class="news-header">
       
        <!-- Main Navigation -->
        <nav class="main-navbar">
            <div class="container-fluid">
                <div class="navbar-wrapper">
                    <!-- Logo -->
                    <div class="navbar-brand-wrapper">
                        <a class="navbar-brand" href="{{ url('/') }}">
                            <img src="https://admin.everglowinfotech.com/storage/website-logo/{{ $Websitedetails->id }}/{{ $Websitedetails->logo_path ?? 'logo.webp' }}"
                                alt="Logo" class="main-logo">
                        </a>
                    </div>

                    <!-- Desktop Navigation -->
                    <div class="navbar-nav-wrapper">
                        <div class="navbar-nav-container">
                            <a class="nav-link-item active" href="{{ url('/') }}">
                                <i class="fas fa-home me-1"></i>
                                HOME
                            </a>
                            <a class="nav-link-item" href="{{ url('/contact') }}">
                                <i class="fas fa-envelope me-1"></i>
                                CONTACT
                            </a>
                            @foreach($commonpages as $commonpage)
                            <a class="nav-link-item" href="{{ route('commonpage.show', $commonpage->slug) }}">
                                {{ strtoupper($commonpage->page_name) }}
                            </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Search Button & Mobile Toggle -->
                    <div class="navbar-controls">
                        <button class="search-toggle-btn" data-bs-toggle="modal" data-bs-target="#searchModal">
                            <i class="fas fa-search"></i>
                        </button>
                        <button class="mobile-menu-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#mobileNav">
                            <span></span>
                            <span></span>
                            <span></span>
                        </button>
                    </div>
                </div>

                <!-- Mobile Navigation -->
                <div class="collapse" id="mobileNav">
                    <div class="mobile-nav-wrapper">
                        <a class="mobile-nav-link active" href="{{ url('/') }}">
                            <i class="fas fa-home me-2"></i>
                            HOME
                        </a>
                        <a class="mobile-nav-link" href="{{ url('/contact') }}">
                            <i class="fas fa-envelope me-2"></i>
                            CONTACT
                        </a>
                        @foreach($commonpages as $commonpage)
                        <a class="mobile-nav-link" href="{{ route('commonpage.show', $commonpage->slug) }}">
                            {{ strtoupper($commonpage->page_name) }}
                        </a>
                        @endforeach
                        
                        <!-- Mobile Social Links -->
                        <div class="mobile-social-section">
                            <div class="mobile-social-links">
                                <a href="#" class="mobile-social-icon"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="mobile-social-icon"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="mobile-social-icon"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="mobile-social-icon"><i class="fab fa-youtube"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Search Modal -->
    <div class="modal fade" id="searchModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Search News</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('home') }}" method="GET">
                        <div class="input-group input-group-lg">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Search articles, categories..." 
                                   value="{{ request('search') }}" autofocus>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <!-- Newsletter Section -->
    <section class="newsletter-section bg-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h3 class="fw-bold mb-2">
                        <i class="fas fa-newspaper me-2"></i>
                        Stay Informed
                    </h3>
                    <p class="mb-0">Get the latest news delivered directly to your inbox</p>
                </div>
                <div class="col-lg-6">
                    @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <form action="{{ route('subscribe') }}" method="POST" class="newsletter-form">
                        @csrf
                        <div class="input-group">
                            <input type="email" name="email" class="form-control form-control-lg" 
                                   placeholder="Enter your email address" required>
                            <button type="submit" class="btn btn-light btn-lg px-4">
                                <i class="fas fa-paper-plane me-1"></i>
                                Subscribe
                            </button>
                        </div>
                        @error('email')
                        <div class="text-warning mt-2 small">{{ $message }}</div>
                        @enderror
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="news-footer bg-dark text-white">
        <div class="footer-top py-5">
            <div class="container">
                <div class="row">
                    <!-- About Section -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="footer-brand mb-4">
                            <img src="https://admin.everglowinfotech.com/storage/website-logo/{{ $Websitedetails->id }}/{{ $Websitedetails->logo_path ?? 'logo.webp' }}"
                                alt="Logo" class="footer-logo mb-3">
                            <h5 class="text-white">{{ $Websitedetails->website_name }}</h5>
                        </div>
                        <p class="text-light mb-3">{{ $Websitedetails->company_address }}</p>
                        <div class="contact-info">
                            <p class="mb-2">
                                <i class="fas fa-envelope me-2 text-primary"></i>
                                {{ $Websitedetails->email }}
                            </p>
                        </div>
                    </div>

                    <!-- Popular Categories -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <h5 class="footer-title">
                            <i class="fas fa-tags me-2"></i>
                            Popular Categories
                        </h5>
                        <div class="categories-list">
                            @if(count($categoryCounts) > 0)
                                @foreach($categoryCounts as $category => $count)
                                <div class="category-item d-flex justify-content-between align-items-center mb-2">
                                    <a href="{{ url('/category/' . str_replace(' ', '-', $category)) }}" 
                                       class="text-light text-decoration-none hover-primary">
                                        {{ $category }}
                                    </a>
                                    <span class="badge bg-primary">{{ $count }}</span>
                                </div>
                                @endforeach
                            @else
                                <p class="text-muted">No categories available</p>
                            @endif
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="col-lg-4 col-md-12 mb-4">
                        <h5 class="footer-title">
                            <i class="fas fa-link me-2"></i>
                            Quick Links
                        </h5>
                        <div class="row">
                            <div class="col-6">
                                <ul class="list-unstyled">
                                    @if(count($commonpages) > 0)
                                        @foreach(array_slice($commonpages->toArray(), 0, ceil(count($commonpages)/2)) as $commonpage)
                                        <li class="mb-2">
                                            <a href="{{ route('commonpage.show', $commonpage['slug']) }}" 
                                               class="text-light text-decoration-none hover-primary">
                                                <i class="fas fa-chevron-right me-1 small"></i>
                                                {{ $commonpage['page_name'] }}
                                            </a>
                                        </li>
                                        @endforeach
                                    @endif
                                </ul>
                            </div>
                            <div class="col-6">
                                <ul class="list-unstyled">
                                    @if(count($commonpages) > 0)
                                        @foreach(array_slice($commonpages->toArray(), ceil(count($commonpages)/2)) as $commonpage)
                                        <li class="mb-2">
                                            <a href="{{ route('commonpage.show', $commonpage['slug']) }}" 
                                               class="text-light text-decoration-none hover-primary">
                                                <i class="fas fa-chevron-right me-1 small"></i>
                                                {{ $commonpage['page_name'] }}
                                            </a>
                                        </li>
                                        @endforeach
                                    @endif
                                    <li class="mb-2">
                                        <a href="{{ route('contact') }}" 
                                           class="text-light text-decoration-none hover-primary">
                                            <i class="fas fa-chevron-right me-1 small"></i>
                                            Contact Us
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom border-top border-secondary py-4">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="mb-0 text-light">
                            &copy; {{ date('Y') }} {{ $Websitedetails->website_name }}. All rights reserved.
                        </p>
                    </div>
                    <div class="col-md-6">
                        @php
                        $shareUrl = urlencode(url('/'));
                        $shareTitle = urlencode($Websitedetails->website_name ?? 'Check this out!');
                        @endphp
                        <div class="d-flex justify-content-md-end mt-3 mt-md-0">
                            <span class="text-light me-3">Follow Us:</span>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" 
                               class="social-link me-3" target="_blank">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" 
                               class="social-link me-3" target="_blank">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ $shareUrl }}&title={{ $shareTitle }}" 
                               class="social-link me-3" target="_blank">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="https://api.whatsapp.com/send?text={{ $shareTitle }}%20{{ $shareUrl }}" 
                               class="social-link me-3" target="_blank">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            <a href="mailto:?subject={{ $shareTitle }}&body={{ $shareUrl }}" 
                               class="social-link" target="_blank">
                                <i class="fas fa-envelope"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Footer Ad -->
    @if(isset($ads['footer']) && $ads['footer']->isNotEmpty())
    <div class="footer-ad">
        <div class="inside-footer-ad grid-container">
            <aside class="widget inner-padding widget_block">
                <div class="ad-code">
                    @include('partials.gpt-anchor', ['ad' => $ads['footer']->first()])
                </div>
            </aside>
        </div>
    </div>
    @endif

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

    <!-- GPT Ads JS -->
    @if($Websitedetails->is_ads_live)
    <script src="{{ asset('js/global-ad.js') }}" defer></script>
    @endif
</body>

</html>