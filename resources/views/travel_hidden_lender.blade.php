<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover" />
    <title>Hidden Gems</title>
    <style>
        :root {
            --page-bg: #071029;
            --card-bg: #ffffff;
            --muted: #6b7280;
            --accent-start: #06b6d4;
            --accent-end: #8b5cf6;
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
            color: #071029;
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
            box-shadow: 0 8px 30px rgba(2, 6, 23, 0.45);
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
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.09), rgba(139, 92, 246, 0.06));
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
            color: #071029;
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
            box-shadow: 0 6px 18px rgba(139, 92, 246, 0.18);
            border: 0;
        }

        .btn-secondary {
            background: #f8fafc;
            color: #071029;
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
            background: linear-gradient(135deg, #f97316, #fb7185);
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
            color: #071029;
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
            color: #071029;
            display: inline-block;
        }

        .tips {
            margin-top: 14px;
            padding: 12px;
            border-radius: 12px;
            background: linear-gradient(180deg, rgba(11, 19, 39, 0.02), #ffffff);
            font-size: 13px;
            color: #071029;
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
        <div class="card" role="article" aria-label="Hidden Gems for Budget Travelers">
            <div class="kicker">Budget Friendly • Offbeat</div>
            <div class="footer">Discover hidden gems around the world while keeping your budget happy.</div>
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
            <div class="hero" role="banner" aria-label="Hidden Gems hero">
                <div class="hero-thumb">TRVL</div>
                <div class="hero-text">
                    <h1 class="title">Hidden Gems — World & Beyond</h1>
                    <p class="subtitle">Secret spots across the world for travellers who want adventure without the price tag.</p>
                </div>
            </div>

          
            <div class="cta-top">
                <a href="#" class="btn-primary" onclick="navigateToRandom(event)">🚀 Take Me Somewhere Crazy</a>
            </div>
            
            <div class="cta-bottom">
                <a href="#" class="btn-secondary" onclick="navigateToRandom(event)">🔥 Watch Now Instantly</a>
                <a href="#" class="btn-secondary" onclick="navigateToRandom(event)">😲 What’s Inside?</a>
            </div>
             <div class="footer">Travel smart, save more, and explore hidden gems worldwide.</div>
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
                    <div class="badge">1</div>
                    <div class="item-content">
                        <a href="#" class="item-title" onclick="navigateToRandom(event)">Matera, Italy — Ancient Cave Towns</a>
                        <p class="item-desc">Stone-carved dwellings, narrow lanes and affordable guesthouses away from peak-season crowds. A photogenic pick for culture lovers and slow travellers.</p>
                        <div class="item-links">
                            <a href="#" class="link-pill" onclick="navigateToRandom(event)">How to reach</a>
                            <a href="#" class="link-pill" onclick="navigateToRandom(event)">Budget stays</a>
                        </div>
                    </div>
                </li>

                <li class="list-item">
                    <div class="badge">2</div>
                    <div class="item-content">
                        <a href="#" class="item-title" onclick="navigateToRandom(event)">Mostar, Bosnia &amp; Herzegovina — Timeless Bridges</a>
                        <p class="item-desc">Ottoman lanes, the iconic Stari Most and low-cost cafés. Great for a short international break with rich history and wallet-friendly prices.</p>
                        <div class="item-links">
                            <a href="#" class="link-pill" onclick="navigateToRandom(event)">Local eats</a>
                            <a href="#" class="link-pill" onclick="navigateToRandom(event)">Where to stay</a>
                        </div>
                    </div>
                </li>

                <li class="list-item">
                    <div class="badge">3</div>
                    <div class="item-content">
                        <a href="#" class="item-title" onclick="navigateToRandom(event)">Sapa, Vietnam — Rice-Terrace Treks</a>
                        <p class="item-desc">Colourful hill-tribe markets, misty rice terraces and homestay culture — perfect for trekking on a modest budget with memorable local experiences.</p>
                        <div class="item-links">
                            <a href="#" class="link-pill" onclick="navigateToRandom(event)">Trekking tips</a>
                            <a href="#" class="link-pill" onclick="navigateToRandom(event)">Homestays</a>
                        </div>
                    </div>
                </li>

                <li class="list-item">
                    <div class="badge">4</div>
                    <div class="item-content">
                        <a href="#" class="item-title" onclick="navigateToRandom(event)">Ksamil, Albania — Blue Coastal Escapes</a>
                        <p class="item-desc">Clear waters, small-budget guesthouses and relaxed beach life — an affordable alternative to busy Mediterranean hotspots during shoulder season.</p>
                        <div class="item-links">
                            <a href="#" class="link-pill" onclick="navigateToRandom(event)">Beaches & ferries</a>
                            <a href="#" class="link-pill" onclick="navigateToRandom(event)">Budget cafés</a>
                        </div>
                    </div>
                </li>
            </ul>
            

            <div class="tips" role="region" aria-label="Budget travel tips">
                <strong style="display:block;margin-bottom:8px;font-weight:900">Smart Budget Tips</strong>
                <ul>
                    <li>Travel off-peak or shoulder season for lower fares and cheaper stays; book trains/buses and local ferries early where possible.</li>
                    <li>Use local guesthouses and homestays — they’re cheaper and connect you with authentic food and tips from hosts.</li>
                    <li>Carry a versatile travel adaptor, basic medicines and a refillable water bottle to avoid small emergency expenses.</li>
                </ul>

                <div class="checklist" aria-hidden="false">
                    <div class="pill">Passport & ID</div>
                    <div class="pill">Visas & entry rules</div>
                    <div class="pill">Local currency / card</div>
                    <div class="pill">Travel insurance</div>
                </div>
            </div>

            <div class="footer">Explore responsibly • Check visa rules, travel advisories and weather for each country. Tap any link to open a suggested guide.</div>
        </div>
    </div>


    <script>
        sessionStorage.setItem('landingTime', Date.now());
        sessionStorage.removeItem('firstInterstitial');
        const sampleUrls = [
            "https://travel.yaem2022.org/how-to-find-cheap-flights-and-save-big-on-your-next-trip",
            "https://travel.yaem2022.org/how-to-travel-the-world-without-breaking-the-bank",
            "https://travel.yaem2022.org/solo-travel-safety-tips-every-adventurer-should-know",
            "https://travel.yaem2022.org/essential-packing-hacks-for-stress-free-trips",
            "https://travel.yaem2022.org/best-time-to-travel-month-by-month-travel-calendar-2025"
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