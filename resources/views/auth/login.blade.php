@extends('layouts.app')

@section('title', 'Masuk — PADU')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-2xl border border-stone-200 shadow-sm mt-6">
    <h2 class="text-2xl font-bold text-stone-900">Masuk ke PADU</h2>
    <p class="text-sm text-stone-500 mt-1">Akses lemari digital dan rekomendasi outfitmu.</p>

    @if($errors->any())
        <div class="mt-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST" class="mt-6 space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:border-stone-900 text-sm"
                placeholder="user@padu.test">
        </div>
        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Password</label>
            <input type="password" name="password" required
                class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:border-stone-900 text-sm"
                placeholder="••••••••">
        </div>
        <button type="submit" class="w-full bg-stone-900 text-white py-2.5 rounded-xl font-semibold text-sm hover:bg-stone-800 transition">
            Masuk
        </button>
    </form>

    <div class="mt-6 p-3.5 bg-stone-100 rounded-xl text-xs text-stone-600 space-y-1">
        <p class="font-semibold text-stone-800">Akun Demo Pengujian:</p>
        <p>User: <code class="bg-white px-1.5 py-0.5 rounded">user@padu.test</code> / <code class="bg-white px-1.5 py-0.5 rounded">password123</code></p>
        <p>Admin: <code class="bg-white px-1.5 py-0.5 rounded">admin@padu.test</code> / <code class="bg-white px-1.5 py-0.5 rounded">password123</code></p>
    </div>

    <p class="text-center text-xs text-stone-500 mt-5">
        Belum punya akun? <a href="{{ route('register') }}" class="text-stone-900 font-semibold underline">Daftar sekarang</a>
    </p>
</div>
@endsection
