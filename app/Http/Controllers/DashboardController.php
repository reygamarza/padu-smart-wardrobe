<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $totalItems = $user->clothingItems()->count();
        $totalRecommendations = $user->aiRecommendations()->count();
        $bodyProfile = $user->bodyProfile;
        $recentItems = $user->clothingItems()->with('category')->latest()->take(4)->get();

        return view('user.dashboard', compact(
            'user',
            'totalItems',
            'totalRecommendations',
            'bodyProfile',
            'recentItems'
        ));
    }
}
