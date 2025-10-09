<?php

namespace app\Console\Commands;

use App\Models\IcoStage;
use App\Models\Setting;
use App\Models\Transaction;
use App\Helpers\TokenCalculate as TC;
use Illuminate\Console\Command;
use App\Models\UserStake;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ProcessUserStakes extends Command
{
    protected $signature = 'stakes:process';
    protected $description = 'Process user stakes, calculate monthly profit, and update rewards';

    public function handle()
    {
        $today = Carbon::today();

        $stakes = UserStake::with(['stake', 'user']) // stake relation contains profit_percentage
        ->where('status', 1)
            ->whereDate('start_date', '<=', $today)
            ->get();

        foreach ($stakes as $stake) {
            $start = Carbon::parse($stake->start_date);
            $end = Carbon::parse($stake->end_date);
            $months = $start->diffInMonths($end); // total staking months
            $days_since_start = $start->diffInDays($today);

            // Number of full months passed
            $months_passed = floor($days_since_start / 30);

            // Ensure we don't exceed total months
            if ($months_passed > $months) {
                $months_passed = $months;
            }

            // Check how many times profit has already been credited
            $profit_cycles_done = $stake->profit_cycles_done ?? 0;

            if ($months_passed > $profit_cycles_done) {
                // Calculate profit for one month
                $profit_percentage = $stake->stake->profit_percentage;
                $monthly_profit = ($stake->coins * $profit_percentage) / 100;

                // Add profit to total_reward
                $stake->total_reward += $monthly_profit;
                $stake->profit_cycles_done = $profit_cycles_done + 1;
                $stake->last_profit_date = $today;

                // If final cycle reached, mark as completed
//                dd($stake->profit_cycles_done >= $months || $today->greaterThanOrEqualTo($end), $stake->profit_cycles_done, $months, $today->greaterThanOrEqualTo($end), $stake);
                if ($stake->profit_cycles_done >= $months || $today->greaterThanOrEqualTo($end)) {

//                    $request = WithdrawRequest::query()->findOrFail($id);
                    $tc = new TC();
                    $current_price = $tc->get_current_price();

                    $base_currency = strtolower(base_currency());
                    $exrate = Setting::exchange_rate($current_price, 'array');
                    $base_currency_rate = isset($exrate['base']) ? $exrate['base'] : 0;
                    $currency_rate = isset($exrate['fx'][$base_currency]) ? $exrate['fx'][$base_currency] : 0;
                    $all_currency_rate = isset($exrate['except']) ? json_encode($exrate['except']) : json_encode([]);


                    $trnx_data = [
                        'token' => round($stake->total_reward, min_decimal()),
                        'bonus_on_base' => round(0, min_decimal()),
                        'bonus_on_token' => round(0, min_decimal()),
                        'total_bonus' => round(0, min_decimal()),
                        'total_tokens' => round($stake->total_reward, min_decimal()),
                        'base_price' => 0,
                        'amount' => 0,
                    ];
                    $save_data = [
                        'created_at' => Carbon::now()->toDateTimeString(),
                        'tnx_id' => set_id(rand(100, 999), 'trnx'),
                        'tnx_type' => 'bonus',
                        'tnx_time' => Carbon::now()->toDateTimeString(),
                        'tokens' => $trnx_data['token'],
                        'bonus_on_base' => $trnx_data['bonus_on_base'],
                        'bonus_on_token' => $trnx_data['bonus_on_token'],
                        'total_bonus' => $trnx_data['total_bonus'],
                        'total_tokens' => $trnx_data['total_tokens'],
                        'stage' => active_stage()->id,
                        'user' => $stake->user->id,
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
                        'details' => __('messages.trnx.purchase_token'),
                        'extra' => '',
                        'status' => 'completed',
                    ];
                    $iid = Transaction::query()->insertGetId($save_data);

                    if ($iid != null) {
                        $transaction = Transaction::where('id', $iid)->first();
                        $transaction->tnx_id = set_id($iid, 'trnx');
                        $transaction->save();

                        IcoStage::token_add_to_account($transaction, 'add');
                    } else {
                        Transaction::where('id', $iid)->delete();
                    }

                    $stake->reward_status = 'completed';
                    $stake->status = 0;
                }

                $stake->save();

                $this->info("Processed stake ID {$stake->id}: +{$monthly_profit} tokens added.");
            }
        }

        $this->info('All eligible user stakes processed successfully.');
    }
}
