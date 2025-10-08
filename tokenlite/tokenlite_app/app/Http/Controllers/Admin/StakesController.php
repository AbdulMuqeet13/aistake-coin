<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stake;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class StakesController extends Controller
{
    public function index(Request $request): \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory|\Illuminate\Foundation\Application
    {
        $per_page   = gmvl('user_per_page', 10);
        $stakes = Stake::query();

        if ($request->s) {
            $stakes = $stakes->where('name', 'LIKE', '%' . request('s') . '%');
        }
        $stakes = $stakes->orderBy('id', 'desc')->paginate($per_page);

        $pagi = $stakes->appends(request()->all());
        return view('admin.stakes', compact('stakes', 'pagi'));
    }

    public function store(Request $request): \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3|unique:stakes,name',
            'months' => 'required|numeric|min:1',
            'min_coins' => 'required|numeric|min:1',
            'max_coins' => 'required|numeric|gt:min_coins',
            'profit_percentage' => 'required|numeric',
            "status" => 'required',
        ], [
            'max_coins.gt' => 'The Maximum Coins must be greater than the Minimum Coins.',
        ]);
        $ret['msg'] = 'success';
        $ret['message'] = __('Stake created successfully');

        if ($validator->fails()) {
            if ($validator->errors()->hasAny(['name', 'months', 'min_coins', 'max_coins', 'profit_percentage'])) {
                $msg = $validator->errors()->first();
            } else {
                $msg = __('messages.somthing_wrong');
            }

            $ret['msg'] = 'warning';
            $ret['message'] = $msg;
            return back()->with([$ret['msg'] => $ret['message']]);
        } else {
            if ($request->input('role')=='admin' && !super_access()) {
                $ret['msg'] = 'warning';
                $ret['message'] = __("You do not have enough permissions to perform requested operation.");
            } else {
                 Stake::query()->create([
                    'name' => $request->input('name'),
                    'months' => $request->input('months'),
                    'min_coins' => $request->input('min_coins'),
                    'max_coins' => $request->input('max_coins'),
                    'profit_percentage' => $request->input('profit_percentage'),
                    'status' => $request->input('status'),
                ]);
            }

            if ($request->ajax()) {
                return response()->json($ret);
            }
            return back()->with([$ret['msg'] => $ret['message']]);
        }
    }

    public function update(Request $request): \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
    {
        $stake = Stake::findOrFail(request()->id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3|unique:stakes,name,' . $stake->id,
            'months' => 'required|numeric|min:1',
            'min_coins' => 'required|numeric|min:1',
            'max_coins' => 'required|numeric|gt:min_coins',
            'profit_percentage' => 'required|numeric',
            "status" => 'required',
        ], [
            'max_coins.gt' => 'The Maximum Coins must be greater than the Minimum Coins.',
        ]);

        $ret['msg'] = 'success';
        $ret['message'] = __('Stake updated successfully');

        if ($validator->fails()) {
            if ($validator->errors()->hasAny(['name', 'months', 'min_coins', 'max_coins', 'profit_percentage'])) {
                $msg = $validator->errors()->first();
            } else {
                $msg = __('messages.somthing_wrong');
            }

            $ret['msg'] = 'warning';
            $ret['message'] = $msg;
            return back()->with([$ret['msg'] => $ret['message']]);
        } else {
            if ($request->input('role') == 'admin' && !super_access()) {
                $ret['msg'] = 'warning';
                $ret['message'] = __("You do not have enough permissions to perform requested operation.");
            } else {
                $stake->update([
                    'name' => $request->input('name'),
                    'months' => $request->input('months'),
                    'min_coins' => $request->input('min_coins'),
                    'max_coins' => $request->input('max_coins'),
                    'profit_percentage' => $request->input('profit_percentage'),
                    'status' => $request->input('status'),
                ]);
            }


            if ($request->ajax()) {
                return response()->json($ret);
            }
            return back()->with([$ret['msg'] => $ret['message']]);
        }
    }

    public function destroy(Request $request): \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
    {
        $stake = Stake::query()->find($request->id);

        if (!$stake) {
            return response()->json([
                'msg' => 'warning',
                'message' => __('Stake not found'),
            ]);
        }

        $stake->delete();

        $ret['msg'] = 'success';
        $ret['message'] = __('Stake deleted successfully');

        if ($request->ajax()) {
            return response()->json($ret);
        }

        return back()->with([$ret['msg'] => $ret['message']]);
    }

}
