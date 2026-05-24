<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Reward;
use App\Models\RewardClaim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RewardController extends Controller
{
    /**
     * Redeem a reward using user points.
     */
    public function redeem(Request $request)
    {
        $request->validate([
            'reward_id' => 'required|exists:rewards,id'
        ]);

        $user = auth()->user();
        $reward = Reward::active()->findOrFail($request->reward_id);

        if ($user->points < $reward->points_required) {
            return back()->with('error', 'Poin Anda tidak mencukupi untuk menukar reward ini.');
        }

        DB::transaction(function () use ($user, $reward) {
            // Deduct points
            $user->decrement('points', $reward->points_required);

            // Generate unique claim code
            $prefix = 'RWD';
            $date = now()->format('Ymd');
            $random = strtoupper(Str::random(5));
            $claimCode = "{$prefix}-{$date}-{$random}";

            // Ensure uniqueness
            while (RewardClaim::where('claim_code', $claimCode)->exists()) {
                $random = strtoupper(Str::random(5));
                $claimCode = "{$prefix}-{$date}-{$random}";
            }

            // Create claim record
            RewardClaim::create([
                'user_id' => $user->id,
                'reward_id' => $reward->id,
                'claim_code' => $claimCode,
                'points_redeemed' => $reward->points_required,
                'status' => 'pending'
            ]);
        });

        return back()->with('success', 'Berhasil menukar poin dengan reward ' . $reward->name . '! Silakan tunjukkan kode voucher Anda ke kasir.');
    }
}
