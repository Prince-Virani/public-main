<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover" />
    <title>Secret Shores</title>
    <style>
        :root {
            --page-bg: #041722;
            --card-bg: #ffffff;
            --muted: #7b8794;
            --accent-start: #0ea5a3;
            --accent-end: #7c3aed;
            --radius: 14px;
            --max-w: 420px;
        }

        html,
        body {
            height: 100%;
            margin: 0;
            padding: env(safe-area-inset-top) env(safe-area-inset-right) env(safe-area-inset-bottom) env(safe-area-inset-left);
            background: var(--page-bg);
            font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            color: #041722;
            -webkit-tap-highlight-color: transparent;
        }

        .wrap {
            max-width: var(--max-w);
            margin: 12px auto;
            padding: 12px;
        }

        .card {
            background: var(--card-bg);
            border-radius: calc(var(--radius) + 4px);
            padding: 14px;
            box-shadow: 0 10px 34px rgba(2, 8, 18, 0.48);
            overflow: hidden;
        }

        .kicker {
            text-align: center;
            font-size: 12px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 12px;
            font-weight: 800;
        }

        .hero {
            display: flex;
            gap: 12px;
            align-items: center;
            background: linear-gradient(135deg, rgba(14, 165, 163, 0.08), rgba(124, 58, 237, 0.05));
            padding: 12px;
            border-radius: 12px;
        }

        .hero-thumb {
            min-width: 72px;
            min-height: 72px;
            border-radius: 12px;
            background-image: linear-gradient(135deg, var(--accent-start), var(--accent-end));
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 900;
            font-size: 18px;
            flex-shrink: 0;
        }

        .hero-text {
            flex: 1;
            line-height: 1.05;
        }

        .title {
            margin: 0;
            font-size: 18px;
            font-weight: 900;
            color: #041722;
        }

        .subtitle {
            margin: 8px 0 0 0;
            font-size: 13px;
            color: var(--muted);
        }

        .cta-row {
            margin-top: 14px;
            display: flex;
            gap: 10px;
            flex-direction: column;
        }

        .cta-top {
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: center;
        }

        .cta-bottom {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 8px;
            width: 100%;
        }

        a {
            text-decoration: none !important;
            color: inherit;
            -webkit-tap-highlight-color: transparent;
        }

        .btn-primary,
        .btn-secondary {
            display: block;
            width: 100%;
            box-sizing: border-box;
            padding: 14px 16px;
            border-radius: 12px;
            font-weight: 900;
            font-size: 16px;
            text-align: center;
            line-height: 1;
            -webkit-font-smoothing: antialiased;
            cursor: pointer;
            user-select: none;
            -webkit-user-select: none;
            -moz-user-select: none;
            transition: transform 120ms ease, box-shadow 120ms ease;
        }

        .btn-primary {
            background: linear-gradient(90deg, var(--accent-start), var(--accent-end));
            color: #ffffff;
            box-shadow: 0 6px 18px rgba(124, 58, 237, 0.16);
            border: 0;
        }

        .btn-secondary {
            background: #f8fafc;
            color: #041722;
            border: 1px solid rgba(2, 6, 23, 0.06);
            box-shadow: 0 2px 6px rgba(2, 6, 23, 0.04);
            padding: 6px 18px;
            font-size: 16px;
            font-weight: 900;
        }

        .btn-primary:active,
        .btn-secondary:active {
            transform: translateY(1px);
        }

        .list {
            margin-top: 16px;
            padding: 0;
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .list-item {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            background: #fbfdff;
            padding: 12px;
            border-radius: 12px;
            box-shadow: 0 1px 8px rgba(2, 6, 23, 0.06);
        }

        .badge {
            min-width: 56px;
            min-height: 56px;
            border-radius: 10px;
            background: linear-gradient(135deg, #06b6d4, #60a5fa);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 16px;
            flex-shrink: 0;
        }

        .item-content {
            flex: 1;
        }

        .item-title {
            margin: 0;
            font-size: 15px;
            font-weight: 900;
            color: #041722;
        }

        .item-desc {
            margin: 8px 0 0 0;
            font-size: 13px;
            color: var(--muted);
        }

        .item-links {
            margin-top: 10px;
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .link-pill {
            padding: 8px 10px;
            background: #f1f5f9;
            border-radius: 999px;
            font-weight: 800;
            font-size: 13px;
            text-decoration: none;
            color: #041722;
            display: inline-block;
        }

        .tips {
            margin-top: 14px;
            padding: 12px;
            border-radius: 12px;
            background: linear-gradient(180deg, rgba(6, 19, 29, 0.02), #ffffff);
            font-size: 13px;
            color: #041722;
        }

        .tips ul {
            margin: 6px 0 0 18px;
            color: var(--muted);
            padding: 0;
        }

        .checklist {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .pill {
            padding: 8px 10px;
            background: #f1f5f9;
            border-radius: 999px;
            font-weight: 800;
            font-size: 12px;
        }

        .footer {
            margin-top: 16px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
        }

        @media (max-width:420px) {
            .wrap {
                padding: 8px
            }

            .hero {
                padding: 14px;
                gap: 10px
            }

            .hero-thumb {
                min-width: 64px;
                min-height: 64px;
                font-size: 16px
            }

            .title {
                font-size: 20px
            }

            .subtitle {
                font-size: 13px
            }

            .btn-primary,
            .btn-secondary {
                padding: 14px;
                font-size: 16px;
                border-radius: 12px
            }

            .list-item {
                padding: 12px
            }

            .badge {
                min-width: 52px;
                min-height: 52px
            }

            .item-title {
                font-size: 16px
            }

            .item-desc {
                font-size: 13px
            }
        }

        @media (prefers-reduced-motion:reduce) {

            .btn-primary,
            .btn-secondary {
                transition: none
            }
        }
    </style>

    @if($Websitedetails->is_ads_live)
    <script async src="https://securepubads.g.doubleclick.net/tag/js/gpt.js" crossorigin="anonymous"></script>
    <script>
        window.googletag = window.googletag || {
            cmd: []
        };
    </script>
    @endif
    @if(isset($ads['interstitial']) && $ads['interstitial']->isNotEmpty())
    @php $ad = $ads['interstitial']->first(); @endphp
    <script>
        (() => {
            const KEY = 'adsSys',
                GAP = 20000,
                LS = localStorage;

            let sys = JSON.parse(LS.getItem(KEY)) || {
                last: 0,
                empty: true
            };
            let slot;

            const save = () => LS.setItem(KEY, JSON.stringify(sys));
            const fb = () => window.admobInterstitial?.isLoaded() && admobInterstitial.show();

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
                        fb();
                        setTimeout(() => googletag.pubads().refresh([slot]), 5000);
                    }
                });
            });

            window.showInterstitialAd = (force = false) => {
                const now = Date.now();
                const landing = +sessionStorage.getItem('landingTime') || now;

                if (!sessionStorage.getItem('firstInterstitial')) {
                    const d = Math.max(1000 - (now - landing), 0);
                    setTimeout(() => {
                        showInterstitialAd(true);
                        sessionStorage.setItem('firstInterstitial', '1');
                    }, d);
                    return true;
                }

                if (!slot) return false;

                if (!force && now - sys.last < GAP) return fb();

                sys.last = now;
                save();
                googletag.pubads().refresh([slot]);
                return !sys.empty;
            };

            window.addEventListener('load', () => showInterstitialAd());
        })();
    </script>
    @endif

</head>

<body>
    <div class="wrap">
        <div class="card" role="article" aria-label="Secret Shores for Curious Travellers">
            <div class="kicker">Offbeat • Beach Escapes</div>
            <div class="footer">Travel smarter, save more, and uncover destinations you never knew existed.</div>
            @if(isset($ads['header']) && $ads['header']->isNotEmpty())
            <div class="mb-3">
                @include('partials.gpt-ad', [
                'ad' => $ads['header']->first(),
                'overrideId' => $ads['header']->first()->adunit_id . '-header',
                'lazy' => false
                ])
            </div>
            <div class="subtitle">ADVERTISEMENT</div>
            @endif
              <div class="hero" role="banner" aria-label="Secret Shores hero">
                <div class="hero-thumb">SHRS</div>
                <div class="hero-text">
                    <h1 class="title">Secret Shores — Quiet Beaches & Local Flavours</h1>
                    <p class="subtitle">Less-known coastal retreats with sea views, cheap homestays and local seafood—perfect for a peaceful break.</p>
                </div>
            </div>

          
            <div class="cta-top">
                <a href="#" class="btn-primary" onclick="navigateToRandom(event)">🌊 Surprise Me — Take Me to a Secret Shore</a>
            </div>
            
            <div class="cta-bottom">
                <a href="#" class="btn-secondary" onclick="navigateToRandom(event)">🍛 Local Eats Near You</a>
                <a href="#" class="btn-secondary" onclick="navigateToRandom(event)">🛏️ Book a Homestay</a>
            </div>
            <div class="footer">Discover unforgettable places without breaking the bank.</div>
           @if(isset($ads['custom_page']) && $ads['custom_page']->isNotEmpty())
            <div class="mb-3">
                @include('partials.gpt-ad', [
                'ad' => $ads['custom_page']->first(),
                'overrideId' => $ads['custom_page']->first()->adunit_id . '-custom-page',
                'lazy' => false
                ])
            </div>
            <div class="subtitle">ADVERTISEMENT</div>
            @endif

            <ul class="list" id="gemsList">
                <li class="list-item">
                    <div class="badge">A</div>
                    <div class="item-content">
                        <a href="#" class="item-title" onclick="navigateToRandom(event)">Gulangyu, China — Car-free Island</a>
                        <p class="item-desc">Tiny lanes, pastel houses and coastal boardwalks away from the big-city rush—ideal for strolling and seafood markets on a budget.</p>
                        <div class="item-links">
                            <a href="#" class="link-pill" onclick="navigateToRandom(event)">Getting there</a>
                            <a href="#" class="link-pill" onclick="navigateToRandom(event)">Where to eat</a>
                        </div>
                    </div>
                </li>

                <li class="list-item">
                    <div class="badge">B</div>
                    <div class="item-content">
                        <a href="#" class="item-title" onclick="navigateToRandom(event)">Varkala, India — Cliffside Beaches</a>
                        <p class="item-desc">Sunset cliffs, yoga shalas and inexpensive beach shacks — a pocket-friendly favourite for chill travellers seeking sunset views.</p>
                        <div class="item-links">
                            <a href="#" class="link-pill" onclick="navigateToRandom(event)">Best time to visit</a>
                            <a href="#" class="link-pill" onclick="navigateToRandom(event)">Top shacks</a>
                        </div>
                    </div>
                </li>

                <li class="list-item">
                    <div class="badge">C</div>
                    <div class="item-content">
                        <a href="#" class="item-title" onclick="navigateToRandom(event)">Isla Holbox, Mexico — Slow Island Life</a>
                        <p class="item-desc">No cars, sandy streets and bioluminescent shores — affordable hostels and plenty of local seafood for a laid-back escape.</p>
                        <div class="item-links">
                            <a href="#" class="link-pill" onclick="navigateToRandom(event)">How to reach</a>
                            <a href="#" class="link-pill" onclick="navigateToRandom(event)">Cheap stays</a>
                        </div>
                    </div>
                </li>

                <li class="list-item">
                    <div class="badge">D</div>
                    <div class="item-content">
                        <a href="#" class="item-title" onclick="navigateToRandom(event)">Pipa, Brazil — Sandstone Cliffs & Surf</a>
                        <p class="item-desc">Friendly vibes, budget pousadas and great surf spots—perfect for couples and solo travellers who love waves without the crowds.</p>
                        <div class="item-links">
                            <a href="#" class="link-pill" onclick="navigateToRandom(event)">Surf tips</a>
                            <a href="#" class="link-pill" onclick="navigateToRandom(event)">Pocket guide</a>
                        </div>
                    </div>
                </li>
            </ul>
            

            <div class="tips" role="region" aria-label="Budget beach tips">
                <strong style="display:block;margin-bottom:8px;font-weight:900">Pack Smart for Beaches</strong>
                <ul>
                    <li>Carry reef-safe sunscreen and a lightweight sarong — both useful and space-saving.</li>
                    <li>Choose homestays or guesthouses near the beach to save on transport and enjoy home-cooked meals.</li>
                    <li>Use local ferries and shared transfers to cut costs; always check weather for boat trips.</li>
                </ul>

                <div class="checklist" aria-hidden="false">
                    <div class="pill">Sunscreen</div>
                    <div class="pill">Flip-flops</div>
                    <div class="pill">Reusable water bottle</div>
                    <div class="pill">Powerbank</div>
                </div>
            </div>

            <div class="footer">Travel kindly • Respect local rules, marine life and community spaces. Tap any link to open a suggested short guide.</div>
        </div>
    </div>


     <script>
        sessionStorage.setItem('landingTime', Date.now());
        sessionStorage.removeItem('firstInterstitial');
        const sampleUrls = [
            "https://travel.yaem2022.org/a-complete-travel-guide-to-exploring-bali-on-a-budget",
            "https://travel.yaem2022.org/top-10-hidden-gems-in-europe-you-must-visit-in-2025",
            "https://travel.yaem2022.org/the-ultimate-backpackers-guide-to-south-america",
            "https://travel.yaem2022.org/5-offbeat-hill-stations-in-india-for-a-peaceful-getaway",
            "https://travel.yaem2022.org/dubai-in-3-days-perfect-itinerary-for-first-time-travelers"
        ];

        function navigateToRandom(e) {
            if (e && typeof e.preventDefault === 'function') e.preventDefault();
            try {
                if (e && e.currentTarget) e.currentTarget.style.opacity = '0.98';
            } catch (_) {}
            const url = sampleUrls[Math.floor(Math.random() * sampleUrls.length)];
            setTimeout(() => {
                window.location.href = url;
            }, 40);
        }

        (function enhanceTapAreas() {
            document.addEventListener('touchstart', function() {}, {
                passive: true
            });
        })();
    </script>
    @if($Websitedetails->is_ads_live)
    <script src="{{ asset('js/global-ad.js') }}" defer></script>
    @endif
</body>

</html>
