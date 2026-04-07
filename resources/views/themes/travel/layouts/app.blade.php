<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $Websitedetails->website_name)</title>

    <!-- Icons -->
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Travel Theme CSS (added) -->
   <link rel="stylesheet" href="{{ asset('themes/' . $Websitedetails->website_theme . '/css/style.css') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/webp" href="https://admin.everglowinfotech.com/storage/websites/{{ $Websitedetails->id }}/{{ $Websitedetails->favicon_path ?? 'favicon.webp' }}">

    @if($Websitedetails->is_ads_live)
    <script async src="https://securepubads.g.doubleclick.net/tag/js/gpt.js" crossorigin="anonymous"></script>
    <script>
        window.googletag = window.googletag || { cmd: [] };
        googletag.cmd.push(function () {
            googletag.pubads().disableInitialLoad();
        });
    </script>
    @endif

    @stack('styles')
</head>

<body>
    <!-- Navbar (kept logic, added travel-navbar class) -->
    <nav class="navbar travel-navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
                <img src="https://admin.everglowinfotech.com/storage/websites/{{ $Websitedetails->id }}/{{ $Websitedetails->logo_path ? $Websitedetails->logo_path : 'logo.webp' }}"
                     alt="{{ $Websitedetails->website_name }}" class="img-fluid" style="max-height:52px">
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div id="navMain" class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                   
                    @foreach($commonpages as $commonpage)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('commonpage.show', $commonpage->slug) }}">{{ $commonpage->page_name }}</a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container mt-5">
        @yield('content')
    </div>

    <!-- Footer (kept logic, added `footer` class for travel theme) -->
    <footer class="footer bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row text-center text-md-start align-items-start">
                <!-- Logo and Info -->
                <div class="col-md-4 mb-3">
                    <a href="{{ url('/') }}">
                        <img src="https://admin.everglowinfotech.com/storage/websites/{{ $Websitedetails->id }}/{{ $Websitedetails->logo_path ? $Websitedetails->logo_path : 'logo.webp' }}"
                             alt="{{ $Websitedetails->website_name }}" class="img-fluid mb-2" style="max-height:50px;">
                    </a>
                    <p class="mt-2">{{ $Websitedetails->website_name }} — Explore, plan, and go.</p>
                    <div class="social-icons mt-3">
                        @if(!empty($Websitedetails->facebook))
                        <a href="{{ $Websitedetails->facebook }}" target="_blank" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                        @endif
                        @if(!empty($Websitedetails->instagram))
                        <a href="{{ $Websitedetails->instagram }}" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        @endif
                        @if(!empty($Websitedetails->twitter))
                        <a href="{{ $Websitedetails->twitter }}" target="_blank" aria-label="X/Twitter"><i class="fab fa-x-twitter"></i></a>
                        @endif
                        @if(!empty($Websitedetails->youtube))
                        <a href="{{ $Websitedetails->youtube }}" target="_blank" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        @endif
                    </div>
                </div>

                <!-- Categories -->
                <div class="col-md-4 mb-3">
                    <h6 class="text-uppercase fw-bold">Popular Categories</h6>
                    <div class="mt-3">
                       @foreach($categoryCounts as $category => $count)
                        <div class="category-item">
                            <a class="category-link" href="{{ url('/category/' . str_replace(' ', '-', $category)) }}">{{ $category }}</a>
                            <span class="category-count">{{ $count  }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-md-4 mb-3">
                    <h6 class="text-uppercase fw-bold">Quick Links</h6>
                    <div class="quick-links mt-3">
                        @foreach($commonpages as $commonpage)
                        <a href="{{ route('commonpage.show', $commonpage->slug) }}">{{ $commonpage->page_name }}</a>
                        @endforeach
                    </div>

                    <!-- Subscribe (optional, safe no-op if form not handled) -->
                    <div class="subscribe-form mt-4">
                        <input type="email" placeholder="Get trip ideas in your inbox" aria-label="Email">
                        <button type="button">Subscribe</button>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <small>© {{ date('Y') }} {{ $Websitedetails->website_name }}. All rights reserved.</small>
                <small>Made with ♥ for travelers.</small>
            </div>
        </div>
    </footer>

    <!-- Interstitial Ad (unchanged logic) -->
    @if(isset($ads['interstitial']) && $ads['interstitial']->isNotEmpty())
    @php $ad = $ads['interstitial']->first(); @endphp
    <script>
        (() => {
            const KEY = 'adsSys',
                GAP = 20000, // 30 seconds cooldown
                LS = localStorage;

            let sys = JSON.parse(LS.getItem(KEY)) || {
                last: 0,
                empty: false
            };

            const save = () => LS.setItem(KEY, JSON.stringify(sys));
            const fb = () => { sys.empty = true; save(); return false; };

            window.showInterstitialAd = () => {
                const now = Date.now();
                if (sys.empty) return false;
                if (now - sys.last < GAP) return fb();

                let slot;
                if (window.googletag && googletag.apiReady) {
                    googletag.cmd.push(function () {
                        slot = googletag.defineOutOfPageSlot('{{ $ad->ad_unit_path }}', googletag.enums.OutOfPageFormat.INTERSTITIAL);
                        if (!slot) return fb();
                        slot.addService(googletag.pubads());
                        googletag.display(slot);
                    });
                } else {
                    return fb();
                }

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

    <!-- Sticky Footer/Anchor Ad (unchanged) -->
    @if(isset($ads['footer']) && $ads['footer']->isNotEmpty())
    <div id="mobileStickyAd" class="d-lg-none" style="position: fixed; bottom: 0; left: 0; right: 0; z-index: 1030;">
        <div class="container">
            <aside class="p-2" style="background:#fff;border-radius:12px 12px 0 0;box-shadow:0 -6px 18px rgba(0,0,0,.08);border:1px solid rgba(0,0,0,.06);">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <strong class="small text-muted">Sponsored</strong>
                    <button class="btn btn-sm btn-outline-secondary" onclick="document.getElementById('mobileStickyAd').remove()">Close</button>
                </div>
                <div class="ad-code">
                    @include('partials.gpt-anchor', ['ad' => $ads['footer']->first()])
                </div>
            </aside>
        </div>
    </div>
    @endif

    <!-- GPT Ads JS -->
    @if($Websitedetails->is_ads_live)
    <script src="{{ asset('js/global-ad.js') }}" defer></script>
    @endif

    <!-- Bootstrap JS (unchanged) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

    @stack('scripts')
</body>
</html>
