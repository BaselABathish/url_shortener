<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ShortUrl;

class DashboardController extends Controller
{
    public function index() {
        // Get all URLs for the logged-in user, newest first
        $my_urls = ShortUrl::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        // Return the dashboard view and pass $my_urls
        return view('dashboard', compact('my_urls'));
    }
}
