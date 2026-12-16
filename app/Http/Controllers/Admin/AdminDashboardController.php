<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiRecommendation;
use App\Models\ClothingCategory;
use App\Models\ClothingItem;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_items' => ClothingItem::count(),
            'total_categories' => ClothingCategory::count(),
            'total_ai_sessions' => AiRecommendation::count(),
        ];

        $categories = ClothingCategory::withCount('clothingItems')->get();
        $recentUsers = User::where('role', 'user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'categories', 'recentUsers'));
    }
}
