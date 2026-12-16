@extends('layouts.app')

@section('title', 'Dashboard User — PADU')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-stone-900">Halo, {{ $user->name }}!</h1>
        <p class="text-sm text-stone-500">Siap memadukan gaya terbaik dari lemarimu hari ini?</p>
    </div>
    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 self-start">
        Role: Pengguna (User)
    </span>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
    <div class="bg-white p-6 rounded-2xl border border-stone-200">
        <p class="text-xs font-medium text-stone-500 uppercase">Total Koleksi Pakaian</p>
        <p class="text-3xl font-bold text-stone-900 mt-2">{{ $totalItems }} <span class="text-sm font-normal text-stone-500">item</span></p>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-stone-200">
        <p class="text-xs font-medium text-stone-500 uppercase">Sesi Rekomendasi AI</p>
        <p class="text-3xl font-bold text-stone-900 mt-2">{{ $totalRecommendations }} <span class="text-sm font-normal text-stone-500">kali</span></p>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-stone-200">
        <p class="text-xs font-medium text-stone-500 uppercase">Status Body Profile</p>
        <p class="text-lg font-bold text-stone-900 mt-2">
            @if($bodyProfile)
                {{ $bodyProfile->height_cm ?? '-' }} cm / {{ $bodyProfile->weight_kg ?? '-' }} kg ({{ ucfirst($bodyProfile->fit_preference ?? 'Normal') }})
            @else
                <span class="text-amber-600 text-sm">Belum diatur (Opsional)</span>
            @endif
        </p>
    </div>
</div>

<div class="bg-white p-6 rounded-2xl border border-stone-200">
    <h2 class="font-bold text-stone-900 mb-4">Koleksi Terbaru di Lemarimu</h2>
    @if($recentItems->isEmpty())
        <p class="text-sm text-stone-500">Belum ada pakaian di lemari.</p>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach($recentItems as $item)
                <div class="border border-stone-200 rounded-xl p-3">
                    <div class="aspect-square bg-stone-100 rounded-lg mb-2 flex items-center justify-center overflow-hidden">
                        <img src="{{ asset($item->image_path) }}" alt="{{ $item->name }}"
                             onerror="this.src='https://placehold.co/300x300/f5f5f4/57534e?text={{ urlencode($item->category->name) }}'"
                             class="w-full h-full object-cover">
                    </div>
                    <span class="text-[11px] font-semibold text-stone-500">{{ $item->category->name }}</span>
                    <h3 class="text-sm font-bold text-stone-900 truncate">{{ $item->name }}</h3>
                    <p class="text-xs text-stone-500">{{ $item->color }} &bull; {{ ucfirst($item->fit_type) }}</p>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
