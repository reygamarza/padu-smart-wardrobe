@extends('layouts.app')

@section('title', 'AI Outfit Stylist — PADU')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-stone-900">AI Outfit Stylist</h1>
    <p class="text-sm text-stone-500">Pilih acara dan gaya, lalu biarkan AI meracik kombinasi terbaik dari <strong>{{ $itemCount }} item</strong> di lemarimu.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Panel Form Input -->
    <div class="bg-white p-6 rounded-2xl border border-stone-200 self-start">
        <form id="stylistForm" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Acara / Aktivitas *</label>
                <select id="occasion" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white">
                    <option value="Kuliah / Kampus">Kuliah / Kampus</option>
                    <option value="Hangout / Nongkrong">Hangout / Nongkrong</option>
                    <option value="Kerja / Magang">Kerja / Magang</option>
                    <option value="Kencan / Jalan Santai">Kencan / Jalan Santai</option>
                    <option value="Acara Semi-Formal / Presentasi">Acara Semi-Formal / Presentasi</option>
                    <option value="Acara Formal / Kondangan">Acara Formal / Kondangan</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Gaya Berpakaian *</label>
                <select id="style" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white">
                    <option value="Casual">Casual (Santai & Rapi)</option>
                    <option value="Smart Casual">Smart Casual</option>
                    <option value="Minimalis">Minimalis & Clean</option>
                    <option value="Streetwear">Streetwear / Oversized</option>
                    <option value="Formal">Formal / Klasik</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Catatan Tambahan / Cuaca (Opsional)</label>
                <input type="text" id="notes" placeholder="Misal: Cuaca agak dingin, berangkat naik motor"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>

            <div class="p-3.5 bg-stone-50 rounded-xl border border-stone-200">
                <label class="flex items-start gap-2.5 cursor-pointer">
                    <input type="checkbox" id="use_body_profile" {{ $bodyProfile ? 'checked' : '' }} class="mt-1 rounded">
                    <div class="text-xs">
                        <span class="font-semibold text-stone-800 block">Gunakan Konteks Body Profile</span>
                        @if($bodyProfile)
                            <span class="text-stone-500">TB {{ $bodyProfile->height_cm ?? '-' }}cm / BB {{ $bodyProfile->weight_kg ?? '-' }}kg &bull; Fit: {{ ucfirst($bodyProfile->fit_preference ?? '-') }}</span>
                        @else
                            <span class="text-amber-600">Profil tubuh belum diisi (<a href="{{ route('body-profile.edit') }}" class="underline">atur di sini</a>).</span>
                        @endif
                    </div>
                </label>
            </div>

            <button type="submit" id="submitBtn"
                    class="w-full bg-stone-900 text-white py-3 rounded-xl font-semibold text-sm hover:bg-stone-800 transition flex items-center justify-center gap-2">
                <span>Padukan Outfit Sekarang</span>
            </button>
        </form>
    </div>

    <!-- Area Hasil Rekomendasi AI -->
    <div class="lg:col-span-2">
        <!-- State Awal -->
        <div id="emptyState" class="bg-white border border-dashed border-stone-300 rounded-2xl p-12 text-center">
            <p class="font-semibold text-stone-700">Belum ada racikan outfit ditampilkan</p>
            <p class="text-xs text-stone-500 mt-1">Pilih acara dan gaya di sebelah kiri, lalu klik tombol <strong>Padukan Outfit Sekarang</strong>.</p>
        </div>

        <!-- State Loading -->
        <div id="loadingState" class="hidden bg-white border border-stone-200 rounded-2xl p-12 text-center">
            <div class="inline-block w-8 h-8 border-4 border-stone-300 border-t-stone-900 rounded-full animate-spin mb-3"></div>
            <p class="font-semibold text-stone-800">AI Stylist sedang menganalisis lemarimu...</p>
            <p class="text-xs text-stone-500 mt-1">Mencocokkan warna, kategori, acara, dan proporsi potongan.</p>
        </div>

        <!-- State Error -->
        <div id="errorState" class="hidden bg-red-50 border border-red-200 text-red-700 rounded-2xl p-5 text-sm"></div>

        <!-- Container Hasil Outfit -->
        <div id="resultsContainer" class="space-y-6 hidden"></div>
    </div>
</div>

<script>
document.getElementById('stylistForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const submitBtn = document.getElementById('submitBtn');
    const emptyState = document.getElementById('emptyState');
    const loadingState = document.getElementById('loadingState');
    const errorState = document.getElementById('errorState');
    const resultsContainer = document.getElementById('resultsContainer');

    // Reset tampilan
    emptyState.classList.add('hidden');
    errorState.classList.add('hidden');
    resultsContainer.classList.add('hidden');
    loadingState.classList.remove('hidden');
    submitBtn.disabled = true;
    submitBtn.classList.add('opacity-60');

    const payload = {
        occasion: document.getElementById('occasion').value,
        style: document.getElementById('style').value,
        notes: document.getElementById('notes').value,
        use_body_profile: document.getElementById('use_body_profile').checked
    };

    try {
        const response = await fetch("{{ route('api.stylist.generate') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(payload)
        });

        const result = await response.json();
        loadingState.classList.add('hidden');

        if (!response.ok || !result.success) {
            errorState.textContent = result.message || 'Terjadi kesalahan saat memproses rekomendasi.';
            errorState.classList.remove('hidden');
            return;
        }

        renderOutfits(result.data.outfits);
        resultsContainer.classList.remove('hidden');

    } catch (err) {
        loadingState.classList.add('hidden');
        errorState.textContent = 'Gagal terhubung ke server. Periksa koneksi internetmu.';
        errorState.classList.remove('hidden');
    } finally {
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-60');
    }
});

function renderOutfits(outfits) {
    const container = document.getElementById('resultsContainer');
    container.innerHTML = '';

    outfits.forEach((outfit, index) => {
        const itemsHtml = outfit.items.map(item => `
            <div class="bg-stone-50 border border-stone-200 rounded-xl p-2.5 text-center">
                <div class="aspect-square bg-white rounded-lg overflow-hidden mb-2">
                    <img src="/${item.image_path}" alt="${item.name}"
                         onerror="this.src='https://placehold.co/300x300/f5f5f4/57534e?text=${encodeURIComponent(item.category.name)}'"
                         class="w-full h-full object-cover">
                </div>
                <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-stone-500">${item.pivot.role_in_outfit}</span>
                <p class="text-xs font-bold text-stone-900 line-clamp-1 mt-0.5">${item.name}</p>
                <p class="text-[11px] text-stone-500">${item.color}</p>
            </div>
        `).join('');

        const card = `
            <div class="bg-white border border-stone-200 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div>
                        <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full">Alternatif #${index + 1}</span>
                        <h2 class="text-lg font-bold text-stone-900 mt-1">${outfit.title}</h2>
                    </div>
                    <button onclick="toggleFavorite(${outfit.id}, this)"
                            class="px-3 py-1.5 rounded-xl border border-stone-300 text-xs font-semibold text-stone-700 hover:bg-stone-100 transition">
                        ☆ Simpan Favorit
                    </button>
                </div>

                <!-- Visual Kolase Preview -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5">
                    ${itemsHtml}
                </div>

                <!-- Analisis Penjelasan AI -->
                <div class="space-y-2.5 text-xs bg-stone-50 p-4 rounded-xl border border-stone-100">
                    <div>
                        <span class="font-bold text-stone-800">Alasan Kombinasi:</span>
                        <p class="text-stone-600 mt-0.5 leading-relaxed">${outfit.styling_reason}</p>
                    </div>
                    <div>
                        <span class="font-bold text-stone-800">Harmoni Warna:</span>
                        <p class="text-stone-600 mt-0.5 leading-relaxed">${outfit.color_harmony_notes}</p>
                    </div>
                    <div>
                        <span class="font-bold text-stone-800">Proporsi & Potongan:</span>
                        <p class="text-stone-600 mt-0.5 leading-relaxed">${outfit.proportion_notes}</p>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', card);
    });
}

async function toggleFavorite(outfitId, btn) {
    const response = await fetch(`/api/outfits/${outfitId}/favorite`, {
        method: 'PATCH',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    });
    const res = await response.json();
    if (res.success) {
        if (res.is_favorite) {
            btn.textContent = '★ Tersimpan di Favorit';
            btn.classList.add('bg-amber-50', 'border-amber-300', 'text-amber-800');
        } else {
            btn.textContent = '☆ Simpan Favorit';
            btn.classList.remove('bg-amber-50', 'border-amber-300', 'text-amber-800');
        }
    }
}
</script>
@endsection
