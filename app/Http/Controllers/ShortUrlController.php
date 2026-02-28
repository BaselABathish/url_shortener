<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShortUrl;

class ShortUrlController extends Controller
{
    //
    public function store(Request $request)
    { try {

       // dd("entered controller");

        //dd($request->all());

        //must be full and valid url
        $data = $request->validate([
            'slug' => 'required|alpha_dash|unique:short_urls,slug',
            'url' => 'required|url'
        ]);

     //   dd($data);

        auth()->user()->urls()->create([
            'slug' => $data['slug'],
            'original_url' => $data['url']
        ]);



        return back()->with('success', 'Short URL created!');}
    catch (\Exception $e) {
        return back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }

    }


    public function destroy(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:short_urls,id'
        ]);

        auth()->user()
            ->urls()
            ->where('id', $request->id)
            ->delete();

        return back()->with('success', 'URL deleted.');
    }

    public function analytics($slug)
    {
        $url = ShortUrl::where('slug', $slug)->firstOrFail();

        // ensure the logged-in user owns this link
        if ($url->user_id !== auth()->id()) {
            abort(403);
        }

        // eager-load analytics for performance
        $analytics = $url->analytics()->latest()->get();

        return view('analytics', compact('url', 'analytics'));
    }
}
