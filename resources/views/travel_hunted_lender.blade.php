<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Most Haunted Places on Earth</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            background-color: #0f172a;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .wrapper {
            max-width: 480px;
            margin: 20px auto;
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 12px rgba(16, 30, 54, 0.07);
        }

        .top-title,
        .article-title {
            text-align: center;
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #888;
            font-size: 11px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .main-heading {
            font-weight: bold;
            font-size: 20px;
            margin: 15px 0 10px;
            text-align: center;
        }

        .btn-watch {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            background: linear-gradient(to right, #f50057, #d500f9);
            color: white;
            font-size: 16px;
            font-weight: bold;
            padding: 12px 0;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            margin-bottom: 15px;
            border: none;
            line-height: 1;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .btn-watch:hover {
            transform: scale(1.02);
            background: linear-gradient(to right, #e6004c, #c400f0);
        }

        .yes-no-btns {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .btn-yes,
        .btn-no {
            flex: 1;
            min-width: 48%;
            padding: 12px 0;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .btn-yes {
            background-color: #28a745;
        }

        .btn-no {
            background-color: #dc3545;
        }

        .article-content {
            font-size: 14px;
            color: #333;
            margin-bottom: 8px;
        }

        .read-more-btn {
            background: #f1f5f9;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            user-select: none;
            transition: background 0.2s ease;
        }

        .read-more-btn:hover {
            background: #e0e7ef;
        }

        #fullContent {
            display: none;
            margin-top: 10px;
        }

        @media (max-width: 520px) {
            .wrapper {
                padding: 10px 4px;
            }

            .main-heading {
                font-size: 17px;
            }

            .top-title,
            .article-title {
                font-size: 16px;
            }

            .btn-yes,
            .btn-no {
                font-size: 15px;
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
   
</head>

<body>
    <div class="wrapper">
        <div class="top-title">WORLD'S HAUNTED LOCATIONS</div>
        <div class="subtitle">SPONSORED</div>

        @if(isset($ads['header']) && $ads['header']->isNotEmpty())
        <div class="mb-3">
            @include('partials.gpt-ad', [
            'ad' => $ads['header']->first(),
            'overrideId' => $ads['header']->first()->adunit_id . '-header',
            'lazy' => false
            ])
        </div>
        @endif

        <div class="main-heading">Ready for a Scare?</div>
        <a href="#" class="btn-watch" onclick="proceed(event)">✓ Enter If You Dare</a>

        <div class="yes-no-btns">
            <a href="#" onclick="proceed(event)" class="btn-yes">Yes</a>
            <a href="#" onclick="proceed(event)" class="btn-no">No</a>
        </div>

        <div class="article-title">Top 10 Most Haunted Locations in the World</div>

        @if(isset($ads['custom_page']) && $ads['custom_page']->isNotEmpty())
        <div class="mb-3">
            @include('partials.gpt-ad', [
            'ad' => $ads['custom_page']->first(),
            'overrideId' => $ads['custom_page']->first()->adunit_id . '-custom-page',
            'lazy' => false
            ])
        </div>
        @endif

        <div class="subtitle">SPONSORED</div>

        <div class="article-content">
            Some places carry the chilling energy of the past. From ghost sightings to unexplained noises, these locations are known for eerie encounters and paranormal activity.
        </div>

        <div id="fullContent" style="display: none;">
            <div class="article-content">
                <br>
                <strong>1. Aokigahara Forest, Japan:</strong> Known as the "Suicide Forest."<br><br>
                <strong>2. Bhangarh Fort, India:</strong> Officially labeled haunted by the government.<br><br>
                <strong>3. The Tower of London, UK:</strong> Execution site with ghost stories.<br><br>
                <strong>4. Eastern State Penitentiary, USA:</strong> Former prison with terrifying energy.<br><br>
                <strong>5. Edinburgh Castle, Scotland:</strong> One of the most haunted castles.<br><br>
                <strong>6. Poveglia Island, Italy:</strong> Site of plague deaths and insane asylum.<br><br>
                <strong>7. Myrtles Plantation, USA:</strong> Historic home with many ghost reports.<br><br>
                <strong>8. Château de Brissac, France:</strong> Haunted by the Lady in Green.<br><br>
                <strong>9. Monte Cristo Homestead, Australia:</strong> Most haunted house in the country.<br><br>
                <strong>10. Banff Springs Hotel, Canada:</strong> Guests report ghostly figures.<br><br>
            </div>
        </div>

        <div class="read-more-btn" onclick="toggleReadMore()" id="readMoreBtn">
            <span class="read-label">Read More...</span>
            <span class="arrow-icon" id="arrowIcon">▼</span>
        </div>
    </div>

    <script>
        sessionStorage.setItem('landingTime', Date.now());
        sessionStorage.removeItem('firstInterstitial');

        function proceed(e) {
            if (e) e.preventDefault();
            const urls = [
                "https://travel.topsocialkhabar.com/maldives-unveiled-a-luxurious-7-day-escape-to-paradise-with-stunning-views-&-unforgettable-experiences!",
                "https://travel.topsocialkhabar.com/ultimate-5-day-fiji-travel-guide-exploring-paradise",
                "https://travel.topsocialkhabar.com/exploring-the-vibrant-nightlife-of-phuket-thailand-a-five-day-adventure",
                "https://travel.topsocialkhabar.com/10-incredible-budget-friendly-destinations-around-the-world",
                "https://travel.topsocialkhabar.com/10-days-in-seychelles",
            ];
            const randomUrl = urls[Math.floor(Math.random() * urls.length)];
            const randomValue = parseFloat((Math.random() * 100).toFixed(2));

            if (typeof fbq === "function") {
                fbq("track", "Purchase", {
                    currency: "USD",
                    value: randomValue
                });
            }

            setTimeout(() => {
                window.location.href = randomUrl;
            }, 50);
        }

        function toggleReadMore() {
            const full = document.getElementById("fullContent");
            const arrow = document.getElementById("arrowIcon");
            const label = document.querySelector(".read-label");

            if (full.style.display === "none" || full.style.display === "") {
                full.style.display = "block";
                label.innerText = "Show Less";
                arrow.innerText = "▲";
            } else {
                full.style.display = "none";
                label.innerText = "Read More...";
                arrow.innerText = "▼";
            }
        }
    </script>
    <script>
        window.onload = function() {
            ! function(f, b, e, v, n, t, s) {
                if (f.fbq) return;
                n = f.fbq = function() {
                    n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments)
                };
                if (!f._fbq) f._fbq = n;
                n.push = n;
                n.loaded = !0;
                n.version = '2.0';
                n.queue = [];
                t = b.createElement(e);
                t.async = !0;
                t.src = v;
                s = b.getElementsByTagName(e)[0];
                s.parentNode.insertBefore(t, s)
            }(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');

            fbq('init', '1181421070139186');
            fbq('track', 'PageView');
        };
    </script>
    <noscript>
        <img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=1181421070139186&ev=PageView&noscript=1" />
    </noscript>
    @if($Websitedetails->is_ads_live)
    <script src="{{ asset('js/global-ad.js') }}" defer></script>
    @endif
</body>

</html>