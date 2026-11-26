<?php
namespace App\Http\Controllers;
use App\Models\Deposit;
use App\Models\Redemption;
use App\Models\Reward;
use App\Models\User;
use App\Models\WasteType;
use Illuminate\Support\Facades\Auth;
class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            return view('dashboard.admin', [
                'memberCount' => User::where('role','nasabah')->count(),
                'depositCount' => Deposit::count(),
                'pointTotal' => Deposit::sum('total_points'),
                'pendingRedemptions' => Redemption::where('status','pending')->count(),
                'latestDeposits' => Deposit::with(['user','wasteType'])->latest()->take(8)->get(),
            ]);
        }
        return view('dashboard.member', [
            'user' => $user,
            'deposits' => $user->deposits()->with('wasteType')->latest()->take(10)->get(),
            'rewards' => Reward::where('is_active', true)->where('stock','>',0)->orderBy('points_required')->get(),
            'redemptions' => $user->redemptions()->with('reward')->latest()->take(5)->get(),
        ]);
    }
}
