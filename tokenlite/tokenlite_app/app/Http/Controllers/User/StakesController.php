<?php

namespace app\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Stake;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserStake;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StakesController extends Controller
{
    public function index()
    {
        $stakeOptions = Stake::query()->where('status', 1)->get();
        $user = Auth::user()->load('userStakes.stake');
        $userStakes = $user->userStakes;
        $token_account = Transaction::user_mytoken();
        return view('user.my-stake', compact('stakeOptions', 'userStakes', 'token_account'));
    }

    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'stake_id' => 'required|exists:stakes,id',
            'coins' => 'required|numeric|gt:0',
        ]);

        $stakeOption = Stake::findOrFail($validated['stake_id']);

        // Check min and max staking limits
        if ($validated['coins'] < $stakeOption->min_coins) {
            return back()->withErrors(['coins' => "Minimum stake amount for this plan is {$stakeOption->min_coins} coins."]);
        }

        if ($validated['coins'] > $stakeOption->max_coins) {
            return back()->withErrors(['coins' => "Maximum stake amount for this plan is {$stakeOption->max_coins} coins."]);
        }

        $token_account = Transaction::user_mytoken();
        // Check user balance
        if ($validated['coins'] > $token_account->current) {
            return back()->withErrors(['coins' => "You don't have enough balance to stake {$validated['coins']} coins."]);
        }

        // Perform DB transaction for safety
        DB::beginTransaction();

        try {
            // Deduct coins from user's balance
//            $user->token_balance -= $validated['coins'];
//            $user->save();

            // Create stake record
            UserStake::create([
                'user_id' => auth()->user()->id,
                'stake_id' => $stakeOption->id,
                'coins' => $validated['coins'],
                'start_date' => Carbon::now(),
                'end_date' => Carbon::now()->addMonths($stakeOption->months),
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'Your stake has been created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong while processing your stake. Please try again.');
        }
    }

}
