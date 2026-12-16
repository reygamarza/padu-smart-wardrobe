@extends('layouts.app')

@section('title', 'Admin Dashboard — PADU')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-stone-900">Panel Administrator PADU</h1>
        <p class="text-sm text-stone-500">Monitoring pengguna, master kategori, dan aktivitas sistem.</p>
    </div>
    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-stone-900 text-white self-start">
        Role: Administrator
    </span>
</div>

<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
    <div class="bg-white p-5 rounded-2xl border border-stone-200">
        <p class="text-xs text-stone-500">Total Pengguna</p>
        <p class="text-2xl font-bold text-stone-900 mt-1">{{ $stats['total_users'] }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-stone-200">
        <p class="text-xs text-stone-500">Total Pakaian</p>
        <p class="text-2xl font-bold text-stone-900 mt-1">{{ $stats['total_items'] }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-stone-200">
        <p class="text-xs text-stone-500">Kategori Master</p>
        <p class="text-2xl font-bold text-stone-900 mt-1">{{ $stats['total_categories'] }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-stone-200">
        <p class="text-xs text-stone-500">Sesi AI Stylist</p>
        <p class="text-2xl font-bold text-stone-900 mt-1">{{ $stats['total_ai_sessions'] }}</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-2xl border border-stone-200">
        <h2 class="font-bold text-stone-900 mb-4">Distribusi Kategori Pakaian</h2>
        <div class="space-y-3">
            @foreach($categories as $cat)
                <div class="flex justify-between items-center text-sm border-b border-stone-100 pb-2">
                    <span class="font-medium text-stone-700">{{ $cat->name }}</span>
                    <span class="bg-stone-100 text-stone-800 px-2.5 py-0.5 rounded-full text-xs font-semibold">{{ $cat->clothing_items_count }} item</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl border border-stone-200">
        <h2 class="font-bold text-stone-900 mb-4">Pengguna Terdaftar Terbaru</h2>
        <div class="space-y-3">
            @foreach($recentUsers as $u)
                <div class="flex justify-between items-center text-sm border-b border-stone-100 pb-2">
                    <div>
                        <p class="font-semibold text-stone-800">{{ $u->name }}</p>
                        <p class="text-xs text-stone-500">{{ $u->email }}</p>
                    </div>
                    <span class="text-xs text-stone-400">{{ $u->created_at->diffForHumans() }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
