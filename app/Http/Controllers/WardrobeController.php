<?php

namespace App\Http\Controllers;

use App\Models\ClothingCategory;
use App\Models\ClothingItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Services\AiStylistService;
use Exception;

class WardrobeController extends Controller
{
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $categories = ClothingCategory::all();
        $query = $user->clothingItems()->with('category');

        // Filter berdasarkan kategori
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Pencarian berdasarkan nama atau warna pakaian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('color', 'like', "%{$search}%");
            });
        }

        $items = $query->latest()->get();

        return view('user.wardrobe.index', compact('items', 'categories'));
    }

    public function create()
    {
        $categories = ClothingCategory::all();
        return view('user.wardrobe.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:clothing_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'color' => ['required', 'string', 'max:100'],
            'fit_type' => ['required', 'in:slim,regular,oversized,standard'],
            'size_label' => ['nullable', 'string', 'max:20'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'image.required' => 'Foto pakaian wajib diunggah.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        $path = $request->file('image')->store('wardrobe', 'public');

        /** @var User $user */
        $user = Auth::user();

        $user->clothingItems()->create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'color' => $validated['color'],
            'fit_type' => $validated['fit_type'],
            'size_label' => $validated['size_label'],
            'image_path' => 'storage/' . $path,
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('wardrobe.index')->with('success', 'Pakaian berhasil ditambahkan ke lemari!');
    }

    public function edit(ClothingItem $wardrobe)
    {
        // Pastikan hanya pemilik baju yang bisa mengedit
        if ($wardrobe->user_id !== Auth::id()) {
            abort(403);
        }

        $categories = ClothingCategory::all();
        return view('user.wardrobe.edit', ['item' => $wardrobe, 'categories' => $categories]);
    }

    public function update(Request $request, ClothingItem $wardrobe)
    {
        if ($wardrobe->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'category_id' => ['required', 'exists:clothing_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'color' => ['required', 'string', 'max:100'],
            'fit_type' => ['required', 'in:slim,regular,oversized,standard'],
            'size_label' => ['nullable', 'string', 'max:20'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $data = [
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'color' => $validated['color'],
            'fit_type' => $validated['fit_type'],
            'size_label' => $validated['size_label'],
            'notes' => $validated['notes'],
        ];

        if ($request->hasFile('image')) {
            // Hapus foto lama jika berasal dari folder storage
            if (str_starts_with($wardrobe->image_path, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $wardrobe->image_path));
            }
            $path = $request->file('image')->store('wardrobe', 'public');
            $data['image_path'] = 'storage/' . $path;
        }

        $wardrobe->update($data);

        return redirect()->route('wardrobe.index')->with('success', 'Informasi pakaian berhasil diperbarui!');
    }

    public function destroy(ClothingItem $wardrobe)
    {
        if ($wardrobe->user_id !== Auth::id()) {
            abort(403);
        }

        if (str_starts_with($wardrobe->image_path, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $wardrobe->image_path));
        }

        $wardrobe->delete();

        return redirect()->route('wardrobe.index')->with('success', 'Pakaian dihapus dari lemari.');
    }

    public function analyzeImage(Request $request, AiStylistService $aiService)
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'image.required' => 'Pilih foto pakaian terlebih dahulu sebelum menjalankan deteksi AI.',
            'image.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        try {
            $file = $request->file('image');
            $base64 = base64_encode(file_get_contents($file->getRealPath()));
            $mimeType = $file->getMimeType();

            $categories = ClothingCategory::select('id', 'name')->get()->toArray();
            $result = $aiService->analyzeClothingImage($base64, $mimeType, $categories);

            return response()->json([
                'success' => true,
                'data' => $result,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function loadStarterPack()
    {
        /** @var User $user */
        $user = Auth::user();
        $catMap = ClothingCategory::pluck('id', 'slug');

        if ($catMap->isEmpty()) {
            return back()->withErrors(['error' => 'Kategori master belum tersedia.']);
        }

        $starterItems = [
            ['slug' => 'atasan', 'name' => 'Kaos Putih Polos Heavyweight', 'color' => 'Putih', 'fit_type' => 'regular', 'size_label' => 'M', 'image_path' => 'images/demo/kaos-putih.jpg', 'notes' => 'Dasar outfit harian yang serbaguna.'],
            ['slug' => 'atasan', 'name' => 'Kemeja Oxford Navy', 'color' => 'Navy', 'fit_type' => 'regular', 'size_label' => 'M', 'image_path' => 'images/demo/kemeja-navy.jpg', 'notes' => 'Rapi untuk kuliah maupun presentasi.'],
            ['slug' => 'luaran', 'name' => 'Work Jacket Hitam', 'color' => 'Hitam', 'fit_type' => 'regular', 'size_label' => 'M', 'image_path' => 'images/demo/jaket-hitam.jpg', 'notes' => 'Outer tangguh untuk aktivitas luar ruangan.'],
            ['slug' => 'bawahan', 'name' => 'Celana Jeans Biru Klasik', 'color' => 'Biru Denim', 'fit_type' => 'regular', 'size_label' => '30', 'image_path' => 'images/demo/jeans-biru.jpg', 'notes' => 'Potongan straight-regular klasik.'],
            ['slug' => 'bawahan', 'name' => 'Celana Chino Beige', 'color' => 'Beige', 'fit_type' => 'slim', 'size_label' => '30', 'image_path' => 'images/demo/chino-beige.jpg', 'notes' => 'Warna netral yang bersih dan modern.'],
            ['slug' => 'sepatu', 'name' => 'Sneakers Kanvas Putih', 'color' => 'Putih', 'fit_type' => 'standard', 'size_label' => '41', 'image_path' => 'images/demo/sneakers-putih.jpg', 'notes' => 'Cocok dipadukan hampir dengan semua celana.'],
        ];

        foreach ($starterItems as $item) {
            if (isset($catMap[$item['slug']])) {
                $user->clothingItems()->create([
                    'category_id' => $catMap[$item['slug']],
                    'name' => $item['name'],
                    'color' => $item['color'],
                    'fit_type' => $item['fit_type'],
                    'size_label' => $item['size_label'],
                    'image_path' => $item['image_path'],
                    'notes' => $item['notes'],
                ]);
            }
        }

        return redirect()->route('wardrobe.index')->with('success', '6 pakaian Starter Pack berhasil ditambahkan ke lemarimu!');
    }
}
