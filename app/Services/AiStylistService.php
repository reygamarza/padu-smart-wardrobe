<?php

namespace App\Services;

use App\Models\BodyProfile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Exception;

class AiStylistService
{
    public function generateOutfits(
        Collection $wardrobeItems,
        string $occasion,
        string $style,
        ?string $notes,
        ?BodyProfile $bodyProfile
    ): array {
        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model', 'gemini-3.5-flash-lite');

        if (empty($apiKey)) {
            throw new Exception('Konfigurasi GEMINI_API_KEY belum diisi pada file .env server.');
        }

        // 1. Format data pakaian user menjadi ringkas & terstruktur
        $itemsPayload = $wardrobeItems->map(function ($item) {
            return [
                'id' => $item->id,
                'nama' => $item->name,
                'kategori' => $item->category->name,
                'warna' => $item->color,
                'potongan_fit' => $item->fit_type,
                'ukuran' => $item->size_label,
                'catatan' => $item->notes,
            ];
        })->values()->toJson(JSON_UNESCAPED_UNICODE);

        // 2. Susun konteks Body Profile (jika ada & diaktifkan)
        $bodyContext = 'Tidak ada data profil tubuh spesifik yang disertakan.';
        if ($bodyProfile) {
            $parts = [];
            if ($bodyProfile->height_cm) $parts[] = "Tinggi badan: {$bodyProfile->height_cm} cm";
            if ($bodyProfile->weight_kg) $parts[] = "Berat badan: {$bodyProfile->weight_kg} kg";
            if ($bodyProfile->usual_size) $parts[] = "Ukuran umum: {$bodyProfile->usual_size}";
            if ($bodyProfile->fit_preference) $parts[] = "Preferensi potongan: {$bodyProfile->fit_preference}";
            if ($bodyProfile->silhouette_notes) $parts[] = "Catatan siluet: {$bodyProfile->silhouette_notes}";

            if (!empty($parts)) {
                $bodyContext = implode(', ', $parts);
            }
        }

        // 3. Susun System & User Prompt yang ketat
        $prompt = <<<PROMPT
        Kamu adalah AI Fashion Stylist profesional untuk aplikasi "PADU — Satu Lemari, Banyak Gaya".
        Tugasmu adalah meracik 2 sampai 3 alternatif kombinasi outfit HANYA menggunakan daftar pakaian yang tersedia di lemari pengguna di bawah ini.

        KONTEKS PENGGUNA:
        - Acara / Aktivitas: {$occasion}
        - Gaya Berpakaian: {$style}
        - Catatan Tambahan / Cuaca: {$notes}
        - Konteks Profil Tubuh & Preferensi: {$bodyContext}

        DAFTAR PAKAIAN DI LEMARI PENGGUNA (JSON):
        {$itemsPayload}

        ATURAN MUTLAK:
        1. HANYA gunakan "id" pakaian yang ada pada daftar di atas. DILARANG KERAS mengarang ID baru atau menyarankan pakaian di luar daftar.
        2. Setiap kombinasi outfit idealnya memadukan minimal Atasan dan Bawahan (ditambah Luaran/Sepatu/Aksesori jika tersedia dan cocok).
        3. Gunakan bahasa Indonesia yang natural, sopan, praktis, dan tidak berlebihan.
        4. Pada bagian "proportion_notes", jelaskan saran proporsi potongan pakaian berdasarkan konteks profil tubuh pengguna (tanpa menghakimi fisik dan tanpa menjanjikan ukuran jahitan mutlak). Jika profil tubuh kosong, jelaskan keseimbangan siluet potongan pakaian secara umum.
        5. Kembalikan respons HANYA dalam format JSON murni sesuai skema berikut:
        {
        "outfits": [
            {
            "title": "Nama Gaya Outfit (misal: Clean Campus Casual)",
            "items": [
                {"id": 1, "role": "Atasan"},
                {"id": 5, "role": "Bawahan"}
            ],
            "styling_reason": "Alasan mengapa kombinasi ini pas untuk acara dan gaya yang dipilih.",
            "color_harmony_notes": "Penjelasan perpaduan warna antar item.",
            "proportion_notes": "Penjelasan keseimbangan potongan pakaian dan proporsi tubuh."
            }
        ]
        }
        PROMPT;

        // 4. Panggil REST API Google Gemini
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        $response = Http::timeout(30)->post($url, [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.7,
                'responseMimeType' => 'application/json',
            ]
        ]);

        if ($response->failed()) {
            $errorMsg = $response->json('error.message') ?? 'Gagal menghubungi layanan AI.';
            throw new Exception("AI Service Error: {$errorMsg}");
        }

        $rawText = $response->json('candidates.0.content.parts.0.text');
        $decoded = json_decode($rawText, true);

        if (json_last_error() !== JSON_ERROR_NONE || !isset($decoded['outfits']) || !is_array($decoded['outfits'])) {
            throw new Exception('Respons AI tidak sesuai format JSON yang diharapkan. Silakan coba lagi.');
        }

        // 5. VALIDASI ANTI-HALUSINASI: Filter ID pakaian agar 100% milik user
        $validItemIds = $wardrobeItems->pluck('id')->toArray();
        $validatedOutfits = [];

        foreach ($decoded['outfits'] as $outfit) {
            if (empty($outfit['items']) || !is_array($outfit['items'])) {
                continue;
            }

            $cleanItems = [];
            foreach ($outfit['items'] as $itemEntry) {
                $itemId = (int) ($itemEntry['id'] ?? 0);
                if (in_array($itemId, $validItemIds, true)) {
                    $cleanItems[] = [
                        'id' => $itemId,
                        'role' => $itemEntry['role'] ?? 'Item Outfit',
                    ];
                }
            }

            // Minimal ada 2 item valid dalam 1 outfit agar layak ditampilkan
            if (count($cleanItems) >= 2) {
                $validatedOutfits[] = [
                    'title' => $outfit['title'] ?? 'Kombinasi Outfit PADU',
                    'items' => $cleanItems,
                    'styling_reason' => $outfit['styling_reason'] ?? '-',
                    'color_harmony_notes' => $outfit['color_harmony_notes'] ?? '-',
                    'proportion_notes' => $outfit['proportion_notes'] ?? '-',
                ];
            }
        }

        if (empty($validatedOutfits)) {
            throw new Exception('AI belum menemukan kombinasi minimal 2 pakaian yang cocok dari koleksimu. Coba tambahkan variasi atasan/bawahan.');
        }

        return [
            'outfits' => $validatedOutfits,
            'body_context_snapshot' => $bodyContext,
            'model_used' => $model,
        ];
    }

    public function analyzeClothingImage(string $base64Image, string $mimeType, array$categoriesList): array
    {
        $apiKey = config('services.gemini.api_key');$model = config('services.gemini.model', 'gemini-3.5-flash-lite');

        if (empty($apiKey)) {
            throw new Exception('Konfigurasi GEMINI_API_KEY belum diisi pada file .env.');
        }

        $categoriesJson = json_encode($categoriesList, JSON_UNESCAPED_UNICODE);

        $prompt = <<<PROMPT
Analisis gambar pakaian atau aksesori berikut untuk katalog aplikasi smart wardrobe "PADU".
Daftar kategori yang tersedia di database (pilih salah satu category_id yang paling sesuai):
{$categoriesJson}

Kembalikan respons HANYA dalam format JSON murni sesuai struktur berikut:
{
  "name": "Nama pakaian yang spesifik dan ringkas dalam bahasa Indonesia (contoh: Kemeja Flanel Kotak Hitam, Kaos Polos Putih)",
  "category_id": 1,
  "color": "Warna dominan dalam bahasa Indonesia (contoh: Putih, Navy, Hitam, Beige)",
  "fit_type": "pilih salah satu: slim, regular, oversized, atau standard (gunakan standard untuk sepatu/aksesori)",
  "notes": "Deskripsi singkat bahan, tekstur, atau kecocokan gaya dalam 1 kalimat"
}
PROMPT;

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        $response = Http::timeout(30)->post($url, [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt],
                        [
                            'inlineData' => [
                                'mimeType' => $mimeType,
                                'data' => $base64Image,
                            ]
                        ]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.3,
                'responseMimeType' => 'application/json',
            ]
        ]);

        if ($response->failed()) {
            $errorMsg =$response->json('error.message') ?? 'Gagal menganalisis gambar dengan AI.';
            throw new Exception("AI Vision Error: {$errorMsg}");
        }

        $rawText =$response->json('candidates.0.content.parts.0.text');
        $decoded = json_decode($rawText, true);

        if (json_last_error() !== JSON_ERROR_NONE || empty($decoded['name'])) {
            throw new Exception('AI tidak dapat mengenali detail pakaian dari gambar ini.');
        }

        return $decoded;
    }
}
