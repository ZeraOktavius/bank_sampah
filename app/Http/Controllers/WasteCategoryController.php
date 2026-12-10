<?php

namespace App\Http\Controllers;

use App\Models\WasteCategory;
use App\Models\WasteType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WasteCategoryController extends Controller
{
    /** Menampilkan seluruh kategori sampah. */
    public function index()
    {
        $categories = WasteCategory::query()
            ->withCount('wasteTypes')
            ->orderBy('name')
            ->paginate(10);

        $stats = [
            'total' => WasteCategory::count(),
            'active' => WasteCategory::where('is_active', true)->count(),
            'inactive' => WasteCategory::where('is_active', false)->count(),
            'wasteTypes' => WasteType::count(),
        ];

        return view('waste-categories.index', compact('categories', 'stats'));
    }

    /** Menampilkan formulir tambah kategori. */
    public function create()
    {
        $wasteCategory = new WasteCategory();

        return view('waste-categories.form', compact('wasteCategory'));
    }

    /** Menyimpan kategori baru. */
    public function store(Request $request)
    {
        WasteCategory::create($this->validated($request));

        return to_route('waste-categories.index')
            ->with('success', 'Kategori sampah berhasil ditambahkan.');
    }

    /** Menampilkan formulir edit kategori. */
    public function edit(WasteCategory $wasteCategory)
    {
        return view('waste-categories.form', compact('wasteCategory'));
    }

    /** Memperbarui kategori. */
    public function update(Request $request, WasteCategory $wasteCategory)
    {
        $wasteCategory->update($this->validated($request, $wasteCategory));

        return to_route('waste-categories.index')
            ->with('success', 'Kategori sampah berhasil diperbarui.');
    }

    /** Menghapus kategori yang belum digunakan oleh jenis sampah. */
    public function destroy(WasteCategory $wasteCategory)
    {
        if ($wasteCategory->wasteTypes()->exists()) {
            return to_route('waste-categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh jenis sampah. Pindahkan jenis sampah ke kategori lain terlebih dahulu.');
        }

        $wasteCategory->delete();

        return to_route('waste-categories.index')
            ->with('success', 'Kategori sampah berhasil dihapus.');
    }

    /** Memvalidasi data kategori dan memastikan checkbox tersimpan sebagai boolean. */
    private function validated(Request $request, ?WasteCategory $wasteCategory = null): array
    {
        $uniqueName = Rule::unique('waste_categories', 'name');

        if ($wasteCategory?->exists) {
            $uniqueName->ignore($wasteCategory->id);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', $uniqueName],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
