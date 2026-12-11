<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\Redemption;
use App\Models\Reward;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return view('dashboard.admin', [
                'memberCount' => User::where('role', 'nasabah')->where('registration_status', 'approved')->count(),
                'pendingMemberCount' => User::where('role', 'nasabah')->where('registration_status', 'pending')->count(),
                'depositCount' => Deposit::count(),
                'pointTotal' => Deposit::sum('total_points'),
                'pendingRedemptions' => Redemption::where('status', 'pending')->count(),
                'latestDeposits' => Deposit::with(['user', 'wasteType'])->latest()->take(8)->get(),
            ]);
        }

        $bankLocation = config('bank.location');
        $coordinates = $bankLocation['latitude'] . ',' . $bankLocation['longitude'];
        $bankLocation['directions_url'] = 'https://www.google.com/maps/dir/?api=1&destination=' . $coordinates;
        $bankLocation['maps_url'] = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($coordinates);
        $bankLocation['map_embed_url'] = 'https://maps.google.com/maps?q=' . urlencode($coordinates) . '&z=15&output=embed';

        return view('dashboard.member', [
            'user' => $user,
            'deposits' => $user->deposits()->with('wasteType')->latest()->take(10)->get(),
            'rewards' => Reward::where('is_active', true)
                ->where('is_system', false)
                ->where('stock', '>', 0)
                ->orderBy('points_required')
                ->get(),
            'ewalletReward' => Reward::where('is_system', true)->where('is_active', true)->firstOrFail(),
            'redemptions' => $user->redemptions()->with('reward')->latest()->take(5)->get(),
            'bankLocation' => $bankLocation,
        ]);
    }
}
