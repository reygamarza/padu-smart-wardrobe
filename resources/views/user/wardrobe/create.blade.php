@extends('layouts.app')

@section('title', 'Tambah Pakaian — PADU')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 sm:p-8 rounded-2xl border border-stone-200">
    <div class="mb-6">
        <a href="{{ route('wardrobe.index') }}" class="text-xs text-stone-500 hover:text-stone-900">&larr; Kembali ke Lemari</a>
        <h1 class="text-xl font-bold text-stone-900 mt-2">Tambah Pakaian Baru</h1>
    </div>

    @if($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('wardrobe.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Kategori Pakaian *</label>
            <select name="category_id" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Nama Pakaian *</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Kemeja Linen Putih"
                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Warna Utama *</label>
                <input type="text" name="color" value="{{ old('color') }}" required placeholder="Contoh: Putih"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Potongan (Fit) *</label>
                <select name="fit_type" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white">
                    <option value="regular" {{ old('fit_type') == 'regular' ? 'selected' : '' }}>Regular Fit</option>
                    <option value="slim" {{ old('fit_type') == 'slim' ? 'selected' : '' }}>Slim Fit</option>
                    <option value="oversized" {{ old('fit_type') == 'oversized' ? 'selected' : '' }}>Oversized</option>
                    <option value="standard" {{ old('fit_type') == 'standard' ? 'selected' : '' }}>Standard (Sepatu/Aksesori)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Ukuran (Opsional)</label>
                <input type="text" name="size_label" value="{{ old('size_label') }}" placeholder="M / L / 32 / 42"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Foto Pakaian (JPG/PNG/WEBP, Maks 2MB) *</label>
            <input type="file" name="image" accept="image/*" required
                   class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-stone-900 file:text-white file:text-xs">
        </div>

        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Catatan Bahan / Gaya (Opsional)</label>
            <textarea name="notes" rows="2" placeholder="Misal: Bahan adem, cocok untuk cuaca panas."
                      class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="w-full bg-stone-900 text-white py-2.5 rounded-xl font-semibold text-sm hover:bg-stone-800 transition">
            Simpan ke Lemari
        </button>
    </form>
</div>
@endsection
