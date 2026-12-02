<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class ConsentController extends Controller
{
    /**
     * Save the visitor's choice. Cookies queued here are encrypted by Laravel
     * and readable later with $request->cookie('gsia_consent').
     */
    public function store(Request $request)
    {
        $choice = $request->validate([
            'choice' => ['required', 'in:accepted,declined'],
        ])['choice'];

        Cookie::queue('gsia_consent', $choice, 60 * 24 * 365); // 1 year

        if ($choice === 'declined') {
            // Stop tracking: remove the visitor ID cookie if one was set earlier.
            Cookie::queue(Cookie::forget('visitor_id'));
        }

        return redirect()->back(fallback: route('home'));
    }
}
