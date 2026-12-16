@extends('layouts.app')

@section('title', 'Daftar Akun — PADU')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-2xl border border-stone-200 shadow-sm mt-6">
    <h2 class="text-2xl font-bold text-stone-900">Buat Akun Baru</h2>
    <p class="text-sm text-stone-500 mt-1">Mulai bangun lemari pintar pribadimu hari ini.</p>

    @if($errors->any())
        <div class="mt-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST" class="mt-6 space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:border-stone-900 text-sm"
                placeholder="Nama kamu">
        </div>
        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:border-stone-900 text-sm"
                placeholder="nama@email.com">
        </div>
        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Password (min. 8 karakter)</label>
            <input type="password" name="password" required
                class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:border-stone-900 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required
                class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:border-stone-900 text-sm">
        </div>
        <button type="submit" class="w-full bg-stone-900 text-white py-2.5 rounded-xl font-semibold text-sm hover:bg-stone-800 transition">
            Daftar Sekarang
        </button>
    </form>

    <p class="text-center text-xs text-stone-500 mt-5">
        Sudah punya akun? <a href="{{ route('login') }}" class="text-stone-900 font-semibold underline">Masuk di sini</a>
    </p>
</div>
@endsection
