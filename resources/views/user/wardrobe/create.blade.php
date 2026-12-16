@extends('layouts.app')

@section('title', 'Tambah Pakaian — PADU')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 sm:p-8 rounded-2xl border border-stone-200">
    <div class="mb-6">
        <a href="{{ route('wardrobe.index') }}" class="text-xs text-stone-500 hover:text-stone-900">&larr; Kembali ke Lemari</a>
        <h1 class="text-xl font-bold text-stone-900 mt-2">Tambah Pakaian Baru</h1>
        <p class="text-xs text-stone-500 mt-1">Unggah foto pakaianmu, lalu biarkan AI mengenali nama, kategori, warna, dan potongannya secara otomatis.</p>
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

    <div id="aiVisionAlert" class="hidden mb-4 px-4 py-3 rounded-xl text-xs"></div>

    <form action="{{ route('wardrobe.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <!-- Upload Foto + Tombol AI Vision -->
        <div class="p-4 bg-stone-50 rounded-2xl border border-dashed border-stone-300">
            <label class="block text-sm font-semibold text-stone-800 mb-2">1. Pilih Foto Pakaian *</label>
            <input type="file" id="imageInput" name="image" accept="image/*" required
                   class="w-full px-3 py-2 bg-white rounded-xl border border-stone-300 text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-stone-900 file:text-white file:text-xs">

            <div id="previewBox" class="hidden mt-3 flex items-center gap-4">
                <img id="imagePreview" src="" alt="Preview" class="w-20 h-20 object-cover rounded-xl border border-stone-200 bg-white">
                <div class="flex-1">
                    <button type="button" id="aiScanBtn"
                            class="bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-semibold hover:bg-emerald-800 transition flex items-center gap-2">
                        <span>✨ Deteksi Otomatis dengan AI Vision</span>
                    </button>
                    <p class="text-[11px] text-stone-500 mt-1">Isi kolom kategori, nama, warna & fit secara instan dari foto.</p>
                </div>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Kategori Pakaian *</label>
            <select id="category_id" name="category_id" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Nama Pakaian *</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Kemeja Linen Putih"
                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Warna Utama *</label>
                <input type="text" id="color" name="color" value="{{ old('color') }}" required placeholder="Contoh: Putih"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Potongan (Fit) *</label>
                <select id="fit_type" name="fit_type" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white">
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
            <label class="block text-sm font-medium text-stone-700 mb-1">Catatan Bahan / Gaya (Opsional)</label>
            <textarea id="notes" name="notes" rows="2" placeholder="Misal: Bahan adem, cocok untuk cuaca panas."
                      class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="w-full bg-stone-900 text-white py-2.5 rounded-xl font-semibold text-sm hover:bg-stone-800 transition">
            Simpan ke Lemari
        </button>
    </form>
</div>

<script>
const imageInput = document.getElementById('imageInput');
const previewBox = document.getElementById('previewBox');
const imagePreview = document.getElementById('imagePreview');
const aiScanBtn = document.getElementById('aiScanBtn');
const aiVisionAlert = document.getElementById('aiVisionAlert');

imageInput.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        imagePreview.src = URL.createObjectURL(file);
        previewBox.classList.remove('hidden');
    } else {
        previewBox.classList.add('hidden');
    }
});

aiScanBtn.addEventListener('click', async function() {
    const file = imageInput.files[0];
    if (!file) return;

    aiScanBtn.disabled = true;
    aiScanBtn.innerHTML = '<span>Menganalisis foto dengan AI...</span>';
    aiVisionAlert.classList.add('hidden');

    const formData = new FormData();
    formData.append('image', file);

    try {
        const res = await fetch("{{ route('api.wardrobe.analyze') }}", {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        });

        const json = await res.json();

        if (!res.ok || !json.success) {
            throw new Error(json.message || 'Gagal menganalisis foto.');
        }

        const data = json.data;
        if (data.category_id) document.getElementById('category_id').value = data.category_id;
        if (data.name) document.getElementById('name').value = data.name;
        if (data.color) document.getElementById('color').value = data.color;
        if (data.fit_type) document.getElementById('fit_type').value = data.fit_type;
        if (data.notes) document.getElementById('notes').value = data.notes;

        aiVisionAlert.className = 'mb-4 px-4 py-3 rounded-xl text-xs bg-emerald-50 border border-emerald-200 text-emerald-800';
        aiVisionAlert.textContent = '✨ Berhasil! Detail pakaian otomatis terisi oleh AI Vision. Silakan periksa kembali sebelum menyimpan.';
        aiVisionAlert.classList.remove('hidden');

    } catch (err) {
        aiVisionAlert.className = 'mb-4 px-4 py-3 rounded-xl text-xs bg-red-50 border border-red-200 text-red-700';
        aiVisionAlert.textContent = err.message;
        aiVisionAlert.classList.remove('hidden');
    } finally {
        aiScanBtn.disabled = false;
        aiScanBtn.innerHTML = '<span>✨ Deteksi Otomatis dengan AI Vision</span>';
    }
});
</script>
@endsection
