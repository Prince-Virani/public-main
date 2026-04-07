<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use App\Models\Adstxt;
use App\Models\Website;


class AdsTxtController extends Controller
{
    public function show(Request $request)
    {
        $host = $request->getHost();
        $website = Website::where('domain', $host)->first();

        if (!$website) {
            return response("No ads.txt found", 404);
        }
        $ads = Adstxt::where('website_id', $website->id)
            ->where('status_flag', 0)
            ->pluck('content')
            ->toArray();

        $adsTxtContent = implode("\n", $ads);
        file_put_contents(public_path('ads.txt'), $adsTxtContent);
        
    }
}
