<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;

class HomeController extends Controller
{
   

    public function index(Request $request, $category = null)
    {
        
            $website = view()->shared('Websitedetails');
        
            if (!$website) {
                abort(404, 'Website not found');
            }
        
            $websiteId = $website->id;
            
            $theme = $website->website_theme ?? 'default';
        
            // Fetch latest posts for sidebar
            $latestPosts = Page::where('website_id', $websiteId)->where('status_flag', 0)
                                ->latest()
                                ->take(5)
                                ->get();
        
            // Main post query
            $query = Page::where('website_id', $websiteId)->where('status_flag', 0)->latest();
        
            // Filter by category if passed
           if ($category) {
                $query->where(function ($q) use ($category) {
                    $q->where('categories', 'LIKE', $category)
                      ->orWhere('categories', 'LIKE', $category . ',%')
                      ->orWhere('categories', 'LIKE', '%,' . $category)
                      ->orWhere('categories', 'LIKE', '%,' . $category . ',%');
                });
            }
        
            // Search functionality
            if ($request->filled('search')) {
                $searchTerm = $request->search;
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('name', 'like', '%' . $searchTerm . '%')
                      ->orWhere('categories', 'like', '%' . $searchTerm . '%');
                });
            }

        
            // Paginate results
            $posts = $query->orderBy('updated_at', 'desc')->paginate(10);
        
            // Determine theme-specific view
            $view = view()->exists("themes.$theme.home")
                ? "themes.$theme.home"
                : "themes.default.home"; // fallback
        
            // Return view with all the juice
            return view($view, [
                'posts' => $posts,
                'latestPosts' => $latestPosts
            ]);
    }
    
}
