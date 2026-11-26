<?php
namespace App\Http\Controllers;
use App\Models\Redemption;
use App\Models\Reward;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class RedemptionController extends Controller
{
    public function index() { $query = Redemption::with(['user','reward'])->latest(); if (!auth()->user()->isAdmin()) $query->where('user_id',auth()->id()); $redemptions = $query->paginate(15); return view('redemptions.index', compact('redemptions')); }
    public function store(Request $request)
    {
        $data = $request->validate(['reward_id'=>'required|exists:rewards,id','quantity'=>'required|integer|min:1|max:20']);
        DB::transaction(function () use ($data) {
            $reward = Reward::whereKey($data['reward_id'])->lockForUpdate()->firstOrFail();
            $user = User::whereKey(auth()->id())->lockForUpdate()->firstOrFail();
            $total = $reward->points_required * $data['quantity'];
            if (!$reward->is_active || $reward->stock < $data['quantity']) abort(422,'Stok hadiah tidak mencukupi.');
            if ($user->points_balance < $total) abort(422,'Saldo poin tidak mencukupi.');
            $user->decrement('points_balance',$total); $reward->decrement('stock',$data['quantity']);
            Redemption::create(['user_id'=>$user->id,'reward_id'=>$reward->id,'quantity'=>$data['quantity'],'total_points'=>$total,'status'=>'pending']);
        });
        return back()->with('success','Permintaan penukaran berhasil diajukan.');
    }
    public function updateStatus(Request $request, Redemption $redemption)
    {
        $data = $request->validate(['status'=>'required|in:approved,rejected,completed']);
        DB::transaction(function () use ($redemption,$data) {
            $item = Redemption::whereKey($redemption->id)->lockForUpdate()->firstOrFail();
            if ($item->status !== 'pending') abort(422,'Status transaksi ini sudah diproses.');
            if ($data['status']==='rejected') { User::whereKey($item->user_id)->increment('points_balance',$item->total_points); Reward::whereKey($item->reward_id)->increment('stock',$item->quantity); }
            $item->update(['status'=>$data['status']]);
        });
        return back()->with('success','Status penukaran berhasil diperbarui.');
    }
}
