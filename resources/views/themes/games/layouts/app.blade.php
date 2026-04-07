<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', $Websitedetails->website_name)</title>
    <link rel="icon" type="image/webp" href="https://admin.everglowinfotech.com/storage/website-logo/{{ $Websitedetails->id }}/{{ $Websitedetails->favicon_path ?? 'favicon.webp' }}">
    
    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    
    <!-- External CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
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
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="https://admin.everglowinfotech.com/storage/website-logo/{{ $Websitedetails->id }}/{{ $Websitedetails->logo_path ?? 'logo.webp' }}" alt="Logo" width="150" height="40">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" style="border:2px solid var(--primary-color);color:var(--primary-color);padding:8px 12px;border-radius:8px">
                <i class="fas fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                            <i class="fas fa-home me-2"></i>Home
                        </a>
                    </li>
                    @foreach($commonpages as $page)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('page/' . $page->slug) ? 'active' : '' }}" href="{{ route('commonpage.show', $page->slug) }}">
                            <i class="fas fa-gamepad me-2"></i>{{ $page->page_name }}
                        </a>
                    </li>
                    @endforeach
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">
                            <i class="fas fa-envelope me-2"></i>Contact
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>@yield('content')</main>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <img src="https://admin.everglowinfotech.com/storage/website-logo/{{ $Websitedetails->id }}/{{ $Websitedetails->logo_path ?? 'logo.webp' }}" alt="Logo" width="150" height="45">
                    <h5 style="margin-top:20px">🎮 {{ $Websitedetails->website_name }}</h5>
                    <p style="color:var(--text-secondary);line-height:1.6">Your ultimate gaming destination for reviews, news, and community.</p>
                    <p style="color:var(--text-secondary)">📍 {{ $Websitedetails->company_address }}</p>
                    <p style="color:var(--text-secondary)">📧 {{ $Websitedetails->email }}</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-tags me-2"></i>Game Categories</h5>
                    <ul class="list-unstyled">
                        @forelse(array_slice($categoryCounts, 0, 6, true) as $category => $count)
                        <li class="d-flex justify-content-between align-items-center">
                            <a href="{{ url('/category/' . str_replace(' ', '-', $category)) }}">
                                🎮 {{ $category }}
                            </a>
                            <span style="background:var(--gradient-primary);color:var(--bg-dark);padding:3px 8px;border-radius:12px;font-size:11px;font-weight:600">{{ $count }}</span>
                        </li>
                        @empty
                        <li style="color:var(--text-muted)">No categories available</li>
                        @endforelse
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    @if(session('success'))
                    <div style="background:rgba(0,255,136,0.1);color:var(--primary-color);padding:12px;border-radius:10px;margin-bottom:15px;font-size:14px;text-align:center;border:1px solid var(--primary-color)">
                        ✅ {{ session('success') }}
                    </div>
                    @endif
                    <h5><i class="fas fa-rocket me-2"></i>Join Gaming Hub</h5>
                    <p style="color:var(--text-secondary);margin-bottom:20px">Level up with exclusive gaming content and community updates.</p>
                    <form action="{{ route('subscribe') }}" method="POST" style="margin-bottom:25px">
                        @csrf
                        <div class="input-group mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Enter gamer email" required style="background:var(--bg-darker);border:2px solid var(--border-color);color:var(--text-primary);padding:12px">
                            <button type="submit" class="btn" style="background:var(--gradient-primary);border:none;color:var(--bg-dark);font-weight:700;padding:12px 20px">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                        @error('email')
                        <div style="color:var(--secondary-color);font-size:12px;text-align:center">❌ {{ $message }}</div>
                        @enderror
                    </form>
                    <h6 style="color:var(--primary-color);margin-bottom:15px;font-weight:700">
                        <i class="fas fa-share-alt me-2"></i>Follow Gaming Community
                    </h6>
                    <div class="gaming-social">
                        @php
                        $url = urlencode(url('/'));
                        $title = urlencode($Websitedetails->website_name . ' - Gaming Hub');
                        @endphp
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $url }}" target="_blank" rel="noopener" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ $url }}&text={{ $title }}" target="_blank" rel="noopener" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ $url }}&title={{ $title }}" target="_blank" rel="noopener" title="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="https://api.whatsapp.com/send?text={{ $title }}%20{{ $url }}" target="_blank" rel="noopener" title="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="mailto:?subject={{ $title }}&body={{ $url }}" title="Email">
                            <i class="fas fa-envelope"></i>
                        </a>
                        <a href="#" title="Discord Gaming">
                            <i class="fab fa-discord"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div style="border-top:2px solid var(--border-color);margin-top:30px;padding-top:20px;text-align:center">
                <p style="margin:0;color:var(--text-secondary)">
                    &copy; {{ date('Y') }} {{ $Websitedetails->website_name }}. All rights reserved. 
                    <span style="color:var(--primary-color);font-weight:600">Game On! 🎮</span>
                </p>
            </div>
        </div>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Enhanced navigation
        document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
            link.addEventListener('click', () => {
                const nav = document.getElementById('nav');
                if (nav && nav.classList.contains('show')) {
                    new bootstrap.Collapse(nav).hide();
                }
            });
        });

        // Enhanced form handling
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                const btn = form.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    const originalHTML = btn.innerHTML;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading...';
                    
                    setTimeout(() => {
                        btn.disabled = false;
                        btn.innerHTML = originalHTML;
                    }, 3000);
                }
            });
        });

        // Scroll effects for navbar
        let lastScrollTop = 0;
        const navbar = document.querySelector('.navbar');
        
        window.addEventListener('scroll', function() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            
            if (scrollTop > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
            
            lastScrollTop = scrollTop;
        }, { passive: true });

        // Scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show');
                }
            });
        }, observerOptions);

        // Observe elements for scroll animations
        document.querySelectorAll('.game-card, .gaming-sidebar, .gaming-stats').forEach(el => {
            el.classList.add('scroll-animate');
            observer.observe(el);
        });

        // Gaming achievement notification (Easter egg)
        setTimeout(() => {
            if (Math.random() > 0.7) {
                const achievement = document.createElement('div');
                achievement.innerHTML = '🏆 Achievement Unlocked: Page Explorer! +10 XP';
                achievement.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: var(--gradient-primary);
                    color: var(--bg-dark);
                    padding: 15px 25px;
                    border-radius: 15px;
                    font-weight: 700;
                    z-index: 9999;
                    box-shadow: var(--glow-hover);
                    animation: slideInRight 0.5s ease-out, fadeOut 0.5s ease-out 3s forwards;
                `;
                
                const style = document.createElement('style');
                style.textContent = `
                    @keyframes slideInRight {
                        from { transform: translateX(100%); opacity: 0; }
                        to { transform: translateX(0); opacity: 1; }
                    }
                    @keyframes fadeOut {
                        from { opacity: 1; }
                        to { opacity: 0; }
                    }
                `;
                document.head.appendChild(style);
                document.body.appendChild(achievement);
                
                setTimeout(() => achievement.remove(), 3500);
            }
        }, 3000);

        // Smooth scroll for internal links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Performance optimization - lazy load images
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.classList.add('loaded');
                        observer.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[loading="lazy"]').forEach(img => {
                imageObserver.observe(img);
            });
        }
    });
    </script>

    @if($Websitedetails->is_ads_live)
    <script src="{{ asset('js/global-ad.js') }}" defer></script>
    @endif
</body>
</html>