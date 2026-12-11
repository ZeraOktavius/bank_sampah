<?php

namespace App\Http\Controllers;

use App\Models\Reward;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    public function index()
    {
        $regularRewards = Reward::where('is_system', false);
        $rewards = (clone $regularRewards)->latest()->paginate(10);
        $totalRewards = (clone $regularRewards)->count();
        $activeRewards = (clone $regularRewards)->where('is_active', true)->count();
        $inactiveRewards = (clone $regularRewards)->where('is_active', false)->count();
        $totalStock = (clone $regularRewards)->sum('stock');

        return view('rewards.index', compact(
            'rewards',
            'totalRewards',
            'activeRewards',
            'inactiveRewards',
            'totalStock'
        ));
    }

    public function create()
    {
        return view('rewards.form', ['reward' => new Reward()]);
    }

    public function store(Request $request)
    {
        Reward::create($this->validated($request));

        return to_route('rewards.index')->with('success', 'Hadiah berhasil ditambahkan.');
    }

    public function edit(Reward $reward)
    {
        abort_if($reward->is_system, 404);

        return view('rewards.form', compact('reward'));
    }

    public function update(Request $request, Reward $reward)
    {
        abort_if($reward->is_system, 404);

        $reward->update($this->validated($request));

        return to_route('rewards.index')->with('success', 'Hadiah berhasil diperbarui.');
    }

    public function destroy(Reward $reward)
    {
        abort_if($reward->is_system, 404);

        if ($reward->redemptions()->exists()) {
            return back()->withErrors([
                'delete' => 'Hadiah sudah memiliki riwayat penukaran dan tidak dapat dihapus.',
            ]);
        }

        $reward->delete();

        return back()->with('success', 'Hadiah berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'points_required' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'stock' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'points_required.max' => 'Jumlah poin melebihi batas penyimpanan.',
            'stock.max' => 'Jumlah stok melebihi batas penyimpanan.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
