<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Http\Controllers\Controller;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;

class LogoutController extends Controller
{
    /**
     * Invalidate the token.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(Request $request)
    {
        try {
            // চেষ্টা করুন টোকেনটি ইনভ্যালিডেট করার
            JWTAuth::invalidate(JWTAuth::getToken());

            // যদি সফল হয়, সফল রেসপন্স পাঠান
            return response()->json([
                'success' => true,
                'message' => 'Logout successful!',
            ]);

        } catch (JWTException $e) {
            // যদি টোকেন পার্স করতে সমস্যা হয় (যেমন, টোকেন নেই বা ফরম্যাট ভুল)
            // এটিকে ব্যর্থতা হিসেবে না দেখে একটি সফল রেসপন্স পাঠানোই ভালো,
            // কারণ ব্যবহারকারী ইতিমধ্যেই লগআউট অবস্থায় আছে।
            // তবে, একটি ভিন্ন মেসেজ দেওয়া যেতে পারে।
            return response()->json([
                'success' => true,
                'message' => 'User is already logged out or token is invalid.',
            ], 200); // 200 OK סטטাস কোড ব্যবহার করা হচ্ছে
        }
    }
}