<?php
namespace Database\Seeders;
use App\Models\Reward;
use App\Models\User;
use App\Models\WasteType;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email'=>'admin@banksampah.test'], ['name'=>'Petugas Admin','password'=>'password123','role'=>'admin','phone'=>'081234567890','address'=>'Kantor Bank Sampah']);
        User::updateOrCreate(['email'=>'nasabah@banksampah.test'], ['name'=>'Nasabah Contoh','password'=>'password123','role'=>'nasabah','phone'=>'081234567891','address'=>'Alamat Contoh']);
        $wasteTypes = [
            // Plastik
            ['name' => 'Botol Plastik PET', 'points_per_kg' => 100],
            ['name' => 'Gelas Plastik', 'points_per_kg' => 80],
            ['name' => 'Plastik HDPE', 'points_per_kg' => 120],
            ['name' => 'Plastik PP', 'points_per_kg' => 100],
            ['name' => 'Kantong Plastik/Kresek', 'points_per_kg' => 30],
            ['name' => 'Plastik Kemasan Sachet', 'points_per_kg' => 10],
            ['name' => 'Ember Plastik Bekas', 'points_per_kg' => 100],
            ['name' => 'Jerigen Plastik', 'points_per_kg' => 120],
            ['name' => 'Karung Plastik', 'points_per_kg' => 80],

            // Kertas
            ['name' => 'Kardus', 'points_per_kg' => 90],
            ['name' => 'Kertas HVS', 'points_per_kg' => 100],
            ['name' => 'Kertas Koran', 'points_per_kg' => 70],
            ['name' => 'Kertas Buku', 'points_per_kg' => 80],
            ['name' => 'Kertas Campuran', 'points_per_kg' => 50],
            ['name' => 'Karton/Dupleks', 'points_per_kg' => 60],

            // Logam
            ['name' => 'Kaleng Aluminium', 'points_per_kg' => 250],
            ['name' => 'Kaleng Besi', 'points_per_kg' => 150],
            ['name' => 'Besi Tua', 'points_per_kg' => 200],
            ['name' => 'Tembaga', 'points_per_kg' => 500],
            ['name' => 'Kuningan', 'points_per_kg' => 350],
            ['name' => 'Kabel Bekas', 'points_per_kg' => 200],

            // Kaca
            ['name' => 'Botol Kaca', 'points_per_kg' => 50],
            ['name' => 'Pecahan Kaca', 'points_per_kg' => 20],

            // Lainnya
            ['name' => 'Barang Tekstil/Pakaian Bekas', 'points_per_kg' => 40],
            ['name' => 'Ban Bekas', 'points_per_kg' => 50],
        ];

        foreach ($wasteTypes as $item) {
            WasteType::updateOrCreate(
                ['name' => $item['name']],
                [
                    'points_per_kg' => $item['points_per_kg'],
                    'is_active' => true,
                ]
            );
        }
        foreach ([['name'=>'Voucher Belanja','points_required'=>500,'stock'=>20],['name'=>'Paket Sembako','points_required'=>1000,'stock'=>10]] as $item) {
            Reward::firstOrCreate(['name'=>$item['name']], $item + ['is_active'=>true]);
        }
    }
}
