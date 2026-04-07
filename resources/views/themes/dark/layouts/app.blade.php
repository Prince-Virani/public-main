<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $Websitedetails->website_name . ' | Classy Edition')</title>

    <!-- Icons -->
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('themes/' . $Websitedetails->website_theme . '/css/style.css') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/webp" href="https://admin.videolite.in/storage/website-logo/{{ $Websitedetails->id }}/{{ $Websitedetails->favicon_path ?? 'favicon.webp' }}">

    @if($Websitedetails->is_ads_live)
    <script async src="https://securepubads.g.doubleclick.net/tag/js/gpt.js" crossorigin="anonymous"></script>
    <script>
        window.googletag = window.googletag || {
            cmd: []
        };
    </script>
    @endif
    <!-- Google Tag Manager (deferred) -->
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
                    '/23313619427/{{ $ad->ad_unit_code }}',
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
                    const d = Math.max(10000 - (now - landing), 0);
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
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="https://admin.videolite.in/storage/website-logo/{{ $Websitedetails->id }}/{{ $Websitedetails->logo_path ?? 'logo.webp' }}"
                    alt="Logo" width="150" height="45">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto text-uppercase">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">Contact</a></li>
                    @foreach($commonpages as $commonpage)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('commonpage.show', $commonpage->slug) }}">{{ $commonpage->page_name }}</a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container py-3 mt-3">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="pt-5 pb-4 mt-auto text-white">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <img src="https://admin.videolite.in/storage/website-logo/{{ $Websitedetails->id }}/{{ $Websitedetails->logo_path ?? 'logo.webp' }}"
                        alt="Logo" width="150" height="60" class="mb-3">
                    <p class="mb-1">{{ $Websitedetails->website_name }}</p>
                    <p class="mb-0">{{ $Websitedetails->company_address }}</p>
                    <p class="mb-0">Email: {{ $Websitedetails->email }}</p>
                </div>

                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold">Popular Categories</h5>
                    <ul class="list-unstyled">
                        @if(isset($categoryCounts) && count($categoryCounts) > 0)
                        @foreach($categoryCounts as $category => $count)
                        <li class="category-item d-flex justify-content-between">
                            <a href="{{ url('/category/' . str_replace(' ', '-', $category)) }}" class="text-decoration-none">
                                {{ $category }}
                            </a>
                            <span class="category-count">{{ $count }}</span>
                        </li>
                        @endforeach
                        @else
                        <li>No categories available</li>
                        @endif
                    </ul>
                </div>

                <div class="col-md-4">
                    @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <h5 class="fw-bold mb-2">Subscribe for Updates</h5>
                    <form action="{{ route('subscribe') }}" method="POST" class="d-flex flex-column flex-sm-row">
                        @csrf
                        <input type="email" name="email" class="form-control me-sm-2 mb-2" placeholder="Enter your email" required>
                        <button type="submit" class="btn btn-warning">Subscribe</button>
                    </form>

                    @if ($errors->any())
                    <div class="alert alert-danger mt-2">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <h5 class="mt-3">🔗 Share Us</h5>
                    <div class="d-flex justify-content-center justify-content-md-end mt-3">
                        @php
                        $shareUrl = urlencode(url('/'));
                        $shareTitle = urlencode($Websitedetails->website_name ?? 'Check this out!');
                        @endphp

                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" class="text-white me-3"
                            target="_blank" rel="noopener">
                            <i class="fab fa-facebook-f fa-lg"></i>
                        </a>

                        <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}"
                            class="text-white me-3" target="_blank" rel="noopener">
                            <i class="fab fa-twitter fa-lg"></i>
                        </a>

                        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ $shareUrl }}&title={{ $shareTitle }}"
                            class="text-white me-3" target="_blank" rel="noopener">
                            <i class="fab fa-linkedin-in fa-lg"></i>
                        </a>

                        <a href="https://api.whatsapp.com/send?text={{ $shareTitle }}%20{{ $shareUrl }}"
                            class="text-white me-3" target="_blank" rel="noopener">
                            <i class="fab fa-whatsapp fa-lg"></i>
                        </a>

                        <a href="mailto:?subject={{ $shareTitle }}&body={{ $shareUrl }}" class="text-white"
                            target="_blank" rel="noopener">
                            <i class="fas fa-envelope fa-lg"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-5">
                <p class="mb-0 order-2 order-md-1 pt-3 pt-md-0">&copy; {{ date('Y') }} {{ $Websitedetails->website_name }}. All rights reserved.</p>
                <ul class="list-inline quick-links d-flex mb-0 order-1 order-md-2">
                    @foreach($commonpages as $commonpage)
                    <li class="me-3">
                        <a href="{{ route('commonpage.show', $commonpage->slug) }}" class="w-1/2 min-w-[140px]">{{ $commonpage->page_name }}</a>
                    </li>
                    @endforeach
                    <li class="me-3"><a href="{{ route('contact') }}" class="text-white text-decoration-none">Contact</a></li>
                </ul>
            </div>
        </div>
    </footer>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

    @if(isset($ads['footer']) && $ads['footer']->isNotEmpty())
    @include('partials.gpt-anchor', ['ad' => $ads['footer']->first()])
    @endif

    @if(!empty($Websitedetails) && $Websitedetails->is_ads_live)
    <script src="{{ asset('js/global-ad.js') }}" defer></script>
    @endif
</body>

</html>