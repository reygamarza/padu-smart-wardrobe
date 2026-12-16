<?php

namespace Database\Seeders;

use App\Models\BodyProfile;
use App\Models\ClothingCategory;
use App\Models\ClothingItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Administrator
        User::create([
            'name' => 'Admin PADU',
            'email' => 'admin@padu.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Akun Demo Mahasiswa / User
        $demoUser = User::create([
            'name' => 'Reyga Demo',
            'email' => 'user@padu.test',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // 3. Body Profile Opsional untuk Akun Demo
        BodyProfile::create([
            'user_id' => $demoUser->id,
            'height_cm' => 170,
            'weight_kg' => 55,
            'usual_size' => 'M',
            'fit_preference' => 'regular',
            'silhouette_notes' => 'Suka potongan rapi dan seimbang antara atasan dan bawahan.',
        ]);

        // 4. Master Kategori Pakaian
        $categories = [
            ['name' => 'Atasan', 'slug' => 'atasan', 'description' => 'Kaos, kemeja, polo, sweater, dan blus'],
            ['name' => 'Bawahan', 'slug' => 'bawahan', 'description' => 'Celana jeans, chino, trouser, dan rok'],
            ['name' => 'Luaran (Outer)', 'slug' => 'luaran', 'description' => 'Jaket, blazer, cardigan, dan overshirt'],
            ['name' => 'Sepatu', 'slug' => 'sepatu', 'description' => 'Sneakers, loafers, boots, dan sepatu formal'],
            ['name' => 'Aksesori', 'slug' => 'aksesori', 'description' => 'Jam tangan, topi, tas, ikat pinggang, dan kacamata'],
        ];

        $catMap = [];
        foreach ($categories as $cat) {
            $created = ClothingCategory::create($cat);
            $catMap[$cat['slug']] = $created->id;
        }

        // 5. Koleksi Pakaian Contoh di Lemari Demo
        $demoItems = [
            [
                'category_id' => $catMap['atasan'],
                'name' => 'Kaos Putih Polos Heavyweight',
                'color' => 'Putih',
                'fit_type' => 'regular',
                'size_label' => 'M',
                'image_path' => 'images/demo/kaos-putih.jpg',
                'notes' => 'Katun combed tebal, nyaman dipakai kuliah harian.',
            ],
            [
                'category_id' => $catMap['atasan'],
                'name' => 'Kemeja Oxford Navy',
                'color' => 'Navy',
                'fit_type' => 'regular',
                'size_label' => 'M',
                'image_path' => 'images/demo/kemeja-navy.jpg',
                'notes' => 'Cocok untuk presentasi atau acara semi-formal.',
            ],
            [
                'category_id' => $catMap['atasan'],
                'name' => 'Kemeja Flanel Kotak Hitam-Abu',
                'color' => 'Abu-abu Gelap',
                'fit_type' => 'oversized',
                'size_label' => 'L',
                'image_path' => 'images/demo/kemeja-flanel.jpg',
                'notes' => 'Bisa dijadikan outer dengan dalaman kaos putih.',
            ],
            [
                'category_id' => $catMap['luaran'],
                'name' => 'Work Jacket Hitam',
                'color' => 'Hitam',
                'fit_type' => 'regular',
                'size_label' => 'M',
                'image_path' => 'images/demo/jaket-hitam.jpg',
                'notes' => 'Bahan kanvas kokoh, pas untuk naik motor atau hangout malam.',
            ],
            [
                'category_id' => $catMap['bawahan'],
                'name' => 'Celana Jeans Biru Klasik',
                'color' => 'Biru Denim',
                'fit_type' => 'regular',
                'size_label' => '30',
                'image_path' => 'images/demo/jeans-biru.jpg',
                'notes' => 'Potongan straight-regular yang netral.',
            ],
            [
                'category_id' => $catMap['bawahan'],
                'name' => 'Celana Chino Beige',
                'color' => 'Beige',
                'fit_type' => 'slim',
                'size_label' => '30',
                'image_path' => 'images/demo/chino-beige.jpg',
                'notes' => 'Memberikan kesan bersih dan rapi.',
            ],
            [
                'category_id' => $catMap['sepatu'],
                'name' => 'Sneakers Kanvas Putih',
                'color' => 'Putih',
                'fit_type' => 'standard',
                'size_label' => '41',
                'image_path' => 'images/demo/sneakers-putih.jpg',
                'notes' => 'Serbaguna untuk gaya casual maupun smart casual.',
            ],
            [
                'category_id' => $catMap['aksesori'],
                'name' => 'Jam Tangan Analog Silver',
                'color' => 'Silver',
                'fit_type' => 'standard',
                'size_label' => 'All Size',
                'image_path' => 'images/demo/jam-tangan.jpg',
                'notes' => 'Menambah aksen rapi pada pergelangan tangan.',
            ],
        ];

        foreach ($demoItems as $item) {
            ClothingItem::create(array_merge($item, ['user_id' => $demoUser->id]));
        }
    }
}
