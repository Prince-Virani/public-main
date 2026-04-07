<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Storage;
use App\Models\Website;
use App\Models\CommonPage;
use App\Models\Page;
use App\Models\Ad;
use App\Models\TagManager;
use Illuminate\Support\Facades\Log;

class ResolveWebsiteContext
{
    protected string $disk = 'shared';

    public function handle(Request $request, Closure $next)
    {
        $host      = $request->getHost();
        $cacheKey  = "website_context_{$host}";
        $metaKey   = "{$cacheKey}_filetime";                              // Step 1: define separate cache key for file mtime
        $filename  = "website_context_{$host}.json";
        $disk      = Storage::disk($this->disk);

        $fileTime       = $disk->exists($filename)                       // Step 2: get JSON file’s last-modified timestamp
            ? $disk->lastModified($filename)
            : null;
        $cachedFileTime = Cache::get($metaKey);

        // Step 3: reload if cache missing OR file has been updated since last cache
        if (! Cache::has($cacheKey) || ($fileTime && $fileTime > $cachedFileTime)) {
            // if ($fileTime && $fileTime > $cachedFileTime) {              // Step 5: detect file update
            //     Log::info("Website context JSON file updated for host {$host}: {$filename}");
            // }
            $raw = [];
            if ($fileTime) {
                $raw = json_decode($disk->get($filename), true) ?: [];
            }

            if (! empty($raw['websitedetails'])) {
                $context = [
                    'websitedetails'  => Website::hydrate([$raw['websitedetails']])->first(),
                    'commonpages'     => CommonPage::hydrate($raw['commonpages'] ?? []),
                    'categoryCounts'  => $raw['categoryCounts'] ?? [],
                    'ads'             => $raw['websitedetails']['is_ads_live']
                        ? collect($raw['ads'] ?? [])->map(fn(array $g) => Ad::hydrate($g))
                        : collect(),
                    'PageActiveCount' => $raw['PageActiveCount'] ?? 0,
                    'TagManagers'     => TagManager::hydrate($raw['TagManagers'] ?? []),
                ];
                //Log::info("Website context loaded from JSON file: {$filename}");
            } else {
                $details = Website::where('domain', $host)->firstOrFail();
                $id      = $details->id;
                $common  = CommonPage::where('website_id', $id)
                    ->where('status_flag', 0)
                    ->get(['id', 'page_name', 'slug']);
                $counts  = [];
                Page::where('website_id', $id)
                    ->where('status_flag', 0)
                    ->pluck('categories')
                    ->each(
                        fn($cats) => collect(explode(',', $cats))
                            ->each(fn($c) => $counts[trim($c)] = ($counts[trim($c)] ?? 0) + 1)
                    );
                $ads     = $details->is_ads_live
                    ? Ad::where('website_id', $id)
                        ->where('status_flag', true)
                        ->get()
                        ->groupBy('ad_unit_type')
                    : collect();
                $active  = $ads->get('in_page', collect())->count();
                $tag     = TagManager::where('website_id', $id)
                    ->where('status_flag', 0)
                    ->get();

                $context = [
                    'websitedetails'  => $details,
                    'commonpages'     => $common,
                    'categoryCounts'  => $counts,
                    'ads'             => $ads,
                    'PageActiveCount' => $active,
                    'TagManagers'     => $tag,
                ];
                //Log::info("Website context loaded from database for host {$host}");
            }

            Cache::put($cacheKey, $context, now()->addDays(2));
            if ($fileTime) {
                Cache::put($metaKey, $fileTime, now()->addDays(2));        // Step 4: store the new file mtime in cache
            }
        }

        $context = Cache::get($cacheKey);

        View::share('Websitedetails',   $context['websitedetails']);
        View::share('commonpages',      $context['commonpages']);
        View::share('categoryCounts',   $context['categoryCounts']);
        View::share('ads',              $context['ads']);
        View::share('PageActiveCount',  $context['PageActiveCount']);
        View::share('TagManagers',      $context['TagManagers']);

        return $next($request);
    }
}
