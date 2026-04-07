<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscriber;

class SubscriberController extends Controller
{
    public function store(Request $request)
    {
        
        $request->validate([
            'email' => 'required|email|unique:subscribers,email',
        ]);
    
        // Grab website ID from config (make sure it's set in config/app.php or your .env)
        $website = view()->shared('Websitedetails');
        $websiteId = $website->id;
    
        try {
            Subscriber::create([
                'email' => $request->email,
                'website_id' => $websiteId,
            ]);
    
            return redirect()->back()->with('success', 'Subscription successful!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again later.');
        }
    }
}