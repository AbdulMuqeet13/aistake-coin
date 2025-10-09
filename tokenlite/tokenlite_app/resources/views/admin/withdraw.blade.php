@extends('layouts.admin')

@section('content')
    <div class="page-content">
        <div class="container">
            @include('layouts.messages')
            @include('vendor.notice')
            <div class="content-area card p-4">
        <h4 class="mb-3">User Withdrawal Requests</h4>

        <table class="data-table user-list">
            <thead>
            <tr class="data-item data-head">
                <th class="data-col data-col-wd-md">ID</th>
                <th class="data-col data-col-wd-md">User</th>
                <th class="data-col data-col-wd-md">Amount</th>
                <th class="data-col data-col-wd-md">Coins</th>
                <th class="data-col data-col-wd-md">Wallet Address</th>
                <th class="data-col data-col-wd-md">Status</th>
                <th class="data-col data-col-wd-md">Requested At</th>
                <th class="data-col data-col-wd-md">Action</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($requests as $req)
                <tr>
                    <td class="data-col data-col-wd-md">{{ $req->id }}</td>
                    <td class="data-col data-col-wd-md">{{ $req->user->name ?? 'N/A' }}<br><small>{{ $req->user->email ?? '' }}</small></td>
                    <td class="data-col data-col-wd-md">{{ number_format($req->amount, 2) }}</td>
                    <td class="data-col data-col-wd-md">{{ number_format($req->coins, 2) }}</td>
                    <td class="data-col data-col-wd-md">{{ $req->wallet_address }}</td>
                    <td class="data-col dt-status">
                        @if($req->status == 'pending')
                            <span class="badge bg-warning">Pending</span>
                        @elseif($req->status == 'approved')
                            <span class="badge bg-success">Approved</span>
                        @else
                            <span class="badge bg-danger">Rejected</span>
                        @endif
                    </td>
                    <td>{{ $req->created_at->format('d M Y h:i A') }}</td>
                    <td class="d-flex" style="gap: 5px">
                        @if($req->status == 'pending')
                            <form action="{{ route('admin.withdraw.approve', $req->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-success btn-sm" style="min-width: fit-content" onclick="return confirm('Approve this withdrawal?')">
                                    Approve
                                </button>
                            </form>

                            <form action="{{ route('admin.withdraw.reject', $req->id) }}" method="POST" class="d-inline kmt-2">
                                @csrf
                                <button class="btn btn-danger btn-sm" style="min-width: fit-content" onclick="return confirm('Reject this withdrawal?')">
                                    Reject
                                </button>
                            </form>
                        @else
                            <em>No action</em>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center">No withdrawal requests found.</td></tr>
            @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $requests->links() }}
        </div>
    </div>
        </div>
    </div>
@endsection
