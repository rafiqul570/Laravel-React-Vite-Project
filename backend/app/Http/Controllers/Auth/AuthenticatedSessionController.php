<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
// --- পরিবর্তন ১: RedirectResponse ইম্পোর্ট করুন ---
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request.
     * এই মেথডটি SPA-এর জন্য, এটি ঠিক আছে।
     */
    public function store(LoginRequest $request): \Illuminate\Http\Response
    {
        $request->authenticate();
        $request->session()->regenerate();
        return response()->noContent();
    }

    /**
     * Destroy an authenticated session.
     */
    // --- পরিবর্তন ২: রিটার্ন টাইপ পরিবর্তন করুন ---
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // --- পরিবর্তন ৩: রিডাইরেক্ট রেসপন্স পাঠান ---
        // response()->noContent() এর পরিবর্তে redirect() ব্যবহার করুন
        return redirect(config('app.frontend_url', 'http://localhost:5173'));
    }
}