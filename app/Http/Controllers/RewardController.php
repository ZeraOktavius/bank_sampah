<?php
namespace App\Http\Controllers;
use App\Models\Reward;
use Illuminate\Http\Request;
class RewardController extends Controller
{
    public function index() { $rewards = Reward::latest()->paginate(10); return view('rewards.index', compact('rewards')); }
    public function create() { return view('rewards.form', ['reward'=>new Reward]); }
    public function store(Request $request) { Reward::create($this->validated($request)); return to_route('rewards.index')->with('success','Hadiah berhasil ditambahkan.'); }
    public function edit(Reward $reward) { return view('rewards.form', compact('reward')); }
    public function update(Request $request, Reward $reward) { $reward->update($this->validated($request)); return to_route('rewards.index')->with('success','Hadiah berhasil diperbarui.'); }
    public function destroy(Reward $reward) { if ($reward->redemptions()->exists()) return back()->withErrors(['delete'=>'Hadiah sudah memiliki riwayat penukaran dan tidak dapat dihapus.']); $reward->delete(); return back()->with('success','Hadiah berhasil dihapus.'); }
    private function validated(Request $request): array { return $request->validate(['name'=>'required|string|max:255','description'=>'nullable|string','points_required'=>'required|integer|min:1','stock'=>'required|integer|min:0','is_active'=>'nullable|boolean']) + ['is_active'=>$request->boolean('is_active')]; }
}
