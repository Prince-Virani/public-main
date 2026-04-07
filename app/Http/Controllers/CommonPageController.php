<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CommonPage;

class CommonPageController extends Controller
{
    public function show(string $slug)
    {
        $website = view()->shared('Websitedetails');
        $websiteId = $website->id;
    
        $page = CommonPage::where([
            ['website_id', '=', $websiteId],
            ['slug', '=', $slug],
        ])->firstOrFail();
    
        return view('commonpage', ['page' => $page]);
    }
}