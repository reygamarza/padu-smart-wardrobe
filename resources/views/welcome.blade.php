@extends('layouts.app')

@section('title', 'PADU — Satu Lemari, Banyak Gaya')

@section('content')
<div class="py-10 sm:py-16 text-center max-w-3xl mx-auto">
    <span class="inline-block bg-stone-200/70 text-stone-700 text-xs font-semibold px-3 py-1 rounded-full mb-4">
        Smart Wardrobe & AI Outfit Stylist
    </span>
    <h1 class="text-3xl sm:text-5xl font-bold text-stone-900 tracking-tight leading-tight">
        Satu Lemari, Banyak Gaya.
    </h1>
    <p class="mt-4 text-base sm:text-lg text-stone-600 leading-relaxed">
        Kelola koleksi pakaian pribadimu secara digital dan biarkan AI meracik kombinasi outfit terbaik sesuai acara, gaya, serta proporsi tubuhmu—tanpa harus beli baju baru.
    </p>
    <div class="mt-8 flex flex-col sm:flex-row justify-center gap-3">
        @auth
            <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}" class="bg-stone-900 text-white px-6 py-3 rounded-xl font-semibold hover:bg-stone-800 transition">
                Buka Dashboard Saya
            </a>
        @else
            <a href="{{ route('register') }}" class="bg-stone-900 text-white px-6 py-3 rounded-xl font-semibold hover:bg-stone-800 transition">
                Mulai Kelola Lemari
            </a>
            <a href="{{ route('login') }}" class="bg-white border border-stone-300 text-stone-700 px-6 py-3 rounded-xl font-semibold hover:bg-stone-100 transition">
                Masuk Akun Demo
            </a>
        @endauth
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
    <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm">
        <div class="w-10 h-10 bg-stone-100 rounded-xl flex items-center justify-center font-bold text-stone-900 mb-4">01</div>
        <h3 class="font-bold text-stone-900 text-lg">Digitalisasi Lemari</h3>
        <p class="text-sm text-stone-600 mt-2">Catat dan unggah foto kaos, kemeja, celana, hingga sepatumu dalam satu tempat yang rapi.</p>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm">
        <div class="w-10 h-10 bg-stone-100 rounded-xl flex items-center justify-center font-bold text-stone-900 mb-4">02</div>
        <h3 class="font-bold text-stone-900 text-lg">Personalisasi Profil</h3>
        <p class="text-sm text-stone-600 mt-2">Atur preferensi potongan pakaian (slim, regular, oversized) agar saran kombinasi terasa pas.</p>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm">
        <div class="w-10 h-10 bg-stone-100 rounded-xl flex items-center justify-center font-bold text-stone-900 mb-4">03</div>
        <h3 class="font-bold text-stone-900 text-lg">Racikan AI Stylist</h3>
        <p class="text-sm text-stone-600 mt-2">Pilih acara dan gaya, lalu dapatkan alternatif kombinasi lengkap dengan analisis warna & proporsi.</p>
    </div>
</div>
@endsection
