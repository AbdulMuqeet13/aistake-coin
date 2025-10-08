<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Stake extends Model
{
    use HasFactory;

    protected $fillable = [
      'name',
      'months',
      'min_coins',
      'max_coins',
      'profit_percentage',
      'status',
    ];

    public static function AdvancedFilter(Request $request)
    {
        if ($request->s) {
            $users = User::whereNotIn('status', ['deleted'])->where('role', 'user')
                ->where(function ($q) use ($request) {
                    $id_num = (int)(str_replace(config('icoapp.user_prefix'), '', $request->s));
                    $q->orWhere('id', $id_num)->orWhere('email', 'like', '%'.$request->s.'%')->orWhere('name', 'like', '%'.$request->s.'%')->orWhere('walletAddress', 'like', '%'.$request->s.'%');
                });
            return $users;
        }

        if ($request->filter) {
            $users = User::whereNotIn('status', ['deleted'])
                ->where(function ($q) use ($request) {
                    $roles = ($request->adm && $request->adm == 'yes') ? ['user', 'admin'] : ['user'];
                    $q->whereIn('role', $roles)->where(self::keys_in_filter($request->only(['wallet', 'state', 'reg', 'token', 'refer'])));
                })
                ->when($request->valid, function ($q) use ($request) {
                    $kyc_ids = KYC::where('status', 'approved')->pluck('userId');
                    if ($request->valid == 'email') {
                        $q->whereNotNull('email_verified_at');
                    }
                    if ($request->valid == 'kyc') {
                        $q->whereIn('id', $kyc_ids);
                    }
                    if ($request->valid == 'both') {
                        $q->whereIn('id', $kyc_ids)->whereNotNull('email_verified_at');
                    }
                })
                ->when($request->search, function ($q) use ($request) {
                    $where  = (isset($request->by) && $request->by != '') ? strtolower($request->by) : 'name';
                    $search = ($where == 'id') ? (int)(str_replace(config('icoapp.user_prefix'), '', $request->search)) : $request->search;
                    if ($where == 'id') {
                        $q->where($where, $search);
                    } else {
                        $q->where($where, 'like', '%'.$search.'%');
                    }
                });
            return $users;
        }
        return $this;
    }
}
