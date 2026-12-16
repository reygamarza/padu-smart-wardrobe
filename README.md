# PADU — Satu Lemari, Banyak Gaya.
**Smart Wardrobe & AI Outfit Recommendation System**

PADU adalah aplikasi web berbasis Laravel dan Artificial Intelligence (Google Gemini API) yang membantu pengguna mengelola koleksi pakaian pribadi secara digital serta mendapatkan rekomendasi kombinasi *outfit* yang dipersonalisasi berdasarkan acara, gaya berpakaian, harmoni warna, dan proporsi potongan pakaian (*Body Profile*).

---

## Fitur Utama
1. **Autentikasi Multi-Role:** Sistem registrasi, login, logout, dan pembatasan hak akses berbasis *middleware* untuk **Administrator** dan **User**.
2. **Smart Wardrobe (CRUD & Upload Foto):** Pengelolaan koleksi pakaian lengkap dengan unggah gambar, kategori master, warna, potongan (*fit*), pencarian, dan filter kategori.
3. **Body Profile & Preferensi Gaya (Opsional):** Input tinggi badan, berat badan, ukuran umum, dan preferensi siluet sebagai konteks tambahan bagi AI (dapat diubah atau dihapus kapan saja oleh pengguna).
4. **AI Outfit Stylist (Google Gemini API):** Meracik 2–3 alternatif kombinasi pakaian yang **100% berasal dari lemari pengguna** (dilengkapi validasi ID anti-halusinasi di sisi server), lengkap dengan alasan pemilihan, harmoni warna, dan analisis proporsi.
5. **Visual Outfit Collage & Riwayat:** Pratinjau susunan foto pakaian dalam satu kartu outfit, fitur simpan favorit, dan penyimpanan riwayat rekomendasi ke database MySQL.

---

## Arsitektur & Teknologi
- **Backend:** PHP 8.2+ / Laravel 11
- **Database:** MySQL (7 Tabel Relasional: `users`, `body_profiles`, `clothing_categories`, `clothing_items`, `ai_recommendations`, `outfits`, `outfit_items`)
- **Frontend:** Laravel Blade, Tailwind CSS, Vanilla JavaScript (Fetch REST API)
- **AI Integration:** Google Gemini REST API (`gemini-3.5-flash-lite`) dengan *Structured JSON Output*

---

## Cara Instalasi Lokal
1. Clone repository ini:
   ```bash
   git clone [https://github.com/USERNAME_KAMU/padu-smart-wardrobe.git](https://github.com/USERNAME_KAMU/padu-smart-wardrobe.git)
   cd padu-smart-wardrobe
