<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShortUrl;
use Illuminate\Http\RedirectResponse;
use App\Models\Analytics;

class RedirectController extends Controller
{
    //
    public function handle($slug, Request $request)
    {
        $url = ShortUrl::where('slug', $slug)->firstOrFail();

        // log click


        $userAgent = strtolower($request->userAgent() ?? '');

        if (!str_contains($userAgent, 'bot')) {
            $url->analytics()->create([
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'referrer' => $request->headers->get('referer')
            ]);
        }

        return redirect()->away($url->original_url);
    }
}

