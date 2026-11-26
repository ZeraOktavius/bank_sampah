<?php
namespace App\Http\Controllers;
use App\Models\WasteType;
use Illuminate\Http\Request;
class WasteTypeController extends Controller
{
    public function index() { $wasteTypes = WasteType::latest()->paginate(10); return view('waste-types.index', compact('wasteTypes')); }
    public function create() { return view('waste-types.form', ['wasteType' => new WasteType]); }
    public function store(Request $request) { WasteType::create($this->validated($request)); return to_route('waste-types.index')->with('success','Jenis sampah berhasil ditambahkan.'); }
    public function edit(WasteType $wasteType) { return view('waste-types.form', compact('wasteType')); }
    public function update(Request $request, WasteType $wasteType) { $wasteType->update($this->validated($request)); return to_route('waste-types.index')->with('success','Jenis sampah berhasil diperbarui.'); }
    public function destroy(WasteType $wasteType) { if ($wasteType->deposits()->exists()) return back()->withErrors(['delete'=>'Jenis sampah sudah memiliki transaksi dan tidak dapat dihapus.']); $wasteType->delete(); return back()->with('success','Jenis sampah berhasil dihapus.'); }
    private function validated(Request $request): array { return $request->validate(['name'=>'required|string|max:255','points_per_kg'=>'required|numeric|min:0.01','description'=>'nullable|string','is_active'=>'nullable|boolean']) + ['is_active'=>$request->boolean('is_active')]; }
}
