<?php

namespace App\Http\Controllers;

use App\Models\WasteCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WasteCategoryController extends Controller
{
    // Menampilkan daftar kategori
    public function index()
    {
        $categories = WasteCategory::withCount('wasteTypes')
            ->orderBy('name')
            ->paginate(10);

        return view('waste-categories.index', compact('categories'));
    }

    // Menampilkan form tambah kategori
    public function create()
    {
        return view('waste-categories.create');
    }

    // Menyimpan kategori baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:waste_categories,name',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        WasteCategory::create($validated);

        return redirect()
            ->route('waste-categories.index')
            ->with('success', 'Kategori sampah berhasil ditambahkan.');
    }

    // Menampilkan form edit kategori
    public function edit(WasteCategory $wasteCategory)
    {
        return view(
            'waste-categories.edit',
            compact('wasteCategory')
        );
    }

    // Memperbarui kategori
    public function update(
        Request $request,
        WasteCategory $wasteCategory
    ) {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('waste_categories', 'name')
                    ->ignore($wasteCategory->id),
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        $wasteCategory->update($validated);

        return redirect()
            ->route('waste-categories.index')
            ->with('success', 'Kategori sampah berhasil diperbarui.');
    }

    // Menghapus kategori
    public function destroy(WasteCategory $wasteCategory)
    {
        if ($wasteCategory->wasteTypes()->exists()) {

            return redirect()
                ->route('waste-categories.index')
                ->with(
                    'error',
                    'Kategori tidak dapat dihapus karena masih memiliki jenis sampah.'
                );
        }

        $wasteCategory->delete();

        return redirect()
            ->route('waste-categories.index')
            ->with('success', 'Kategori sampah berhasil dihapus.');
    }
}
