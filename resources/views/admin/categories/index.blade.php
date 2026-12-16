@extends('layouts.app')

@section('title', 'Kelola Kategori — Admin PADU')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold text-stone-900 mb-6">Manajemen Master Kategori Pakaian</h1>

    @if($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-stone-200 self-start">
            <h2 class="font-bold text-stone-900 mb-4">Tambah Kategori</h2>
            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Nama Kategori</label>
                    <input type="text" name="name" required placeholder="Misal: Tas & Ransel"
                           class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Deskripsi</label>
                    <textarea name="description" rows="2" class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm"></textarea>
                </div>
                <button type="submit" class="w-full bg-stone-900 text-white py-2 rounded-xl text-sm font-semibold hover:bg-stone-800">
                    Tambah
                </button>
            </form>
        </div>

        <div class="md:col-span-2 bg-white rounded-2xl border border-stone-200 overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Jumlah Item</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach($categories as $cat)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-stone-900">{{ $cat->name }}</p>
                                <p class="text-xs text-stone-500">{{ $cat->description }}</p>
                            </td>
                            <td class="px-4 py-3 text-stone-600">{{ $cat->clothing_items_count }}</td>
                            <td class="px-4 py-3 text-right">
                                <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-600 hover:underline font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
