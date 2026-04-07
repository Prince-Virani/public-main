<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Models\Page;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Request;
use App\Models\CommonPage;
use App\Models\Website;
use Illuminate\Support\Facades\Log;
use App\Models\Ad;

use App\Models\TagManager;
use Illuminate\Support\Facades\Cache;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    

    public function boot(): void
    {
        Paginator::useBootstrap();

    }

}