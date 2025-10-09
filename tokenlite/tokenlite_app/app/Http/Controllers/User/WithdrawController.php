<?php

namespace app\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\WithdrawRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WithdrawController extends Controller
{
    public function index(): \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory|\Illuminate\Foundation\Application
    {
        $requests = WithdrawRequest::where('user_id', Auth::id())->latest()->get();
        $base_currency = base_currency();
        $token_1price = token_calc(1, 'price')->$base_currency;
        $_CUR = base_currency(true);
        return view('user.withdraw', compact('requests', 'token_1price', '_CUR'));
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'amount' => 'required|numeric|gt:0',
            'converted_value' => 'required|numeric|gt:0',
            'wallet_address' => 'required|string|min:10',
        ]);
        $user = Auth::user()->load(['userStakes' => fn($query) => $query->where('status', 1)]);
        $token_account = Transaction::user_mytoken();
        $balance = $token_account->current;

        if ($request->amount > $balance) {
            return back()->with('error', 'Insufficient token balance.');
        }

        // Calculate total staked coins
        $total_staked = $user->userStakes->sum('coins'); // adjust 'amount' column name if different

        // Withdrawable (unstaked) balance
        $withdrawable = max($balance - $total_staked, 0);

        if ($withdrawable <= 0) {
            return back()->with('error', 'All your tokens are currently staked. You cannot withdraw now.');
        }

        // If user tries to withdraw more than available unstaked tokens
        if ($request->amount > $withdrawable) {
            return back()->with('error', "You can only withdraw up to {$withdrawable} tokens (unstaked balance).");
        }

        WithdrawRequest::query()->create([
            'user_id' => $user->id,
            'coins' => $request->amount,
            'amount' => $request->converted_value,
            'wallet_address' => $request->wallet_address,
        ]);

        return back()->with('success', 'Withdrawal request submitted successfully.');
    }
}
