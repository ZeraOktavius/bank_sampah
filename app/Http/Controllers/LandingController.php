<?php

namespace App\Http\Controllers;

use App\Models\Reward;
use App\Models\WasteCategory;
use App\Models\WasteType;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        // Kategori aktif yang memiliki setidaknya satu jenis sampah aktif.
        $categories = WasteCategory::query()
            ->where('is_active', true)
            ->withCount([
                'wasteTypes' => fn ($query) => $query->where('is_active', true),
            ])
            ->orderBy('name')
            ->get()
            ->filter(fn ($category) => $category->waste_types_count > 0)
            ->values()
            ->map(fn ($category) => [
                'id' => (int) $category->id,
                'name' => $category->name,
                'count' => (int) $category->waste_types_count,
            ]);

        // Jenis sampah mengikuti kategori dari relasi database, bukan nama hardcoded.
        $wastes = WasteType::query()
            ->with('category')
            ->where('is_active', true)
            ->whereHas('category', fn ($query) => $query->where('is_active', true))
            ->orderBy('id')
            ->get()
            ->map(function ($waste) {
                $categoryName = $waste->category?->name ?? 'Lainnya';
                $categoryKey = strtolower(trim($categoryName));

                return [
                    'id' => $waste->id,
                    'name' => $waste->name,
                    'category_id' => (int) $waste->waste_category_id,
                    'category' => $categoryName,
                    'points' => (float) $waste->points_per_kg,
                    'description' => $waste->description
                        ?: 'Jenis sampah yang diterima bank sampah.',
                    'icon' => $this->getWasteIcon($categoryKey),
                ];
            });

        // Hadiah aktif yang dikelola petugas.
        $rewards = Reward::query()
            ->where('is_active', true)
            ->orderBy('points_required')
            ->get()
            ->map(fn ($reward) => [
                'id' => $reward->id,
                'name' => $reward->name,
                'points' => (int) $reward->points_required,
                'stock' => (int) $reward->stock,
                'icon' => $this->getRewardIcon($reward->name),
            ]);

        $totalWasteTypes = $wastes->count();
        $totalRewards = $rewards->where('stock', '>', 0)->count();
        $minimumRewardPoints = $rewards->where('stock', '>', 0)->min('points');

        $bankLocation = [
            'name' => 'Bank Sampah Digital',
            'latitude' => -8.158705,
            'longitude' => 113.712497,
            'address' => 'Jl. Kalimantan IV No.Blok B, Krajan Timur, Sumbersari, Kec. Sumbersari, Kabupaten Jember, Jawa Timur 68121',
            'hours' => 'Setiap Hari, 24 Jam',
            'logo' => asset('images/logo_bsd.png'),
        ];

        return view('landing', compact(
            'categories',
            'wastes',
            'rewards',
            'totalWasteTypes',
            'totalRewards',
            'minimumRewardPoints',
            'bankLocation'
        ));
    }

    private function getWasteIcon(string $category): string
    {
        return match ($category) {
            'plastik' => '🧴',
            'kertas' => '📦',
            'logam' => '🪙',
            'kaca' => '🍾',
            default => '♻️',
        };
    }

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
