<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Membuat tabel kategori sampah

        Schema::create('waste_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Menambahkan foreign key pada jenis sampah

        Schema::table('waste_types', function (Blueprint $table) {
            $table->foreignId('waste_category_id')
                ->nullable()
                ->constrained('waste_categories')
                ->restrictOnDelete();
        });

        // Membuat kategori awal

        $categories = [
            'Plastik' => 'Sampah berbahan plastik.',
            'Kertas' => 'Sampah berbahan kertas dan kardus.',
            'Logam' => 'Sampah berbahan besi dan logam.',
            'Kaca' => 'Sampah berbahan kaca.',
            'Lainnya' => 'Jenis sampah di luar kategori utama.',
        ];

        $categoryIds = [];

        foreach ($categories as $name => $description) {

            $categoryIds[$name] = DB::table('waste_categories')
                ->insertGetId([
                    'name' => $name,
                    'description' => $description,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
        }

        // Pengelompokan jenis sampah dari seeder lama

        $wasteGroups = [

            'Plastik' => [
                'Botol Plastik PET',
                'Gelas Plastik',
                'Plastik HDPE',
                'Plastik PP',
                'Kantong Plastik/Kresek',
                'Plastik Kemasan Sachet',
                'Ember Plastik Bekas',
                'Jerigen Plastik',
                'Karung Plastik',
            ],

            'Kertas' => [
                'Kardus',
                'Kertas HVS',
                'Kertas Koran',
                'Kertas Buku',
                'Kertas Campuran',
                'Karton/Dupleks',
            ],

            'Logam' => [
                'Kaleng Aluminium',
                'Kaleng Besi',
                'Besi Tua',
                'Tembaga',
                'Kuningan',
                'Kabel Bekas',
            ],

            'Kaca' => [
                'Botol Kaca',
                'Pecahan Kaca',
            ],

            'Lainnya' => [
                'Barang Tekstil/Pakaian Bekas',
                'Ban Bekas',
            ],

        ];

        // Membuat pemetaan nama sampah ke ID kategori

        $categoryMap = [];

        foreach ($wasteGroups as $category => $names) {

            foreach ($names as $name) {

                $categoryMap[strtolower(trim($name))] =
                    $categoryIds[$category];

            }
        }

        // Mengelompokkan seluruh data sampah lama

        DB::table('waste_types')
            ->select('id', 'name')
            ->chunkById(200, function ($wastes) use (
                $categoryMap,
                $categoryIds
            ) {

                foreach ($wastes as $waste) {

                    $name = strtolower(trim($waste->name));

                    $categoryId = $categoryMap[$name]
                        ?? $categoryIds['Lainnya'];

                    DB::table('waste_types')
                        ->where('id', $waste->id)
                        ->update([
                            'waste_category_id' => $categoryId,
                        ]);

                }

            });
    }

    public function down(): void
    {
        Schema::table('waste_types', function (Blueprint $table) {

            $table->dropConstrainedForeignId('waste_category_id');

        });

        Schema::dropIfExists('waste_categories');
    }
};