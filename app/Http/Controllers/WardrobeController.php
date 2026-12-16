<?php

namespace App\Http\Controllers;

use App\Models\ClothingCategory;
use App\Models\ClothingItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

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
}
