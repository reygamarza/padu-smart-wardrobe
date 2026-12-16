@extends('layouts.app')

@section('title', 'Lemari Pakaian — PADU')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-stone-900">Lemari Pakaian Saya</h1>
        <p class="text-sm text-stone-500">Kelola seluruh koleksi pakaianmu untuk dipadukan oleh AI.</p>
    </div>
    <a href="{{ route('wardrobe.create') }}" class="bg-stone-900 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-stone-800 transition self-start">
        + Tambah Pakaian
    </a>
</div>

<!-- Filter & Pencarian -->
<form action="{{ route('wardrobe.index') }}" method="GET" class="bg-white p-4 rounded-2xl border border-stone-200 mb-6 flex flex-col sm:flex-row gap-3">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Cari nama pakaian atau warna (misal: Putih, Jeans)..."
           class="flex-1 px-4 py-2 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-stone-900">

    <select name="category" class="px-4 py-2 rounded-xl border border-stone-300 text-sm bg-white focus:outline-none focus:border-stone-900">
        <option value="">Semua Kategori</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>

    <button type="submit" class="bg-stone-800 text-white px-5 py-2 rounded-xl text-sm font-semibold hover:bg-stone-700 transition">
        Filter
    </button>
    @if(request()->hasAny(['search', 'category']))
        <a href="{{ route('wardrobe.index') }}" class="px-4 py-2 rounded-xl border border-stone-300 text-sm text-stone-600 hover:bg-stone-100 text-center">
            Reset
        </a>
    @endif
</form>

<!-- Grid Koleksi -->
@if($items->isEmpty())
    <div class="bg-white border border-stone-200 rounded-2xl p-12 text-center max-w-lg mx-auto">
        <p class="text-stone-800 font-bold text-base">Lemarimu masih kosong</p>
        <p class="text-xs text-stone-500 mt-1 mb-5">Mulai tambahkan pakaianmu sendiri dengan bantuan AI Vision, atau isi cepat dengan koleksi dasar (Starter Pack).</p>
        <div class="flex flex-col sm:flex-row justify-center gap-3">
            <a href="{{ route('wardrobe.create') }}" class="bg-stone-900 text-white px-4 py-2.5 rounded-xl text-xs font-semibold hover:bg-stone-800">
                + Tambah Pakaian Sendiri
            </a>
            <form action="{{ route('wardrobe.starter') }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-stone-100 text-stone-800 border border-stone-300 px-4 py-2.5 rounded-xl text-xs font-semibold hover:bg-stone-200">
                    ⚡ 1-Klik Isi Starter Pack (6 Item)
                </button>
            </form>
        </div>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5">
        @foreach($items as $item)
            <div class="bg-white border border-stone-200 rounded-2xl overflow-hidden flex flex-col justify-between shadow-sm">
                <div>
                    <div class="aspect-square bg-stone-100 relative overflow-hidden">
                        <img src="{{ asset($item->image_path) }}" alt="{{ $item->name }}"
                             onerror="this.src='https://placehold.co/400x400/f5f5f4/57534e?text={{ urlencode($item->name) }}'"
                             class="w-full h-full object-cover">
                        <span class="absolute top-2.5 left-2.5 bg-white/90 backdrop-blur px-2.5 py-1 rounded-lg text-xs font-semibold text-stone-800 shadow-sm">
                            {{ $item->category->name }}
                        </span>
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-stone-900 text-base line-clamp-1">{{ $item->name }}</h3>
                        <div class="flex flex-wrap gap-1.5 mt-2 text-xs">
                            <span class="bg-stone-100 text-stone-700 px-2 py-0.5 rounded-md">Warna: {{ $item->color }}</span>
                            <span class="bg-stone-100 text-stone-700 px-2 py-0.5 rounded-md">Fit: {{ ucfirst($item->fit_type) }}</span>
                            @if($item->size_label)
                                <span class="bg-stone-100 text-stone-700 px-2 py-0.5 rounded-md">Size: {{ $item->size_label }}</span>
                            @endif
                        </div>
                        @if($item->notes)
                            <p class="text-xs text-stone-500 mt-2.5 line-clamp-2">{{ $item->notes }}</p>
                        @endif
                    </div>
                </div>

                <div class="px-4 py-3 bg-stone-50 border-t border-stone-100 flex justify-between items-center text-xs font-semibold">
                    <a href="{{ route('wardrobe.edit', $item) }}" class="text-stone-700 hover:text-stone-900">Edit</a>
                    <form action="{{ route('wardrobe.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus pakaian ini dari lemari?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-700">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
