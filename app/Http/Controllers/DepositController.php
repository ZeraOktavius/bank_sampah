<?php
namespace App\Http\Controllers;
use App\Models\Deposit;
use App\Models\User;
use App\Models\WasteType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class DepositController extends Controller
{
    public function index() { $deposits = Deposit::with(['user','wasteType'])->latest()->paginate(15); return view('deposits.index', compact('deposits')); }
    public function create() { $members = User::where('role','nasabah')->orderBy('name')->get(); $wasteTypes = WasteType::where('is_active',true)->orderBy('name')->get(); return view('deposits.create', compact('members','wasteTypes')); }
    public function store(Request $request)
    {
        $data = $request->validate(['user_id'=>'required|exists:users,id','waste_type_id'=>'required|exists:waste_types,id','weight_kg'=>'required|numeric|min:0.01','deposited_at'=>'required|date','notes'=>'nullable|string']);
        $waste = WasteType::where('is_active',true)->findOrFail($data['waste_type_id']);
        $points = (int) floor((float)$data['weight_kg'] * (float)$waste->points_per_kg);
        DB::transaction(function () use ($data,$points) {
            Deposit::create($data + ['total_points'=>$points]);
            User::whereKey($data['user_id'])->increment('points_balance', (int) floor($points));
        });
        return to_route('deposits.index')->with('success', 'Setoran berhasil dicatat. Poin diperoleh: '.number_format($points,2,',','.'));
    }
}
