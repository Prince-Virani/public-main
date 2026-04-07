<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $Websitedetails->website_name)</title>
    <meta name="description" content="{{ $Websitedetails->meta_description ?? 'Blog website' }}">
    <link rel="icon" type="image/webp" href="https://admin.everglowinfotech.com/storage/website-logo/{{ $Websitedetails->id }}/{{ $Websitedetails->favicon_path ?? 'favicon.webp' }}">
    
    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    
    <!-- Critical CSS inline -->
    <style>
        *{box-sizing:border-box}html{height:100%;margin:0;overflow-x:hidden}body{margin:0;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;line-height:1.5;color:#333;background:#f8f9fa}.container{width:100%;max-width:1200px;margin:0 auto;padding:0 15px}.navbar{background:#fff;border-bottom:1px solid #e0e0e0;padding:10px 0}.navbar-brand img{max-height:40px}
    </style>
    
    <!-- Font Awesome - async load -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" media="print" onload="this.media='all'">
    
    <!-- Bootstrap CSS - async load -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" media="print" onload="this.media='all'">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('themes/' . $Websitedetails->website_theme . '/css/style.css') }}">

    @if($Websitedetails->is_ads_live)
    <script async src="https://securepubads.g.doubleclick.net/tag/js/gpt.js"></script>
    <script>window.googletag=window.googletag||{cmd:[]}</script>
    @endif

    @if(isset($TagManagers) && $TagManagers->isNotEmpty())
    @foreach($TagManagers as $tag){!! $tag->content !!}@endforeach
    @endif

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
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="https://admin.everglowinfotech.com/storage/website-logo/{{ $Websitedetails->id }}/{{ $Websitedetails->logo_path ?? 'logo.webp' }}" alt="Logo" width="150" height="40">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                    </li>
                    @foreach($commonpages as $commonpage)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('page/' . $commonpage->slug) ? 'active' : '' }}" href="{{ route('commonpage.show', $commonpage->slug) }}">{{ $commonpage->page_name }}</a>
                    </li>
                    @endforeach
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>@yield('content')</main>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <a href="{{ url('/') }}">
                        <img src="https://admin.everglowinfotech.com/storage/website-logo/{{ $Websitedetails->id }}/{{ $Websitedetails->logo_path ?? 'logo.webp' }}" alt="Logo" width="150" height="45">
                    </a>
                    <p class="mt-3">{{ $Websitedetails->website_name }}</p>
                    <p>{{ $Websitedetails->company_address }}</p>
                    <p>Email: {{ $Websitedetails->email }}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Categories</h5>
                    <ul class="list-unstyled">
                        @forelse(array_slice($categoryCounts, 0, 6, true) as $category => $count)
                        <li class="d-flex justify-content-between">
                            <a href="{{ url('/category/' . str_replace(' ', '-', $category)) }}">{{ $category }}</a>
                            <span>{{ $count }}</span>
                        </li>
                        @empty
                        <li>No categories</li>
                        @endforelse
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    @if(session('success'))
                    <div style="color:green;margin-bottom:10px;font-size:12px">{{ session('success') }}</div>
                    @endif
                    <h5>Subscribe</h5>
                    <form action="{{ route('subscribe') }}" method="POST" class="subscribe-form">
                        @csrf
                        <input type="email" name="email" class="form-control" placeholder="Your email" required>
                        <button type="submit" class="btn">Subscribe</button>
                    </form>
                    @error('email')
                    <div style="color:red;font-size:12px;margin-top:5px">{{ $message }}</div>
                    @enderror
                    <h5 class="mt-4">Follow</h5>
                    @php
                    $shareUrl = urlencode(url('/'));
                    $shareTitle = urlencode($Websitedetails->website_name ?? 'Blog');
                    @endphp
                    <div class="social-icons">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ $shareUrl }}&title={{ $shareTitle }}" target="_blank" rel="noopener"><i class="fab fa-linkedin-in"></i></a>
                        <a href="https://api.whatsapp.com/send?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i></a>
                        <a href="mailto:?subject={{ $shareTitle }}&body={{ $shareUrl }}"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="row">
                    <div class="col-md-6">
                        <p>&copy; {{ date('Y') }} {{ $Websitedetails->website_name }}. All rights reserved.</p>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-unstyled d-flex justify-content-end">
                            @foreach($commonpages->take(3) as $commonpage)
                            <li style="margin-left:15px">
                                <a href="{{ route('commonpage.show', $commonpage->slug) }}">{{ $commonpage->page_name }}</a>
                            </li>
                            @endforeach
                            <li style="margin-left:15px">
                                <a href="{{ route('contact') }}">Contact</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- BEGIN: Powered by Supercounters.com -->
<center><script type="text/javascript" src="//widget.supercounters.com/ssl/online_i.js"></script><script type="text/javascript">sc_online_i(1720343,"ffffff","e61c1c");</script><!-- END: Powered by Supercounters.com -->

    </footer>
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

    <!-- Bootstrap JS - async load -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" async></script>

    <!-- Minimal JS -->
    <script>
    document.addEventListener('DOMContentLoaded',()=>{
        document.querySelectorAll('.navbar-nav .nav-link').forEach(link=>{
            link.addEventListener('click',()=>{
                const navbarCollapse=document.getElementById('navbarNav');
                if(navbarCollapse.classList.contains('show')){
                    new bootstrap.Collapse(navbarCollapse).hide();
                }
            });
        });
        document.querySelectorAll('form').forEach(form=>{
            form.addEventListener('submit',function(){
                const submitBtn=form.querySelector('button[type="submit"]');
                if(submitBtn){
                    submitBtn.disabled=true;
                    submitBtn.textContent='Processing...';
                    setTimeout(()=>{
                        submitBtn.disabled=false;
                        submitBtn.textContent=submitBtn.textContent.replace('Processing...','Submit');
                    },3000);
                }
            });
        });
    });
    </script>

    @if($Websitedetails->is_ads_live)
    <script src="{{ asset('js/global-ad.js') }}" async></script>
    @endif
</body>
</html>