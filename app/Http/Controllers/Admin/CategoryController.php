<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClothingCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = ClothingCategory::withCount('clothingItems')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:clothing_categories,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        ClothingCategory::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'],
        ]);

        return back()->with('success', 'Kategori pakaian berhasil ditambahkan.');
    }

    public function destroy(ClothingCategory $category)
    {
        if ($category->clothingItems()->count() > 0) {
            return back()->withErrors(['error' => 'Kategori tidak dapat dihapus karena masih digunakan oleh koleksi pakaian pengguna.']);
        }

        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
