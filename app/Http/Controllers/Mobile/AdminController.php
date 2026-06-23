<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Mosque;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->is_super_admin, 403);

        return view('mobile.admin.home', [
            'persona' => 'super',
            'stats' => [
                'mosques' => Mosque::count(),
                'active' => Mosque::where('is_active', true)->count(),
                'plans' => Plan::count(),
                'subscriptions' => Subscription::where('status', 'active')->count(),
            ],
            'mosques' => Mosque::with('plan')
                ->withCount('users')
                ->orderBy('name')
                ->get(),
        ]);
    }
}
