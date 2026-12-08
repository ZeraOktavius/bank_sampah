<?php

namespace App\Http\Controllers;

use App\Models\WasteCategory;
use App\Models\WasteType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WasteTypeController extends Controller
{
    public function index()
    {
        $wasteTypes = WasteType::query()
            ->with('category')
            ->latest()
            ->paginate(10);

        return view('waste-types.index', compact('wasteTypes'));
    }

    public function create()
    {
        $wasteType = new WasteType();
        $categories = WasteCategory::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('waste-types.form', compact('wasteType', 'categories'));
    }

    public function store(Request $request)
    {
        WasteType::create($this->validated($request));

        return to_route('waste-types.index')
            ->with('success', 'Jenis sampah berhasil ditambahkan.');
    }

    public function edit(WasteType $wasteType)
    {
        $wasteType->loadMissing('category');
        $categories = WasteCategory::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('waste-types.form', compact('wasteType', 'categories'));
    }

    public function update(Request $request, WasteType $wasteType)
    {
        $wasteType->update($this->validated($request));

        return to_route('waste-types.index')
            ->with('success', 'Jenis sampah berhasil diperbarui.');
    }

    public function destroy(WasteType $wasteType)
    {
        if ($wasteType->deposits()->exists()) {
            return back()->withErrors([
                'delete' => 'Jenis sampah sudah memiliki transaksi dan tidak dapat dihapus.',
            ]);
        }

        $wasteType->delete();

        return to_route('waste-types.index')
            ->with('success', 'Jenis sampah berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'waste_category_id' => [
                'required',
                Rule::exists('waste_categories', 'id')
                    ->where(fn ($query) => $query->where('is_active', true)),
            ],
            'name' => ['required', 'string', 'max:255'],
            'points_per_kg' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0.01',
                'max:99999999.99',
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'waste_category_id.exists' => 'Pilih kategori yang masih aktif.',
            'points_per_kg.decimal' => 'Poin per kilogram maksimal menggunakan dua angka di belakang koma.',
            'points_per_kg.max' => 'Nilai poin per kilogram melebihi batas yang dapat disimpan.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
