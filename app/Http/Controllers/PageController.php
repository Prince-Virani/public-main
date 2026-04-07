<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;

class PageController extends Controller
{
    public function index()
    {
        return view('home');
    }
    /**
     * Show a single page (article) and two related posts.
     */
    public function show(string $paramlink)
    {
        $websiteId = view()->shared('Websitedetails')->id;

        // 1) Fetch the main page (only the fields we need)
        $page = Page::select('id', 'name', 'image', 'paramlink', 'rendered_content', 'targeting_key_value')
            ->active()
            ->forWebsite($websiteId)
            ->where('paramlink', $paramlink)
            ->firstOrFail();

        // 2) Gather all other page IDs, shuffle in PHP, take 2
        $ids = Page::active()
            ->forWebsite($websiteId)
            ->where('id', '!=', $page->id)
            ->pluck('id');

        $randomIds = $ids->shuffle()->take(2);

        // 3) Fetch those two related pages (minimal fields)
        $otherBlogs = Page::select('id', 'name', 'paramlink')
            ->whereIn('id', $randomIds)
            ->get();

        return view('page', compact('page', 'otherBlogs'))->with('showLoader', true);
    }
}
