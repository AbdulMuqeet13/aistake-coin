<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IcoStage;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\WithdrawRequest;
use Carbon\Carbon;
use App\Helpers\TokenCalculate as TC;
use Illuminate\Support\Facades\Auth;


class WithdrawController extends Controller
{
    public function index(): \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory|\Illuminate\Foundation\Application
    {
        $requests = WithdrawRequest::with('user')->latest()->paginate(20);
        return view('admin.withdraw', compact('requests'));
    }

    // Approve a request
    public function approve($id): \Illuminate\Http\RedirectResponse
    {
        $request = WithdrawRequest::query()->findOrFail($id);
        $tc = new TC();
        $current_price = $tc->get_current_price();

        $base_currency = strtolower(base_currency());
        $exrate = Setting::exchange_rate($current_price, 'array');
        $base_currency_rate = isset($exrate['base']) ? $exrate['base'] : 0;
        $currency_rate = isset($exrate['fx'][$base_currency]) ? $exrate['fx'][$base_currency] : 0;
        $all_currency_rate = isset($exrate['except']) ? json_encode($exrate['except']) : json_encode([]);


        $trnx_data = [
            'token' => round($request->coins, min_decimal()),
            'bonus_on_base' => round(0, min_decimal()),
            'bonus_on_token' => round(0, min_decimal()),
            'total_bonus' => round(0, min_decimal()),
            'total_tokens' => round($request->coins, min_decimal()),
            'base_price' => round($request->amount, max_decimal()),
            'amount' => round($request->amount, max_decimal()),
        ];
        $save_data = [
            'created_at' => Carbon::now()->toDateTimeString(),
            'tnx_id' => set_id(rand(100, 999), 'trnx'),
            'tnx_type' => 'withdraw',
            'tnx_time' => Carbon::now()->toDateTimeString(),
            'tokens' => $trnx_data['token'],
            'bonus_on_base' => $trnx_data['bonus_on_base'],
            'bonus_on_token' => $trnx_data['bonus_on_token'],
            'total_bonus' => $trnx_data['total_bonus'],
            'total_tokens' => (- $trnx_data['total_tokens']),
            'stage' => active_stage()->id,
            'user' => $request->user_id,
            'amount' => $trnx_data['amount'],
            'base_amount' => $trnx_data['base_price'],
            'base_currency' => $base_currency,
            'base_currency_rate' => $base_currency_rate,
            'currency' => $base_currency,
            'currency_rate' => $currency_rate,
            'receive_currency' => $base_currency,
            'all_currency_rate' => $all_currency_rate,
            'payment_method' => 'manual',
            'payment_to' => null,
            'added_by' => set_added_by('00'),
            'details' => __('Tokens Withdraw'),
            'extra' => '',
            'status' => 'approved',
        ];
        $iid = Transaction::query()->insertGetId($save_data);

        if ($iid != null) {
            $ret['trnx'] = 'true';
            $ret['msg'] = 'info';
            $ret['message'] = __('messages.trnx.manual.success');
            $transaction = Transaction::where('id', $iid)->first();
            $transaction->tnx_id = set_id($iid, 'trnx');
            $transaction->save();
            $request->update(['status' => 'approved']);

            IcoStage::token_add_to_account($transaction, '', 'sub');
        } else {
            $ret['msg'] = 'error';
            $ret['message'] = __('messages.trnx.manual.failed');
            Transaction::where('id', $iid)->delete();
        }

        // Optionally deduct user balance here if not already done
        // $user = $request->user;
        // $user->decrement('token_balance', $request->amount);

        return back()->with([$ret['msg'] => $ret['message']]);
    }

    // Reject a request
    public function reject($id): \Illuminate\Http\RedirectResponse
    {
        $request = WithdrawRequest::query()->findOrFail($id);
        $request->update(['status' => 'rejected']);

        return back()->with('error', 'Withdrawal request rejected.');
    }
}
