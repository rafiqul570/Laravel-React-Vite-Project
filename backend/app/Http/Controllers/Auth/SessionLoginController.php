<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class SessionLoginController extends Controller
{
    /**
     * Create a web session from a JWT token.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function createSessionFromToken(Request $request)
    {
        // রিকোয়েস্ট থেকে টোকেন নিন
        $token = $request->query('token');

        if (!$token) {
            // টোকেন না থাকলে Laravel-এর লগইন পেজে পাঠান
            return redirect('/login')->withErrors(['msg' => 'Authentication token not provided.']);
        }

        try {
            // টোকেনটি সেট করুন এবং ব্যবহারকারীকে সনাক্ত করুন
            if (! $user = JWTAuth::setToken($token)->authenticate()) {
                return redirect('/login')->withErrors(['msg' => 'User not found or token invalid.']);
            }

            // --- ম্যাজিক এখানে ---
            // ব্যবহারকারীকে ওয়েব সেশনে ম্যানুয়ালি লগইন করান
            Auth::guard('web')->login($user);

            // ব্যবহারকারীকে অ্যাডমিন ড্যাশবোর্ডে রিডাইরেক্ট করুন
            // এখন সে অথেন্টিকেটেড এবং সেশন কুকি সেট হয়ে গেছে
            return redirect()->route('admin.dashboard'); // আপনার অ্যাডমিন ড্যাশবোর্ডের রুটের নাম দিন

        } catch (JWTException $e) {
            // যদি টোকেন পার্স করতে কোনো সমস্যা হয়
            return redirect('/login')->withErrors(['msg' => 'Could not process token: ' . $e->getMessage()]);
        }
    }
}
