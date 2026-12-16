@extends('layouts.app')

@section('title', 'Body Profile & Preferensi — PADU')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 sm:p-8 rounded-2xl border border-stone-200">
    <h1 class="text-xl font-bold text-stone-900">Body Profile & Preferensi Gaya</h1>
    <p class="text-xs text-stone-500 mt-1 leading-relaxed">
        Data ini bersifat <strong>opsional</strong> dan dapat dihapus kapan saja. AI menggunakan informasi ini hanya sebagai konteks tambahan untuk menyarankan proporsi potongan pakaian yang nyaman—bukan sebagai standar ukuran mutlak.
    </p>

    @if($errors->any())
        <div class="mt-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('body-profile.update') }}" method="POST" class="mt-6 space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Tinggi Badan (cm)</label>
                <input type="number" name="height_cm" value="{{ old('height_cm', $profile->height_cm ?? '') }}" placeholder="170"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Berat Badan (kg)</label>
                <input type="number" name="weight_kg" value="{{ old('weight_kg', $profile->weight_kg ?? '') }}" placeholder="55"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Ukuran Umum</label>
                <input type="text" name="usual_size" value="{{ old('usual_size', $profile->usual_size ?? '') }}" placeholder="S / M / L / XL"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Preferensi Potongan Pakaian</label>
            <select name="fit_preference" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white">
                <option value="">-- Pilih Preferensi Potongan --</option>
                <option value="slim" {{ old('fit_preference', $profile->fit_preference ?? '') == 'slim' ? 'selected' : '' }}>Slim Fit (Pas di badan)</option>
                <option value="regular" {{ old('fit_preference', $profile->fit_preference ?? '') == 'regular' ? 'selected' : '' }}>Regular Fit (Standar & rapi)</option>
                <option value="relaxed" {{ old('fit_preference', $profile->fit_preference ?? '') == 'relaxed' ? 'selected' : '' }}>Relaxed Fit (Agak longgar)</option>
                <option value="oversized" {{ old('fit_preference', $profile->fit_preference ?? '') == 'oversized' ? 'selected' : '' }}>Oversized (Longgar / Streetwear)</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Catatan Siluet / Kenyamanan (Opsional)</label>
            <input type="text" name="silhouette_notes" value="{{ old('silhouette_notes', $profile->silhouette_notes ?? '') }}"
                   placeholder="Misal: Suka atasan oversized dipadukan bawahan regular."
                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
        </div>

        <button type="submit" class="w-full bg-stone-900 text-white py-2.5 rounded-xl font-semibold text-sm hover:bg-stone-800 transition">
            Simpan Profil Tubuh
        </button>
    </form>

    @if($profile)
        <form action="{{ route('body-profile.destroy') }}" method="POST" class="mt-4 pt-4 border-t border-stone-100 text-center"
              onsubmit="return confirm('Hapus seluruh data profil tubuhmu?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-xs text-red-600 hover:underline font-medium">
                Hapus Data Profil Tubuh Saya
            </button>
        </form>
    @endif
</div>
@endsection
