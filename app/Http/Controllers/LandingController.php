<?php

namespace App\Http\Controllers;

use App\Models\WasteType;
use App\Models\Reward;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        /*
        |--------------------------------------------------------------------------
        | Data Jenis Sampah dari Database
        |--------------------------------------------------------------------------
        */

        $wastes = WasteType::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get()
            ->map(function ($waste) {

                $category = $this->getWasteCategory($waste->name);

                return [
                    'id' => $waste->id,
                    'name' => $waste->name,
                    'category' => $category,
                    'points' => (float) $waste->points_per_kg,
                    'description' => $waste->description
                        ?: 'Jenis sampah yang diterima bank sampah.',
                    'icon' => $this->getWasteIcon($category),
                ];

            });

        /*
        |--------------------------------------------------------------------------
        | Data Hadiah dari Database
        |--------------------------------------------------------------------------
        */

        $rewards = Reward::query()
            ->where('is_active', true)
            ->orderBy('points_required')
            ->get()
            ->map(function ($reward) {

                return [
                    'id' => $reward->id,
                    'name' => $reward->name,
                    'points' => (int) $reward->points_required,
                    'stock' => (int) $reward->stock,
                    'icon' => $this->getRewardIcon($reward->name),
                ];

            });

        /*
        |--------------------------------------------------------------------------
        | Statistik Katalog
        |--------------------------------------------------------------------------
        */

        $totalWasteTypes = $wastes->count();

        $totalRewards = $rewards
            ->where('stock', '>', 0)
            ->count();

        $minimumRewardPoints = $rewards
            ->where('stock', '>', 0)
            ->min('points');

        /*
        |--------------------------------------------------------------------------
        | Lokasi Bank Sampah Digital
        |--------------------------------------------------------------------------
        */

        $bankLocation = [
            'name' => 'Bank Sampah Digital',
            'latitude' => -8.158705,
            'longitude' => 113.712497,
            'address' => 'Jl. Kalimantan IV No.Blok B, Krajan Timur, Sumbersari, Kec. Sumbersari, Kabupaten Jember, Jawa Timur 68121',
            'hours' => 'Setiap Hari, 24 Jam',
            'logo' => asset('images/logo_bsd.png'),
        ];

        /*
        |--------------------------------------------------------------------------
        | Kirim Data ke View
        |--------------------------------------------------------------------------
        */

        return view('landing', compact(
            'wastes',
            'rewards',
            'totalWasteTypes',
            'totalRewards',
            'minimumRewardPoints',
            'bankLocation'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Pengelompokan Jenis Sampah
    |--------------------------------------------------------------------------
    */

    private function getWasteCategory(string $name): string
    {
        $name = strtolower(trim($name));

        $categories = [

            'plastik' => [
                'botol plastik pet',
                'gelas plastik',
                'plastik hdpe',
                'plastik pp',
                'kantong plastik/kresek',
                'plastik kemasan sachet',
                'ember plastik bekas',
                'jerigen plastik',
                'karung plastik',
            ],

            'kertas' => [
                'kardus',
                'kertas hvs',
                'kertas koran',
                'kertas buku',
                'kertas campuran',
                'karton/dupleks',
            ],

            'logam' => [
                'kaleng aluminium',
                'kaleng besi',
                'besi tua',
                'tembaga',
                'kuningan',
                'kabel bekas',
            ],

            'kaca' => [
                'botol kaca',
                'pecahan kaca',
            ],

            'lainnya' => [
                'barang tekstil/pakaian bekas',
                'ban bekas',
            ],

        ];

        foreach ($categories as $category => $items) {

            if (in_array($name, $items, true)) {

                return $category;

            }
        }

        /*
        | Pengelompokan sederhana untuk jenis sampah
        | baru yang ditambahkan Admin.
        */

        if (str_contains($name, 'plastik')) {
            return 'plastik';
        }

        if (
            str_contains($name, 'kertas') ||
            str_contains($name, 'kardus') ||
            str_contains($name, 'karton')
        ) {
            return 'kertas';
        }

        if (
            str_contains($name, 'logam') ||
            str_contains($name, 'besi') ||
            str_contains($name, 'kaleng') ||
            str_contains($name, 'aluminium') ||
            str_contains($name, 'tembaga')
        ) {
            return 'logam';
        }

        if (str_contains($name, 'kaca')) {
            return 'kaca';
        }

        return 'lainnya';
    }

    /*
    |--------------------------------------------------------------------------
    | Ikon Jenis Sampah
    |--------------------------------------------------------------------------
    */

    private function getWasteIcon(string $category): string
    {
        return match ($category) {
            'plastik' => '🧴',
            'kertas' => '📦',
            'logam' => '🥫',
            'kaca' => '🍾',
            default => '♻️',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Ikon Hadiah
    |--------------------------------------------------------------------------
    */

    private function getRewardIcon(string $name): string
    {
        $name = strtolower($name);

        if (str_contains($name, 'voucher')) {
            return '🎟️';
        }

        if (str_contains($name, 'sembako')) {
            return '🛍️';
        }

        return '🎁';
    }
}

