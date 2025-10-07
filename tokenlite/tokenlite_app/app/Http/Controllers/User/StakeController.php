<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StakeController extends Controller
{
    public function index()
    {
        $plans = [
            ['name' => '6-Month Staking', 'period' => '6 Months', 'reward' => '12%', 'description' => 'Lock your tokens for 6 months and earn 12%.'],
            ['name' => '1-Year Staking', 'period' => '12 Months', 'reward' => '25%', 'description' => 'Stake for one year for higher reward.']
        ];
        $userStakes = Auth::user()->stakes ?? [];
        return view('user.my-stake', compact('plans', 'userStakes'));
    }
}
