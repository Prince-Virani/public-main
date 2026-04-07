<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class ResetWebsiteCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Usage: php artisan reset:website-cache yourdomain.com
     */
    protected $signature = 'reset:website-cache {domain}';

    /**
     * The console command description.
     */
    protected $description = 'Clear all website-related cache by domain name';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $domain = $this->argument('domain');
        $websiteKey = "website:{$domain}";

        // Try to retrieve website ID from cache or database
        $website = Cache::get($websiteKey) ?? \App\Models\Website::where('domain', $domain)->first();

        if (!$website) {
            $this->error("❌ Website not found for domain: {$domain}");
            return 1;
        }

        $websiteId = $website->id;

        // Cache keys to clear
        $keys = [
            $websiteKey,
            "commonpages:{$websiteId}",
            "categoryCounts:{$websiteId}",
            "ads:{$websiteId}",
            "tagmanagers:{$websiteId}",
        ];

        foreach ($keys as $key) {
            Cache::forget($key);
        }

        $this->info("✅ Cache cleared for domain: {$domain} (ID: {$websiteId})");
        return 0;
    }
}
