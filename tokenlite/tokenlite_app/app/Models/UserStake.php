<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserStake extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'stake_id',
        'coins',
        'total_reward',
        'start_date',
        'end_date',
        'status',
        'reward_status',
        'profit_cycles_done',
        'last_profit_date',
    ];

    public function stake(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Stake::class);
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
