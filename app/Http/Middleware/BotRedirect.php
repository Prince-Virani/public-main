<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BotRedirect
{
    protected array $botPatterns = [
        'bot', 'crawl', 'spider', 'scrape', 'facebook', 'twitter', 'linkedin',
        'bing', 'yahoo', 'baidu', 'yandex', 'duckduckgo', 'slurp',
        'bingbot', 'msnbot', 'teoma', 'ia_archiver', 'wayback',
        'robot', 'crawler', 'indexer', 'harvester', 'extractor', 'parser',
        'curl', 'wget', 'python', 'php', 'java', 'perl', 'ruby', 'node',
        'headless', 'phantom', 'selenium', 'webdriver', 'puppeteer', 'playwright'
    ];

    protected array $allowedPackages = [
        'com.hvideo.xdownloaderpro',
        'com.facebook.katana',
        'com.instagram.android',
        'com.facebook.lite',
        'com.facebook.orca',
        'com.coloros.video',
        'com.video.downloaderapp'
    ];

    public function handle(Request $request, Closure $next)
    {
        $ua = strtolower($request->userAgent() ?? '');

        // Step 1: block known bot user-agents
        foreach ($this->botPatterns as $pattern) {
            if (str_contains($ua, $pattern)) {
                return redirect('/bot-detected');
            }
        }

        // Step 2: check X-Requested-With header
        $xrw = strtolower(trim($request->header('X-Requested-With', '')));

        // ✅ Allow if empty / missing
        if ($xrw === '') {
            return $next($request);
        }

        static $allow = null;
        if ($allow === null) {
            $allow = array_flip(array_map('strtolower', $this->allowedPackages));
        }

        if (isset($allow[$xrw])) {
            return $next($request);
        }

        return redirect('/bot-detected');
    }
}
