@extends('layouts.app')

@section('title', 'Edit Pakaian — PADU')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 sm:p-8 rounded-2xl border border-stone-200">
    <div class="mb-6">
        <a href="{{ route('wardrobe.index') }}" class="text-xs text-stone-500 hover:text-stone-900">&larr; Kembali ke Lemari</a>
        <h1 class="text-xl font-bold text-stone-900 mt-2">Edit Informasi Pakaian</h1>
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

    <form action="{{ route('wardrobe.update', $item) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Kategori Pakaian *</label>
            <select name="category_id" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $item->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Nama Pakaian *</label>
            <input type="text" name="name" value="{{ old('name', $item->name) }}" required
                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Warna Utama *</label>
                <input type="text" name="color" value="{{ old('color', $item->color) }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Potongan (Fit) *</label>
                <select name="fit_type" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white">
                    <option value="regular" {{ old('fit_type', $item->fit_type) == 'regular' ? 'selected' : '' }}>Regular Fit</option>
                    <option value="slim" {{ old('fit_type', $item->fit_type) == 'slim' ? 'selected' : '' }}>Slim Fit</option>
                    <option value="oversized" {{ old('fit_type', $item->fit_type) == 'oversized' ? 'selected' : '' }}>Oversized</option>
                    <option value="standard" {{ old('fit_type', $item->fit_type) == 'standard' ? 'selected' : '' }}>Standard</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Ukuran</label>
                <input type="text" name="size_label" value="{{ old('size_label', $item->size_label) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Ganti Foto (Biarkan kosong jika tidak ingin mengubah)</label>
            <input type="file" name="image" accept="image/*"
                   class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-stone-900 file:text-white file:text-xs">
        </div>

        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Catatan</label>
            <textarea name="notes" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">{{ old('notes', $item->notes) }}</textarea>
        </div>

        <button type="submit" class="w-full bg-stone-900 text-white py-2.5 rounded-xl font-semibold text-sm hover:bg-stone-800 transition">
            Simpan Perubahan
        </button>
    </form>
</div>
@endsection
