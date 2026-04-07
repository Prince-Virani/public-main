<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\PageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\CommonPageController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\AdsTxtController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/lender/yaem-hidden', function () {
    return view('travel_hidden_lender');
});
Route::get('/lender/yaem-shores', function () {
    return view('travel_shores_lender');
});




Route::get('/robots.txt', [RobotsController::class, 'show']);
//Route::get('/ads.txt', [AdsTxtController::class, 'show']);
Route::get('/category/{category}', function ($category) {
    $category = str_replace('-', ' ', $category); // Convert back to spaces
    return app()->call('App\Http\Controllers\HomeController@index', ['category' => $category]);
});

Route::post('/subscribe', [SubscriberController::class, 'store'])->name('subscribe');


Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact/submit', function (\Illuminate\Http\Request $request) {
    return back()->with('success', 'Message sent successfully!');
})->name('contact.submit');


Route::get('/{paramlink}', [PageController::class, 'show'])->name('page.show')
    ->where('paramlink', '^(?!about|contact|disclaimer|terms|privacy).*');

Route::get('/{slug}', [CommonPageController::class, 'show'])->name('commonpage.show');
