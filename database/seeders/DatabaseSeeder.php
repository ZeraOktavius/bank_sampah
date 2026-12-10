<?php

namespace Database\Seeders;

use App\Models\Reward;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteType;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@banksampah.test'],
            [
                'name' => 'Petugas Admin',
                'password' => 'password123',
                'role' => 'admin',
                'phone' => '081234567890',
                'address' => 'Kantor Bank Sampah',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'nasabah@banksampah.test'],
            [
                'name' => 'Nasabah Contoh',
                'password' => 'password123',
                'role' => 'nasabah',
                'phone' => '081234567891',
                'address' => 'Alamat Contoh',
                'is_active' => true,
            ]
        );

        // Kategori dibuat terlebih dahulu agar setiap jenis sampah
        // langsung memiliki relasi kategori pada database baru.
        $categoryDescriptions = [
            'Plastik' => 'Sampah berbahan plastik.',
            'Kertas' => 'Sampah berbahan kertas dan kardus.',
            'Logam' => 'Sampah berbahan besi dan logam.',
            'Kaca' => 'Sampah berbahan kaca.',
            'Lainnya' => 'Jenis sampah di luar kategori utama.',
        ];

        $categoryIds = [];

        foreach ($categoryDescriptions as $name => $description) {
            $category = WasteCategory::firstOrCreate(
                ['name' => $name],
                ['description' => $description, 'is_active' => true]
            );

            $categoryIds[$name] = $category->id;
        }

        $wasteTypes = [
            // Plastik
            ['name' => 'Botol Plastik PET', 'points_per_kg' => 100, 'category' => 'Plastik'],
            ['name' => 'Gelas Plastik', 'points_per_kg' => 80, 'category' => 'Plastik'],
            ['name' => 'Plastik HDPE', 'points_per_kg' => 120, 'category' => 'Plastik'],
            ['name' => 'Plastik PP', 'points_per_kg' => 100, 'category' => 'Plastik'],
            ['name' => 'Kantong Plastik/Kresek', 'points_per_kg' => 30, 'category' => 'Plastik'],
            ['name' => 'Plastik Kemasan Sachet', 'points_per_kg' => 10, 'category' => 'Plastik'],
            ['name' => 'Ember Plastik Bekas', 'points_per_kg' => 100, 'category' => 'Plastik'],
            ['name' => 'Jerigen Plastik', 'points_per_kg' => 120, 'category' => 'Plastik'],
            ['name' => 'Karung Plastik', 'points_per_kg' => 80, 'category' => 'Plastik'],

            // Kertas
            ['name' => 'Kardus', 'points_per_kg' => 90, 'category' => 'Kertas'],
            ['name' => 'Kertas HVS', 'points_per_kg' => 100, 'category' => 'Kertas'],
            ['name' => 'Kertas Koran', 'points_per_kg' => 70, 'category' => 'Kertas'],
            ['name' => 'Kertas Buku', 'points_per_kg' => 80, 'category' => 'Kertas'],
            ['name' => 'Kertas Campuran', 'points_per_kg' => 50, 'category' => 'Kertas'],
            ['name' => 'Karton/Dupleks', 'points_per_kg' => 60, 'category' => 'Kertas'],

            // Logam
            ['name' => 'Kaleng Aluminium', 'points_per_kg' => 250, 'category' => 'Logam'],
            ['name' => 'Kaleng Besi', 'points_per_kg' => 150, 'category' => 'Logam'],
            ['name' => 'Besi Tua', 'points_per_kg' => 200, 'category' => 'Logam'],
            ['name' => 'Tembaga', 'points_per_kg' => 500, 'category' => 'Logam'],
            ['name' => 'Kuningan', 'points_per_kg' => 350, 'category' => 'Logam'],
            ['name' => 'Kabel Bekas', 'points_per_kg' => 200, 'category' => 'Logam'],

            // Kaca
            ['name' => 'Botol Kaca', 'points_per_kg' => 50, 'category' => 'Kaca'],
            ['name' => 'Pecahan Kaca', 'points_per_kg' => 20, 'category' => 'Kaca'],

            // Lainnya
            ['name' => 'Barang Tekstil/Pakaian Bekas', 'points_per_kg' => 40, 'category' => 'Lainnya'],
            ['name' => 'Ban Bekas', 'points_per_kg' => 50, 'category' => 'Lainnya'],
        ];

        foreach ($wasteTypes as $item) {
            WasteType::firstOrCreate(
                ['name' => $item['name']],
                [
                    'waste_category_id' => $categoryIds[$item['category']],
                    'points_per_kg' => $item['points_per_kg'],
                    'is_active' => true,
                ]
            );
        }

        $rewards = [
            ['name' => 'Voucher Belanja', 'points_required' => 500, 'stock' => 20],
            ['name' => 'Paket Sembako', 'points_required' => 1000, 'stock' => 10],
        ];

        foreach ($rewards as $item) {
            Reward::firstOrCreate(
                ['name' => $item['name']],
                $item + ['is_active' => true]
            );
        }
    }
}
