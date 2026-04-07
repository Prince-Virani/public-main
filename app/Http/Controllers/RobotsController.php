<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Website;

class RobotsController extends Controller
{
    public function show(Request $request)
    {
        $domain = $request->getHost();
        $scheme = $request->getScheme();

        $website = Website::where('domain', $domain)->first();

        if ($website) {
            // Example: site is offline to bots
            $lines = [
                'User-agent: *',
                 'Allow: /',
                'Sitemap: ' . $scheme . '://' . $domain . '/sitemap.xml',
              
            ];
        } else {
            // Fallback for unmatched domains
            $lines = [
                'User-agent: *',
                  'Allow: /',
                
            ];
        }

        return response(implode("\n", $lines), 200) // ✅ use 200 OK
            ->header('Content-Type', 'text/plain');
    }
}
