<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        // এই কন্ট্রোলারের কাজ হলো শুধু অ্যাডমিন ড্যাশবোর্ডের ভিউ ফাইলটি দেখানো।
        // আপনি চাইলে এখানে ডাটাবেস থেকে কোনো তথ্য (যেমন: মোট ব্যবহারকারীর সংখ্যা, মোট সেলস ইত্যাদি)
        // ভিউতে পাঠাতে পারেন।
        
        // উদাহরণস্বরূপ:
        // $totalUsers = \App\Models\User::count();
        // $totalOrders = \App\Models\Order::count();

        // return view('admin.dashboard', compact('totalUsers', 'totalOrders'));

        // আপাতত আমরা শুধু ভিউ রিটার্ন করছি।
        return view('admin.dashboard');
    }
}